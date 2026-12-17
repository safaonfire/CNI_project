<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../backend/config/connexion.php";

$con = new Connexion();
$pdo = $con->getPDO();

$stmt = $pdo->query("SELECT * FROM candidat ORDER BY nom ASC");
$candidats = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Candidats</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <link rel="icon" href="images.jpg">

    <style>
        body {
            background: #121727ff;
            color: #e0e0e0;
            min-height: 100vh;
        }

        .container {
            margin-top: 2rem;
        }

        table {
            width: 100%;
            background-color: #2a3550;
            color: #e0e0e0;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
        }
        table th {
            background-color: #3b4a6b;
            padding: 12px;
            text-align: left;
        }
        table td {
            border-bottom: 1px solid #3b4a6b;
            padding: 10px;
        }

    </style>
</head>
<body>
<br>
<br>
<h1  style="text-align: center; color:#5CCF4A;">Liste des candidats : </h1>
<div class="container">
    <table>
        <thead>
            <tr>
                <th>CIN</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Téléphone</th>
                <th>Email</th>
                <th>Date de naissance</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($candidats) > 0): ?>
                <?php foreach ($candidats as $candidat): ?>
                    <tr>
                        <td><?= htmlspecialchars($candidat['cin']) ?></td>
                        <td><?= htmlspecialchars($candidat['nom']) ?></td>
                        <td><?= htmlspecialchars($candidat['prenom']) ?></td>
                        <td><?= htmlspecialchars($candidat['tel']) ?></td>
                        <td><?= htmlspecialchars($candidat['email']) ?></td>
                        <td><?= htmlspecialchars($candidat['ddn']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">Aucun candidat trouvé.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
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