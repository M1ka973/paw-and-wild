<?php
// Modèle : lit et remplit la table RESERVER
class Reservation
{
    private $bdd;

    public function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    // Deux séjours se chevauchent si chacun commence avant la fin de l'autre
    public function estLibre($idHebergement, $arrivee, $depart)
    {
        $requete = $this->bdd->prepare(
            'SELECT COUNT(*) FROM RESERVER
             WHERE id_hebergement = ? AND date_arrivee < ? AND date_depart > ?'
        );
        $requete->execute([$idHebergement, $depart, $arrivee]);
        return $requete->fetchColumn() == 0;
    }

    // Enregistre la réservation et renvoie son numéro
    public function reserver($hebergement, $donnees)
    {
        $nuits = $this->nombreNuits($donnees['date_arrivee'], $donnees['date_depart']);
        $total = $hebergement['prix_nuit'] * $nuits;

        $requete = $this->bdd->prepare(
            'INSERT INTO RESERVER
                (id_hebergement, nom, email, date_arrivee, date_depart,
                 nb_personnes, nb_chiens, prix_nuit, prix_total, message)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $requete->execute([
            $hebergement['id'],
            $donnees['nom'],
            $donnees['email'],
            $donnees['date_arrivee'],
            $donnees['date_depart'],
            $donnees['nb_personnes'],
            $donnees['nb_chiens'],
            $hebergement['prix_nuit'],
            $total,
            $donnees['message'],
        ]);
        return $this->bdd->lastInsertId();
    }

    public function trouver($id)
    {
        $requete = $this->bdd->prepare(
            'SELECT RESERVER.*, HEBERGEMENT.nom AS hebergement
             FROM RESERVER
             JOIN HEBERGEMENT ON HEBERGEMENT.id = RESERVER.id_hebergement
             WHERE RESERVER.id = ?'
        );
        $requete->execute([$id]);
        return $requete->fetch();
    }

    public function nombreNuits($arrivee, $depart)
    {
        $debut = new DateTime($arrivee);
        $fin = new DateTime($depart);
        return $debut->diff($fin)->days;
    }
}
