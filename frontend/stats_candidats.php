<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
require_once __DIR__ . "/../backend/config/connexion.php";

$pdo = (new Connexion())->getPDO();

$total = $pdo->query("
    SELECT COUNT(DISTINCT candidat.id)
    FROM candidat
    JOIN dossier_candidat 
        ON candidat.id = dossier_candidat.candidat_id
")->fetchColumn();


$nbIng = $pdo->query("
    SELECT COUNT(*) FROM dossier_candidat
    WHERE specialite IN ('gestiondev','securiteres')
")->fetchColumn();

$nbTech = $pdo->query("
    SELECT COUNT(*) FROM dossier_candidat
    WHERE specialite IN ('mec','elec')
")->fetchColumn();

$gd = $pdo->query("
    SELECT COUNT(*) FROM dossier_candidat
    WHERE specialite='gestiondev'
")->fetchColumn();

$sr = $pdo->query("
    SELECT COUNT(*) FROM dossier_candidat
    WHERE specialite='securiteres'
")->fetchColumn();

$mec = $pdo->query("
    SELECT COUNT(*) FROM dossier_candidat
    WHERE specialite='mec'
")->fetchColumn();

$elec = $pdo->query("
    SELECT COUNT(*) FROM dossier_candidat
    WHERE specialite='elec'
")->fetchColumn();

function pct($part, $total) {
    return $total > 0 ? round(($part / $total) * 100, 2) : 0;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Statistiques des candidats</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <link rel="icon" href="images.jpg">

    <style>
        body {
            background: #121727;
            color: #e0e0e0;
        }
        .card {
            background: #2a3550;
            color: white;
            border-radius: 10px;
        }
        .progress {
            height: 20px;
        }
    </style>
</head>
<body>
<br>
<h1  style="text-align: center; color:#5CCF4A;">Statistiques Générales : </h1>
<br>
<div class="container mt-4">

    <!-- POSTES -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card p-3">
                <h5>Ingénieur</h5>
                <div class="progress">
                    <div class="progress-bar bg-info" style="width:<?= pct($nbIng,$total) ?>%">
                        <?= pct($nbIng,$total) ?>%
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-3">
                <h5>Technicien</h5>
                <div class="progress">
                    <div class="progress-bar bg-warning" style="width:<?= pct($nbTech,$total) ?>%">
                        <?= pct($nbTech,$total) ?>%
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SPECIALITES INGENIEUR -->
    <div class="card p-3 mb-4">
        <h5>Spécialités Ingénieur</h5>

        Gestion développement (<?= pct($gd,$nbIng) ?>%)
        <div class="progress mb-2">
            <div class="progress-bar bg-success" style="width:<?= pct($gd,$nbIng) ?>%"></div>
        </div>

        Sécurité réseaux (<?= pct($sr,$nbIng) ?>%)
        <div class="progress">
            <div class="progress-bar bg-primary" style="width:<?= pct($sr,$nbIng) ?>%"></div>
        </div>
    </div>

    <!-- SPECIALITES TECHNICIEN -->
    <div class="card p-3 mb-4">
        <h5>Spécialités Technicien</h5>

        Mécanique (<?= pct($mec,$nbTech) ?>%)
        <div class="progress mb-2">
            <div class="progress-bar bg-success" style="width:<?= pct($mec,$nbTech) ?>%"></div>
        </div>

        Électrique (<?= pct($elec,$nbTech) ?>%)
        <div class="progress">
            <div class="progress-bar bg-primary" style="width:<?= pct($elec,$nbTech) ?>%"></div>
        </div>
    </div>

</div>
<br>
<br>
<button
  type="button"
  onclick="window.location.href='admin.php'"
  class="go-back-btn"
>
  <div class="icon-box">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
      <path
        d="M224 480h640a32 32 0 1 1 0 64H224a32 32 0 0 1 0-64z"
        fill="#000"
      ></path>
      <path
        d="m237.248 512 265.408 265.344a32 32 0 0 1-45.312 45.312l-288-288a32 32 0 0 1 0-45.312l288-288a32 32 0 1 1 45.312 45.312L237.248 512z"
        fill="#000"
      ></path>
    </svg>
  </div>
  <span>Retour</span>
</button>

</body>
</html>