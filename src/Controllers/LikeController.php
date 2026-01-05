<?php
require_once("./Models/Like.php");
require_once("./Models/Utilisateur.php") ;
class LikeController{
    private $connexion ;

    public function __construct($connexion){
        $this->connexion = $connexion ;
    }

    public function toggleLike($id){
        if (!isset($_SESSION['utilisateur'])) {
            http_response_code(403);
            exit;
        }

        $idUtilisateur  = Utilisateur::getId($_SESSION['utilisateur']['pseudo'], $this->connexion) ;
        $idPublication  = $id ?? null ;

        if(Like::aLikePublication($this->connexion, $idPublication, $idUtilisateur)){
            Like::supprimerLikePublication($this->connexion, $idUtilisateur, $idPublication);
            echo "dislike" ;
        }
         else{
            Like::likerPublication($this->connexion, $idUtilisateur, $idPublication);
            echo "like" ;
        }
        
    }
}
