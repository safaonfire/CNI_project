<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <link rel="icon" href="images.jpg">

    <style>
        body {
            background: #121727ff; 
            color: #e0e0e0;
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
        }

        .navbar {
            background-color: #232b48; 
            padding: 1rem 2rem;
        }
        .navbar-brand {
            color: #ffffff !important;
            font-weight: 600;
            font-size: 1.3rem;
        }
        .btn-logout {
            background-color: #73C8D2;
            border: none;
            color: #fff;
        }

        .container {
            margin-top: 2rem;
        }

        label {
            color: #cfd8dc;
            font-weight: 500;
        }
        .form-select {
            background-color: #2a3550;
            color: #e0e0e0;
            border: 1px solid #3b4a6b;
        }
        .form-select:focus {
            background-color: #2a3550;
            color: #ffffff;
            border-color: #5dade2;
            box-shadow: none;
        }

        table {
            width: 100%;
            background-color: #2a3550; 
            color: #e0e0e0;
            border-collapse: collapse;
            margin-top: 1.5rem;
            border-radius: 8px;
            overflow: hidden;
        }
        table th {
            background-color: #3b4a6b;
            color: #fff;
            padding: 12px;
            text-align: left;
        }
        table td {
            border-bottom: 1px solid #3b4a6b;
            padding: 10px;
        }
        table tr:hover {
            background-color: #3c4d70;
        }

        .btn-accent {
            background-color: #39a0a0; 
            color: #fff;
            border: none;
        }
        .btn-accent:hover {
            background-color: #2c7a7a;
        }
        h1{
            color: white;
        }
    </style>
</head>
<body>
<br>
    <a href="logout.php" class="btn btn-outline-light btn-sm" style="float:right; margin-right:50px;">
            Se déconnecter
    </a>
<br>
<br>
<h1  style="text-align: center">Bienvenu Admin!</h1>

<div class="container">

    <!-- POSTE -->
    <label class="fw-bold">Poste</label><br>
    <br>
    <select id="poste" class="form-select mb-3">
        <option value="">-- Sélectionner --</option>
        <option value="ingenieur">Ingénieur</option>
        <option value="technicien">Technicien</option>
    </select>

    <!-- SPECIALITE INGENIEUR -->
    <select id="specIng" class="form-select mb-3" style="display:none">
        <option value="">-- Spécialité Ingénieur --</option>
        <option value="gestiondev">Gestion développement</option>
        <option value="securiteres">Sécurité réseaux</option>
    </select>

    <!-- SPECIALITE TECHNICIEN -->
    <select id="specTech" class="form-select mb-3" style="display:none">
        <option value="">-- Spécialité Technicien --</option>
        <option value="mec">Mécanique</option>
        <option value="elec">Électrique</option>
    </select>

    <!-- TABLE WILL APPEAR HERE -->
    <div id="result"></div>

</div>

<div class="container mt-5">

    <div class="row g-4">

        <div class="container d-flex justify-content-center flex-wrap mt-4" style="gap: 20px;">

            <a href="stats_candidats.php" class="text-decoration-none">
                <div class="espace">
                    <h5>Statistiques</h5><br>
                    <img src="—Pngtree—vector statistics icon_3876817.png" alt="Stats">
                </div>
            </a>

            <a href="candidats_comptes.php" class="text-decoration-none">
                <div class="espace">
                    <h5>Comptes candidats</h5><br>
                    <img src="compte-utilisateur-1.png" alt="Comptes">
                </div>
            </a>

        </div>

    </div>

</div>

<script>
const poste = document.getElementById("poste");
const specIng = document.getElementById("specIng");
const specTech = document.getElementById("specTech");
const result = document.getElementById("result");

poste.addEventListener("change", () => {
    specIng.style.display = "none";
    specTech.style.display = "none";
    result.innerHTML = "";

    if (poste.value === "ingenieur") specIng.style.display = "block";
    if (poste.value === "technicien") specTech.style.display = "block";
});

function loadCandidats(spec) {
    if (!spec) {
        result.innerHTML = "";
        return;
    }

    fetch("../backend/controller/admin/get_candidats.php?spec=" + spec)
        .then(res => res.text())
        .then(data => {
            result.innerHTML = data;
        });
}

specIng.addEventListener("change", () => loadCandidats(specIng.value));
specTech.addEventListener("change", () => loadCandidats(specTech.value));
</script>

</body>
</html>