<?php 
require_once("./Models/Utilisateur.php") ;

class MessagerieController{
    private $connexion ;

    public function __construct($connexion){
        $this->connexion = $connexion ;
    }

    public function getMessagerie(){
        if(!isset($_SESSION['utilisateur'])){
            header('Location: /') ;
        }
        $id = Utilisateur::getId($_SESSION['utilisateur']['pseudo'], $this->connexion) ;
        $convs = Utilisateur::getConvs($id, $this->connexion);
        require "./Views/messagerie.php";

    }
}
?>