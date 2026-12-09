<?php
// Singleton : une seule connexion PDO pour tous les modèles pendant la requête.
class Database {
    private static $pdo = null;
    private function __construct() {} // Empêche new Database().
    public static function getConnection(): PDO {
        if (self::$pdo === null) {
            // Le terminal peut préciser une connexion locale. Sinon, on utilise Config.php.
            $dsn = getenv('TECHSHOP_DSN') ?: Config::DSN;
            $utilisateur = getenv('TECHSHOP_DB_USER') ?: Config::USER;
            $motDePasse = getenv('TECHSHOP_DB_PASSWORD');
            if ($motDePasse === false) $motDePasse = Config::PASSWORD;
            self::$pdo = new PDO($dsn, $utilisateur, $motDePasse, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);
        }
        return self::$pdo;
    }
}
