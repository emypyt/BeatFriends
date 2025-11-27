<?php require_once('utils/header.php') ?>
<?php
Class Like
{
    private $date;
    private $utilisateur;
    private $typeLike;

    public function __construct($date, $utilisateur, $typeLike)
    {
        $this->date = $date;
        $this->utilisateur = $utilisateur;
        $this->TypeLike = $typeLike;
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

    public static function liker($connexion, $idUtilisateur, $idPublication, $idCommentaire, $typeLike){
        if ($typeLike == "publication") {
            Utilisateur::likerPublication($connexion, $idUtilisateur,$idPublication);
        } else if($typeLike == "commentaire"){
            Utilisateur::likerCommentaire($connexion, $idUtilisateur,$idCommentaire);
        }
    }

    public static function getNbLikes($connexion, $idPublication, $idCommentaire, $typeLike){
        if ($typeLike == "publication") {
            Utilisateur::getNbLikesPublication($connexion, $idPublication);
        } else if($typeLike == "commentaire"){
            Utilisateur::getNbLikesCommentaire($connexion, $idCommentaire);
        }
    }

    //PUBLICATIONS

    public static function likerPublication($connexion, $idUtilisateur, $idPublication){
        try{
            $sql = "INSERT INTO LikePublication VALUES(:idUtilisateur, :idPublication, CURDATE())";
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
            $nbLikesPublication = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "<p>Error while fetching likes : " . $e->getMessage() . "</p>";
            $nbLikesPublication = 0;
        }
        return $nbLikesPublication;
    }

    //COMMENTAIRES
    
    public static function likerCommentaire($connexion, $idUtilisateur, $idCommentaire){
        try{
            $sql = "INSERT INTO LikeCommentaire VALUES(:idUtilisateur, :idPublication, CURDATE())";
            $stmt = $connexion->prepare($sql);
            $stmt->execute(['idUtilisateur' => $idUtilisateur, 'idPublication' => $idPublication]);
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
            $nbLikesCommentaires = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "<p>Error while fetching likes : " . $e->getMessage() . "</p>";
            $nbLikesCommentaires = 0;
        }
        return $nbLikesCommentaires;
    }
}
?>
<?php require_once('utils/footer.php') ?>