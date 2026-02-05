<?php

class Signalement
{
    public static function verifierRaison($raison)
    {
        $valid = ['dislike', 'bullying', 'violence', 'nudity', 'scam'];
        if (!$raison || !in_array($raison, $valid)) {
            return "Invalid reason";
        }
        return null;
    }

    public static function aDejaSignale($conn, $idPublication, $idUtilisateur)
    {
        $stmt = $conn->prepare("
        SELECT COUNT(*) 
        FROM Signalement 
        WHERE id_publication = :idPub AND id_utilisateur = :idUser
    ");
        $stmt->execute([
            'idPub' => (int)$idPublication,
            'idUser' => (int)$idUtilisateur
        ]);
        return $stmt->fetchColumn() > 0;
    }


    public static function enregistrerBDD($idPublication, $idUtilisateur, $raison, $conn)
    {
        $stmt = $conn->prepare("
        INSERT INTO Signalement (id_publication, id_utilisateur, raison) 
        VALUES (:idPub, :idUser, :raison)
    ");
        $stmt->execute([
            'idPub' => (int)$idPublication,
            'idUser' => (int)$idUtilisateur,
            'raison' => $raison
        ]);
    }
}
