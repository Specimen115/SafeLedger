<?php
require_once '../includes/auth_check.php';
require_once '../includes/db.php';

$page_title = "Fund Transfer | SafeLedger";
$custom_css = "dashboard.css";
include '../includes/header.php';

$user_id = $_SESSION['user_id'];
$balance = $user['account_balance'];
?>

<div class="dashboard-layout">
    <?php include '../includes/sidebar.php'; ?>

    <main class="main-content">
        <?php include '../includes/topbar.php'; ?>

        <div class="grid-2">
            <div class="card">
                <h3 class="mb-4">Transfer Funds</h3>
                <form id="transfer-form">
                    <div class="form-group">
                        <label class="form-label">Receiver Account Number</label>
                        <input type="text" name="receiver_account" id="receiver_account" class="form-control amount-font" required placeholder="e.g. SL10000002" autocomplete="off">
                        <div id="receiver-name" class="text-emerald" style="font-size: 13px; margin-top: 5px; opacity: 0; transition: opacity 0.3s;"></div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Amount (₹)</label>
                        <input type="number" name="amount" id="transfer_amount" class="form-control amount-font" required min="1" max="<?php echo $balance; ?>" placeholder="0.00">
                        <div class="text-secondary" style="font-size: 12px; margin-top: 5px;">Available balance: ₹<span class="amount-font"><?php echo number_format($balance, 2); ?></span></div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Description (Optional)</label>
                        <input type="text" name="description" id="transfer_desc" class="form-control" placeholder="What is this for?">
                    </div>
                    <button type="button" class="btn btn-primary" id="btn-init-transfer" style="width:100%;">Proceed</button>
                </form>
            </div>
            <div>
                <!-- Transfer info illustration or extra text -->
                <div class="card" style="background: rgba(0,200,150,0.05); border-color: rgba(0,200,150,0.2);">
                    <h4><i data-lucide="zap" class="text-emerald"></i> Instant Processing</h4>
                    <p class="text-secondary mt-2">Transfers to SafeLedger accounts are processed instantly with zero fees. Double check the receiver's name before confirming your transaction.</p>
                </div>
            </div>
        </div>

    </main>
</div>

<!-- PIN Confirmation Modal -->
<div class="modal-overlay" id="pin-modal">
    <div class="modal-content card" style="background: var(--bg-primary);">
        <h3 class="text-center mb-3">Confirm Transfer</h3>
        <div style="background: var(--bg-secondary); padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                <span class="text-secondary">To:</span>
                <strong id="confirm-name">--</strong>
            </div>
            <div style="display:flex; justify-content:space-between;">
                <span class="text-secondary">Amount:</span>
                <strong class="amount-font text-emerald" id="confirm-amount">₹0.00</strong>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label text-center">Enter 4-Digit PIN (Demo: 1234)</label>
            <input type="password" id="transfer_pin" class="form-control text-center amount-font" maxlength="4" placeholder="••••" style="letter-spacing: 10px; font-size:24px;">
        </div>
        <div style="display:flex; gap:10px;">
            <button class="btn btn-outline" style="flex:1;" onclick="closeModal('pin-modal')">Cancel</button>
            <button class="btn btn-primary" style="flex:1;" id="btn-confirm-transfer">Confirm</button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const receiverInp = document.getElementById('receiver_account');
    const nameEl = document.getElementById('receiver-name');
    let timeout = null;

    receiverInp.addEventListener('input', () => {
        clearTimeout(timeout);
        nameEl.style.opacity = '0';
        const val = receiverInp.value.trim();
        if(val.length > 5) {
            timeout = setTimeout(async () => {
                try {
                    const res = await fetch(`../api/check_account.php?account=${val}`);
                    const data = await res.json();
                    if(data.success) {
                        nameEl.innerHTML = `<i data-lucide="check-circle" style="width:14px; height:14px;"></i> Valid Account: ${data.name}`;
                        nameEl.style.color = 'var(--color-success)';
                    } else {
                        nameEl.innerHTML = `<i data-lucide="x-circle" style="width:14px; height:14px;"></i> ${data.message}`;
                        nameEl.style.color = 'var(--color-error)';
                    }
                    lucide.createIcons();
                    nameEl.style.opacity = '1';
                } catch(e) {}
            }, 500);
        }
    });

    document.getElementById('btn-init-transfer').addEventListener('click', () => {
        if(!document.getElementById('transfer-form').checkValidity()) {
            document.getElementById('transfer-form').reportValidity();
            return;
        }
        document.getElementById('confirm-name').innerText = nameEl.innerText.replace('Valid Account: ', '').replace('Account not found.', 'Unknown');
        document.getElementById('confirm-amount').innerText = '₹' + parseFloat(document.getElementById('transfer_amount').value).toLocaleString('en-IN', {minimumFractionDigits: 2});
        document.getElementById('transfer_pin').value = '';
        openModal('pin-modal');
    });

    document.getElementById('btn-confirm-transfer').addEventListener('click', async () => {
        const btn = document.getElementById('btn-confirm-transfer');
        const pin = document.getElementById('transfer_pin').value;
        if(pin.length !== 4) {
            showToast('Enter a valid 4-digit PIN', 'error'); return;
        }

        btn.innerHTML = '<i data-lucide="loader" style="animation: spin 1s linear infinite;"></i> Processing...';
        lucide.createIcons();

        const formData = new FormData();
        formData.append('receiver_account', document.getElementById('receiver_account').value);
        formData.append('amount', document.getElementById('transfer_amount').value);
        formData.append('description', document.getElementById('transfer_desc').value);
        formData.append('pin', pin);

        try {
            const res = await fetch('../api/transfer_process.php', { method: 'POST', body: formData });
            const data = await res.json();
            
            if(data.success) {
                closeModal('pin-modal');
                showToast('Transfer Successful!', 'success');
                setTimeout(() => window.location.href = 'transactions.php', 1500);
            } else {
                showToast(data.message, 'error');
                btn.innerHTML = 'Confirm';
            }
        } catch(e) {
            showToast('Network error', 'error');
            btn.innerHTML = 'Confirm';
        }
    });
});
</script>

<?php include '../includes/footer.php'; ?>
