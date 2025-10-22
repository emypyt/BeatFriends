<?php
$connexion = null;
try {
    $connexion = new PDO('mysql:host=localhost;port=8889;dbname=BeatFriends;charset=utf8','root','root',[PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch(Exception $e){
    die("Erreur connexion bdd" . $e->getMessage());
}
?>