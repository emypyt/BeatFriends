<?php
include_once("./utils/fonctions.php") ;
include_once("./utils/fonctionsEditProfil.php") ;
Class  Utilisateur
{
    private $pseudo;
    private $dateNaiss;
    private $coordonnees;
    private $nom;

    private $typecoor;

    /**
     * @param $dateNaiss
     */
    public function __construct($nom, $pseudo, $dateNaiss, $coordonnees, $typecoor)
    {
        $this->nom = $nom;
        $this->coordonnees = $coordonnees;
        $this->pseudo = $pseudo;
        $this->dateNaiss = $dateNaiss;
        $this->typecoor = $typecoor;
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
        } else if (unicitePseudo($connexion, $pseudo) != null) {
            return "Your username is already taken";
        } else {
            return null;
        }
    }

    public static function verifierCoor($coordonnees)
    {
        if (empty($coordonnees)) {
            return "Please enter an email or a phone number";
        } else {
            $verifMail = filter_var($coordonnees, FILTER_VALIDATE_EMAIL);
            $verifNum = preg_match("/^0[0-9]{9}$/", $coordonnees);
            if (!$verifMail && !$verifNum) {
                return "Please enter a correct email or phone number";
            }
        }
        return null;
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
                return "L'age requis pour se connecter est de 12 ans minimum";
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
            return "Le mot de passe doit contenir 8 caractere minimum";
        }
        return null;
    }

    public static function enregistrerBDD($nom, $coordonnees, $mdp, $dateNaiss, $typeCoor, $connexion)
    {
        if ($typeCoor == "tel") {
            insertMembreTel($connexion, $nom, $coordonnees, $mdp,
                 $dateNaiss);
        } else {
            insertMembreEmail($connexion, $nom, $coordonnees, $mdp,
                 $dateNaiss);
        }
    }

    public static function verifierIdentifiant($id, $mdp, $typeCoor, $connexion)
    {
        switch ($typeCoor) {
            case "tel":
                $hash = getHashTel($connexion, $id);
                if($hash == null){
                    return "Incorrect phone number";
                }
                else if(!password_verify($mdp, $hash)){
                    return "Incorrect password";
                }
                break ;
            case "email":
                $hash = getHashEmail($connexion, $id);
                if($hash == null){
                    return "Incorrect email";
                }
                else if(!password_verify($mdp, $hash)){
                    return "Incorrect password";
                }
                break ;
            case "pseudo":
                $hash = getHashPseudo($connexion, $id);
                if($hash == null){
                    return "Incorrect Username";
                }
                else if(!password_verify($mdp, $hash)){
                    return "Incorrect password";
                }
                break ;
            default: return "Incorrect username";
        }
        Utilisateur::enregistrerUtilisateur($id, $typeCoor);
    }

    public static function enregistrerUtilisateur($id, $typeCoor, $connexion)
    {
        $email = null ;
        $tel = null ;
        switch ($typeCoor) {
            case "tel":
                $pseudo = getPseudoAvecTelephone($connexion, $id);
                break ;
            case "email":
                $pseudo = getPseudoAvecEmail($connexion, $id);
                break ;
            case "pseudo":
                $email = getEmailAvecPseudo($connexion, $id);
                if(empty($email)){
                    $tel = getTelephoneAvecPseudo($connexion, $id);
                }
                break ;
            default: return null ;
        }
        $nom = getNom($connexion, $pseudo);
        $dateNaissance = getDateNaissance($connexion, $pseudo);
        if(empty($email)&&empty($tel)){
            return new Utilisateur($nom, $pseudo, $dateNaissance, $id, $typeCoor);
        }
        else if(!empty($email)){
            return new Utilisateur($nom, $pseudo, $dateNaissance, $email, "email");
        }
        else if(!empty($tel)){
            return new Utilisateur($nom, $pseudo, $dateNaissance, $tel, "tel");
        }
        else return null;
    }


}

?>