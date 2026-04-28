<?php
/**
 * SafeLedger Helper Functions
 * Reusable utility functions used across the application.
 */

require_once __DIR__ . '/db.php';

/**
 * Generate a unique account number in format: SL + 10 digits
 */
function generate_account_number() {
    $db = Database::getInstance()->getConnection();
    do {
        $number = 'SL' . str_pad(mt_rand(0, 9999999999), 10, '0', STR_PAD_LEFT);
        $stmt = $db->prepare("SELECT COUNT(*) FROM users WHERE account_number = ?");
        $stmt->execute([$number]);
    } while ($stmt->fetchColumn() > 0);

    return $number;
}

/**
 * Sanitize user input — prevents XSS
 */
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Format a number as Indian Rupee currency
 */
function format_currency($amount) {
    return '₹' . number_format((float)$amount, 2);
}

/**
 * Get time-based greeting
 */
function get_greeting() {
    $hour = (int)date('H');
    if ($hour < 12) return 'Good Morning';
    if ($hour < 17) return 'Good Afternoon';
    return 'Good Evening';
}

/**
 * Get dashboard statistics for a user
 */
function get_user_stats($account_number) {
    $db = Database::getInstance()->getConnection();

    // Total sent
    $stmt = $db->prepare("SELECT COALESCE(SUM(amount), 0) as total FROM transactions WHERE sender_account = ? AND transaction_type = 'transfer' AND status = 'success'");
    $stmt->execute([$account_number]);
    $total_sent = $stmt->fetchColumn();

    // Total received
    $stmt = $db->prepare("SELECT COALESCE(SUM(amount), 0) as total FROM transactions WHERE receiver_account = ? AND transaction_type = 'transfer' AND status = 'success'");
    $stmt->execute([$account_number]);
    $total_received = $stmt->fetchColumn();

    // Bills paid
    $stmt = $db->prepare("SELECT COALESCE(SUM(amount), 0) as total FROM transactions WHERE sender_account = ? AND transaction_type = 'bill_payment' AND status = 'success'");
    $stmt->execute([$account_number]);
    $bills_paid = $stmt->fetchColumn();

    // Recharges done
    $stmt = $db->prepare("SELECT COALESCE(SUM(amount), 0) as total FROM transactions WHERE sender_account = ? AND transaction_type = 'recharge' AND status = 'success'");
    $stmt->execute([$account_number]);
    $recharges_done = $stmt->fetchColumn();

    return [
        'total_sent'     => $total_sent,
        'total_received' => $total_received,
        'bills_paid'     => $bills_paid,
        'recharges_done' => $recharges_done
    ];
}

/**
 * Get recent transactions for a user (last N)
 */
function get_recent_transactions($account_number, $limit = 5) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare(
        "SELECT * FROM transactions 
         WHERE sender_account = ? OR receiver_account = ? 
         ORDER BY created_at DESC 
         LIMIT ?"
    );
    $stmt->execute([$account_number, $account_number, $limit]);
    return $stmt->fetchAll();
}

/**
 * Get monthly transaction data for chart (last 6 months)
 */
function get_monthly_chart_data($account_number) {
    $db = Database::getInstance()->getConnection();
    $months = [];
    $sent = [];
    $received = [];

    for ($i = 5; $i >= 0; $i--) {
        $date = date('Y-m', strtotime("-{$i} months"));
        $months[] = date('M Y', strtotime("-{$i} months"));

        $stmt = $db->prepare(
            "SELECT COALESCE(SUM(amount), 0) FROM transactions 
             WHERE sender_account = ? AND status = 'success'
             AND DATE_FORMAT(created_at, '%Y-%m') = ?"
        );
        $stmt->execute([$account_number, $date]);
        $sent[] = (float)$stmt->fetchColumn();

        $stmt = $db->prepare(
            "SELECT COALESCE(SUM(amount), 0) FROM transactions 
             WHERE receiver_account = ? AND status = 'success'
             AND DATE_FORMAT(created_at, '%Y-%m') = ?"
        );
        $stmt->execute([$account_number, $date]);
        $received[] = (float)$stmt->fetchColumn();
    }

    return ['months' => $months, 'sent' => $sent, 'received' => $received];
}

/**
 * Get user by account number
 */
function get_user_by_account($account_number) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT id, full_name, email, account_number FROM users WHERE account_number = ?");
    $stmt->execute([$account_number]);
    return $stmt->fetch();
}

/**
 * Get user by ID
 */
function get_user_by_id($user_id) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetch();
}
