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

    
    
    public static function getPublications($connexion, $dateLimite = null)
    {
        if ($dateLimite === null) {
            $dateLimite = date('Y-m-d H:i:s');
        }
            // Récupérer les IDs déjà chargés dans la session
        $idDejaCharge = $_SESSION['feed'] ?? [];
        $idDejaCharge = array_column($idDejaCharge, 'id_publication');

        // Préparer la clause NOT IN seulement si on a des IDs
        $notInSql1 = '';
        $notInSql2 = '';
        $paramsNotIn1 = [];
        $paramsNotIn2 = [];
        if (!empty($idDejaCharge)) {
            $placeholders = implode(',', array_fill(0, count($idDejaCharge), '?'));
            $notInSql1 = "AND p.id_publication NOT IN ($placeholders)";
            $notInSql2 = "AND p.id_publication NOT IN ($placeholders)";
            $paramsNotIn1 = $idDejaCharge;
            $paramsNotIn2 = $idDejaCharge;
        }
        try {
            $id = Utilisateur::getId($_SESSION['utilisateur']['pseudo'], $connexion);
            $sql = "    SELECT * FROM (  
        (SELECT p.id_publication, p.contenu, p.date_publication, p.lien, COALESCE(u.pseudo, 'unknown') AS pseudo,    
                (SELECT COUNT(*) FROM LikePublication l WHERE l.id_publication = p.id_publication) AS nbLike, (SELECT COUNT(*) FROM Commentaire c WHERE c.id_publication = p.id_publication) AS nbCommentaire, 
                EXISTS (
                    SELECT 1 
                    FROM EtreAmis e2 
                    WHERE e2.id_utilisateur2 = ? 
                      AND e2.id_utilisateur1 = p.id_utilisateur 
                      AND e2.statut = 'ami'
                ) AS sontAmis, ExistS (
                    SELECT 1 
                    FROM LikePublication l2 
                    WHERE l2.id_publication = p.id_publication 
                      AND l2.id_utilisateur = ?
                ) AS aLikePublication,
                Exists (
                    SELECT 1 
                    FROM Commentaire c2 
                    WHERE c2.id_publication = p.id_publication 
                      AND c2.id_utilisateur = ?
                ) AS aCommenterPublication,
                Exists (
                    SELECT 1
                    FROM Messages m
                    WHERE m.idExpe = ?
                      AND m.idDest = p.id_utilisateur 
                ) AS aEnvoyerMessage 
            FROM Publication p
            JOIN Utilisateur u ON p.id_utilisateur = u.id_utilisateur
            JOIN EtreAmis e ON p.id_utilisateur = e.id_utilisateur2 and e.id_utilisateur1 = ? and e.statut='ami'
            WHERE p.id_utilisateur != ? and p.date_publication < ? and p.id_publication $notInSql1
            Order BY p.date_publication DESC
            LIMIT 85) 
    UNION ALL
            (SELECT p.id_publication, p.contenu, p.date_publication, p.lien, COALESCE(u.pseudo, 'unknown') AS pseudo,    
                (SELECT COUNT(*) FROM LikePublication l WHERE l.id_publication = p.id_publication) AS nbLike, (SELECT COUNT(*) FROM Commentaire c WHERE c.id_publication = p.id_publication) AS nbCommentaire, 
                EXISTS (
                    SELECT 1 
                    FROM EtreAmis e2 
                    WHERE e2.id_utilisateur2 = ? 
                      AND e2.id_utilisateur1 = p.id_utilisateur 
                      AND e2.statut = 'ami'
                ) AS sontAmis, ExistS (
                    SELECT 1 
                    FROM LikePublication l2 
                    WHERE l2.id_publication = p.id_publication 
                      AND l2.id_utilisateur = ?
                ) AS aLikePublication,
                Exists (
                    SELECT 1 
                    FROM Commentaire c2 
                    WHERE c2.id_publication = p.id_publication 
                      AND c2.id_utilisateur = ?
                ) AS aCommenterPublication,
                Exists (
                    SELECT 1
                    FROM Messages m
                    WHERE m.idExpe = ? 
                      AND m.idDest = p.id_utilisateur 
                ) AS aEnvoyerMessage 
            FROM Publication p
            JOIN Utilisateur u ON p.id_utilisateur = u.id_utilisateur
            WHERE p.id_utilisateur != ? and u.privee = 0 and not exists (
                    SELECT 1 
                    FROM EtreAmis e2 
                    WHERE e2.id_utilisateur1 = ? 
                      AND e2.id_utilisateur2 = p.id_utilisateur 
                      AND e2.statut = 'ami'
                ) and p.date_publication < ? and p.id_publication $notInSql2
            Order BY p.date_publication DESC
             LIMIT 15) 
    ) AS feed 
    ORDER BY date_publication DESC
    LIMIT 100; ";
    $params = [
            $id, $id, $id, $id, $id, $id, $dateLimite,
            ...$paramsNotIn1,
            $id, $id, $id, $id, $id, $id, $dateLimite,
            ...$paramsNotIn2
        ];

            $stmt = $connexion->prepare($sql);

            $stmt->execute($params);
            $publications = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($publications as $key => $publication) {
                $publications[$key]['like'] = Like::aLikePublication(
                    $connexion,
                    $publication['id_publication'],
                    Utilisateur::getId($_SESSION['utilisateur']['pseudo'], $connexion)
                );
                $publications[$key]['score'] = self::calculerScore($publication['nbLike'], $publication['nbCommentaire'], $publication['sontAmis'], $publication['aLikePublication'], $publication['aCommenterPublication'], $publication['aEnvoyerMessage'], $publication['date_publication']);
            }
            usort($publications, function ($a, $b) {
                return $b['score'] <=> $a['score'];
            });
            if(!isset($_SESSION['feed'])) {
                $_SESSION['feed'] = $publications;
                $_SESSION['feedIndex'] = 0;
            }
            

        } catch (PDOException $e) {
            echo "<p>Error while fetching posts : " . $e->getMessage() . "</p>";
            $publications = [];
        }
        return array_slice($publications, 0, 14);
    }

    private static function calculerScore($nbLike, $nbCommentaire, $sontAmis, $aLikePublication, $aCommenterPublication, $aEnvoyerMessage, $datePublication)
    {
        
    $ageHours = (time() - strtotime($datePublication)) / 3600;
    $likeScore = min(0.9 * log($nbLike + 1), 8);  
    $commentScore = min(1.5 * log($nbCommentaire + 1), 8); 

    return
        ($sontAmis ? 8 : 0)
        + ($aEnvoyerMessage ? 3 : 0)
        + ($aCommenterPublication ? 2 : 0)
        + ($aLikePublication ? 1 : 0)
        + $likeScore
        + $commentScore
        - ($ageHours * 0.25);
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
