<?php
Class Publication
{
    private $contenu;
    private $date;
    private $utilisateur;
    private $image;
    private $lien;

    public function __construct($contenu, $date, $utilisateur, $image, $lien)
    {
        $this->contenu = $contenu;
        $this->date = $date;
        $this->utilisateur = $utilisateur;
        $this->image = $image;
        $this->lien = $lien;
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
            $nbCommentaires = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "<p>Error while fetching comments : " . $e->getMessage() . "</p>";
            $nbCommentaires = 0;
        }
        return $nbCommentaires;
    }

    public static function getPublications($connexion){
        try {
            $sql = "SELECT p.contenu, p.date_publication, p.lien, m.pseudo 
                    FROM publication p join membre m on (p.id_utilisateur = m.id_utilisateur)
                    ORDER BY p.date_publication ASC";
            $stmt = $connexion->prepare($sql);
            $stmt->execute();
            $publications = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "<p>Error while fetching posts : " . $e->getMessage() . "</p>";
            $publications = [];
        }
        return $publications;
    }


}
?>
