<?php
// config/email.php
// Configuration pour l'envoi d'e-mails avec PHPMailer

return [
    // Configuration SMTP
    'smtp' => [
        'host' => 'smtp.gmail.com', // Remplacez par votre serveur SMTP
        'port' => 587,
        'encryption' => 'tls', // ou 'ssl'
        'username' => 'vclement.g4@gmail.com', // Remplacez par votre e-mail
        'password' => 'rkyrmeenlplouxwh ', // Remplacez par votre mot de passe d'application
    ],
    
    // Informations de l'expéditeur
    'from' => [
        'email' => 'vclement.g4@gmail.com',
        'name' => 'NextLevel Gaming'
    ],
    
    // URLs de base pour les liens dans les e-mails
    'base_url' => 'http://localhost/NextLevel/website',
    
    // Configuration reCAPTCHA
    'recaptcha' => [
        'site_key' => 'votre-site-key-recaptcha', // Remplacez par votre clé de site
        'secret_key' => 'votre-secret-key-recaptcha', // Remplacez par votre clé secrète
    ]
];