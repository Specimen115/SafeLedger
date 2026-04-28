<?php
require_once '../includes/auth_check.php';
require_once '../includes/db.php';

$page_title = "Recharge | SafeLedger";
$custom_css = "dashboard.css";
include '../includes/header.php';
?>

<div class="dashboard-layout">
    <?php include '../includes/sidebar.php'; ?>

    <main class="main-content">
        <?php include '../includes/topbar.php'; ?>

        <div class="card" style="max-width: 800px; margin: 0 auto;">
            
            <div style="display:flex; border-bottom: 1px solid var(--border-color); margin-bottom:20px;">
                <div class="tab-btn active" data-tab="mobile" style="padding:10px 20px; cursor:pointer; font-weight:600;">Mobile</div>
                <div class="tab-btn" data-tab="dth" style="padding:10px 20px; cursor:pointer; color:var(--text-secondary);">DTH</div>
            </div>

            <style>
                .tab-btn { transition: all 0.3s; border-bottom: 2px solid transparent; }
                .tab-btn.active { color: var(--accent-primary) !important; border-bottom-color: var(--accent-primary); }
                .recharge-section { display: none; }
                .recharge-section.active { display: block; animation: fadeIn 0.4s; }
                @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
            </style>

            <!-- Mobile Section -->
            <div id="mobile-section" class="recharge-section active">
                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input type="text" id="mobile_no" class="form-control" placeholder="10-digit mobile number" maxlength="10">
                </div>
                <h4 class="mb-3 mt-4">Select Mobile Operator</h4>
                <div class="selection-grid mb-4 op-grid">
                    <div class="selection-card" data-op="Jio"><h3 style="color:#0F3CC9; margin:0;">Jio</h3></div>
                    <div class="selection-card" data-op="Airtel"><h3 style="color:#ff0000; margin:0;">Airtel</h3></div>
                    <div class="selection-card" data-op="Vi"><h3 style="color:#ED1C24; margin:0;">Vi</h3></div>
                    <div class="selection-card" data-op="BSNL"><h3 style="color:#115599; margin:0;">BSNL</h3></div>
                </div>
            </div>

            <!-- DTH Section -->
            <div id="dth-section" class="recharge-section">
                <div class="form-group">
                    <label class="form-label">Customer ID</label>
                    <input type="text" id="customer_id" class="form-control" placeholder="Enter Customer ID">
                </div>
                <h4 class="mb-3 mt-4">Select DTH Operator</h4>
                <div class="selection-grid mb-4 op-grid">
                    <div class="selection-card" data-op="Tata Play"><h3 style="color:#e11d48; margin:0;">Tata Play</h3></div>
                    <div class="selection-card" data-op="Airtel DTH"><h3 style="color:#ff0000; margin:0;">Airtel TV</h3></div>
                    <div class="selection-card" data-op="Dish TV"><h3 style="color:#fb923c; margin:0;">Dish TV</h3></div>
                    <div class="selection-card" data-op="Sun Direct"><h3 style="color:#facc15; margin:0;">Sun Direct</h3></div>
                </div>
            </div>

            <div id="plans-container" style="display:none;">
                <h4 class="mb-3">Recommended Plans</h4>
                <div class="grid-2">
                    <div class="card plan-card" data-amount="199" style="cursor:pointer;">
                        <h3 class="amount-font text-emerald mb-2">₹199</h3>
                        <div class="text-secondary" style="font-size:13px;">Basic Pack • 28 Days</div>
                    </div>
                    <div class="card plan-card" data-amount="499" style="cursor:pointer;">
                        <h3 class="amount-font text-emerald mb-2">₹499</h3>
                        <div class="text-secondary" style="font-size:13px;">Silver Pack • 28 Days</div>
                    </div>
                    <div class="card plan-card" data-amount="799" style="cursor:pointer;">
                        <h3 class="amount-font text-emerald mb-2">₹799</h3>
                        <div class="text-secondary" style="font-size:13px;">Gold Pack • 84 Days</div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Modal -->
