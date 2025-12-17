<?php
Class Notification{
    private $idDest ;
    private $idExpe ;
    private $contenu ;
    private $date ;
    private $svue ;

    public static function insert($idDest, $idExpe,$contenu, $connexion){
        $requete = "Insert into Notification(id_destinataire, id_expediteur, content, vue) VALUES(?, ?, ?, 0);" ;
        $stmt = $connexion->prepare($requete);
        $stmt->execute([$idDest,$idExpe,$contenu]);
    }

    public static function getNotification($idDest, $connexion){
        $stmt = $connexion->prepare("Select * from Notification where id_destinataire=?");
        $stmt->execute([$idDest]);
        $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $notifications;

    }
}