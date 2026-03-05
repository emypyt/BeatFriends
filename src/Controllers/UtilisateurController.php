<?php
require_once("./Models/Utilisateur.php");
require_once("./Models/publication.php");
class UtilisateurController{

    private $connexion ;

    public function __construct($connexion){
        $this->connexion = $connexion ;
    }

    public function login(){
        $msgChampVide = null ;
        $msgErreur = null ;
        if(!empty($_POST)){
            $id = $_POST["id"] ?? null;
            $mdp = $_POST["mdp"] ?? null;
            if(empty($id) || empty($mdp)){
                $msgChampVide = "Veuillez remplir tous les champs";
            }
            else{
                if(filter_var($_POST['id'], FILTER_VALIDATE_EMAIL)){
                    $typeCoor = "email" ;
                }
                else if(preg_match("/^0[0-9]{9}$/", $id)){
                    $typeCoor = "tel" ;
                }
                else{
                    $typeCoor = "pseudo" ;
                }
                $msgErreur = Utilisateur::verifierIdentifiant($id, $mdp ,$typeCoor, $this->connexion);
                if(empty($msgErreur)){
                    $utilisateur = Utilisateur::enregistrerUtilisateur($id, $typeCoor, $this->connexion);
                    $_SESSION['utilisateur'] = [
                        'nom' => $utilisateur->getNom() ,
                        'pseudo' => $utilisateur->getPseudo() ,
                        'coordonnees' => $utilisateur->getCoordonnees() ,
                        'dateNaissance' => $utilisateur->getDateNaiss() ,
                        'typeCoor' => $utilisateur->getTypeCoor(),
                        'prenom' => $utilisateur->getPrenom()
                    ];
                    header('Location: /home');
                    exit();
                }
            }
        }
        require './Views/connexion.php';
        exit();
    }

    public function creerCompte(){
        $msgNom = null ;
        $msgPseudo = null ;
        $msgNaiss = null ;
        $msgCoor = null ;

        if(!empty($_POST)){



            //Vérification du nom
            $msgNom = Utilisateur::verifierNom($_POST['nom']) ;

            //Vérification du pseudo
            $msgPseudo = Utilisateur::verifierPseudo($_POST['pseudo'], $this->connexion) ;

            //Vérification du contact
            $msgCoor = Utilisateur::verifierCoor($_POST['coordonnees'], $this->connexion) ;


            //Vérification de la date de naissance
            $msgNaiss = Utilisateur::verifierDateNaiss($_POST['dateNaiss']) ;


            if(empty($msgCoor) && empty($msgNaiss) && empty($msgNom) && empty($msgPseudo)){
                $_SESSION['utilisateur'] = [
                    'nom' => $_POST['nom'],
                    'pseudo' => $_POST['pseudo'],
                    'coordonnees' => $_POST['coordonnees'],
                    'dateNaiss' => $_POST['dateNaiss'],
                    'typeCoor' => filter_var($_POST['coordonnees'], FILTER_VALIDATE_EMAIL) ? 'email' : 'tel'
                ];
                if (!empty($_FILES['photoProfil']) && $_FILES['photoProfil']['error'] == UPLOAD_ERR_OK) {
                    $tempPath = $_SERVER['DOCUMENT_ROOT'] . "/img/temp_" . session_id() . "_" . $_FILES['photoProfil']['name'];
                    if (move_uploaded_file($_FILES['photoProfil']['tmp_name'], $tempPath)) {
                        $_SESSION['photoProfilTmp'] = [
                            'path' => $tempPath,
                            'original_name' => $_FILES['photoProfil']['name'],
                            'size' => $_FILES['photoProfil']['size']
                        ];
                    }
                } else {
                    $_SESSION['photoProfilTmp'] = null;
                }
                header("Location: /creerMDP") ;
                exit() ;
            }



        }

        require './Views/creaCompteInfo.php';
        exit();
    }

