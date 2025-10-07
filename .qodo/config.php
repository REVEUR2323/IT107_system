<?php
// config.php

// Define Database Credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'agri_marketplace_ecommerce');
define('DB_USER', 'root');
define('DB_PASS', '');

/**
 * Creates and returns the PDO database connection object.
 * @return PDO The active PDO connection.
 */
function get_pdo_connection() {
    $host = 'localhost';
    $db   = 'agri_marketplace_Ecommerce'; // <-- Replace with your actual DB name
    $user = 'root';               // <-- Replace with your DB username
    $pass = '';                   // <-- Replace with your DB password
    $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    try {
        return new PDO($dsn, $user, $pass, $options);
    } catch (\PDOException $e) {
        throw new \PDOException($e->getMessage(), (int)$e->getCode());
    }
}
?>