<?php
$page_title = "Log in | SafeLedger";
$custom_css = "auth.css";
include '../includes/header.php';
?>

<div class="auth-bg"></div>

<div class="auth-card">
    <div class="auth-header">
        <a href="index.php" class="logo">Safe<span class="gradient-text-emerald">Ledger</span></a>
        <p>Welcome back! Please enter your details.</p>
    </div>

    <form id="login-form">
        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required placeholder="name@example.com">
        </div>
        <div class="form-group">
            <label class="form-label" style="display:flex; justify-content:space-between;">
                Password 
                <a href="#" class="text-emerald" style="font-size:12px; text-decoration:none;">Forgot Password?</a>
            </label>
            <div class="password-wrapper">
                <input type="password" name="password" class="form-control" required placeholder="Enter password">
                <button type="button" class="password-toggle"><i data-lucide="eye"></i></button>
            </div>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Login <i data-lucide="arrow-right"></i></button>
    </form>

    <div class="auth-footer">
        Don't have an account? <a href="register.php">Sign up</a>
    </div>
</div>

<style>
@keyframes spin { 100% { transform: rotate(360deg); } }
</style>

<script src="/safeledger/assets/js/auth.js"></script>

<?php include '../includes/footer.php'; ?>
