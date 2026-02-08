<?php
$routes = [
    '/' => ['HomeController', 'index'],
    '/home' => ['HomeController', 'home'],
    '/discover' => ['HomeController', 'discover'],
    '/copyrights' => ['HomeController', 'copyrights'],
    '/privacy' => ['HomeController', 'privacy'],
    '/contact' => ['HomeController', 'contact'],
    '/terms' => ['HomeController', 'terms'],
    '/thankyou' => ['HomeController', 'thankyou'],
    '/choixConnexion' => ['HomeController', 'choixConnexion'],
    '/admin' => ['SignalementController', 'getSignalements'],
    '/login' => ['UtilisateurController', 'login'],
    '/creerCompte' => ['UtilisateurController', 'creerCompte'],
    '/creerMDP' => ['UtilisateurController', 'creerMDP'],
    '/editProfil/([0-1])' => ['UtilisateurController', 'editProfil'],
    '/profil/([a-zA-Z0-9_-]+)' => ['UtilisateurController', 'profil'],
    '/sabonner/(.*)' => ['UtilisateurController', 'sabonner'],
    '/desabonner/(.*)' => ['UtilisateurController', 'desabonner'],
    '/creerPublication' => ['PublicationController', 'creerPublication'],
    '/liker/([0-9]+)' => ['LikeController', 'toggleLike'],
    '/recherche/(.+)/([a-zA-Z]+)' => ['RechercheController', 'rechercher'],
    '/creerNotif/([a-z]+)/(.+)' => ['NotificationController', 'creerNotification'],
    '/getNotif/(.*)' => ['NotificationController', 'getNotifications'],
    '/commenter/([0-9]+)' => ['CommentaireController', 'commenterPublication'],
    '/getCommentaires/([0-9]+)' => ['CommentaireController', 'recupererCommentairesPublication'],
    '/callDeezerAPI/(.*)' => ['RechercheController', 'callDeezerAPI'], 
    '/deconnexion' => ['UtilisateurController', 'deconnexion'],
    '/img/(.*)' => ['UtilisateurController', 'getImage'],
    '/signaler/([0-9]+)' => ['SignalementController', 'signaler'],
    '/suppPost/([0-9]+)' => ['PublicationController', 'suppPublication'],
    '/suppCommentaire/([0-9]+)' => ['CommentaireController', 'supprimerCommentaire'],
    '/messagerie' => ['MessagerieController', 'getMessagerie'],
    '/envoyerMessage' => ['MessagerieController', 'envoyerMessage'],
    '/getConversation/(.*)' => ['MessagerieController', 'getConversation']


];
?>