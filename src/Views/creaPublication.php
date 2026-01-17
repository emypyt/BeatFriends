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
        <label>Content
            <textarea name="contenu" rows="5"></textarea>
        </label>

        <label>Link
            <input type="text" name="lien" placeholder="https://...">
        </label>

        <label>Picture
            <input type="file" name="photo">
        </label>

        <button type="submit" class="bouton">Share</button>
    </form>
</div>



<?php require_once('utils/footer.php') ?>

