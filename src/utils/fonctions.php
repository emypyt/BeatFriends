<?php

    function affMessErr(?string $msg=null){
        echo "<span>$msg</span>" ;
    }

    function insertMembreEmail($conn, $nom, $mail, $mdp, $pseudo, $dateNaiss){
        $stmt = $conn->prepare("INSERT into Utilisateur(nom, mail, mdp, pseudo, dateNaiss) VALUES(?,?,?,?,?,?,?);");
        $stmt->execute([$nom, $mail, $mdp, $pseudo, $dateNaiss]);
    }

    function insertMembreTel($conn, $nom, $tel, $mdp, $pseudo, $dateNaiss){
        $stmt = $conn->prepare("INSERT into Utilisateur(nom, tel, mdp, pseudo, dateNaiss) VALUES(?,?,?,?,?,?,?);");
        $stmt->execute([$nom, $tel, $mdp, $pseudo, $dateNaiss]);
    }

    function getHashEmail($conn, $email){
        $stmt = $conn->prepare("Select mdp from Utilisateur where email = ?;");
        $stmt->execute([$email]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res ? $res['mdp'] : null;
    }

    function getHashPseudo($conn, $pseudo){
        $stmt = $conn->prepare("Select mdp from Utilisateur u join membre m on (u.id_utilisateur = m.id_utilisateur) where pseudo = ?;");
        $stmt->execute([$pseudo]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res ? $res['pseudo'] : null;
    }

    function getHashTel($conn, $tel){
        $stmt = $conn->prepare("Select mdp from Utilisateur where tel = ?;");
        $stmt->execute([$tel]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res ? $res['tel'] : null;
    }

    function unicitePseudo($conn, $pseudo){
        $stmt = $conn->prepare("Select pseudo from Utilisateur u join membre m on (u.id_utilisateur = m.id_utilisateur) where pseudo = ?;");
        $stmt->execute([$pseudo]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res ? $res['pseudo'] : null;
    }

?>