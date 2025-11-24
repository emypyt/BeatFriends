<?php
    class Routeur{
        private $routes ;
        private $connexion;
        public function __construct($routes, $user, $mdp){
            $this -> routes = $routes ;
            try {
                $this->connexion =  new PDO('mysql:host=admin.sachapitalot.dev;dbname=BeatFriends;charset=utf8', $user, $mdp,[PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            } catch(Exception $e){
                die("Erreur connexion bdd" . $e->getMessage());
             }
        }

        public function traiterRequete($uri){
            $path = parse_url($uri, PHP_URL_PATH) ;
            $path = rtrim($path, '/') ;
            if($path==''){
                $path = '/' ;
            }
            
            foreach($this->routes as $pattern => $route){
                $pattern = "#^".$pattern."$#" ;
                if(preg_match($pattern, $path, $matches)){
                    array_shift($matches) ;
                    var_dump($route) ;
                    var_dump($matches);
                    return $this->appelerController($route[0], $route[1], $matches) ;
                }
            }

            http_response_code(404) ;
            echo "<h1>Erreur 404 - Fichier non trouvé</h1>" ;
        }

        public function appelerController($name, $action, $param = []){
            $controller = "./Controllers/".$name.".php" ;
            var_dump($controller) ;
            if(!file_exists($controller)){
                die("Fichier introuvable") ;
            }
            require_once($controller) ;
            if(!method_exists($name, $action)){
                die("Action Impossible") ;
            }
            $controller = new $name($this->connexion) ;
            call_user_func_array([$controller, $action], $param) ;
        }
    } 
?>  