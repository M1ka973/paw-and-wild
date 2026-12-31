    <main>
      <section class="section reservation-section">
        <div class="container reservation-grid">
          <div class="reservation-intro">
            <p class="eyebrow"><?= t('resa_surtitre') ?></p>
            <h1><?= t('resa_titre') ?></h1>
            <p><?= t('resa_texte') ?></p>
          </div>
          <div>
            <?php foreach ($erreurs as $erreur): ?>
              <p class="alerte"><?= e($erreur) ?></p>
            <?php endforeach; ?>
            <?php require 'app/vues/reservation/_champs.php'; ?>
          </div>
        </div>
      </section>
    </main>
