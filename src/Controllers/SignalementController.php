<?php
//header('Content-Type: application/json');

require_once("./Models/Signalement.php");
require_once("./Models/Utilisateur.php");

class SignalementController
{
    private $connexion;

    public function __construct($connexion)
    {
        $this->connexion = $connexion;
    }

    public function signaler($idPublication)
    {
        if (!isset($_SESSION['utilisateur'])) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Not logged in']);
            return;
        }

        $data = json_decode(file_get_contents("php://input"), true);
        $raison = $data['raison'] ?? null;
        $pseudo = $_SESSION['utilisateur']['pseudo'];

        $erreur = Signalement::verifierRaison($raison);
        if ($erreur !== null) {
            echo json_encode(['success' => false, 'message' => $erreur]);
            return;
        }

        $idUtilisateur = Utilisateur::getId($pseudo, $this->connexion);

        if (Signalement::aDejaSignale($this->connexion, $idPublication, $idUtilisateur)) {
            echo json_encode([
                'success' => false,
                'message' => 'You already reported this publication'
            ]);
            return;
        }

        Signalement::enregistrerBDD($idPublication, $idUtilisateur, $raison, $this->connexion);

        echo json_encode(['success' => true]);
    }

    public function getSignalements()
    {
        // Vérification admin
        if (!isset($_SESSION['utilisateur']) || $_SESSION['utilisateur']['pseudo'] !== 'admin') {
            http_response_code(403);
            echo "Forbidden";
            return;
        } 

        // Récupérer les tableaux de signalements
        $signalementsNonTraites = Signalement::getSignalementsNonTraites($this->connexion);
        $signalementsTraites = Signalement::getSignalementsTraites($this->connexion);
        $tousSignalements = Signalement::getTousSignalements($this->connexion);

        // Calculer les compteurs
        $nbSignalementsNonTraites = count($signalementsNonTraites);
        $nbSignalementsTraites = count($signalementsTraites);
        $nbSignalementsTotal = count($tousSignalements);

        // Passer tout à la vue
        require './Views/admin.php';
    }

    public function traiterSignalement($idSignalement)
    {
        if (!isset($_SESSION['utilisateur']) || $_SESSION['utilisateur']['pseudo'] !== 'admin') {
            http_response_code(403);
            echo "Forbidden";
            return;
        } 

        Signalement::ignorerSignalement($this->connexion, $idSignalement);
    }
}
