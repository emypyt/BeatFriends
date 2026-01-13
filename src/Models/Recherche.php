<?php

class Recherche
{

    public static function rechercherArtistesAPI($mot, $conn)
    {
        $mot = urlencode(trim($mot));
        $data = self::callAPI("https://api.deezer.com/search/artist?q=$mot");

        $resultats = [];

        foreach ($data as $artiste) {
            $bf = self::rechercherArtisteBF($conn, $artiste['name']);
            $artiste['bf_profil'] = $bf ? $bf['id_utilisateur'] : null;
            $resultats[] = $artiste;
        }

        return $resultats;
    }

    public static function rechercherSongsAPI($mot, $conn)
    {
        $mot = urlencode(trim($mot));
        $data = self::callAPI("https://api.deezer.com/search/track?q=$mot");

        $resultats = [];

        foreach ($data as $song) {
            $bf = self::rechercherArtisteBF($conn, $song['artist']['name']);
            $song['bf_profil'] = $bf ? $bf['id_utilisateur'] : null;
            $resultats[] = $song;
        }

        return $resultats;
    }

    public static function rechercherAlbumsAPI($mot, $conn)
    {
        $mot = urlencode(trim($mot));
        $data = self::callAPI("https://api.deezer.com/search/album?q=$mot");

        $resultats = [];

        foreach ($data as $album) {
            $bf = self::rechercherArtisteBF($conn, $album['artist']['name']);
            $album['bf_profil'] = $bf ? $bf['id_utilisateur'] : null;
            $resultats[] = $album;
        }

        return $resultats;
    }

    private static function callAPI($url)
    {
        $response = file_get_contents($url);
        $json = json_decode($response, true);
        return $json['data'] ?? [];
    }


    public static function rechercherMembres($mot, $conn)
    {
        $mot = '%' . trim($mot) . '%';

        $stmt = $conn->prepare("
            SELECT m.id_utilisateur, pseudo, prenom, nom, photo
            FROM Utilisateur u
            JOIN Membre m ON u.id_utilisateur = m.id_utilisateur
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
