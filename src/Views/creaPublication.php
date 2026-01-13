<?php require_once('utils/header.php'); ?>


<main class="bleu">
    <div class="creaPub-container">
        <h2>Create a publication</h2>

        <?php
        $erreurs = array_filter([$msgContenu, $msgLien, $msgImage]);
        foreach ($erreurs as $erreur) {
            affMessErr($erreur);
        }
        ?>


        <form action="" method="POST" enctype="multipart/form-data" class="creaPub-form">
            <label>
                <textarea name="contenu" rows="5"></textarea>
            </label>

            <label>Link:
                <input type="text" name="lien" placeholder="https://...">
            </label>

            <label>Picture:
                <input type="file" name="photo" accept="image/*">
            </label>

            <button type="submit" class="bouton">Share</button>
        </form>
    </div>
</main>


<?php require_once('utils/footer.php') ?>