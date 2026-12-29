    <main>
      <section class="section reservation-section">
        <div class="container reservation-grid">
          <div class="reservation-intro">
            <p class="eyebrow">VOTRE COMPTE</p>
            <h1>Connexion</h1>
            <p>Heureux de vous revoir.</p>
            <p class="liens-compte"><a href="./?action=mdp_oublie">Mot de passe oublié ?</a></p>
            <p class="liens-compte"><a href="./?action=inscription">Créer un compte</a></p>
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
                <label for="email">Adresse e-mail</label>
                <input id="email" name="email" type="email" maxlength="150" autocomplete="email" value="<?= e($valeurs['email'] ?? '') ?>" required />
              </div>
              <div class="form-field champ-large">
                <label for="mdp">Mot de passe</label>
                <input id="mdp" name="mdp" type="password" autocomplete="current-password" required />
              </div>
              <button class="button form-button" type="submit">Se connecter</button>
            </form>
          </div>
        </div>
      </section>
    </main>
