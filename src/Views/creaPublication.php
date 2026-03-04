<?php require_once('utils/header.php'); ?>



<div class="creaPub">
    

    <?php
    $erreurs = array_filter([$msgContenu, $msgLien, $msgImage]);
    foreach ($erreurs as $erreur) {
        affMessErr($erreur);
    }
    ?>


    <form action="" method="POST" enctype="multipart/form-data" class="creaPub-form">
        <h1>Create a publication</h1>
        <fieldset>
            <legend>Type of content</legend>
            <label class="radioLabel">
                Artist
                <input type="radio" name="type" value="Artists">
            </label>
            <label class="radioLabel">
                Album
                <input type="radio" name="type" value="Albums">
            </label>
            <label class="radioLabel">
                Track
                <input type="radio" name="type" value="Songs">
            </label>
        </fieldset>
        <fieldset class="search-fieldset">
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

<script src="/scripts/creerContenu.js"></script>

<?php require_once('utils/footer.php') ?>

