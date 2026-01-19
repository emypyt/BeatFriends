<?php require_once('utils/header.php'); ?>



<div class="creaPub">
    <h1>Create a publication</h1>

    <?php
    $erreurs = array_filter([$msgContenu, $msgLien, $msgImage]);
    foreach ($erreurs as $erreur) {
        affMessErr($erreur);
    }
    ?>


    <form action="" method="POST" enctype="multipart/form-data" class="creaPub-form">
        <fieldset>
            <legend>Type of content</legend>
            <label>
                Artist
                <input type="radio">
            </label>
            <label>
                Album
                <input type="radio">
            </label>
            <label>
                Track
                <input type="radio">
            </label>
        </fieldset>
        <fieldset>
            <legend>
                Search your content
            </legend>
            <label>Link
                <input type="text" name="lien" placeholder="search">
            </label>
        </fieldset>


        <label>Content
            <textarea name="contenu" rows="5"></textarea>
        </label>
        <button type="submit" class="bouton">Share</button>
    </form>
</div>



<?php require_once('utils/footer.php') ?>

