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
  <meta name="description" content="Create your Healing Hastha account to track shipments, manage orders, and access authentic Ayurvedic consultations.">
  <link rel="icon" href="https://healinghastha.com/wp-content/uploads/2025/06/Healing-Hastha-logo.png" type="image/png">

  <!-- Google Fonts: Montserrat (Body) & Times New Roman (Headings) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --brand-forest: #1b4d3e;
      --brand-forest-dark: #0f3329;
      --brand-forest-light: #e8f0ec;
      --brand-terracotta: #E27D60;
      --brand-cream: #fdfaf6;
      --text-main: #1f2937;
      --text-muted: #64748b;
      --border-color: #e5e7eb;
      --font-heading: 'Times New Roman', Georgia, serif;
      --font-body: 'Montserrat', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }

    *, *::before, *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: var(--font-body);
      background-color: var(--brand-cream);
      color: var(--text-main);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      line-height: 1.5;
    }

    /* Universal Announcement Bar */
    .announcement-bar {
      background: #1b4d3e !important;
      color: #ffffff !important;
      font-family: 'Montserrat', sans-serif !important;
      font-size: 13px !important;
      font-weight: 500 !important;
      letter-spacing: 0.3px !important;
      text-align: center !important;
      padding: 9px 16px !important;
      border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
      line-height: 1.4 !important;
    }

    .announcement-bar span {
      color: #fed7aa !important;
    }

    /* Minimal Top Navigation */
    .minimal-nav {
      max-width: 1200px;
      margin: 0 auto;
      width: 100%;
      padding: 20px 24px;
      display: flex;
      justify-content: flex-start;
      align-items: center;
    }

    .back-store-link {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 13px;
      font-weight: 600;
      color: var(--text-muted);
      text-decoration: none;
      transition: color 0.2s;
    }

    .back-store-link:hover {
      color: var(--brand-forest);
    }

    /* Minimal Centered Card Layout */
    .minimal-auth-container {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px 24px 60px;
    }

    .minimal-auth-card {
      width: 100%;
      max-width: 420px;
      background: #ffffff;
      border: 1px solid #ede8e1;
      border-radius: 20px;
      padding: 40px 36px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
      text-align: center;
    }

    .auth-logo-link {
      display: inline-block;
      margin-bottom: 20px;
    }

    .auth-logo-img {
      height: 44px;
      width: auto;
      object-fit: contain;
    }

    .minimal-auth-card h1 {
      font-family: var(--font-heading);
      font-size: 26px;
      font-weight: 600;
      color: var(--brand-forest);
      margin-bottom: 6px;
      letter-spacing: -0.3px;
    }

    .minimal-auth-card p.subtitle {
      font-size: 13.5px;
      color: var(--text-muted);
      margin-bottom: 26px;
    }

    /* Form Fields */
    .minimal-form {
      text-align: left;
    }

    .form-group {
      margin-bottom: 16px;
    }

    .form-label {
      display: block;
      font-size: 12.5px;
      font-weight: 600;
      color: #374151;
      margin-bottom: 6px;
    }

    .input-wrapper {
      position: relative;
    }

    .form-input {
      width: 100%;
      padding: 12px 14px;
      border: 1.5px solid var(--border-color);
      border-radius: 10px;
      font-size: 14px;
      background: #faf8f5;
      color: var(--text-main);
      outline: none;
      transition: all 0.2s ease;
      font-family: inherit;
    }

    .form-input:focus {
      border-color: var(--brand-forest);
      background: #ffffff;
      box-shadow: 0 0 0 3px rgba(27, 77, 62, 0.08);
    }

    .btn-toggle-eye {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: #94a3b8;
      cursor: pointer;
      font-size: 15px;
      padding: 4px;
      line-height: 1;
    }

    /* Primary Submit Button */
    .btn-submit {
      width: 100%;
      margin-top: 8px;
      padding: 13px;
      border-radius: 10px;
      background: var(--brand-forest);
      color: #ffffff;
      font-size: 14.5px;
      font-weight: 600;
      border: none;
      cursor: pointer;
      transition: background 0.2s, transform 0.1s;
    }

    .btn-submit:hover {
      background: var(--brand-forest-dark);
    }

    .btn-submit:active {
      transform: scale(0.99);
    }

    /* Divider */
    .divider {
      display: flex;
      align-items: center;
      margin: 22px 0;
      color: #94a3b8;
      font-size: 12px;
    }

    .divider::before,
    .divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: #e5e7eb;
    }

    .divider span {
      padding: 0 12px;
    }

    /* Google Sign In Button */
    .btn-google {
      width: 100%;
      padding: 11px;
      border-radius: 10px;
      background: #ffffff;
      border: 1.5px solid var(--border-color);
      color: #374151;
      font-size: 13.5px;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      transition: background 0.2s, border-color 0.2s;
    }

    .btn-google:hover {
      background: #f8fafc;
      border-color: #cbd5e1;
    }

    /* Switch link */
    .auth-footer {
      margin-top: 24px;
      font-size: 13px;
      color: var(--text-muted);
    }

    .auth-footer a {
      color: var(--brand-forest);
      font-weight: 600;
      text-decoration: none;
      margin-left: 4px;
    }

    .auth-footer a:hover {
      text-decoration: underline;
    }

    .terms-text {
      font-size: 11px;
      color: #94a3b8;
      margin-top: 18px;
      line-height: 1.4;
    }

    .terms-text a {
      color: var(--text-muted);
      text-decoration: underline;
    }

    /* Notification Alert Box */
    .auth-alert {
      display: none;
      padding: 10px 14px;
      border-radius: 8px;
      font-size: 13px;
      margin-bottom: 16px;
      text-align: left;
    }

    .auth-alert.error {
      display: block;
      background: #fef2f2;
      border: 1px solid #fecaca;
      color: #b91c1c;
    }

    .auth-alert.success {
      display: block;
      background: #f0fdf4;
      border: 1px solid #bbf7d0;
      color: #15803d;
    }

    @media (max-width: 480px) {
      .minimal-auth-card {
        padding: 30px 20px;
        border-radius: 16px;
        box-shadow: none;
        border-color: transparent;
        background: transparent;
      }
      .minimal-auth-container {
        padding: 10px 16px 40px;
      }
    }
  


  </style>
  <style>
    /* Sticky Top Announcement Bar + Dynamic Header Offset */
    .announcement-bar {
      position: sticky !important;
      top: 0 !important;
      z-index: 1001 !important;
    }
    .header {
      position: sticky !important;
      top: var(--hh-ann-h, 34px) !important;
      z-index: 1000 !important;
    }
  </style>
