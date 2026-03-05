<?php require_once('utils/header.php'); ?>

<div class="editProfil">

    

    <form method="POST" enctype="multipart/form-data">
        <h1>Edit my profile</h1>
        <label>
            <img src="<?= htmlspecialchars($photoProfil ?? '') ?>" alt="profile picture" id="photoProfilPreview">
            <div>
            <p>Change profile picture</p>
            <input type="file" id="photoUpload" name="photoProfil" accept="image/*">
            </div>
        </label>

        <fieldset>
            <legend>
                Security and privacy
            </legend>
            <label for="public" class="radioLabel">
                <input type="radio" name="privacy" id="public" value="public" <?= $isPrivee ? '' : 'checked' ?>>
                Public
            </label>
            <label for="privee" class="radioLabel">
                <input type="radio" name="privacy" id="privee" value="privee" <?= $isPrivee ? 'checked' : '' ?>>
                Private
            </label>
        </fieldset>

        <?php affMessErr($msgPseudo); ?>
        <label for="pseudo">Username:<br>
            <input type="text" id="pseudo" name="pseudo" value="<?= htmlspecialchars($pseudo ?? '') ?>"><br><br>
        </label>

        <label for="nom">Last Name:<br>
            <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom ?? '') ?>"><br><br>
        </label>

        <label for="prenom">First Name:<br>
            <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars(isset($prenom) ? $prenom : '') ?>"><br><br>
        </label>

        <?php affMessErr($msgEmail); ?>
        <label for="email">Email:<br>
            <input type="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>"><br><br>
        </label>

        <?php affMessErr($msgTelephone); ?>
        <label for="telephone">Phone:<br>
            <input type="tel" name="telephone" value="<?= htmlspecialchars($telephone ?? '') ?>"><br><br>
        </label>

        <?php affMessErr($msgMDP); ?>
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

        <button type="submit" class="bouton">Update</button>
    </form>

    <button class="bouton" onclick="window.location.href='/profil/<?= $_SESSION['utilisateur']['pseudo'] ?>'">Go back</button>
</div>



<?php require_once('utils/footer.php'); ?>