<!DOCTYPE html> 
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="bootstrap.min.css">
<title>Ingénieur</title>
</head>

<body class="container mt-4">
<form>

    <div class="mb-3">
        <label data-fr="Spécialité" data-en="Specialty" data-ar="الاختصاص">
            Spécialité
        </label>
        <select name="spec" id="spec" class="form-select" required>
            <option value="">-- Sélectionner --</option>
            <option value="gestiondev"
                data-fr="Gestion développement"
                data-en="Development Management"
                data-ar="إدارة التطوير">
                Gestion développement
            </option>
            <option value="securiteres"
                data-fr="Sécurité réseaux"
                data-en="Network Security"
                data-ar="أمن الشبكات">
                Sécurité réseaux
            </option>
        </select>
    </div>

    <div class="mb-3">
        <label data-fr="Date diplôme" data-en="Graduation date" data-ar="تاريخ الشهادة">
            Date diplôme
        </label>
        <input type="date" id="dated" name="dated" class="form-control" required>
    </div>

    <div class="mb-3">
        <label data-fr="Diplôme" data-en="diploma" data-ar="شهادة">Diplôme</label>
        <input type="text" id="diplome" name="diplome" class="form-control" required>
    </div>

    <div class="mb-3">
        <label data-fr="Moyenne 1" data-en="Average 1" data-ar="المعدل 1">Moyenne 1</label>
        <input type="number" step="0.01" id="moy1" class="form-control" required>
    </div>

    <div class="mb-3">
        <label data-fr="Moyenne 2" data-en="Average 2" data-ar="المعدل 2">Moyenne 2</label>
        <input type="number" step="0.01" id="moy2" class="form-control" required>
    </div>

    <div class="mb-3">
        <label data-fr="Moyenne 3" data-en="Average 3" data-ar="المعدل 3">Moyenne 3</label>
        <input type="number" step="0.01" id="moy3" class="form-control" required>
    </div>

    <div class="mb-3">
        <label data-fr="Moyenne Bac" data-en="Baccalaureate Average" data-ar="معدل البكالوريا">
            Moyenne Bac
        </label>
        <input type="number" step="0.01" id="bac" class="form-control" required>
    </div>

    <div class="mb-3">
        <label data-fr="Score" data-en="Score" data-ar="النقاط">Score</label>
        <input type="number" id="score" class="form-control" readonly>
    </div>

</form>

<script>
const dateInput = document.getElementById('dated');
dateInput.addEventListener('blur', () => {
    const today = new Date();
    const selectedDate = new Date(dateInput.value);
    if (selectedDate > today) {
        alert("La date du diplôme ne peut pas être dans le futur !");
        dateInput.value = "";
    }
});

/* ===== LANGUAGE SUPPORT ===== */
function applyLanguage(lang){
    document.querySelectorAll("[data-fr]").forEach(el=>{
        el.innerText = el.dataset[lang];
    });
    document.body.dir = (lang === "ar") ? "rtl" : "ltr";
    document.documentElement.lang = lang;
}

// Receive language from formc.php
window.addEventListener("message", (e)=>{
    if(e.data.lang){
        applyLanguage(e.data.lang);
    }
});

// Initial language
const savedLang = localStorage.getItem("lang") || "fr";
applyLanguage(savedLang);

//calcul score
function calculScore() {
    const moy1 = parseFloat(document.getElementById("moy1").value) || 0;
    const moy2 = parseFloat(document.getElementById("moy2").value) || 0;
    const moy3 = parseFloat(document.getElementById("moy3").value) || 0;
    const bac  = parseFloat(document.getElementById("bac").value) || 0;

    const score = (moy1 + moy2 + moy3 + bac) / 4;

    document.getElementById("score").value = score.toFixed(2);
}

document.getElementById("moy1").addEventListener("input", calculScore);
document.getElementById("moy2").addEventListener("input", calculScore);
document.getElementById("moy3").addEventListener("input", calculScore);
document.getElementById("bac").addEventListener("input", calculScore);
</script>

</body>
</html>