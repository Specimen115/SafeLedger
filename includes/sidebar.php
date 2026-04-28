<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <a href="dashboard.php" class="sidebar-logo">Safe<span class="gradient-text-emerald">Ledger</span></a>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="nav-item <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>"><i data-lucide="layout-dashboard"></i> Dashboard</a>
        <a href="transfer.php" class="nav-item <?php echo $current_page == 'transfer.php' ? 'active' : ''; ?>"><i data-lucide="send"></i> Transfer Fund</a>
        <a href="bills.php" class="nav-item <?php echo $current_page == 'bills.php' ? 'active' : ''; ?>"><i data-lucide="file-text"></i> Pay Bills</a>
        <a href="recharge.php" class="nav-item <?php echo $current_page == 'recharge.php' ? 'active' : ''; ?>"><i data-lucide="smartphone-charging"></i> Recharge</a>
        <a href="transactions.php" class="nav-item <?php echo $current_page == 'transactions.php' ? 'active' : ''; ?>"><i data-lucide="history"></i> Transactions</a>
        <a href="profile.php" class="nav-item <?php echo $current_page == 'profile.php' ? 'active' : ''; ?>"><i data-lucide="user"></i> Profile</a>
        <div style="flex-grow:1;"></div>
        <a href="../api/logout.php" class="nav-item" style="color: var(--color-error);"><i data-lucide="log-out"></i> Logout</a>
    </nav>
</aside>
