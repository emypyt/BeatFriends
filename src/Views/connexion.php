
<?php require_once 'utils/header.php'; ?>
<script src="../scripts/afficherMdp.js" defer></script>

<div class="connexion">
    

    <form method="post">
        <h1>Log in</h1>
        <label>
            Identifiant
            <input type="text" name="id" placeholder="Username, mail or phone number" required 
                                    value="<?= htmlspecialchars($_POST['id'] ?? '' )?>">
            <?php affMessErr($msgErreur) ?>
        </label>
        <label>
            Password
            <input type="password" name="mdp" id="mdp" required>
            <i class="fa-solid fa-eye" id="oeilMdp" title="show/hide password"></i>
            <?php affMessErr($msgChampVide) ?>
        </label>
        <button type="submit" class="bouton">Log in</button>
    </form>
</div>
    
<?php require_once('utils/footer.php') ?>