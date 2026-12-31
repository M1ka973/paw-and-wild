    <main>
      <section class="section reservation-section">
        <div class="container mes-reservations">
          <p class="eyebrow">BONJOUR <?= e($_SESSION['prenom']) ?></p>
          <h1>Mes réservations</h1>
          <?php if ($message !== ''): ?>
            <p class="message"><?= e($message) ?></p>
          <?php endif; ?>
          <?php if (empty($reservations)): ?>
            <p>Vous n’avez pas encore de réservation.</p>
            <a class="button" href="./?action=reserver">Réserver un séjour</a>
          <?php else: ?>
            <div class="table-wrap">
              <table>
                <thead>
                  <tr>
                    <th>N°</th>
                    <th>Hébergement</th>
                    <th>Arrivée</th>
                    <th>Départ</th>
                    <th>Total</th>
                    <th>État</th>
                    <th>Annuler</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($reservations as $r): ?>
                    <tr>
                      <td><?= $r['id'] ?></td>
                      <td><?= e($r['hebergement']) ?></td>
                      <td><?= date('d/m/Y', strtotime($r['date_arrivee'])) ?></td>
                      <td><?= date('d/m/Y', strtotime($r['date_depart'])) ?></td>
                      <td><?= prix($r['prix_total']) ?></td>
                      <?php if ($r['statut'] === 'annulee'): ?>
                        <td>Annulée</td>
                        <td>-</td>
                      <?php elseif ($r['date_arrivee'] > date('Y-m-d')): ?>
                        <td>À venir</td>
                        <td>
                          <form action="./?action=annuler" method="post"
                                onsubmit="return confirm('Annuler cette réservation ?')">
                            <input type="hidden" name="id" value="<?= $r['id'] ?>" />
                            <button class="bouton-annuler" type="submit">Annuler</button>
                          </form>
                        </td>
                      <?php else: ?>
                        <td><?= $r['date_depart'] > date('Y-m-d') ? 'En cours' : 'Terminée' ?></td>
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
