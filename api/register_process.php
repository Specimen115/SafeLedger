<?php
session_start();
require_once '../includes/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($fullName) || empty($email) || empty($phone) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all fields.']);
        exit;
    }

    // Check if email exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Email already registered.']);
        exit;
    }

    // Default balance and pin
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    $accountNumber = 'SL' . rand(10000000, 99999999);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, phone, account_number) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$fullName, $email, $hashedPassword, $phone, $accountNumber]);
        
        $userId = $pdo->lastInsertId();
        
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
        
        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error.']);
    }
}
