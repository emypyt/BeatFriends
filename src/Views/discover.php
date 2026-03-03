<?php require_once('utils/header.php') ?>

<script src="/scripts/discover.js" defer></script>


<div class="discover">
    

    <div class="genres-container">
        <h1>Discover artists from all around the world!</h1>
        <h3>Explore by genre</h3>
        <ul class="genre-list">
            <li><a href="#" class="genre-link">Pop</a></li>
            <li><a href="#" class="genre-link">Rock</a></li>
            <li><a href="#" class="genre-link">Hip-Hop</a></li>
            <li><a href="#" class="genre-link">Jazz</a></li>
            <li><a href="#" class="genre-link">Electronic</a></li>
            <li><a href="#" class="genre-link">Classical</a></li>
            <li><a href="#" class="genre-link">Reggae</a></li>
            <li><a href="#" class="genre-link">Indie</a></li>
        </ul>
    </div>

    <div class="map-container">

        <div class="map-container-map">
            <?php include("img/worldmap.svg"); ?>
        </div>

        <div class="info-panel">
            <h3>Artists around the world</h3>
            <p>Click on a country to see artists</p>
        </div>
    </div>

    <p>sadly we don't have any data for the black colored countries</p>
    <?php require_once('utils/footer.php') ?>