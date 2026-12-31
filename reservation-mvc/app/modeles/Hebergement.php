<?php
// Modèle : lit la table HEBERGEMENT
class Hebergement
{
    // Les mêmes valeurs que l'ENUM categorie de la table
    const CATEGORIES = ['vacances', 'chalet', 'maison', 'appartement'];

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

    // Ajoute une condition au SELECT pour chaque filtre rempli
    public function filtrer($filtres)
    {
        $sql = 'SELECT * FROM HEBERGEMENT WHERE 1 = 1';
        $valeurs = [];

        if ($filtres['categorie'] !== '') {
            $sql .= ' AND categorie = ?';
            $valeurs[] = $filtres['categorie'];
        }
        if ($filtres['prix_max'] !== '') {
            $sql .= ' AND prix_nuit <= ?';
            $valeurs[] = $filtres['prix_max'];
        }
        if ($filtres['nb_personnes'] !== '') {
            $sql .= ' AND personnes_max >= ?';
            $valeurs[] = $filtres['nb_personnes'];
        }
        if ($filtres['nb_chiens'] !== '') {
            $sql .= ' AND chiens_max >= ?';
            $valeurs[] = $filtres['nb_chiens'];
        }
        // Retire les hébergements déjà réservés à ces dates
        if ($filtres['date_arrivee'] !== '') {
            $sql .= ' AND id NOT IN (
                SELECT id_hebergement FROM RESERVER
                WHERE date_arrivee < ? AND date_depart > ? AND statut = "confirmee")';
            $valeurs[] = $filtres['date_depart'];
            $valeurs[] = $filtres['date_arrivee'];
        }

        $requete = $this->bdd->prepare($sql . ' ORDER BY prix_nuit');
        $requete->execute($valeurs);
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
