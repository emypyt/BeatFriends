<?php
require_once('./Models/Recherche.php');

class RechercheController
{
    private $connexion;

    public function __construct($connexion)
    {
        $this->connexion = $connexion;
    }

    public function rechercher()
    {
        $recherche = $_POST['recherche'] ?? null;
        $selected = $_POST['selected'] ?? null;
        var_dump($recherche);
        $resultats = [];

        if (!empty($recherche) && !empty($selected)) {

            switch ($selected) {
                case 'Artists':
                    $resultats = Recherche::rechercherArtistesAPI($recherche, $this->connexion);
                    break;

                case 'Songs':
                    $resultats = Recherche::rechercherSongsAPI($recherche, $this->connexion);
                    break;

                case 'Albums':
                    $resultats = Recherche::rechercherAlbumsAPI($recherche, $this->connexion);
                    break;

                case 'People':
                    
                    $resultats = Recherche::rechercherMembres($recherche, $this->connexion);
                    break;
            }
        }

        require './Views/recherche.php';
    }
}
