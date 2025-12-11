<?php
// config/email.php
// Configuration pour l'envoi d'e-mails avec PHPMailer

// Fonction pour générer l'URL de base dynamiquement
if (!function_exists('getBaseUrl')) {
    function getBaseUrl() {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        
        // Extraire le chemin jusqu'au dossier racine du site
        $pathInfo = pathinfo($scriptName);
        $basePath = dirname($pathInfo['dirname']);
        
        // Nettoyer le chemin de base
        if ($basePath === '/' || $basePath === '\\') {
            $basePath = '';
        }
        
        return $protocol . $host . $basePath . '/';
    }
}

return [
    // Configuration SMTP
    'smtp' => [
        'host' => 'smtp.gmail.com', // Remplacez par votre serveur SMTP
        'port' => 587,
        'encryption' => 'tls', // ou 'ssl'
        'username' => 'vclement.g4@gmail.com', // Remplacez par votre e-mail
        'password' => 'rkyrmeenlplouxwh', // Remplacez par votre mot de passe d'application
    ],
    
    // Informations de l'expéditeur
    'from' => [
        'email' => 'vclement.g4@gmail.com',
        'name' => 'NextLevel Gaming'
    ],
    
    // URLs de base pour les liens dans les e-mails (généré dynamiquement)
    'base_url' => getBaseUrl(),
    
    // Configuration reCAPTCHA
    'recaptcha' => [
        'site_key' => '6LdUn9UrAAAAAC9VMxrYZYfcpVREEO7-gPzXF7Lv', // Remplacez par votre clé de site
        'secret_key' => '6LdUn9UrAAAAALpXJXSoYGv8GFspWEsrUa5EvL6t', // Remplacez par votre clé secrète
    ]
];