<div class="modal-overlay" id="pin-modal">
    <div class="modal-content card" style="background: var(--bg-primary);">
        <h3 class="text-center mb-3">Confirm Recharge</h3>
        <div class="form-group">
            <label class="form-label text-center">Enter 4-Digit PIN (Demo: 1234)</label>
            <input type="password" id="rech_pin" class="form-control text-center amount-font" maxlength="4" placeholder="••••" style="letter-spacing: 10px; font-size:24px;">
        </div>
        <div style="display:flex; gap:10px;">
            <button class="btn btn-outline" style="flex:1;" onclick="closeModal('pin-modal')">Cancel</button>
            <button class="btn btn-primary" style="flex:1;" id="btn-confirm-recharge">Pay <span id="btn-pay-amt"></span></button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    let operator = '';
    let selectedAmount = 0;
    let activeTab = 'mobile';

    // Tab Switching
    const tabs = document.querySelectorAll('.tab-btn');
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => { t.classList.remove('active'); t.style.color = 'var(--text-secondary)'; });
            tab.classList.add('active');
            tab.style.color = 'var(--accent-primary)';
            
            activeTab = tab.getAttribute('data-tab');
            document.querySelectorAll('.recharge-section').forEach(s => s.classList.remove('active'));
            document.getElementById(`${activeTab}-section`).classList.add('active');
            
            // Reset selection
            operator = '';
            selectedAmount = 0;
            document.querySelectorAll('.selection-card').forEach(x => x.classList.remove('active'));
            document.getElementById('plans-container').style.display = 'none';
        });
    });

    const opCards = document.querySelectorAll('.op-grid .selection-card');
    opCards.forEach(c => {
        c.addEventListener('click', () => {
            document.querySelectorAll('.op-grid .selection-card').forEach(x => x.classList.remove('active'));
            c.classList.add('active');
            operator = c.getAttribute('data-op');
            document.getElementById('plans-container').style.display = 'block';
        });
    });

    const planCards = document.querySelectorAll('.plan-card');
    planCards.forEach(c => {
        c.addEventListener('click', () => {
            const id = activeTab === 'mobile' ? document.getElementById('mobile_no').value : document.getElementById('customer_id').value;
            if(!id) { showToast(`Enter ${activeTab === 'mobile' ? 'Mobile Number' : 'Customer ID'}`, 'error'); return; }
            
            selectedAmount = c.getAttribute('data-amount');
            document.getElementById('btn-pay-amt').innerText = '₹' + selectedAmount;
            document.getElementById('rech_pin').value = '';
            openModal('pin-modal');
        });
    });

    document.getElementById('btn-confirm-recharge').addEventListener('click', async () => {
        const pin = document.getElementById('rech_pin').value;
        const id = activeTab === 'mobile' ? document.getElementById('mobile_no').value : document.getElementById('customer_id').value;

        if(pin !== '1234') { showToast('Invalid PIN', 'error'); return; }

        const btn = document.getElementById('btn-confirm-recharge');
        btn.innerHTML = '<i data-lucide="loader" style="animation: spin 1s linear infinite;"></i> Processing...';
        lucide.createIcons();

        const formData = new FormData();
        formData.append('mobile', id);
        formData.append('operator', operator);
        formData.append('amount', selectedAmount);
        formData.append('pin', pin);

        try {
            const res = await fetch('../api/recharge_process.php', { method: 'POST', body: formData });
            const data = await res.json();
            if(data.success) {
                closeModal('pin-modal');
                showToast(`${activeTab.toUpperCase()} Recharge Successful!`, 'success');
                setTimeout(() => window.location.href = 'transactions.php', 1500);
            } else {
                showToast(data.message, 'error');
                btn.innerHTML = `Pay ₹${selectedAmount}`;
            }
        } catch(e) {
            showToast('Error occurred', 'error');
            btn.innerHTML = `Pay ₹${selectedAmount}`;
        }
    });
});
</script>

<?php include '../includes/footer.php'; ?>
