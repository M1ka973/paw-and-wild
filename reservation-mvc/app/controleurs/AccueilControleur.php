<?php
class AccueilControleur
{
    public function index()
    {
        $bdd = connexion();
        $modeleHebergement = new Hebergement($bdd);
        $hebergements = $modeleHebergement->tous();
        $modeleAvis = new Avis($bdd);
        $avis = $modeleAvis->derniers();

        // Message affiché une seule fois, après l'envoi d'un avis
        $message = $_SESSION['message'] ?? '';
        unset($_SESSION['message']);

        $valeurs = [];
        $titre = 'Paw & Wild — Nature Resort';

        require 'app/vues/commun/entete.php';
        require 'app/vues/accueil/index.php';
        require 'app/vues/commun/pied.php';
    }
}
