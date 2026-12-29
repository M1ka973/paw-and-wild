<?php
// Routeur : lit ?action=... et appelle le bon contrôleur
session_start();
date_default_timezone_set('Europe/Paris');

require 'app/config/config.php';
require 'app/modeles/Hebergement.php';
require 'app/modeles/Reservation.php';
require 'app/controleurs/AccueilControleur.php';
require 'app/controleurs/ReservationControleur.php';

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
    } else {
        $controleur = new AccueilControleur();
        $controleur->index();
    }
} catch (PDOException $erreur) {
    error_log($erreur->getMessage());
    echo 'Base de données indisponible : démarrez MySQL et importez sql/paw_and_wild.sql.';
}
