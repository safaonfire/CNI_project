<?php
require_once __DIR__ . "/../../config/connexion.php";

if (!isset($_GET['spec']) || empty($_GET['spec'])) {
    exit;
}

$spec = $_GET['spec'];

$db = new Connexion();
$pdo = $db->getPDO();

$sql = "
    SELECT c.cin, c.nom, c.prenom, c.email, d.score
    FROM candidat c
    JOIN dossier_candidat d ON d.candidat_id = c.id
    WHERE d.specialite = ?
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$spec]);
$candidats = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$candidats) {
    echo "<div class='alert alert-warning'>Aucun candidat trouvé</div>";
    exit;
}
?>

<table class="table table-bordered table-striped mt-4 custom-dark-table">
    <thead>
        <tr>
            <th>CIN</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
            <th>Score</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($candidats as $c): ?>
        <tr>
            <td><?= htmlspecialchars($c['cin']) ?></td>
            <td><?= htmlspecialchars($c['nom']) ?></td>
            <td><?= htmlspecialchars($c['prenom']) ?></td>
            <td><?= htmlspecialchars($c['email']) ?></td>
            <td><?= htmlspecialchars($c['score']) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>