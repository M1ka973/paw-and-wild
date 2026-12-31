<!-- Section des avis, affichée sur l'accueil -->
<section class="section avis-section" id="avis">
  <div class="container">
    <div class="avis-entete">
      <div>
        <p class="eyebrow"><?= t('avis_surtitre') ?></p>
        <h2><?= t('avis_titre') ?></h2>
      </div>
      <div class="avis-navigation" hidden>
        <button type="button" id="avis-precedent" aria-label="<?= t('avis_precedent') ?>">‹</button>
        <span id="avis-compteur"></span>
        <button type="button" id="avis-suivant" aria-label="<?= t('avis_suivant') ?>">›</button>
      </div>
    </div>

    <?php if ($message !== ''): ?>
      <p class="message"><?= e($message) ?></p>
    <?php endif; ?>

    <?php if (empty($avis)): ?>
      <p><?= t('avis_aucun') ?></p>
    <?php else: ?>
      <div class="avis-liste" id="avis-liste" tabindex="0">
        <?php foreach ($avis as $a): ?>
          <article class="avis-carte">
            <p class="etoiles" role="img" aria-label="<?= $a['note'] ?> / 5">
              <?= str_repeat('★', $a['note']) ?><span><?= str_repeat('★', 5 - $a['note']) ?></span>
            </p>
            <p class="avis-texte"><?= e($a['commentaire']) ?></p>
            <div class="avis-auteur">
              <span class="avis-pastille" aria-hidden="true"><?= e(mb_substr($a['prenom'], 0, 1)) ?></span>
              <div>
                <strong><?= e($a['prenom'] . ' ' . $a['initiale']) ?>.</strong>
                <span><?= date(t('format_date'), strtotime($a['date_avis'])) ?></span>
              </div>
              <span class="avis-hebergement"><?= e($a['hebergement']) ?></span>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <p class="avis-bouton">
      <?php if (isset($_SESSION['id_utilisateur'])): ?>
        <a class="button" href="./?action=avis"><?= t('avis_donner') ?></a>
      <?php else: ?>
        <a class="button" href="./?action=connexion"><?= t('avis_connexion') ?></a>
      <?php endif; ?>
    </p>
  </div>
</section>
<script src="public/avis.js"></script>
