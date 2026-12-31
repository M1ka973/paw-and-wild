    <main>
      <section class="section reservation-section">
        <div class="container reservation-grid">
          <div class="reservation-intro">
            <p class="eyebrow"><?= t('votre_compte') ?></p>
            <h1><?= t('mdp_oublie_titre') ?></h1>
            <p><?= t('mdp_oublie_texte') ?></p>
            <p class="liens-compte"><a href="./?action=connexion"><?= t('retour_connexion') ?></a></p>
          </div>
          <div>
            <?php foreach ($erreurs as $erreur): ?>
              <p class="alerte"><?= e($erreur) ?></p>
            <?php endforeach; ?>
            <?php if ($message !== ''): ?>
              <p class="message"><?= e($message) ?></p>
            <?php endif; ?>
            <form class="booking-form" action="./?action=mdp_oublie" method="post">
              <div class="form-field champ-large">
                <label for="email"><?= t('email') ?></label>
                <input id="email" name="email" type="email" maxlength="150" autocomplete="email" value="<?= e($valeurs['email'] ?? '') ?>" required />
              </div>
              <button class="button form-button" type="submit"><?= t('recevoir_lien') ?></button>
            </form>
          </div>
        </div>
      </section>
    </main>
