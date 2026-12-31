    <main>
      <section class="section container article-intro">
        <img class="article-photo" src="public/images/<?= $photos[0] ?>.webp" alt="" />
        <div>
          <p class="eyebrow"><?= t('article_surtitre') ?></p>
          <h1><?= t($cle . 'titre') ?></h1>
          <p><?= t($cle . 'intro') ?></p>
          <ul class="article-conseils">
            <?php for ($n = 1; $n <= 3; $n++): ?>
              <li>
                <strong><?= t($cle . 'conseil_' . $n) ?></strong>
                <?= t($cle . 'conseil_' . $n . '_texte') ?>
              </li>
            <?php endfor; ?>
          </ul>
        </div>
      </section>

      <section class="section article-etapes">
        <div class="container">
          <h2><?= t($cle . 'etapes') ?></h2>
          <div class="article-grille">
            <?php for ($n = 1; $n <= 3; $n++): ?>
              <article>
                <img src="public/images/<?= $photos[$n] ?>.webp" alt="" />
                <h3><?= $n ?>. <?= t($cle . 'etape_' . $n) ?></h3>
                <p><?= t($cle . 'etape_' . $n . '_texte') ?></p>
              </article>
            <?php endfor; ?>
          </div>
          <a class="button" href="./?action=reserver"><?= t('reserver_sejour') ?></a>
        </div>
      </section>

      <section class="section container">
        <h2 class="article-autres"><?= t('article_autres') ?></h2>
        <?php foreach ($autres as $autre): ?>
          <p><a class="article-lien" href="./?action=article&amp;id=<?= $autre ?>"><?= t('article_' . $autre . '_titre') ?> →</a></p>
        <?php endforeach; ?>
      </section>
    </main>
