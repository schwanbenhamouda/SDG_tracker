<?php
class bd {
    private static ?PDO $instance = null; // Instance unique de PDO
    private const DB_HOST = 'localhost';
    private const DB_NAME = 'sdg_tracker';
    private const DB_USER = 'root';
    private const DB_PASS = '';

    private function __construct() {
        // Empêche la création directe d'un objet Database
    }

    public static function getConnection(): PDO {
        if (self::$instance === null) {
            try {
                self::$instance = new PDO(
                    'mysql:host=' . self::DB_HOST . ';dbname=' . self::DB_NAME . ';charset=utf8',
                    self::DB_USER,
                    self::DB_PASS,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_PERSISTENT => true // optionnel : connexion persistante
                    ]
                );
            } catch (PDOException $e) {
                die('Erreur de connexion : ' . $e->getMessage());
            }
        }
        return self::$instance;
    }
}

