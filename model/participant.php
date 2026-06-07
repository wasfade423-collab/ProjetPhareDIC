<?php
    class Participant{
        public $id;
        public $age;
        public $nom;
        public $prenom;
        public $date_naissance;
        public $sexe;
        public $photo;
        public $niveau_etudes;
        public $competences;
        public $biographie;
        public $inscription_date;
        public $dbconnect;

        public function __construct($id, $nom, $prenom, $age, $date_naissance, $sexe, $niveau_etudes, $competences, $biographie, $photo, $inscription_date){

            $this->id             = $id;
            $this->nom        = $nom;
            $this->prenom     = $prenom;
            $this->age  = $age;
            $this->date_naissance = $date_naissance;
            $this->sexe        = $sexe;
            $this->photo          = $photo;
            $this->niveau_etudes = $niveau_etudes;
            $this->competences = $competences;
            $this->biographie = $biographie;
            $this->inscription_date = $inscription_date;

        }
    }
?>