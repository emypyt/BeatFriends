<?php require_once("./utils/header.php") ;
    require_once("./utils/Routes.php");
    require_once('utils/Router.php');
    //require_once('.conf/config.php') ;
    require_once('../.conf/config.php');
    $router = new Routeur($routes, $user, $mdp);
    var_dump($_SERVER['REQUEST_URI']) ;
    $router->traiterRequete($_SERVER['REQUEST_URI']);
    ?>
<div class="index">
    <h1>Why join BeatFriends</br>community?</h1>

    <div class="centre">
        <img src="./img/vinyleBeatFriends.png" alt="vinyleBeatFriends" height="200" width="200">

        <div class="atouts">
            <ul>
                <li>Share your style</li>
                <li>Discover new artists</li>
                <li>Meet new friends</li>
            </ul>
        </div>
    </div>

    <a href="creerCompte" class="bouton">Sign up for free</a>
</div>

<?php require_once("./utils/footer.php") ?>