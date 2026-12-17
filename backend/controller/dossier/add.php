<?php
session_start();
require_once "../../model/dossier_candidat.php";
require_once "../../model/CRUD_dossier_candidat.php";

$candidat_id = $_SESSION['candidat_id'];

if (
    empty($_POST['spec']) ||
    empty($_POST['dated']) ||
    empty($_POST['diplome'])
) {
    echo "<script>
            alert('Le dossier candidat ne peut pas être enregistré avec des champs vides.');
            window.history.back();
          </script>";
    exit;
}

$dossier = new DossierCandidat(
    $candidat_id,
    $_POST['spec'],
    $_POST['dated'],
    $_POST['moy1'] ?? 0,
    $_POST['moy2'] ?? 0,
    $_POST['moy3'] ?? 0,
    $_POST['bac'] ?? 0,
    $_POST['score'] ?? 0,
    $_POST['diplome']
);

$crud = new CRUD_dossier_candidat();

if ($crud->exists($candidat_id)) {
    $crud->update($dossier);
} else {
    $crud->add($dossier);
}

header("Location: ../../../frontend/formc.php?success=1");
exit;
?>