<?php
require_once '../includes/auth_check.php';
require_once '../includes/db.php';

$page_title = "Pay Bills | SafeLedger";
$custom_css = "dashboard.css";
include '../includes/header.php';
?>

<div class="dashboard-layout">
    <?php include '../includes/sidebar.php'; ?>

    <main class="main-content">
        <?php include '../includes/topbar.php'; ?>

        <div class="card" style="max-width: 800px; margin: 0 auto;">
            <h3 class="mb-4">Select Biller Category</h3>
            
            <div class="selection-grid mb-4">
                <div class="selection-card" data-type="Electricity">
                    <i data-lucide="lightbulb" class="mb-2 text-gold"></i>
                    <div class="font-weight-500">Electricity</div>
                </div>
                <div class="selection-card" data-type="Water">
                    <i data-lucide="droplet" class="mb-2 text-emerald"></i>
                    <div class="font-weight-500">Water</div>
                </div>
                <div class="selection-card" data-type="Gas">
                    <i data-lucide="flame" class="mb-2" style="color: #FF5A5F;"></i>
                    <div class="font-weight-500">Gas</div>
                </div>
                <div class="selection-card" data-type="Internet">
                    <i data-lucide="wifi" class="mb-2" style="color: #4A90E2;"></i>
                    <div class="font-weight-500">Internet</div>
                </div>
            </div>

            <div id="bill-form-container" style="display: none; transform: translateY(20px); opacity: 0; transition: all 0.4s ease;">
                <hr style="border-color: var(--border-color); margin-bottom: 20px;">
                <h4 class="mb-3">Enter <span id="lbl-biller-type"></span> Details</h4>
                <div class="form-group">
                    <label class="form-label">Consumer/Account Number</label>
                    <input type="text" id="consumer_number" class="form-control" placeholder="Enter ID">
                </div>
                <button type="button" class="btn btn-outline mb-4" id="btn-fetch-bill">Fetch Bill</button>

                <div id="bill-details" style="display: none; background: var(--bg-secondary); padding: 15px; border-radius: 8px;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:5px;">
                        <span class="text-secondary">Biller Name:</span>
                        <strong id="disp-biller-name">State Utility Board</strong>
                    </div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:5px;">
                        <span class="text-secondary">Due Date:</span>
                        <strong><?php echo date('d M Y', strtotime('+10 days')); ?></strong>
                    </div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:15px;">
                        <span class="text-secondary">Amount Due:</span>
                        <strong class="amount-font text-error" id="disp-amount" style="font-size:18px;">₹0.00</strong>
                    </div>
                    <button type="button" class="btn btn-primary" id="btn-pay-bill" style="width: 100%;">Pay Now</button>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Modal -->
<div class="modal-overlay" id="pin-modal">
    <div class="modal-content card" style="background: var(--bg-primary);">
        <h3 class="text-center mb-3">Confirm Payment</h3>
        <div class="form-group">
            <label class="form-label text-center">Enter 4-Digit PIN (Demo: 1234)</label>
            <input type="password" id="bill_pin" class="form-control text-center amount-font" maxlength="4" placeholder="••••" style="letter-spacing: 10px; font-size:24px;">
        </div>
        <div style="display:flex; gap:10px;">
            <button class="btn btn-outline" style="flex:1;" onclick="closeModal('pin-modal')">Cancel</button>
            <button class="btn btn-primary" style="flex:1;" id="btn-confirm-payment">Confirm</button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    let selectedType = '';
    let fetchedAmount = 0;

    const cards = document.querySelectorAll('.selection-card');
    cards.forEach(c => {
        c.addEventListener('click', () => {
            cards.forEach(x => x.classList.remove('active'));
            c.classList.add('active');
            selectedType = c.getAttribute('data-type');
            
            document.getElementById('lbl-biller-type').innerText = selectedType;
            const container = document.getElementById('bill-form-container');
            container.style.display = 'block';
            document.getElementById('bill-details').style.display = 'none';
            document.getElementById('consumer_number').value = '';
            
            setTimeout(() => {
                container.style.transform = 'translateY(0)';
                container.style.opacity = '1';
            }, 10);
        });
    });

    document.getElementById('btn-fetch-bill').addEventListener('click', () => {
        const num = document.getElementById('consumer_number').value;
        if(num.length < 3) { showToast('Enter valid consumer number', 'error'); return; }
        
        const btn = document.getElementById('btn-fetch-bill');
        btn.innerHTML = '<i data-lucide="loader" style="animation: spin 1s linear infinite;"></i> Fetching...';
        lucide.createIcons();
        
        setTimeout(() => {
            fetchedAmount = Math.floor(Math.random() * 2000) + 100;
            document.getElementById('disp-amount').innerText = '₹' + fetchedAmount.toFixed(2);
            document.getElementById('bill-details').style.display = 'block';
            btn.innerHTML = 'Fetch Bill';
            showToast('Bill details fetched.', 'info');
        }, 800);
    });

    document.getElementById('btn-pay-bill').addEventListener('click', () => {
        document.getElementById('bill_pin').value = '';
        openModal('pin-modal');
    });

    document.getElementById('btn-confirm-payment').addEventListener('click', async () => {
        const pin = document.getElementById('bill_pin').value;
        if(pin !== '1234') { showToast('Invalid PIN', 'error'); return; }

        const btn = document.getElementById('btn-confirm-payment');
        btn.innerHTML = '<i data-lucide="loader" style="animation: spin 1s linear infinite;"></i> Processing...';
        lucide.createIcons();

        const formData = new FormData();
        formData.append('biller_type', selectedType);
        formData.append('biller_name', document.getElementById('disp-biller-name').innerText);
        formData.append('amount', fetchedAmount);
        formData.append('pin', pin);

        try {
            const res = await fetch('../api/bill_process.php', { method: 'POST', body: formData });
            const data = await res.json();
            if(data.success) {
                closeModal('pin-modal');
                showToast('Bill Paid Successfully!', 'success');
                setTimeout(() => window.location.href = 'transactions.php', 1500);
            } else {
                showToast(data.message, 'error');
                btn.innerHTML = 'Confirm';
            }
        } catch(e) {
            showToast('Error occurred', 'error');
            btn.innerHTML = 'Confirm';
        }
    });
});
</script>

<?php include '../includes/footer.php'; ?>
