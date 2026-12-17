<?php
session_start();

// Only the logged-in candidat may download their own dossier
if (!isset($_SESSION['cin']) || $_SESSION['role'] !== 'candidat') {
    header("Location: ../frontend/login.php");
    exit;
}

use Dompdf\Dompdf;
require_once __DIR__ . "/../libs/dompdf/autoload.inc.php";
require_once __DIR__ . "/../backend/config/connexion.php";

$candidat_id = $_GET['id'] ?? 0;
if ($candidat_id == 0) die("ID candidat manquant !");

$con = new Connexion();
$pdo = $con->getPDO();

$stmt = $pdo->prepare("SELECT * FROM candidat WHERE id = ?");
$stmt->execute([$candidat_id]);
$candidat = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$candidat) die("Candidat non trouvé !");

// Confirm the requested dossier belongs to the session's candidat
if ($candidat['cin'] !== $_SESSION['cin']) {
    http_response_code(403);
    die("Accès refusé.");
}

$stmt2 = $pdo->prepare("SELECT * FROM dossier_candidat WHERE candidat_id = ?");
$stmt2->execute([$candidat_id]);
$dossier = $stmt2->fetch(PDO::FETCH_ASSOC);

$cin = $candidat['cin'] ?? '--';
$nom = $candidat['nom'] ?? '--';
$prenom = $candidat['prenom'] ?? '--';
$tel = $candidat['tel'] ?? '--';
$email = $candidat['email'] ?? '--';
$ddn = $candidat['ddn'] ?? '--';

$specialite = $dossier['specialite'] ?? '--';
$score = $dossier['score'] ?? '--';
$date_diplome = $dossier['date_diplome'] ?? '--';
$moy_1 = $dossier['moy_1'] ?? '--';
$moy_2 = $dossier['moy_2'] ?? '--';
$moy_3 = $dossier['moy_3'] ?? '--';
$moy_bac = $dossier['moy_bac'] ?? '--';
$diplome = $dossier['diplome'] ?? '--';

// Prepare logo 
$logoPath = __DIR__ . "/images.jpg"; 
if (file_exists($logoPath)) {
    $logoData = base64_encode(file_get_contents($logoPath));
    $logoSrc = "data:image/jpeg;base64," . $logoData;
} else {
    $logoSrc = "";
}

// Build PDF HTML
$html = '
<div style="text-align:center; margin-bottom:20px;">
    <img src="'.$logoSrc.'" alt="Logo" style="width:100px; height:auto;">
</div>
<h2 style="text-align:center;">Dossier Candidat</h2>
<hr>
<strong>CIN :</strong> '.$cin.'<br>
<strong>Nom :</strong> '.$nom.'<br>
<strong>Prénom :</strong> '.$prenom.'<br>
<strong>Téléphone :</strong> '.$tel.'<br>
<strong>Email :</strong> '.$email.'<br>
<strong>Date de naissance :</strong> '.$ddn.'<br>
<hr>
<h3>Notes</h3>
<strong>Poste / Spécialité :</strong> '.$specialite.'<br>
Moyenne 1 : '.$moy_1.'<br>
Moyenne 2 : '.$moy_2.'<br>
Moyenne 3 : '.$moy_3.'<br>
Moyenne Bac : '.$moy_bac.'<br>
Diplôme : '.$diplome.'<br>
Date du diplôme : '.$date_diplome.'<br>
<strong>Score :</strong> '.$score.'<br>
';

// Generate PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Stream PDF to browser
$dompdf->stream("dossier_".$cin.".pdf", ["Attachment" => true]);
exit;
?>