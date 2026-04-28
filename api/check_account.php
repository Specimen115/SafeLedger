<?php
session_start();
require_once '../includes/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit;
}

$account = $_GET['account'] ?? '';
$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT account_number FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$current_account = $stmt->fetchColumn();

if ($account === $current_account) {
    echo json_encode(['success' => false, 'message' => 'Cannot transfer to your own account.']); exit;
}

$stmt = $pdo->prepare("SELECT full_name FROM users WHERE account_number = ?");
$stmt->execute([$account]);
$name = $stmt->fetchColumn();

if ($name) {
    echo json_encode(['success' => true, 'name' => $name]);
} else {
    echo json_encode(['success' => false, 'message' => 'Account not found.']);
}
