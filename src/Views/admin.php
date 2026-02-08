<?php include_once("./utils/header.php") ;?>

<div class="admin">
    <div class="menuBoutons">
        <a href="/home" class="boutonCote">Home</a>
        <a href="/discover" class="boutonCote">Discover</a>
        <a href="/messagerie" class="boutonCote">Messages</a>
        <a href="" class="boutonCote">Notifications</a>
        <a href="/creerPublication" class="boutonCote">Create content</a>
        <a href="/profil/<?= $_SESSION['utilisateur']['pseudo'] ?>" class="boutonCote">Profile</a>
    </div>

    <div id="signalements">
        <h1>Reports</h1>
        <h2>reports : <?= $nbSignalementsTotal ?> </h2>
        <h2>reports to be processed : <?= $nbSignalementsNonTraites ?></h2>
        <h2>processed reports : <?= $nbSignalementsTraites ?></h2>
    </div>

</div>

<?php include_once("./utils/footer.php") ; ?>