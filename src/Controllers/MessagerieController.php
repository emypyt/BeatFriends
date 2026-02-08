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
        exit ;

    }

    public function getConversation($pseudo){
        if(!isset($_SESSION['utilisateur'])){
            header('Location: /') ;
        }
        $id = Utilisateur::getId($_SESSION['utilisateur']['pseudo'], $this->connexion) ;
        $idDest = Utilisateur::getId($pseudo, $this->connexion) ;
        $conv = Utilisateur::getMessage($id, $idDest, $this->connexion);
        echo json_encode($conv) ;
        exit ;
    }
    
    public function envoyerMessage(){
        header('Content-Type: application/json');

        if (!isset($_SESSION['utilisateur'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Non authentifié']);
            exit;
        }

        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data || empty($data['pseudo']) || empty(trim($data['texte']))) {
            http_response_code(400);
            echo json_encode(['error' => 'Données invalides']);
            exit;
        }

        $pseudo = trim($data['pseudo']);
        $message = trim($data['texte']);

        $id = Utilisateur::getId($_SESSION['utilisateur']['pseudo'], $this->connexion);
        $idDest = Utilisateur::getId($pseudo, $this->connexion);

        if (!$idDest) {
            http_response_code(404);
            echo json_encode(['error' => 'Destinataire introuvable']);
            exit;
        }

        Utilisateur::envoyerMessage($id, $idDest, $message, $this->connexion);

        echo json_encode(['success' => true, 'contenu' => $message]);
        exit;
    }
}

?>