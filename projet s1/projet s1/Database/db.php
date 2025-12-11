<?php
// Database config for WAMP
$host = "localhost";
$db   = "sdg_tracker";
$user = "root";
$pass = ""; // Empty password is correct for WAMP default

// Try connection with better error handling
try {
    // Add port explicitly for WAMP
    $pdo = new PDO("mysql:host=$host;port=3306;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // More detailed error for debugging
    die("DB Connection failed: " . $e->getMessage() . "<br>Code: " . $e->getCode());
}
?>