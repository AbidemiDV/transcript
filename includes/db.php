<?php
// Database connection using PDO
// Adjust the DSN, username, and password to match your environment

$host     = 'localhost';
$dbname   = 'transcript_system_new'; // <-- update to your new database name
$charset  = 'utf8mb4';
$user     = 'root';
$password = '';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $password, $options);
} catch (PDOException $e) {
    // In production, you might log this instead of echoing
    echo 'Database connection failed: ' . htmlspecialchars($e->getMessage());
    exit;
}
