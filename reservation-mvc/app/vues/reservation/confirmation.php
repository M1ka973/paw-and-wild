    <main>
      <section class="section reservation-section">
        <div class="container confirmation">
          <p class="eyebrow"><?= t('confirmation_numero') ?> <?= e($reservation['id']) ?></p>
          <h1><?= t('confirmation_titre') ?></h1>
          <p><?= t('confirmation_texte', e($reservation['nom'])) ?></p>
          <table>
            <tbody>
              <tr><th><?= t('hebergement') ?></th><td><?= e($reservation['hebergement']) ?></td></tr>
              <tr><th><?= t('arrivee') ?></th><td><?= date(t('format_date'), strtotime($reservation['date_arrivee'])) ?></td></tr>
              <tr><th><?= t('depart') ?></th><td><?= date(t('format_date'), strtotime($reservation['date_depart'])) ?></td></tr>
              <tr><th><?= t('personnes') ?></th><td><?= e($reservation['nb_personnes']) ?></td></tr>
              <tr><th><?= t('chiens') ?></th><td><?= e($reservation['nb_chiens']) ?></td></tr>
              <tr><th><?= t('tarif') ?></th><td><?= prix($reservation['prix_nuit']) ?> × <?= $nuits ?> <?= $nuits > 1 ? t('nuits') : t('nuit') ?></td></tr>
              <tr class="table-price"><th><?= t('total') ?></th><td><?= prix($reservation['prix_total']) ?></td></tr>
            </tbody>
          </table>
          <?php if (isset($_SESSION['id_utilisateur'])): ?>
            <a class="button" href="./?action=mes_reservations"><?= t('voir_reservations') ?></a>
          <?php else: ?>
            <a class="button" href="./"><?= t('retour_accueil') ?></a>
          <?php endif; ?>
        </div>
      </section>
    </main>
