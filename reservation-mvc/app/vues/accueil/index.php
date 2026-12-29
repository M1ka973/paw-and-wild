    <main>
      <section class="hero">
        <div class="hero-copy">
          <div class="hero-content">
            <p class="eyebrow eyebrow-light">LES VACANCES À 4 PATTES</p>
            <h1>La nature<br />se partage.</h1>
            <p class="hero-description">
              Évadez-vous avec votre fidèle compagnon dans un village vacances
              pensé pour vous deux.
            </p>
            <a class="button" href="#hebergements"
              >Découvrir nos séjours <span aria-hidden="true">→</span></a
            >
          </div>
        </div>
        <div
          class="hero-photo"
          role="img"
          aria-label="Chien profitant d'une promenade dans la nature"
        ></div>
      </section>

      <section class="benefits">
        <div class="container benefits-grid">
          <div>
            <span class="benefit-number">01</span><span>Chiens bienvenus</span>
          </div>
          <div>
            <span class="benefit-number">02</span
            ><span>Espaces en pleine nature</span>
          </div>
          <div>
            <span class="benefit-number">03</span
            ><span>Activités à partager</span>
          </div>
          <div>
            <span class="benefit-number">04</span
            ><span>Séjours toute l’année</span>
          </div>
        </div>
      </section>

      <section class="section container intro-section" id="domaine">
        <div
          class="intro-photo"
          role="img"
          aria-label="Paysage naturel du domaine"
        ></div>
        <div class="intro-copy">
          <p class="eyebrow">L’ESPRIT PAW &amp; WILD</p>
          <h2>Enfin des vacances<br />pour toute la famille.</h2>
          <p>
            Au cœur d’un écrin de verdure, notre domaine accueille les amoureux
            de la nature et leurs compagnons à quatre pattes.
          </p>
          <ul class="intro-list">
            <li>Hébergements adaptés aux animaux</li>
            <li>Espaces de jeux et de promenade</li>
            <li>Moments de détente à partager</li>
          </ul>
        </div>
      </section>

      <section class="section accommodations" id="hebergements">
        <div class="container">
          <div class="section-heading">
            <div>
              <p class="eyebrow">DORMIR AUTREMENT</p>
              <h2>Votre refuge en pleine nature</h2>
            </div>
            <p>Trois façons de s’évader, un même esprit de liberté.</p>
          </div>

          <div class="stay-grid">
            <article class="stay-card">
              <div class="stay-image lodge-image">
                <span class="photo-badge">NOUVEAU</span>
              </div>
              <div class="stay-body">
                <h3>Lodge Safari</h3>
                <p>Une parenthèse insolite au plus près de la nature.</p>
                <p class="capacity">&nbsp;2 personnes · 1 chien</p>
                <div class="stay-bottom">
                  <p class="price"><?= prix($hebergements[0]['prix_nuit']) ?> <span>/ nuit</span></p>
                  <a class="text-link" href="./?action=reserver&amp;hebergement=1">Réserver →</a>
                </div>
              </div>
            </article>

            <article class="stay-card">
              <div class="stay-image chalet-image">
                <span class="photo-badge popular">LE PLUS POPULAIRE</span>
              </div>
              <div class="stay-body">
                <h3>Chalet Forest</h3>
                <p>
                  Le charme du bois pour des vacances en famille, avec tout le
                  confort nécessaire pour profiter de votre séjour avec vos
                  compagnons.
                </p>
                <p class="capacity">&nbsp;4 personnes · 2 chiens</p>
                <div class="stay-bottom">
                  <p class="price"><?= prix($hebergements[1]['prix_nuit']) ?> <span>/ nuit</span></p>
                  <a class="text-link" href="./?action=reserver&amp;hebergement=2">Réserver →</a>
                </div>
              </div>
            </article>

            <article class="stay-card">
              <div class="stay-image cottage-image"></div>
              <div class="stay-body">
                <h3>Cottage Nature</h3>
                <p>Un refuge de charme avec un vaste espace extérieur.</p>
                <p class="capacity">&nbsp;6 personnes · 2 chiens</p>
                <div class="stay-bottom">
                  <p class="price"><?= prix($hebergements[2]['prix_nuit']) ?> <span>/ nuit</span></p>
                  <a class="text-link" href="./?action=reserver&amp;hebergement=3">Réserver →</a>
                </div>
              </div>
            </article>
          </div>
        </div>
      </section>

      <section class="section comparison-section">
        <div class="container">
          <div class="center-heading">
            <p class="eyebrow">FAITES VOTRE CHOIX</p>
            <h2 class="comparison-title">Comparez nos hébergements</h2>
            <p>
              Choisissez le refuge qui correspond à vos envies et à celles de
              votre compagnon.
            </p>
          </div>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Caractéristiques</th>
                  <th>Lodge Safari</th>
                  <th>Chalet Forest</th>
                  <th>Cottage Nature</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th>Capacité</th>
                  <td>2 personnes</td>
                  <td>4 personnes</td>
                  <td>6 personnes</td>
                </tr>
                <tr>
                  <th>Chiens accueillis</th>
                  <td>1 chien</td>
                  <td>2 chiens</td>
                  <td>2 chiens</td>
                </tr>
                <tr>
                  <th>Terrasse</th>
                  <td>Oui</td>
                  <td>Oui</td>
                  <td>Oui</td>
                </tr>
                <tr>
                  <th>Cuisine équipée</th>
                  <td>Non</td>
                  <td>Oui</td>
                  <td>Oui</td>
                </tr>
                <tr>
                  <th>Espace extérieur privatif</th>
                  <td>Non</td>
                  <td>Oui</td>
                  <td>Oui</td>
                </tr>
                <tr class="table-price">
                  <th>Tarif par nuit</th>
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
          <p class="eyebrow">BOUGER, EXPLORER, RESPIRER</p>
          <h2>Des souvenirs à quatre pattes</h2>
        </div>
        <div class="activity-grid">
          <article class="activity-card">
            <div
              class="activity-image hiking-image"
              role="img"
              aria-label="Randonnée avec un chien"
            ></div>
            <div class="activity-copy">
              <h3>Randonnées canines</h3>
              <p>
                Explorez les sentiers et découvrez de nouveaux paysages avec
                votre compagnon.
              </p>
            </div>
          </article>
          <article class="activity-card">
            <div
              class="activity-image games-image"
              role="img"
              aria-label="Chien jouant en plein air"
            ></div>
            <div class="activity-copy">
              <h3>Jeux et sports canins</h3>
              <p>
                Partagez des moments de jeu dans nos espaces dédiés aux
                activités de plein air.
              </p>
            </div>
          </article>
        </div>
      </section>

      <section class="wellness-section">
        <div class="container wellness-grid">
          <div
            class="wellness-photo"
            role="img"
            aria-label="Moment de détente pour un chien"
          ></div>
          <div class="wellness-copy">
            <p class="eyebrow eyebrow-light">UNE PAUSE BIEN MÉRITÉE</p>
            <h2>Le bien-être,<br />aussi pour eux.</h2>
            <p>
              Offrez à votre compagnon un moment de calme et de douceur après
              une journée riche en aventures.
            </p>
          </div>
        </div>
      </section>

      <section class="section reservation-section" id="reservation">
        <div class="container reservation-grid">
          <div class="reservation-intro">
            <p class="eyebrow">PRÉPAREZ VOTRE ESCAPADE</p>
            <h2>On part<br />ensemble ?</h2>
            <p>
              Choisissez votre hébergement et envoyez-nous votre demande de
              séjour.
            </p>
            <div class="reservation-note">
              Une question ? Retrouvez-nous dans la rubrique contact.
            </div>
          </div>
          <?php require 'app/vues/reservation/_champs.php'; ?>
        </div>
      </section>

      <section class="section faq-section">
        <div class="faq-container">
          <div class="center-heading">
            <p class="eyebrow">AVANT DE PARTIR</p>
            <h2>Questions fréquentes</h2>
          </div>
          <div class="faq-list">
            <details class="faq-item" open>
              <summary>Combien de chiens puis-je emmener ?</summary>
              <p>Selon l’hébergement, un ou deux chiens sont les bienvenus.</p>
            </details>
            <details class="faq-item">
              <summary>Les activités sont-elles accessibles à tous ?</summary>
              <p>Les activités sont adaptées au rythme de chaque compagnon.</p>
            </details>
          </div>
        </div>
      </section>
    </main>
