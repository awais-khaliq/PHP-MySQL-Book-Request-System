<?php
// =============================================
// Database Connection - PDO
// Awais bin Abdul Khaliq | 22P-9384 | Sec A
// =============================================

$host = 'localhost';
$dbname = 'book_request_system';
$db_user = 'root';
$db_pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $db_user, $db_pass);
    // set error mode to exceptions
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed. Please check your settings.");
}
?>
