<div class="recherche">
    <script src="../scripts/recherche.js" defer></script>
    <div class="search-bar">
        <div class="icone-annuler">
        <input name="recherche" type="text" placeholder="Search"
            value="<?= htmlspecialchars($recherche ?? '') ?>">
        <i class="fa-solid fa-xmark"></i>
        </div>
    </div>

    <div class="resultatsRecherche">

    </div>


</div>
