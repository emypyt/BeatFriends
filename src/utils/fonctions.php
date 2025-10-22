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

?>