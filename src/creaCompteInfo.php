<?php
    include_once("./utils/header.php") ;
//include_once("./utils/pdo.php") ;

    $msgNomVide = null ;
    $msgPseudoVide = null ;
    $msgNaissVide = null ;
    $msgCoorVide = null ;
    $msgPseudoLong = null ;
    $msgCoorInvalide = null ;
    $msgPseudoUtilise = null ;
    $msgAge = null ;

    $_SESSION['connecte'] = null ;

    if(!empty($_POST)){
        if(empty($_POST['nom'])){
            $msgNomVide = "Please enter your name" ;
        }
        else if(empty($_POST['pseudo'])){
            $msgPseudoVide = "Please enter your username" ;
        }
        else if(empty($_POST['coordonnees'])){
            $msgCoorVide = "Please enter an email or a phone number" ;
        }
        else if(empty($_POST['dateNaiss'])){
            $msgNaissVide = "Please enter your birth date" ;
        }
        else if(strlen($_POST['pseudo'])>50){
            $msgPseudoLong = "Your username can handle 50 characters only" ;
        }
        else if(verifyPseudo($connexion, $_POST['pseudo']) != null){
            $msgPseudoUtilise = "Your username is already taken" ;
        }

        else{
            $verifMail = filter_var($_POST['coordonnees'], FILTER_VALIDATE_EMAIL);
            $verifNum = preg_match("/^0[0-9]{9}$/", $_POST['coordonnees']) ;
            if(!$verifMail && !$verifNum){
                $msgCoorInvalide = "Please enter a correct email or phone number" ;
            }
            else{
                $birthDate = new DateTime($_POST['dateNaiss']) ;
                $dateActu = new DateTime();
                $age = $birthDate->diff($dateActu)->y; ;
                if($age<12){
                    $msgAge = "L'age requis pour se connecter est de 12 ans minimum" ;
                }
                else{
                    $_SESSION['nom'] = $_POST['nom'] ;
                    $_SESSION['dateNaiss'] = $birthDate;
                    $_SESSION['pseudo'] = $_POST['pseudo'] ;
                    if(filter_var(($_POST['coordonnees']), FILTER_VALIDATE_EMAIL)){
                        $_SESSION['email'] = $_POST['coordonnees'] ;
                    }
                    else{
                        $_SESSION['telephone'] = $_POST['coordonnees'] ;
                    }
                    header("Location: ./creaCompteMDP.php") ;
                    exit() ;
                }
            }

        }
    }
?>

<div class = "titre"><h1>Create your account</h1></div>

<form method="POST">
    <label>
        Name
        <input type="text" name="nom" required>
        <?php affMessErr($msgNomVide) ;?>
    </label>
    <label>
        Username
        <input type="text" name="pseudo" required>
        <?php affMessErr($msgPseudoVide) ;
                affMessErr($msgPseudoLong) ;
                affMessErr($msgPseudoUtilise) ;?>
    </label>
    <label>
        Email or phone number
        <input type="text" name="coordonnees" required >
        <?php affMessErr($msgCoorVide) ;
                affMessErr($msgCoorInvalide) ;?>
    </label>
    <label>
        Date of birth
        <input type="date" name="dateNaiss" required>
        <span>format MM/DD/YYYY</span>
        <?php affMessErr($msgNaissVide) ;
                affMessErr($msgAge) ;?>
    </label>
    <button type="submit">Continue -></button>
</form>

<?php include_once("./utils/footer.php") ; ?>