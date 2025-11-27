<?php require_once('utils/header.php') ?>
<?php
Class Publication
{
    private $contenu;
    private $date;
    private $utilisateur;

    public function __construct($contenu, $date, $utilisateur)
    {
        $this->contenu = $contenu;
        $this->date = $date;
        $this->utilisateur = $utilisateur;
    }

    public function getContenu()
    {
        return $this->contenu;
    }

    public function getDate()
    {
        return $this->date;
    }

    public function getUtilisateur()
    {
        return $this->utilisateur;
    }


}
?>
<?php require_once('utils/footer.php') ?>