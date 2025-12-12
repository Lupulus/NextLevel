# NextLevel — Documentation Technique

## Vue d’ensemble

- Application web PHP pour découverte de jeux vidéo et astuces, avec authentification, publication et administration.
- Rendu côté serveur (PHP + PDO MySQL) et interactions AJAX pour filtrage dynamique.
- Envoi d’e-mails via PHPMailer pour vérification de compte et réinitialisation de mot de passe.

## Architecture et Structure

- Racine du site: `c:\laragon\www\NextLevel\website`
- Dossiers principaux:
  - `authentification/` — pages de login, register, reset, verify
  - `bdd/` — connexion (`bdd.php`) et scripts d’actions/JSON (login/register/logout/get_*_details)
  - `includes/` — fragments UI (`navbar.php`, `footer.php`, modals) et services (`auth.php`, `EmailService.php`)
  - `jeux/` — page `jeux.php`, rendu `games_list_render.php`, `top5_render_file.php`
  - `astuces/` — page `astuces.php`, rendus `astuces_list_render.php` et `tips_list_render.php`
  - `js/` — scripts front (`filters_ajax.js`, `filters_tips_ajax.js`, `game_modal.js`, `astuce_modal.js`, `user-menu.js`)
  - `css/` — styles (accueil, navbar, jeux, astuces, modals, etc.)
  - `config/` — configuration e-mail (`email.php`), contenus (JSON)
  - `libs/PHPMailer/` — PHPMailer (vendorisé)
  - `logs/` — journaux applicatifs
  - `nextlevel_db.sql` — dump SQL de la base

## Modèle de Données

- `utilisateurs`: email, prénom, nom, pseudo, `mot_de_passe` hashé, `role`, `email_verified`, tokens de vérification et reset
- `jeux`: `titre`, `date_sortie`, `image_url`, `note_moyenne`, `categorie`, `description`, `plateformes`, `vue`, `statut`
- `astuces`: `titre`, `description`, `image_url`, `categorie`, `jeu_id`, `vue`, `statut`
- `commentaire`: commentaires associés aux jeux/astuces, `user_id`, `contenu`, `created_at`
- Dump: `nextlevel_db.sql`

## Authentification et Sécurité

- Fonctions utilitaires:
  - `includes/auth.php:7–17` — `is_logged_in`, `user_role`, `is_admin`
  - `includes/auth.php:19–31` — `require_login`, `require_admin`
- Inscription:
  - `bdd/register_action.php:12–80` — vérification reCAPTCHA (Google)
  - `bdd/register_action.php:124–128` — vérif unicité
  - `bdd/register_action.php:136–155` — insertion user + token vérification
  - `includes/EmailService.php:79–136` — envoi e-mail de vérification
- Connexion:
  - `bdd/login_action.php:19–21` — fetch user
  - `bdd/login_action.php:23–29` — blocage si `email_verified` = 0
  - `bdd/login_action.php:31–39` — session et rôles
- Déconnexion:
  - `bdd/logout_action.php:7–24`

## Pages Fonctionnelles

### Jeux

- Page principale: `jeux/jeux.php`
  - Récupération des catégories `jeux/jeux.php:25–32`
  - Paramètres GET: `cat`, `q`, `order`, `dir` (`jeux/jeux.php:34–41`)
  - Requête dynamique: `WHERE statut='approved' AND (titre LIKE '%q%')` (`jeux/jeux.php:43–55`)
  - Tri: `note`, `vue`, `titre`, `date`, `recent` (`jeux/jeux.php:37–41, 76–83`)
  - Rendu grille: `include jeux/games_list_render.php`
- Endpoint AJAX: `jeux/games_list_render.php:17–33`
  - Applique les mêmes paramètres et renvoie un fragment `.games-grid`
- Recherche dynamique (JS):
  - `js/filters_ajax.js:101–115` — debounce input
  - Historique et fetch: `js/filters_ajax.js:81–88`, `js/filters_ajax.js:62–73`
  - Remise `cat=all` quand `q` existe: `js/filters_ajax.js:92–99, 104–113`

### Astuces

- Page: `astuces/astuces.php`
  - Paramètres GET: `q`, `cat`, `order`, `dir` (`astuces/astuces.php:6–12`)
  - Requête: `WHERE statut='approved' AND titre LIKE '%q%'` (`astuces/astuces.php:28–32`)
  - Tri: `popular`, `az`, `recent` (`astuces/astuces.php:33–41`)
  - Rendu: `astuces/astuces_list_render.php`
- Endpoint AJAX: `astuces/tips_list_render.php:17–27, 34–64`
  - Fragment `.tips-grid` et fallback “Aucune astuce…”
- Recherche dynamique (JS):
  - `js/filters_tips_ajax.js:50–63` — debounce input
  - Historique et fetch: `js/filters_tips_ajax.js:9–14, 23–33`
  - Remise `cat=all` quand `q` existe: `js/filters_tips_ajax.js:41–48, 54–62`
