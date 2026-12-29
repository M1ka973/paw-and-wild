<?php
class UtilisateurControleur
{
    private $utilisateur;

    public function __construct()
    {
        $this->utilisateur = new Utilisateur(connexion());
    }

    public function inscription()
    {
        $erreurs = [];
        $valeurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            foreach (['prenom', 'nom', 'age', 'tel', 'email'] as $champ) {
                $valeurs[$champ] = trim($this->champ($champ));
            }
            $valeurs['tel'] = str_replace([' ', '.', '-'], '', $valeurs['tel']);
            $valeurs['mdp'] = $this->champ('mdp');

            $erreurs = $this->verifier($valeurs);

            if (empty($erreurs)) {
                $id = $this->utilisateur->creer($valeurs);
                $this->ouvrirSession($id, $valeurs['prenom']);
                header('Location: ./');
                exit;
            }
        }

        $this->afficher('inscription', 'Créer un compte', $valeurs, $erreurs);
    }

    public function connexion()
    {
        $erreurs = [];
        $valeurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $valeurs['email'] = trim($this->champ('email'));
            $compte = $this->utilisateur->trouverParEmail($valeurs['email']);

            if ($compte && password_verify($this->champ('mdp'), $compte['mdp'])) {
                $this->ouvrirSession($compte['id'], $compte['prenom']);
                header('Location: ./');
                exit;
            }
            // Même message dans les deux cas : on ne dit pas si l'e-mail existe
            $erreurs[] = 'E-mail ou mot de passe incorrect.';
        }

        $this->afficher('connexion', 'Connexion', $valeurs, $erreurs);
    }

    public function deconnexion()
    {
        unset($_SESSION['id_utilisateur'], $_SESSION['prenom'], $_SESSION['id_reservation']);
        session_regenerate_id(true);
        header('Location: ./');
    }

    // Étape 1 : l'utilisateur donne son e-mail et reçoit un lien
    public function mdpOublie()
    {
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $compte = $this->utilisateur->trouverParEmail(trim($this->champ('email')));

            if ($compte) {
                $jeton = $this->utilisateur->creerJeton($compte['id']);
                $this->envoyerMail($compte['email'], URL_SITE . '?action=nouveau_mdp&jeton=' . $jeton);
            }
            $message = 'Si un compte existe avec cet e-mail, un lien valable une heure a été envoyé.';
        }

        $this->afficher('mdp_oublie', 'Mot de passe oublié', [], [], $message);
    }

    // Étape 2 : le lien ouvre cette page pour choisir un nouveau mot de passe
    public function nouveauMdp()
    {
        $erreurs = [];
        $jeton = $_POST['jeton'] ?? $_GET['jeton'] ?? '';
        $idUtilisateur = is_string($jeton) ? $this->utilisateur->verifierJeton($jeton) : false;

        if (!$idUtilisateur) {
            $this->afficher('mdp_oublie', 'Mot de passe oublié', [], ['Ce lien est invalide ou a expiré. Refaites une demande.']);
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $erreurs = $this->verifierMdp($this->champ('mdp'));

            if (empty($erreurs)) {
                $this->utilisateur->changerMdp($idUtilisateur, $this->champ('mdp'));
                $this->afficher('connexion', 'Connexion', [], [], 'Mot de passe modifié. Vous pouvez vous connecter.');
                return;
            }
        }

        $this->afficher('nouveau_mdp', 'Nouveau mot de passe', ['jeton' => $jeton], $erreurs);
    }

    // SIMULATION : XAMPP n'envoie pas d'e-mails sans configuration,
    // le message est donc écrit dans app/mails/dernier_mail.txt
    private function envoyerMail($email, $lien)
    {
        $texte = "À : $email\n"
            . "Objet : Réinitialisation de votre mot de passe Paw & Wild\n\n"
            . "Cliquez sur ce lien pour choisir un nouveau mot de passe (valable une heure) :\n"
            . "$lien\n";
        file_put_contents('app/mails/dernier_mail.txt', $texte);
    }

    private function ouvrirSession($id, $prenom)
    {
        // Nouveau numéro de session, contre le vol de session
        session_regenerate_id(true);
        $_SESSION['id_utilisateur'] = $id;
        $_SESSION['prenom'] = $prenom;
    }

    private function verifier($valeurs)
    {
        $erreurs = [];

        if ($valeurs['prenom'] === '' || mb_strlen($valeurs['prenom']) > 50
            || $valeurs['nom'] === '' || mb_strlen($valeurs['nom']) > 50) {
            $erreurs[] = 'Indiquez votre prénom et votre nom (50 caractères maximum).';
        }
        if (!ctype_digit($valeurs['age']) || $valeurs['age'] < 1 || $valeurs['age'] > 120) {
            $erreurs[] = 'Indiquez un âge entre 1 et 120 ans.';
        }
        // 10 à 15 chiffres, avec un + possible au début
        if (!preg_match('/^\+?[0-9]{10,15}$/', $valeurs['tel'])) {
            $erreurs[] = 'Indiquez un numéro de téléphone valide.';
        }
        if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL) || strlen($valeurs['email']) > 150) {
            $erreurs[] = 'Indiquez une adresse e-mail valide.';
        } elseif ($this->utilisateur->trouverParEmail($valeurs['email'])) {
            $erreurs[] = 'Un compte existe déjà avec cet e-mail.';
        }

        return array_merge($erreurs, $this->verifierMdp($valeurs['mdp']));
    }

    private function verifierMdp($mdp)
    {
        $erreurs = [];
        // password_hash() ne lit que les 72 premiers octets
        if (mb_strlen($mdp) < 8 || strlen($mdp) > 72) {
            $erreurs[] = 'Le mot de passe doit contenir de 8 à 72 caractères.';
        }
        if ($mdp !== $this->champ('mdp_confirmation')) {
            $erreurs[] = 'Les deux mots de passe sont différents.';
        }
        return $erreurs;
    }

    // Lit un champ du formulaire, vide s'il manque
    private function champ($nom)
    {
        $valeur = $_POST[$nom] ?? '';
        return is_string($valeur) ? $valeur : '';
    }

    private function afficher($vue, $titrePage, $valeurs = [], $erreurs = [], $message = '')
    {
        $titre = $titrePage . ' — Paw & Wild';

        require 'app/vues/commun/entete.php';
        require 'app/vues/utilisateur/' . $vue . '.php';
        require 'app/vues/commun/pied.php';
    }
}
