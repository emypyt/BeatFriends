<?php require_once('utils/header.php') ?>

<div class="profil">
    <h2><?= $utilisateur->getPrenom() . " " . $utilisateur->getNom() ?></h2>

    <?= $button ?>

    <div class="stat">
        <div>
            <p>Nombre de followers</p>
            <span><?=$nbFollowers?></span>
        </div>
        <div>
            <p>Nombre de comptes suivis</p>
            <span><?=$nbFollowing?></span>
        </div>
        <div>
            <p>Nombre de posts</p>
            <span><?=$nbPost?></span>
        </div>
    </div>
</div>

<?php require_once('utils/footer.php') ?>