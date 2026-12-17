<?php
require_once __DIR__ . "/../config/connexion.php";
require_once "candidat.php";

class CRUD_candidat {
    private $pdo;

    function __construct() {
        $con = new Connexion();
        $this->pdo = $con->getPDO();
    }

    function add(Candidat $candidat) {
        if ($this->find($candidat->getCin())) {
            die("Ce CIN existe déjà !");
        }

        // condition pour vérifier l'email
        if ($this->findEmail($candidat->getEmail())) {
            die("Cet email existe déjà !");
        }

        $sql = "INSERT INTO candidat (cin, nom, prenom, tel, email, mdp, ddn)
                VALUES (:cin, :nom, :prenom, :tel, :email, :mdp, :ddn)";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ":cin" => $candidat->getCin(),
            ":nom" => $candidat->getNom(),
            ":prenom" => $candidat->getPrenom(),
            ":tel" => $candidat->getTel(),
            ":email" => $candidat->getEmail(),
            ":mdp" => $candidat->getMdp(), 
            ":ddn" => $candidat->getDdn()
        ]);
    }

    function find($cin) {
        $sql = "SELECT * FROM candidat WHERE cin = :cin";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([":cin" => $cin]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    function findEmail($email) {
        $sql = "SELECT * FROM candidat WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([":email" => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>