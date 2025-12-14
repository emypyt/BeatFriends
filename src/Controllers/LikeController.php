<?php
require_once("./Models/Like.php");
class LikeController{
    private $connexion ;

    public function __construct($connexion){
        $this->connexion = $connexion ;
    }

    public function toggleLike(){
        error_log("debut");
        if (!isset($_SESSION['utilisateur'])) {
            http_response_code(403);
            exit;
        }

        $idUtilisateur  = $_SESSION['utilisateur']['id']; //jsp comment recuperer l'id de l'utilisateur
        $typeLike       = $_POST['typeLike'] ?? null;
        $idPublication  = $_POST['idPublication'] ?? null;
        $idCommentaire  = $_POST['idCommentaire'] ?? null;

        if ($typeLike == "publication") {
            if(Like::aLikePublication($this->connexion, $idUtilisateur, $idPublication)){
                Like::supprimerLikePublication($this->connexion, $idUtilisateur, $idPublication);
            }
            else{
                error_log("likay");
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
        require ('./Views/home.php');
    }
}