<?php
    include_once("./utils/header.php") ;
    include_once("./utils/Utilisateur.php") ;
    include_once("./utils/pdo.php") ;

    $msgNom = null ;
    $msgPseudo = null ;
    $msgNaiss = null ;
    $msgCoor = null ;

    $_SESSION['connecte'] = null ;

    if(!empty($_POST)){

        //Vérification du nom
        $msgNom = Utilisateur::verifierNom($_POST['nom']) ;

        //Vérification du pseudo
        $msgPseudo = Utilisateur::verifierPseudo($_POST['pseudo'], $connexion) ;

        //Vérification du contact
        $msgCoor = Utilisateur::verifierCoor($_POST['coordonnees']) ;


        //Vérification de la date de naissance
        $msgNaiss = Utilisateur::verifierDateNaiss($_POST['dateNaiss']) ;


        if(empty($msgCoor) && empty($msgNaiss) && empty($msgNom) && empty($msgPseudo)){
            if(filter_var($_POST['coordonnees'], FILTER_VALIDATE_EMAIL)){
                $_SESSION['utilisateur'] = new Utilisateur($_POST['nom'], $_POST['pseudo'],
                                                    $_POST['dateNaiss'], $_POST['coordonnees'], "email") ;
            }
            else{
                $_SESSION['utilisateur'] = new Utilisateur($_POST['nom'], $_POST['pseudo'],
                        $_POST['dateNaiss'], $_POST['coordonnees'], "tel") ;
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
            <input type="text" name="nom" required  value ="<?= htmlspecialchars($_POST['nom'] ?? "") ?>">
            <?php affMessErr($msgNom) ;?>
        </label>
        <label>
            Username
            <input type="text" name="pseudo" required value ="<?= htmlspecialchars($_POST['pseudo'] ?? "") ?>">
            <?php affMessErr($msgPseudo);?>
        </label>
        <label>
            Email or phone number
            <input type="text" name="coordonnees" required value ="<?= htmlspecialchars($_POST['coordonnees'] ?? "") ?>">
            <?php affMessErr($msgCoor);?>
        </label>
        <label>
            Date of birth
            <input type="date" name="dateNaiss" required value ="<?= htmlspecialchars($_POST['dateNaiss'] ?? "") ?>">
            <span>format MM/DD/YYYY</span>
            <?php affMessErr($msgNaiss);?>
        </label>
        <button type="submit">Continue -></button>
    </form>

</div>

<?php include_once("./utils/footer.php") ; ?>