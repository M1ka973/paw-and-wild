<?php
// Modèle : lit et remplit la table AVIS
class Avis
{
    private $bdd;

    public function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    // Les 12 avis les plus récents, avec le prénom, l'initiale du nom et l'hébergement
    public function derniers()
    {
        $requete = $this->bdd->query(
            'SELECT AVIS.note, AVIS.commentaire, AVIS.date_avis,
                    UTILISATEUR.prenom, LEFT(UTILISATEUR.nom, 1) AS initiale,
                    HEBERGEMENT.nom AS hebergement
             FROM AVIS
             JOIN UTILISATEUR ON UTILISATEUR.id = AVIS.id_utilisateur
             JOIN HEBERGEMENT ON HEBERGEMENT.id = AVIS.id_hebergement
             ORDER BY AVIS.date_avis DESC, AVIS.id DESC
             LIMIT 12'
        );
        return $requete->fetchAll();
    }

    // Enregistre l'avis. Si le compte a déjà noté cet hébergement,
    // le nouvel avis remplace l'ancien.
    public function enregistrer($idUtilisateur, $idHebergement, $note, $commentaire)
    {
        $requete = $this->bdd->prepare(
            'INSERT INTO AVIS (id_utilisateur, id_hebergement, note, commentaire)
             VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE note = VALUES(note),
                 commentaire = VALUES(commentaire), date_avis = NOW()'
        );
        $requete->execute([$idUtilisateur, $idHebergement, $note, $commentaire]);
    }
}
