<?php require_once('utils/header.php') ?>
<?= $script ?>
<div class="profil">
    <h2><?= $utilisateur->getPrenom() . " " . $utilisateur->getNom() ?></h2>

    <?= $button ?>

    <div class="stat">
        <div>
            <h3><?=$nbPost?> posts</h3>
        </div>
        <div>
            <h3 id="nbFollowers"><?=$nbFollowers?> followers</h3>
            
        </div>
        <div>
            <h3><?=$nbFollowing?> following</h3>
        </div>

    </div>
</div>

<?php require_once('utils/footer.php') ?>