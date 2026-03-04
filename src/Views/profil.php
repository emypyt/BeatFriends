<?php require_once('utils/header.php');
require_once('utils/fonctions.php');?>
<script>
    const pseudoUtilisateur = <?= json_encode($_SESSION['utilisateur']['pseudo']) ?>
</script>
<script src="/scripts/timeago.js"></script>
<script src="/scripts/wsConnection.js"></script>
<?= $script ?>
<script src="/scripts/afficherLienPublication.js" defer></script>
<script src="/scripts/commenter.js" defer></script>
<script src="/scripts/liker.js" defer></script>
<script src="/scripts/suppPost.js" defer></script>
<script src="/scripts/focus.js" defer></script>
<div class="profil">

    


    <?php if (!empty($_SESSION['update'])) : ?>
        <p style="color: green;">Your profile has been updated successfully!</p>
        <?php unset($_SESSION['update']);
    endif;?>



        <div class="infosUtilisateur">
            <div class="utilisateur">
                <img src="/img/<?= htmlspecialchars($photo) ?>" alt="profile picture" id="photoProfil">
                <div class="texteProfil">
                    <h1 id="prenomUtilisateur"><?= $utilisateur->getPrenom() . " " . $utilisateur->getNom() ?></h1>
                    <h3 id="pseudoUtilisateur"><?= "@" . $utilisateur->getPseudo() ?></h3>
                    <?= $button ?>
                    <?= $button2 ?>
                </div>

            </div>

            <div class="stat">
                <div>
                    <h3 id="nbPosts"><?= $nbPost ?> posts</h3>
                </div>
                <div>
                    <h3 id="nbFollowers"><?= $nbFollowers ?> followers</h3>
                </div>
                <div>
                    <h3 id="nbFollowing"><?= $nbFollowing ?> following</h3>
                </div>

            </div>
        </div>

        <div class="musiqueEpinglee">
        </div>

        <div class="PublicationProfil">
        <h3>Latest Posts</h3>
        <?php if (!empty($publications)): ?>
            <?php foreach ($publications as $publication): ?>
                <article class="posts" id="<?= $publication['id_publication'] ?>">

                    <h4><?php echo htmlspecialchars($publication['contenu']); ?></h4>
                    <a class="lienPublicationDeezer" target="_blank" href=<?= htmlspecialchars($publication['lien'] ?? '') ?>>Link</a>


                    <div class="likeCommentaire">
                        <div class="contenaire">
                            <?php if ($publication['like']) {
                                echo "<button class='like'><i class='fa-solid fa-heart'></i></button>";
                            } else {
                                echo "<button class='like'><i class='fa-regular fa-heart'></i></button>";
                            }
                            ?>
                            <p><?php echo $publication['nbLike'] ?></p>
                        </div>

                        <div class="contenaire">
                            <button class='btCommenter'><i class='fa-regular fa-comment'></i></button>
                            <p><?php echo $publication['nbCommentaire'] ?></p>
                        </div>
                    </div>
                    <div class="finPublication">
                        <?= $button3 ?>

                    <p class='date'><?php echo htmlspecialchars(timeAgoEnglish($publication['date_publication'])); ?></p>
                    </div>
                    
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No posts available.</p>
        <?php endif; ?>

    </div>
</div>


<?php require_once('utils/footer.php') ?>