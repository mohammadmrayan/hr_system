<?php
$DB_HOST = getenv('DB_HOST') ?: 'localhost';
$DB_NAME = getenv('DB_NAME') ?: 'hr_system';
$DB_USER = getenv('DB_USER') ?: 'root';
$DB_PASS = getenv('DB_PASS') ?: '';
try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) { die("Database connection failed: " . $e->getMessage()); }
if (session_status() === PHP_SESSION_NONE) { session_start(); }
function require_login() {
    if (!isset($_SESSION['user'])) {
        header("Location: /hr_system/auth/login.php");
        exit;
    }
}
date_default_timezone_set('Asia/Amman');

function is_logged_in() { return isset($_SESSION['user']); }
?>