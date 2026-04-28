<?php
session_start();
require_once '../includes/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit;
}

$user_id = $_SESSION['user_id'];
$mobile = $_POST['mobile'] ?? '';
$operator = $_POST['operator'] ?? '';
$amount = floatval($_POST['amount'] ?? 0);
$pin = $_POST['pin'] ?? '';

$stmt = $pdo->prepare("SELECT account_number, account_balance, transaction_pin FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($pin !== $user['transaction_pin']) {
    echo json_encode(['success' => false, 'message' => 'Invalid PIN.']); exit;
}

if ($amount <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid amount.']); exit;
}

try {
    $pdo->beginTransaction();

    if ($user['account_balance'] < $amount) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Insufficient balance.']); exit;
    }

    $stmt = $pdo->prepare("UPDATE users SET account_balance = account_balance - ? WHERE id = ?");
    $stmt->execute([$amount, $user_id]);

    $stmt = $pdo->prepare("INSERT INTO recharges (user_id, mobile_number, operator, plan_description, amount) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $mobile, $operator, "Prepaid Plan", $amount]);

    $desc = "Recharge - $operator ($mobile)";
    $stmt = $pdo->prepare("INSERT INTO transactions (sender_account, receiver_account, amount, transaction_type, description, status) VALUES (?, 'Recharge', ?, 'recharge', ?, 'success')");
    $stmt->execute([$user['account_number'], $amount, $desc]);

    $pdo->commit();
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Database error.']);
}
