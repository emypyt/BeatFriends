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
                    $_SESSION['utilisateur'] = Utilisateur::enregistrerUtilisateur($id, $typeCoor, $this->connexion);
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
                         $_SESSION['utilisateur']['dateNaiss'], $_SESSION['utilisateur']['typecoor'], $this->connexion);
                header("Location: /home");
                exit();
            }
        }
        require './Views/creaCompteMDP.php';

    }
}

?>