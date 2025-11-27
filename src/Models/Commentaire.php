<?php require_once('utils/header.php') ?>
<?php
Class Commentaire
{
    private $contenu;
    private $date;
    private $utilisateur;

    public function __construct($contenu, $date, $utilisateur)
    {
        $this->contenu = $contenu;
        $this->date = $date;
        $this->utilisateur = $utilisateur;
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

    function commenter($connexion, $idPublication, $idUtilisateur, $contenuCommentaire){
        try{
            $sql = "INSERT INTO Commentaire VALUES(:idPublication, :idUtilisateur, :contenuCommentaire, CURDATE())";
            $stmt = $connexion->prepare($sql);
            $stmt->execute(['idPublication' => $idPublication, 'idUtilisateur' => $idUtilisateur, 'contenuCommentaire' => $contenuCommentaire]);
        } catch (PDOException $e) {
            echo "<p>Error : " . $e->getMessage() . "</p>";
        }
    }

    function getCommentairesAvecArticle($connexion, $idPublication){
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


}
?>
<?php require_once('utils/footer.php') ?>