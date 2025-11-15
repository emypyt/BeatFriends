<?php

    function affMessErr(?string $msg=null){
        echo "<span>$msg</span>" ;
    }

    function insertMembreEmail($conn, $nom, $mail, $mdp, $dateNaiss){
        $stmt = $conn->prepare("INSERT into utilisateur(nom, email, mot_de_passe, date_naissance) VALUES(?,?,?,?,?,?);");
        $stmt->execute([$nom, $mail, $mdp, $dateNaiss]);
    }

    function insertMembreTel($conn, $nom, $tel, $mdp, $pseudo, $dateNaiss){
        $stmt = $conn->prepare("INSERT into utilisateur(nom, telephone, mot_de_passe, date_naissance) VALUES(?,?,?,?,?,?);");
        $stmt->execute([$nom, $tel, $mdp, $dateNaiss]);
    }

    function getHashEmail($conn, $email){
        $stmt = $conn->prepare("Select mdp from utilisateur where email = ?;");
        $stmt->execute([$email]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res ? $res['mdp'] : null;
    }

    function getHashPseudo($conn, $pseudo){
        $stmt = $conn->prepare("Select mdp from utilisateur where pseudo = ?;");
        $stmt->execute([$pseudo]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res ? $res['pseudo'] : null;
    }

    function getHashTel($conn, $tel){
        $stmt = $conn->prepare("Select mdp from utilisateur where tel = ?;");
        $stmt->execute([$tel]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res ? $res['tel'] : null;
    }

    function unicitePseudo($conn, $pseudo){
        $stmt = $conn->prepare("Select id_utilisateur from membre where pseudo = ?;");
        $stmt->execute([$pseudo]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res ? $res['pseudo'] : null;
    }

?>