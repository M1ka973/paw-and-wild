# Paw & Wild — version MVC avec réservation

Le visiteur réserve le Lodge Safari, le Chalet Forest ou le Cottage Nature.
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

## Choix à savoir expliquer

- **Requêtes préparées (PDO)** : les données ne sont jamais collées dans le SQL, ce qui bloque l'injection SQL.
- **`e()`** : échappe le texte affiché, contre la faille XSS.
- **Prix lu en base** : il ne vient jamais du formulaire, le visiteur ne peut donc pas le modifier.
- **Redirection après l'envoi** : actualiser la page ne crée pas de deuxième réservation.
- **Table `HEBERGEMENT`** : évite de répéter les tarifs et capacités ; `RESERVER` y est reliée par une clé étrangère.

Hypothèse : il existe un seul exemplaire de chaque hébergement.

## Auteur

Michael. La page d'origine (HTML et CSS) est mon travail ; la partie MVC et réservation a été écrite avec l'aide de Claude (IA).
