<?php require_once('utils/header.php');
require_once('utils/fonctionsEditProfil.php');?>

<?php 
    /* if (!isset($_SESSION['connecte']) || $_SESSION['connecte'] !== 'connecte') {
        header('Location: connexion.php');
        exit();
    } */
?>

<?php if (isset($_GET['updated'])): ?>
    <p style="color: green;">Your profile has been updated successfully!</p>
<?php endif; ?>

<?php

//L'utilisateur se connecte forcément avec pseudo, email ou telephone
$pseudo = $_SESSION['pseudo'] ?? null;
$msgPseudo = null;

$email = $_SESSION['email'] ?? null;
$msgEmail = null;

$telephone = $_SESSION['telephone'] ?? null;
$msgTelephone = null;

$nom = null;
$msgNom = null; 

$prenom = null;
$msgPrenom = null; 

$dateNaissance = null; 
$msgDateNaissance = null; 

$msgMdp = null;

$nouvPseudo = null;
$nouvEmail = null;
$nouvTelephone = null;
$nouvNom = null;
$nouvPrenom = null;
$nouvDateNaissance = null;
$nouvMdp = null;

//Remplissage des autres infos selon ce qu'on a
if ($pseudo !== null) {
    $email = getEmailAvecPseudo($connexion, $pseudo);
    $telephone = getTelephoneAvecPseudo($connexion, $pseudo);
}

if ($email !== null) {
    $pseudo = getPseudoAvecEmail($connexion, $email);
    $telephone = getTelephoneAvecEmail($connexion, $email);
}

if ($telephone !== null) {
    $pseudo = getPseudoAvecTelephone($connexion, $telephone);
    $email = getEmailAvecTelephone($connexion, $telephone);
}

$nom = getNom($connexion, $email);
$prenom = getPrenom($connexion, $email);
$dateNaissance = getDateNaissance($connexion, $email);


if (!empty($_POST)) {
    if (empty($_POST['pseudo'])) {
        $msgPseudo = "Please enter your username";
    } else {
        $nouvPseudo = htmlspecialchars($_POST['pseudo']);
        if ($nouvPseudo != $pseudo){
            updatePseudo($connexion, $email, $nouvPseudo);
        }
    }

    if (empty($_POST['nom'])) {
        $msgNom = "Please enter your last name";
    } else {
        $nouvNom = htmlspecialchars($_POST['nom']);
        if ($nouvNom != $nom){
            updateNom($connexion, $email, $nouvNom);
        }
    }

    if (empty($_POST['prenom'])) {
        $msgPrenom = "Please enter your name";
    } else {
        $nouvPrenom = htmlspecialchars($_POST['prenom']);
        if ($nouvPrenom != $prenom){
            updatePrenom($connexion, $email, $nouvPrenom);
        }
    }

    if (empty($_POST['email'])) {
        $msgEmail = "Please enter your email";
    } else {
        $nouvEmail = htmlspecialchars($_POST['email']);
        if ($nouvEmail != $email){
            updateEmail($connexion, $email, $nouvEmail);
        }
    }

    if (empty($_POST['telephone'])) {
        $msgTelephone = "Please enter your phone number";
    } else {
        $nouvTelephone = htmlspecialchars($_POST['telephone']);
        if ($nouvTelephone != $telephone){
            updateTelephone($connexion, $email, $nouvTelephone);
        }
    } 

    if (!empty($_POST['mdp1']) && !empty($_POST['mdp2'])) {
        if ($_POST['mdp1'] == $_POST['mdp2']){
            $nouvMdp = $_POST['mdp1'];
            updateMdp($connexion, $email, $nouvMdp);
        } else {
            $msgMdp = "The passwords do not match, please try again";
        }
    } else if (!empty($_POST['mdp1']) || !empty($_POST['mdp2'])){ //1 des 2 est vide
        $msgMdp = "Please enter the password again";
    }

    if (empty($_POST['dateNaissance'])) {
        $msgDateNaissance = "Please enter your birth day";
    } else {
        $nouvDateNaissance = date('Y-m-d', strtotime($_POST['dateNaissance']));
        if ($nouvDateNaissance != $dateNaissance){
            updateDateNaissance($connexion, $email, $nouvDateNaissance);
        }
    } 

    header('Location: editProfil.php?updated=1');
    exit();


}
?>

<h2>My profile</h2>

<form method="POST">
    <?php affMessErr($msgPseudo); ?>
    <label for="pseudo">Username:<br>
        <input type="text" id="pseudo" name="pseudo" value="<?= htmlspecialchars($pseudo ?? '') ?>"><br><br>
    </label>

    <?php affMessErr($msgPrenom); ?>
    <label for="prenom">First name:<br>
        <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($prenom ?? '') ?>"><br><br>
    </label>

    <?php affMessErr($msgNom); ?>
    <label for="nom">Last Name:<br>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom ?? '') ?>"><br><br>
    </label>

    <?php affMessErr($msgEmail); ?>
    <label for="email">Email:<br>
        <input type="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>"><br><br>
    </label>

    <?php affMessErr($msgTelephone); ?>
    <label for="telephone">Phone:<br>
        <input type="tel" name="telephone" value="<?= htmlspecialchars($telephone ?? '') ?>"><br><br>
    </label>

    <label for="mdp1">New password:<br>
        <input type="password" id="mdp1" name="mdp1"><br><br>
    </label>
    <label for="mdp2">New password: (again)<br>
        <input type="password" id="mdp2" name="mdp2"><br><br>
    </label>

    <?php affMessErr($msgDateNaissance); ?>
    <label for="dateNaissance">Birthday (YYYY-MM-DD):<br>
        <input type="date" name="dateNaissance" value="<?= htmlspecialchars($dateNaissance ?? '') ?>"><br><br>
    </label>

    <button type="submit">Update</button>
</form>

<button onclick="window.location.href='home.php'">Go back</button>

<?php require_once('utils/footer.php'); ?>
