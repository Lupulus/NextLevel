-- Migration pour ajouter les fonctionnalités d'e-mail
-- Exécuter ce script sur votre base de données PostgreSQL

-- Ajouter les colonnes pour la vérification d'e-mail
ALTER TABLE utilisateurs 
ADD COLUMN IF NOT EXISTS email_verified BOOLEAN DEFAULT FALSE,
ADD COLUMN IF NOT EXISTS email_verification_token VARCHAR(255) NULL,
ADD COLUMN IF NOT EXISTS email_verification_expires TIMESTAMP NULL;

-- Ajouter les colonnes pour la réinitialisation de mot de passe
ALTER TABLE utilisateurs 
ADD COLUMN IF NOT EXISTS password_reset_token VARCHAR(255) NULL,
ADD COLUMN IF NOT EXISTS password_reset_expires TIMESTAMP NULL;

-- Créer un index sur les tokens pour améliorer les performances
CREATE INDEX IF NOT EXISTS idx_email_verification_token ON utilisateurs(email_verification_token);
CREATE INDEX IF NOT EXISTS idx_password_reset_token ON utilisateurs(password_reset_token);

-- Mettre à jour les utilisateurs existants pour qu'ils soient considérés comme vérifiés
UPDATE utilisateurs SET email_verified = TRUE WHERE email_verified IS NULL;