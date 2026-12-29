    <main>
      <section class="section reservation-section">
        <div class="container reservation-grid">
          <div class="reservation-intro">
            <p class="eyebrow">PRÉPAREZ VOTRE ESCAPADE</p>
            <h1>Réserver<br />un séjour</h1>
            <p>Choisissez votre hébergement et vos dates. Le total est calculé selon le nombre de nuits.</p>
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
