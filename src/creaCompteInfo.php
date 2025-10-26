<?php
    include_once("./utils/header.php") ;
//include_once("./utils/pdo.php") ;

    $msgNom = null ;
    $msgPseudo = null ;
    $msgNaiss = null ;
    $msgCoor = null ;

    $_SESSION['connecte'] = null ;

    if(!empty($_POST)){
        //Vérification du nom
        if(empty($_POST['nom'])){
            $msgNom = "Please enter your name" ;
        }

        //Vérification du pseudo
        if(empty($_POST['pseudo'])){
            $msgPseudo = "Please enter your username" ;
        }
        else if(strlen($_POST['pseudo'])>50){
            $msgPseudo = "Your username can handle 50 characters only" ;
        }
        else if(verifyPseudo($connexion, $_POST['pseudo']) != null){
            $msgPseudo = "Your username is already taken" ;
        }

        //Vérification du contact
        if(empty($_POST['coordonnees'])){
            $msgCoor= "Please enter an email or a phone number" ;
        }
        else{
            $verifMail = filter_var($_POST['coordonnees'], FILTER_VALIDATE_EMAIL);
            $verifNum = preg_match("/^0[0-9]{9}$/", $_POST['coordonnees']) ;
            if(!$verifMail && !$verifNum){
                $msgCoor= "Please enter a correct email or phone number" ;
            }
        }
        //Vérification de la date de naissance
        if(empty($_POST['dateNaiss'])){
            $msgNaiss= "Please enter your birth date" ;
        }
        else{
            $birthDate = new DateTime($_POST['dateNaiss']) ;
            $dateActu = new DateTime();
            $age = $birthDate->diff($dateActu)->y; ;
            if($age<12){
                $msgNaiss = "L'age requis pour se connecter est de 12 ans minimum" ;
            }
        }
        

            
 
        if(empty($msgCoor) && empty($msgNaiss) && empty($msgNom) && empty($msgPseudo)){
            $_SESSION['nom'] = $_POST['nom'] ;
            $_SESSION['dateNaiss'] = $_POST['dateNaiss'];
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
?>

<div class="createAccount">
    <h1>Create your account</h1>

    <form method="POST">
        <label>
            Name
            <input type="text" name="nom" required>
            <?php affMessErr($msgNom) ;?>
        </label>
        <label>
            Username
            <input type="text" name="pseudo" required>
            <?php affMessErr($msgPseudo);?>
        </label>
        <label>
            Email or phone number
            <input type="text" name="coordonnees" required >
            <?php affMessErr($msgCoor);?>
        </label>
        <label>
            Date of birth
            <input type="date" name="dateNaiss" required>
            <span>format MM/DD/YYYY</span>
            <?php affMessErr($msgNaiss);?>
        </label>
        <button type="submit">Continue -></button>
    </form>

</div>

<?php include_once("./utils/footer.php") ; ?>