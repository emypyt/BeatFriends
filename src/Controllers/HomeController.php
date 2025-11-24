<?php
class HomeController{

    private $connexion;

    public function __construct($connexion){
        $this->connexion = $connexion;
    }

    public function index(){
        if(empty($_SESSION['utilisateur'])){
            require './index.php' ;
        }
        else{
            require './Views/home.php';
        }
    }
}