<?php
header('Content-Type: application/json');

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
        // ⚠ Ne pas faire session_start() ici si déjà démarré dans index ou router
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

        // Vérifier si l'utilisateur a déjà signalé cette publication
        if (Signalement::aDejaSignale($this->connexion, $idPublication, $idUtilisateur)) {
            echo json_encode([
                'success' => false,
                'message' => 'You already reported this publication'
            ]);
            return;
        }

        // Enregistrer le signalement
        Signalement::enregistrerBDD($idPublication, $idUtilisateur, $raison, $this->connexion);

        echo json_encode(['success' => true]);
    }
}
