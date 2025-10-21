<?php

    $connexion = null;
	try {
		$connexion = new PDO('mysql:host=localhost;port=8889;dbname=BeatFriends;charset=utf8','root','root',[PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
	} catch(Exception $e){
		die("Erreur connexion bdd" . $e->getMessage());
	}

    //-----------FONCTIONS GET----------
    //AVEC PSEUDO
    function getEmailAvecPseudo($conn, $pseudo) {
        $stmt = $conn->prepare("
            SELECT u.email 
            FROM Membre m INNER JOIN Utilisateur u ON m.id_utilisateur = u.id_utilisateur
            WHERE m.pseudo = :pseudo
        ");
        $stmt->execute(['pseudo' => $pseudo]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ? $result['email'] : null;
    }

    function getTelephoneAvecPseudo($conn, $pseudo) {
        $stmt = $conn->prepare("
            SELECT u.telephone 
            FROM Membre m INNER JOIN Utilisateur u ON m.id_utilisateur = u.id_utilisateur
            WHERE m.pseudo = :pseudo
        ");
        $stmt->execute(['pseudo' => $pseudo]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ? $result['telephone'] : null;
    }

    //AVEC EMAIL
    function getPseudoAvecEmail($conn, $email) {
        $stmt = $conn->prepare("
            SELECT m.pseudo 
            FROM Membre m INNER JOIN Utilisateur u ON m.id_utilisateur = u.id_utilisateur
            WHERE u.email = :email
        ");
        $stmt->execute(['email' => $email]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ? $result['pseudo'] : null;
    }

    function getTelephoneAvecEmail($conn, $email) {
        $stmt = $conn->prepare("
            SELECT u.telephone 
            FROM Utilisateur u
            WHERE u.email = :email
        ");
        $stmt->execute(['email' => $email]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ? $result['telephone'] : null;
    }

    //AVEC TELEPHONE 
    function getPseudoAvecTelephone($conn, $telephone) {
        $stmt = $conn->prepare("
            SELECT m.pseudo 
            FROM Membre m INNER JOIN Utilisateur u ON m.id_utilisateur = u.id_utilisateur
            WHERE u.telephone = :telephone
        ");
        $stmt->execute(['telephone' => $telephone]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ? $result['pseudo'] : null;
    }

    function getEmailAvecTelephone($conn, $telephone) {
        $stmt = $conn->prepare("
            SELECT u.email 
            FROM Utilisateur u
            WHERE u.telephone = :telephone
        ");
        $stmt->execute(['telephone' => $telephone]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ? $result['email'] : null;
    }

    //AUTRES ATTRIBUTS
    function getNom($conn, $email) {
        $stmt = $conn->prepare("
            SELECT u.nom 
            FROM Utilisateur u
            WHERE u.email = :email
        ");
        $stmt->execute(['email' => $email]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ? $result['nom'] : null;
    }

    function getPrenom($conn, $email) {
        $stmt = $conn->prepare("
            SELECT u.prenom 
            FROM Utilisateur u
            WHERE u.email = :email
        ");
        $stmt->execute(['email' => $email]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ? $result['prenom'] : null;
    }

    function getDateNaissance($conn, $email) {
        $stmt = $conn->prepare("
            SELECT u.date_naissance 
            FROM Utilisateur u
            WHERE u.email = :email
        ");
        $stmt->execute(['email' => $email]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ? $result['date_naissance'] : null;
    }

    //----------FONCTIONS UPDATE----------
    function updatePseudo($conn, $email, $nouvPseudo) {
        $stmt = $conn->prepare("
            UPDATE Membre
            SET pseudo = :pseudo
            WHERE id_utilisateur = (
                SELECT id_utilisateur FROM Utilisateur WHERE email = :email
            )
        ");
        $stmt->execute([
            'pseudo' => $nouvPseudo,
            'email' => $email
        ]);
        return $stmt->rowCount() > 0;
    }

    function updateNom($conn, $email, $nouvNom) {
        $stmt = $conn->prepare("
            UPDATE Utilisateur
            SET nom = :nom
            WHERE email = :email
        ");
        $stmt->execute([
            'nom' => $nouvNom,
            'email' => $email
        ]);
        return $stmt->rowCount() > 0;
    }

    function updatePrenom($conn, $email, $nouvPrenom) {
        $stmt = $conn->prepare("
            UPDATE Utilisateur
            SET prenom = :prenom
            WHERE email = :email
        ");
        $stmt->execute([
            'prenom' => $nouvPrenom,
            'email' => $email
        ]);
        return $stmt->rowCount() > 0;
    }

    function updateEmail($conn, $email, $nouvEmail) {
        $stmt = $conn->prepare("
            UPDATE Utilisateur
            SET email = :emailNew
            WHERE email = :emailOld
        ");
        $stmt->execute([
            'emailNew' => $nouvEmail,
            'emailOld' => $email
        ]);
        return $stmt->rowCount() > 0;
    }


    function updateTelephone($conn, $email, $nouvTelephone) {
        $stmt = $conn->prepare("
            UPDATE Utilisateur
            SET telephone = :telephone
            WHERE email = :email
        ");
        $stmt->execute([
            'telephone' => $nouvTelephone,
            'email' => $email
        ]);
        return $stmt->rowCount() > 0;
    }

    function updateDateNaissance($conn, $email, $nouvDateNaissance) {
        $stmt = $conn->prepare("
            UPDATE Utilisateur
            SET date_naissance = :dateNaissance
            WHERE email = :email
        ");
        $stmt->execute([
            'dateNaissance' => $nouvDateNaissance,
            'email' => $email
        ]);
        return $stmt->rowCount() > 0;
    }

    function updateMdp($conn, $email, $nouvMdp) {
        $mdp_hache = password_hash($nouvMdp, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("
            UPDATE Utilisateur
            SET mot_de_passe = :mdp
            WHERE email = :email
        ");
        $stmt->execute([
            'mdp' => $mdp_hache,
            'email' => $email
        ]);
        return $stmt->rowCount() > 0;
    }
?>
