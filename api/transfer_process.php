<?php
session_start();
require_once '../includes/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit;
}

$user_id = $_SESSION['user_id'];
$receiver = trim($_POST['receiver_account'] ?? '');
$amount = floatval($_POST['amount'] ?? 0);
$desc = trim($_POST['description'] ?? 'Fund Transfer');
$pin = $_POST['pin'] ?? '';

// Fetch user data including PIN
$stmt = $pdo->prepare("SELECT account_number, account_balance, transaction_pin FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$sender = $stmt->fetch();

if ($pin !== $sender['transaction_pin']) {
    echo json_encode(['success' => false, 'message' => 'Invalid transaction PIN.']); exit;
}

if ($amount <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid amount.']); exit;
}

try {
    $pdo->beginTransaction();

    if ($sender['account_balance'] < $amount) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Insufficient balance.']); exit;
    }

    $stmt = $pdo->prepare("SELECT account_balance FROM users WHERE account_number = ? FOR UPDATE");
    $stmt->execute([$receiver]);
    if (!$stmt->fetch()) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Receiver not found.']); exit;
    }

    // Deduct
    $stmt = $pdo->prepare("UPDATE users SET account_balance = account_balance - ? WHERE id = ?");
    $stmt->execute([$amount, $user_id]);

    // Add
    $stmt = $pdo->prepare("UPDATE users SET account_balance = account_balance + ? WHERE account_number = ?");
    $stmt->execute([$amount, $receiver]);

    // Insert transaction
    $stmt = $pdo->prepare("INSERT INTO transactions (sender_account, receiver_account, amount, transaction_type, description, status) VALUES (?, ?, ?, 'transfer', ?, 'success')");
    $stmt->execute([$sender['account_number'], $receiver, $amount, $desc]);

    $pdo->commit();
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Database error.']);
}
