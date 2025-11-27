<?php
class HomeController{

    private $connexion;

    public function __construct($connexion){
        $this->connexion = $connexion;
    }

    public function index(){
       require'./Views/vueIndex.php';
    }
}