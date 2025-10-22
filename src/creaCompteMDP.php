<?php include_once("./utils/header.php") ;
include_once("./utils/pdo.php") ;

$msgMDPVide = null ;
$msgConfMDPVide = null ;
$msgDiff = null ;

    if(!empty($_POST)){
        if(empty($_POST['mdp'])){
            $msgMDPVide = "Veuillez saisir votre mot de passe";
        }
        else if(empty($_POST['confMDP'])){
            $msgConfMDPVide = "Veuillez confirmer votre mot de passe";
        }
        else if($_POST['mdp'] != $_POST['confMDP']){
            $msgDiff = "Les mots de passes ne correspondent pas" ;
        }
        else if(!preg_match("/[a-z]/", $_POST['mdp']) ) {
            $msgMinuscule = "Veuillez entrer au minimum une lettre minuscule";
        }
        else if(!preg_match("/[A-Z]/", $_POST['mdp']) ) {
            $msgMajuscule = "Veuillez entrer au minimum une lettre majuscule";
        }
        else if(!preg_match("/[0-9]/", $_POST['mdp']) ) {
            $msgChiffre = "Veuillez entrer au minimum un chiffre";
        }
        else if(!preg_match("/[@#$%^&+=!]/", $_POST['mdp'])){
            $msgCaracSpe="Veuillez entrer au moins un caractere special" ;
        }
        else if(strlen($_POST['mdp']) < 8){
            $msgMDPCourt = "Le mot de passe doit contenir 8 caractere minimum" ;
        }
        else{
            $mdp = password_hash($_POST['mdp'], PASSWORD_DEFAULT);
           /* if(!empty($_POST['telephone'])){
                insertMembreTel($connexion, $_POST['nom'], $_POST['telephone'], $mdp, $_POST['pseudo'], $_POST['dateNaiss']); ;
            }
            else{
                insertMembreEmail($connexion, $_POST['nom'], $_POST['email'], $mdp, $_POST['pseudo'], $_POST['dateNaiss']);
            }*/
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
    <button type="submit">Créer mon compte</button>
</form>

<?php include_once ("./utils/footer.php") ; ?>
