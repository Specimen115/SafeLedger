<?php
$page_title = "Create Account | SafeLedger";
$custom_css = "auth.css";
include '../includes/header.php';
?>

<div class="auth-bg"></div>

<div class="auth-card" style="max-width: 500px;">
    <div class="auth-header">
        <a href="index.php" class="logo">Safe<span class="gradient-text-emerald">Ledger</span></a>
        <p>Start your secure banking journey today.</p>
    </div>

    <form id="register-form">
        <div class="form-group">
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-control" required placeholder="e.g. John Doe">
        </div>
        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required placeholder="name@example.com">
        </div>
        <div class="form-group">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" required placeholder="Enter your phone number">
        </div>
        <div class="form-group">
            <label class="form-label">Password</label>
            <div class="password-wrapper">
                <input type="password" name="password" id="reg-password" class="form-control" required placeholder="Create a password">
                <button type="button" class="password-toggle"><i data-lucide="eye"></i></button>
            </div>
            <div class="password-strength">
                <div class="strength-bar" id="strength-bar"></div>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Confirm Password</label>
            <div class="password-wrapper">
                <input type="password" id="reg-confirm" class="form-control" required placeholder="Confirm your password">
            </div>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Register <i data-lucide="arrow-right"></i></button>
    </form>

    <div class="auth-footer">
        Already have an account? <a href="login.php">Log in</a>
    </div>
</div>

<style>
@keyframes spin { 100% { transform: rotate(360deg); } }
</style>

<script src="/safeledger/assets/js/auth.js"></script>

<?php include '../includes/footer.php'; ?>
