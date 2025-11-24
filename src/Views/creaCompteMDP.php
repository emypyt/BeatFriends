<?php include_once("./utils/header.php") ;


?>

<div class="titre"><h1>Create your account</h1></div>

<form method="POST">
    <label>
        Password
        <input type="password" name="mdp" required>
    </label>
    <label>
        Confirm Password
        <input type="password" name="confMDP" required>
    </label>
    <?php affMessErr($msgMDP);?>
    <button type="submit">Create my account</button>
</form>

<?php include_once ("./utils/footer.php") ; ?>
