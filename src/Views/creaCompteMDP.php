<?php include_once("./utils/header.php") ;


?>

<div class="titre"><h1>Create your account</h1></div>

<form method="POST">
    <label>
        Mot de passe
        <input type="password" name="mdp" required>
    </label>
    <label>
        Confirmer le mot de passe
        <input type="password" name="confMDP" required>
    </label>
    <?php affMessErr($msgMDP);?>
    <button type="submit">Créer mon compte</button>
</form>

<?php include_once ("./utils/footer.php") ; ?>
