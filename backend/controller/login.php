<?php
session_start();

require_once __DIR__ . "/../config/connexion.php";
require_once __DIR__ . "/../model/CRUD_candidat.php";
require_once __DIR__ . "/../model/CRUD_admin.php";

$login = $_POST['login'] ?? '';
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? '';

if (!$login || !$password || !$role) {
    echo "<script>alert('Données manquantes!'); window.history.back();</script>";
    exit;
}

$con = new Connexion();
$pdo = $con->getPDO();

// ------------------- CANDIDAT LOGIN -------------------
if ($role === 'candidat') {

    $crud = new CRUD_candidat();
    $candidat = $crud->find($login);

    if (!$candidat || !isset($candidat['mdp']) || !password_verify($password, $candidat['mdp'])) {
        echo "<script>alert('CIN ou mot de passe incorrect !'); window.history.back();</script>";
        exit;
    }

    $_SESSION['cin'] = $candidat['cin'];
    $_SESSION['role'] = 'candidat';

    header("Location: ../../frontend/formc.php");
    exit;
}

// ------------------- ADMIN LOGIN -------------------
if ($role === 'admin') {

    $crud = new CRUD_admin();
    $admin = $crud->findByCin($login);

    if (!$admin || !isset($admin['mdp']) || !password_verify($password, $admin['mdp'])) {
        echo "<script>alert('CIN ou mot de passe incorrect !'); window.history.back();</script>";
        exit;
    }

    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['cin'] = $admin['cin'];
    $_SESSION['role'] = 'admin';

    header("Location: ../../frontend/admin.php");
    exit;
}

die("Rôle invalide !");
?>