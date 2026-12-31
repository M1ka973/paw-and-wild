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
        $titre = t('reserver_sejour') . ' — Paw & Wild';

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
        $titre = t('confirmation_titre_page') . ' — Paw & Wild';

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
        $titre = t('mes_reservations') . ' — Paw & Wild';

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
                $_SESSION['message'] = t('annulation_ok', $id);
            } else {
                $_SESSION['message'] = t('annulation_impossible');
            }
        }

        header('Location: ./?action=mes_reservations');
    }

    // Vérifie les champs côté serveur et renvoie la liste des erreurs
    private function verifier($valeurs, $hebergement)
    {
        $erreurs = [];

        if ($valeurs['nom'] === '' || mb_strlen($valeurs['nom']) > 100) {
            $erreurs[] = t('err_nom');
        }
        if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL) || strlen($valeurs['email']) > 150) {
            $erreurs[] = t('err_email');
        }
        if (mb_strlen($valeurs['message']) > 2000) {
            $erreurs[] = t('err_message');
        }

        $datesValides = $this->dateValide($valeurs['date_arrivee'])
            && $this->dateValide($valeurs['date_depart'])
            && $valeurs['date_arrivee'] >= date('Y-m-d')
            && $valeurs['date_depart'] > $valeurs['date_arrivee'];
        if (!$datesValides) {
            $erreurs[] = t('err_dates');
        }

        if (!$hebergement) {
            $erreurs[] = t('err_hebergement');
            return $erreurs;
        }

        // ctype_digit : uniquement des chiffres, donc ni négatif ni virgule
        if (!ctype_digit($valeurs['nb_personnes']) || $valeurs['nb_personnes'] < 1
            || $valeurs['nb_personnes'] > $hebergement['personnes_max']) {
            $erreurs[] = t('err_personnes', $hebergement['nom'], $hebergement['personnes_max']);
        }
        if (!ctype_digit($valeurs['nb_chiens']) || $valeurs['nb_chiens'] > $hebergement['chiens_max']) {
            $erreurs[] = t('err_chiens', $hebergement['nom'], $hebergement['chiens_max']);
        }

        if ($datesValides && !$this->reservation->estLibre(
            $hebergement['id'], $valeurs['date_arrivee'], $valeurs['date_depart'])) {
            $erreurs[] = t('err_deja_reserve', $hebergement['nom']);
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
