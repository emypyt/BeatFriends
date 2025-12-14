<?php
require_once("./Models/Like.php");
class LikeController{
    private $connexion ;

    public function __construct($connexion){
        $this->connexion = $connexion ;
    }

    public function toggleLike(){

        if (!isset($_SESSION['idUtilisateur'])) {
            header('HTTP/1.1 403 Forbidden');
            exit;
        }

        $idUtilisateur  = $_SESSION['idUtilisateur'];
        $typeLike       = $_POST['typeLike'] ?? null;
        $idPublication  = $_POST['idPublication'] ?? null;
        $idCommentaire  = $_POST['idCommentaire'] ?? null;

        if ($typeLike == "publication") {
            if(Like::aLikePublication($this->connexion, $idUtilisateur, $idPublication)){
                Like::supprimerLikePublication($this->connexion, $idUtilisateur, $idPublication);
            }
            else{
                Like::likerPublication($this->connexion, $idUtilisateur, $idPublication);
            }
        } else if($typeLike == "commentaire"){
            if(Like::aLikeCommentaire($this->connexion, $idUtilisateur, $idCommentaire)){
                Like::supprimerLikeCommentaire($this->connexion, $idUtilisateur, $idCommentaire);
            }
            else{
                Like::likerCommentaire($this->connexion, $idUtilisateur, $idCommentaire);
            }
        }
        require './Views/home.php';
    }
}