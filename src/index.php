<?php session_start() ?>
<?php
    ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);



    require_once("./utils/Routes.php");
    require_once('utils/Router.php');
    //require_once('.conf/config.php');
    $router = new Routeur($routes, 'collegue', 'BeatMDP64@');
    $router->traiterRequete($_SERVER['REQUEST_URI']);
    ?>
