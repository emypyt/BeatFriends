<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php require_once('fonctions.php'); ?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/utils/style.css">
    <link rel="stylesheet" href="/utils/styleMessagerie.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <title>BeatFriends</title>
</head>

<body>
    <header>

        <?php if (!empty($_SESSION['utilisateur'])) : ?>
            <div class="gauche">
                <a href="/home" class="logo">
                    <img src="/img/logoBeatFriends.svg" alt="logoBeatFriends" height="45" width="45" class="logo">
                    <h1>BeatFriends</h1>
                </a>
            </div>
            <div class="droite">
                <a href="/home" class="bouton">HOME</a>
                <a href="/discover" class="bouton">DISCOVER</a>
                <a href="/profil/<?= $_SESSION['utilisateur']['pseudo'] ?>" class="bouton">PROFILE</a>
            </div>
        <?php else : ?>
            <div class="gauche">
                <a href="/" class="logo">
                    <img src="/img/logoBeatFriends.svg" alt="logoBeatFriends" height="45" width="45" class="logo">
                    <h1>BeatFriends</h1>
                </a>
            </div>
            <div class="droite">
                <a href="/login" class="bouton">Login</a>
                <a href="/creerCompte" class="bouton">Create account</a>
            </div>
        <?php endif; ?>
    </header>
    <main>