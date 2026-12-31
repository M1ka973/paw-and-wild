<?php
// Routeur : lit ?action=... et appelle le bon contrôleur
// httponly : le cookie est invisible en JavaScript
// samesite : il n'est pas envoyé avec un formulaire venant d'un autre site
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
date_default_timezone_set('Europe/Paris');

require 'app/config/config.php';
require 'app/modeles/Hebergement.php';
require 'app/modeles/Reservation.php';
require 'app/modeles/Utilisateur.php';
require 'app/modeles/Avis.php';
require 'app/controleurs/AccueilControleur.php';
require 'app/controleurs/HebergementControleur.php';
require 'app/controleurs/ReservationControleur.php';
require 'app/controleurs/UtilisateurControleur.php';
require 'app/controleurs/AvisControleur.php';
require 'app/controleurs/ArticleControleur.php';

// Protège l'affichage contre l'injection de HTML (faille XSS)
function e($texte)
{
    return htmlspecialchars($texte);
}

function prix($montant)
{
    return number_format($montant, 0, ',', ' ') . ' €';
}

// Vérifie le format AAAA-MM-JJ et que la date existe (pas de 31 février)
function dateValide($texte)
{
    $date = DateTime::createFromFormat('Y-m-d', $texte);
    return $date && $date->format('Y-m-d') === $texte;
}

// Un séjour commence aujourd'hui ou plus tard, et finit après l'arrivée
function datesValides($arrivee, $depart)
{
    return dateValide($arrivee) && dateValide($depart)
        && $arrivee >= date('Y-m-d') && $depart > $arrivee;
}

// Langue : choisie avec ?langue=..., gardée en session, français par défaut
const LANGUES = ['fr' => 'Français', 'en' => 'English', 'de' => 'Deutsch', 'it' => 'Italiano'];
$choix = $_GET['langue'] ?? $_SESSION['langue'] ?? 'fr';
if (!is_string($choix) || !isset(LANGUES[$choix])) {
    $choix = 'fr';
}
$_SESSION['langue'] = $choix;
$textes = require 'app/langues/' . $choix . '.php';

// Renvoie un texte dans la langue choisie.
// Un texte absent donne une chaîne vide : on peut ajouter un hébergement sans description.
// Les %s du texte sont remplacés par les valeurs : t('err_deja_reserve', 'Lodge Safari')
function t($cle, ...$valeurs)
{
    global $textes;
    return vsprintf($textes[$cle] ?? '', $valeurs);
}

$action = $_GET['action'] ?? 'accueil';

try {
    if ($action === 'hebergements') {
        $controleur = new HebergementControleur();
        $controleur->liste();
    } elseif ($action === 'reserver') {
        $controleur = new ReservationControleur();
        $controleur->reserver();
    } elseif ($action === 'confirmation') {
        $controleur = new ReservationControleur();
        $controleur->confirmation();
    } elseif ($action === 'mes_reservations') {
        $controleur = new ReservationControleur();
        $controleur->mesReservations();
    } elseif ($action === 'annuler') {
        $controleur = new ReservationControleur();
        $controleur->annuler();
    } elseif ($action === 'inscription') {
        $controleur = new UtilisateurControleur();
        $controleur->inscription();
    } elseif ($action === 'connexion') {
        $controleur = new UtilisateurControleur();
        $controleur->connexion();
    } elseif ($action === 'deconnexion') {
        $controleur = new UtilisateurControleur();
        $controleur->deconnexion();
    } elseif ($action === 'mdp_oublie') {
        $controleur = new UtilisateurControleur();
        $controleur->mdpOublie();
    } elseif ($action === 'nouveau_mdp') {
        $controleur = new UtilisateurControleur();
        $controleur->nouveauMdp();
    } elseif ($action === 'avis') {
        $controleur = new AvisControleur();
        $controleur->donner();
    } elseif ($action === 'article') {
        $controleur = new ArticleControleur();
        $controleur->lire();
    } else {
        $controleur = new AccueilControleur();
        $controleur->index();
    }
} catch (PDOException $erreur) {
    error_log($erreur->getMessage());
    echo t('err_bdd');
}
