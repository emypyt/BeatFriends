<?php
require_once("./Models/Publication.php");
require_once("./Models/Utilisateur.php");

class PublicationController
{

    private $connexion;

    public function __construct($connexion)
    {
        $this->connexion = $connexion;
    }

    public function creerPublication()
    {
        $msgContenu = null;
        $msgLien = null;
        $msgImage = null;
        $nomImage = null;

        if (!empty($_POST)) {

            $msgContenu = Publication::verifierContenu($_POST['contenu']);
            $msgLien = Publication::verifierLien($_POST['lien']);

            //Vérification de l'image
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
                $msgImage = Publication::verifierImage($_FILES['photo']);
            }

            $id = Utilisateur::getId($_SESSION['utilisateur']['pseudo'], $this->connexion);

            if (empty($msgContenu) && empty($msgLien) && empty($msgImage)) {

                if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                    $nomImage = uniqid() . "_" . $_FILES['photo']['name'];
                    move_uploaded_file(
                        $_FILES['photo']['tmp_name'],
                        "./img/" . $nomImage
                    );
                }

                $id = Utilisateur::getId($_SESSION['utilisateur']['pseudo'], $this->connexion);

                $_SESSION['publication'] = [
                    'contenu' => trim($_POST['contenu']),
                    'utilisateur' => $id,
                    'image' => $nomImage,
                    'lien' => trim($_POST['lien']),
                ];

                Publication::enregistrerBDD(
                    trim($_POST['contenu']),
                    $id,
                    $nomImage,
                    trim($_POST['lien']),
                    $this->connexion
                );
                
                header("Location: /profil/".$_SESSION['utilisateur']['pseudo']);
                exit();
            }
        }

        require './Views/creaPublication.php';
        exit();
    }

    public function suppPublication()
    {
        $idPublication = $_GET["id"];
        Publication::suppBDD($idPublication,$this->connexion);

    }
}
