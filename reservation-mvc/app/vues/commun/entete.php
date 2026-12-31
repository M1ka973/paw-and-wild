<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta
      name="description"
      content="Paw & Wild, un village vacances nature pensé pour vous et vos animaux."
    />
    <title><?= e($titre) ?></title>
    <link rel="stylesheet" href="public/style.css" />
    <link rel="stylesheet" href="public/reservation.css" />
  </head>
  <body>
    <header class="site-header" id="accueil">
      <div class="container nav-wrap">
        <a class="brand" href="./#accueil" aria-label="Paw and Wild, accueil">
          <span class="brand-name">Paw &amp; Wild</span>
          <span class="brand-subtitle">NATURE RESORT</span>
        </a>
        <nav class="main-nav" aria-label="Navigation principale">
          <a href="./#domaine">Le domaine</a>
          <a href="./#hebergements">Hébergements</a>
          <a href="./#activites">Activités</a>
          <a href="./#contact">Contact</a>
          <?php if (isset($_SESSION['id_utilisateur'])): ?>
            <a href="./?action=mes_reservations">Mes réservations</a>
            <a href="./?action=deconnexion">Déconnexion</a>
          <?php else: ?>
            <a href="./?action=connexion">Connexion</a>
          <?php endif; ?>
        </nav>
        <a class="button button-small" href="./?action=reserver"
          >Réserver un séjour</a
        >
      </div>
    </header>

    
