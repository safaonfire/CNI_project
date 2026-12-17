<?php
session_start();
//génération du captcha
$nb1 = rand(1, 9);
$nb2 = rand(1, 9);
$_SESSION['captcha'] = $nb1 + $nb2;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Création d'un compte</title>
    <link rel="icon" href="images.jpg">
    <link rel="stylesheet" href="bootstrap.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container d-flex justify-content-between align-items-center">
        <h1 class="navbar-brand mb-0"
            data-fr="Centre National d’Informatique"
            data-en="National Center of Informatics"
            data-ar="المركز الوطني للإعلامية">
            Centre National d’Informatique
        </h1>

        <select class="form-select form-select-sm w-auto"
                onchange="changeLanguage(this.value)">
            <option value="fr">🇫🇷 FR</option>
            <option value="en">🇬🇧 EN</option>
            <option value="ar">🇹🇳 AR</option>
        </select>

    </div>
</nav>

<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-5">

            <div class="card shadow p-4">
                <h2 class="text-center mb-4"
                    data-fr="Créer un compte"
                    data-en="Create Account"
                    data-ar="إنشاء حساب">
                    Créer un compte
                </h2>

                <form method="POST" action="../backend/controller/candidat/add.php">

                    <!-- CIN -->
                    <div class="mb-3">
                        <small id="cinError" class="text-danger"
                               data-fr="Le CIN doit contenir 8 chiffres"
                               data-en="CIN must contain 8 digits"
                               data-ar="يجب أن يحتوي رقم التعريف على 8 أرقام"></small>
                        <label data-fr="CIN" data-en="CIN" data-ar="رقم التعريف">CIN</label>
                        <input type="text" id="cin" name="cin" class="form-control" onblur="verifCin()" required>
                    </div>

                    <!-- Nom -->
                    <div class="mb-3">
                        <small id="nomError" class="text-danger"
                               data-fr="Le nom doit contenir uniquement des lettres"
                               data-en="Name must contain only letters"
                               data-ar="يجب أن يحتوي الاسم على حروف فقط"></small>
                        <label data-fr="Nom" data-en="Name" data-ar="الاسم">Nom</label>
                        <input type="text" id="nom" name="nom" class="form-control" onblur="verifNom()" required>
                    </div>

                    <!-- Prénom -->
                    <div class="mb-3">
                        <small id="prenomError" class="text-danger"
                               data-fr="Le prénom doit contenir uniquement des lettres"
                               data-en="First name must contain only letters"
                               data-ar="يجب أن يحتوي الاسم الشخصي على حروف فقط"></small>
                        <label data-fr="Prénom" data-en="First Name" data-ar="الاسم الشخصي">Prénom</label>
                        <input type="text" id="prenom" name="prenom" class="form-control" onblur="verifPrenom()" required>
                    </div>

                    <!-- Téléphone -->
                    <div class="mb-3">
                        <small id="telError" class="text-danger"
                               data-fr="Le téléphone doit être numérique"
                               data-en="Phone must be numeric"
                               data-ar="يجب أن يكون رقم الهاتف رقميًا"></small>
                        <label data-fr="Téléphone" data-en="Phone" data-ar="الهاتف">Téléphone</label>
                        <input type="text" id="tel" name="tel" class="form-control" onblur="verifTel()" required>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <small id="emailError" class="text-danger"
                               data-fr="Email invalide"
                               data-en="Invalid email"
                               data-ar="البريد الإلكتروني غير صالح"></small>
                        <label data-fr="Email" data-en="Email" data-ar="البريد الإلكتروني">Email</label>
                        <input type="email" id="email" name="email" class="form-control" onblur="verifEmail()" required>
                    </div>

                    <!-- Mot de passe -->
                    <div class="mb-3">
                        <small id="mdpError" class="text-danger"
                               data-fr="Mot De Passe doit contenir: 2 maj, 2 min, 2 chiffres, 2 spéciaux"
                               data-en="Password must contain: 2 uppercase, 2 lowercase, 2 digits, 2 special"
                               data-ar="يجب أن تحتوي كلمة المرور على: حرفين كبيرين، حرفين صغيرين، رقمين، حرفين خاصين"></small>
                        <label data-fr="Mot de passe (2 maj,2 min,2 chiffres,2 caractère spéciaux)"
                               data-en="Password (2 uppercase,2 lowercase,2 digits,2 special chars)"
                               data-ar="كلمة المرور (حرفين كبيرين، حرفين صغيرين، رقمين، حرفين خاصين)">
                            Mot de passe (2 maj,2 min,2 chiffres,2 caractère spéciaux)
                        </label>
                        <input type="password" id="password" name="password" class="form-control" onblur="verifMdp()" required>
                    </div>

                    <!-- Confirmation -->
                    <div class="mb-3">
                        <label data-fr="Confirmer mot de passe" data-en="Confirm password" data-ar="تأكيد كلمة المرور">
                            Confirmer mot de passe
                        </label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>

                    <!-- Date de naissance -->
                    <div class="mb-3">
                        <small id="dateError" class="text-danger"
                               data-fr="Âge minimum : 25 ans"
                               data-en="Minimum age: 25"
                               data-ar="الحد الأدنى للعمر: 25 سنة"></small>
                        <label data-fr="Date de naissance" data-en="Date of Birth" data-ar="تاريخ الميلاد">Date de naissance</label>
                        <input type="date" id="dob" name="dob" class="form-control" onblur="verifAge()" required>
                    </div>

                    <!-- Captcha -->
                    <div class="mb-3">
                        <label>
                            <span class="captcha-text" data-fr="Captcha" data-en="Captcha" data-ar="كود التحقق">Captcha</span> : <?php echo $nb1 . " + " . $nb2; ?> = ?
                        </label>
                        <input type="text" name="captcha" class="form-control" required>
                    </div>

                    <!-- Bouton -->
                     <button type="button" class="btn btn-primary w-100 mb-2"
                        data-fr="Retour" data-en="Back" data-ar="عودة"
                        onclick="window.location.href='login.php'">
                        Retour
                    </button>
                    
                    <button type="submit" id="btnSubmit" name="ok"
                            class="btn btn-success w-100" disabled>
                        <span data-fr="Enregistrer" data-en="Register" data-ar="تسجيل">
                            Enregistrer
                        </span>
                    </button>
                    

                </form>
            </div>

        </div>
    </div>
