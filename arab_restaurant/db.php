<?php
// arab_restaurant/db.php
$DB_HOST = '127.0.0.1';   // or 'localhost'
$DB_PORT = 3307;         // XAMPP MySQL port
$DB_NAME = 'speedymeals';
$DB_USER = 'root';        // XAMPP default
$DB_PASS = '';            // XAMPP default: empty string

try {
    $dbh = new PDO(
        "mysql:host=$DB_HOST;port=$DB_PORT;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    // in production you would log this
    die('Database connection failed: ' . $e->getMessage());
}
