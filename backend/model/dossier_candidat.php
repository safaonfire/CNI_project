<?php
class DossierCandidat {
    protected $id;
    protected $candidat_id;
    protected $specialite;
    protected $date_diplome;
    protected $moy1;
    protected $moy2;
    protected $moy3;
    protected $moy_bac;
    protected $score;
    protected $diplome;

    public function __construct(
        $candidat_id,
        $specialite,
        $date_diplome,
        $moy1,
        $moy2,
        $moy3,
        $moy_bac,
        $score,
        $diplome
    ) {
        $this->candidat_id = $candidat_id;
        $this->specialite = $specialite;
        $this->date_diplome = $date_diplome;
        $this->moy1 = $moy1;
        $this->moy2 = $moy2;
        $this->moy3 = $moy3;
        $this->moy_bac = $moy_bac;
        $this->score = $score;
        $this->diplome = $diplome;
    }
    /**
     * Get the value of candidat_id
     */ 
    public function getCandidatId() {
        return $this->candidat_id;
    }

    /**
     * Set the value of candidat_id
     * @return self
     */ 
    public function setCandidatId($candidat_id) {
        $this->candidat_id = $candidat_id;
        return $this;
    }

    /**
     * Get the value of specialite
     */ 
    public function getSpecialite() {
        return $this->specialite;
    }

    /**
     * Set the value of specialite
     * @return self
     */ 
    public function setSpecialite($specialite) {
        $this->specialite = $specialite;
        return $this;
    }

    /**
     * Get the value of date_diplome
     */ 
    public function getDateDiplome() {
        return $this->date_diplome;
    }

    /**
     * Set the value of date_diplome
     * @return self
     */ 
    public function setDateDiplome($date_diplome) {
        $this->date_diplome = $date_diplome;
        return $this;
    }

    /**
     * Get the value of moy1
     */ 
    public function getMoy1() {
        return $this->moy1;
    }

    /**
     * Set the value of moy1
     * @return self
     */ 
    public function setMoy1($moy1) {
        $this->moy1 = $moy1;
        return $this;
    }

    /**
     * Get the value of moy2
     */ 
    public function getMoy2() {
        return $this->moy2;
    }

    /**
     * Set the value of moy2
     * @return self
     */ 
    public function setMoy2($moy2) {
        $this->moy2 = $moy2;
        return $this;
    }

    /**
     * Get the value of moy3
     */ 
    public function getMoy3() {
        return $this->moy3;
    }

    /**
     * Set the value of moy3
     * @return self
     */ 
    public function setMoy3($moy3) {
        $this->moy3 = $moy3;
        return $this;
    }

    /**
     * Get the value of moy_bac
     */ 
    public function getMoyBac() {
        return $this->moy_bac;
    }

    /**
     * Set the value of moy_bac
     * @return self
     */ 
    public function setMoyBac($moy_bac) {
        $this->moy_bac = $moy_bac;
        return $this;
    }

    /**
     * Get the value of score
     */ 
    public function getScore() {
        return $this->score;
    }

    /**
     * Set the value of score
     * @return self
     */ 
    public function setScore($score) {
        $this->score = $score;
        return $this;
    }


    /**
     * Get the value of diplome
     */ 
    public function getDiplome()
    {
        return $this->diplome;
    }

    /**
     * Set the value of diplome
     *
     * @return  self
     */ 
    public function setDiplome($diplome)
    {
        $this->diplome = $diplome;

        return $this;
    }
}
?>
