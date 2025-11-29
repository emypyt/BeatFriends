<?php include_once("./utils/header.php") ;?>

<div class="createAccount">
    <h1>Create your account</h1>

    <form method="POST">
        <label>
            Password
            <input type="password" name="mdp" required>
        </label>
        <label>
            Confirm password
            <input type="password" name="confMDP" required>
        </label>
        <?php affMessErr($msgMDP);?>
        <button type="submit">Create my account</button>
    </form>
</div>
<?php include_once ("./utils/footer.php") ; ?>
