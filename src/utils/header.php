<?php session_start() ?>

<?php 
	ini_set('display_errors', 1);
	ini_set('display_startup_errors', 1);
	error_reporting(E_ALL);
?>

<?php require_once('utils.php'); ?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>BeatFriends</title>
</head>
    <body>
            <header>
                <img src="../img.logoBeatFriends.svg" alt="logoBeatFriends">
                <h1>BeatFriends</h1>
                <a href="../home.php">HOME</a>
                <a href="../#">DISCOVER</a>
                <a href="../profil.php">PROFILE</a>
            </header>