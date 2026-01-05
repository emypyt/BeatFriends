<?php require_once('utils/header.php'); ?>

<form method="POST" class="search-bar">
    <input name="recherche" type="text" placeholder="Search"
        value="<?= htmlspecialchars($_POST['recherche'] ?? '') ?>">

    <div class="menu-boutons">
        <button type="submit" name="selected" value="Artists">Artists</button>
        <button type="submit" name="selected" value="Songs">Songs</button>
        <button type="submit" name="selected" value="Albums">Albums</button>
        <button type="submit" name="selected" value="People">People</button>
    </div>
</form>

<div class="resultatsRecherche">

<?php if (!empty($resultats)): ?>
    <?php foreach ($resultats as $item): ?>

        <?php if ($_POST['selected'] === 'People'): ?>
            <article class="recherche">
                <img src="<?= htmlspecialchars($item['photo'] ?? '/img/pp1.png') ?>">
                <h3>@<?= htmlspecialchars($item['pseudo']) ?></h3>
                <a href="/profil/<?= $item['id_utilisateur'] ?>">Profil →</a>
            </article>

        <?php else: ?>
            <article class="recherche">
                <img src="<?= htmlspecialchars($item['picture_medium'] ?? $item['album']['cover_medium']) ?>">
                <h3><?= htmlspecialchars($item['name'] ?? $item['title']) ?></h3>

                <?php if (!empty($item['bf_profil'])): ?>
                    <a href="/profil/<?= $item['bf_profil'] ?>">Profil BeatFriends →</a>
                <?php endif; ?>
            </article>
        <?php endif; ?>

    <?php endforeach; ?>
<?php else: ?>
    <p>No results</p>
<?php endif; ?>

</div>

<?php require_once('utils/footer.php'); ?>
