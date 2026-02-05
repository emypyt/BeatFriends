<?php
    require_once('./Models/Commentaire.php');
    require_once('./Models/Utilisateur.php');

    class CommentaireController{
        private $connexion;

        public function __construct($connexion){
            $this->connexion = $connexion ;
        }

        public function commenterPublication($id){
            if(!isset($_SESSION['utilisateur'])){
                http_response_code(403);
                exit;
            }

            $data = json_decode(file_get_contents("php://input"), true); // Récupère les données JSON envoyées dans un tableau associatif
            $contenuCommentaire = $data['contenu'] ?? null;

            if(!$contenuCommentaire){
                http_response_code(400);
                exit;
            }
            

            $idUtilisateur  = Utilisateur::getId($_SESSION['utilisateur']['pseudo'], $this->connexion) ;
            $idPublication  = $id ?? null ;
            
            Commentaire::commenterPublication($this->connexion, $idPublication, $idUtilisateur, $contenuCommentaire);
            echo "success" ;
        }
        public function recupererCommentairesPublication($id){
            if(!isset($_SESSION['utilisateur'])){
                    http_response_code(403);
                    exit;
            }
            $idPublication  = $id ?? null ;
            $commentaires = Commentaire::getCommentairesAvecArticle($this->connexion, $idPublication);
            
            header('Content-Type: application/json'); //dit que ça renvoie du json
            echo json_encode($commentaires); //renvoie les commentaires en json
            
        }
        public function recupererNbCommentairesPublication($id){
            if(!isset($_SESSION['utilisateur'])){
                http_response_code(403);
                exit;
            }

            $nbCommentaires = Commentaire::getNbCommentairesAvecArticle(
                $this->connexion,
                $id
            );

            
            header('Content-Type: application/json');

            echo json_encode($nbCommentaires);
            
        }

        public function supprimerCommentaire($id, $idC){
            if(!isset($_SESSION['utilisateur'])){
                    http_response_code(403);
                    exit;
            }
            $idPublication  = $id ?? null ;
            $idCommentaire  = $idC ?? null ;
            $commentaires = Commentaire::supprimerCommentaire($this->connexion, $idPublication, $idCommentaire);
            echo "success" ;
        }
    }
?>
