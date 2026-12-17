<?php
session_start();
require_once "../../model/CRUD_candidat.php";

if (isset($_POST['ok1'])) {
    $cin = trim($_POST['login']);
    $password = $_POST['password'];

    $crud = new CRUD_candidat();
    $candidat = $crud->find($cin);

    if (!$candidat) {
        echo "<script>alert('CIN inexistant!'); window.history.back();</script>";
        exit;
    }

    if (!password_verify($password, $candidat['mdp'])) {
        echo "<script>alert('Mot de passe incorrect!'); window.history.back();</script>";
        exit;
    }

    $_SESSION['cin'] = $candidat['cin'];
    header("Location: ../../../frontend/formc.php");
    exit;
}
?>