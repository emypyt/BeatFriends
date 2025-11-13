<?php session_start() ?>

<?php 
	ini_set('display_errors', 1);
	ini_set('display_startup_errors', 1);
	error_reporting(E_ALL);
?>

<?php require_once('fonctions.php'); ?>
<?php require_once('pdo.php'); ?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/sae-but2/src/utils/style.css">
    <title>BeatFriends</title>
</head>
    <body>
            <header>
                <div class="gauche">
                    <a href="/src/index.php" class="logo">
                        <img src="/sae-but2/src/img/logoBeatFriends.svg" alt="logoBeatFriends" height="45" width="45">
                        <h1>BeatFriends</h1>
                    </a>
                </div>
                <div class="droite">
                    <a href="/src/home.php" class="bouton">HOME</a>
                    <a href="/src/#" class="bouton">DISCOVER</a>
                    <a href="/src/profil.php" class="bouton">PROFILE</a>
                </div>
                
            </header>
            <main>