<?php
class HebergementControleur
{
    // Liste les hébergements qui correspondent aux filtres choisis
    public function liste()
    {
        // Les filtres viennent de l'adresse : ?action=hebergements&categorie=chalet&prix_max=150
        $filtres = [];
        foreach (['categorie', 'prix_max', 'nb_personnes', 'nb_chiens', 'date_arrivee', 'date_depart'] as $champ) {
            $valeur = $_GET[$champ] ?? '';
            $filtres[$champ] = is_string($valeur) ? trim($valeur) : '';
        }

        // Un filtre incorrect est ignoré
        if (!in_array($filtres['categorie'], Hebergement::CATEGORIES)) {
            $filtres['categorie'] = '';
        }
        foreach (['prix_max', 'nb_personnes', 'nb_chiens'] as $champ) {
            if (!ctype_digit($filtres[$champ])) {
                $filtres[$champ] = '';
            }
        }

        // La disponibilité a besoin des deux dates
        $erreur = '';
        if ($filtres['date_arrivee'] !== '' || $filtres['date_depart'] !== '') {
            if (!datesValides($filtres['date_arrivee'], $filtres['date_depart'])) {
                $erreur = t('err_dates');
                $filtres['date_arrivee'] = '';
                $filtres['date_depart'] = '';
            }
        }

        $modele = new Hebergement(connexion());
        $hebergements = $modele->filtrer($filtres);
        $titre = t('menu_hebergements') . ' — Paw & Wild';

        require 'app/vues/commun/entete.php';
        require 'app/vues/hebergement/liste.php';
        require 'app/vues/commun/pied.php';
    }
}
