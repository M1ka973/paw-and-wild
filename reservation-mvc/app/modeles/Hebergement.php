<?php
// Modèle : lit la table HEBERGEMENT
class Hebergement
{
    private $bdd;

    public function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    public function tous()
    {
        $requete = $this->bdd->query('SELECT * FROM HEBERGEMENT ORDER BY id');
        return $requete->fetchAll();
    }

    // Renvoie l'hébergement, ou false s'il n'existe pas
    public function trouver($id)
    {
        $requete = $this->bdd->prepare('SELECT * FROM HEBERGEMENT WHERE id = ?');
        $requete->execute([$id]);
        return $requete->fetch();
    }
}
