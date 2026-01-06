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
        <button type="submit" class="bouton">Create my account</button>
        <div id="reglesMDP">
            <p>At least 8 characters including at least:</p>
            <ul>
                <li>1 number</li>
                <li>1 uppercase letter</li>
                <li>1 lowercase letter</li>
                <li>1 special character</li>
            </ul>
        </div>
    </form>
</div>
<?php include_once ("./utils/footer.php") ; ?>
