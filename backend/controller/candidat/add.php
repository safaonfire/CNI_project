<?php
session_start();

require_once __DIR__ . "/../../config/connexion.php";
require_once __DIR__ . "/../../model/CRUD_candidat.php";
require_once __DIR__ . "/../../model/candidat.php";

if (!isset($_POST['ok'])) {
    header("Location: ../../../frontend/create.php");
    exit;
}

$cin      = trim($_POST["cin"] ?? "");
$nom      = trim($_POST["nom"] ?? "");
$prenom   = trim($_POST["prenom"] ?? "");
$tel      = trim($_POST["tel"] ?? "");
$email    = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$confirm  = $_POST["confirm_password"] ?? "";
$dob      = $_POST["dob"] ?? "";
$captcha  = $_POST["captcha"] ?? "";

/* Champs obligatoires */
if (!$cin || !$nom || !$prenom || !$tel || !$email || !$password || !$confirm || !$dob || !$captcha) {
    header("Location: ../../../frontend/create.php");
    exit;
}

/* CIN : 8 chiffres */
if (!preg_match("/^[0-9]{8}$/", $cin)) {
    header("Location: ../../../frontend/create.php");
    exit;
}

/* Nom & prénom : lettres */
if (!preg_match("/^[A-Za-z]+$/", $nom) || !preg_match("/^[A-Za-z]+$/", $prenom)) {
    header("Location: ../../../frontend/create.php");
    exit;
}

/* Téléphone : numérique */
if (!preg_match("/^[0-9]+$/", $tel)) {
    header("Location: ../../../frontend/create.php");
    exit;
}

/* Email */
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: ../../../frontend/create.php");
    exit;
}

/* Mot de passe sécurisé */
$regexMdp = "/^(?=(.*[A-Z]){2,})(?=(.*[a-z]){2,})(?=(.*[0-9]){2,})(?=(.*[\W_]){2,}).{8,}$/";
if (!preg_match($regexMdp, $password)) {
    header("Location: ../../../frontend/create.php");
    exit;
}

/* Confirmation mot de passe */
if ($password !== $confirm) {
    header("Location: ../../../frontend/create.php");
    exit;
}

/* Âge >= 25 */
$dateNaissance = new DateTime($dob);
$aujourdhui = new DateTime();
$age = $aujourdhui->diff($dateNaissance)->y;

if ($age < 25) {
    header("Location: ../../../frontend/create.php");
    exit;
}

/* Captcha */
if ($captcha != ($_SESSION['captcha'] ?? -1)) {
    header("Location: ../../../frontend/create.php");
    exit;
}

/* ============ INSERTION ============ */

/*Hash du mot de passe */
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$crud = new CRUD_candidat();
$candidat = new Candidat($cin, $nom, $prenom, $tel, $email, $hashedPassword, $dob);
$crud->add($candidat);

header("Location: ../../../frontend/login.php");
exit;
?>