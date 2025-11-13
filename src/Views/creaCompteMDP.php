<?php include_once("./utils/header.php") ;
include_once("./utils/pdo.php") ;
include_once("./utils/Utilisateur.php") ;

$msgMDP = null ;

    if(!empty($_POST)){

        $msgMDP = Utilisateur::verifierMDP($_POST['mdp'], $_POST['confMDP']);


        if(empty($msgMDP)){
            $mdp = password_hash($_POST['mdp'], PASSWORD_DEFAULT);
            /*Utilisateur::enregistrerBDD($_SESSION['utilisateur']->getNom(), $_SESSION['utilisateur']->getPseudo(),
                    $_SESSION['utilisateur']->getCoordonnees(), $mdp,
                     $_SESSION['utilisateur']->getDateNaiss(), $_SESSION['utilisateur']->getTypecoor(),$connexion );*/
            header("Location: ./home.php");
            exit();
        }
    }
?>

<div class="titre"><h1>Create your account</h1></div>

<form method="POST">
    <label>
        Mot de passe
        <input type="password" name="mdp" required>
    </label>
    <label>
        Confirmer le mot de passe
        <input type="password" name="confMDP" required>
    </label>
    <?php affMessErr($msgMDP);?>
    <button type="submit">Créer mon compte</button>
</form>

<?php include_once ("./utils/footer.php") ; ?>
