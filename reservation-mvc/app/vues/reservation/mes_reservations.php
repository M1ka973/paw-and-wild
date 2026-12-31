    <main>
      <section class="section reservation-section">
        <div class="container mes-reservations">
          <p class="eyebrow"><?= t('bonjour') ?> <?= e($_SESSION['prenom']) ?></p>
          <h1><?= t('mes_reservations') ?></h1>
          <?php if ($message !== ''): ?>
            <p class="message"><?= e($message) ?></p>
          <?php endif; ?>
          <?php if (empty($reservations)): ?>
            <p><?= t('aucune_reservation') ?></p>
            <a class="button" href="./?action=reserver"><?= t('reserver_sejour') ?></a>
          <?php else: ?>
            <div class="table-wrap">
              <table>
                <thead>
                  <tr>
                    <th><?= t('numero') ?></th>
                    <th><?= t('hebergement') ?></th>
                    <th><?= t('arrivee') ?></th>
                    <th><?= t('depart') ?></th>
                    <th><?= t('total') ?></th>
                    <th><?= t('etat') ?></th>
                    <th><?= t('annuler') ?></th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($reservations as $r): ?>
                    <tr>
                      <td><?= $r['id'] ?></td>
                      <td><?= e($r['hebergement']) ?></td>
                      <td><?= date(t('format_date'), strtotime($r['date_arrivee'])) ?></td>
                      <td><?= date(t('format_date'), strtotime($r['date_depart'])) ?></td>
                      <td><?= prix($r['prix_total']) ?></td>
                      <?php if ($r['statut'] === 'annulee'): ?>
                        <td><?= t('etat_annulee') ?></td>
                        <td>-</td>
                      <?php elseif ($r['date_arrivee'] > date('Y-m-d')): ?>
                        <td><?= t('etat_a_venir') ?></td>
                        <td>
                          <form action="./?action=annuler" method="post"
                                onsubmit="return confirm('<?= t('annuler_question') ?>')">
                            <input type="hidden" name="id" value="<?= $r['id'] ?>" />
                            <button class="bouton-annuler" type="submit"><?= t('annuler') ?></button>
                          </form>
                        </td>
                      <?php else: ?>
                        <td><?= $r['date_depart'] > date('Y-m-d') ? t('etat_en_cours') : t('etat_terminee') ?></td>
                        <td>-</td>
                      <?php endif; ?>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </section>
    </main>
