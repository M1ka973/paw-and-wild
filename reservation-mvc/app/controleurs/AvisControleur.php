<?php
class AvisControleur
{
    // Affiche le formulaire, puis enregistre l'avis quand il est envoyé
    public function donner()
    {
        // Il faut être connecté pour donner un avis
        if (!isset($_SESSION['id_utilisateur'])) {
            header('Location: ./?action=connexion');
            exit;
        }

        $bdd = connexion();
        $modeleHebergement = new Hebergement($bdd);
        $erreurs = [];
        $valeurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            foreach (['id_hebergement', 'note', 'commentaire'] as $champ) {
                $valeur = $_POST[$champ] ?? '';
                $valeurs[$champ] = is_string($valeur) ? trim($valeur) : '';
            }

            $hebergement = $modeleHebergement->trouver($valeurs['id_hebergement']);
            if (!$hebergement) {
                $erreurs[] = t('err_hebergement');
            }
            if (!in_array($valeurs['note'], ['1', '2', '3', '4', '5'], true)) {
                $erreurs[] = t('err_note');
            }
            if ($valeurs['commentaire'] === '' || mb_strlen($valeurs['commentaire']) > 500) {
                $erreurs[] = t('err_commentaire');
            }

            if (empty($erreurs)) {
                $avis = new Avis($bdd);
                $avis->enregistrer(
                    $_SESSION['id_utilisateur'],
                    $hebergement['id'],
                    $valeurs['note'],
                    $valeurs['commentaire']
                );
                $_SESSION['message'] = t('avis_merci');
                header('Location: ./#avis');
                exit;
            }
        }

        $hebergements = $modeleHebergement->tous();
        $titre = t('avis_donner') . ' — Paw & Wild';

        require 'app/vues/commun/entete.php';
        require 'app/vues/avis/formulaire.php';
        require 'app/vues/commun/pied.php';
    }
}
