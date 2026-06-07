<?php
include("model/model.php");

class Controller
{
    private $model;

    public function __construct()
    {
        $this->model = new Model();
    }

    public function main($page)
    {
        switch ($page) {
            case "form":
                include("vue/form.php");
                break;
            case "send":
                $this->traitement();
                break;
            case "list":
                $this->list();
                break;
            case "login":
                include("vue/login.php");
                break;
            case "adminLogin":
                $this->adminLogin();
                break;
            default:
                include("vue/form.php");
        }
    }
    private function traitement()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $nom = strip_tags($_POST["nom"]);
            $prenom = strip_tags($_POST["prenom"]);
            $ateliers = $_POST["ateliers"];

            $data = [];
            $errors = [];




            if (!isset($nom) || empty($nom)) {
                $errors["nom"] = "Vous devez remplir ce champ.";
            } elseif (strlen($nom) < 3) {
                $errors["nom"] = "Le nom doit avoir au moins 3 carcatères.";
            } else {
                $data["nom"] = $nom;
            }

            if (!isset($prenom) || empty($prenom)) {
                $errors["prenom"] = "Vous devez remplir ce champ.";
            } elseif (strlen($prenom) < 3) {
                $errors["prenom"] = "Le prenom doit avoir au moins 3 carcatères.";
            } else {
                $data["prenom"] = $prenom;
            }


            if (!isset($ateliers) || empty($ateliers)) {
                $errors["ateliers"] = "Vous devez cocher au moins 1 atelier.";
            } elseif (!is_array($ateliers) || count($ateliers) < 1 || count($ateliers) > 2) {
                $errors["ateliers"] = "Vous devez cocher au moins 1 ateliers et au plus 2.";
            } else {
                $ateliersOneLigne = implode(", ", $ateliers);
                $data["ateliers"] = $ateliersOneLigne;
            }


            if (is_string($_POST["Proposition"])) {
                $PropositionTexte = $_POST["Proposition"];
                if (empty($PropositionTexte) || $PropositionTexte == "") {
                    $errors["PropositionTexte"] = "Vous devez donner une Propositon.";
                } else {
                    $data["Proposition"] = $PropositionTexte;
                }
            } else {
                $audio = $_FILES["Proposition"];

                if (isset($audio) && $audio["error"] == UPLOAD_ERR_OK) {
                    $allowTypes = ["flac", "ogg", "aac", "amr", "m4a", "wav", "mp3"];
                    $extaudio = strtolower(pathinfo($audio["name"], PATHINFO_EXTENSION));
                    if (in_array($extaudio, $allowTypes)) {
                        if ($audio["size"] > 3 * 1024 * 1024) {
                            echo $errors['audio']  = "Fichier trop volumineux.";
                        } else {
                            $destination = "file/" . basename($audio["name"]);
                            $tmp = $audio["tmp_name"];
                            if (file_exists($destination)) {
                                $errors['audio']  = "Un fichier de même nom existe déjà.";
                            } else {
                                if (empty($errors)) {
                                    if (move_uploaded_file($tmp, $destination)) {
                                        $data["audio"] = $destination;
                                    }
                                }
                            }
                        }
                    } else {
                        $errors['audio']  = "Le fichier doit être un audio valide.";
                    }
                } else {
                    $errors['audio']  = "Vous devez uploader un fichier Audio.";
                }
            }

            // print_r($data);
            if (empty($errors)) {
                $data["dateAjout"] = date("Y-m-d H-i-s");
                if ($this->model->save($data)) {
                    $validat = true;
                    include("vue/form.php");
                }
            } else {
                include("vue/form.php");
            }
        }
    }

    private function adminLogin()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $username = strip_tags($_POST["username"]);
            $password = strip_tags($_POST["password"]);

            $data = [];
            $errors = [];




            if (!isset($username) || empty($username)) {
                $errors["username"] = "Vous devez remplir ce champ.";
            } elseif (strlen($username) < 3) {
                $errors["username"] = "Le Username doit avoir au moins 3 carcatères.";
            } else {
                $data["username"] = $username;
            }

            if (!isset($password) || empty($password)) {
                $errors["password"] = "Vous devez remplir ce champ.";
            } elseif (strlen($password) < 3) {
                $errors["password"] = "Le Password doit avoir au moins 3 carcatères.";
            } else {
                $data["password"] = $password;
            }

            if (empty($errors)) {
                if ($this->model->isAdmin($data)) {
                    $this->list();
                } else {
                    $validat = false;
                    include("vue/login.php");
                }
            } else {
                include("vue/login.php");
            }
        }
    }

    private function list()
    {
        $table = $this->model->read();
        // print_r($datas);
        if ($table == false || empty($table)) {
            $message = "Aucune donnée pour le moment.";
        }
        include("vue/list.php");
    }
}
