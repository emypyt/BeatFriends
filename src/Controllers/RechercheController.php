<?php
require_once('./Models/Recherche.php');

class RechercheController
{
    private $connexion;

    public function __construct($connexion)
    {
        $this->connexion = $connexion;
    }

    public function rechercher($recherche, $selected)
    {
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
        if (!is_array($resultats)) {
            $resultats = [];
        }
        echo json_encode(array_values($resultats)) ;
    }

    public function callDeezerAPI($recherche){
        header("Content-Type: application/json");

        $param = str_replace('+', '/', $recherche);
        $url = "https://api.deezer.com/" . $param;

        $res = Recherche::callAPI($url);
        if(!is_array($res)){
            echo $res ;
            exit;
        }
        echo json_encode(array_values($res));
        exit;
    }
}
