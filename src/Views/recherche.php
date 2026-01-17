<div id="recherche">
    <script src="../utils/recherche.js" defer></script>
    <div class="search-bar">
        <input name="recherche" type="text" placeholder="Search"
            value="<?= htmlspecialchars($recherche ?? '') ?>">

        <div class="menu-boutons">
            <button value="Artists" class="bouton">Artists</button>
            <button value="Songs" class="bouton">Songs</button>
            <button value="Albums" class="bouton">Albums</button>
            <button value="People" class="bouton">People</button>
        </div>
    </div>

    <div class="resultatsRecherche">

        <?php if (!empty($resultats)): ?>
            <?php foreach ($resultats as $item): ?>

                <?php if ($selected === 'People'): ?>
                    <article class="recherche">
                        <img src="<?= htmlspecialchars($item['photo'] ?? '/img/pp1.png') ?>">
                        <h3>@<?= htmlspecialchars($item['pseudo']) ?></h3>
                        <a href="/profil/<?= $item['id_utilisateur'] ?>">Profil →</a>
                    </article>

                <?php else: ?>
                    <article class="recherche">
                        <img src="<?= htmlspecialchars($img) ?>">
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


</div>