<style id="dm-serif-spacing-fix">
h1, h2, h3, .font-serif, .pdp-faq-header h2, .pdp-cta-banner h2, .tab-content-panel h3, .related-section-header h2, .pdp-reviews-header h2, .founder__title, .home-knowledge__title, .home-testimonials__title {
  font-weight: 400 !important;
  letter-spacing: 0.01em !important;
}
.pdp-product-title, .product-title, .product-title a, .related-card-title, .related-card-title a {
  font-weight: 600 !important;
}
</style>
</head>
<body>

  <!-- Top Announcement Bar (Preserved on all pages) -->
  <div class="announcement-bar">
    🌿 Free Delivery on all prepaid orders above ₹500 • <span>Authentic Classical Ayurveda direct from Valaja</span> • Certified AYUSH Facility
  </div>

  <!-- Minimal Back Link Navigation -->
  <div class="minimal-nav">
    <a href="index.php" class="back-store-link">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <line x1="19" y1="12" x2="5" y2="12"></line>
        <polyline points="12 19 5 12 12 5"></polyline>
      </svg>
      Back to Store
    </a>
  </div>

  <!-- Minimal Form Container -->
  <main class="minimal-auth-container">
    <div class="minimal-auth-card">
      
      <!-- Brand Logo -->
      <a href="index.php" class="auth-logo-link">
        <img src="https://healinghastha.com/wp-content/uploads/2025/06/Healing-Hastha-logo.png" alt="Healing Hastha" class="auth-logo-img">
      </a>

      <!-- Headline -->
      <h1>Create Account</h1>
      <p class="subtitle">Join Healing Hastha for authentic Ayurvedic care</p>

      <!-- Alert Notification Box -->
      <div class="auth-alert" id="authAlert"></div>

      <!-- Minimal Signup Form -->
      <form class="minimal-form" onsubmit="handleSignup(event)">
        <div class="form-group">
          <label class="form-label" for="userName">Full Name</label>
          <input type="text" id="userName" class="form-input" placeholder="Your Name" required autocomplete="name">
        </div>

        <div class="form-group">
          <label class="form-label" for="userContact">Email or Mobile Number</label>
          <input type="text" id="userContact" class="form-input" placeholder="name@example.com or mobile" required autocomplete="username">
        </div>

        <div class="form-group">
          <label class="form-label" for="userPassword">Password</label>
          <div class="input-wrapper">
            <input type="password" id="userPassword" class="form-input" placeholder="At least 6 characters" required autocomplete="new-password">
            <button type="button" class="btn-toggle-eye" onclick="togglePassword()" aria-label="Toggle password visibility">👁️</button>
          </div>
        </div>

        <button type="submit" class="btn-submit">Create Account</button>
      </form>

      <div class="divider">
        <span>or</span>
      </div>

      <!-- Google Sign In -->
      <button type="button" class="btn-google" onclick="handleGoogleSignup()">
        <svg width="18" height="18" viewBox="0 0 24 24">
          <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
          <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
          <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
          <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
        </svg>
        <span>Continue with Google</span>
      </button>

      <!-- Switch to Sign In -->
      <div class="auth-footer">
        Already have an account? <a href="login.php">Sign In</a>
      </div>

      <div class="terms-text">
        By creating an account, you agree to our <a href="contact-us.php">Terms of Service</a> &amp; <a href="contact-us.php">Privacy Policy</a>.
      </div>

    </div>
  </main>

  <script>
    function togglePassword() {
      const input = document.getElementById('userPassword');
      if (input.type === 'password') {
        input.type = 'text';
      } else {
        input.type = 'password';
      }
    }

    function handleSignup(e) {
      e.preventDefault();
      const name = document.getElementById('userName').value.trim();
      const contact = document.getElementById('userContact').value.trim();
      const password = document.getElementById('userPassword').value;
      const alertBox = document.getElementById('authAlert');

      if (!name || !contact || !password) {
        alertBox.className = 'auth-alert error';
        alertBox.textContent = 'Please fill in all fields.';
        return;
      }

      if (password.length < 6) {
        alertBox.className = 'auth-alert error';
        alertBox.textContent = 'Password must be at least 6 characters.';
        return;
      }

      const isEmail = contact.includes('@');
      const user = {
        name: name,
        email: isEmail ? contact : (name.toLowerCase().replace(/\s+/g, '') + '@example.com'),
        phone: !isEmail ? contact : '',
        loggedIn: true,
        registeredAt: new Date().toISOString()
      };

      try {
        localStorage.setItem('hh_user', JSON.stringify(user));
      } catch (err) {}

      alertBox.className = 'auth-alert success';
      alertBox.innerHTML = `<strong>Welcome, ${name}!</strong> Account created successfully. Redirecting...`;

      setTimeout(() => {
        const params = new URLSearchParams(window.location.search);
        const returnUrl = params.get('returnUrl') || 'orders.php';
        window.location.href = returnUrl;
      }, 700);
    }

    function handleGoogleSignup() {
      const user = {
        name: 'Suresh Kumar',
        email: 'suresh.kumar@gmail.com',
        phone: '+91 9000990005',
        loggedIn: true,
        provider: 'google',
        registeredAt: new Date().toISOString()
      };

      try {
        localStorage.setItem('hh_user', JSON.stringify(user));
      } catch (err) {}

      const alertBox = document.getElementById('authAlert');
      alertBox.className = 'auth-alert success';
      alertBox.textContent = 'Google Account connected. Redirecting...';

      setTimeout(() => {
        const params = new URLSearchParams(window.location.search);
        window.location.href = params.get('returnUrl') || 'orders.php';
      }, 600);
    }
  </script>


  <script>
    (function() {
      function syncAnnouncementHeight() {
        var bar = document.querySelector('.announcement-bar');
        if (bar) {
          document.documentElement.style.setProperty('--hh-ann-h', bar.offsetHeight + 'px');
        }
      }
      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', syncAnnouncementHeight);
      } else {
        syncAnnouncementHeight();
      }
      window.addEventListener('resize', syncAnnouncementHeight, { passive: true });
    })();
  </script>

</body>
</html>
