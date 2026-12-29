    <main>
      <section class="section reservation-section">
        <div class="container reservation-grid">
          <div class="reservation-intro">
            <p class="eyebrow">VOTRE COMPTE</p>
            <h1>Mot de passe<br />oublié</h1>
            <p>Indiquez votre e-mail pour recevoir un lien de réinitialisation.</p>
            <p class="liens-compte"><a href="./?action=connexion">Retour à la connexion</a></p>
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
                <label for="email">Adresse e-mail</label>
                <input id="email" name="email" type="email" maxlength="150" autocomplete="email" value="<?= e($valeurs['email'] ?? '') ?>" required />
              </div>
              <button class="button form-button" type="submit">Recevoir le lien</button>
            </form>
          </div>
        </div>
      </section>
    </main>
