<?php
class AccueilControleur
{
    public function index()
    {
        $modele = new Hebergement(connexion());
        $hebergements = $modele->tous();
        $valeurs = [];
        $titre = 'Paw & Wild — Nature Resort';

        require 'app/vues/commun/entete.php';
        require 'app/vues/accueil/index.php';
        require 'app/vues/commun/pied.php';
    }
}
