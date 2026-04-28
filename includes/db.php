<?php
$host = '127.0.0.1';
$db = 'safeledger';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    if (strpos($_SERVER['REQUEST_URI'] ?? '', '/api/') !== false) {
        header('Content-Type: application/json');
        die(json_encode(['success' => false, 'message' => 'Database connection failed. Please ensure MySQL is running and database is imported!']));
    } else {
        die("Database connection failed: " . $e->getMessage() . "<br><br>Please make sure MySQL is running in XAMPP and the database is imported.");
    }
}
?>
