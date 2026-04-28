<?php
require_once '../includes/auth_check.php';
require_once '../includes/db.php';

$page_title = "Dashboard | SafeLedger";
$custom_css = "dashboard.css";
include '../includes/header.php';

$user_id = $_SESSION['user_id'];
$account = $user['account_number'];

// Stats calculations (simplified)
$stmt = $pdo->prepare("SELECT SUM(amount) as s FROM transactions WHERE sender_account = ?");
$stmt->execute([$account]);
$total_sent = $stmt->fetchColumn() ?: 0;

$stmt = $pdo->prepare("SELECT SUM(amount) as r FROM transactions WHERE receiver_account = ?");
$stmt->execute([$account]);
$total_received = $stmt->fetchColumn() ?: 0;

$stmt = $pdo->prepare("SELECT COUNT(*) as c FROM transactions WHERE sender_account = ? AND transaction_type = 'bill_payment'");
$stmt->execute([$account]);
$bills_paid = $stmt->fetchColumn() ?: 0;

$stmt = $pdo->prepare("SELECT COUNT(*) as c FROM transactions WHERE sender_account = ? AND transaction_type = 'recharge'");
$stmt->execute([$account]);
$recharges_done = $stmt->fetchColumn() ?: 0;

// Chart data
$months = []; $chart_data = [];
for ($i=5; $i>=0; $i--) {
    $m = date('Y-m', strtotime("-$i months"));
    $months[] = date('M', strtotime("-$i months"));
    
    $stmt = $pdo->prepare("SELECT SUM(amount) FROM transactions WHERE sender_account = ? AND DATE_FORMAT(created_at, '%Y-%m') = ?");
    $stmt->execute([$account, $m]);
    $chart_data[] = $stmt->fetchColumn() ?: 0;
}

// Recent transactions
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE sender_account = ? OR receiver_account = ? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$account, $account]);
$recent = $stmt->fetchAll();
?>

<div class="dashboard-layout">
    <?php include '../includes/sidebar.php'; ?>

    <main class="main-content">
        <?php include '../includes/topbar.php'; ?>

        <div class="grid-2">
            <!-- Balance Card -->
            <div class="card balance-card">
                <div class="text-secondary text-sm">Main Account</div>
                <div class="font-mono text-muted mt-1"><?php echo htmlspecialchars($account); ?></div>
                <div class="balance-amount amount-font count-up" data-value="<?php echo $user['account_balance']; ?>" data-prefix="₹">0</div>
                <a href="transfer.php" class="btn btn-outline" style="border-color: rgba(255,255,255,0.2); color:#fff;">
                    <i data-lucide="zap"></i> Quick Transfer
                </a>
            </div>

            <!-- Chart Card -->
            <div class="card">
                <h3 class="mb-3 font-weight-600" style="font-size:16px;">Spending Overview</h3>
                <canvas id="spendingChart" height="100"></canvas>
            </div>
        </div>

        <div class="grid-4 hide-on-load" style="opacity:0; transition: opacity 0.5s;">
            <div class="card stat-card">
                <div class="text-secondary mb-2"><i data-lucide="arrow-up-right" class="text-error" style="width:16px;"></i> Total Sent</div>
                <div class="amount-font count-up text-primary" style="font-size:24px;" data-prefix="₹" data-value="<?php echo $total_sent; ?>">0</div>
            </div>
            <div class="card stat-card">
                <div class="text-secondary mb-2"><i data-lucide="arrow-down-left" class="text-success" style="width:16px;"></i> Total Received</div>
                <div class="amount-font count-up text-primary" style="font-size:24px;" data-prefix="₹" data-value="<?php echo $total_received; ?>">0</div>
            </div>
            <div class="card stat-card">
                <div class="text-secondary mb-2"><i data-lucide="file-text" class="text-gold" style="width:16px;"></i> Bills Paid</div>
                <div class="amount-font count-up text-primary" style="font-size:24px;" data-value="<?php echo $bills_paid; ?>">0</div>
            </div>
            <div class="card stat-card">
                <div class="text-secondary mb-2"><i data-lucide="smartphone" class="text-emerald" style="width:16px;"></i> Recharges</div>
                <div class="amount-font count-up text-primary" style="font-size:24px;" data-value="<?php echo $recharges_done; ?>">0</div>
            </div>
        </div>

        <div class="grid-2">
            <!-- Recent Transactions Table -->
            <div class="card">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                    <h3 class="font-weight-600" style="font-size:18px;">Recent Transactions</h3>
                    <a href="transactions.php" class="text-emerald" style="text-decoration:none; font-size:14px;">View All</a>
                </div>
                <div style="overflow-x:auto;">
                    <table class="data-table">
                        <tbody>
                            <?php foreach($recent as $t): 
                                $is_debit = ($t['sender_account'] === $account);
                                $color_class = $is_debit ? 'text-gold' : 'text-emerald';
                                $sign = $is_debit ? '-' : '+';
                                $icon = $is_debit ? 'arrow-up-right' : 'arrow-down-left';
                            ?>
                            <tr>
                                <td>
                                    <div style="display:flex; align-items:center; gap:15px;">
                                        <div style="width:40px;height:40px;border-radius:10px;background:var(--bg-secondary);display:flex;align-items:center;justify-content:center;">
                                            <i data-lucide="<?php echo $icon; ?>" class="<?php echo $color_class; ?>"></i>
                                        </div>
                                        <div>
                                            <div class="text-primary"><?php echo htmlspecialchars($t['description'] ?: ucfirst($t['transaction_type'])); ?></div>
                                            <div class="text-secondary" style="font-size:12px;"><?php echo date('M d, Y', strtotime($t['created_at'])); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-right">
                                    <div class="amount-font <?php echo $color_class; ?>"><?php echo $sign; ?>₹<?php echo number_format($t['amount'], 2); ?></div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($recent)): ?>
                            <tr><td colspan="2" class="text-center text-muted">No transactions yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid-2" style="gap:20px; align-content:start;">
                <a href="transfer.php" class="card quick-action-btn">
                    <div class="icon"><i data-lucide="send"></i></div>
                    Send Money
                </a>
                <a href="bills.php" class="card quick-action-btn">
                    <div class="icon"><i data-lucide="file-text"></i></div>
                    Pay Bills
                </a>
                <a href="recharge.php" class="card quick-action-btn">
                    <div class="icon"><i data-lucide="smartphone"></i></div>
                    Recharge
                </a>
                <a href="profile.php" class="card quick-action-btn">
                    <div class="icon"><i data-lucide="settings"></i></div>
                    Settings
                </a>
            </div>
        </div>

    </main>
</div>

<script src="/safeledger/assets/js/dashboard.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Chart
    const ctx = document.getElementById('spendingChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($months); ?>,
            datasets: [{
                label: 'Spending (₹)',
                data: <?php echo json_encode($chart_data); ?>,
                borderColor: '#00C896',
                backgroundColor: 'rgba(0, 200, 150, 0.1)',
                borderWidth: 2,
                pointBackgroundColor: '#141C24',
                pointBorderColor: '#00C896',
                pointBorderWidth: 2,
                pointRadius: 4,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#94A3B8' } },
                x: { grid: { display: false }, ticks: { color: '#94A3B8' } }
            }
        }
    });
});
</script>

<?php include '../includes/footer.php'; ?>
