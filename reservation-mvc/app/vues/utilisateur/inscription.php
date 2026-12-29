    <main>
      <section class="section reservation-section">
        <div class="container reservation-grid">
          <div class="reservation-intro">
            <p class="eyebrow">VOTRE COMPTE</p>
            <h1>Créer<br />un compte</h1>
            <p>Quelques informations suffisent.</p>
            <p class="liens-compte"><a href="./?action=connexion">J’ai déjà un compte</a></p>
          </div>
          <div>
            <?php foreach ($erreurs as $erreur): ?>
              <p class="alerte"><?= e($erreur) ?></p>
            <?php endforeach; ?>
            <?php if ($message !== ''): ?>
              <p class="message"><?= e($message) ?></p>
            <?php endif; ?>
            <form class="booking-form" action="./?action=inscription" method="post">
              <div class="form-field">
                <label for="prenom">Prénom</label>
                <input id="prenom" name="prenom" type="text" maxlength="50" autocomplete="given-name" value="<?= e($valeurs['prenom'] ?? '') ?>" required />
              </div>
              <div class="form-field">
                <label for="nom">Nom</label>
                <input id="nom" name="nom" type="text" maxlength="50" autocomplete="family-name" value="<?= e($valeurs['nom'] ?? '') ?>" required />
              </div>
              <div class="form-field">
                <label for="age">Âge</label>
                <input id="age" name="age" type="number" min="1" max="120" value="<?= e($valeurs['age'] ?? '') ?>" required />
              </div>
              <div class="form-field">
                <label for="tel">Téléphone</label>
                <input id="tel" name="tel" type="tel" maxlength="20" autocomplete="tel" value="<?= e($valeurs['tel'] ?? '') ?>" required />
              </div>
              <div class="form-field champ-large">
                <label for="email">Adresse e-mail</label>
                <input id="email" name="email" type="email" maxlength="150" autocomplete="email" value="<?= e($valeurs['email'] ?? '') ?>" required />
              </div>
              <div class="form-field">
                <label for="mdp">Mot de passe (8 caractères minimum)</label>
                <input id="mdp" name="mdp" type="password" minlength="8" maxlength="72" autocomplete="new-password" required />
              </div>
              <div class="form-field">
                <label for="mdp_confirmation">Confirmer le mot de passe</label>
                <input id="mdp_confirmation" name="mdp_confirmation" type="password" minlength="8" maxlength="72" autocomplete="new-password" required />
              </div>
              <button class="button form-button" type="submit">Créer mon compte</button>
            </form>
          </div>
        </div>
      </section>
    </main>
