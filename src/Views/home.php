<?php require_once('utils/header.php') ?>

<div class="home">
    <div class="menuBoutons">
        <a href="/home" class="boutonCote">Home</a>
        <a href="" class="boutonCote">Discover</a>
        <a href="" class="boutonCote">Messages</a>
        <a href="" class="boutonCote">Notifications</a>
        <a href="" class="boutonCote">Create content</a>
        <a href="/profil/<?= $_SESSION['utilisateur']['pseudo']?>" class="boutonCote">Profile</a>
    </div>

    <?=var_dump($_SESSION)?>
    
    <div class="feed">
        <h1>FEED</h1>
        <?php if (!empty($publications)): ?>
            <?php foreach ($publications as $publication): ?>
                <article class="posts">
                    <a href="">
                        <h3><?php echo htmlspecialchars($publication['pseudo']); ?></h3>
                        <p><?php echo htmlspecialchars($publication['date_publication']); ?></p>
                        <p><?php echo htmlspecialchars($publication['contenu']); ?></p>
                    </a>
                    
                    <form action="/liker" method="POST" class="like">
                        <input type="hidden" name="type-like" value="publication">
                        <input type="hidden" name="publication" value="<?= $publication['id_publication'] ?>">
                        <button type="submit" class="boutonLike"><i class="fa-regular fa-heart"></i></button>
                        <button type="submit" class="boutonCommenter"><i class="fa-regular fa-comment"></i></button>
                    </form>
                    
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No posts available.</p>
        <?php endif; ?>
    
    </div>
    
    <div class="suggestions">

    </div>

</div>



<?php require_once('utils/footer.php') ?>