<!-- Formulaire utilisé sur l'accueil et sur la page de réservation -->
<form class="booking-form" action="./?action=reserver" method="post">
  <div class="form-field">
    <label for="nom">Nom complet</label>
    <input id="nom" name="nom" type="text" maxlength="100" placeholder="Votre nom"
           value="<?= e($valeurs['nom'] ?? '') ?>" required />
  </div>
  <div class="form-field">
    <label for="email">Adresse e-mail</label>
    <input id="email" name="email" type="email" maxlength="150" placeholder="vous@exemple.fr"
           value="<?= e($valeurs['email'] ?? '') ?>" required />
  </div>
  <div class="form-field">
    <label for="date_arrivee">Arrivée</label>
    <input id="date_arrivee" name="date_arrivee" type="date" min="<?= date('Y-m-d') ?>"
           value="<?= e($valeurs['date_arrivee'] ?? '') ?>" required />
  </div>
  <div class="form-field">
    <label for="date_depart">Départ</label>
    <input id="date_depart" name="date_depart" type="date" min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
           value="<?= e($valeurs['date_depart'] ?? '') ?>" required />
  </div>
  <div class="form-field champ-large">
    <label for="id_hebergement">Hébergement</label>
    <select id="id_hebergement" name="id_hebergement" required>
      <option value="">Choisir un hébergement</option>
      <?php foreach ($hebergements as $h): ?>
        <option value="<?= $h['id'] ?>" <?= ($valeurs['id_hebergement'] ?? '') == $h['id'] ? 'selected' : '' ?>>
          <?= e($h['nom']) ?> - <?= prix($h['prix_nuit']) ?> / nuit
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="form-field">
    <label for="nb_personnes">Personnes</label>
    <input id="nb_personnes" name="nb_personnes" type="number" min="1" max="6"
           value="<?= e($valeurs['nb_personnes'] ?? '2') ?>" required />
  </div>
  <div class="form-field">
    <label for="nb_chiens">Chiens</label>
    <input id="nb_chiens" name="nb_chiens" type="number" min="0" max="2"
           value="<?= e($valeurs['nb_chiens'] ?? '1') ?>" required />
  </div>
  <div class="form-field champ-large">
    <label for="message">Votre message</label>
    <textarea id="message" name="message" rows="4" maxlength="2000"
              placeholder="Parlez-nous de votre séjour..."><?= e($valeurs['message'] ?? '') ?></textarea>
  </div>
  <button class="button form-button" type="submit">
    Réserver <span aria-hidden="true">→</span>
  </button>
</form>
