<?php
require_once '../includes/auth_check.php';
require_once '../includes/db.php';

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $name = trim($_POST['full_name']);
        $phone = trim($_POST['phone']);
        if (!empty($name) && !empty($phone)) {
            $stmt = $pdo->prepare("UPDATE users SET full_name = ?, phone = ? WHERE id = ?");
            if ($stmt->execute([$name, $phone, $user_id])) {
                $success = "Profile updated successfully.";
            } else {
                $error = "Failed to update profile.";
            }
        } else {
            $error = "All fields are required.";
        }
    } elseif (isset($_POST['change_password'])) {
        $current = $_POST['current_password'];
        $new = $_POST['new_password'];
        $confirm = $_POST['confirm_password'];

        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $hash = $stmt->fetchColumn();

        if (password_verify($current, $hash)) {
            if ($new === $confirm) {
                if (strlen($new) >= 6) {
                    $new_hash = password_hash($new, PASSWORD_BCRYPT);
                    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $stmt->execute([$new_hash, $user_id]);
                    $success = "Password changed successfully.";
                } else {
                    $error = "New password must be at least 6 characters.";
                }
            } else {
                 $error = "Passwords do not match.";
            }
        } else {
            $error = "Current password is incorrect.";
        }
    }
}

$user_id = $_SESSION['user_id'];
$initials = substr(explode(' ', $user['full_name'])[0], 0, 1) . substr(explode(' ', $user['full_name'])[1] ?? '', 0, 1);

$page_title = "Profile | SafeLedger";
$custom_css = "dashboard.css";
include '../includes/header.php';
?>

<div class="dashboard-layout">
    <?php include '../includes/sidebar.php'; ?>
    <main class="main-content">
        <?php include '../includes/topbar.php'; ?>

        <div class="grid-2">
            <!-- Profile Info -->
            <div class="card">
                <div style="display:flex; align-items:center; gap:20px; margin-bottom:30px;">
                    <div style="width:80px;height:80px;border-radius:50%;background:var(--accent-gradient);display:flex;align-items:center;justify-content:center;font-size:32px;font-weight:700;color:#000;font-family:var(--font-heading);">
                        <?php echo strtoupper(empty($initials) ? substr($user['full_name'],0,2) : $initials); ?>
                    </div>
                    <div>
                        <h2 style="margin:0;"><?php echo htmlspecialchars($user['full_name']); ?></h2>
                        <div class="text-secondary font-mono">A/C: <?php echo $user['account_number']; ?></div>
                    </div>
                </div>

                <form method="POST" id="profile-form">
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($user['full_name']); ?>" readonly id="inp_name">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email (Not editable)</label>
                        <input type="email" class="form-control text-muted" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" readonly id="inp_phone">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Member Since</label>
                        <input type="text" class="form-control text-muted" value="<?php echo date('d M Y', strtotime($user['created_at'])); ?>" readonly>
                    </div>
                    <div style="display:flex; gap:10px;">
                        <button type="button" class="btn btn-outline" id="btn-edit-profile" style="flex:1;">Edit Profile</button>
                        <button type="submit" name="update_profile" class="btn btn-primary" id="btn-save-profile" style="flex:1; display:none;">Save Changes</button>
                    </div>
                </form>
            </div>

            <!-- Security Section -->
            <div class="card" style="align-self: flex-start;">
                <h3 class="mb-4">Change Password</h3>
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">New Password</label>
                        <input type="password" name="new_password" class="form-control" required minlength="6">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                    <button type="submit" name="change_password" class="btn btn-primary" style="width:100%;">Update Password</button>
                </form>
            </div>
        </div>

    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    <?php if($success): ?> showToast(`<?php echo $success; ?>`, 'success'); <?php endif; ?>
    <?php if($error): ?> showToast(`<?php echo $error; ?>`, 'error'); <?php endif; ?>

    document.getElementById('btn-edit-profile').addEventListener('click', () => {
        document.getElementById('inp_name').removeAttribute('readonly');
        document.getElementById('inp_phone').removeAttribute('readonly');
        document.getElementById('inp_name').focus();
        document.getElementById('btn-edit-profile').style.display = 'none';
        document.getElementById('btn-save-profile').style.display = 'block';
    });
});
</script>

<?php include '../includes/footer.php'; ?>
