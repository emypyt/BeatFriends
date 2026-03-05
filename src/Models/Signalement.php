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

    
    public static function getSignalementsNonTraites($conn)
    {
        try {
            $sql = "SELECT s.id_signalement, s.id_publication, s.raison, s.date_signalement, s.traite, s.id_utilisateur, u.pseudo
            FROM Signalement s JOIN Utilisateur u ON s.id_utilisateur = u.id_utilisateur 
            WHERE s.traite = 0
            ORDER BY s.date_signalement DESC; ";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $signalements = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            echo "<p>Error while fetching reports : " . $e->getMessage() . "</p>";
            $signalements = [];
        }
        return $signalements;
    }

    public static function getSignalementsTraites($conn)
    {
        try {
            $sql = "SELECT s.id_signalement, s.id_publication, s.raison, s.date_signalement, s.traite, s.id_utilisateur, u.pseudo 
            FROM Signalement s JOIN Utilisateur u ON s.id_utilisateur = u.id_utilisateur 
            WHERE s.traite = 1
            ORDER BY s.date_signalement DESC; ";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $signalements = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            echo "<p>Error while fetching reports : " . $e->getMessage() . "</p>";
            $signalements = [];
        }
        return $signalements;
    }

    public static function getTousSignalements($conn)
    {
        try {
            $sql = "SELECT s.id_signalement, s.id_publication, s.raison, s.date_signalement, s.traite, s.id_utilisateur, u.pseudo 
            FROM Signalement s JOIN Utilisateur u ON s.id_utilisateur = u.id_utilisateur 
            ORDER BY s.date_signalement DESC; ";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $signalements = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            echo "<p>Error while fetching reports : " . $e->getMessage() . "</p>";
            $signalements = [];
        }
        return $signalements;
    }

    public static function ignorerSignalement($conn, $id_signalement)
    {
        try {
            $sql = "UPDATE Signalement SET traite = 1 WHERE id_signalement = :idSignalement";
            $stmt = $conn->prepare($sql);
            $stmt->execute(['idSignalement' => (int)$id_signalement]);
        } catch (PDOException $e) {
            echo "<p>Error while updating report : " . $e->getMessage() . "</p>";
        }
    }


}
