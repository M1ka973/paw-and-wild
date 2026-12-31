    <main>
      <section class="hero">
        <div class="hero-copy">
          <div class="hero-content">
            <p class="eyebrow eyebrow-light"><?= t('hero_surtitre') ?></p>
            <h1><?= t('hero_titre') ?></h1>
            <p class="hero-description">
              <?= t('hero_texte') ?>
            </p>
            <a class="button" href="#hebergements"
              ><?= t('hero_bouton') ?> <span aria-hidden="true">→</span></a
            >
          </div>
        </div>
        <div
          class="hero-photo"
          role="img"
          aria-label="<?= t('hero_photo') ?>"
        ></div>
      </section>

      <section class="benefits">
        <div class="container benefits-grid">
          <div>
            <span class="benefit-number">01</span><span><?= t('avantage_1') ?></span>
          </div>
          <div>
            <span class="benefit-number">02</span
            ><span><?= t('avantage_2') ?></span>
          </div>
          <div>
            <span class="benefit-number">03</span
            ><span><?= t('avantage_3') ?></span>
          </div>
          <div>
            <span class="benefit-number">04</span
            ><span><?= t('avantage_4') ?></span>
          </div>
        </div>
      </section>

      <section class="section container intro-section" id="domaine">
        <div
          class="intro-photo"
          role="img"
          aria-label="<?= t('domaine_photo') ?>"
        ></div>
        <div class="intro-copy">
          <p class="eyebrow"><?= t('domaine_surtitre') ?></p>
          <h2><?= t('domaine_titre') ?></h2>
          <p>
            <?= t('domaine_texte') ?>
          </p>
          <ul class="intro-list">
            <li><?= t('domaine_point_1') ?></li>
            <li><?= t('domaine_point_2') ?></li>
            <li><?= t('domaine_point_3') ?></li>
          </ul>
          <a class="article-lien" href="./?action=article&amp;id=vacances"><?= t('article_lire') ?> →</a>
        </div>
      </section>

      <section class="section accommodations" id="hebergements">
        <div class="container">
          <div class="section-heading">
            <div>
              <p class="eyebrow"><?= t('hebergements_surtitre') ?></p>
              <h2><?= t('hebergements_titre') ?></h2>
            </div>
            <p><?= t('hebergements_texte') ?></p>
          </div>

          <div class="stay-grid">
            <article class="stay-card">
              <div class="stay-image lodge-image">
                <span class="photo-badge"><?= t('badge_nouveau') ?></span>
              </div>
              <div class="stay-body">
                <h3>Lodge Safari</h3>
                <p><?= t('lodge_texte') ?></p>
                <p class="capacity"><?= t('lodge_capacite') ?></p>
                <div class="stay-bottom">
                  <p class="price"><?= prix($hebergements[0]['prix_nuit']) ?> <span><?= t('par_nuit') ?></span></p>
                  <a class="text-link" href="./?action=reserver&amp;hebergement=1"><?= t('reserver') ?> →</a>
                </div>
              </div>
            </article>

            <article class="stay-card">
              <div class="stay-image chalet-image">
                <span class="photo-badge popular"><?= t('badge_populaire') ?></span>
              </div>
              <div class="stay-body">
                <h3>Chalet Forest</h3>
                <p>
                  <?= t('chalet_texte') ?>
                </p>
                <p class="capacity"><?= t('chalet_capacite') ?></p>
                <div class="stay-bottom">
                  <p class="price"><?= prix($hebergements[1]['prix_nuit']) ?> <span><?= t('par_nuit') ?></span></p>
                  <a class="text-link" href="./?action=reserver&amp;hebergement=2"><?= t('reserver') ?> →</a>
                </div>
              </div>
            </article>

            <article class="stay-card">
              <div class="stay-image cottage-image"></div>
              <div class="stay-body">
                <h3>Cottage Nature</h3>
                <p><?= t('cottage_texte') ?></p>
                <p class="capacity"><?= t('cottage_capacite') ?></p>
                <div class="stay-bottom">
                  <p class="price"><?= prix($hebergements[2]['prix_nuit']) ?> <span><?= t('par_nuit') ?></span></p>
                  <a class="text-link" href="./?action=reserver&amp;hebergement=3"><?= t('reserver') ?> →</a>
                </div>
              </div>
            </article>
          </div>
          <p class="offres-toutes"><a class="button" href="./?action=hebergements"><?= t('offres_toutes') ?></a></p>
        </div>
      </section>

      <section class="section comparison-section">
        <div class="container">
          <div class="center-heading">
            <p class="eyebrow"><?= t('comparatif_surtitre') ?></p>
            <h2 class="comparison-title"><?= t('comparatif_titre') ?></h2>
            <p>
              <?= t('comparatif_texte') ?>
            </p>
          </div>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><?= t('caracteristiques') ?></th>
                  <th>Lodge Safari</th>
                  <th>Chalet Forest</th>
                  <th>Cottage Nature</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th><?= t('capacite') ?></th>
                  <td><?= t('personnes_2') ?></td>
                  <td><?= t('personnes_4') ?></td>
                  <td><?= t('personnes_6') ?></td>
                </tr>
                <tr>
                  <th><?= t('chiens_accueillis') ?></th>
                  <td><?= t('chien_1') ?></td>
                  <td><?= t('chiens_2') ?></td>
                  <td><?= t('chiens_2') ?></td>
                </tr>
                <tr>
                  <th><?= t('terrasse') ?></th>
                  <td><?= t('oui') ?></td>
                  <td><?= t('oui') ?></td>
                  <td><?= t('oui') ?></td>
                </tr>
                <tr>
                  <th><?= t('cuisine') ?></th>
                  <td><?= t('non') ?></td>
                  <td><?= t('oui') ?></td>
                  <td><?= t('oui') ?></td>
                </tr>
                <tr>
                  <th><?= t('exterieur') ?></th>
                  <td><?= t('non') ?></td>
                  <td><?= t('oui') ?></td>
                  <td><?= t('oui') ?></td>
                </tr>
                <tr class="table-price">
                  <th><?= t('tarif_nuit') ?></th>
                  <td><?= prix($hebergements[0]['prix_nuit']) ?></td>
                  <td><?= prix($hebergements[1]['prix_nuit']) ?></td>
                  <td><?= prix($hebergements[2]['prix_nuit']) ?></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <section class="section container activities-section" id="activites">
        <div class="center-heading">
          <p class="eyebrow"><?= t('activites_surtitre') ?></p>
          <h2><?= t('activites_titre') ?></h2>
        </div>
        <div class="activity-grid">
          <article class="activity-card">
            <div
              class="activity-image hiking-image"
              role="img"
              aria-label="<?= t('rando_photo') ?>"
            ></div>
            <div class="activity-copy">
              <h3><?= t('rando_titre') ?></h3>
              <p>
                <?= t('rando_texte') ?>
              </p>
              <a class="article-lien" href="./?action=article&amp;id=randonnees"><?= t('article_lire') ?> →</a>
            </div>
          </article>
          <article class="activity-card">
            <div
              class="activity-image games-image"
              role="img"
              aria-label="<?= t('jeux_photo') ?>"
            ></div>
            <div class="activity-copy">
              <h3><?= t('jeux_titre') ?></h3>
              <p>
                <?= t('jeux_texte') ?>
              </p>
              <a class="article-lien" href="./?action=article&amp;id=jeux"><?= t('article_lire') ?> →</a>
            </div>
          </article>
        </div>
      </section>

      <section class="wellness-section">
        <div class="container wellness-grid">
          <div
            class="wellness-photo"
            role="img"
            aria-label="<?= t('bienetre_photo') ?>"
          ></div>
          <div class="wellness-copy">
            <p class="eyebrow eyebrow-light"><?= t('bienetre_surtitre') ?></p>
            <h2><?= t('bienetre_titre') ?></h2>
            <p>
              <?= t('bienetre_texte') ?>
            </p>
          </div>
        </div>
      </section>

      <?php require 'app/vues/avis/liste.php'; ?>

      <section class="section reservation-section" id="reservation">
        <div class="container reservation-grid">
          <div class="reservation-intro">
            <p class="eyebrow"><?= t('resa_surtitre') ?></p>
            <h2><?= t('resa_titre_accueil') ?></h2>
            <p>
              <?= t('resa_texte_accueil') ?>
            </p>
            <div class="reservation-note">
              <?= t('resa_note') ?>
            </div>
          </div>
          <?php require 'app/vues/reservation/_champs.php'; ?>
        </div>
      </section>

      <section class="section faq-section">
        <div class="faq-container">
          <div class="center-heading">
            <p class="eyebrow"><?= t('faq_surtitre') ?></p>
            <h2><?= t('faq_titre') ?></h2>
          </div>
          <div class="faq-list">
            <details class="faq-item" open>
              <summary><?= t('faq_question_1') ?></summary>
              <p><?= t('faq_reponse_1') ?></p>
            </details>
            <details class="faq-item">
              <summary><?= t('faq_question_2') ?></summary>
              <p><?= t('faq_reponse_2') ?></p>
            </details>
          </div>
        </div>
      </section>
    </main>
