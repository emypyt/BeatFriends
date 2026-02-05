<?php

require_once("./Models/Like.php");
require_once("./Models/Utilisateur.php");
class Publication
{
    private $id;
    private $contenu;
    private $date;
    private $utilisateur;
    private $image;
    private $lien;


    public function __construct($id, $contenu, $date, $utilisateur, $image, $lien)
    {
        $this->id = $id;
        $this->contenu = $contenu;
        $this->date = $date;
        $this->utilisateur = $utilisateur;
        $this->image = $image;
        $this->lien = $lien;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getContenu()
    {
        return $this->contenu;
    }

    public function getDate()
    {
        return $this->date;
    }

    public function getUtilisateur()
    {
        return $this->utilisateur;
    }

    public function getImage()
    {
        return $this->image;
    }

    public function getLien()
    {
        return $this->lien;
    }

    public function setContenu($contenu)
    {
        $this->contenu = $contenu;
    }

    public function setImage($image)
    {
        $this->image = $image;
    }

    public function setLien($lien)
    {
        $this->lien = $lien;
    }

    public static function verifierContenu($contenu)
    {
        if (empty($contenu)) {
            return "Please enter your content";
        } else if (strlen($contenu) > 2000) {
            return "too much content";
        }
        return null;
    }

    public static function verifierLien($lien)
    {
        if (empty($lien)) {
            return "Please enter your link";
        } else if (strlen($lien) > 150) {
            return "the link is too long";
        }
        return null;
    }

    public static function verifierImage($image)
    {
        if ($image['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        $ext = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png'];

        if (!in_array($ext, $allowed)) {
            return "The photo must be jpg, jpeg or png";
        }

        if ($image['size'] > 25000000) {
            return "The image must be less than 25MB";
        }

        if ($image['error'] !== UPLOAD_ERR_OK) {
            return "Error during upload";
        }

        return null;
    }

    public static function enregistrerBDD($contenu, $utilisateur, $image, $lien, $connexion)
    {
        Publication::insertPublication($connexion, $utilisateur, $image, $lien, $contenu);
    }

    public static function insertPublication($conn, $utilisateur, $image, $lien, $contenu)
    {
        $stmt = $conn->prepare("INSERT into Publication(id_utilisateur, image, lien, contenu) VALUES(?,?,?,?);");
        $stmt->execute([$utilisateur, $image, $lien, $contenu]);
    }


    public static function suppPublication($id, $connexion)
    {
        Publication::deletePublication($id, $connexion);
    }
    public static function deletePublication($id, $conn)
    {
        $stmt = $conn->prepare("DELETE FROM Publication WHERE id_publication = :id");
        $stmt->execute(['id' => $id]);
        $deleted = $stmt->rowCount();
        error_log("Suppression de publication $id, lignes affectées: $deleted");
        return $deleted;
    }


    public static function getNbCommentaires($connexion, $idPublication)
    {
        try {
            $sql = "SELECT COUNT(c.id_commentaire) 
                FROM Commentaire c 
                WHERE id_publication = :idPublication";
            $stmt = $connexion->prepare($sql);
            $stmt->execute(['idPublication' => $idPublication]);
            $nbCommentaires = $stmt->fetch(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            echo "<p>Error while fetching comments : " . $e->getMessage() . "</p>";
            $nbCommentaires = 0;
        }
        return $nbCommentaires;
    }

    public static function getPublications($connexion)
    {
        try {
            $sql = "SELECT p.id_publication, p.contenu, p.date_publication, p.lien, COALESCE(u.pseudo, 'unknown') AS pseudo,
                COUNT(DISTINCT l.id_like) AS nbLike, COUNT(DISTINCT c.id_commentaire) AS nbCommentaire
            FROM Publication p
            JOIN Utilisateur u ON p.id_utilisateur = u.id_utilisateur
            LEFT JOIN LikePublication l ON p.id_publication = l.id_publication
            LEFT JOIN Commentaire c ON p.id_publication = c.id_publication
            GROUP BY p.id_publication, p.contenu, p.date_publication, p.lien, u.pseudo
            ORDER BY p.date_publication DESC; ";
            $stmt = $connexion->prepare($sql);
            $stmt->execute();
            $publications = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($publications as $key => $publication) {
                $publications[$key]['like'] = Like::aLikePublication(
                    $connexion,
                    $publication['id_publication'],
                    Utilisateur::getId($_SESSION['utilisateur']['pseudo'], $connexion)
                );
            }
        } catch (PDOException $e) {
            echo "<p>Error while fetching posts : " . $e->getMessage() . "</p>";
            $publications = [];
        }
        return $publications;
    }

    public static function getUserPublications($id, $connexion)
    {
        try {
            $sql = "   
        SELECT 
        p.contenu,
        p.id_publication,
        p.date_publication,
        p.lien,
        COALESCE(u.pseudo, 'unknown') AS pseudo,
        COUNT(DISTINCT l.id_like) AS nbLike,
        COUNT(DISTINCT c.id_commentaire) AS nbCommentaire
    FROM Publication p
    JOIN Utilisateur u 
        ON p.id_utilisateur = u.id_utilisateur
    LEFT JOIN LikePublication l 
        ON p.id_publication = l.id_publication  
    LEFT JOIN Commentaire c
        ON p.id_publication = c.id_publication
    GROUP BY p.id_publication, pseudo
    Having u.pseudo = ?
    ORDER BY p.date_publication DESC";
            $stmt = $connexion->prepare($sql);
            $stmt->execute([$id]);
            $publications = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($publications as $key => $publication) {
                $publications[$key]['like'] = Like::aLikePublication(
                    $connexion,
                    $publication['id_publication'],
                    Utilisateur::getId($_SESSION['utilisateur']['pseudo'], $connexion)
                );
            }
        } catch (PDOException $e) {
            echo "<p>Error while fetching posts : " . $e->getMessage() . "</p>";
            $publications = [];
        }
        return $publications;
    }
    public static function getProprietaire($connexion, $idPublication)
    {
        $stmt = $connexion->prepare("SELECT id_utilisateur from Publication where id_publication = :idPublication");
        $stmt->execute(['idPublication' => $idPublication]);
        $utilisateur = $stmt->fetch(PDO::FETCH_COLUMN);
        return $utilisateur;
    }
}
