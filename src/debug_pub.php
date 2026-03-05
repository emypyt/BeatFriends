<?php
session_start();
chdir(__DIR__); // move to src directory so relative includes resolve
require_once('Models/Utilisateur.php');
require_once('Models/publication.php');
$pdo=new PDO('mysql:host=admin.sachapitalot.dev;dbname=BeatFriends;charset=utf8','collegue','BeatMDP64@');
$pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
// simulate login
$_SESSION['utilisateur']=['pseudo'=>'Hairiti'];
$result = Publication::getPublications($pdo);
print_r($result);
