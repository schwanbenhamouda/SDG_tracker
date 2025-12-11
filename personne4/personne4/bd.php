<?php
class bd {
    private static ?PDO $instance = null;// Instance unique de PDO
    private const DB_HOST = 'localhost';
    private const   DB_NAME = 'sdg_tracker';
    private const DB_USER = 'root';
    private const  DB_PASS = '';
    //public $conn;
    private function __construct(){
        // Empêche la création directe d'un objet Database
    }

    public static function getConnection() {
        if(self::$instance === null){
            try{
                self::$instance = new PDO( 
                    // DSN : Data Source Name
                    'mysql:host=localhost;dbname=sdg_tracker;charset=utf8',
                    'root',
                    '',
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_PERSISTENT => true
                    ]
                );        
            }catch (PDOException $e){
                die('Erreur de connexion : ' . $e->getMessage());
            }
        }
        return self::$instance; 
    }
}