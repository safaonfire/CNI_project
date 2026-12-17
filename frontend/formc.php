<?php
session_start();
require_once __DIR__ . "/../backend/model/CRUD_candidat.php";
if (!isset($_SESSION['cin'])) {
    header("Location: login.php");
    exit;
}
$cin = $_SESSION['cin'];
$crud = new CRUD_candidat();
$candidat = $crud->find($cin);
if (!$candidat) {
    die("Candidat non trouvé !");
}

$_SESSION['candidat_id'] = $candidat['id'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Page Candidat</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <link rel="icon" href="images.jpg">
</head>
<body class="bg-light">
<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-primary">
    <div class="container d-flex justify-content-between align-items-center">
        <span class="navbar-brand" data-fr="Bienvenue" data-en="Welcome" data-ar="مرحبا">
            Bienvenue <?= htmlspecialchars($candidat['nom']) ?>
        </span>
        <div class="d-flex align-items-center gap-2">
            <!-- Language selector -->
            <select class="form-select form-select-sm w-auto" onchange="changeLanguage(this.value)">
                <option value="fr">🇫🇷 FR</option>
                <option value="en">🇬🇧 EN</option>
                <option value="ar">🇹🇳 AR</option>
            </select>
            <a href="logout.php" class="btn btn-outline-light btn-sm"
               data-fr="Se déconnecter" data-en="Logout" data-ar="تسجيل الخروج">
               Se déconnecter
            </a>
        </div>
    </div>
</nav>
<!-- Candidate Info -->
<div class="container mt-4" style="max-width:600px">
    <div class="card p-4 shadow">
        <h5 data-fr="Vos informations" data-en="Your Information" data-ar="معلوماتك">Vos informations</h5>
        <?php function f($v){ return htmlspecialchars($v); } ?>
        <input class="form-control mb-2" value="<?= f($candidat['cin']) ?>" disabled>
        <input class="form-control mb-2" value="<?= f($candidat['nom']) ?>" disabled>
        <input class="form-control mb-2" value="<?= f($candidat['prenom']) ?>" disabled>
        <input class="form-control mb-2" value="<?= f($candidat['tel']) ?>" disabled>
        <input class="form-control mb-2" value="<?= f($candidat['email']) ?>" disabled>
        <input class="form-control mb-2" value="<?= f($candidat['ddn']) ?>" disabled>
    </div>
</div>
<!-- Poste Selection -->
<div class="container mt-4">
    <label class="fw-bold" data-fr="Poste" data-en="Position" data-ar="الوظيفة">Poste</label>
    <select id="poste" class="form-select">
        <option value="">-- Sélectionner --</option>
        <option value="ingenieur" data-fr="Ingénieur" data-en="Engineer" data-ar="مهندس">Ingénieur</option>
        <option value="technicien" data-fr="Technicien" data-en="Technician" data-ar="فني">Technicien</option>
    </select>
    <iframe id="posteFrame"
            style="width:100%; height:500px; border:none; display:none;"
            class="mt-3"></iframe>
</div>
<!-- FORMULAIRE DOSSIER -->
<div class="container mt-4">
<form id="dossierForm" method="post">
    <input type="hidden" name="spec" id="spec">
    <input type="hidden" name="dated" id="dated">
    <input type="hidden" name="moy1" id="moy1">
    <input type="hidden" name="moy2" id="moy2">
    <input type="hidden" name="moy3" id="moy3">
    <input type="hidden" name="bac" id="bac">
    <input type="hidden" name="score" id="score">
    <input type="hidden" name="diplome" id="diplome">
    <button type="submit" class="btn btn-primary w-100 mb-2"
        onclick="setAction('add')" data-fr="Enregistrer" data-en="Register" data-ar="تسجيل">
        Enregistrer
    </button>
    <button type="submit" class="btn btn-warning w-100 mb-2"
        onclick="setAction('update')" data-fr="Mise à jour" data-en="Update" data-ar="تحديث">
        Mise à jour
    </button>
    <a href="pdf_dossier.php?id=<?= $candidat['id'] ?>"
       target="_blank"
       class="btn btn-success w-100" data-fr="Télécharger PDF" data-en="Download PDF" data-ar="تحميل PDF">
       Télécharger PDF
    </a>
</form>
</div>

<script>
const posteSelect = document.getElementById("poste");
const iframe = document.getElementById("posteFrame");
posteSelect.addEventListener("change", function(){
    if (this.value === "ingenieur") {
        iframe.src = "ingenieur.php";
        iframe.style.display = "block";
    } else if (this.value === "technicien") {
        iframe.src = "technicien.php";
        iframe.style.display = "block";
    } else {
        iframe.style.display = "none";
        iframe.src = "";
    }
    iframe.onload = function(){
        const lang = localStorage.getItem("lang") || "fr";
        iframe.contentWindow.postMessage({lang: lang}, "*");
    }
});
function setAction(type){
    const form = document.getElementById("dossierForm");
    form.action = (type === "add")
        ? "../backend/controller/dossier/add.php"
        : "../backend/controller/dossier/update.php";

    const doc = iframe.contentWindow.document;

    spec.value = doc.getElementById("spec")?.value || '';
    dated.value = doc.getElementById("dated")?.value || '';
    moy1.value = doc.getElementById("moy1")?.value || 0;
    moy2.value = doc.getElementById("moy2")?.value || 0;
    moy3.value = doc.getElementById("moy3")?.value || 0;
    bac.value = doc.getElementById("bac")?.value || 0;
    score.value = doc.getElementById("score")?.value || 0;
    diplome.value = doc.getElementById("diplome")?.value || 'Non renseigné';
    console.log("Hidden inputs:", {
        spec: spec.value,
        dated: dated.value,
        moy1: moy1.value,
        moy2: moy2.value,
        moy3: moy3.value,
        bac: bac.value,
        score: score.value,
        diplome: diplome.value
    });
}

function changeLanguage(lang) {
    localStorage.setItem("lang", lang);
    document.querySelectorAll("[data-fr]").forEach(el => {
        el.textContent = el.dataset[lang];
    });
    document.body.dir = (lang === "ar") ? "rtl" : "ltr";
    document.documentElement.lang = lang;

    const roleSwitch = document.querySelector(".role-switch");
    if (roleSwitch) {
        if (lang === "ar") roleSwitch.classList.add("rtl");
        else roleSwitch.classList.remove("rtl");
    }

    const select = document.querySelector('select.form-select');
    if (select) select.value = lang;
}

const savedLang = localStorage.getItem("lang") || "fr";
changeLanguage(savedLang);
</script>
<?php if (isset($_GET['success'])): ?>
<script>alert("Opération réussie !");</script>
<?php endif; ?>
use candidat;
</body>
</html>