<?php
// includes/EmailService.php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../libs/PHPMailer/src/Exception.php';
require __DIR__ . '/../libs/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/../libs/PHPMailer/src/SMTP.php';
require_once __DIR__ . '/Logger.php';

class EmailService {
    private $config;
    private $mailer;

    public function __construct() {
        Logger::logEmail('DEBUG', 'Initialisation du service email');
        
        $this->config = require __DIR__ . '/../config/email.php';
        $this->mailer = new PHPMailer(true);
        $this->setupMailer();
        
        Logger::logEmail('INFO', 'Service email initialisé avec succès', [
            'smtp_host' => $this->config['smtp']['host'],
            'smtp_port' => $this->config['smtp']['port'],
            'from_email' => $this->config['from']['email']
        ]);
    }

    private function setupMailer() {
        try {
            Logger::logEmail('DEBUG', 'Configuration du mailer SMTP');
            
            // Configuration du serveur SMTP
            $this->mailer->isSMTP();
            $this->mailer->Host       = $this->config['smtp']['host'];
            $this->mailer->SMTPAuth   = true;
            $this->mailer->Username   = $this->config['smtp']['username'];
            $this->mailer->Password   = trim($this->config['smtp']['password']); // trim pour éviter espaces accidentels
            $this->mailer->SMTPSecure = $this->config['smtp']['encryption'];
            $this->mailer->Port       = $this->config['smtp']['port'];
            $this->mailer->CharSet    = 'UTF-8';

            $this->mailer->SMTPOptions = [
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true,
                ]
            ];

            // Debug SMTP (affiché dans error_log)
            $this->mailer->SMTPDebug  = SMTP::DEBUG_SERVER; 
            $this->mailer->Debugoutput = function($str, $level) {
                error_log("SMTP[$level]: $str");
                Logger::logEmail('DEBUG', "SMTP Debug [$level]", ['message' => $str]);
            };

            // Configuration de l'expéditeur
            $this->mailer->setFrom(
                $this->config['from']['email'], 
                $this->config['from']['name']
            );
            
            Logger::logEmail('INFO', 'Configuration SMTP terminée avec succès');

        } catch (Exception $e) {
            Logger::logEmail('ERROR', 'Erreur lors de la configuration PHPMailer', [
                'error_message' => $e->getMessage(),
                'mailer_error_info' => $this->mailer->ErrorInfo
            ]);
            error_log("Erreur configuration PHPMailer: " . $e->getMessage());
            error_log("PHPMailer ErrorInfo: " . $this->mailer->ErrorInfo);
        }
    }


    public function sendVerificationEmail($email, $name, $token) {
        Logger::logEmail('DEBUG', 'Début de l\'envoi d\'email de vérification', [
            'email' => $email,
            'name' => $name,
            'token_length' => strlen($token)
        ]);
        
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($email, $name);

            $verificationUrl = $this->config['base_url'] . '/authentification/verify-email.php?token=' . $token;
            
            Logger::logEmail('DEBUG', 'URL de vérification générée', [
                'url' => $verificationUrl,
                'base_url' => $this->config['base_url']
            ]);

            $this->mailer->isHTML(true);
            $this->mailer->Subject = 'Vérification de votre compte NextLevel';
            
            $this->mailer->Body = $this->getVerificationEmailTemplate($name, $verificationUrl);
            $this->mailer->AltBody = "Bonjour $name,\n\nMerci de vous être inscrit sur NextLevel !\n\nPour activer votre compte, cliquez sur ce lien : $verificationUrl\n\nCe lien expire dans 24 heures.\n\nL'équipe NextLevel";

            // Active debug SMTP (affiché dans error_log)
            $this->mailer->SMTPDebug = SMTP::DEBUG_SERVER; 
            $this->mailer->Debugoutput = function($str, $level) {
                error_log("SMTP[$level]: $str");
                Logger::logEmail('DEBUG', "SMTP Debug [$level]", ['message' => $str]);
            };

            Logger::logEmail('DEBUG', 'Tentative d\'envoi de l\'email de vérification');
            $result = $this->mailer->send();
            
            if ($result) {
                Logger::logEmail('INFO', 'Email de vérification envoyé avec succès', [
                    'email' => $email,
                    'name' => $name
                ]);
            } else {
                Logger::logEmail('ERROR', 'Échec de l\'envoi de l\'email de vérification', [
                    'email' => $email,
                    'mailer_error' => $this->mailer->ErrorInfo
                ]);
            }
            
            return $result;
        } catch (Exception $e) {
            Logger::logEmail('ERROR', 'Exception lors de l\'envoi de l\'email de vérification', [
                'email' => $email,
                'error_message' => $e->getMessage(),
                'mailer_error_info' => $this->mailer->ErrorInfo
            ]);
            error_log("Erreur envoi e-mail de vérification: " . $e->getMessage());
            error_log("PHPMailer ErrorInfo: " . $this->mailer->ErrorInfo);
            return false;
        }
    }


    public function sendPasswordResetEmail($email, $name, $token) {
        Logger::logEmail('DEBUG', 'Début de l\'envoi d\'email de réinitialisation de mot de passe', [
            'email' => $email,
            'name' => $name,
            'token_length' => strlen($token)
        ]);
        
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($email, $name);

            $resetUrl = $this->config['base_url'] . '/authentification/reset-password.php?token=' . $token;
            
            Logger::logEmail('DEBUG', 'URL de réinitialisation générée', [
                'url' => $resetUrl,
                'base_url' => $this->config['base_url']
            ]);

            $this->mailer->isHTML(true);
            $this->mailer->Subject = 'Réinitialisation de votre mot de passe NextLevel';
            
            $this->mailer->Body = $this->getPasswordResetEmailTemplate($name, $resetUrl);
            $this->mailer->AltBody = "Bonjour $name,\n\nVous avez demandé la réinitialisation de votre mot de passe.\n\nPour créer un nouveau mot de passe, cliquez sur ce lien : $resetUrl\n\nCe lien expire dans 1 heure.\n\nSi vous n'avez pas demandé cette réinitialisation, ignorez cet e-mail.\n\nL'équipe NextLevel";

            Logger::logEmail('DEBUG', 'Tentative d\'envoi de l\'email de réinitialisation');
            $result = $this->mailer->send();
            
            if ($result) {
                Logger::logEmail('INFO', 'Email de réinitialisation envoyé avec succès', [
                    'email' => $email,
                    'name' => $name
                ]);
            } else {
                Logger::logEmail('ERROR', 'Échec de l\'envoi de l\'email de réinitialisation', [
                    'email' => $email,
                    'mailer_error' => $this->mailer->ErrorInfo
                ]);
            }
            
            return $result;
        } catch (Exception $e) {
            Logger::logEmail('ERROR', 'Exception lors de l\'envoi de l\'email de réinitialisation', [
                'email' => $email,
                'error_message' => $e->getMessage(),
                'mailer_error_info' => $this->mailer->ErrorInfo
            ]);
            error_log("Erreur envoi e-mail de réinitialisation: " . $e->getMessage());
            error_log("PHPMailer ErrorInfo: " . $this->mailer->ErrorInfo);
            return false;
        }
    }

    private function getVerificationEmailTemplate($name, $verificationUrl) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #0C33C2; color: white; padding: 20px; text-align: center; }
                .content { padding: 30px 20px; background: #f9f9f9; }
                .button { display: inline-block; padding: 12px 30px; background: #FBBB67; color: #0C33C2; text-decoration: none; border-radius: 5px; font-weight: bold; }
                .footer { padding: 20px; text-align: center; color: #666; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>NextLevel Gaming</h1>
                </div>
                <div class='content'>
                    <h2>Bonjour $name,</h2>
                    <p>Merci de vous être inscrit sur NextLevel ! Nous sommes ravis de vous accueillir dans notre communauté gaming.</p>
                    <p>Pour activer votre compte et commencer à profiter de tous nos services, veuillez cliquer sur le bouton ci-dessous :</p>
                    <p style='text-align: center; margin: 30px 0;'>
                        <a href='$verificationUrl' class='button'>Vérifier mon compte</a>
                    </p>
                    <p><strong>Important :</strong> Ce lien expire dans 24 heures.</p>
                    <p>Si vous n'arrivez pas à cliquer sur le bouton, copiez et collez ce lien dans votre navigateur :</p>
                    <p style='word-break: break-all; color: #0C33C2;'>$verificationUrl</p>
                </div>
                <div class='footer'>
                    <p>© " . date('Y') . " NextLevel Gaming. Tous droits réservés.</p>
                </div>
            </div>
        </body>
        </html>";
    }

    private function getPasswordResetEmailTemplate($name, $resetUrl) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #0C33C2; color: white; padding: 20px; text-align: center; }
                .content { padding: 30px 20px; background: #f9f9f9; }
                .button { display: inline-block; padding: 12px 30px; background: #FBBB67; color: #0C33C2; text-decoration: none; border-radius: 5px; font-weight: bold; }
                .footer { padding: 20px; text-align: center; color: #666; font-size: 12px; }
                .warning { background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 5px; margin: 20px 0; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>NextLevel Gaming</h1>
                </div>
                <div class='content'>
                    <h2>Bonjour $name,</h2>
                    <p>Vous avez demandé la réinitialisation de votre mot de passe pour votre compte NextLevel.</p>
                    <p>Pour créer un nouveau mot de passe, cliquez sur le bouton ci-dessous :</p>
                    <p style='text-align: center; margin: 30px 0;'>
                        <a href='$resetUrl' class='button'>Réinitialiser mon mot de passe</a>
                    </p>
                    <div class='warning'>
                        <p><strong>Important :</strong></p>
                        <ul>
                            <li>Ce lien expire dans 1 heure</li>
                            <li>Si vous n'avez pas demandé cette réinitialisation, ignorez cet e-mail</li>
                            <li>Votre mot de passe actuel reste inchangé tant que vous n'en créez pas un nouveau</li>
                        </ul>
                    </div>
                    <p>Si vous n'arrivez pas à cliquer sur le bouton, copiez et collez ce lien dans votre navigateur :</p>
                    <p style='word-break: break-all; color: #0C33C2;'>$resetUrl</p>
                </div>
                <div class='footer'>
                    <p>© " . date('Y') . " NextLevel Gaming. Tous droits réservés.</p>
                </div>
            </div>
        </body>
        </html>";
    }

    public function generateToken() {
        return bin2hex(random_bytes(32));
    }
}