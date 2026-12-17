<?php
require_once __DIR__ . "/../backend/config/connexion.php";
require_once __DIR__ . "/../backend/config/smtp.php";

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cin = trim($_POST['cin']);

    if (!empty($cin)) {
        // 1. Connect to DB
        $db = new Connexion();
        $pdo = $db->getPDO(); 

        // 2. Check CIN
        $stmt = $pdo->prepare("SELECT email FROM candidat WHERE cin = :cin");
        $stmt->execute(['cin' => $cin]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // 3. Generate new password
            $newPassword = bin2hex(random_bytes(4)); // 8 charactere

            // 4. Hash the password
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

            // 5. Update DB
            $update = $pdo->prepare("UPDATE candidat SET mdp = :mdp WHERE cin = :cin");
            $update->execute([
                'mdp' => $hashedPassword,
                'cin' => $cin
            ]);

            // 6. Send email using PHPMailer
            $mail = new PHPMailer(true);

            try {
                $mail->isSMTP();
                $mail->Host       = SMTP_HOST;
                $mail->SMTPAuth   = true;
                $mail->Username   = SMTP_USER;
                $mail->Password   = SMTP_PASS;
                $mail->SMTPSecure = SMTP_SECURE;
                $mail->Port       = SMTP_PORT;

                $mail->setFrom(SMTP_USER, SMTP_FROM_NAME);
                $mail->addAddress($user['email']);
                $mail->Subject = 'Votre nouveau mot de passe';
                $mail->Body = "Bonjour,\n\nVotre nouveau mot de passe est : $newPassword";

                $mail->send();
                $message = "<div class='alert alert-success text-center'>Un nouveau mot de passe a été envoyé à votre email.</div>";
            } catch (Exception $e) {
                $message = "<div class='alert alert-danger text-center'>Erreur lors de l'envoi de l'email: {$mail->ErrorInfo}</div>";
            }

        } else {
            $message = "<div class='alert alert-warning text-center'>CIN non trouvé.</div>";
        }
    } else {
        $message = "<div class='alert alert-warning text-center'>Veuillez saisir votre CIN.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap.min.css">
    <link rel="icon" href="images.jpg">
    <title>Nouveau mot de passe</title>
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
                    data-fr="Renouveler votre mot de passe"
                    data-en="Reset your password"
                    data-ar="تجديد كلمة المرور الخاصة بك">
                    Renouveler votre mot de passe
                </h2>

                <?php if (!empty($message)) echo $message; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label data-fr="CIN" data-en="CIN" data-ar="رقم التعريف">CIN</label>
                        <input type="text" name="cin" class="form-control" placeholder="CIN" required>
                    </div>

                    <button type="button" class="btn btn-primary w-100 mb-2"
                        data-fr="Retour" data-en="Back" data-ar="عودة"
                        onclick="window.location.href='login.php'">
                        Retour
                    </button>

                    <button type="submit" class="btn btn-success w-100"
                        data-fr="Envoyer un nouveau mot de passe"
                        data-en="Send new password"
                        data-ar="إرسال كلمة مرور جديدة">
                        Envoyer un nouveau mot de passe
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function changeLanguage(lang) {
    localStorage.setItem("lang", lang);
    document.querySelectorAll("[data-fr]").forEach(el => {
        el.innerText = el.dataset[lang];
    });
    document.body.dir = (lang === "ar") ? "rtl" : "ltr";
    document.documentElement.lang = lang;
}
const savedLang = localStorage.getItem("lang") || "fr";
changeLanguage(savedLang);
</script>

</body>
</html>