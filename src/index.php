<?php session_start() ?>
<?php
    require_once("./utils/Routes.php");
    require_once('utils/Router.php');
    //require_once('.conf/config.php') ;
    require_once('.conf/config.php');
    $router = new Routeur($routes, $user, $mdp);
    var_dump($_SERVER['REQUEST_URI']) ;
    var_dump($_SESSION['utilisateur']) ;
    $router->traiterRequete($_SERVER['REQUEST_URI']);
    ?>
