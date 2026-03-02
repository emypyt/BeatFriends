<?php require_once('utils/header.php') ?>
<script>
    const pseudoUtilisateur = <?= json_encode($_SESSION['utilisateur']['pseudo']) ?>
</script>
<script src="../scripts/wsConnection.js"></script>
<script src="/scripts/liker.js" defer></script>
<script src="/scripts/commenter.js" defer></script>
<script src="/scripts/signaler.js" defer></script>
<script src="/scripts/afficherLienPublication.js" defer></script>
<script src="/scripts/afficherPosts.js" defer></script>


<div class="home">
    <?php include('recherche.php'); ?>
    <div class="menuBoutons">
        <a href="/home" class="boutonCote">Home</a>
        <a href="/discover" class="boutonCote">Discover</a>
        <a href="/messagerie" class="boutonCote">Messages</a>
        <a href="" class="boutonCote">Notifications</a>
        <a href="/creerPublication" class="boutonCote">Create content</a>
        <a href="/profil/<?= $_SESSION['utilisateur']['pseudo'] ?>" class="boutonCote">Profile</a>
        <?php if (isset($_SESSION['utilisateur']['pseudo']) && $_SESSION['utilisateur']['pseudo'] === 'admin') : ?>
            <a href="/admin" class="boutonCote admin-btn">Admin Panel</a>
        <?php endif; ?>
    </div>


    <div class="feed">
        <h1>FEED</h1>
        <?php if (!empty($publications)): ?>
            <?php foreach ($publications as $publication): ?>
                <article class="posts" id="<?= $publication['id_publication'] ?>">


                    <div>
                        <a href="/profil/<?= htmlspecialchars($publication['pseudo']) ?>">
                            <img src="/img/<?= htmlspecialchars($publication['pseudo']) ?>" alt="profile picture" class="photoProfilPublication">
                            <h3><?php echo htmlspecialchars($publication['pseudo']); ?></h3>
                        </a>
                    </div>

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

                    <p class='date'><?php echo htmlspecialchars($publication['date_publication']); ?></p>

                    <p>
                        <button class='btSignaler' data-post-id="<?= $publication['id_publication'] ?>">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </button>
                    </p>
                    <output id="output"></output>


                </article>
            <?php endforeach; ?>    



            <!-- Boîte de dialogue modale contenant le formulaire de signalement-->
            <dialog id="favDialog">
                <p>
                    <label>
                        Report a content: <br>
                        <select id="reportReason">
                            <option value="default">Choose an option</option>
                            <option value="dislike">I just don't like it</option>
                            <option value="bullying">Bullying</option>
                            <option value="violence">Violence, hate</option>
                            <option value="nudity">Nudity or sexual activities</option>
                            <option value="scam">Scam or fraud</option>
                        </select>
                    </label>
                </p>
                <div>
                    <button type="button" id="cancelBtn">Cancel</button>
                    <button type="button" id="confirmBtn">Confirm</button>
                </div>
            </dialog>



        <?php else: ?>
            <p>No posts available.</p>
        <?php endif; ?>

    </div>
            <button id="loadMoreBtn" class="bouton">Load more posts</button>
    <div class="sidebar">
        <div class="notifs">
            <h1>News</h1>
            <div class="listeNotifs">
                <script src="/scripts/notifications.js"></script>
            </div>

        </div>

        <div class="suggestions">
            <h1>Suggestions</h1>
        </div>
    </div>


</div>



<?php require_once('utils/footer.php') ?>