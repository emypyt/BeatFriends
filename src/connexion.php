<?php
    require_once('utils/header.php') ;
    require_once ("./utils/fonctions.php") ;
require_once ("./utils/fonctionsEditProfil.php") ;
require_once ("./utils/pdo.php") ;

$msgChampVide = null ;
$msgMailErreur = null ;
$msgMDPErreur = null ;
$msgPseudoErreur = null ;
$msgTelErreur = null ;


    if(!empty($_POST)){
        if(empty($_POST['id']) || empty($_POST['mdp'])){
            $msgChampVide = "Veuillez remplir tous les champs";
        }
        else if(filter_var($_POST['id'], FILTER_VALIDATE_EMAIL)){
            $hash = getHashEmail($_POST['id']);
            if($hash == null){
                $msgMailErreur = "Incorrect email";
            }
            else if(!password_verify($_POST['mdp'], $hash)){
                $msgMDPErreur = "Incorrect password";
            }
            else{
                $_SESSION['email'] = $_POST['id'];
                $_SESSION['pseudo'] = getPseudoAvecEmail($connexion, $_POST['id']);
                header("Location: home.php");
                exit();
            }
        }
        else if(preg_match("/^0[0-9]{9}$/")){
            $hash = getHashTel($_POST['telephone']);
            if($hash == null){
                $msgTelErreur = "Incorrect phone number";
            }
            else if(!password_verify($_POST['mdp'], $hash)){
                $msgMDPErreur = "Incorrect password";
            }
            else{
                $_SESSION['telephone'] = $_POST['id'];
                $_SESSION['pseudo'] = getPseudoAvecTelephone($connexion, $_POST['id']);
                header("Location: home.php");
                exit();
            }
        }
        else{
            $hash = getHashPseudo($_POST['id']);
            if($hash == null){
                $msgPseudoErreur = "Incorrect Username";
            }
            else if(!password_verify($_POST['mdp'], $hash)){
                $msgMDPErreur = "Incorrect password";
            }
            else{
                $_SESSION['pseudo'] = $_POST['id'];
                header("Location: home.php");
                exit();
            }
        }
    }
?>

    <h1>Se connecter</h1>

    <form method="post">
        <label>
            Identifiant
            <input type="text" name="id" placeholder="Username, mail or phone number" required>
            <?php affMessErr($msgTelErreur) ;
            affMessErr($msgMailErreur) ;
            affMessErr($msgPseudoErreur) ;?>
        </label>
        <label>
            Password
            <input type="password" name="mdp" required>
            <?php affMessErr($msgChampVide) ;
            affMessErr($msgMDPErreur) ; ?>
        </label>
    </form>
<?php require_once('utils/footer.php') ?>