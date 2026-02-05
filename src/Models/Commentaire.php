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
            $sql = "SELECT c.id_commentaire, c.contenu, c.id_publication, c.date_commentaire, u.pseudo
                        FROM Commentaire c JOIN Utilisateur u ON (c.id_utilisateur = u.id_utilisateur)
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

    public static function getNbCommentairesAvecArticle($connexion, $idPublication){
        try {
            $sql = "SELECT COUNT(c.id_commentaire) AS nbCommentaires
                        FROM Commentaire c
                        WHERE c.id_publication = :idPublication";
            $stmt = $connexion->prepare($sql);
            $stmt->execute(['idPublication' => $idPublication]);
            $resultat = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int) $resultat['nbCommentaires'];
        } catch (PDOException $e) {
            error_log("Error while fetching comment count: " . $e->getMessage());
            return 0;
        }
    }

    public static function commenterPublication($connexion, $idPublication, $idUtilisateur, $contenuCommentaire){
        try{
            $sql = "INSERT INTO Commentaire(id_publication, id_utilisateur, contenu) VALUES(:idPublication, :idUtilisateur, :contenuCommentaire)";
            $stmt = $connexion->prepare($sql);
            $stmt->execute(['idPublication' => $idPublication, 'idUtilisateur' => $idUtilisateur, 'contenuCommentaire' => $contenuCommentaire]);
        } catch (PDOException $e) {
            echo "<p>Error : " . $e->getMessage() . "</p>";
        }
    }

    public static function supprimerCommentaire($connexion, $idCommentaire, $idPublication){
        try{
            $sql = "DELETE FROM Commentaire WHERE idCommentaire = :idCommentaire AND idPublication = :idPublication";
            $stmt = $connexion->prepare($sql);
            $stmt->execute(['idCommentaire' => $idPidCommentaire, 'idPublication' => $idPublication]);
        } catch (PDOException $e) {
            echo "<p>Error : " . $e->getMessage() . "</p>";
        }
    }


}
?>
