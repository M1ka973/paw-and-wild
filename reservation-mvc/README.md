# Paw & Wild — version MVC avec réservation

Le visiteur choisit un hébergement, avec des filtres s'il le souhaite, puis le réserve.
La réservation est enregistrée dans la table `RESERVER` de MySQL.

## Installation avec XAMPP

1. Copier ce dossier dans `C:\xampp\htdocs\paw-and-wild`.
2. Démarrer **Apache** et **MySQL** dans le panneau XAMPP.
3. Ouvrir <http://localhost/phpmyadmin>, onglet **Importer**, et choisir `sql/paw_and_wild.sql`.
4. Ouvrir <http://localhost/paw-and-wild/>.

Si MySQL a un mot de passe ou un autre port, modifier `app/config/config.php`.

## Organisation

| Partie | Dossier | Rôle |
| --- | --- | --- |
| Routeur | `index.php` | Lit `?action=` et appelle le bon contrôleur |
| Modèle | `app/modeles/` | Requêtes SQL |
| Vue | `app/vues/` | HTML affiché |
| Contrôleur | `app/controleurs/` | Vérifie les données, relie le modèle et la vue |

## Trajet d'une réservation

1. Le clic sur « Réserver » ouvre `./?action=reserver&hebergement=2`.
2. `ReservationControleur::reserver()` affiche le formulaire, Chalet Forest déjà choisi.
3. À l'envoi, la même méthode vérifie les champs avec `verifier()` : dates, capacité, disponibilité.
4. `Reservation::reserver()` calcule le prix et fait l'`INSERT` dans `RESERVER`.
5. Le visiteur est redirigé vers la page de confirmation.

## Hébergements et filtres

La page `./?action=hebergements` liste tous les hébergements, du moins cher au plus cher. Les filtres sont la catégorie, le prix maximum, le nombre de personnes, le nombre de chiens et les dates.

1. Le formulaire est en `GET` : les filtres sont visibles dans l'adresse et la page peut être partagée.
2. `HebergementControleur::liste()` vérifie chaque filtre et ignore ceux qui sont incorrects.
3. `Hebergement::filtrer()` ajoute une condition au `SELECT` pour chaque filtre rempli, avec des `?` pour les valeurs.
4. Avec des dates, une sous-requête sur `RESERVER` retire les hébergements déjà pris.

Pour ajouter un hébergement : mettre la photo dans `public/images/`, ajouter une ligne dans `HEBERGEMENT`, puis sa description `offre_<id>` dans les quatre fichiers de langue. Si la base existait avant cet ajout, réimporter `sql/paw_and_wild.sql`.

## Comptes utilisateurs

`UtilisateurControleur` gère l'inscription, la connexion, la déconnexion et le mot de passe oublié. `Utilisateur` contient les requêtes sur les tables `UTILISATEUR` et `REINITIALISATION`.

Mot de passe oublié :

1. Le visiteur saisit son e-mail. Le site crée un code aléatoire valable une heure et enregistre son empreinte.
2. **L'envoi d'e-mail est simulé** : XAMPP n'envoie pas d'e-mails sans configuration, le message est donc écrit dans `app/mails/dernier_mail.txt`.
3. Le lien du message ouvre la page du nouveau mot de passe. Il ne marche qu'une fois.

Pour de vrais e-mails, seule la méthode `envoyerMail()` est à remplacer. `URL_SITE`, dans `app/config/config.php`, doit correspondre à l'adresse du site.

## Mes réservations

Une réservation faite en étant connecté est reliée au compte par `id_utilisateur`. Sans compte, la colonne reste vide (`NULL`).

La page `./?action=mes_reservations` liste les séjours du compte. Un séjour peut être annulé jusqu'à la veille de l'arrivée. La ligne n'est pas supprimée : son `statut` devient `annulee`, ce qui garde l'historique et libère les dates.

Si la base existait avant cet ajout, importer une fois `sql/mise_a_jour_reservations.sql`.

## Avis

L'accueil affiche les 12 derniers avis, avec la note, le texte, le prénom et l'hébergement. Les flèches sont gérées par `public/avis.js`.

La page `./?action=avis` permet de donner un avis. `AvisControleur` renvoie vers la connexion si le visiteur n'a pas de compte ouvert. La table `AVIS` accepte un seul avis par compte et par hébergement : un nouvel envoi remplace l'ancien (`ON DUPLICATE KEY UPDATE`).

Si la base existait avant cet ajout, réimporter `sql/paw_and_wild.sql` : seules les tables manquantes sont créées.

## Articles

Trois articles sont liés depuis l'accueil : `./?action=article&id=vacances`, `randonnees` et `jeux`. `ArticleControleur` vérifie que l'article existe et choisit ses photos. Une seule vue, `app/vues/article/lire.php`, affiche les trois. Les textes sont dans `app/langues/`, avec des clés comme `article_jeux_titre`.

## Langues

Le site existe en français (par défaut), anglais, allemand et italien. Les textes sont dans `app/langues/`, un fichier par langue, avec les mêmes clés partout.

1. Le visiteur choisit une langue dans le menu déroulant : le formulaire recharge la même page avec `langue=en`.
2. `index.php` vérifie que la langue existe, la garde en session et charge le bon fichier.
3. Les vues et les contrôleurs affichent les textes avec `t('cle')`.

Pour modifier un texte, changer sa valeur dans les quatre fichiers. Pour ajouter une langue, copier `fr.php`, le traduire et l'ajouter au tableau `LANGUES` de `index.php`.

## Choix à savoir expliquer

- **Requêtes préparées (PDO)** : les données ne sont jamais collées dans le SQL, ce qui bloque l'injection SQL.
- **`e()`** : échappe le texte affiché, contre la faille XSS.
- **Prix lu en base** : il ne vient jamais du formulaire, le visiteur ne peut donc pas le modifier.
- **Redirection après l'envoi** : actualiser la page ne crée pas de deuxième réservation.
- **`password_hash()` et `password_verify()`** : le mot de passe n'est jamais enregistré en clair.
- **Annulation vérifiée dans le SQL** : le `WHERE` contrôle le compte et la date, un utilisateur ne peut donc pas annuler la réservation d'un autre.
- **Même message d'erreur ou de confirmation** : la connexion et l'oubli du mot de passe ne révèlent pas si un e-mail a un compte.
- **`session_regenerate_id()`** : change le numéro de session à la connexion, contre le vol de session.
- **Table `HEBERGEMENT`** : évite de répéter les tarifs et capacités ; `RESERVER` y est reliée par une clé étrangère.

Hypothèse : il existe un seul exemplaire de chaque hébergement.

## Auteur

Michael. La page d'origine (HTML et CSS) est mon travail ; la partie MVC, la réservation, les comptes, les langues, les avis, les articles et les filtres ont été écrits avec l'aide de Claude (IA).
