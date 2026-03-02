<?php
    require_once("./Models/publication.php");
    class HomeController{

        private $connexion;

        public function __construct($connexion){
            $this->connexion = $connexion;
        }

        public function index(){
            require('./Views/vueIndex.php');
        }

        public function home(){
            if(isset($_SESSION['utilisateur'])){
                // réinitialiser le feed en session pour éviter les effets de cache
                unset($_SESSION['feed'], $_SESSION['feedIndex']);
                $publications = Publication::getPublications($this->connexion);
                require('./Views/home.php');
            }
            else{
                header("Location: /");
            }
        }

        public function choixConnexion(){
            require('./Views/choisirConnexion.php');
        }

        public function copyrights(){
            require('./legal/copyrights.php') ;
        }

        public function contact(){
            require('./legal/contact.php') ;
        }

        public function privacy(){
            require("./legal/privacy.php") ;
        }

        public function terms(){
            require("./legal/terms.php") ;
        }

        public function tankyou(){
            require("./legal/thankyou.php") ;
        }

        public function discover(){
            require("./Views/discover.php") ;
        }
    }
?>
