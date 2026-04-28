<?php
/**
 * Generate Report API
 * Calls Python script to generate PDF report, returns download URL.
 */
header('Content-Type: application/json');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/functions.php';

$user_id = $_SESSION['user_id'];
$account_number = $_SESSION['account_number'];
$from_date = sanitize($_GET['from_date'] ?? date('Y-m-01'));
$to_date = sanitize($_GET['to_date'] ?? date('Y-m-d'));

// Validate dates
if (empty($from_date)) $from_date = date('Y-m-01');
if (empty($to_date)) $to_date = date('Y-m-d');

// Ensure reports directory exists
$reports_dir = __DIR__ . '/../reports';
if (!is_dir($reports_dir)) {
    mkdir($reports_dir, 0755, true);
}

// Path to Python script
$python_script = realpath(__DIR__ . '/../python/report_generator.py');
$python_cmd = 'python'; // Change to 'python3' on Linux

// Escape arguments
$escaped_user_id = escapeshellarg($user_id);
$escaped_from = escapeshellarg($from_date);
$escaped_to = escapeshellarg($to_date);
$escaped_account = escapeshellarg($account_number);
$escaped_script = escapeshellarg($python_script);
$escaped_reports_dir = escapeshellarg(realpath($reports_dir));

// Execute Python script
$command = "{$python_cmd} {$escaped_script} {$escaped_user_id} {$escaped_from} {$escaped_to} {$escaped_account} {$escaped_reports_dir} 2>&1";
$output = [];
$return_code = 0;
exec($command, $output, $return_code);

if ($return_code === 0 && !empty($output)) {
    $filename = trim(end($output));
    $file_url = "../reports/{$filename}";

    if (file_exists($reports_dir . '/' . $filename)) {
        echo json_encode([
            'success' => true,
            'file_url' => $file_url,
            'message' => 'Report generated successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Report file was not created. Output: ' . implode(' ', $output)
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Report generation failed. Make sure Python and required packages are installed. Error: ' . implode(' ', $output)
    ]);
}
