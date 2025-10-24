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
        else{
            $_SESSION['id'] = $_POST['id'] ;
        }

        //connection via le mail
        if(filter_var($_POST['id'], FILTER_VALIDATE_EMAIL)){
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

        //connexion via le telephone
        else if(preg_match("/^0[0-9]{9}$/", $_POST['id'])){
            $hash = getHashTel($_POST['id']);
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

        //connexion via le pseudo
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
            <input type="text" name="id" placeholder="Username, mail or phone number" required 
                                    value="<?= htmlspecialchars($_SESSION['id'] ?? '' )?>">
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