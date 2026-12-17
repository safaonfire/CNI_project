<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap.min.css">
    <style>
        .role-switch {
            position: relative;
            width: 240px;
            height: 40px;
            background: #e9ecef;
            border-radius: 30px;
            display: flex;
            align-items: center;
            padding: 5px;
            font-family: Arial, sans-serif;
        }

        .role-switch input {
            display: none;
        }

        .role-option {
            flex: 1;
            text-align: center;
            padding: 8px 0;
            cursor: pointer;
            z-index: 2;
            font-weight: 600;
            color: #1370fcff; 
            transition: color 0.3s;
        }

        .slider {
            position: absolute;
            top: 0;
            left: 0;
            width: 50%;
            height: 100%;
            background: #1c75fcff;
            border-radius: 30px;
            transition: all 0.3s ease;
            z-index: 1;
        }

        #admin:checked ~ .slider {
            left: calc(50% + 3px);
        }

        #candidat:checked ~ label[for="candidat"] {
            color: white;
        }

        #admin:checked ~ label[for="admin"] {
            color: white;
        }

        /* For Arabic (RTL) */
        .role-switch.rtl {
            direction: rtl;
        }

        .role-switch.rtl #admin:checked ~ .slider {
            left: 0;
        }

        .role-switch.rtl #candidat:checked ~ .slider {
            left: calc(50% + 3px);
        }
    </style>
    <link rel="icon" href="images.jpg">
    <title>Connexion - CNI</title>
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
        <div class="col-md-4">

            <div class="card shadow p-4">

                <h1 class="text-center mb-4"
                    data-fr="Connexion"
                    data-en="Login"
                    data-ar="تسجيل الدخول">
                    Connexion
                </h1>

                <form method="post" action="../backend/controller/login.php">

                    <!-- Role switch inside the form -->
                    <div class="d-flex justify-content-center my-4"> 
                        <div class="role-switch">
                            <input type="radio" name="role" id="candidat" value="candidat" checked>
                            <input type="radio" name="role" id="admin" value="admin">

                            <label for="candidat" class="role-option"
                                data-fr="Candidat"
                                data-en="Candidate"
                                data-ar="مرشح">
                                Candidat
                            </label>
                            <label for="admin" class="role-option"
                                data-fr="Admin"
                                data-en="Admin"
                                data-ar="مشرف">
                                Admin
                            </label>

                            <span class="slider"></span>
                        </div>
                    </div>

                    <!-- Login -->
                    <div class="mb-3">
                        <label for="login" class="form-label"
                               data-fr="Login"
                               data-en="Username"
                               data-ar="اسم المستخدم">
                            Login
                        </label>
                        <input type="text" class="form-control" id="login" name="login" placeholder="CIN" required>
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label"
                               data-fr="Mot de passe"
                               data-en="Password"
                               data-ar="كلمة المرور">
                            Mot de passe
                        </label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                    </div>

                    <!-- Buttons -->
                    <button type="submit" name="ok1" class="btn btn-primary w-100 mb-2" 
                            data-fr="Se connecter"
                            data-en="Sign in"
                            data-ar="دخول"> Se connecter 
                    </button> 
                    <button type="button" class="btn btn-success w-100 mb-2" onclick="window.location.href='create.php'" 
                            data-fr="Créer un compte"
                            data-en="Create account"
                            data-ar="إنشاء حساب"> Créer un compte 
                    </button> 

                    <div class="text-center mt-2">
                        <a href="nmdp.php" 
                        style="color: #0d6efd; text-decoration: none;"
                        onmousedown="this.style.color='red';"
                        onmouseup="this.style.color='#0d6efd';"
                        onmouseout="this.style.color='#0d6efd';"
                        data-fr="Mot de passe oublié !"
                        data-en="Forgot password!"
                        data-ar="نسيت كلمة المرور!">
                            Mot de passe oublié !
                        </a>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<script>
function changeLanguage(lang) {
    localStorage.setItem("lang", lang);
    document.querySelectorAll("[data-fr]").forEach(el => {
        el.textContent = el.dataset[lang];
    });
    document.body.dir = (lang === "ar") ? "rtl" : "ltr";
    document.documentElement.lang = lang;

    const roleSwitch = document.querySelector(".role-switch");
    if (roleSwitch) {
        if (lang === "ar") {
            roleSwitch.classList.add("rtl");
        } else {
            roleSwitch.classList.remove("rtl");
        }
    }
}
</script>

</body>
</html>