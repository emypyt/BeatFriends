<?php require_once('utils/header.php') ?>
<?php $posts = getPublications($connexion); ?>

<div class="home">
    <div class="menuBoutons">
        <a href="" class="boutonCote">Home</a>
        <a href="" class="boutonCote">Discover</a>
        <a href="" class="boutonCote">Messages</a>
        <a href="" class="boutonCote">Notifications</a>
        <a href="" class="boutonCote">Create content</a>
        <a href="" class="boutonCote">Profile</a>
    </div>
    
    <div class="feed">
        <h1>FEED</h1>
        <?php if (!empty($posts)): ?>
            <?php foreach ($posts as $post): ?>
                <article class="posts">
                    <a href="">
                        <h3><?php echo htmlspecialchars($post['pseudo']); ?></h3>
                        <p><?php echo htmlspecialchars($post['date_publication']); ?></p>
                        <p><?php echo htmlspecialchars($post['contenu']); ?></p>
                    </a>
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