    private function moveProfilImage(){
        if (!empty($_SESSION['photoProfilTmp'])) {
            $file = $_SESSION['photoProfilTmp'];
            $tmpName = $file['path'];
            $fileType = mime_content_type($tmpName);
            if (!in_array($fileType, ['image/jpeg', 'image/png', 'image/webp'])) {
                die("Format d'image non autorisé.");
            }
            if ($file['size'] > 5 * 1024 * 1024) {
                die("Image trop volumineuse.");
            }
            $extension = pathinfo($file['original_name'], PATHINFO_EXTENSION);
            $safePseudo = preg_replace('/[^a-zA-Z0-9_-]/', '_', $_SESSION['utilisateur']['pseudo']);
            $destination = $_SERVER['DOCUMENT_ROOT'] . "/img/" . $safePseudo . "." . $extension;
            $imgDir = $_SERVER['DOCUMENT_ROOT'] . "/img/";
            if (!is_dir($imgDir)) {
                die("Le répertoire img n'existe pas: " . $imgDir);
            }
            if (!is_writable($imgDir)) {
                die("Le répertoire img n'est pas accessible en écriture: " . $imgDir);
            }
            if (!rename($tmpName, $destination)) {
                die("Erreur lors du déplacement de " . $tmpName . " vers " . $destination);
            }
            Utilisateur::updatePhotoProfil($this->connexion, $_SESSION['utilisateur']['pseudo'], $safePseudo . "." . $extension);
            unset($_SESSION['photoProfilTmp']);
        } elseif (!empty($_FILES['photoProfil']) && $_FILES['photoProfil']['error'] == UPLOAD_ERR_OK) {
            $file = $_FILES['photoProfil'];
            $tmpName = $file['tmp_name'];
            $fileType = mime_content_type($tmpName);
            if (!in_array($fileType, ['image/jpeg', 'image/png', 'image/webp'])) {
                die("Format d'image non autorisé.");
            }
            if ($file['size'] > 5 * 1024 * 1024) {
                die("Image trop volumineuse.");
            }
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $safePseudo = preg_replace('/[^a-zA-Z0-9_-]/', '_', $_SESSION['utilisateur']['pseudo']);
            $destination = $_SERVER['DOCUMENT_ROOT'] . "/img/" . $safePseudo . "." . $extension;
            $imgDir = $_SERVER['DOCUMENT_ROOT'] . "/img/";
            if (!is_dir($imgDir)) {
                die("Le répertoire img n'existe pas: " . $imgDir);
            }
            if (!is_writable($imgDir)) {
                die("Le répertoire img n'est pas accessible en écriture: " . $imgDir);
            }
            if (!move_uploaded_file($tmpName, $destination)) {
                die("Erreur lors de l'upload de " . $tmpName . " vers " . $destination);
            }
            Utilisateur::updatePhotoProfil($this->connexion, $_SESSION['utilisateur']['pseudo'], $safePseudo . "." . $extension);
        }
    }

    public function creerMDP(){
        $msgMDP = null ;
        if(!empty($_POST)){

            $msgMDP = Utilisateur::verifierMDP($_POST['mdp'], $_POST['confMDP']);


            if(empty($msgMDP)){
                $mdp = password_hash($_POST['mdp'], PASSWORD_DEFAULT);
                Utilisateur::enregistrerBDD($_SESSION['utilisateur']['nom'],
                        $_SESSION['utilisateur']['coordonnees'], $mdp,
                         $_SESSION['utilisateur']['dateNaiss'], $_SESSION['utilisateur']['typeCoor'], $_SESSION['utilisateur']['pseudo'],$this->connexion);
                        $this->moveProfilImage() ;
                header("Location: /editProfil/0");
                exit();
            }
        }
        require './Views/creaCompteMDP.php';

    }

