<?php
require_once __DIR__ . "/../config/connexion.php";

class CRUD_dossier_candidat {
    private $pdo;

    public function __construct() {
        $this->pdo = (new Connexion())->getPDO();
    }

    public function exists($cid) {
        $stmt = $this->pdo->prepare(
            "SELECT id FROM dossier_candidat WHERE candidat_id=?"
        );
        $stmt->execute([$cid]);
        return $stmt->rowCount() > 0;
    }

    public function add($d) {
        $sql = "INSERT INTO dossier_candidat
        (candidat_id, specialite, date_diplome, moy_1, moy_2, moy_3, moy_bac, score, diplome)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $d->getCandidatId(),
            $d->getSpecialite(),
            $d->getDateDiplome(),
            $d->getMoy1(),
            $d->getMoy2(),
            $d->getMoy3(),
            $d->getMoyBac(),
            $d->getScore(),
            $d->getDiplome()
        ]);
    }

    public function update($d) {
    $sql = "UPDATE dossier_candidat SET
        specialite = ?,
        date_diplome = ?,
        moy_1 = ?,
        moy_2 = ?,
        moy_3 = ?,
        moy_bac = ?,
        score = ?,
        diplome = ?
        WHERE candidat_id = ?";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([
        $d->getSpecialite(),
        $d->getDateDiplome(),
        $d->getMoy1(),
        $d->getMoy2(),
        $d->getMoy3(),
        $d->getMoyBac(),
        $d->getScore(),
        $d->getDiplome(),    
        $d->getCandidatId()    
    ]);
}

}