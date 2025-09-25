# Configuration du système d'authentification avec e-mails

## Étapes de configuration requises

### 1. Installation de PHPMailer
Exécutez cette commande dans le répertoire du projet :
```bash
composer install
```

### 2. Configuration de la base de données
Exécutez le script SQL suivant dans votre base de données :
```sql
-- Fichier: bdd/migration.sql
ALTER TABLE utilisateurs 
ADD COLUMN email_verified BOOLEAN DEFAULT FALSE,
ADD COLUMN email_verification_token VARCHAR(255) NULL,
ADD COLUMN email_verification_expires DATETIME NULL,
ADD COLUMN password_reset_token VARCHAR(255) NULL,
ADD COLUMN password_reset_expires DATETIME NULL;

CREATE INDEX idx_email_verification_token ON utilisateurs(email_verification_token);
CREATE INDEX idx_password_reset_token ON utilisateurs(password_reset_token);
```

### 3. Configuration des e-mails
Modifiez le fichier `config/email.php` avec vos paramètres :

```php
return [
    'smtp' => [
        'host' => 'smtp.gmail.com',        // Votre serveur SMTP
        'port' => 587,
        'username' => 'votre-email@gmail.com',  // Votre e-mail
        'password' => 'votre-mot-de-passe-app', // Mot de passe d'application
        'encryption' => 'tls'
    ],
    'from' => [
        'email' => 'votre-email@gmail.com',
        'name' => 'NextLevel'
    ],
    'base_url' => 'http://localhost/NextLevel/website',  // URL de votre site
    'recaptcha' => [
        'site_key' => 'VOTRE_RECAPTCHA_SITE_KEY',
        'secret_key' => 'VOTRE_RECAPTCHA_SECRET_KEY'
    ]
];
```

### 4. Configuration Google reCAPTCHA
1. Allez sur https://www.google.com/recaptcha/admin/create
2. Créez un nouveau site reCAPTCHA v2
3. Ajoutez votre domaine (localhost pour le développement)
4. Copiez les clés dans `config/email.php`

### 5. Configuration Gmail (si vous utilisez Gmail)
1. Activez la validation en 2 étapes sur votre compte Google
2. Générez un mot de passe d'application :
   - Allez dans Paramètres Google > Sécurité
   - Mots de passe d'application
   - Sélectionnez "Autre" et nommez-le "NextLevel"
3. Utilisez ce mot de passe dans la configuration SMTP

## Fonctionnalités implémentées

### ✅ Inscription avec vérification d'e-mail
- L'utilisateur reçoit un e-mail de vérification après inscription
- Le compte doit être vérifié avant la première connexion
- Token de vérification valide 24h

### ✅ Mot de passe oublié
- Lien "Mot de passe oublié" sur la page de connexion
- Envoi d'un e-mail avec lien de réinitialisation
- Token de réinitialisation valide 1h

### ✅ Protection CAPTCHA
- reCAPTCHA sur les formulaires d'inscription et mot de passe oublié
- Protection contre les bots et attaques automatisées

### ✅ Sécurité
- Tokens cryptographiquement sécurisés
- Expiration automatique des tokens
- Validation côté serveur et client

## Pages créées/modifiées

### Nouvelles pages :
- `authentification/verify-email.php` - Vérification d'e-mail
- `authentification/forgot-password.php` - Demande de réinitialisation
- `authentification/reset-password.php` - Réinitialisation du mot de passe

### Pages modifiées :
- `authentification/register.php` - Ajout du CAPTCHA
- `authentification/login.php` - Lien mot de passe oublié (déjà présent)
- `bdd/register_action.php` - Envoi d'e-mail de vérification + CAPTCHA
- `bdd/login_action.php` - Vérification du statut e-mail

### Fichiers de configuration :
- `config/email.php` - Configuration e-mail et reCAPTCHA
- `includes/EmailService.php` - Service d'envoi d'e-mails
- `composer.json` - Dépendances PHPMailer
- `bdd/migration.sql` - Script de migration base de données

## Test du système

1. **Test d'inscription :**
   - Inscrivez-vous avec une vraie adresse e-mail
   - Vérifiez la réception de l'e-mail de vérification
   - Cliquez sur le lien de vérification

2. **Test de connexion :**
   - Tentez de vous connecter avant vérification (doit échouer)
   - Connectez-vous après vérification (doit réussir)

3. **Test mot de passe oublié :**
   - Utilisez le lien "Mot de passe oublié"
   - Vérifiez la réception de l'e-mail
   - Réinitialisez votre mot de passe

4. **Test CAPTCHA :**
   - Tentez de soumettre les formulaires sans CAPTCHA
   - Vérifiez que la validation fonctionne

## Dépannage

### E-mails non reçus
- Vérifiez les paramètres SMTP dans `config/email.php`
- Consultez les logs d'erreur PHP
- Vérifiez le dossier spam/courrier indésirable

### Erreurs CAPTCHA
- Vérifiez les clés reCAPTCHA dans `config/email.php`
- Assurez-vous que le domaine est autorisé dans la console Google

### Erreurs de base de données
- Exécutez le script `bdd/migration.sql`
- Vérifiez les permissions de la base de données