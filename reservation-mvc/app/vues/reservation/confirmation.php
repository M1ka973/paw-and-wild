    <main>
      <section class="section reservation-section">
        <div class="container confirmation">
          <p class="eyebrow">RÉSERVATION N° <?= e($reservation['id']) ?></p>
          <h1>C’est réservé !</h1>
          <p>Merci <?= e($reservation['nom']) ?>, votre séjour est enregistré.</p>
          <table>
            <tbody>
              <tr><th>Hébergement</th><td><?= e($reservation['hebergement']) ?></td></tr>
              <tr><th>Arrivée</th><td><?= date('d/m/Y', strtotime($reservation['date_arrivee'])) ?></td></tr>
              <tr><th>Départ</th><td><?= date('d/m/Y', strtotime($reservation['date_depart'])) ?></td></tr>
              <tr><th>Personnes</th><td><?= e($reservation['nb_personnes']) ?></td></tr>
              <tr><th>Chiens</th><td><?= e($reservation['nb_chiens']) ?></td></tr>
              <tr><th>Tarif</th><td><?= prix($reservation['prix_nuit']) ?> × <?= $nuits ?> nuit<?= $nuits > 1 ? 's' : '' ?></td></tr>
              <tr class="table-price"><th>Total</th><td><?= prix($reservation['prix_total']) ?></td></tr>
            </tbody>
          </table>
          <?php if (isset($_SESSION['id_utilisateur'])): ?>
            <a class="button" href="./?action=mes_reservations">Voir mes réservations</a>
          <?php else: ?>
            <a class="button" href="./">Retour à l’accueil</a>
          <?php endif; ?>
        </div>
      </section>
    </main>
