document.addEventListener('DOMContentLoaded', () => {
    
    // Password Toggle
    const toggles = document.querySelectorAll('.password-toggle');
    toggles.forEach(toggle => {
        toggle.addEventListener('click', (e) => {
            const input = e.currentTarget.previousElementSibling;
            const icon = e.currentTarget.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.setAttribute('data-lucide', 'eye-off');
            } else {
                input.type = 'password';
                icon.setAttribute('data-lucide', 'eye');
            }
            lucide.createIcons();
        });
    });

    // Password Strength
    const passInput = document.getElementById('reg-password');
    const strengthBar = document.getElementById('strength-bar');
    if (passInput && strengthBar) {
        passInput.addEventListener('input', (e) => {
            const val = e.target.value;
            let strength = 0;
            if (val.length > 5) strength += 33;
            if (val.length > 8 && /[A-Z]/.test(val) && /[0-9]/.test(val)) strength += 33;
            if (val.length > 10 && /[#?!@$%^&*-]/.test(val)) strength += 34;

            strengthBar.style.width = strength + '%';
            if (strength <= 33) strengthBar.style.background = 'var(--color-error)';
            else if (strength <= 66) strengthBar.style.background = 'var(--color-warning)';
            else strengthBar.style.background = 'var(--color-success)';
        });
    }

    // Login Validation
    const loginForm = document.getElementById('login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = loginForm.querySelector('button[type="submit"]');
            btn.innerHTML = '<i data-lucide="loader" class="rotating-icon" style="animation: spin 1s linear infinite;"></i> Loading...';
            lucide.createIcons();
            
            const formData = new FormData(loginForm);
            try {
                const res = await fetch('../api/login_process.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await res.json();
                
                if (data.success) {
                    showToast('Login successful!', 'success');
                    setTimeout(() => window.location.href = 'dashboard.php', 1000);
                } else {
                    document.querySelector('.auth-card').classList.add('shake');
                    setTimeout(() => document.querySelector('.auth-card').classList.remove('shake'), 400);
                    showToast(data.message, 'error');
                    btn.innerHTML = 'Login <i data-lucide="arrow-right"></i>';
                    lucide.createIcons();
                }
            } catch (err) {
                showToast('A network error occurred.', 'error');
                btn.innerHTML = 'Login <i data-lucide="arrow-right"></i>';
                lucide.createIcons();
            }
        });
    }

    // Register Validation
    const regForm = document.getElementById('register-form');
    if (regForm) {
        regForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const pass = document.getElementById('reg-password').value;
            const confirm = document.getElementById('reg-confirm').value;
            
            if (pass !== confirm) {
                document.querySelector('.auth-card').classList.add('shake');
                setTimeout(() => document.querySelector('.auth-card').classList.remove('shake'), 400);
                showToast('Passwords do not match.', 'error');
                return;
            }

            const btn = regForm.querySelector('button[type="submit"]');
            btn.innerHTML = '<i data-lucide="loader" style="animation: spin 1s linear infinite;"></i> Creating...';
            lucide.createIcons();

            const formData = new FormData(regForm);
            try {
                const res = await fetch('../api/register_process.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await res.json();
                
                if (data.success) {
                    showToast('Account created successfully!', 'success');
                    setTimeout(() => window.location.href = 'dashboard.php', 1500);
                } else {
                    document.querySelector('.auth-card').classList.add('shake');
                    setTimeout(() => document.querySelector('.auth-card').classList.remove('shake'), 400);
                    showToast(data.message, 'error');
                    btn.innerHTML = 'Register <i data-lucide="arrow-right"></i>';
                    lucide.createIcons();
                }
            } catch (err) {
                showToast('A network error occurred.', 'error');
                btn.innerHTML = 'Register <i data-lucide="arrow-right"></i>';
                lucide.createIcons();
            }
        });
    }
});
