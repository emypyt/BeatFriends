<?php require_once('utils/header.php') ?>

<div class="profil">
    <h2><?= $_SESSION['utilisateur']['prenom']+" "+$_SESSION['utilisateur']['nom']?></h2>
</div>

<?php require_once('utils/footer.php') ?>