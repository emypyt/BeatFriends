<?php
Class Like
{
    private $date;
    private $utilisateur;
    private $typeLike; //like de commentaire ou de publication

    public function __construct($date, $utilisateur, $typeLike)
    {
        $this->date = $date;
        $this->utilisateur = $utilisateur;
        $this->typeLike = $typeLike;
    }

    public function getDate()
    {
        return $this->date;
    }

    public function getUtilisateur()
    {
        return $this->utilisateur;
    }

    public function getTypeLike()
    {
        return $this->typeLike;
    }


    public static function getNbLikes($connexion, $idPublication, $idCommentaire, $typeLike){
        if ($typeLike == "publication") {
            return self::getNbLikesPublication($connexion, $idPublication);
        } else if($typeLike == "commentaire"){
            return self::getNbLikesCommentaire($connexion, $idCommentaire);
        }
    }

    /* public static function aLike($connexion, $idPublication, $idCommentaire, $idUtilisateur, $typeLike){
        if ($typeLike == "publication") {
            self::aLikePublication($connexion, $idPublication, $idUtilisateur);
        } else if($typeLike == "commentaire"){
            self::aLikeCommentaire($connexion, $idCommentaire, $idUtilisateur);
        }
    }   */ 

    //PUBLICATIONS

    public static function likerPublication($connexion, $idUtilisateur, $idPublication){
        try{
            $sql = "INSERT INTO LikePublication(id_utilisateur, id_publication, date_like) VALUES(:idUtilisateur, :idPublication, NOW())";
            $stmt = $connexion->prepare($sql);
            $stmt->execute(['idUtilisateur' => $idUtilisateur, 'idPublication' => $idPublication]);
        } catch (PDOException $e) {
            echo "<p>Error  : " . $e->getMessage() . "</p>";
        }
    }

    public static function supprimerLikePublication($connexion, $idUtilisateur, $idPublication){
        try{
            $sql = "DELETE FROM LikePublication WHERE id_utilisateur = :idUtilisateur AND id_publication = :idPublication";
            $stmt = $connexion->prepare($sql);
            $stmt->execute(['idUtilisateur' => $idUtilisateur, 'idPublication' => $idPublication]);
        } catch (PDOException $e) {
            echo "<p>Error  : " . $e->getMessage() . "</p>";
        }
    }

    public static function getNbLikesPublication($connexion, $idPublication){
        try{
            $sql = "SELECT COUNT(lp.id_like) 
                FROM LikePublication lp 
                WHERE id_publication = :idPublication";
            $stmt = $connexion->prepare($sql);
            $stmt->execute(['idPublication' => $idPublication]);
            $nbLikesPublication = $stmt->fetch(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            echo "<p>Error while fetching likes : " . $e->getMessage() . "</p>";
            $nbLikesPublication = 0;
        }
        return $nbLikesPublication;
    }

    public static function aLikePublication($connexion, $idPublication, $idUtilisateur){
        try{
            /* SELECT 1 teste l'existence de la ligne*/
            $sql = "SELECT 1 FROM LikePublication WHERE id_publication = :idPublication AND id_utilisateur = :idUtilisateur";
            $stmt = $connexion->prepare($sql);
            $stmt->execute(['idUtilisateur' => $idUtilisateur, 'idPublication' => $idPublication]);
            $aLike = $stmt->fetch(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            echo "<p>Error  : " . $e->getMessage() . "</p>";
        }
        if($aLike == 1){
            return true;
        }
        else{
            return false;
        }
    }

    //COMMENTAIRES
    
    public static function likerCommentaire($connexion, $idUtilisateur, $idCommentaire){
        try{
            $sql = "INSERT INTO LikeCommentaire VALUES(:idUtilisateur, :idCommentaire, CURDATE())";
            $stmt = $connexion->prepare($sql);
            $stmt->execute(['idUtilisateur' => $idUtilisateur, 'idCommentaire' => $idCommentaire]);
        } catch (PDOException $e) {
            echo "<p>Error  : " . $e->getMessage() . "</p>";
        }
    }

    public static function supprimerLikeCommentaire($connexion, $idUtilisateur, $idCommentaire){
        try{
            $sql = "DELETE FROM LikeCommentaire WHERE id_utilisateur = :idUtilisateur AND id_commentaire = :idCommentaire";
            $stmt = $connexion->prepare($sql);
            $stmt->execute(['idUtilisateur' => $idUtilisateur, 'idCommentaire' => $idCommentaire]);
        } catch (PDOException $e) {
            echo "<p>Error  : " . $e->getMessage() . "</p>";
        }
    }
    
    public static function getNbLikesCommentaires($connexion, $idCommentaire){
        try{
            $sql = "SELECT COUNT(lp.id_like) 
                FROM LikeCommentaire lc
                WHERE id_commentaire = :idCommentaire";
            $stmt = $connexion->prepare($sql);
            $stmt->execute(['idCommentaire' => $idCommentaire]);
            $nbLikesCommentaires = $stmt->fetch(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            echo "<p>Error while fetching likes : " . $e->getMessage() . "</p>";
            $nbLikesCommentaires = 0;
        }
        return $nbLikesCommentaires;
    }

    public static function aLikeCommentaire($connexion, $idCommentaire, $idUtilisateur){
        try{
            /* SELECT 1 teste l'existence de la ligne*/
            $sql = "SELECT 1 FROM LikeCommentaire WHERE id_commentaire = :idCommentaire AND id_utilisateur = :idUtilisateur";
            $stmt = $connexion->prepare($sql);
            $stmt->execute(['idUtilisateur' => $idUtilisateur, 'idCommentaire' => $idCommentaire]);
            $aLike = $stmt->fetch(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            echo "<p>Error  : " . $e->getMessage() . "</p>";
        }
        if($aLike == 1){
            return true;
        }
        else{
            return false;
        }
    }
}
?>