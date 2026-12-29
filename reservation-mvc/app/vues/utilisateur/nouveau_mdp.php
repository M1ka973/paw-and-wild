    <main>
      <section class="section reservation-section">
        <div class="container reservation-grid">
          <div class="reservation-intro">
            <p class="eyebrow">VOTRE COMPTE</p>
            <h1>Nouveau<br />mot de passe</h1>
            <p>Choisissez votre nouveau mot de passe.</p>
          </div>
          <div>
            <?php foreach ($erreurs as $erreur): ?>
              <p class="alerte"><?= e($erreur) ?></p>
            <?php endforeach; ?>
            <?php if ($message !== ''): ?>
              <p class="message"><?= e($message) ?></p>
            <?php endif; ?>
            <form class="booking-form" action="./?action=nouveau_mdp" method="post">
              <div class="form-field champ-large">
                <label for="mdp">Nouveau mot de passe (8 caractères minimum)</label>
                <input id="mdp" name="mdp" type="password" minlength="8" maxlength="72" autocomplete="new-password" required />
              </div>
              <div class="form-field champ-large">
                <label for="mdp_confirmation">Confirmer le mot de passe</label>
                <input id="mdp_confirmation" name="mdp_confirmation" type="password" minlength="8" maxlength="72" autocomplete="new-password" required />
              </div>
              <input type="hidden" name="jeton" value="<?= e($valeurs['jeton']) ?>" />
              <button class="button form-button" type="submit">Enregistrer</button>
            </form>
          </div>
        </div>
      </section>
    </main>
