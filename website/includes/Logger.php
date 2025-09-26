<?php

class Logger {
    private static $logFile = null;
    private static $logDir = null;
    private static $consoleLogsEnabled = false; // Désactiver les logs console par défaut
    
    public static function init() {
        self::$logDir = __DIR__ . '/../logs';
        if (!file_exists(self::$logDir)) {
            mkdir(self::$logDir, 0755, true);
        }
        self::$logFile = self::$logDir . '/debug.log';
    }
    
    /**
     * Active ou désactive les logs dans la console
     * @param bool $enabled
     */
    public static function setConsoleLogsEnabled($enabled) {
        self::$consoleLogsEnabled = $enabled;
    }
    
    /**
     * Log un message avec un niveau spécifique
     * @param string $level Niveau du log (INFO, ERROR, DEBUG, WARNING)
     * @param string $category Catégorie (RECAPTCHA, EMAIL, etc.)
     * @param string $message Message à logger
     * @param array $context Données contextuelles optionnelles
     */
    public static function log($level, $category, $message, $context = []) {
        if (self::$logFile === null) {
            self::init();
        }
        
        $timestamp = date('Y-m-d H:i:s');
        $contextStr = !empty($context) ? ' | Context: ' . json_encode($context) : '';
        $logEntry = "[{$timestamp}] [{$level}] [{$category}] {$message}{$contextStr}" . PHP_EOL;
        
        // Écrire dans le fichier de log
        file_put_contents(self::$logFile, $logEntry, FILE_APPEND | LOCK_EX);
        
        // Afficher dans la console web (JavaScript) seulement si activé
        if (self::$consoleLogsEnabled) {
            self::logToConsole($level, $category, $message, $context);
        }
    }
    
    /**
     * Log spécifique pour ReCaptcha
     */
    public static function logRecaptcha($level, $message, $context = []) {
        self::log($level, 'RECAPTCHA', $message, $context);
    }
    
    /**
     * Log spécifique pour les emails
     */
    public static function logEmail($level, $message, $context = []) {
        self::log($level, 'EMAIL', $message, $context);
    }
    
    /**
     * Méthodes de convenance pour différents niveaux
     */
    public static function info($category, $message, $context = []) {
        self::log('INFO', $category, $message, $context);
    }
    
    public static function error($category, $message, $context = []) {
        self::log('ERROR', $category, $message, $context);
    }
    
    public static function debug($category, $message, $context = []) {
        self::log('DEBUG', $category, $message, $context);
    }
    
    public static function warning($category, $message, $context = []) {
        self::log('WARNING', $category, $message, $context);
    }
    
    /**
     * Affiche le log dans la console JavaScript du navigateur
     * Utilise un buffer pour éviter les problèmes d'en-têtes
     */
    private static function logToConsole($level, $category, $message, $context = []) {
        // Ne pas afficher dans la console si les en-têtes ont déjà été envoyés
        // ou si nous sommes dans un contexte AJAX/API
        if (headers_sent() || (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest')) {
            return;
        }
        
        $jsLevel = strtolower($level);
        if ($jsLevel === 'warning') $jsLevel = 'warn';
        
        $timestamp = date('Y-m-d H:i:s');
        $fullMessage = "[{$timestamp}] [{$level}] [{$category}] {$message}";
        
        // Stocker le script dans un buffer pour l'afficher plus tard
        if (!isset($_SESSION['logger_scripts'])) {
            $_SESSION['logger_scripts'] = [];
        }
        
        if (!empty($context)) {
            $_SESSION['logger_scripts'][] = "<script>console.{$jsLevel}('" . addslashes($fullMessage) . "', " . json_encode($context) . ");</script>";
        } else {
            $_SESSION['logger_scripts'][] = "<script>console.{$jsLevel}('" . addslashes($fullMessage) . "');</script>";
        }
    }
    
    /**
     * Récupère les dernières entrées du log
     */
    public static function getRecentLogs($lines = 50) {
        if (self::$logFile === null) {
            self::init();
        }
        
        if (!file_exists(self::$logFile)) {
            return [];
        }
        
        $file = file(self::$logFile);
        return array_slice($file, -$lines);
    }
    
    /**
     * Nettoie les anciens logs (garde seulement les X derniers jours)
     */
    public static function cleanOldLogs($daysToKeep = 7) {
        if (self::$logFile === null) {
            self::init();
        }
        
        if (!file_exists(self::$logFile)) {
            return;
        }
        
        $lines = file(self::$logFile);
        $cutoffDate = date('Y-m-d', strtotime("-{$daysToKeep} days"));
        $filteredLines = [];
        
        foreach ($lines as $line) {
            if (preg_match('/^\[(\d{4}-\d{2}-\d{2})/', $line, $matches)) {
                if ($matches[1] >= $cutoffDate) {
                    $filteredLines[] = $line;
                }
            }
        }
        
        file_put_contents(self::$logFile, implode('', $filteredLines));
    }
    
    /**
     * Affiche les scripts de console en buffer
     * À appeler dans le HTML après les en-têtes
     */
    public static function displayConsoleScripts() {
        if (isset($_SESSION['logger_scripts']) && !empty($_SESSION['logger_scripts'])) {
            foreach ($_SESSION['logger_scripts'] as $script) {
                echo $script . "\n";
            }
            // Vider le buffer après affichage
            $_SESSION['logger_scripts'] = [];
        }
    }
}