<?php
define('DB_HOST','localhost');
define('DB_NAME','library_db');
define('DB_USER','root');
define('DB_PASS','');

if (session_status() === PHP_SESSION_NONE) session_start();

function esc($str) {
    return htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    die("Database connection failed: " . esc($e->getMessage()) . "<br>Run <a href='install.php'>install.php</a> to create the DB and tables.");
}
?>