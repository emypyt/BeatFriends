<?php require_once('utils/header.php') ?>
<script>
    const pseudoUtilisateur = <?= json_encode($_SESSION['utilisateur']['pseudo']) ?>
</script>
<script src="../utils/wsConnection.js"></script>
<script src="/utils/liker.js" defer></script>
<script src="/utils/commenter.js" defer></script>
<script src="/utils/afficherLienPublication.js" defer></script>


<div class="home">
    <?php include('recherche.php'); ?>
    <div class="menuBoutons">
        <a href="/home" class="boutonCote">Home</a>
        <a href="/discover" class="boutonCote">Discover</a>
        <a href="" class="boutonCote">Messages</a>
        <a href="" class="boutonCote">Notifications</a>
        <a href="/creerPublication" class="boutonCote">Create content</a>
        <a href="/profil/<?= $_SESSION['utilisateur']['pseudo'] ?>" class="boutonCote">Profile</a>
    </div>


    <div class="feed">
        <h1>FEED</h1>
        <?php if (!empty($publications)): ?>
            <?php foreach ($publications as $publication): ?>
                <article class="posts" id="<?= $publication['id_publication'] ?>">
                   
                    <a href="/profil/<?= htmlspecialchars($publication['pseudo']) ?>"> 
                        <img src="/img/<?= htmlspecialchars($publication['pseudo']) ?>" alt="profile picture" class="photoProfilPublication">
                        <div>
                            <h3><?php echo htmlspecialchars($publication['pseudo']); ?></h3>
                            <p><?php echo htmlspecialchars($publication['date_publication']); ?></p>
                            <p><?php echo htmlspecialchars($publication['contenu']); ?></p>
                        </div>
                        
                        <a href= <?= htmlspecialchars($publication['lien'] ?? '')?>>Link</a>
                    
                    <?php if($publication['like']){
                        echo "<button class='like'><i class='fa-solid fa-heart'></i></button>" ;
                        }
                        else{
                            echo "<button class='like'><i class='fa-regular fa-heart'></i></button>";
                        } ?>

                    <div>
                        <a href="/profil/<?= htmlspecialchars($publication['pseudo']) ?>">
                            <img src="/img/<?= htmlspecialchars($publication['pseudo']) ?>" alt="profile picture" class="photoProfilPublication">
                            <h3><?php echo htmlspecialchars($publication['pseudo']); ?></h3>
                        </a>
                        <p><?php echo htmlspecialchars($publication['date_publication']); ?></p>
                        <p><?php echo htmlspecialchars($publication['contenu']); ?></p>
                    </div>

                    <a target="_blank" href=<?= htmlspecialchars($publication['lien'] ?? '') ?>>Link</a>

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



                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No posts available.</p>
        <?php endif; ?>

    </div>

    <div class="sidebar">
        <div class="notifs">
            <h1>News</h1>
            <div class="listeNotifs">
                <script src="/utils/checkNotif.js"></script>
            </div>
            
        </div>

        <div class="suggestions">
            <h1>Suggestions</h1>
        </div>
    </div>
    

</div>



<?php require_once('utils/footer.php') ?>
