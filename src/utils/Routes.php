<?php
$routes = [
    '/' => ['HomeController', 'index'],
    '/home' => ['HomeController', 'index'],
    '/login' => ['UtilisateurController', 'login'],
    '/creerCompte' => ['UtilisateurController', 'creerCompte'],
    '/creerMDP' => ['UtilisateurController', 'creerMDP'],
    '/editProfil/([0-1])' => ['UtilisateurController', 'editProfil'],
    '/profil/([a-zA-Z0-9_-]+)' => ['UtilisateurController', 'profil']
];
?>