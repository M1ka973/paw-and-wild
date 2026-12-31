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
require 'app/controleurs/AccueilControleur.php';
require 'app/controleurs/ReservationControleur.php';
require 'app/controleurs/UtilisateurControleur.php';

// Protège l'affichage contre l'injection de HTML (faille XSS)
function e($texte)
{
    return htmlspecialchars($texte);
}

function prix($montant)
{
    return number_format($montant, 0, ',', ' ') . ' €';
}

$action = $_GET['action'] ?? 'accueil';

try {
    if ($action === 'reserver') {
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
    } else {
        $controleur = new AccueilControleur();
        $controleur->index();
    }
} catch (PDOException $erreur) {
    error_log($erreur->getMessage());
    echo 'Base de données indisponible : démarrez MySQL et importez sql/paw_and_wild.sql.';
}
