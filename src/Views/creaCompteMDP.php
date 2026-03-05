<?php include_once("./utils/header.php") ;?>
<script src="../scripts/afficherMdp.js" defer></script>


<div class="createAccount">
    

    <form method="POST">
        <h1>Create your account</h1>
        <label>
            Password
            <input type="password" name="mdp" required>
            <i class="fa-solid fa-eye" id="oeilMdp" title="show/hide password"></i>

        </label>
        <label>
            Confirm password
            <input type="password" name="confMDP" required>
            <i class="fa-solid fa-eye" id="oeilConfMDP" title="show/hide password"></i>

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
