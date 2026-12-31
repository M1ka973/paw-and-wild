    <main>
      <section class="section reservation-section">
        <div class="container reservation-grid">
          <div class="reservation-intro">
            <p class="eyebrow"><?= t('avis_surtitre') ?></p>
            <h1><?= t('avis_formulaire_titre') ?></h1>
            <p><?= t('avis_formulaire_texte') ?></p>
          </div>
          <div>
            <?php foreach ($erreurs as $erreur): ?>
              <p class="alerte"><?= e($erreur) ?></p>
            <?php endforeach; ?>
            <form class="booking-form" action="./?action=avis" method="post">
              <div class="form-field">
                <label for="id_hebergement"><?= t('hebergement') ?></label>
                <select id="id_hebergement" name="id_hebergement" required>
                  <option value=""><?= t('choisir_hebergement') ?></option>
                  <?php foreach ($hebergements as $h): ?>
                    <option value="<?= $h['id'] ?>" <?= ($valeurs['id_hebergement'] ?? '') == $h['id'] ? 'selected' : '' ?>><?= e($h['nom']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-field">
                <label for="note"><?= t('avis_note') ?></label>
                <select id="note" name="note" required>
                  <option value=""><?= t('avis_choisir_note') ?></option>
                  <?php for ($n = 5; $n >= 1; $n--): ?>
                    <option value="<?= $n ?>" <?= ($valeurs['note'] ?? '') == $n ? 'selected' : '' ?>><?= $n ?> / 5 <?= str_repeat('★', $n) ?></option>
                  <?php endfor; ?>
                </select>
              </div>
              <div class="form-field champ-large">
                <label for="commentaire"><?= t('avis_commentaire') ?></label>
                <textarea id="commentaire" name="commentaire" rows="5" maxlength="500" required><?= e($valeurs['commentaire'] ?? '') ?></textarea>
              </div>
              <button class="button form-button" type="submit"><?= t('avis_publier') ?></button>
            </form>
          </div>
        </div>
      </section>
    </main>