</div>

<script>
const btn = document.getElementById("btnSubmit");

function updateButton() {
    const errors = document.querySelectorAll(".text-danger");
    btn.disabled = [...errors].some(e => e.textContent !== "");
}

/* ===== VALIDATION FUNCTIONS ===== */
function verifCin() {
    let lang = localStorage.getItem("lang") || "fr";

    if (cin.value.length == 8 && !isNaN(cin.value)) {
        cinError.textContent = "";
    } else {
        cinError.textContent = cinError.dataset[lang];
    }

    updateButton();
}

function verifNom() {
    let lang = localStorage.getItem("lang") || "fr";
    let valide = true;

    if (nom.value.trim() === "") {
        valide = false;
    }

    for (let i = 0; i < nom.value.length; i++) {
        let c = nom.value[i];
        if (!( (c >= 'A' && c <= 'Z') || (c >= 'a' && c <= 'z') )) {
            valide = false;
        }
    }

    nomError.textContent = valide ? "" : nomError.dataset[lang];
    updateButton();
}

function verifPrenom() {
    let lang = localStorage.getItem("lang") || "fr";
    let valide = true;

    if (prenom.value.trim() === "") {
        valide = false;
    }

    for (let i = 0; i < prenom.value.length; i++) {
        let c = prenom.value[i];

        if (!((c >= 'A' && c <= 'Z') || (c >= 'a' && c <= 'z'))) {
            valide = false;
        }
    }

    prenomError.textContent = valide ? "" : prenomError.dataset[lang];
    updateButton();
}

function verifTel() {
    let lang = localStorage.getItem("lang") || "fr";
    let valide = true;

    if (tel.value.length !== 8) {
        valide = false;
    }

    for (let i = 0; i < tel.value.length; i++) {
        let c = tel.value[i];

        if (!(c >= '0' && c <= '9')) {
            valide = false;
        }
    }

    telError.textContent = valide ? "" : telError.dataset[lang];
    updateButton();
}

function verifEmail() {
    let lang = localStorage.getItem("lang") || "fr";

    if (email.value.includes("@") && email.value.includes(".")) {
        emailError.textContent = "";
    } else {
        emailError.textContent = emailError.dataset[lang];
    }

    updateButton();
}

function verifMdp() {
    let lang = localStorage.getItem("lang") || "fr";

    let mdp = password.value;

    let maj = 0;
    let min = 0;
    let chiffre = 0;
    let special = 0;

    for (let i = 0; i < mdp.length; i++) {
        let c = mdp[i];

        if (c >= 'A' && c <= 'Z') maj++;
        else if (c >= 'a' && c <= 'z') min++;
        else if (c >= '0' && c <= '9') chiffre++;
        else special++;
    }

    if (
        mdp.length >= 8 &&
        maj >= 2 &&
        min >= 2 &&
        chiffre >= 2 &&
        special >= 2
    ) {
        mdpError.textContent = "";
    } else {
        mdpError.textContent = mdpError.dataset[lang];
    }

    updateButton();
}

function verifAge() {
    const birth = new Date(dob.value);
    const today = new Date();
    let age = today.getFullYear() - birth.getFullYear();
    const m = today.getMonth() - birth.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < birth.getDate())) age--;
    dateError.textContent = age >= 25 ? "" : dateError.dataset[localStorage.getItem("lang") || "fr"];
    updateButton();
}

/* ===== LANGUAGE SWITCH ===== */
function changeLanguage(lang) {
    localStorage.setItem("lang", lang);

    // change all texts with data-fr
    document.querySelectorAll("[data-fr]").forEach(el => {
        // do not overwrite error messages if empty
        if(!el.classList.contains("text-danger") || el.textContent !== "") {
            el.innerText = el.dataset[lang];
        }
    });

    document.body.dir = (lang === "ar") ? "rtl" : "ltr";
    document.documentElement.lang = lang;
}

const savedLang = localStorage.getItem("lang") || "fr";
changeLanguage(savedLang);
</script>

</body>
</html>