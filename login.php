<?php
/**
 * Healing Hastha - Authentic Ayurvedic Formulations
 * Page: login (Customer Sign In & Account Access)
 * AYUSH Licensed Facility - Hyderabad
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In | Healing Hastha - Authentic Ayurvedic Formulations</title>
  <meta name="description" content="Sign in to your Healing Hastha account to track real-time orders, manage addresses, and access personalized Ayurvedic consultations.">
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
      width: 400px;
      height: 400px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(192, 108, 82, 0.2) 0%, transparent 70%);
      top: -100px;
      right: -100px;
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
      font-size: 40px;
      line-height: 1.25;
      font-weight: 700;
      margin-bottom: 18px;
    }
    .auth-hero-desc {
      font-size: 16px;
      color: #e2e8f0;
      line-height: 1.6;
      max-width: 500px;
      margin-bottom: 40px;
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
      width: 32px;
      height: 32px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.15);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      font-size: 14px;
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
      flex: 1;
      background: #ffffff;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 24px;
    }
    .auth-card {
      width: 100%;
      max-width: 440px;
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

    /* Form Fields */
    .auth-form-group {
      margin-bottom: 18px;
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
      padding: 12px 14px;
      border: 1.5px solid var(--border-color);
      border-radius: 10px;
      font-size: 14.5px;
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

    /* Row actions */
    .auth-row-between {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 22px;
      font-size: 13px;
    }
    .auth-checkbox-label {
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      color: var(--text-body);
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
      margin: 24px 0;
      color: var(--text-muted);
      font-size: 12.5px;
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
      padding: 12px;
      border-radius: 10px;
      background: #ffffff;
      border: 1.5px solid var(--border-color);
      color: var(--text-dark);
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      transition: background 0.2s ease;
      margin-bottom: 12px;
    }
    .btn-google-auth:hover {
      background: #f8fafc;
    }
    .btn-otp-auth {
      width: 100%;
      padding: 12px;
      border-radius: 10px;
      background: rgba(37, 211, 102, 0.1);
      border: 1.5px solid rgba(37, 211, 102, 0.4);
      color: #128c7e;
      font-size: 14px;
      font-weight: 700;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      transition: background 0.2s ease;
    }
    .btn-otp-auth:hover {
      background: rgba(37, 211, 102, 0.18);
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
        <h1 class="auth-hero-title">Experience the Healing Hands of Nature</h1>
        <p class="auth-hero-desc">
          Sign in to access your saved delivery addresses, track live courier shipments, view official tax receipts, and receive direct doctor guidance.
        </p>

        <div class="auth-benefits-list">
          <div class="auth-benefit-item">
            <div class="auth-benefit-icon">📦</div>
            <div>
              <strong>Live Consignment Tracking</strong>
              <span>Track your BlueDart & express air dispatches in real-time.</span>
            </div>
          </div>
          <div class="auth-benefit-item">
            <div class="auth-benefit-icon">🩺</div>
            <div>
              <strong>Doctor Care History</strong>
              <span>Personalized consultations formulated by Dr. B. Masthan Yadav.</span>
            </div>
          </div>
          <div class="auth-benefit-item">
            <div class="auth-benefit-icon">🎁</div>
            <div>
              <strong>Exclusive AYUSH Direct Privileges</strong>
              <span>Fresh manufacturing batch priority and direct member promotions.</span>
            </div>
          </div>
        </div>
      </div>

      <div class="auth-hero-footer">
        © <?php echo date("Y"); ?> Healing Hastha Herbals Pvt. Ltd. Kukatpally, Hyderabad.
      </div>
    </section>

    <!-- Right Sign In Form Pane -->
    <section class="auth-form-pane">
      <div class="auth-card">

        <!-- Tabs -->
        <div class="auth-tabs">
          <a href="login.php" class="auth-tab-btn active">Sign In</a>
          <a href="signup.php" class="auth-tab-btn">Create Account</a>
        </div>

        <div class="auth-header">
          <h2>Welcome Back</h2>
          <p>Please enter your credentials to access your account.</p>
        </div>

        <!-- Alert Notification Box -->
        <div class="auth-alert-box" id="authAlertBox"></div>

        <!-- Sign In Form -->
        <form id="loginForm" onsubmit="handleLoginSubmit(event)">
          <div class="auth-form-group">
            <label class="auth-label" for="userIdentifier">Email Address or Mobile Number</label>
            <div class="auth-input-wrapper">
              <input type="text" id="userIdentifier" class="auth-input" placeholder="name@example.com or 9494300800" required value="suresh.kumar@example.com">
            </div>
          </div>

          <div class="auth-form-group">
            <label class="auth-label" for="userPassword">Password</label>
            <div class="auth-input-wrapper">
              <input type="password" id="userPassword" class="auth-input" placeholder="Enter your password" required value="ayurveda123">
              <button type="button" class="btn-toggle-password" onclick="togglePasswordVisibility('userPassword', this)">👁️</button>
            </div>
          </div>

          <div class="auth-row-between">
            <label class="auth-checkbox-label">
              <input type="checkbox" id="rememberMe" checked>
              <span>Remember me</span>
            </label>
            <a href="javascript:void(0)" class="auth-link" onclick="handleForgotPassword()">Forgot Password?</a>
          </div>

          <button type="submit" class="btn-auth-submit" id="btnSubmitLogin">
            <span>Sign In to Account</span>
            <span>→</span>
          </button>
        </form>

        <div class="auth-divider">
          <span>OR QUICK ACCESS</span>
        </div>

        <!-- Social & OTP Access -->
        <button type="button" class="btn-google-auth" onclick="handleGoogleSignIn()">
          <svg width="18" height="18" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/></svg>
          <span>Continue with Google</span>
        </button>

        <button type="button" class="btn-otp-auth" onclick="handleOtpLogin()">
          <span>💬 Log in via WhatsApp OTP</span>
        </button>

        <p style="text-align: center; font-size: 13.5px; color: var(--text-muted); margin-top: 24px;">
          New to Healing Hastha? <a href="signup.php" class="auth-link">Create an Account</a>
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

    // Handle Form Submit
    function handleLoginSubmit(e) {
      e.preventDefault();
      const identifier = document.getElementById('userIdentifier').value.trim();
      const password = document.getElementById('userPassword').value;
      const alertBox = document.getElementById('authAlertBox');

      if (!identifier || !password) {
        alertBox.className = 'auth-alert-box error';
        alertBox.textContent = 'Please fill in both your email/phone and password.';
        return;
      }

      // Successful simulated login
      let displayName = 'Suresh Kumar';
      if (identifier.includes('@')) {
        const parts = identifier.split('@')[0].split('.');
        displayName = parts.map(p => p.charAt(0).toUpperCase() + p.slice(1)).join(' ');
      }

      const user = {
        name: displayName,
        email: identifier.includes('@') ? identifier : (displayName.toLowerCase().replace(' ', '.') + '@example.com'),
        phone: identifier.includes('@') ? '+91 94943 00800' : identifier,
        loggedIn: true,
        loginDate: new Date().toISOString()
      };

      try {
        localStorage.setItem('hh_user', JSON.stringify(user));
      } catch (err) {}

      alertBox.className = 'auth-alert-box success';
      alertBox.textContent = `Welcome back, ${displayName}! Signing in...`;

      setTimeout(() => {
        // Redirect back to returnUrl or orders/index
        const params = new URLSearchParams(window.location.search);
        const returnUrl = params.get('returnUrl') || 'orders.php';
        window.location.href = returnUrl;
      }, 700);
    }

    // Google Sign In Simulation
    function handleGoogleSignIn() {
      const user = {
        name: 'Suresh Kumar',
        email: 'suresh.kumar@gmail.com',
        phone: '+91 94943 00800',
        loggedIn: true,
        provider: 'google',
        loginDate: new Date().toISOString()
      };
      try {
        localStorage.setItem('hh_user', JSON.stringify(user));
      } catch (err) {}

      const alertBox = document.getElementById('authAlertBox');
      alertBox.className = 'auth-alert-box success';
      alertBox.textContent = 'Google Authentication verified! Redirecting...';

      setTimeout(() => {
        const params = new URLSearchParams(window.location.search);
        window.location.href = params.get('returnUrl') || 'orders.php';
      }, 700);
    }

    // OTP Login
    function handleOtpLogin() {
      const phone = prompt('Enter your 10-digit WhatsApp Mobile Number for instant OTP:', '9494300800');
      if (phone) {
        const otp = prompt(`Enter the 4-digit verification code sent to +91 ${phone}:`, '4829');
        if (otp) {
          const user = {
            name: 'Valued Customer',
            email: 'customer@healinghastha.com',
            phone: '+91 ' + phone,
            loggedIn: true,
            provider: 'whatsapp-otp',
            loginDate: new Date().toISOString()
          };
          try {
            localStorage.setItem('hh_user', JSON.stringify(user));
          } catch (err) {}

          const alertBox = document.getElementById('authAlertBox');
          alertBox.className = 'auth-alert-box success';
          alertBox.textContent = 'OTP Verified successfully! Welcome to Healing Hastha.';
          setTimeout(() => {
            window.location.href = 'orders.php';
          }, 700);
        }
      }
    }

    function handleForgotPassword() {
      const email = prompt('Enter your registered email address to receive password reset instructions:', 'suresh.kumar@example.com');
      if (email) {
        alert(`Password reset instructions have been dispatched to ${email}. Please check your inbox.`);
      }
    }
  </script>

</body>
</html>
