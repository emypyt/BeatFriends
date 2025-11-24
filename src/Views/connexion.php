
   <?php require_once 'utils/header.php'; ?>;
    <h1>Se connecter</h1>

    <form method="post">
        <label>
            Identifiant
            <input type="text" name="id" placeholder="Username, mail or phone number" required 
                                    value="<?= htmlspecialchars($_POST['id'] ?? '' )?>">
            <?php affMessErr($msgErreur) ?>; ?>
        </label>
        <label>
            Password
            <input type="password" name="mdp" required>
            <?php affMessErr($msgChampVide) ?>; ?>
        </label>
        <button type="submit">Login</button>
    </form>
<?php require_once('utils/footer.php') ?>