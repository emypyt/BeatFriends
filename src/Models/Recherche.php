<?php

class Recherche
{

    public static function rechercherArtistesAPI($mot, $conn)
    {
        $data = self::callAPI("https://api.deezer.com/search/artist?q=" . urlencode($mot));
        $resultats = [];

        /*foreach ($data as $artiste) {
            $bf = self::rechercherArtisteBF($conn, $artiste['name']);
            $artiste['bf_profil'] = $bf ? $bf['id_utilisateur'] : null;
            $resultats[] = $artiste;
<<<<<<< HEAD
        }*/
        return $data;
=======
        }
        return $resultats;
>>>>>>> 293dba52403d737c7f2680c7bd5058c7fc8f6fa6
    }

    public static function rechercherSongsAPI($mot, $conn)
    {
        $data = self::callAPI("https://api.deezer.com/search/track?q=" . urlencode($mot));
        $resultats = [];

        /*foreach ($data as $song) {
            $bf = self::rechercherArtisteBF($conn, $song['artist']['name']);
            $song['bf_profil'] = $bf ? $bf['id_utilisateur'] : null;
            $resultats[] = $song;
<<<<<<< HEAD
        }*/

        return $data;
=======
        }
        return $resultats;
>>>>>>> 293dba52403d737c7f2680c7bd5058c7fc8f6fa6
    }

    public static function rechercherAlbumsAPI($mot, $conn)
    {
        $data = self::callAPI("https://api.deezer.com/search/album?q=" . urlencode($mot));
        $resultats = [];

        /*foreach ($data as $album) {
            $bf = self::rechercherArtisteBF($conn, $album['artist']['name']);
            $album['bf_profil'] = $bf ? $bf['id_utilisateur'] : null;
            $resultats[] = $album;
<<<<<<< HEAD
        }*/

        return $data;
    }

public static function callAPI($url)
{
    $response = @file_get_contents($url);
    if ($response === false) {
        return [];
=======
        }
        return $resultats;
    }

    private static function callAPI($url)
    {
        $response = file_get_contents($url);
        if ($response === false) return [];
        $json = json_decode($response, true);
        return $json['data'] ?? [];
>>>>>>> 293dba52403d737c7f2680c7bd5058c7fc8f6fa6
    }
    
    $data = json_decode($response, true);
    
    if (!isset($data['data']) || !is_array($data['data'])) {
        return $response;
    }

    return $data['data'];
}


    public static function rechercherMembres($mot, $conn)
    {
        $mot = '%' . trim($mot) . '%';

        $stmt = $conn->prepare("
            SELECT id_utilisateur, pseudo, prenom, nom, photo
            FROM Utilisateur
            WHERE pseudo LIKE ? OR prenom LIKE ? OR nom LIKE ?
        ");

        $stmt->execute([$mot, $mot, $mot]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private static function rechercherArtisteBF($conn, $nom)
    {
        $stmt = $conn->prepare("
            SELECT id_utilisateur 
            FROM Artiste 
            WHERE nom_scene = ?
        ");
        $stmt->execute([$nom]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
