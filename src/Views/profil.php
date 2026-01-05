<?php require_once('utils/header.php') ?>
<?= $script ?>
<div class="profil">
    <div class="utilisateur">
        <h2><?= $utilisateur->getPrenom() . " " . $utilisateur->getNom() ?></h2>
        <h3><?= "@" . $utilisateur->getPseudo()?></h3>
        <!-- <button class="bouton"><?= $button ?></button> -->
        <?= $button ?>
    </div>
    

    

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