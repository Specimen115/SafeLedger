<?php
$page_title = "SafeLedger — Secure. Fast. Anywhere Banking.";
$custom_css = "landing.css";
include '../includes/header.php';
?>

<nav class="navbar">
    <a href="index.php" class="navbar-brand">
        Safe<span class="gradient-text-emerald">Ledger</span>
    </a>
    <div class="nav-links">
        <a href="#features">Features</a>
        <a href="#how-it-works">How It Works</a>
        <a href="#security">Security</a>
    </div>
    <div>
        <a href="login.php" class="btn btn-outline" style="margin-right: 15px;">Login</a>
        <a href="register.php" class="btn btn-primary">Get Started</a>
    </div>
</nav>

<main>
    <section class="hero">
        <div class="hero-content" data-aos="fade-up">
            <h1 class="hero-title">Banking. <br><span class="gradient-text-emerald">Reimagined.</span></h1>
            <p class="hero-subtitle">Experience secure, fast, and anywhere banking with SafeLedger. A completely digital luxury fintech product crafted for you.</p>
            <div class="hero-buttons">
                <a href="register.php" class="btn btn-primary">Open Account</a>
                <a href="#features" class="btn btn-outline">Learn More</a>
            </div>
        </div>
        <div class="hero-visual" data-aos="fade-left" data-aos-delay="200">
            <div class="hero-card">
                <div style="display:flex; justify-content:space-between; margin-bottom: 20px;">
                    <i data-lucide="credit-card" class="text-emerald"></i>
                    <i data-lucide="wifi" class="text-muted"></i>
                </div>
                <div class="text-muted" style="margin-bottom: 5px;">Total Balance</div>
                <div class="amount-font text-primary" style="font-size: 32px; margin-bottom: 30px;">₹ 50,000.00</div>
                
                <div class="text-muted" style="font-size: 14px; margin-bottom: 10px;">Recent Activity</div>
                <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid rgba(255,255,255,0.1); padding-top:10px;">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <div style="width:30px; height:30px; border-radius:50%; background:var(--accent-gradient); display:flex; align-items:center; justify-content:center; color:#000;"><i data-lucide="arrow-up-right" style="width:16px;"></i></div>
                        <span style="font-size: 14px;">Rent Share</span>
                    </div>
                    <span class="amount-font text-error">-₹2,000.00</span>
                </div>
            </div>
        </div>
    </section>

    <section class="stats-section">
        <div class="stat-item" data-aos="zoom-in">
            <div class="stat-number counter" data-target="10000" data-suffix="+">0</div>
            <div class="stat-label">Happy Users</div>
        </div>
        <div class="stat-item" data-aos="zoom-in" data-aos-delay="100">
            <div class="stat-number counter" data-target="50" data-prefix="₹" data-suffix="Cr+">0</div>
            <div class="stat-label">Transferred</div>
        </div>
        <div class="stat-item" data-aos="zoom-in" data-aos-delay="200">
            <div class="stat-number counter" data-target="99.9" data-suffix="%">0</div>
            <div class="stat-label">Uptime</div>
        </div>
    </section>

    <section class="features-section" id="features">
        <h2 class="section-title" data-aos="fade-up">Why choose <span class="gradient-text-emerald">SafeLedger?</span></h2>
        <div class="features-grid">
            <div class="card feature-card" data-aos="fade-up">
                <div class="icon"><i data-lucide="zap"></i></div>
                <h3>Instant Transfers</h3>
                <p class="text-secondary mt-2">Send money securely and instantly to any account. No waiting, no hassle.</p>
            </div>
            <div class="card feature-card" data-aos="fade-up" data-aos-delay="100">
                <div class="icon"><i data-lucide="file-text"></i></div>
                <h3>Bill Payments</h3>
                <p class="text-secondary mt-2">Pay all your utilities—electricity, water, gas, and more—from one place.</p>
            </div>
            <div class="card feature-card" data-aos="fade-up" data-aos-delay="200">
                <div class="icon"><i data-lucide="smartphone"></i></div>
                <h3>Recharge Services</h3>
                <p class="text-secondary mt-2">Top up your mobile or DTH instantly with the latest available plans.</p>
            </div>
            <div class="card feature-card" data-aos="fade-up" data-aos-delay="300">
                <div class="icon"><i data-lucide="shield-check"></i></div>
                <h3>24/7 Security</h3>
                <p class="text-secondary mt-2">Bank with peace of mind. Our state-of-the-art encryption keeps your data safe.</p>
            </div>
        </div>
    </section>

    <section class="how-it-works" id="how-it-works">
        <h2 class="section-title" data-aos="fade-up">Start in minutes</h2>
        <div class="steps-container">
            <div class="steps-line"></div>
            <div class="step-item" data-aos="zoom-in">
                <div class="step-circle">1</div>
                <h3>Register</h3>
                <p class="text-secondary">Create your account online</p>
            </div>
            <div class="step-item" data-aos="zoom-in" data-aos-delay="150">
                <div class="step-circle">2</div>
                <h3>Verify</h3>
                <p class="text-secondary">Log in to your dashboard</p>
            </div>
            <div class="step-item" data-aos="zoom-in" data-aos-delay="300">
                <div class="step-circle">3</div>
                <h3>Bank Freely</h3>
                <p class="text-secondary">Send, pay bills, and recharge</p>
            </div>
        </div>
    </section>

    <section class="security-section" id="security">
        <div class="security-text" data-aos="fade-right">
            <h2 class="section-title" style="text-align:left; margin-bottom: 20px;">Bank Grade <span class="gradient-text-emerald">Security</span></h2>
            <p class="text-secondary">Your protection is our highest priority. We use cutting-edge technology to secure every transaction.</p>
            <ul>
                <li data-aos="fade-up" data-aos-delay="100"><i data-lucide="check-circle" class="text-emerald"></i> End-to-end Encryption</li>
                <li data-aos="fade-up" data-aos-delay="200"><i data-lucide="check-circle" class="text-emerald"></i> Real-time Fraud Monitoring</li>
                <li data-aos="fade-up" data-aos-delay="300"><i data-lucide="check-circle" class="text-emerald"></i> Secure Session Management</li>
            </ul>
        </div>
        <div class="security-shield" data-aos="fade-left">
            <i data-lucide="shield" class="shield-icon"></i>
        </div>
    </section>

    <section class="testimonials">
        <h2 class="section-title" data-aos="fade-up">What our users say</h2>
        <div class="testi-grid">
            <div class="card testi-card" data-aos="fade-up">
                <div class="stars"><i data-lucide="star" fill="currentColor"></i><i data-lucide="star" fill="currentColor"></i><i data-lucide="star" fill="currentColor"></i><i data-lucide="star" fill="currentColor"></i><i data-lucide="star" fill="currentColor"></i></div>
                <p class="text-secondary">"The smoothest banking experience I've ever had. Transfers are instant and the UI is gorgeous."</p>
                <div class="testi-user">
                    <div class="testi-avatar">JD</div>
                    <div>
                        <div class="font-weight-600">John Doe</div>
                        <div class="text-muted text-sm">Freelancer</div>
                    </div>
                </div>
            </div>
            <div class="card testi-card" data-aos="fade-up" data-aos-delay="100">
                <div class="stars"><i data-lucide="star" fill="currentColor"></i><i data-lucide="star" fill="currentColor"></i><i data-lucide="star" fill="currentColor"></i><i data-lucide="star" fill="currentColor"></i><i data-lucide="star" fill="currentColor"></i></div>
                <p class="text-secondary">"I manage all my bills and recharges directly from SafeLedger. Saves me so much time!"</p>
                <div class="testi-user">
                    <div class="testi-avatar" style="background:var(--gold-gradient)">AS</div>
                    <div>
                        <div class="font-weight-600">Alice Smith</div>
                        <div class="text-muted text-sm">Business Owner</div>
                    </div>
                </div>
            </div>
            <div class="card testi-card" data-aos="fade-up" data-aos-delay="200">
                <div class="stars"><i data-lucide="star" fill="currentColor"></i><i data-lucide="star" fill="currentColor"></i><i data-lucide="star" fill="currentColor"></i><i data-lucide="star" fill="currentColor"></i><i data-lucide="star" fill="currentColor"></i></div>
                <p class="text-secondary">"Security has always been a concern for me, but SafeLedger's transparent security features give me peace of mind."</p>
                <div class="testi-user">
                    <div class="testi-avatar" style="background:#fff">RK</div>
                    <div>
                        <div class="font-weight-600">Raj Kumar</div>
                        <div class="text-muted text-sm">Software Engineer</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-banner">
        <h2 data-aos="fade-up">Ready to bank smarter?</h2>
        <a href="register.php" class="btn btn-primary" data-aos="zoom-in" data-aos-delay="100">Create Account <i data-lucide="arrow-right"></i></a>
    </section>
</main>

<footer>
    <div class="footer-grid">
        <div class="footer-col">
            <a href="index.php" class="navbar-brand mb-4">Safe<span class="gradient-text-emerald">Ledger</span></a>
            <p class="text-secondary mt-3">Secure, fast, and anywhere banking. We are reimagining the way you manage your wealth.</p>
        </div>
        <div class="footer-col">
            <h4>Product</h4>
            <a href="#features">Features</a>
            <a href="#how-it-works">How It Works</a>
            <a href="#">Pricing</a>
            <a href="#">Support</a>
        </div>
        <div class="footer-col">
            <h4>Security</h4>
            <a href="#security">Overview</a>
            <a href="#">Privacy Policy</a>
            <a href="#">Terms of Service</a>
        </div>
        <div class="footer-col">
            <h4>Company</h4>
            <a href="#">About Us</a>
            <a href="#">Careers</a>
            <a href="#">Contact</a>
        </div>
    </div>
    <div class="footer-bottom">
        &copy; <?php echo date("Y"); ?> SafeLedger. All rights reserved.
    </div>
</footer>

<!-- Additional scripts for landing page -->
<script src="/safeledger/assets/js/landing.js"></script>

<?php include '../includes/footer.php'; ?>
