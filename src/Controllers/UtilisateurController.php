<?php
require_once("./Models/Utilisateur.php");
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
                        'typeCoor' => $utilisateur->getTypeCoor()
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
            $msgCoor = Utilisateur::verifierCoor($_POST['coordonnees']) ;


            //Vérification de la date de naissance
            $msgNaiss = Utilisateur::verifierDateNaiss($_POST['dateNaiss']) ;


            if(empty($msgCoor) && empty($msgNaiss) && empty($msgNom) && empty($msgPseudo)){
                $_SESSION['utilisateur'] = [
                    'nom' => $_POST['nom'],
                    'pseudo' => $_POST['pseudo'],
                    'coordonnees' => $_POST['coordonnees'],
                    'dateNaiss' => $_POST['dateNaiss'],
                    'typecoor' => filter_var($_POST['coordonnees'], FILTER_VALIDATE_EMAIL) ? 'email' : 'tel'
                ];
                header("Location: /creerMDP") ;
                exit() ;
            }



        }

        require './Views/creaCompteInfo.php';
        exit();
    }

    public function creerMDP(){
        $msgMDP = null ;
        var_dump($_SESSION['utilisateur']);
        if(!empty($_POST)){

            $msgMDP = Utilisateur::verifierMDP($_POST['mdp'], $_POST['confMDP']);


            if(empty($msgMDP)){
                $mdp = password_hash($_POST['mdp'], PASSWORD_DEFAULT);
                Utilisateur::enregistrerBDD($_SESSION['utilisateur']['nom'],
                        $_SESSION['utilisateur']['coordonnees'], $mdp,
                         $_SESSION['utilisateur']['dateNaiss'], $_SESSION['utilisateur']['typecoor'], $_SESSION['utilisateur']['pseudo'],$this->connexion);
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


        if ($updated!=null){
            echo '<p style="color: green;">Your profile has been updated successfully!</p>' ;
        }

        $pseudo = $_SESSION['utilisateur']['pseudo'] ?? null;
        $msgPseudo = null;

        if($_SESSION['utilisateur']['typecoor'] == "email"){
            $email = $_SESSION['utilisateur']['email'] ?? null;

        }
        else{
            $telephone = $_SESSION['utilisateur']['telephone'] ?? null;
        }

        $msgEmail = null;


        $msgTelephone = null;

        $nom = $_SESSION['utilisateur']['nom'] ?? null;
        $msgNom = null;

        $dateNaissance = $_SESSION['utilisateur']['dateNaiss'] ?? null;
        $msgDateNaissance = null;

        $msgMdp = null;


        if (!empty($_POST['pseudo'])) {
                $nouvPseudo = $_POST['pseudo'] ;
                $msgPseudo = Utilisateur::verifierPseudo($_POST['pseudo'], $this->connexion) ;
                if ($msgPseudo == null){
                    Utilisateur::updatePseudo($this->connexion, $pseudo, $nouvPseudo);
                    $_SESSION['utilisateur']['pseudo'] = $nouvPseudo;
                }
            }

            if (!empty($_POST['nom'])) {
                $nouvNom = $_POST['nom'];
                if ($nouvNom != $nom){
                   Utilisateur::updateNom($this->connexion, $pseudo, $nouvNom);
                    $_SESSION['utilisateur']['nom'] = $nouvNom;
                }
            }

            if(!empty($_POST['email'])){
                if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
                    $msgEmail = "Please enter a valid email";
                } else {
                    $nouvEmail = $_POST['email'];
                    if ($nouvEmail != $email){
                        Utilisateur::updateEmail($this->connexion, $pseudo, $nouvEmail);
                        $_SESSION['utilisateur']['email'] = $nouvEmail ;
                    }
                }
            }

            if(!empty($_POST['telephone'])){
                if(!preg_match("/^0[0-9]{9}$/", $_POST['telephone'])) {
                    $msgTelephone = "Please enter your phone number";
                } else {
                    $nouvTelephone = $_POST['telephone'];
                    if ($nouvTelephone != $telephone){
                        Utilisateur::updateTelephone($this->connexion, $pseudo, $nouvTelephone);
                        $_SESSION['utilisateur']['telephone'] = $nouvTelephone;
                    }
                }
            }


            if (!empty($_POST['mdp1']) && !empty($_POST['mdp2'])) {
                $msgMDP = Utilisateur::verifierMDP($_POST['mdp1'], $_POST['mdp2']);
                if(empty($msgMDP)){
                    Utilisateur::updateMdp($this->connexion, $pseudo, $msgMDP);
                    $_SESSION['utilisateur']['mdp'] = $msgMDP;
                }
            } else if (!empty($_POST['mdp1']) || !empty($_POST['mdp2'])){ //1 des 2 est vide
                $msgMdp = "Please enter the password again";
            }

            if (!empty($_POST['dateNaissance'])) {
                $nouvDateNaissance = $_POST['dateNaissance'];
                $msgDateNaissance = Utilisateur::verifierDateNaiss($_POST['dateNaissance']);
                if ($nouvDateNaissance != $dateNaissance && $msgDateNaissance == null){
                    Utilisateur::updateDateNaissance($this->connexion, $pseudo, $nouvDateNaissance);
                    $_SESSION['utilisateur']['dateNaissance'] = $nouvDateNaissance;
            }

            header('Location: /editProfil/1');
            exit();


        }

        require './Views/editProfil.php';
        exit();
    }

    public function profil($pseudo){
        if(empty($_SESSION['utilisateur'])){
            header("Location: /login") ;
        }


        $nbPost = Utilisateur::getNbPost($_SESSION['utilisateur']['pseudo'], $this->connexion) ;
        $nbFollowers = Utilisateur::getNbFollowers($_SESSION['utilisateur']['pseudo'], $this->connexion) ;
        $nbFollowing = Utilisateur::getNbFollowing($_SESSION['utilisateur']['pseudo'], $this->connexion) ;


        require './Views/profil.php' ;
    }
}

?>