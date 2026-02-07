<div class="recherche">
    <script src="../scripts/recherche.js" defer></script>
    <div class="search-bar">
        <div class="icone-annuler">
        <input name="recherche" type="text" placeholder="Search"
            value="<?= htmlspecialchars($recherche ?? '') ?>">
        <i class="fa-solid fa-xmark"></i>
        </div>
        <div class="menu-boutons">
            <button value="Artists" class="bouton">Artists</button>
            <button value="Songs" class="bouton">Songs</button>
            <button value="Albums" class="bouton">Albums</button>
            <button value="People" class="bouton">People</button>
        </div>
    </div>

    <div class="resultatsRecherche">

    </div>


</div>
