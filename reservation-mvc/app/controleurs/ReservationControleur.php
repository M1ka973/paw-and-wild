<?php
class ReservationControleur
{
    private $hebergement;
    private $reservation;

    public function __construct()
    {
        $bdd = connexion();
        $this->hebergement = new Hebergement($bdd);
        $this->reservation = new Reservation($bdd);
    }

    // Affiche le formulaire, puis enregistre la réservation quand il est envoyé
    public function reserver()
    {
        $erreurs = [];
        $valeurs = ['id_hebergement' => $_GET['hebergement'] ?? ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $champs = ['nom', 'email', 'date_arrivee', 'date_depart',
                       'id_hebergement', 'nb_personnes', 'nb_chiens', 'message'];
            foreach ($champs as $champ) {
                $valeur = $_POST[$champ] ?? '';
                $valeurs[$champ] = is_string($valeur) ? trim($valeur) : '';
            }

            $hebergement = $this->hebergement->trouver($valeurs['id_hebergement']);
            $erreurs = $this->verifier($valeurs, $hebergement);

            if (empty($erreurs)) {
                $id = $this->reservation->reserver($hebergement, $valeurs, $_SESSION['id_utilisateur'] ?? null);

                // Redirection : actualiser la page ne réserve pas une deuxième fois
                $_SESSION['id_reservation'] = $id;
                header('Location: ./?action=confirmation');
                exit;
            }
        }

        $hebergements = $this->hebergement->tous();
        $titre = 'Réserver un séjour — Paw & Wild';

        require 'app/vues/commun/entete.php';
        require 'app/vues/reservation/formulaire.php';
        require 'app/vues/commun/pied.php';
    }

    public function confirmation()
    {
        // Le numéro vient de la session : chacun ne voit que sa réservation
        $reservation = $this->reservation->trouver($_SESSION['id_reservation'] ?? 0);

        if (!$reservation) {
            header('Location: ./?action=reserver');
            exit;
        }

        $nuits = $this->reservation->nombreNuits($reservation['date_arrivee'], $reservation['date_depart']);
        $titre = 'Réservation confirmée — Paw & Wild';

        require 'app/vues/commun/entete.php';
        require 'app/vues/reservation/confirmation.php';
        require 'app/vues/commun/pied.php';
    }

    // Liste les réservations du compte connecté
    public function mesReservations()
    {
        if (!isset($_SESSION['id_utilisateur'])) {
            header('Location: ./?action=connexion');
            exit;
        }

        $reservations = $this->reservation->parUtilisateur($_SESSION['id_utilisateur']);
        $message = $_SESSION['message'] ?? '';
        unset($_SESSION['message']);
        $titre = 'Mes réservations — Paw & Wild';

        require 'app/vues/commun/entete.php';
        require 'app/vues/reservation/mes_reservations.php';
        require 'app/vues/commun/pied.php';
    }

    // Annule une réservation à venir (formulaire envoyé en POST)
    public function annuler()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['id_utilisateur'])) {
            $id = (int) ($_POST['id'] ?? 0);

            if ($this->reservation->annuler($id, $_SESSION['id_utilisateur'])) {
                $_SESSION['message'] = 'La réservation n° ' . $id . ' est annulée.';
            } else {
                $_SESSION['message'] = 'Cette réservation ne peut pas être annulée.';
            }
        }

        header('Location: ./?action=mes_reservations');
    }

    // Vérifie les champs côté serveur et renvoie la liste des erreurs
    private function verifier($valeurs, $hebergement)
    {
        $erreurs = [];

        if ($valeurs['nom'] === '' || mb_strlen($valeurs['nom']) > 100) {
            $erreurs[] = 'Indiquez votre nom (100 caractères maximum).';
        }
        if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL) || strlen($valeurs['email']) > 150) {
            $erreurs[] = 'Indiquez une adresse e-mail valide.';
        }
        if (mb_strlen($valeurs['message']) > 2000) {
            $erreurs[] = 'Le message est limité à 2000 caractères.';
        }

        $datesValides = $this->dateValide($valeurs['date_arrivee'])
            && $this->dateValide($valeurs['date_depart'])
            && $valeurs['date_arrivee'] >= date('Y-m-d')
            && $valeurs['date_depart'] > $valeurs['date_arrivee'];
        if (!$datesValides) {
            $erreurs[] = 'L’arrivée doit être à partir d’aujourd’hui et le départ après l’arrivée.';
        }

        if (!$hebergement) {
            $erreurs[] = 'Choisissez un hébergement.';
            return $erreurs;
        }

        // ctype_digit : uniquement des chiffres, donc ni négatif ni virgule
        if (!ctype_digit($valeurs['nb_personnes']) || $valeurs['nb_personnes'] < 1
            || $valeurs['nb_personnes'] > $hebergement['personnes_max']) {
            $erreurs[] = $hebergement['nom'] . ' accueille de 1 à ' . $hebergement['personnes_max'] . ' personnes.';
        }
        if (!ctype_digit($valeurs['nb_chiens']) || $valeurs['nb_chiens'] > $hebergement['chiens_max']) {
            $erreurs[] = $hebergement['nom'] . ' accueille ' . $hebergement['chiens_max'] . ' chien(s) maximum.';
        }

        if ($datesValides && !$this->reservation->estLibre(
            $hebergement['id'], $valeurs['date_arrivee'], $valeurs['date_depart'])) {
            $erreurs[] = $hebergement['nom'] . ' est déjà réservé à ces dates.';
        }

        return $erreurs;
    }

    // Vérifie le format AAAA-MM-JJ et que la date existe (pas de 31 février)
    private function dateValide($texte)
    {
        $date = DateTime::createFromFormat('Y-m-d', $texte);
        return $date && $date->format('Y-m-d') === $texte;
    }
}
