<?php
$routes = [
    '/home' => ['HomeController', 'index'],
    '/login' => ['UtilisateurController', 'login'],
    '/creerCompte' => ['UtilisateurController', 'creerCompte'],
    '/creerMDP' => ['UtilisateurController', 'creerMDP']
];
?>