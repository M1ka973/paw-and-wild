    <main>
      <section class="section reservation-section">
        <div class="container reservation-grid">
          <div class="reservation-intro">
            <p class="eyebrow"><?= t('votre_compte') ?></p>
            <h1><?= t('connexion') ?></h1>
            <p><?= t('connexion_texte') ?></p>
            <p class="liens-compte"><a href="./?action=mdp_oublie"><?= t('lien_mdp_oublie') ?></a></p>
            <p class="liens-compte"><a href="./?action=inscription"><?= t('creer_compte') ?></a></p>
          </div>
          <div>
            <?php foreach ($erreurs as $erreur): ?>
              <p class="alerte"><?= e($erreur) ?></p>
            <?php endforeach; ?>
            <?php if ($message !== ''): ?>
              <p class="message"><?= e($message) ?></p>
            <?php endif; ?>
            <form class="booking-form" action="./?action=connexion" method="post">
              <div class="form-field champ-large">
                <label for="email"><?= t('email') ?></label>
                <input id="email" name="email" type="email" maxlength="150" autocomplete="email" value="<?= e($valeurs['email'] ?? '') ?>" required />
              </div>
              <div class="form-field champ-large">
                <label for="mdp"><?= t('mdp') ?></label>
                <input id="mdp" name="mdp" type="password" autocomplete="current-password" required />
              </div>
              <button class="button form-button" type="submit"><?= t('se_connecter') ?></button>
            </form>
          </div>
        </div>
      </section>
    </main>
