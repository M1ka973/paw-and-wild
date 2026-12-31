<!doctype html>
<html lang="<?= $_SESSION['langue'] ?>">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta
      name="description"
      content="<?= t('description') ?>"
    />
    <title><?= e($titre) ?></title>
    <link rel="stylesheet" href="public/style.css" />
    <link rel="stylesheet" href="public/reservation.css" />
  </head>
  <body>
    <form class="langues" action="./" method="get">
      <?php foreach ($_GET as $nom => $valeur): ?>
        <?php if ($nom !== 'langue' && is_string($valeur)): ?>
          <input type="hidden" name="<?= e($nom) ?>" value="<?= e($valeur) ?>" />
        <?php endif; ?>
      <?php endforeach; ?>
      <select name="langue" aria-label="<?= t('choix_langue') ?>" onchange="this.form.submit()">
        <?php foreach (LANGUES as $code => $nomLangue): ?>
          <option value="<?= $code ?>" lang="<?= $code ?>" <?= $code === $_SESSION['langue'] ? 'selected' : '' ?>><?= $nomLangue ?></option>
        <?php endforeach; ?>
      </select>
      <noscript><button type="submit">OK</button></noscript>
    </form>
    <header class="site-header" id="accueil">
      <div class="container nav-wrap">
        <a class="brand" href="./#accueil" aria-label="<?= t('logo_accueil') ?>">
          <span class="brand-name">Paw &amp; Wild</span>
          <span class="brand-subtitle">NATURE RESORT</span>
        </a>
        <nav class="main-nav" aria-label="<?= t('navigation') ?>">
          <a href="./#domaine"><?= t('menu_domaine') ?></a>
          <a href="./#hebergements"><?= t('menu_hebergements') ?></a>
          <a href="./#activites"><?= t('menu_activites') ?></a>
          <a href="./#contact"><?= t('menu_contact') ?></a>
          <?php if (isset($_SESSION['id_utilisateur'])): ?>
            <a href="./?action=mes_reservations"><?= t('mes_reservations') ?></a>
            <a href="./?action=deconnexion"><?= t('deconnexion') ?></a>
          <?php else: ?>
            <a href="./?action=connexion"><?= t('connexion') ?></a>
          <?php endif; ?>
        </nav>
        <a class="button button-small" href="./?action=reserver"
          ><?= t('reserver_sejour') ?></a
        >
      </div>
    </header>

    
