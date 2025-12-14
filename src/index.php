<?php session_start() ?>
<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);
    require_once("./utils/Routes.php");
    require_once('utils/Router.php');
    require_once('.conf/config.php');
    $router = new Routeur($routes, $user, $mdp);
    $router->traiterRequete($_SERVER['REQUEST_URI']);
    ?>
