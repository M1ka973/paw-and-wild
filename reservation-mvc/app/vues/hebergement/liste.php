    <main>
      <section class="section accommodations">
        <div class="container">
          <p class="eyebrow"><?= t('hebergements_surtitre') ?></p>
          <h1 class="offres-titre"><?= t('offres_titre') ?></h1>

          <!-- En GET : les filtres restent dans l'adresse de la page -->
          <form class="filtres" action="./" method="get">
            <input type="hidden" name="action" value="hebergements" />
            <div class="form-field">
              <label for="categorie"><?= t('categorie') ?></label>
              <select id="categorie" name="categorie">
                <option value=""><?= t('categorie_toutes') ?></option>
                <?php foreach (Hebergement::CATEGORIES as $categorie): ?>
                  <option value="<?= $categorie ?>" <?= $filtres['categorie'] === $categorie ? 'selected' : '' ?>><?= t('categorie_' . $categorie) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-field">
              <label for="prix_max"><?= t('prix_max') ?></label>
              <input id="prix_max" name="prix_max" type="number" min="0" step="10" placeholder="150" value="<?= e($filtres['prix_max']) ?>" />
            </div>
            <div class="form-field">
              <label for="nb_personnes"><?= t('personnes') ?></label>
              <input id="nb_personnes" name="nb_personnes" type="number" min="1" value="<?= e($filtres['nb_personnes']) ?>" />
            </div>
            <div class="form-field">
              <label for="nb_chiens"><?= t('chiens') ?></label>
              <input id="nb_chiens" name="nb_chiens" type="number" min="0" value="<?= e($filtres['nb_chiens']) ?>" />
            </div>
            <div class="form-field">
              <label for="date_arrivee"><?= t('arrivee') ?></label>
              <input id="date_arrivee" name="date_arrivee" type="date" min="<?= date('Y-m-d') ?>" value="<?= e($filtres['date_arrivee']) ?>" />
            </div>
            <div class="form-field">
              <label for="date_depart"><?= t('depart') ?></label>
              <input id="date_depart" name="date_depart" type="date" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" value="<?= e($filtres['date_depart']) ?>" />
            </div>
            <div class="filtres-boutons">
              <button class="button" type="submit"><?= t('filtrer') ?></button>
              <a class="article-lien" href="./?action=hebergements"><?= t('filtres_effacer') ?></a>
            </div>
          </form>

          <?php if ($erreur !== ''): ?>
            <p class="alerte"><?= e($erreur) ?></p>
          <?php endif; ?>

          <p class="offres-nombre"><?= count($hebergements) === 0 ? t('offres_aucune') : t('offres_nombre', count($hebergements)) ?></p>

          <div class="offres">
            <?php foreach ($hebergements as $h): ?>
              <?php
              // Les filtres choisis sont repris dans le formulaire de réservation
              $lien = http_build_query([
                  'action' => 'reserver',
                  'hebergement' => $h['id'],
                  'date_arrivee' => $filtres['date_arrivee'],
                  'date_depart' => $filtres['date_depart'],
                  'nb_personnes' => $filtres['nb_personnes'],
                  'nb_chiens' => $filtres['nb_chiens'],
              ]);
              ?>
              <article class="offre">
                <a href="./?<?= e($lien) ?>">
                  <img src="public/images/<?= e($h['photo']) ?>" alt="" loading="lazy" />
                  <span class="offre-categorie"><?= t('categorie_' . $h['categorie']) ?></span>
                  <h2><?= e($h['nom']) ?></h2>
                  <p><?= t('offre_' . $h['id']) ?></p>
                  <p><?= t('offre_capacite', $h['personnes_max'], $h['chiens_max']) ?></p>
                  <p class="offre-prix"><strong><?= prix($h['prix_nuit']) ?></strong> <?= t('par_nuit') ?></p>
                  <span class="article-lien"><?= t('reserver') ?> →</span>
                </a>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
    </main>
