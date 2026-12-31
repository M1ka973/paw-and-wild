<!-- Formulaire utilisé sur l'accueil et sur la page de réservation -->
<form class="booking-form" action="./?action=reserver" method="post">
  <div class="form-field">
    <label for="nom"><?= t('nom_complet') ?></label>
    <input id="nom" name="nom" type="text" maxlength="100" placeholder="<?= t('votre_nom') ?>"
           value="<?= e($valeurs['nom'] ?? '') ?>" required />
  </div>
  <div class="form-field">
    <label for="email"><?= t('email') ?></label>
    <input id="email" name="email" type="email" maxlength="150" placeholder="<?= t('exemple_email') ?>"
           value="<?= e($valeurs['email'] ?? '') ?>" required />
  </div>
  <div class="form-field">
    <label for="date_arrivee"><?= t('arrivee') ?></label>
    <input id="date_arrivee" name="date_arrivee" type="date" min="<?= date('Y-m-d') ?>"
           value="<?= e($valeurs['date_arrivee'] ?? '') ?>" required />
  </div>
  <div class="form-field">
    <label for="date_depart"><?= t('depart') ?></label>
    <input id="date_depart" name="date_depart" type="date" min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
           value="<?= e($valeurs['date_depart'] ?? '') ?>" required />
  </div>
  <div class="form-field champ-large">
    <label for="id_hebergement"><?= t('hebergement') ?></label>
    <select id="id_hebergement" name="id_hebergement" required>
      <option value=""><?= t('choisir_hebergement') ?></option>
      <?php foreach ($hebergements as $h): ?>
        <option value="<?= $h['id'] ?>" <?= ($valeurs['id_hebergement'] ?? '') == $h['id'] ? 'selected' : '' ?>>
          <?= e($h['nom']) ?> - <?= prix($h['prix_nuit']) ?> <?= t('par_nuit') ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="form-field">
    <label for="nb_personnes"><?= t('personnes') ?></label>
    <input id="nb_personnes" name="nb_personnes" type="number" min="1" max="<?= max(array_column($hebergements, 'personnes_max')) ?>"
           value="<?= e($valeurs['nb_personnes'] ?? '2') ?>" required />
  </div>
  <div class="form-field">
    <label for="nb_chiens"><?= t('chiens') ?></label>
    <input id="nb_chiens" name="nb_chiens" type="number" min="0" max="<?= max(array_column($hebergements, 'chiens_max')) ?>"
           value="<?= e($valeurs['nb_chiens'] ?? '1') ?>" required />
  </div>
  <div class="form-field champ-large">
    <label for="message"><?= t('votre_message') ?></label>
    <textarea id="message" name="message" rows="4" maxlength="2000"
              placeholder="<?= t('exemple_message') ?>"><?= e($valeurs['message'] ?? '') ?></textarea>
  </div>
  <button class="button form-button" type="submit">
    <?= t('reserver') ?> <span aria-hidden="true">→</span>
  </button>
</form>
