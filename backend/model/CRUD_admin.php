<?php
require_once __DIR__ . "/../config/connexion.php";

class CRUD_admin {
    private $pdo;

    public function __construct() {
        $this->pdo = (new Connexion())->getPDO();
    }

    public function findByCin($cin) {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM admin WHERE cin = :cin LIMIT 1"
        );
        $stmt->execute(['cin' => $cin]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>