- Affichage images:
  - Normalisation `src` (conserve `http(s)`, `data:`, `blob:`, `//`, `/`): `astuces/astuces_list_render.php:14–25`, `astuces/tips_list_render.php:41–49`
  - `referrerpolicy="no-referrer"` pour limiter les 403: `astuces/astuces_list_render.php:29–31`, `astuces/tips_list_render.php:54–55`

### Modals & Détails

- Détails jeu (JSON): `bdd/get_game_details.php`
  - Incrément vues: `bdd/get_game_details.php:21–23`
  - Détails + commentaires: `bdd/get_game_details.php:26–45`
- Détails astuce (JSON): `bdd/get_astuce_details.php`
  - Incrément vues: `bdd/get_astuce_details.php:15–16`
  - Détails + commentaires: `bdd/get_astuce_details.php:19–27, 29–35`
- Modals front:
  - Jeux: `includes/game_modal.php`, JS: `js/game_modal.js`
  - Astuces: `includes/astuce_modal.php`, JS: `js/astuce_modal.js`

### Administration

- Approbation jeux: `administration/game_approval.js:3–108`
- Approbation astuces: `administration/tip_approval.js:3–97`
- UX carrousel + modals; boutons activés si `statut='approved'`

## E-mails (PHPMailer)

- Service: `includes/EmailService.php`
  - Initialisation et SMTP: `includes/EmailService.php:17–29, 31–76`
  - Vérification: `includes/EmailService.php:79–136`
  - Reset password: `includes/EmailService.php:139–189`
  - Templates HTML: `includes/EmailService.php:191–275`
  - Token sécurisé: `includes/EmailService.php:277–279`
- Configuration: `config/email.php`
  - `smtp` (host, port, username, password, encryption)
  - `from` (email, name)
  - `base_url` dynamiquement calculé (`config/email.php:5–23`)
  - reCAPTCHA (`config/email.php:45–48`)
- Sécurité & bonnes pratiques:
  - Utiliser des mots de passe d’application (ex: Gmail)
  - En prod, activer `verify_peer` et `verify_peer_name` (TLS)
  - Ne pas committer de secrets; utiliser variables d’environnement/override local

## Installation

1. Prérequis:
   - PHP 8.1+ avec PDO MySQL
   - MySQL/MariaDB
   - Serveur web (Laragon/WAMP/XAMPP) ou serveur PHP intégré
2. Cloner/copier le projet dans `c:\laragon\www\NextLevel\website`
3. Base de données:
   - Importer `nextlevel_db.sql` via phpMyAdmin
4. Configurer la BDD:
   - Adapter `bdd/bdd.php` (`host`, `port`, `dbname`, `user`, `password`)
5. Configurer e-mails & reCAPTCHA:
   - Modifier `config/email.php` avec vos paramètres
6. Lancer:
   - `php -S localhost:8000 -t c:\laragon\www\NextLevel\website`
   - Ouvrir `http://localhost:8000/`

## Utilisation

- Inscription: formulaire → reCAPTCHA → e-mail de vérification
- Connexion: refusée tant que l’e-mail n’est pas vérifié
- Jeux/Astuces: recherche dynamique (saisie en direct), filtres et tri
- Administration: carrousel d’approbation avec modals (selon rôle)

## Dépannage

- Recherche = aucun résultat:
  - Vérifier que `q` est présent et `cat=all` (géré par JS)
  - Jeux: requêtes `LIKE '%q%'` sur `titre` (`jeux/jeux.php:46–52`, `jeux/games_list_render.php:20–26`)
  - Astuces: `LIKE '%q%'` sur `titre` (`astuces/astuces.php:28–32`, `astuces/tips_list_render.php:17–21`)
- Images astuces noires / 403:
  - Ne pas préfixer les URLs absolues
  - `referrerpolicy="no-referrer"` réduit les 403
- E-mails non reçus:
  - Vérifier `config/email.php`, journaux `logs/debug.log`
  - Spams, configuration SMTP, mots de passe d’application
- Erreurs BDD:
  - Vérifier `bdd/bdd.php` et droits/identifiants
  - Réimporter `nextlevel_db.sql` si nécessaire

## Commandes utiles

- Serveur PHP intégré:
  - `php -S localhost:8000 -t c:\laragon\www\NextLevel\website`
- Import BDD:
  - phpMyAdmin → importer `nextlevel_db.sql`

## Sécurité

- Sessions régénérées à la connexion (`bdd/login_action.php:31–39`)
- reCAPTCHA à l’inscription
- Tokens cryptographiquement sécurisés pour e-mails
- Requêtes préparées (PDO) partout

## Notes

- Les contenus `config/*.json` pilotent des sections de l’accueil (actu, moments, top10).
- Les images externes peuvent être soumises à des politiques anti-hotlink (403). Si nécessaire, implémenter un proxy d’images côté serveur avec cache et vérification.

