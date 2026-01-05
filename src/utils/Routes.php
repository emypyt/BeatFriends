<?php
$routes = [
    '/' => ['HomeController', 'index'],
    '/home' => ['HomeController', 'home'],
    '/choixConnexion' => ['HomeController', 'choixConnexion'],
    '/login' => ['UtilisateurController', 'login'],
    '/creerCompte' => ['UtilisateurController', 'creerCompte'],
    '/creerMDP' => ['UtilisateurController', 'creerMDP'],
    '/editProfil/([0-1])' => ['UtilisateurController', 'editProfil'],
    '/profil/([a-zA-Z0-9_-]+)' => ['UtilisateurController', 'profil'],
    '/sabonner/(.*)' => ['UtilisateurController', 'sabonner'],
    '/desabonner/(.*)' => ['UtilisateurController', 'desabonner'],
    '/creerPublication' => ['PublicationController', 'creerPublication'],
    '/liker/([0-9]+)' => ['LikeController', 'toggleLike'],
    '/recherche' => ['RechercheController', 'rechercher'],

];
?>