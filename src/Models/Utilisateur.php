<?php
Class  Utilisateur
{
    private $pseudo;
    private $dateNaiss;
    private $coordonnees;
    private $nom;
    private $prenom;
    private $typecoor;

    /**
     * @param $dateNaiss
     */
    public function __construct($nom, $pseudo, $dateNaiss, $coordonnees, $typecoor, $prenom)
    {
        $this->nom = $nom;
        $this->coordonnees = $coordonnees;
        $this->pseudo = $pseudo;
        $this->dateNaiss = $dateNaiss;
        $this->typecoor = $typecoor;
        $this->prenom = $prenom;
    }



    public function getNom()
    {
        return $this->nom;
    }

    public function getPseudo()
    {
        return $this->pseudo;
    }

    public function getDateNaiss()
    {
        return $this->dateNaiss;
    }

    public function getCoordonnees()
    {
        return $this->coordonnees;
    }

    public function getTypecoor()
    {
        return $this->typecoor;
    }

    public function setNom($nom)
    {
        $this->nom = $nom;
    }

    public function setPseudo($pseudo)
    {
        $this->pseudo = $pseudo;
    }

    public function setDateNaiss($dateNaiss)
    {
        $this->dateNaiss = $dateNaiss;
    }

    public function setCoordonnees($coordonnees)
    {
        $this->coordonnees = $coordonnees;
    }

    public function setTypecoor($typecoor)
    {
        $this->typecoor = $typecoor;
    }

    public function getPrenom(){
        return $this->prenom;
    }
    public function setPrenom($prenom){
        $this->prenom = $prenom;
    }
    public static function verifierNom($nom)
    {
        if (empty($nom)) {
            return "Please enter a name";
        }
        return null;
    }

    public static function verifierPseudo($pseudo, $connexion)
    {
        if (empty($pseudo)) {
            return "Please enter your username";
        } else if (strlen($pseudo) > 50) {
            return "Your username can handle 50 characters only";
        } else if (Utilisateur::unicitePseudo($connexion, $pseudo) != null) {
            return "Your username is already taken";
        } else {
            return null;
        }
    }

    public static function verifierCoor($coordonnees, $connexion)
    {
        if (empty($coordonnees)) {
            return "Please enter an email or a phone number";
        } else {
            if (filter_var($coordonnees, FILTER_VALIDATE_EMAIL)) {
                return Utilisateur::uniciteMail($connexion, $coordonnees) ? "Your email is already linked to another account" : null;
            } elseif (preg_match("/^0[0-9]{9}$/", $coordonnees)) {
                return Utilisateur::uniciteTel($connexion, $coordonnees) ? "Your phone number is already linked to another account" : null;
            } else {
                return "Please enter a valid email or phone number";
            }
        }
    }

    public static function verifierDateNaiss($dateNaiss)
    {
        if (empty($dateNaiss)) {
            return "Please enter your birth date";
        } else {
            $birthDate = new DateTime($dateNaiss);
            $dateActu = new DateTime();
            $age = $birthDate->diff($dateActu)->y;;
            if ($age < 12) {
                return "You must be at least 12 years old";
            }
        }
        return null;
    }

    public static function verifierMDP($mdp, $confMDP)
    {
        if (empty($mdp)) {
            return "Enter a password";
        } else if (empty($confMDP)) {
            return "Confirm your password";
        } else if ($mdp != $confMDP) {
            return "Passwords do not match";
        } else if (!preg_match("/[a-z]/", $mdp)) {
            return "Please at least one lowercase letter";
        } else if (!preg_match("/[A-Z]/", $mdp)) {
            return "Please at least one uppercase letter";
        } else if (!preg_match("/[0-9]/", $mdp)) {
            return "Please at least one number";
        } else if (!preg_match("/[@#$%^&+=!]/", $mdp)) {
            return "Please at least one special character";
        } else if (strlen($mdp) < 8) {
            return "At least 8 characters";
        }
        return null;
    }

    public static function enregistrerBDD($nom, $coordonnees, $mdp, $dateNaiss, $typeCoor, $pseudo, $connexion)
    {
        if ($typeCoor == "tel") {
            Utilisateur::insertMembreTel($connexion, $nom, $coordonnees, $mdp,
                 $dateNaiss, $pseudo);
        } else {
            Utilisateur::insertMembreEmail($connexion, $nom, $coordonnees, $mdp,
                 $dateNaiss, $pseudo);
        }
    }

    public static function verifierIdentifiant($id, $mdp, $typeCoor, $connexion)
    {
        switch ($typeCoor) {
            case "tel":
                $hash = Utilisateur::getHashTel($connexion, $id);
                if($hash == null){
                    return "Incorrect phone number";
                }
                else if(!password_verify($mdp, $hash)){
                    return "Incorrect password";
                }
                break ;
            case "email":
                $hash = Utilisateur::getHashEmail($connexion, $id);
                if($hash == null){
                    return "Incorrect email";
                }
                else if(!password_verify($mdp, $hash)){
                    return "Incorrect password";
                }
                break ;
            case "pseudo":
                $hash = Utilisateur::getHashPseudo($connexion, $id);
                if($hash == null){
                    return "Incorrect Username";
                }
                else if(!password_verify($mdp, $hash)){
                    return "Incorrect password";
                }
                break ;
            default: return "Incorrect username";
        }
        Utilisateur::enregistrerUtilisateur($id, $typeCoor, $connexion);
    }

    public static function enregistrerUtilisateur($id, $typeCoor, $connexion)
    {
        $email = null ;
        $tel = null ;
        switch ($typeCoor) {
            case "tel":
                $pseudo = Utilisateur::getPseudoAvecTelephone($connexion, $id);
                break ;
            case "email":
                $pseudo = Utilisateur::getPseudoAvecEmail($connexion, $id);
                break ;
            case "pseudo":
                $email = Utilisateur::getEmailAvecPseudo($connexion, $id);
                $pseudo = $id ;
                if(empty($email)){
                    $tel = Utilisateur::getTelephoneAvecPseudo($connexion, $id);
                }
                break ;
            default: return null ;
        }
        $nom = Utilisateur::getNomBD($connexion, $pseudo);
        $dateNaissance = Utilisateur::getDateNaissance($connexion, $pseudo);
        $prenom = Utilisateur::getPrenomBD($connexion, $pseudo);
        if(empty($email)&&empty($tel)){
            return new Utilisateur($nom, $pseudo, $dateNaissance, $id, $typeCoor, $prenom);
        }
        else if(!empty($email)){
            return new Utilisateur($nom, $pseudo, $dateNaissance, $email, "email", $prenom);
        }
        else if(!empty($tel)){
            return new Utilisateur($nom, $pseudo, $dateNaissance, $tel, "tel", $prenom);
        }
        else return null;
    }

    public static function insertMembreEmail($conn, $nom, $mail, $mdp, $dateNaiss, $pseudo){
        $stmt = $conn->prepare("INSERT into Utilisateur(nom, email, mot_de_passe, date_naissance, pseudo) VALUES(?,?,?,?,?);");
        $stmt->execute([$nom, $mail, $mdp, $dateNaiss, $pseudo]);
    }

    public static function insertMembreTel($conn, $nom, $tel, $mdp, $dateNaiss, $pseudo){
        $stmt = $conn->prepare("INSERT into Utilisateur(nom, telephone, mot_de_passe, date_naissance, pseudo) VALUES(?,?,?,?,?);");
        $stmt->execute([$nom, $tel, $mdp, $dateNaiss, $pseudo]);
    }

    public static function getHashEmail($conn, $email){
        $stmt = $conn->prepare("Select mot_de_passe from Utilisateur where email = ?;");
        $stmt->execute([$email]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res ? $res['mdp'] : null;
    }

    public static function getHashPseudo($conn, $pseudo){
        $stmt = $conn->prepare("Select mot_de_passe from Utilisateur where pseudo = ?;");
        $stmt->execute([$pseudo]);
        $res = $stmt->fetch(PDO::FETCH_COLUMN);
        return $res ;
    }

    public static function getHashTel($conn, $tel){
        $stmt = $conn->prepare("Select mot_de_passe from Utilisateur where tel = ?;");
        $stmt->execute([$tel]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res ? $res['tel'] : null;
    }

    public static function unicitePseudo($conn, $pseudo){
        $stmt = $conn->prepare("Select id_utilisateur from Utilisateur where pseudo = ?;");
        $stmt->execute([$pseudo]);
        $res = $stmt->fetch(PDO::FETCH_COLUMN);
        return $res ? $res : null;
    }

    public static function uniciteMail($conn, $mail){
        $stmt = $conn->prepare("Select id_utilisateur from Utilisateur where email = ?;");
        $stmt->execute([$mail]);
        $res = $stmt->fetch(PDO::FETCH_COLUMN);
        return $res ? $res : null;
    }

    public static function uniciteTel($conn, $tel){
        $stmt = $conn->prepare("Select id_utilisateur from Utilisateur where telephone = ?;");
        $stmt->execute([$tel]);
        $res = $stmt->fetch(PDO::FETCH_COLUMN);
        return $res ? $res : null;
    }



    //-----------FONCTIONS GET----------
    //AVEC PSEUDO
    public static function getEmailAvecPseudo($conn, $pseudo) {
        $stmt = $conn->prepare("SELECT email from Utilisateur where pseudo = ?;");
        $stmt->execute([$pseudo]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['email'] : null;
    }

    public static function getTelephoneAvecPseudo($conn, $pseudo) {
        $stmt = $conn->prepare("
            SELECT telephone from Utilisateur where pseudo = ?;
        ");
        $stmt->execute([$pseudo]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ? $result['telephone'] : null;
    }

    //AVEC EMAIL
    public static function getPseudoAvecEmail($conn, $email) {
        $stmt = $conn->prepare("
            SELECT m.pseudo 
            FROM Membre m INNER JOIN Utilisateur u ON m.id_utilisateur = u.id_utilisateur
            WHERE u.email = :email
        ");
        $stmt->execute(['email' => $email]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ? $result['pseudo'] : null;
    }

    public static function getTelephoneAvecEmail($conn, $email) {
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
    public static function getPseudoAvecTelephone($conn, $telephone) {
        $stmt = $conn->prepare("
            SELECT m.pseudo 
            FROM Membre m INNER JOIN Utilisateur u ON m.id_utilisateur = u.id_utilisateur
            WHERE u.telephone = :telephone
        ");
        $stmt->execute(['telephone' => $telephone]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ? $result['pseudo'] : null;
    }

    public static function getEmailAvecTelephone($conn, $telephone) {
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
    public static function getNomBD($conn, $pseudo) {
        $stmt = $conn->prepare("
            SELECT u.nom 
            FROM Utilisateur u
            WHERE u.pseudo = :pseudo
        ");
        $stmt->execute(['pseudo' => $pseudo]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ? $result['nom'] : null;
    }

    public static function getPrenomBD($conn, $pseudo) {
        $stmt = $conn->prepare("
            SELECT prenom 
            FROM Utilisateur 
            WHERE pseudo = :pseudo ;
        ");
        $stmt->execute(['pseudo' => $pseudo]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ? $result['prenom'] : null;
    }

    public static function getDateNaissance($conn, $pseudo) {
        $stmt = $conn->prepare("
            SELECT u.date_naissance 
            FROM Utilisateur u
            WHERE u.pseudo = :pseudo;
            ") ;

        $stmt->execute(['pseudo' => $pseudo]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ? $result['date_naissance'] : null;
    }

    public static function getPhotoProfil($pseudo, $connexion){
        $stmt = $connexion->prepare("Select photo from Utilisateur where pseudo = ?;") ;
        $stmt->execute([$pseudo]) ;
        $res = $stmt->fetch(PDO::FETCH_COLUMN) ;
        return $res ? $res : null ;
    }

    public static function getPseudoById($id, $connexion){
        $stmt = $connexion->prepare("SELECT pseudo FROM Utilisateur WHERE id_utilisateur = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $row['pseudo'] : null;
    }

    //----------FONCTIONS UPDATE----------
    public static function updatePseudo($conn, $pseudo, $nouvPseudo) {
        $stmt = $conn->prepare("
            UPDATE Utilisateur
            SET pseudo = :newPseudo
            WHERE pseudo = :oldPseudo ;
        ");
        $stmt->execute([
            'newPseudo' => $nouvPseudo,
            'oldPseudo' => $pseudo
        ]);
    }

    public static function updateNom($conn, $pseudo, $nouvNom) {
        $stmt = $conn->prepare("
            UPDATE Utilisateur
            SET nom = :nom
            WHERE pseudo = :pseudo
        ");
        $stmt->execute([
            'nom' => $nouvNom,
            'pseudo' => $pseudo
        ]);
    }

    public static function updatePrenom($conn, $pseudo, $nouvPrenom) {
        $stmt = $conn->prepare("
            UPDATE Utilisateur
            SET prenom = :prenom
            WHERE pseudo = :pseudo
        ");
        $stmt->execute([
            'prenom' => $nouvPrenom,
            'pseudo' => $pseudo
        ]);
        return $stmt->rowCount() > 0;
    }

    public static function updateEmail($conn, $pseudo, $nouvEmail) {
        $stmt = $conn->prepare("
            UPDATE Utilisateur
            SET email = :emailNew
            WHERE pseudo = :pseudo
        ");
        $stmt->execute([
            'emailNew' => $nouvEmail,
            'pseudo' => $pseudo
        ]);
        return $stmt->rowCount() > 0;
    }


    public static function updateTelephone($conn, $pseudo, $nouvTelephone) {
        $stmt = $conn->prepare("
            UPDATE Utilisateur
            SET telephone = :telephone
            WHERE pseudo = :pseudo
        ");
        $stmt->execute([
            'telephone' => $nouvTelephone,
            'pseudo' => $pseudo
        ]);
        return $stmt->rowCount() > 0;
    }

    public static function updateDateNaissance($conn, $pseudo, $nouvDateNaissance) {
        $stmt = $conn->prepare("
            UPDATE Utilisateur
            SET date_naissance = :dateNaissance
            WHERE pseudo = :pseudo
        ");
        $stmt->execute([
            'dateNaissance' => $nouvDateNaissance,
            'pseudo' => $pseudo
        ]);
        return $stmt->rowCount() > 0;
    }

    public static function updateMdp($conn, $pseudo, $nouvMdp) {
        $mdp_hache = password_hash($nouvMdp, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("
            UPDATE Utilisateur
            SET mot_de_passe = :mdp
            WHERE pseudo = :pseudo
        ");
        $stmt->execute([
            'mdp' => $mdp_hache,
            'pseudo' => $pseudo
        ]);
        return $stmt->rowCount() > 0;
    }

    public static function getNbPost($pseudo, $connexion){
        $stmt = $connexion->prepare("
                Select COUNT(id_publication) from Publication where id_utilisateur = (
                    Select id_utilisateur from Utilisateur where pseudo = ?);") ;
        $stmt->execute([$pseudo]) ;
        $res = $stmt->fetch(PDO::FETCH_COLUMN) ;
        return $res ? $res : 0 ;
    }

    public static function getNbFollowers($pseudo, $connexion){
        $stmt = $connexion->prepare("
        Select COUNT(distinct id_utilisateur1) from EtreAmis where id_utilisateur2 = (
                    select id_utilisateur from Utilisateur where pseudo = ?);") ;
        $stmt->execute([$pseudo]) ;
        $res = $stmt->fetch(PDO::FETCH_COLUMN) ;
        return $res ? $res : 0 ;
    }

    public static function getNbFollowing($pseudo, $connexion){
        $stmt = $connexion->prepare("
        Select COUNT(distinct id_utilisateur2) from EtreAmis where id_utilisateur1 = (
                    select id_utilisateur from Utilisateur where pseudo = ?);") ;
        $stmt->execute([$pseudo]) ;
        $res = $stmt->fetch(PDO::FETCH_COLUMN) ;
        return $res ? $res : 0 ;
    }

    public static function seSuivent($pseudo1, $pseudo2, $connexion){
        $stmt = $connexion->prepare("Select id_utilisateur from Utilisateur where pseudo = ?") ;
        $stmt->execute([$pseudo1]) ;
        $id1 = $stmt->fetch(PDO::FETCH_COLUMN) ;

        $stmt = $connexion->prepare("Select id_utilisateur2 from Suivre where id_utilisateur1 = ?") ;
        $stmt->execute([$pseudo2]) ;
        $id2 = $stmt->fetch(PDO::FETCH_COLUMN) ;

        $stmt = $connexion->prepare("Select * from Suivre where id_utilisateur1 = ? and id_utilisateur2 = ?") ;
        $stmt->execute([$id1, $id2]) ;
        $res = $stmt->fetch(PDO::FETCH_COLUMN) ;
        return $res ? $res : null ;
    }

    public static function getStatut($pseudo1, $pseudo2, $connexion)
    {
        $stmt = $connexion->prepare("Select id_utilisateur from Utilisateur where pseudo = ?") ;
        $stmt->execute([$pseudo1]) ;
        $id1 = $stmt->fetch(PDO::FETCH_COLUMN) ;

        $stmt = $connexion->prepare("Select id_utilisateur from Utilisateur where pseudo = ?") ;
        $stmt->execute([$pseudo2]) ;
        $id2 = $stmt->fetch(PDO::FETCH_COLUMN) ;

        $stmt = $connexion->prepare("Select statut from EtreAmis where id_utilisateur1 = ? AND id_utilisateur2 = ?") ;
        $stmt->execute([$id1, $id2]) ;


        $res = $stmt->fetch(PDO::FETCH_COLUMN) ;
        return $res ? $res : null ;
    }

    public static function getStatutByID($idExpe, $idDest, $connexion)
    {

        $stmt = $connexion->prepare("Select statut from EtreAmis where id_utilisateur1 = ? AND id_utilisateur2 = ?") ;
        $stmt->execute([$idExpe, $idDest]) ;


        $res = $stmt->fetch(PDO::FETCH_COLUMN) ;
        return $res ? $res : null ;
    }

    public static function getId($pseudo, $connexion){
        $stmt = $connexion->prepare("Select id_utilisateur from Utilisateur where pseudo = ?");
        $stmt->execute([$pseudo]) ;
        $res = $stmt->fetch(PDO::FETCH_COLUMN) ;
        return $res ? $res : null ;
    }
    public static function isPrivee($id, $connexion){
        $stmt = $connexion->prepare("Select privee from Utilisateur where id_utilisateur = ?");
        $stmt->execute([$id]) ;
        $res = $stmt->fetch(PDO::FETCH_COLUMN) ;
        return $res ? $res : 0 ;
    }

    public static function updateTypeCompte($pseudo, $typeCompte, $connexion){
        $stmt = $connexion->prepare("UPDATE Utilisateur SET privee = ? WHERE pseudo = ?");
        $stmt->execute([$typeCompte, $pseudo]) ;
        return $stmt->rowCount() > 0  ;
    }

    public static function updatePhotoProfil($conn, $pseudo, $photoPath) {
        $stmt = $conn->prepare("
            UPDATE Utilisateur
            SET photo = :photo
            WHERE pseudo = :pseudo
        ");
        $stmt->execute([
            'photo' => $photoPath,
            'pseudo' => $pseudo
        ]);
        return $stmt->rowCount() > 0;
    }

    public static function sabonner($connexion, $idExpe, $idDest){
        $isPrivee = Utilisateur::isPrivee($idDest, $connexion);
        $statutInverse = Utilisateur::getStatutByID($idDest, $idExpe, $connexion);
        $contenuNotif ="" ;
        $res = null;

        if($isPrivee==1 && empty($statutInverse)){
            $stmt = $connexion->prepare("Insert into EtreAmis(id_utilisateur1, id_utilisateur2, statut, date_relation) values (?, ?, ?, NOW()) ;");
            $stmt->execute([$idExpe, $idDest, "en_attente"]) ;
            $res =  "en_attente" ;
        }
        else {
            if($statutInverse=="en_attente"){
                $stmt = $connexion->prepare("Update EtreAmis set statut = 'ami' where id_utilisateur1 = ? and id_utilisateur2 = ?") ;
                $stmt->execute([$idDest, $idExpe]) ;
            }
            $stmt = $connexion->prepare("Insert into EtreAmis(id_utilisateur1, id_utilisateur2, statut, date_relation) values (?, ?, ?, NOW()) ;");
            $stmt->execute([$idExpe, $idDest, "ami"]) ;
            $res =  "ami" ;
        }
        return $res ;

    }

    public static function desabonner($connexion, $idExpe, $idDest){
        $isPrivee = Utilisateur::isPrivee($idExpe, $connexion);
        $statutInverse = Utilisateur::getStatutByID($idDest, $idExpe, $connexion);
        if($isPrivee==1 && $statutInverse=="ami"){
            $stmt = $connexion->prepare("Update EtreAmis set statut = 'en_attente' where id_utilisateur1 = ? and id_utilisateur2 = ?") ;
            $stmt->execute([$idDest, $idExpe]) ;
            $res = "en_attente" ;
        }
        $stmt = $connexion->prepare("Delete from EtreAmis where id_utilisateur1 = ? AND id_utilisateur2 = ? ;") ;
        $stmt->execute([$idExpe, $idDest]) ;
        if(!isset($res)){
            $res = "ok" ;
        }
        return $res ;
    }

    public static function getConvs($id, $connexion){

        $stmt = $connexion->prepare("SELECT
                                        m.id,
                                        m.contenu,
                                        m.date,
                                        u.pseudo AS pseudo_autre
                                    FROM Messages m
                                    JOIN (
                                        SELECT
                                            LEAST(idExpe, idDest) AS u1,
                                            GREATEST(idExpe, idDest) AS u2,
                                            MAX(id) AS last_id
                                        FROM Messages
                                        WHERE idExpe = :idUser OR idDest = :idUser
                                        GROUP BY u1, u2
                                    ) t ON m.id = t.last_id
                                    JOIN Utilisateur u
                                        ON u.id_utilisateur = CASE
                                            WHEN m.idExpe = :idUser THEN m.idDest
                                            ELSE m.idExpe
                                        END
                                    ORDER BY m.date DESC;"
                                    ) ;  
        $stmt->execute(['idUser' => $id]) ;
        $res = $stmt->fetchAll(PDO::FETCH_ASSOC); 
        return $res ;
    }

    public static function getMessage($id, $idDest, $connexion){
        $stmt = $connexion->prepare("Select m.contenu, m.date, uExpe.pseudo as pseudoExpe, uDest.pseudo as pseudoDest 
                                    from Messages m join Utilisateur uExpe on uExpe.id_utilisateur = m.idExpe
                                    join Utilisateur uDest on uDest.id_utilisateur = m.idDest 
                                     where (m.idExpe = ? and m.idDest = ?) or (m.idExpe = ? and m.idDest = ?) 
                                     order by m.date asc") ;  
        $stmt->execute([$id, $idDest, $idDest, $id]) ;
        $res = $stmt->fetchAll(PDO::FETCH_ASSOC); 
        return $res ;
    }

    public static function envoyerMessage($idExpe, $idDest, $message, $connexion){
        $stmt = $connexion->prepare("Insert into Messages(idExpe, idDest, contenu) values (?, ?, ?) ;") ;
        $stmt->execute([$idExpe, $idDest, $message]) ;
    }
}
?>