<?php
// Modèle : lit et remplit les tables UTILISATEUR et REINITIALISATION
class Utilisateur
{
    private $bdd;

    public function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    // Renvoie l'utilisateur, ou false si l'e-mail est inconnu
    public function trouverParEmail($email)
    {
        $requete = $this->bdd->prepare('SELECT * FROM UTILISATEUR WHERE email = ?');
        $requete->execute([$email]);
        return $requete->fetch();
    }

    // Crée le compte et renvoie son numéro
    public function creer($donnees)
    {
        $requete = $this->bdd->prepare(
            'INSERT INTO UTILISATEUR (prenom, nom, age, email, tel, mdp)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $requete->execute([
            $donnees['prenom'],
            $donnees['nom'],
            $donnees['age'],
            $donnees['email'],
            $donnees['tel'],
            password_hash($donnees['mdp'], PASSWORD_DEFAULT),
        ]);
        return $this->bdd->lastInsertId();
    }

    // Crée un code valable une heure. Seule son empreinte va dans la base.
    public function creerJeton($idUtilisateur)
    {
        $this->supprimerJetons($idUtilisateur);

        $jeton = bin2hex(random_bytes(32));
        $requete = $this->bdd->prepare(
            'INSERT INTO REINITIALISATION (id_utilisateur, jeton, expiration) VALUES (?, ?, ?)'
        );
        $requete->execute([$idUtilisateur, hash('sha256', $jeton), date('Y-m-d H:i:s', time() + 3600)]);
        return $jeton;
    }

    // Renvoie le numéro de l'utilisateur, ou false si le code est faux ou expiré
    public function verifierJeton($jeton)
    {
        $requete = $this->bdd->prepare(
            'SELECT id_utilisateur FROM REINITIALISATION WHERE jeton = ? AND expiration > ?'
        );
        $requete->execute([hash('sha256', $jeton), date('Y-m-d H:i:s')]);
        return $requete->fetchColumn();
    }

    // Change le mot de passe et supprime le code, qui ne sert qu'une fois
    public function changerMdp($idUtilisateur, $mdp)
    {
        $requete = $this->bdd->prepare('UPDATE UTILISATEUR SET mdp = ? WHERE id = ?');
        $requete->execute([password_hash($mdp, PASSWORD_DEFAULT), $idUtilisateur]);
        $this->supprimerJetons($idUtilisateur);
    }

    private function supprimerJetons($idUtilisateur)
    {
        $requete = $this->bdd->prepare('DELETE FROM REINITIALISATION WHERE id_utilisateur = ?');
        $requete->execute([$idUtilisateur]);
    }
}
