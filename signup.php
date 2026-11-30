<?php
/**
 * Healing Hastha - Authentic Ayurvedic Formulations
 * Page: signup (Customer Account Creation & Registration)
 * AYUSH Licensed Facility - Hyderabad
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Account | Healing Hastha - Authentic Ayurvedic Formulations</title>
  <meta name="description" content="Create your Healing Hastha account to unlock 10% off your first Ayurvedic order, track shipments in real-time, and get complimentary doctor consultations.">
  <link rel="icon" href="https://healinghastha.com/wp-content/uploads/2025/06/Healing-Hastha-logo.png" type="image/png">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

  <style>
    :root {
      --brand-forest: #1b4d3e;
      --brand-forest-dark: #0f3329;
      --brand-forest-light: #e8f0ec;
      --brand-terracotta: #c06c52;
      --brand-terracotta-dark: #a8563d;
      --brand-cream: #fdfaf6;
      --brand-sand: #f4ede2;
      --text-dark: #1e293b;
      --text-body: #475569;
      --text-muted: #64748b;
      --border-color: #ede8e1;
      --font-heading: 'Playfair Display', Georgia, serif;
      --font-body: 'Manrope', -apple-system, sans-serif;
    }

    *, *::before, *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: var(--font-body);
      background-color: var(--brand-cream);
      color: var(--text-dark);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* Top Bar */
    .auth-topbar {
      padding: 16px 32px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #ffffff;
      border-bottom: 1px solid var(--border-color);
    }
    .auth-logo {
      height: 44px;
      width: auto;
      object-fit: contain;
    }
    .auth-topbar-link {
      font-size: 13.5px;
      font-weight: 600;
      color: var(--brand-forest);
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 6px;
    }
    .auth-topbar-link:hover {
      text-decoration: underline;
    }

    /* Main Split Container */
    .auth-main-wrapper {
      flex: 1;
      display: flex;
      min-height: calc(100vh - 80px);
    }

    /* Left Heritage Branding Pane */
    .auth-hero-pane {
      flex: 1.1;
      background: linear-gradient(145deg, #1b4d3e 0%, #0f3329 100%);
      color: #ffffff;
      padding: 60px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      position: relative;
      overflow: hidden;
    }
    .auth-hero-pane::before {
      content: '';
      position: absolute;
      width: 440px;
      height: 440px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(192, 108, 82, 0.25) 0%, transparent 70%);
      top: -120px;
      right: -120px;
      pointer-events: none;
    }
    .auth-badge-pill {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(255, 255, 255, 0.12);
      border: 1px solid rgba(255, 255, 255, 0.2);
      padding: 6px 16px;
      border-radius: 9999px;
      font-size: 12px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 24px;
    }
    .auth-hero-title {
      font-family: var(--font-heading);
      font-size: 38px;
      line-height: 1.25;
      font-weight: 700;
      margin-bottom: 18px;
    }
    .auth-hero-desc {
      font-size: 15.5px;
      color: #e2e8f0;
      line-height: 1.6;
      max-width: 500px;
      margin-bottom: 36px;
    }
    .auth-benefits-list {
      display: flex;
      flex-direction: column;
      gap: 20px;
      margin-bottom: 40px;
    }
    .auth-benefit-item {
      display: flex;
      align-items: flex-start;
      gap: 14px;
    }
    .auth-benefit-icon {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.15);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      font-size: 15px;
    }
    .auth-benefit-item strong {
      display: block;
      font-size: 14.5px;
      color: #ffffff;
      margin-bottom: 2px;
    }
    .auth-benefit-item span {
      font-size: 13px;
      color: #cbd5e1;
      line-height: 1.4;
    }
    .auth-hero-footer {
      font-size: 12.5px;
      color: #94a3b8;
      border-top: 1px solid rgba(255,255,255,0.12);
      padding-top: 20px;
    }

    /* Right Form Pane */
    .auth-form-pane {
      flex: 1.1;
      background: #ffffff;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 48px 28px;
      overflow-y: auto;
    }
    .auth-card {
      width: 100%;
      max-width: 480px;
    }

    /* Tab Switcher */
    .auth-tabs {
      display: flex;
      background: #f1ede7;
      padding: 4px;
      border-radius: 12px;
      margin-bottom: 28px;
    }
    .auth-tab-btn {
      flex: 1;
      padding: 10px;
      text-align: center;
      font-size: 14px;
      font-weight: 700;
      color: var(--text-muted);
      border-radius: 10px;
      text-decoration: none;
      transition: all 0.2s ease;
      cursor: pointer;
      border: none;
      background: transparent;
    }
    .auth-tab-btn.active {
      background: #ffffff;
      color: var(--brand-forest);
      box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }

    .auth-header {
      margin-bottom: 24px;
    }
    .auth-header h2 {
      font-family: var(--font-heading);
      font-size: 28px;
      color: var(--brand-forest);
      margin-bottom: 6px;
    }
    .auth-header p {
      font-size: 14px;
      color: var(--text-muted);
    }

    /* Special Welcome Gift Callout */
    .welcome-gift-card {
      background: #fdf6f0;
      border: 1px dashed #e8baaa;
      border-radius: 10px;
      padding: 12px 16px;
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 22px;
    }
    .welcome-gift-badge {
      background: var(--brand-terracotta);
      color: #ffffff;
      font-size: 11px;
      font-weight: 800;
      padding: 4px 8px;
      border-radius: 6px;
      letter-spacing: 0.5px;
      text-transform: uppercase;
    }
    .welcome-gift-text {
      font-size: 13px;
      color: var(--brand-terracotta-dark);
      font-weight: 600;
      line-height: 1.35;
    }

    /* Form Fields */
    .auth-form-group {
      margin-bottom: 16px;
    }
    .auth-form-row {
      display: flex;
      gap: 14px;
    }
    .auth-form-row .auth-form-group {
      flex: 1;
    }
    .auth-label {
      display: block;
      font-size: 13px;
      font-weight: 700;
      color: var(--text-dark);
      margin-bottom: 6px;
    }
    .auth-input-wrapper {
      position: relative;
    }
    .auth-input {
      width: 100%;
      padding: 11px 14px;
      border: 1.5px solid var(--border-color);
      border-radius: 10px;
      font-size: 14px;
      background: #faf8f5;
      color: var(--text-dark);
      outline: none;
      transition: border-color 0.2s ease;
      font-family: inherit;
    }
    .auth-input:focus {
      border-color: var(--brand-forest);
      background: #ffffff;
    }
    .btn-toggle-password {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: var(--text-muted);
      cursor: pointer;
      font-size: 14px;
    }

    /* Password strength bar */
    .password-strength-bar {
      height: 4px;
      background: #e2e8f0;
      border-radius: 2px;
      margin-top: 6px;
      overflow: hidden;
      display: flex;
    }
    .password-strength-fill {
      height: 100%;
      width: 0%;
      transition: width 0.3s ease, background-color 0.3s ease;
    }
    .strength-text {
      font-size: 11.5px;
      color: var(--text-muted);
      margin-top: 4px;
      display: block;
    }

    /* Checkbox & Terms */
    .auth-checkbox-group {
      margin-bottom: 20px;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    .auth-checkbox-label {
      display: flex;
      align-items: flex-start;
      gap: 9px;
      cursor: pointer;
      font-size: 12.5px;
      color: var(--text-body);
      line-height: 1.4;
    }
    .auth-checkbox-label input {
      margin-top: 2px;
    }
    .auth-link {
      color: var(--brand-terracotta);
      font-weight: 600;
      text-decoration: none;
    }
    .auth-link:hover {
      text-decoration: underline;
    }

    /* Submit Button */
    .btn-auth-submit {
      width: 100%;
      padding: 13px;
      border-radius: 10px;
      background: var(--brand-forest);
      color: #ffffff;
      font-size: 15px;
      font-weight: 700;
      border: none;
      cursor: pointer;
      transition: background 0.2s ease, transform 0.1s ease;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }
    .btn-auth-submit:hover {
      background: var(--brand-forest-dark);
    }
    .btn-auth-submit:active {
      transform: scale(0.99);
    }

    /* Divider */
    .auth-divider {
      display: flex;
      align-items: center;
      margin: 22px 0;
      color: var(--text-muted);
      font-size: 12px;
    }
    .auth-divider::before,
    .auth-divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: var(--border-color);
    }
    .auth-divider span {
      padding: 0 12px;
    }

    /* Secondary Auth Buttons */
    .btn-google-auth {
      width: 100%;
      padding: 11px;
      border-radius: 10px;
      background: #ffffff;
      border: 1.5px solid var(--border-color);
      color: var(--text-dark);
      font-size: 13.5px;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      transition: background 0.2s ease;
      margin-bottom: 10px;
    }
    .btn-google-auth:hover {
      background: #f8fafc;
    }

    .auth-alert-box {
      display: none;
      padding: 12px;
      border-radius: 8px;
      font-size: 13.5px;
      margin-bottom: 16px;
    }
    .auth-alert-box.error {
      display: block;
      background: #fef2f2;
      border: 1px solid #fecaca;
      color: #b91c1c;
    }
    .auth-alert-box.success {
      display: block;
      background: #f0fdf4;
      border: 1px solid #bbf7d0;
      color: #15803d;
    }

    @media (max-width: 900px) {
      .auth-hero-pane {
        display: none;
      }
      .auth-form-row {
        flex-direction: column;
        gap: 0;
      }
    }
  
