<?php
    include_once("./utils/header.php") ;
?>

<div class="createAccount">
    

    <form method="POST" enctype="multipart/form-data">
        <h1>Create your account</h1>
        <label>
            Profile picture
            <input type="file" name="photoProfil" accept="image/*">
        </label>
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
            <span>format DD/MM/YYYY</span>
            <?php affMessErr($msgNaiss);?>
        </label>
        <button type="submit" class="bouton">Continue -></button>
    </form>

</div>

<?php include_once("./utils/footer.php") ; ?>