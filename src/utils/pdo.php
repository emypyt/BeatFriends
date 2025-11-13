<?php
    $connexion = null;
    try {
        $connexion = new PDO('mysql:host=localhost;dbname=BeatFriends;charset=utf8','root','root',[PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    } catch(Exception $e){
        die("Erreur connexion bdd" . $e->getMessage());
    }


    function getPublications($connexion){
        try {
            $sql = "SELECT p.contenu, p.date_publication, p.lien, m.pseudo 
                    FROM publication p join membre m on (p.id_utilisateur = m.id_utilisateur)
                    ORDER BY p.date_publication ASC";
            $stmt = $connexion->prepare($sql);
            $stmt->execute();
            $publications = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "<p>Error while fetching posts : " . $e->getMessage() . "</p>";
            $publications = [];
        }
        return $publications;
    }

?>