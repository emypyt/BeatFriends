<?php
class UtilisateurController{
    public function login($connexion, $id, $mdp, $typeCoor){
        Utilisateur::verifierIdentifiant($connexion, $id, $mdp, $typeCoor) ;
        
    }
}

?>