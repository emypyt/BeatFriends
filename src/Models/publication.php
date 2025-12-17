<?php
require_once("./Models/Like.php");
require_once("./Models/Utilisateur.php");
Class Publication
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

    public static function getNbCommentaires($connexion, $idPublication){
        try{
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

    public static function getPublications($connexion){
        try {
            $sql = "SELECT p.contenu, p.id_publication, p.date_publication, p.lien, COALESCE(u.pseudo, 'unknown') AS pseudo
                    FROM Publication p join Utilisateur u on (p.id_utilisateur = u.id_utilisateur) 
                    ORDER BY p.date_publication ASC";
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

    public static function getProprietaire($connexion, $idPublication){
        $stmt = $connexion->prepare("SELECT id_utilisateur from Publication where id_publication = :idPublication");
        $stmt->execute(['idPublication' => $idPublication]);
        $utilisateur = $stmt->fetch(PDO::FETCH_COLUMN);
        return $utilisateur;
    }


}
?>
