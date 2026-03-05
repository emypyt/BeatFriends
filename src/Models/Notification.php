<?php
Class Notification{
    private $idDest ;
    private $idExpe ;
    private $contenu ;
    private $date ;
    private $svue ;

    public static function insert($idDest, $idExpe,$contenu, $redirection, $connexion){
        $requete = "Insert into Notification(id_destinataire, id_expediteur, content, vue, redirection) VALUES(?, ?, ?, 0, ?);" ;
        $stmt = $connexion->prepare($requete);
        $stmt->execute([$idDest,$idExpe,$contenu,$redirection]);
        $idRequete  = "SELECT id_notif FROM Notification WHERE id_destinataire = ? and id_expediteur = ? and content = ? order by date_notification desc;";
        $stmt = $connexion->prepare($idRequete);
        $stmt->execute([$idDest,$idExpe,$contenu]);
        return $stmt->fetch(PDO::FETCH_COLUMN); 
    }

    public static function getNotification($idDest, $connexion){
        $stmt = $connexion->prepare("Select * from Notification where id_destinataire=? order by date_notification desc limit 10;");
        $stmt->execute([$idDest]);
        $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $notifications;

    }
}