<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $sql = file_get_contents('database.sql');
    $pdo->exec($sql);
    echo 'Database imported successfully!';
} catch (PDOException $e) {
    die("Database import failed: " . $e->getMessage());
}
?>