/* Universal Top Announcement Bar */
.announcement-bar {
  background: #0d2820 !important;
  color: #e2e8f0 !important;
  font-size: 12px !important;
  font-weight: 600 !important;
  letter-spacing: 0.02em !important;
  padding: 8px 16px !important;
  text-align: center !important;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
  position: relative !important;
  z-index: 1001 !important;
  line-height: 1.4 !important;
}

.announcement-bar span {
  color: #fed7aa !important;
}

</style>
</head>
<body>

  <!-- Top Brand Bar -->

  <!-- Top Announcement Bar -->
  <div class="announcement-bar">
    🌿 Free Delivery on all prepaid orders above ₹500 • <span>Authentic Classical Ayurveda direct from Valaja</span> • Certified AYUSH Facility
  </div>

<header class="auth-topbar">
    <a href="index.php">
      <img src="https://healinghastha.com/wp-content/uploads/2025/06/Healing-Hastha-logo.png" alt="Healing Hastha" class="auth-logo">
    </a>
    <a href="index.php" class="auth-topbar-link">
      <span>← Back to Store</span>
    </a>
  </header>

  <!-- Main Content Split -->
  <main class="auth-main-wrapper">

    <!-- Left Heritage Pane -->
    <section class="auth-hero-pane">
      <div>
        <div class="auth-badge-pill">
          <span>🌿 AYUSH-Licensed Health Community</span>
        </div>
        <h1 class="auth-hero-title">Start Your Holistic Wellness Journey</h1>
        <p class="auth-hero-desc">
          Register for your Healing Hastha account to enjoy curated herbal wellness privileges, instant 10% welcome savings, and direct consultation support.
        </p>

        <div class="auth-benefits-list">
          <div class="auth-benefit-item">
            <div class="auth-benefit-icon">🎁</div>
            <div>
              <strong>10% Welcome Discount Voucher</strong>
              <span>Automatically credited upon signup for your first Ayurvedic formulation.</span>
            </div>
          </div>
          <div class="auth-benefit-item">
            <div class="auth-benefit-icon">🚚</div>
            <div>
              <strong>Priority Air Courier Dispatch</strong>
              <span>Fast-track packaging & verified dispatch directly from Hyderabad facility.</span>
            </div>
          </div>
          <div class="auth-benefit-item">
            <div class="auth-benefit-icon">🩺</div>
            <div>
              <strong>Complimentary Doctor Consultation</strong>
              <span>Direct guidance on dosage, timings, and dietary regimens from our clinic.</span>
            </div>
          </div>
          <div class="auth-benefit-item">
            <div class="auth-benefit-icon">📜</div>
            <div>
              <strong>Order Tracking & Official Tax Invoices</strong>
              <span>Real-time shipment milestones with instant PDF invoice downloads.</span>
            </div>
          </div>
        </div>
      </div>

      <div class="auth-hero-footer">
        © <?php echo date("Y"); ?> Healing Hastha Herbals Pvt. Ltd. Kukatpally, Hyderabad.
      </div>
    </section>

    <!-- Right Sign Up Form Pane -->
    <section class="auth-form-pane">
      <div class="auth-card">

        <!-- Tabs -->
        <div class="auth-tabs">
          <a href="login.php" class="auth-tab-btn">Sign In</a>
          <a href="signup.php" class="auth-tab-btn active">Create Account</a>
        </div>

        <div class="auth-header">
          <h2>Create Your Account</h2>
          <p>Join thousands experiencing the restorative power of authentic Ayurveda.</p>
        </div>

        <!-- Special 10% Voucher Callout -->
        <div class="welcome-gift-card">
          <span class="welcome-gift-badge">GIFT</span>
          <span class="welcome-gift-text">New member privilege: Code <strong>WELCOME10</strong> unlocks 10% OFF your entire cart!</span>
        </div>

        <!-- Alert Notification Box -->
        <div class="auth-alert-box" id="authAlertBox"></div>

        <!-- Registration Form -->
        <form id="signupForm" onsubmit="handleSignupSubmit(event)">
          <div class="auth-form-group">
            <label class="auth-label" for="regFullName">Full Name *</label>
            <div class="auth-input-wrapper">
              <input type="text" id="regFullName" class="auth-input" placeholder="e.g. Suresh Kumar" required>
            </div>
          </div>

          <div class="auth-form-row">
            <div class="auth-form-group">
              <label class="auth-label" for="regMobile">Mobile / WhatsApp Number *</label>
              <div class="auth-input-wrapper">
                <input type="tel" id="regMobile" class="auth-input" placeholder="9494300800" pattern="[0-9]{10}" required>
              </div>
            </div>
            <div class="auth-form-group">
              <label class="auth-label" for="regEmail">Email Address *</label>
              <div class="auth-input-wrapper">
                <input type="email" id="regEmail" class="auth-input" placeholder="name@example.com" required>
              </div>
            </div>
          </div>

          <div class="auth-form-row">
            <div class="auth-form-group">
              <label class="auth-label" for="regPassword">Password *</label>
              <div class="auth-input-wrapper">
                <input type="password" id="regPassword" class="auth-input" placeholder="Min. 6 characters" required oninput="checkPasswordStrength(this.value)">
                <button type="button" class="btn-toggle-password" onclick="togglePasswordVisibility('regPassword', this)">👁️</button>
              </div>
              <div class="password-strength-bar">
                <div class="password-strength-fill" id="strengthFill"></div>
              </div>
              <span class="strength-text" id="strengthText">Enter at least 6 characters</span>
            </div>

            <div class="auth-form-group">
              <label class="auth-label" for="regConfirmPassword">Confirm Password *</label>
              <div class="auth-input-wrapper">
                <input type="password" id="regConfirmPassword" class="auth-input" placeholder="Re-enter password" required>
                <button type="button" class="btn-toggle-password" onclick="togglePasswordVisibility('regConfirmPassword', this)">👁️</button>
              </div>
            </div>
          </div>

          <div class="auth-checkbox-group">
            <label class="auth-checkbox-label">
              <input type="checkbox" id="whatsappUpdates" checked>
              <span>Receive dispatch tracking milestones and complimentary doctor advice on WhatsApp.</span>
            </label>
            <label class="auth-checkbox-label">
              <input type="checkbox" id="agreeTerms" required checked>
              <span>I agree to the Healing Hastha <a href="contact-us.php" class="auth-link">Terms of Service</a> & <a href="contact-us.php" class="auth-link">Privacy Policy</a>.</span>
            </label>
          </div>

          <button type="submit" class="btn-auth-submit" id="btnSubmitSignup">
            <span>Create Account & Unlock 10% Off</span>
            <span>→</span>
          </button>
        </form>

        <div class="auth-divider">
          <span>OR SIGN UP INSTANTLY</span>
        </div>

        <!-- Google One Click -->
        <button type="button" class="btn-google-auth" onclick="handleGoogleSignUp()">
          <svg width="18" height="18" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/></svg>
          <span>Sign up with Google</span>
        </button>

        <p style="text-align: center; font-size: 13.5px; color: var(--text-muted); margin-top: 24px;">
          Already have an account? <a href="login.php" class="auth-link">Sign In here</a>
        </p>

      </div>
    </section>

  </main>

  <script>
    // Toggle password
    function togglePasswordVisibility(inputId, btn) {
      const input = document.getElementById(inputId);
      if (input.type === 'password') {
        input.type = 'text';
        btn.textContent = '🔒';
      } else {
        input.type = 'password';
        btn.textContent = '👁️';
      }
    }

    // Password strength meter
    function checkPasswordStrength(val) {
      const fill = document.getElementById('strengthFill');
      const text = document.getElementById('strengthText');
      if (!val) {
        fill.style.width = '0%';
        text.textContent = 'Enter at least 6 characters';
        return;
      }
      let score = 0;
      if (val.length >= 6) score += 33;
      if (/[A-Z]/.test(val) && /[0-9]/.test(val)) score += 34;
      if (/[^A-Za-z0-9]/.test(val) || val.length >= 10) score += 33;

      fill.style.width = score + '%';
      if (score < 50) {
        fill.style.backgroundColor = '#ef4444';
        text.textContent = 'Strength: Weak';
        text.style.color = '#ef4444';
      } else if (score < 80) {
        fill.style.backgroundColor = '#f59e0b';
        text.textContent = 'Strength: Moderate';
        text.style.color = '#f59e0b';
      } else {
        fill.style.backgroundColor = '#10b981';
        text.textContent = 'Strength: Strong Ayurvedic Standard';
        text.style.color = '#10b981';
      }
    }

    // Handle Registration Submit
    function handleSignupSubmit(e) {
      e.preventDefault();
      const fullName = document.getElementById('regFullName').value.trim();
      const mobile = document.getElementById('regMobile').value.trim();
      const email = document.getElementById('regEmail').value.trim();
      const password = document.getElementById('regPassword').value;
      const confirmPassword = document.getElementById('regConfirmPassword').value;
      const alertBox = document.getElementById('authAlertBox');

      if (!fullName || !mobile || !email || !password) {
        alertBox.className = 'auth-alert-box error';
        alertBox.textContent = 'Please fill in all required fields.';
        return;
      }

      if (password !== confirmPassword) {
        alertBox.className = 'auth-alert-box error';
        alertBox.textContent = 'Passwords do not match. Please re-enter carefully.';
        return;
      }

      if (password.length < 6) {
        alertBox.className = 'auth-alert-box error';
        alertBox.textContent = 'Password must be at least 6 characters long.';
        return;
      }

      // Save User to Local Storage
      const user = {
        name: fullName,
        email: email,
        phone: '+91 ' + mobile.replace(/[^0-9]/g, ''),
        welcomeCoupon: 'WELCOME10',
        loggedIn: true,
        registeredAt: new Date().toISOString()
      };

      try {
        localStorage.setItem('hh_user', JSON.stringify(user));
        // Preload coupon
        localStorage.setItem('hh_active_coupon', 'WELCOME10');
      } catch (err) {}

      alertBox.className = 'auth-alert-box success';
      alertBox.innerHTML = `<strong>Namaste, ${fullName}!</strong> Your account has been created. 10% coupon <code>WELCOME10</code> is now active. Redirecting...`;

      setTimeout(() => {
        const params = new URLSearchParams(window.location.search);
        const returnUrl = params.get('returnUrl') || 'orders.php';
        window.location.href = returnUrl;
      }, 900);
    }

    // Google Sign Up Simulation
    function handleGoogleSignUp() {
      const user = {
        name: 'Suresh Kumar',
        email: 'suresh.kumar@gmail.com',
        phone: '+91 94943 00800',
        welcomeCoupon: 'WELCOME10',
        loggedIn: true,
        provider: 'google',
        registeredAt: new Date().toISOString()
      };

      try {
        localStorage.setItem('hh_user', JSON.stringify(user));
        localStorage.setItem('hh_active_coupon', 'WELCOME10');
      } catch (err) {}

      const alertBox = document.getElementById('authAlertBox');
      alertBox.className = 'auth-alert-box success';
      alertBox.textContent = 'Google Account linked! 10% discount activated. Redirecting...';

      setTimeout(() => {
        const params = new URLSearchParams(window.location.search);
        window.location.href = params.get('returnUrl') || 'orders.php';
      }, 700);
    }
  </script>

</body>
</html>