    public function editProfil($updated){
        if (empty($_SESSION['utilisateur'])) {
            header('Location: /login');
            exit();
        }

        $erreur = false ;
        $pseudo = $_SESSION['utilisateur']['pseudo'] ?? null;
        $msgPseudo = null;

        if($_SESSION['utilisateur']['typeCoor'] == "email"){
            $email = $_SESSION['utilisateur']['coordonnees'] ?? null;
            $telephone = Utilisateur::getTelephoneAvecPseudo( $this->connexion, $_SESSION['utilisateur']['pseudo']);
        }
        else{
            $telephone = $_SESSION['utilisateur']['coordonnees'] ?? null;
            $email = Utilisateur::getEmailAvecPseudo( $this->connexion, $_SESSION['utilisateur']['pseudo']);
        }
        $photoProfil = '/img/' . Utilisateur::getPhotoProfil($pseudo, $this->connexion);
        $msgEmail = null;

        $isPrivee = Utilisateur::isPrivee(Utilisateur::getId($pseudo, $this->connexion), $this->connexion);
        $msgTelephone = null;
        $nom = $_SESSION['utilisateur']['nom'] ?? null;
        $prenom = $_SESSION['utilisateur']['prenom'] ?? null ;
        $dateNaissance = $_SESSION['utilisateur']['dateNaiss'] ?? null;
        $msgDateNaissance = null;

        $msgMDP = null;

    if(!empty($_POST)){
        $this->moveProfilImage() ;
        if(!empty($_POST['privacy'])){
            $typeCompte = $_POST['privacy']=="privee" ? 1 : 0 ;
            Utilisateur::updateTypeCompte($pseudo, $typeCompte, $this->connexion);
        }
        if (!empty($_POST['pseudo'])) {
            $nouvPseudo = $_POST['pseudo'] ;
            if($pseudo == $nouvPseudo){
                $msgPseudo = null ;
            }
             else {
                $msgPseudo = Utilisateur::verifierPseudo($_POST['pseudo'], $this->connexion) ;
                if ($msgPseudo == null) {
                    Utilisateur::updatePseudo($this->connexion, $pseudo, $nouvPseudo);
                    $_SESSION['utilisateur']['pseudo'] = $nouvPseudo;
                }
                else if ($_SESSION['utilisateur']['pseudo'] != $nouvPseudo) {
                    $erreur = true ;
                }
            }
        }
        if (!empty($_POST['prenom']) && $_POST['prenom'] != $prenom) {
            $nouvPrenom = $_POST['prenom'];
            Utilisateur::updatePrenom($this->connexion, $pseudo, $nouvPrenom);
            $_SESSION['utilisateur']['prenom'] = $nouvPrenom;
        }
        if (!empty($_POST['nom']) && $_POST['nom'] != $nom) {
            $nouvNom = $_POST['nom'];
            if ($nouvNom != $nom){
                Utilisateur::updateNom($this->connexion, $pseudo, $nouvNom);
                $_SESSION['utilisateur']['nom'] = $nouvNom;
            }
        }

        if(!empty($_POST['email'])){
            if($email != $_POST['email']){
                $nouvEmail = $_POST['email'] ;
                $msgEmail = Utilisateur::verifierCoor($_POST['email'], $this->connexion) ;
                if ($msgEmail == null) {
                    Utilisateur::updateEmail($this->connexion, $pseudo, $nouvEmail);
                    $_SESSION['utilisateur']['coordonnees'] = $nouvEmail ;
                    $_SESSION['utilisateur']['typeCoor'] = "email";
                }
                else {
                    $erreur = true ;
                }
            }
        }

        if(!empty($_POST['telephone'])){
            if($telephone != $_POST['telephone']){
                $nouvTelephone = $_POST['telephone'] ;
                $msgTelephone = Utilisateur::verifierCoor($_POST['telephone'], $this->connexion) ;
                if($msgTelephone == null){
                    Utilisateur::updateTelephone($this->connexion, $pseudo, $nouvTelephone);
                    $_SESSION['utilisateur']['coordonnees'] = $nouvTelephone;
                    $_SESSION['utilisateur']['typeCoor'] = "tel";
                }
                else {
                    $erreur = true ;
                }
            }
        }


        if (!empty($_POST['mdp1']) && !empty($_POST['mdp2'])) {
            $msgMDP = Utilisateur::verifierMDP($_POST['mdp1'], $_POST['mdp2']);
            if(empty($msgMDP)){
                Utilisateur::updateMdp($this->connexion, $pseudo, $_POST['mdp1']);
            }
        } else if (!empty($_POST['mdp1']) || !empty($_POST['mdp2'])){ //1 des 2 est vide
            $msgMDP = "Please enter the password again";
            $erreur = true ;
        }

        if (!empty($_POST['dateNaissance'])) {
            $nouvDateNaissance = $_POST['dateNaissance'];
            $msgDateNaissance = Utilisateur::verifierDateNaiss($_POST['dateNaissance']);
            if ($nouvDateNaissance != $dateNaissance && $msgDateNaissance == null){
                Utilisateur::updateDateNaissance($this->connexion, $pseudo, $nouvDateNaissance);
                $_SESSION['utilisateur']['dateNaiss'] = $nouvDateNaissance;
            }
            elseif($_SESSION['utilisateur']['dateNaiss'] != $_POST['dateNaissance']){
                $erreur = true ;
            }




        }
        //var_dump($erreur);
        if($erreur == false){
            $_SESSION['update'] = "Your profile has been updated successfully!";
            header('Location: /profil/' . $_SESSION['utilisateur']['pseudo']);
            exit();
        }

    }


        require './Views/editProfil.php';
        exit();
    }

