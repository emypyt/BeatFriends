<?php
require_once("./Models/Notification.php");
require_once("./Models/Utilisateur.php");
require_once("./Models/publication.php");
Class NotificationController{
    private $connexion;

    function __construct($connexion){
        $this->connexion = $connexion;
    }

    public function getNotifications($pseudo){
        $id = Utilisateur::getId($pseudo, $this->connexion);
        $notifications = Notification::getNotification($id,$this->connexion);
        echo json_encode($notifications);
        exit;
    }

    public function creerNotification($sujet, $id){
        if($sujet!="like" && $sujet!="commentaire" && $sujet!="signalement"){ 

            $idDest = Utilisateur::getId($id, $this->connexion);
        }
        else{
            $idDest = Publication::getProprietaire($this->connexion, $id);
        }

        switch($sujet){
            case "ami" : $contenu = $_SESSION['utilisateur']['pseudo']." follow you" ;
                            break;
            case "attente" : $contenu = $_SESSION['utilisateur']['pseudo']." ask to join your community" ;
                            break ;
            case "like" : $contenu = $_SESSION['utilisateur']['pseudo']." liked your post" ;
                            break ;
            case "accept" : $contenu = $_SESSION['utilisateur']['pseudo']." accepted your invitation" ;
                            break ;
            case "commentaire" : $contenu = $_SESSION['utilisateur']['pseudo']." commented your post" ;
                            break ;
            case "signalement" : $contenu = "Warning : your post has been reported for violating the platform's rules." ;
                            break ;
            default : $contenu = "" ;
                        break;
        }
        if($contenu != ""){
            $notifId = Notification::insert($idDest, Utilisateur::getId($_SESSION['utilisateur']['pseudo'], $this->connexion),$contenu,$this->connexion);
            echo $notifId;
        }
    }
}