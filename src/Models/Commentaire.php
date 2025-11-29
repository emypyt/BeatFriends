<?php
Class Commentaire
{
    private $contenu;
    private $date;
    private $utilisateur;
    private $publication;

    public function __construct($contenu, $date, $utilisateur, $publication)
    {
        $this->contenu = $contenu;
        $this->date = $date;
        $this->utilisateur = $utilisateur;
        $this->publication = $publication;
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

    public function getPublication()
    {
        return $this->publication;
    }

    public static function getCommentairesAvecArticle($connexion, $idPublication){
        try {
            $sql = "SELECT c.id, c.contenu, c.id_publication, m.pseudo
                        FROM commentaire c JOIN membre m ON (c.id_utilisateur = m.id_utilisateur)
                        WHERE c.id_publication = :idPublication
                        ORDER BY c.date_commentaire ASC";
            $stmt = $connexion->prepare($sql);
            $stmt->execute(['idPublication' => $idPublication]);
            $commentaires = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "<p>Error while fetching comments : " . $e->getMessage() . "</p>";
            $commentaires = [];
        }
        return $commentaires;
    }

    public static function commenterPublication($connexion, $idPublication, $idUtilisateur, $contenuCommentaire){
        try{
            $sql = "INSERT INTO Commentaire VALUES(:idPublication, :idUtilisateur, :contenuCommentaire, CURDATE())";
            $stmt = $connexion->prepare($sql);
            $stmt->execute(['idPublication' => $idPublication, 'idUtilisateur' => $idUtilisateur, 'contenuCommentaire' => $contenuCommentaire]);
        } catch (PDOException $e) {
            echo "<p>Error : " . $e->getMessage() . "</p>";
        }
    }


}
?>
