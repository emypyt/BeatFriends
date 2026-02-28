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
            if($selected == "All"){
                $types = ['Artists', 'Songs', 'Albums', 'People'];
                foreach ($types as $type) {
                    switch ($type) {
                        case 'Artists':
                            $resultats = array_merge($resultats, Recherche::rechercherArtistesAPI($recherche, $this->connexion));
                            break;
                        case 'Songs':
                            $resultats = array_merge($resultats, Recherche::rechercherSongsAPI($recherche, $this->connexion));
                            break;
                        case 'Albums':
                            $resultats = array_merge($resultats, Recherche::rechercherAlbumsAPI($recherche, $this->connexion));
                            break;
                        case 'People':
                            $res = Recherche::rechercherMembres($recherche, $this->connexion);
                            if (is_array($res)) { //ajoute un champ "type" pour différencier les utilisateurs des résultats de l'api
                                foreach ($res as &$user) {
                                    $user['type'] = 'utilisateur';
                                }
                            }
                            $resultats = array_merge($resultats, $res);
                            break;
                    }
                }
            }else{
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
                        $res = Recherche::rechercherMembres($recherche, $this->connexion);
                        if (is_array($res)) {
                            foreach ($res as &$user) {
                                $user['type'] = 'utilisateur';
                            }
                        }
                        $resultats = $res;
                        break;
                }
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
