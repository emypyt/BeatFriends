
   <?php require_once 'utils/header.php'; ?>
   <div class="connexion">
        <h1>Se connecter</h1>

        <form method="post">
            <label>
                Identifiant
                <input type="text" name="id" placeholder="Username, mail or phone number" required 
                                        value="<?= htmlspecialchars($_POST['id'] ?? '' )?>">
                <?php affMessErr($msgErreur) ?>
            </label>
            <label>
                Password
                <input type="password" name="mdp" required>
                <?php affMessErr($msgChampVide) ?>
            </label>
            <button type="submit" class="bouton">Log in</button>
        </form>
   </div>
    
<?php require_once('utils/footer.php') ?>