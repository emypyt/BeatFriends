<?php
    require_once('utils/header.php') ;
    require_once ("./utils/fonctions.php") ;
require_once ("./utils/fonctionsEditProfil.php") ;
require_once ("./utils/pdo.php") ;
require_once ("./utils/Utilisateur.php") ;

$msgChampVide = null ;
$msgErreur = null ;


    if(!empty($_POST)){


        if(empty($_POST['id']) || empty($_POST['mdp'])){
            $msgChampVide = "Veuillez remplir tous les champs";
        }
        else{
            if(filter_var($_POST['id'], FILTER_VALIDATE_EMAIL)){
                $typeCoor = "email" ;
            }
            else if(preg_match("/^0[0-9]{9}$/")){
                $typeCoor = "tel" ;
            }
            else{
                $typeCoor = "pseudo" ;
            }
            $msgErreur = Utilisateur::verifierIdentifiant($connexion, $_POST['id'], $_POST['mdp'] ,$typeCoor);
            if(empty($msgErreur)){
                $_SESSION['utilisateur'] = Utilisateur::enregistrerUtilisateur($connexion, $_POST['id'], $typeCoor);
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
                                    value="<?= htmlspecialchars($_POST['id'] ?? '' )?>">
        </label>
        <label>
            Password
            <input type="password" name="mdp" required>
            <?php affMessErr($msgChampVide) ?>; ?>
        </label>
    </form>
<?php require_once('utils/footer.php') ?>