    public function profil($pseudo){
        if(empty($_SESSION['utilisateur'])){
            header("Location: /login") ;
        }
        $publications = Publication::getUserPublications($pseudo, $this->connexion);
        $utilisateur = Utilisateur::enregistrerUtilisateur($pseudo, "pseudo", $this->connexion);
        $photo = Utilisateur::getPhotoProfil($pseudo, $this->connexion);
        $nbPost = Utilisateur::getNbPost($pseudo, $this->connexion) ;
        $nbFollowers = Utilisateur::getNbFollowers($pseudo, $this->connexion) ;
        $nbFollowing = Utilisateur::getNbFollowing($pseudo, $this->connexion) ;
        $script = " <script src='/scripts/sabonner.js' defer></script>";
        $statut = utilisateur::getStatut($_SESSION['utilisateur']['pseudo'],$pseudo, $this->connexion) ;
        $button2 = "";
        $button3="";
        if ($pseudo == $_SESSION['utilisateur']['pseudo']) {
            $button = "<a href='/editProfil/0' class='bouton' id='btEditProfil'>Edit account</a>";
            $button2 = "<a href='/deconnexion' class='bouton deconnexion' id='deconnexion'>log out</a>";
            $button3 = "<button class='btsSuppPost'><i class='fa-solid fa-trash'></i></button>";

        } elseif (empty($statut)) {
            $statutInverse = Utilisateur::getStatut($pseudo, $_SESSION['utilisateur']['pseudo'],$this->connexion) ;
            if($statutInverse=="ami"){
                $button = "<button id='sabonner' class='bouton'>Follow back</button>";
            }
            else if($statutInverse=="en_attente"){
                $button = "<button id='sabonner' class='bouton'>Accept the invitation</button>";
            }
            else if(empty($statutInverse)){
                $button = "<button id='sabonner' class='bouton'>Follow</button>";
                if(Utilisateur::isPrivee(Utilisateur::getId($pseudo, $this->connexion), $this->connexion)){
                    $publications = "";
                }
            }

        } elseif ($statut == "en_attente") {
            $button = "<button class='bouton'>En attente</button>";
            $publications =null ;
        } elseif($statut == "ami") {
            $button = "<button id='desabonner' class='bouton'>Unfollow</button>";
        }else{
            header("Location: /index") ;
        }


        require './Views/profil.php';
        exit();
    }

    public function sabonner($pseudo){
        $idExpe = Utilisateur::getId($_SESSION['utilisateur']['pseudo'], $this->connexion);
        $idDest = Utilisateur::getId($pseudo, $this->connexion);
        $statut = Utilisateur::getStatut($_SESSION['utilisateur']['pseudo'], $pseudo, $this->connexion);

        if (empty($statut)){
            $res = Utilisateur::sabonner($this->connexion, $idExpe, $idDest);
        }

        $res = isset($res) ? $res : "deja_abonner";
        echo $res;
    }

    public function desabonner($pseudo){
        $idExpe = Utilisateur::getId($_SESSION['utilisateur']['pseudo'], $this->connexion);
        $idDest = Utilisateur::getId($pseudo, $this->connexion);
        $statut = Utilisateur::getStatut($_SESSION['utilisateur']['pseudo'], $pseudo, $this->connexion);
        if (!empty($statut)){
            $res = Utilisateur::desabonner($this->connexion, $idExpe, $idDest);
        }
        echo  $res ;

    }

    public function deconnexion(){
        session_destroy();
        header('Location: /');
        exit();
    }

    public function getImage($pseudo){
        $photo = Utilisateur::getPhotoProfil($pseudo, $this->connexion);
        if($photo){
            $filePath = $_SERVER['DOCUMENT_ROOT'] . '/img/' . $photo;
            if (file_exists($filePath)) {
                $fileInfo = pathinfo($filePath);
                $extension = strtolower($fileInfo['extension']);
                switch ($extension) {
                    case 'jpg':
                    case 'jpeg':
                        header('Content-Type: image/jpeg');
                        break;
                    case 'png':
                        header('Content-Type: image/png');
                        break;
                    case 'webp':
                        header('Content-Type: image/webp');
                        break;
                    default:
                        header('Content-Type: application/octet-stream');
                }
                readfile($filePath);
                exit();
            } else {
                http_response_code(404);
                echo "Image not found.";
                exit();
            }
        } else {
            http_response_code(404);
            echo "Image not found.";
            exit();
        }   
    }  


}

?>
