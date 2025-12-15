<?php
    require_once('./Models/Commentaire.php');

    class CommentaireController{
        private $connexion;

        public function __construct($connexion){
            $this->connexion = $connexion ;
        }

        public function commenterPublication($id, $contenu){
            if(!isset($_SESSION['utilisateur'])){
                http_response_code(403);
                exit;
            }

            $idUtilisateur  = Utilisateur::getId($_SESSION['utilisateur']['pseudo'], $this->connexion) ;
            $idPublication  = $id ?? null ;
            $contenuCommentaire = $contenu ?? null;
            Commentaire::commenterPublication($this->connexion, $idPublication, $idUtilisateur, $contenuCommentaire);
        }
    }
?>
