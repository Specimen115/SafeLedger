<?php
require_once '../includes/auth_check.php';
require_once '../includes/db.php';

$user_id = $_SESSION['user_id'];
$account = $user['account_number'];

// Handle Report Download
if (isset($_GET['download']) && $_GET['download'] === '1') {
    $d_from = $_GET['from_date'] ?? '';
    $d_to = $_GET['to_date'] ?? '';
    
    // Execute python
    $script_path = escapeshellarg(__DIR__ . '/../python/report_generator.py');
    $arg_uid = escapeshellarg($user_id);
    $arg_from = escapeshellarg($d_from);
    $arg_to = escapeshellarg($d_to);
    
    // Command based on typical windows installation of python
    $cmd = "python $script_path $arg_uid $arg_from $arg_to 2>&1";
    exec($cmd, $output, $return_var);
    
    $filepath = $output[count($output)-1] ?? '';
    
    if ($return_var === 0 && file_exists($filepath)) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="'.basename($filepath).'"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filepath));
        readfile($filepath);
        exit;
    } else {
        $error_msg = "Could not generate report. Please ensure Python and reportlab/mysql-connector are installed.";
    }
}

// Filters
$type_filter = $_GET['type'] ?? 'All';
$from_date = $_GET['from_date'] ?? '';
$to_date = $_GET['to_date'] ?? '';
$search = $_GET['search'] ?? '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$query = "SELECT * FROM transactions WHERE (sender_account = :acc OR receiver_account = :acc)";
$params = [':acc' => $account];

if ($type_filter !== 'All') {
    $query .= " AND transaction_type = :type";
    $params[':type'] = strtolower($type_filter);
}
if (!empty($from_date)) {
    $query .= " AND DATE(created_at) >= :from";
    $params[':from'] = $from_date;
}
if (!empty($to_date)) {
    $query .= " AND DATE(created_at) <= :to";
    $params[':to'] = $to_date;
}
if (!empty($search)) {
    $query .= " AND description LIKE :srch";
    $params[':srch'] = "%$search%";
}

// Count total for pagination
$count_stmt = $pdo->prepare(str_replace("SELECT *", "SELECT COUNT(*)", $query));
$count_stmt->execute($params);
$total_records = $count_stmt->fetchColumn();
$total_pages = ceil($total_records / $limit);

$query .= " ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$transactions = $stmt->fetchAll();

$page_title = "Transactions | SafeLedger";
$custom_css = "dashboard.css";
include '../includes/header.php';
?>

<div class="dashboard-layout">
    <?php include '../includes/sidebar.php'; ?>
    <main class="main-content">
        <?php include '../includes/topbar.php'; ?>
        
        <?php if(!empty($error_msg)): ?>
            <div style="background:var(--color-error); padding:10px; border-radius:5px; margin-bottom:20px;">
                <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

        <div class="card mb-4" style="padding: 15px; margin-bottom:20px;">
            <form method="GET" style="display:flex; gap:15px; flex-wrap:wrap; align-items:flex-end;">
                <div>
                    <label class="form-label" style="margin-bottom:5px;">Type</label>
                    <select name="type" class="form-control" style="width:150px; padding:10px;">
                        <option <?php echo $type_filter=='All'?'selected':''; ?>>All</option>
                        <option value="transfer" <?php echo $type_filter=='transfer'?'selected':''; ?>>Transfer</option>
                        <option value="bill_payment" <?php echo $type_filter=='bill_payment'?'selected':''; ?>>Bill</option>
                        <option value="recharge" <?php echo $type_filter=='recharge'?'selected':''; ?>>Recharge</option>
                    </select>
                </div>
                <div>
                    <label class="form-label" style="margin-bottom:5px;">From Date</label>
                    <input type="date" name="from_date" class="form-control" style="width:150px; padding:10px;" value="<?php echo htmlspecialchars($from_date); ?>">
                </div>
                <div>
                    <label class="form-label" style="margin-bottom:5px;">To Date</label>
                    <input type="date" name="to_date" class="form-control" style="width:150px; padding:10px;" value="<?php echo htmlspecialchars($to_date); ?>">
                </div>
                <div style="flex:1;">
                    <label class="form-label" style="margin-bottom:5px;">Search</label>
                    <input type="text" name="search" class="form-control" style="padding:10px;" placeholder="Search description..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div>
                    <button type="submit" class="btn btn-primary" style="padding:10px 20px;">Filter</button>
                </div>
                <div>
                    <button type="submit" name="download" value="1" class="btn btn-outline" style="padding:10px 20px;">Download PDF</button>
                </div>
            </form>
        </div>

        <div class="card">
            <h3 class="mb-3">Transaction History</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($transactions as $t): 
                        $is_debit = ($t['sender_account'] === $account);
                        $color = $is_debit ? 'text-gold' : 'text-emerald';
                        $sign = $is_debit ? '-' : '+';
                    ?>
                    <tr>
                        <td class="text-secondary"><?php echo date('d M Y, H:i', strtotime($t['created_at'])); ?></td>
                        <td><?php echo htmlspecialchars($t['description']); ?></td>
                        <td style="text-transform:capitalize;"><?php echo str_replace('_', ' ', $t['transaction_type']); ?></td>
                        <td class="amount-font <?php echo $color; ?>"><?php echo $sign; ?>₹<?php echo number_format($t['amount'], 2); ?></td>
                        <td><span class="badge <?php echo strtolower($t['status']); ?>"><?php echo $t['status']; ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($transactions)): ?>
                        <tr><td colspan="5" class="text-center text-muted">No transactions found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <?php if($total_pages > 1): ?>
            <div style="display:flex; justify-content:center; gap:10px; margin-top:20px;">
                <?php for($i=1; $i<=$total_pages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>&type=<?php echo urlencode($type_filter); ?>&from_date=<?php echo urlencode($from_date); ?>&to_date=<?php echo urlencode($to_date); ?>&search=<?php echo urlencode($search); ?>" 
                       class="btn <?php echo $page==$i ? 'btn-primary' : 'btn-outline'; ?>" style="padding:5px 12px; font-size:14px; min-width:unset;">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
            </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php include '../includes/footer.php'; ?>
