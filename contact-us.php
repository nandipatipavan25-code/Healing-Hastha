<?php
/**
 * Healing Hastha - Authentic Ayurvedic Formulations
 * Page: contact-us
 * AYUSH Licensed Facility - Hyderabad
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us &amp; Ayurvedic Consultation Desk | Healing Hastha</title>
  <meta name="description" content="Get in touch with Healing Hastha Ayurvedic clinic and formulation team. WhatsApp doctor guidance, clinic visit in Kukatpally Hyderabad, and customer support.">
  <link rel="canonical" href="contact-us.php">

  <!-- Fonts: Plus Jakarta Sans (Modern Clinical UI) & Playfair Display (Heritage Accent) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,500;0,600;0,700;0,800;1,400;1,600;1,700&display=swap" rel="stylesheet">

  <style>
    :root {
      --brand-terracotta: #c06c52;
      --brand-terracotta-dark: #a8543b;
      --brand-terracotta-light: #f7ede8;
      --brand-forest: #1b4d3e;
      --brand-forest-dark: #12352b;
      --brand-forest-light: #e8f0ec;
      --brand-cream: #fbf8f3;
      --brand-sand: #ffffff;
      --brand-sand-light: #f8fafc;
      
      --text-main: #23201d;
      --text-body: #4a453e;
      --text-muted: #736c64;
      --border-subtle: #ebdcd0;
      --border-focus: #c06c52;
      
      --radius-sm: 6px;
      --radius-md: 12px;
      --radius-lg: 18px;
      --radius-full: 9999px;
      
      --shadow-sm: 0 2px 8px rgba(35, 32, 29, 0.05);
      --shadow-md: 0 8px 24px rgba(35, 32, 29, 0.08);
      --shadow-lg: 0 16px 36px rgba(35, 32, 29, 0.12);
      
      --font-display: 'Playfair Display', Georgia, serif;
      --font-serif: 'Playfair Display', Georgia, serif;
      --font-heading: 'Playfair Display', Georgia, serif;
      --font-body: 'Manrope', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      --font-sans: 'Manrope', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html, body {
      max-width: 100%;
      overflow-x: clip;
    }

    h1, h2, h3, h4, h5, h6 {
      font-family: var(--font-heading);
    }

    .font-serif {
      font-family: var(--font-serif) !important;
    }

    .font-sans {
      font-family: var(--font-sans) !important;
    }

    body {
      font-family: var(--font-sans);
      background-color: var(--brand-cream);
      color: var(--text-body);
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
    }

    a {
      color: var(--brand-forest);
      text-decoration: none;
    }

    /* Container */
    .hh-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 24px;
    }

    /* Top Announcement Bar */
    .top-announcement-bar {
      background: var(--brand-forest);
      color: #ffffff;
      font-size: 13px;
      font-weight: 600;
      padding: 8px 16px;
      text-align: center;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 16px;
    }

    .top-announcement-bar a {
      color: #fed7aa;
      text-decoration: underline;
    }

    .bar-badge {
      background: #c06c52;
      color: #ffffff;
      font-size: 10px;
      font-weight: 800;
      text-transform: uppercase;
      padding: 2px 8px;
      border-radius: 4px;
    }

    /* Header */
    .header {
      background: #ffffff;
      border-bottom: 1px solid var(--border-subtle);
      position: sticky;
      top: 0;
      z-index: 90;
      box-shadow: 0 2px 10px rgba(0,0,0,0.03);
    }

    .header__container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      height: 74px;
    }

    .header__logo-img {
      height: 44px;
      width: auto;
      display: block;
    }

    .header__nav-desktop {
      display: flex;
      align-items: center;
      gap: 28px;
    }

    .header__nav-link {
      font-size: 14.5px;
      font-weight: 600;
      color: var(--text-main);
      transition: color 0.2s ease;
    }

    .header__nav-link:hover, .header__nav-link.active {
      color: var(--brand-terracotta);
    }

    .header__actions {
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .btn-header-wa {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: #25d366;
      color: #ffffff;
      font-size: 13px;
      font-weight: 700;
      padding: 8px 16px;
      border-radius: 30px;
      transition: transform 0.2s ease;
    }

    .btn-header-wa:hover {
      transform: translateY(-1px);
      color: #ffffff;
    }

    .header__mobile-toggle {
      display: none;
      background: none;
      border: none;
      cursor: pointer;
      color: var(--text-main);
    }

    /* Breadcrumbs */
    .breadcrumb-nav {
      padding: 14px 0;
      font-size: 13px;
      color: var(--text-muted);
    }

    .breadcrumb-nav a {
      color: var(--text-muted);
    }

    .breadcrumb-nav a:hover {
      color: var(--brand-forest);
    }

    .breadcrumb-nav span.curr {
      color: var(--brand-forest);
      font-weight: 700;
    }

    /* Hero Banner */
    .contact-hero {
      text-align: center;
      padding: 36px 0 44px 0;
      max-width: 780px;
      margin: 0 auto;
    }

    .contact-eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: #fdf2e9;
      color: #c06c52;
      font-size: 11.5px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      padding: 4px 14px;
      border-radius: 20px;
      margin-bottom: 14px;
    }

    .contact-hero h1 {
      font-family: var(--font-heading);
      font-size: clamp(30px, 4vw, 40px);
      font-weight: 700;
      color: var(--brand-forest);
      line-height: 1.25;
      margin-bottom: 14px;
      letter-spacing: -0.02em;
    }

    .contact-hero p {
      font-size: 16px;
      color: var(--text-body);
      line-height: 1.6;
    }

    /* 3 Channel Quick Cards */
    .quick-channels-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
      margin-bottom: 48px;
    }

    .channel-card {
      background: #ffffff;
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-lg);
      padding: 26px 22px;
      box-shadow: var(--shadow-sm);
      display: flex;
      flex-direction: column;
      transition: all 0.25s ease;
      position: relative;
    }

    .channel-card:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow-md);
      border-color: #cbd5e1;
    }

    .channel-icon-wrap {
      width: 48px;
      height: 48px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 16px;
    }

    .channel-icon-wrap.wa {
      background: #eafaf1;
      color: #25d366;
    }

    .channel-icon-wrap.phone {
      background: #eef7f2;
      color: var(--brand-forest);
    }

    .channel-icon-wrap.email {
      background: #fdf2e9;
      color: var(--brand-terracotta);
    }

    .channel-card h3 {
      font-family: var(--font-heading);
      font-size: 18px;
      font-weight: 700;
      color: var(--brand-forest);
      margin-bottom: 6px;
    }

    .channel-card-value {
      font-size: 15.5px;
      font-weight: 700;
      color: #111827;
      margin-bottom: 8px;
    }

    .channel-card p {
      font-size: 13px;
      color: var(--text-muted);
      line-height: 1.5;
      margin-bottom: 16px;
      flex-grow: 1;
    }

    .channel-card-action {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 13.5px;
      font-weight: 700;
      color: var(--brand-terracotta);
    }

    .channel-card:hover .channel-card-action {
      color: var(--brand-terracotta-dark);
    }

    /* Main Contact Grid */
    .contact-main-grid {
      display: grid;
      grid-template-columns: 1.15fr 1fr;
      gap: 36px;
      margin-bottom: 56px;
      align-items: start;
    }

    /* Form Card */
    .contact-form-card {
      background: #ffffff;
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-lg);
      padding: 38px 34px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    }

    .contact-form-card h2 {
      font-family: var(--font-heading);
      font-size: clamp(23px, 2.6vw, 27px);
      font-weight: 700;
      color: var(--brand-forest);
      margin-bottom: 8px;
      letter-spacing: -0.015em;
      line-height: 1.3;
    }

    .contact-form-card .form-subtitle {
      font-size: 14.5px;
      line-height: 1.6;
      color: #5f6c72;
      margin-bottom: 28px;
      font-weight: 400;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-label {
      display: flex;
      align-items: center;
      font-size: 13.5px;
      font-weight: 600;
      color: #334155;
      margin-bottom: 7px;
      letter-spacing: 0.01em;
    }

    .req-star {
      color: var(--brand-terracotta);
      font-weight: 700;
      margin-left: 3px;
    }

    .form-input, .form-select, .form-textarea {
      width: 100%;
      border: 1.5px solid #e2e8f0;
      border-radius: 10px;
      font-family: var(--font-sans);
      font-size: 14.5px;
      font-weight: 500;
      color: #1e293b;
      background: #fafaf9;
      transition: all 0.2s ease;
      box-sizing: border-box;
    }

    .form-input, .form-select {
      height: 48px;
      padding: 0 16px;
    }

    .form-select {
      appearance: none;
      -webkit-appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23475569' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 14px center;
      padding-right: 42px;
      cursor: pointer;
    }

    .form-textarea {
      padding: 14px 16px;
      min-height: 120px;
      resize: vertical;
      line-height: 1.6;
    }

    .form-input::placeholder,
    .form-textarea::placeholder {
      color: #94a3b8;
      font-weight: 400;
      font-size: 13.5px;
      font-family: var(--font-sans);
    }

    .form-input:focus, .form-select:focus, .form-textarea:focus {
      outline: none;
      background: #ffffff;
      border-color: var(--brand-forest);
      box-shadow: 0 0 0 3.5px rgba(27, 77, 62, 0.1);
    }

    .form-row-2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }

    .form-privacy-note {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 13px;
      line-height: 1.5;
      color: #64748b;
      margin-bottom: 22px;
    }

    .btn-submit-inquiry {
      width: 100%;
      background: var(--brand-forest);
      color: #ffffff;
      border: none;
      padding: 15px 32px;
      border-radius: 50px;
      font-family: var(--font-sans);
      font-size: 15px;
      font-weight: 700;
      letter-spacing: 0.02em;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      transition: all 0.25s ease;
      box-shadow: 0 4px 14px rgba(27, 77, 62, 0.2);
    }

    .btn-submit-inquiry:hover {
      background: var(--brand-forest-dark);
      transform: translateY(-2px);
      box-shadow: 0 8px 22px rgba(27, 77, 62, 0.28);
    }

    /* Location & Pharmacy Column */
    .contact-details-col {
      display: flex;
      flex-direction: column;
      gap: 24px;
    }

    .clinic-info-card {
      background: #ffffff;
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-lg);
      padding: 28px 26px;
      box-shadow: var(--shadow-sm);
    }

    .clinic-badge {
      display: inline-block;
      font-size: 11px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: var(--brand-forest);
      background: #e8f5e9;
      padding: 3px 10px;
      border-radius: 4px;
      margin-bottom: 12px;
    }

    .clinic-info-card h3 {
      font-family: var(--font-heading);
      font-size: 20px;
      font-weight: 700;
      color: var(--brand-forest);
      margin-bottom: 12px;
    }

    .clinic-address-text {
      font-size: 14px;
      line-height: 1.6;
      color: var(--text-body);
      margin-bottom: 16px;
    }

    .clinic-timings-box {
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: var(--radius-md);
      padding: 14px 16px;
      font-size: 13px;
      margin-bottom: 18px;
    }

    .clinic-timings-box strong {
      color: var(--brand-forest);
      display: block;
      margin-bottom: 4px;
    }

    .btn-directions {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: #fdf2e9;
      color: #c06c52;
      border: 1px solid #ebdcd0;
      padding: 10px 18px;
      border-radius: var(--radius-md);
      font-size: 13.5px;
      font-weight: 700;
      transition: all 0.2s ease;
    }

    .btn-directions:hover {
      background: #c06c52;
      color: #ffffff;
    }

    /* Hyderabad Retail Stores Card */
    .hyd-stores-card {
      background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%);
      border: 1.5px solid #bbf7d0;
      border-radius: var(--radius-lg);
      padding: 26px 24px;
      box-shadow: var(--shadow-sm);
    }

    .hyd-stores-card h3 {
      font-family: var(--font-heading);
      font-size: 18px;
      font-weight: 700;
      color: var(--brand-forest);
      margin-bottom: 10px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .hyd-stores-card p {
      font-size: 13.5px;
      color: var(--text-body);
      line-height: 1.55;
      margin-bottom: 16px;
    }

    .hyd-partner-badges {
      display: flex;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
    }

    .partner-pill {
      background: #ffffff;
      border: 1px solid #cbd5e1;
      padding: 6px 14px;
      border-radius: 20px;
      font-size: 12.5px;
      font-weight: 700;
      color: #334155;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    /* Doctor Assurance Banner */
    .doctor-assurance-banner {
      background: #ffffff;
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-lg);
      padding: 32px 36px;
      margin-bottom: 56px;
      box-shadow: var(--shadow-sm);
      display: flex;
      align-items: center;
      gap: 24px;
    }

    .doctor-assurance-avatar {
      width: 76px;
      height: 76px;
      border-radius: 50%;
      border: 3px solid var(--brand-forest);
      object-fit: cover;
      flex-shrink: 0;
      box-shadow: 0 4px 14px rgba(27,77,62,0.15);
    }

    .doctor-assurance-quote {
      font-family: var(--font-serif);
      font-size: 17px;
      font-style: italic;
      color: var(--brand-forest);
      line-height: 1.6;
      margin-bottom: 8px;
    }

    .doctor-assurance-author {
      font-family: var(--font-heading);
      font-size: 14px;
      font-weight: 700;
      color: var(--brand-terracotta);
    }

    /* FAQ Section */
    .contact-faq-section {
      margin-bottom: 64px;
    }

    .contact-faq-section h2 {
      text-align: center;
      font-family: var(--font-heading);
      font-size: clamp(24px, 3.5vw, 30px);
      font-weight: 700;
      color: var(--brand-forest);
      margin-bottom: 32px;
    }

    .faq-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 18px;
    }

    .faq-item {
      background: #ffffff;
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-md);
      padding: 22px 24px;
      box-shadow: var(--shadow-sm);
    }

    .faq-item h4 {
      font-family: var(--font-heading);
      font-size: 16px;
      font-weight: 700;
      color: var(--brand-forest);
      margin-bottom: 8px;
    }

    .faq-item p {
      font-size: 13.5px;
      color: var(--text-body);
      line-height: 1.6;
    }

    /* Footer */
    .site-footer {
      background: #143e32;
      color: #cbd5e1;
      padding: 60px 0 28px 0;
      font-size: 14px;
      line-height: 1.6;
      border-top: 1px solid rgba(255, 255, 255, 0.08);
      position: relative;
      z-index: 10;
    }

    .footer-grid-exact {
      display: grid;
      grid-template-columns: 1.4fr 1fr 1.3fr 1.3fr;
      gap: 36px;
      margin-bottom: 48px;
    }

    .footer-col-exact h4 {
      font-family: var(--font-heading);
      font-size: 16px;
      font-weight: 700;
      color: #ffffff;
      margin-bottom: 18px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .footer-links-list, .footer-products-list {
      list-style: none;
    }

    .footer-links-list li, .footer-products-list li {
      margin-bottom: 10px;
    }

    .footer-links-list a, .footer-products-list a {
      color: #cbd5e1;
      font-size: 13.5px;
      transition: color 0.2s ease;
    }

    .footer-links-list a:hover, .footer-products-list a:hover {
      color: #ffffff;
      text-decoration: underline;
    }

    .footer-contact-item {
      display: flex;
      gap: 12px;
      margin-bottom: 14px;
      font-size: 13.5px;
    }

    .footer-contact-item svg {
      color: #fed7aa;
      flex-shrink: 0;
      margin-top: 2px;
    }

    .footer-contact-item a {
      color: #ffffff;
      font-weight: 600;
    }

    .footer-trust-micro-strip {
      text-align: center;
      padding: 16px 0;
      border-top: 1px solid rgba(255, 255, 255, 0.08);
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      font-size: 13px;
      color: #94a3b8;
      margin-bottom: 24px;
    }

    .footer-bottom-exact {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 16px;
      font-size: 12.5px;
      color: #94a3b8;
    }

    .footer-legal-links {
      display: flex;
      gap: 18px;
    }

    .footer-legal-links a {
      color: #94a3b8;
    }

    .footer-legal-links a:hover {
      color: #ffffff;
    }

    /* Floating WhatsApp Button */
    .floating-wa-btn-exact {
      position: fixed;
      bottom: 24px;
      right: 24px;
      width: 54px;
      height: 54px;
      background: #25d366;
      color: #ffffff;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 18px rgba(37, 211, 102, 0.4);
      z-index: 99;
      transition: transform 0.2s ease;
    }

    .floating-wa-btn-exact:hover {
      transform: scale(1.08);
    }

    /* Responsive */
    @media (max-width: 991px) {
      .header__nav-desktop { display: none; }
      .header__mobile-toggle { display: block; }
      .quick-channels-grid { grid-template-columns: 1fr; }
      .contact-main-grid { grid-template-columns: 1fr; }
      .faq-grid { grid-template-columns: 1fr; }
      .footer-grid-exact { grid-template-columns: 1fr 1fr; }
    }

    @media (max-width: 600px) {
      .footer-grid-exact { grid-template-columns: 1fr; }
      .form-row-2 { grid-template-columns: 1fr; }
      .contact-hero h1 { font-size: 28px; }
      .doctor-assurance-banner { flex-direction: column; text-align: center; }
    }
  
    /* Unified Capsule Pill Navigation Bar (Identical Across Entire Site) */
    .header {
      background: rgba(255, 255, 255, 0.98) !important;
      backdrop-filter: blur(12px) !important;
      position: sticky !important;
      top: 0 !important;
      z-index: 1000 !important;
      border-bottom: 1px solid #e8e3dc !important;
      padding: 0 24px !important;
      transition: all 0.3s ease !important;
    }
    .header__container {
      max-width: 1300px !important;
      margin: 0 auto !important;
      height: 76px !important;
      display: flex !important;
      align-items: center !important;
      justify-content: space-between !important;
      gap: 20px !important;
      padding: 0 !important;
    }
    .header__logo-link {
      display: flex !important;
      align-items: center !important;
      text-decoration: none !important;
    }
    .header__logo-img {
      height: 48px !important;
      width: auto !important;
      object-fit: contain !important;
    }
    .header__nav-desktop {
      display: flex !important;
      align-items: center !important;
      gap: 6px !important;
      background: transparent !important;
      padding: 5px 8px !important;
      border-radius: 9999px !important;
      border: none !important;
      box-shadow: none !important;
    }
    .header__nav-desktop .nav-link-custom {
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      padding: 7px 18px !important;
      border-radius: 9999px !important;
      font-size: 13.5px !important;
      font-weight: 600 !important;
      color: #4b5563 !important;
      text-decoration: none !important;
      transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
      position: relative !important;
      line-height: 1.2 !important;
    }
    .header__nav-desktop .nav-link-custom::after {
      display: none !important;
    }
    .header__nav-desktop .nav-link-custom:hover:not(.active) {
      color: var(--brand-forest, #1B4D3E) !important;
      background: rgba(27, 77, 62, 0.08) !important;
    }
    .header__nav-desktop .nav-link-custom.active {
      background: var(--brand-forest, #1B4D3E) !important;
      color: #ffffff !important;
      font-weight: 700 !important;
      box-shadow: 0 2px 10px rgba(27, 77, 62, 0.28) !important;
    }
    .header__actions {
      display: flex !important;
      align-items: center !important;
      gap: 16px !important;
    }
    .header__cart-btn {
      position: relative !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      width: 44px !important;
      height: 44px !important;
      border-radius: 50% !important;
      background: #f4efe9 !important;
      color: var(--brand-forest, #1B4D3E) !important;
      text-decoration: none !important;
      border: none !important;
      cursor: pointer !important;
      transition: all 0.2s ease !important;
    }
    .header__cart-btn:hover {
      background: var(--brand-forest, #1B4D3E) !important;
      color: #ffffff !important;
      transform: translateY(-1px) !important;
    }
    .header__cart-badge {
      position: absolute !important;
      top: -2px !important;
      right: -2px !important;
      background: var(--brand-terracotta, #e27d60) !important;
      color: #ffffff !important;
      font-size: 11px !important;
      font-weight: 800 !important;
      height: 20px !important;
      min-width: 20px !important;
      border-radius: 10px !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      padding: 0 5px !important;
      border: 2px solid #ffffff !important;
      box-shadow: 0 2px 6px rgba(0,0,0,0.15) !important;
    }
    .header__mobile-toggle {
      display: none !important;
      background: none !important;
      border: none !important;
      color: var(--brand-forest, #1b4d3e) !important;
      cursor: pointer !important;
      padding: 8px !important;
    }
    @media (max-width: 768px) {
      .header__nav-desktop {
        display: none !important;
      }
      .header__mobile-toggle {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
      }
    }
    .mobile-nav-overlay {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0,0,0,0.5);
      z-index: 10000;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s ease;
    }
    .mobile-nav-overlay.active {
      opacity: 1;
      visibility: visible;
    }
    .mobile-nav-drawer {
      position: fixed;
      top: 0;
      left: 0;
      width: 300px;
      max-width: 85vw;
      height: 100%;
      background: #ffffff;
      z-index: 10001;
      transform: translateX(-100%);
      transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
      display: flex;
      flex-direction: column;
      box-shadow: 5px 0 25px rgba(0,0,0,0.15);
    }
    .mobile-nav-drawer.active {
      transform: translateX(0);
    }
    .mobile-nav-header {
      padding: 20px 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid #f0ede8;
    }
    .mobile-nav-links {
      padding: 24px 16px;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    .mobile-nav-item {
      display: block;
      padding: 12px 18px;
      font-size: 15px;
      font-weight: 600;
      color: #334155;
      text-decoration: none;
      border-radius: 10px;
      transition: all 0.2s ease;
    }
    .mobile-nav-item:hover {
      background: #f8faf8;
      color: var(--brand-forest, #1b4d3e);
    }
    .mobile-nav-item.active {
      background: var(--brand-forest, #1b4d3e) !important;
      color: #ffffff !important;
      font-weight: 700;
    }

  /* Cart Drawer Modal */
    .cart-drawer-overlay {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.55);
      backdrop-filter: blur(4px);
      z-index: 2000;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .cart-drawer-overlay.active {
      opacity: 1;
      visibility: visible;
    }
    .cart-drawer {
      position: fixed;
      top: 0;
      right: 0;
      width: 440px;
      max-width: 92vw;
      height: 100%;
      background: #ffffff;
      z-index: 2001;
      box-shadow: -8px 0 32px rgba(0, 0, 0, 0.18);
      transform: translateX(100%);
      transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
      display: flex;
      flex-direction: column;
    }
    .cart-drawer.active {
      transform: translateX(0);
    }
    .cart-drawer-header {
      background: var(--brand-forest);
      color: #ffffff;
      padding: 20px 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .cart-drawer-header h3 {
      color: #ffffff !important;
      font-family: var(--font-heading) !important;
      font-size: 20px !important;
      font-weight: 700 !important;
      margin: 0 !important;
    }
    .cart-drawer-close {
      background: none !important;
      border: none !important;
      color: #ffffff !important;
      font-size: 28px !important;
      cursor: pointer !important;
      line-height: 1 !important;
    }
    .cart-free-shipping-bar {
      background: #f0fdf4;
      padding: 10px 24px;
      border-bottom: 1px solid #dcfce7;
      font-size: 12.5px;
      color: #166534;
    }
    .free-shipping-progress {
      height: 4px;
      background: #e2e8f0;
      border-radius: 2px;
      margin-top: 6px;
      overflow: hidden;
    }
    .free-shipping-progress-fill {
      height: 100%;
      background: #16a34a;
      transition: width 0.3s ease;
    }
    .cart-drawer-body {
      padding: 20px 24px;
      flex-grow: 1;
      overflow-y: auto;
    }
    .cart-drawer-footer {
      padding: 20px 24px;
      background: #faf8f5;
      border-top: 1px solid #ede8e1;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    .cart-total-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 16px;
      font-weight: 600;
      color: #1c1917;
    }
    .btn-checkout-direct {
      display: block !important;
      width: 100% !important;
      padding: 14px 20px !important;
      background: var(--brand-forest) !important;
      color: #ffffff !important;
      text-align: center !important;
      font-weight: 700 !important;
      border-radius: 8px !important;
      text-decoration: none !important;
      font-size: 15px !important;
      transition: background 0.2s ease !important;
      box-shadow: 0 2px 6px rgba(27, 77, 62, 0.25) !important;
    }
    .btn-checkout-direct:hover {
      background: #14382d !important;
      color: #ffffff !important;
    }

    /* Cart Item Card */
    .cart-item-row {
      display: flex;
      gap: 14px;
      padding: 14px 0;
      border-bottom: 1px solid #f0ede8;
      align-items: center;
    }
    .cart-item-img {
      width: 60px;
      height: 60px;
      border-radius: 8px;
      object-fit: contain;
      background: #fbf9f6;
      border: 1px solid #ede8e1;
    }
    .cart-item-info {
      flex-grow: 1;
    }
    .cart-item-title {
      font-size: 13.5px;
      font-weight: 700;
      color: var(--brand-forest);
      margin-bottom: 4px;
      line-height: 1.3;
    }
    .cart-item-price {
      font-size: 14px;
      font-weight: 800;
      color: var(--brand-terracotta);
    }
    .cart-item-remove {
      background: none;
      border: none;
      color: #94a3b8;
      cursor: pointer;
      font-size: 18px;
      padding: 4px;
      transition: color 0.2s;
    }
    .cart-item-remove:hover {
      color: #ef4444;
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


    /* Smooth Section Scroll Reveal Effect */
    .hh-reveal-ready .hh-scroll-reveal {
      opacity: 0;
      transform: translateY(26px);
      transition: opacity 0.65s cubic-bezier(0.16, 1, 0.3, 1), transform 0.65s cubic-bezier(0.16, 1, 0.3, 1);
      will-change: opacity, transform;
    }
    .hh-reveal-ready .hh-scroll-reveal.is-visible {
      opacity: 1;
      transform: translateY(0);
    }
    @media (prefers-reduced-motion: reduce) {
      .hh-reveal-ready .hh-scroll-reveal {
        opacity: 1;
        transform: none;
        transition: none;
      }
    }

  
    /* ================= BUTTON LIQUID FILLING HOVER EFFECT ================= */
    .btn-view-product,
    .btn-add-cart-primary,
    .btn-card-add-cart,
    .btn-brand-terracotta,
    .btn-outline-brand-forest,
    .btn-pdp-cta-primary,
    .btn-pdp-cta-secondary,
    .btn-browse-all-remedies,
    .btn-help-contact,
    .founder__cta-btn {
      position: relative !important;
      overflow: hidden !important;
      z-index: 1 !important;
      isolation: isolate;
    }
    .btn-view-product > *,
    .btn-add-cart-primary > *,
    .btn-card-add-cart > *,
    .btn-brand-terracotta > *,
    .btn-outline-brand-forest > *,
    .btn-pdp-cta-primary > *,
    .btn-pdp-cta-secondary > *,
    .btn-browse-all-remedies > *,
    .btn-help-contact > *,
    .founder__cta-btn > * {
      position: relative;
      z-index: 2;
    }
    .btn-view-product::before,
    .btn-add-cart-primary::before,
    .btn-card-add-cart::before,
    .btn-brand-terracotta::before,
    .btn-outline-brand-forest::before,
    .btn-pdp-cta-primary::before,
    .btn-pdp-cta-secondary::before,
    .btn-browse-all-remedies::before,
    .btn-help-contact::before,
    .founder__cta-btn::before {
      content: "" !important;
      position: absolute !important;
      left: -15% !important;
      top: auto !important;
      bottom: -175% !important;
      width: 130% !important;
      height: 210% !important;
      border-radius: 42% 45% 0 0 !important;
      z-index: 1 !important;
      pointer-events: none !important;
      transition: bottom 0.52s cubic-bezier(0.22, 1, 0.36, 1), transform 0.6s ease !important;
      transform: rotate(-4deg);
    }
    .btn-view-product:hover::before,
    .btn-add-cart-primary:hover::before,
    .btn-card-add-cart:hover::before,
    .btn-brand-terracotta:hover::before,
    .btn-outline-brand-forest:hover::before,
    .btn-pdp-cta-primary:hover::before,
    .btn-pdp-cta-secondary:hover::before,
    .btn-browse-all-remedies:hover::before,
    .btn-help-contact:hover::before,
    .founder__cta-btn:hover::before {
      bottom: -22% !important;
      transform: rotate(3deg);
    }
    /* Liquid Colors per Button Variant */
    .btn-view-product::before,
    .btn-outline-brand-forest::before,
    .btn-browse-all-remedies::before {
      background: var(--brand-forest, #1b4d3e) !important;
    }
    .btn-view-product:hover,
    .btn-outline-brand-forest:hover,
    .btn-browse-all-remedies:hover {
      color: #ffffff !important;
      border-color: var(--brand-forest, #1b4d3e) !important;
    }
    .btn-add-cart-primary::before,
    .btn-card-add-cart::before,
    .btn-brand-terracotta::before,
    .btn-pdp-cta-primary::before,
    .btn-help-contact::before,
    .founder__cta-btn::before {
      background: var(--brand-forest, #1b4d3e) !important;
    }
    .btn-add-cart-primary.in-cart::before {
      background: #0f3329 !important;
    }
    .btn-pdp-cta-secondary::before {
      background: rgba(255, 255, 255, 0.22) !important;
    }
    @media (prefers-reduced-motion: reduce) {
      .btn-view-product::before,
      .btn-add-cart-primary::before,
      .btn-card-add-cart::before,
      .btn-brand-terracotta::before,
      .btn-outline-brand-forest::before,
      .btn-pdp-cta-primary::before,
      .btn-pdp-cta-secondary::before,
      .btn-browse-all-remedies::before,
      .btn-help-contact::before,
      .founder__cta-btn::before {
        transition: none !important;
      }
    }

  


  </style>
<style id="unified-navbar-styles">

    /* ==========================================================
       UNIFIED HEADER & NAVIGATION BAR STYLES (EXACT ACROSS ALL PAGES)
       ========================================================== */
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

    .header {
      background: rgba(255, 255, 255, 0.98) !important;
      backdrop-filter: blur(12px) !important;
      -webkit-backdrop-filter: blur(12px) !important;
      position: sticky !important;
      top: 0 !important;
      z-index: 1000 !important;
      border-bottom: 1px solid #e8e3dc !important;
      padding: 0 24px !important;
      margin: 0 !important;
      width: 100% !important;
      box-sizing: border-box !important;
      transition: all 0.3s ease !important;
    }
    .header__container {
      max-width: 1300px !important;
      margin: 0 auto !important;
      height: 76px !important;
      display: flex !important;
      align-items: center !important;
      justify-content: space-between !important;
      gap: 20px !important;
      padding: 0 !important;
      box-sizing: border-box !important;
    }
    .header__logo-link {
      display: flex !important;
      align-items: center !important;
      text-decoration: none !important;
      flex-shrink: 0 !important;
    }
    .header__logo-img {
      height: 48px !important;
      width: auto !important;
      object-fit: contain !important;
    }
    .header__nav-desktop {
      display: flex !important;
      align-items: center !important;
      gap: 6px !important;
      background: transparent !important;
      padding: 5px 8px !important;
      border-radius: 9999px !important;
      border: none !important;
      box-shadow: none !important;
      box-sizing: border-box !important;
    }
    .header__nav-desktop .nav-link-custom {
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      padding: 7px 18px !important;
      border-radius: 9999px !important;
      font-size: 13.5px !important;
      font-weight: 600 !important;
      color: #4b5563 !important;
      text-decoration: none !important;
      transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
      position: relative !important;
      line-height: 1.2 !important;
      white-space: nowrap !important;
      border: none !important;
      outline: none !important;
      box-sizing: border-box !important;
    }
    .header__nav-desktop .nav-link-custom::after {
      display: none !important;
      content: none !important;
    }
    .header__nav-desktop .nav-link-custom:hover:not(.active) {
      color: var(--brand-forest, #1B4D3E) !important;
      background: rgba(27, 77, 62, 0.08) !important;
      transform: none !important;
    }
    .header__nav-desktop .nav-link-custom.active {
      background: var(--brand-forest, #1B4D3E) !important;
      color: #ffffff !important;
      font-weight: 700 !important;
      box-shadow: 0 2px 10px rgba(27, 77, 62, 0.28) !important;
      transform: none !important;
    }
    .header__actions {
      display: flex !important;
      align-items: center !important;
      gap: 16px !important;
      flex-shrink: 0 !important;
    }
    .header__account-btn {
      display: inline-flex !important;
      align-items: center !important;
      gap: 6px !important;
      padding: 7px 14px !important;
      border-radius: 9999px !important;
      background: transparent !important;
      border: 1px solid #d1d5db !important;
      color: #374151 !important;
      font-size: 13px !important;
      font-weight: 600 !important;
      text-decoration: none !important;
      transition: all 0.2s ease !important;
      white-space: nowrap !important;
      line-height: 1.2 !important;
    }
    .header__account-btn:hover {
      background: #f3f4f6 !important;
      border-color: #9ca3af !important;
      color: var(--brand-forest, #1B4D3E) !important;
    }
    .header__cart-btn {
      position: relative !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      width: 44px !important;
      height: 44px !important;
      border-radius: 50% !important;
      background: #f4efe9 !important;
      color: var(--brand-forest, #1B4D3E) !important;
      text-decoration: none !important;
      border: none !important;
      cursor: pointer !important;
      transition: all 0.2s ease !important;
      flex-shrink: 0 !important;
      padding: 0 !important;
    }
    .header__cart-btn:hover {
      background: var(--brand-forest, #1B4D3E) !important;
      color: #ffffff !important;
      transform: translateY(-1px) !important;
    }
    .header__cart-badge {
      position: absolute !important;
      top: -2px !important;
      right: -2px !important;
      background: var(--brand-terracotta, #e27d60) !important;
      color: #ffffff !important;
      font-size: 11px !important;
      font-weight: 800 !important;
      height: 20px !important;
      min-width: 20px !important;
      border-radius: 10px !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      padding: 0 5px !important;
      border: 2px solid #ffffff !important;
      box-shadow: 0 2px 6px rgba(0,0,0,0.15) !important;
    }
    .header__mobile-toggle {
      display: none !important;
      background: none !important;
      border: none !important;
      color: var(--brand-forest, #1B4D3E) !important;
      cursor: pointer !important;
      padding: 8px !important;
    }
    .mobile-nav-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.5);
      backdrop-filter: blur(4px);
      z-index: 1998;
      display: none;
      opacity: 0;
      transition: opacity 0.3s ease;
    }
    .mobile-nav-overlay.active {
      display: block;
      opacity: 1;
    }
    .mobile-nav-drawer {
      position: fixed;
      top: 0;
      left: 0;
      width: 300px;
      max-width: 85vw;
      height: 100vh;
      background: #ffffff;
      box-shadow: 4px 0 24px rgba(0,0,0,0.15);
      z-index: 1999;
      transform: translateX(-100%);
      transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
      display: flex;
      flex-direction: column;
    }
    .mobile-nav-drawer.active {
      transform: translateX(0);
    }
    .mobile-nav-header {
      padding: 20px 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid #f1f5f9;
    }
    .mobile-nav-links {
      display: flex;
      flex-direction: column;
      padding: 16px 0;
      overflow-y: auto;
    }
    .mobile-nav-item {
      padding: 14px 24px;
      font-size: 15px;
      font-weight: 600;
      color: #334155;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 12px;
      transition: all 0.2s ease;
    }
    .mobile-nav-item:hover {
      background: #f8fafc;
      color: var(--brand-forest, #1B4D3E);
    }
    .mobile-nav-item.active {
      background: var(--brand-forest, #1B4D3E) !important;
      color: #ffffff !important;
    }
    @media (max-width: 1024px) {
      .header__nav-desktop {
        display: none !important;
      }
      .header__mobile-toggle {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
      }
      .header__account-text {
        display: none !important;
      }
      .header__account-btn {
        padding: 7px !important;
        border-radius: 50% !important;
        width: 36px !important;
        height: 36px !important;
        justify-content: center !important;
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
</head>
<body>

    <!-- Top Announcement Bar -->
  <div class="announcement-bar">
    🌿 Free Delivery on all prepaid orders above ₹500 • <span>Authentic Classical Ayurveda direct from Valaja</span> • Certified AYUSH Facility
  </div>

  <header class="header">
    <div class="header__container">
      <!-- Mobile Menu Toggle Button -->
      <button class="header__mobile-toggle" id="mobile-menu-open-btn" onclick="openMobileNav()" aria-label="Toggle Navigation Menu">
        <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round">
          <line x1="3" y1="12" x2="21" y2="12"></line>
          <line x1="3" y1="6" x2="21" y2="6"></line>
          <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
      </button>

      <!-- Brand Logo -->
      <a href="index.php" class="header__logo-link">
        <img src="https://healinghastha.com/wp-content/uploads/2025/06/Healing-Hastha-logo.png" alt="Healing Hastha" class="header__logo-img" width="180" height="50" fetchpriority="high" decoding="async">
      </a>

      <!-- Desktop Navigation Links (Capsule Pill Style) -->
      <nav class="header__nav-desktop">
        <a href="index.php" class="nav-link-custom">Home</a>
        <a href="our-products.php" class="nav-link-custom">Products</a>
        <a href="our-story.php" class="nav-link-custom">Our Story</a>
        <a href="knowledge-hub.php" class="nav-link-custom">Knowledge Hub</a>
        <a href="orders.php" class="nav-link-custom">Orders</a>
        <a href="contact-us.php" class="nav-link-custom active">Contact</a>
      </nav>

      <!-- Header Actions -->
      <div class="header__actions">
        <!-- Account / Sign In Action -->
        <a href="login.php" class="header__account-btn" id="headerUserBtn" title="Account / Sign In">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
            <circle cx="12" cy="7" r="4"></circle>
          </svg>
          <span class="header__account-text" id="headerUserName">Sign In</span>
        </a>
        <button type="button" class="header__cart-btn" onclick="openCart()" aria-label="Shopping cart">
          <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
          </svg>
          <span data-cart-badge class="header__cart-badge">0</span>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Nav Drawer -->
  <div class="mobile-nav-overlay" id="mobileNavOverlay" onclick="closeMobileNav()"></div>
  <aside class="mobile-nav-drawer" id="mobileNavDrawer" aria-label="Mobile Navigation Drawer">
    <div class="mobile-nav-header">
      <img src="https://healinghastha.com/wp-content/uploads/2025/06/Healing-Hastha-logo.png" alt="Healing Hastha" style="height: 38px;">
      <button type="button" class="mobile-nav-close" onclick="closeMobileNav()" aria-label="Close Navigation" style="background:none; border:none; font-size:28px; cursor:pointer;">&times;</button>
    </div>
    <nav class="mobile-nav-links">
      <a href="index.php" class="mobile-nav-item">🏠 Home</a>
      <a href="our-products.php" class="mobile-nav-item">🌿 Our Herbal Products</a>
      <a href="our-story.php" class="mobile-nav-item">🩺 Our Story (Dr. Masthan)</a>
      <a href="knowledge-hub.php" class="mobile-nav-item">📖 Knowledge Hub</a>
      <a href="orders.php" class="mobile-nav-item">📦 My Orders</a>
      <a href="contact-us.php" class="mobile-nav-item active">📞 Contact Us</a>
      <a href="login.php" class="mobile-nav-item" id="mobileAccountLink">👤 Sign In / Register</a>
    </nav>
  </aside>

  <!-- Mobile Nav Drawer -->
  <div class="mobile-nav-overlay" id="mobileNavOverlay" onclick="closeMobileNav()"></div>
  <aside class="mobile-nav-drawer" id="mobileNavDrawer" aria-label="Mobile Navigation Drawer">
    <div class="mobile-nav-header">
      <img src="https://healinghastha.com/wp-content/uploads/2025/06/Healing-Hastha-logo.png" alt="Healing Hastha" style="height: 38px;">
      <button type="button" class="mobile-nav-close" onclick="closeMobileNav()" aria-label="Close Navigation" style="background:none; border:none; font-size:28px; cursor:pointer;">&times;</button>
    </div>
    <nav class="mobile-nav-links">
      <a href="index.php" class="mobile-nav-item">🏠 Home</a>
      <a href="our-products.php" class="mobile-nav-item">🌿 Our Herbal Products</a>
      <a href="our-story.php" class="mobile-nav-item">🩺 Our Story (Dr. Masthan)</a>
      <a href="knowledge-hub.php" class="mobile-nav-item">📖 Knowledge Hub</a>
      <a href="orders.php" class="mobile-nav-item">📦 My Orders</a>
      <a href="contact-us.php" class="mobile-nav-item active">📞 Contact Us</a>
          <a href="login.php" class="mobile-nav-item" id="mobileAccountLink">👤 Sign In / Register</a>
</nav>
  </aside>


  <!-- Breadcrumb -->
  <div class="breadcrumb-nav">
    <div class="hh-container">
      <a href="index.php">Home</a> &rsaquo; <span class="curr">Contact Us</span>
    </div>
  </div>

  <main>
    <div class="hh-container">
      
      <!-- Hero Section -->
      <section class="contact-hero">
        <span class="contact-eyebrow">🌿 Direct Ayurvedic Consultation &amp; Care</span>
        <h1>We're Here For Your Healing Journey</h1>
        <p>Have questions about dosage, active botanical formulations, or clinic appointments? Connect directly with Dr. B. Masthan Yadav's clinical care team in Hyderabad.</p>
      </section>

      <!-- 3 Quick Channels Grid -->
      <div class="quick-channels-grid">
        <div class="channel-card">
          <div class="channel-icon-wrap wa">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2M12.05 3.67C14.25 3.67 16.31 4.53 17.87 6.09C19.42 7.65 20.28 9.72 20.28 11.92C20.28 16.46 16.58 20.15 12.04 20.15C10.56 20.15 9.11 19.76 7.85 19L7.55 18.83L4.43 19.65L5.26 16.61L5.06 16.29C4.24 14.99 3.81 13.47 3.81 11.91C3.81 7.37 7.5 3.67 12.05 3.67Z"/></svg>
          </div>
          <h3>Direct WhatsApp Support</h3>
          <div class="channel-card-value">+91 9000990005</div>
          <p>Instant guidance on product selection, dosage, order dispatch, and prescription review.</p>
          <a href="https://wa.me/919000990005?text=Hello%20Healing%20Hastha%20Team,%20I%20would%20like%20guidance%20on%20products" target="_blank" rel="noopener" class="channel-card-action">
            <span>Message on WhatsApp</span> &rarr;
          </a>
        </div>

        <div class="channel-card">
          <div class="channel-icon-wrap phone">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          </div>
          <h3>Helpline &amp; Appointments</h3>
          <div class="channel-card-value">+91 9000990005</div>
          <p>Mon &ndash; Sat: 9:30 AM &ndash; 7:30 PM IST. Direct phone assistance for clinic appointments.</p>
          <a href="tel:+919000990005" class="channel-card-action">
            <span>Call Clinic Desk</span> &rarr;
          </a>
        </div>

        <div class="channel-card">
          <div class="channel-icon-wrap email">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
          </div>
          <h3>Official Email Desk</h3>
          <div class="channel-card-value">products@healinghastha.com</div>
          <p>For patient case histories, wholesale distribution, or pharmacy partner inquiries.</p>
          <a href="mailto:products@healinghastha.com" class="channel-card-action">
            <span>Send Email</span> &rarr;
          </a>
        </div>
      </div>

      <!-- Main 2-Column Section -->
      <div class="contact-main-grid">
        
        <!-- Left: Form -->
        <div class="contact-form-card">
          <h2>Send a Message to Vaidya Team</h2>
          <p class="form-subtitle">Fill out the form below and Dr. Masthan's clinical team will get back to you within 24 hours.</p>

          <form id="contactForm" onsubmit="handleContactSubmit(event)">
            <div class="form-row-2">
              <div class="form-group">
                <label class="form-label">Full Name <span class="req-star">*</span></label>
                <input type="text" class="form-input" required placeholder="e.g. Ramesh Kumar">
              </div>
              <div class="form-group">
                <label class="form-label">Phone / WhatsApp Number <span class="req-star">*</span></label>
                <input type="tel" class="form-input" required placeholder="e.g. 9876543210">
              </div>
            </div>

            <div class="form-row-2">
              <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" class="form-input" placeholder="e.g. ramesh@gmail.com">
              </div>
              <div class="form-group">
                <label class="form-label">Purpose of Inquiry</label>
                <select class="form-select">
                  <option value="guidance">Product Usage &amp; Dosage Guidance</option>
                  <option value="tracking">Order Tracking &amp; Delivery Status</option>
                  <option value="appointment">Clinic Consultation Appointment</option>
                  <option value="pharmacy">Apollo &amp; MedPlus Hyderabad Inquiries</option>
                  <option value="bulk">Retail &amp; Bulk Distribution</option>
                </select>
              </div>
            </div>

            <div class="form-group">
              <label class="form-label">Specific Product of Interest</label>
              <select class="form-select">
                <option value="relx">Relx Oil (Tension &amp; Stress Roll-On)</option>
                <option value="drmaya">Dr. MAYA Pain Relief Oil (Joint &amp; Arthritis)</option>
                <option value="sleep8">Sleep 8 Pain Relief Balm (50g)</option>
                <option value="kaidarya">Kaidarya Herbal Hair Oil</option>
                <option value="sixe">Six-E Herbal Vitality Capsules</option>
                <option value="tytus">Tytus Slim Metabolism Powder</option>
                <option value="uclean">U-Clean Herbal Cleanser</option>
                <option value="ekhamukhi">Ekhamukhi Classical Remedy</option>
                <option value="general">General Ayurvedic Consultation</option>
              </select>
            </div>

            <div class="form-group">
              <label class="form-label">Your Message or Health Condition</label>
              <textarea class="form-textarea" placeholder="Describe symptoms, duration of problem, or questions about authentic Taila Pakavidhi formulations..."></textarea>
            </div>

            <div class="form-privacy-note">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
              <span>100% Medical Privacy Guaranteed. Your details are never shared with third parties.</span>
            </div>

            <button type="submit" class="btn-submit-inquiry" id="submitBtn">
              <span>Send Inquiry to Vaidya Team</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
          </form>

          <div id="formSuccessMessage" style="display:none; background:#ecfdf5; border:1.5px solid #a7f3d0; border-radius:12px; padding:20px; text-align:center; margin-top:20px;">
            <div style="font-size:24px; margin-bottom:6px;">🌿</div>
            <h4 style="color:#065f46; font-size:17px; font-weight:800; margin-bottom:4px;">Inquiry Received Successfully!</h4>
            <p style="color:#047857; font-size:13.5px; margin:0;">Our Vaidya team will review your message and contact you via WhatsApp / phone shortly.</p>
          </div>
        </div>

        <!-- Right: Clinic Details & Stores -->
        <div class="contact-details-col">
          
          <div class="clinic-info-card">
            <span class="clinic-badge">📍 Main Clinic &amp; Consultation Center</span>
            <h3>Healing Hastha Health Clinic</h3>
            <p class="clinic-address-text">
              <strong>Healing Hastha Health Private Limited</strong><br>
              10/C/1, 1st Floor, Plot No.17, Movva Nest,<br>
              Nizampet X-Road, Kukatpally,<br>
              Hyderabad &ndash; 500090, Telangana, India
            </p>

            <div class="clinic-timings-box">
              <strong>Consultation Hours:</strong>
              <div>&bull; Monday &ndash; Saturday: 9:30 AM &ndash; 7:30 PM</div>
              <div>&bull; Sunday: 10:00 AM &ndash; 2:00 PM (Prior Appointment)</div>
              <div style="margin-top:6px; color:#c06c52; font-weight:700;">Chief Physician: Dr. B. Masthan Yadav (Senior Ayurvedic Physician)</div>
            </div>

            <a href="https://maps.google.com/?q=Healing+Hastha+Nizampet+Kukatpally+Hyderabad" target="_blank" rel="noopener" class="btn-directions">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
              <span>Get Directions on Google Maps</span>
            </a>
          </div>

          <div class="hyd-stores-card">
            <h3>
              <span>🏥 Pharmacy Availability in Hyderabad</span>
            </h3>
            <p>
              Looking to pick up genuine Healing Hastha formulations today? Select products (including Relx Oil &amp; Sleep 8 Balm) are currently available in leading pharmacy stores across Hyderabad:
            </p>

            <div class="hyd-partner-badges">
              <div class="partner-pill">
                <span style="color:#027668;">●</span> Apollo Pharmacy (Hyderabad)
              </div>
              <div class="partner-pill">
                <span style="color:#e53935;">●</span> MedPlus Mart (Hyderabad)
              </div>
              <div class="partner-pill">
                <span style="color:#f59e0b;">●</span> Amazon India (Pan-India Delivery)
              </div>
            </div>

            <p style="font-size:12.5px; color:#166534; margin-top:14px; margin-bottom:0;">
              ⚡ <strong>Need it in 2 hours?</strong> Order directly on Apollo 24/7 or MedPlus Mart app in Hyderabad!
            </p>
          </div>

        </div>

      </div>

      <!-- Doctor Clinical Assurance Banner -->
      <div class="doctor-assurance-banner">
        <img src="doctor-headshot.png" alt="Dr. B. Masthan Yadav" class="doctor-assurance-avatar">
        <div>
          <div class="doctor-assurance-quote">
            &ldquo;Ayurveda is not merely a treatment; it is the restoration of biological harmony. Every formulation crafted in our clinic follows authentic Taila Pakavidhi with zero mineral oils, ensuring direct therapeutic relief.&rdquo;
          </div>
          <div class="doctor-assurance-author">
            &mdash; Dr. B. Masthan Yadav, Senior Ayurvedic Physician &amp; Founder (23+ Yrs Clinical Practice)
          </div>
        </div>
      </div>

            <!-- FAQ Section -->
      <section class="contact-faq-section" id="faqs">
        <h2 style="font-family: var(--font-heading); color: var(--brand-forest); text-align: center; margin-bottom: 8px;">Frequently Asked Questions</h2>
        <p style="text-align: center; color: var(--text-muted); max-width: 650px; margin: 0 auto 36px auto; font-size: 15px;">Everything you need to know about Healing Hastha products, authenticity, pharmacy pickup, and physician guidance.</p>
        <div class="faq-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
          <div class="faq-item" style="background: #faf8f5; border: 1px solid #e8e2d9; border-radius: 14px; padding: 22px 24px;">
            <h4 style="color: var(--brand-forest); margin-bottom: 8px; font-size: 16px;">Q1. Are Healing Hastha products available on Amazon, Apollo Pharmacy and MedPlus?</h4>
            <p style="font-size: 14px; color: var(--text-body); line-height: 1.6; margin: 0;">Yes. Healing Hastha products are available through our official Amazon Brand Store and authorised pharmacy partners, including Apollo Pharmacy and MedPlus. Our pharmacy availability currently covers Hyderabad, while Amazon provides nationwide access.</p>
          </div>
          <div class="faq-item" style="background: #faf8f5; border: 1px solid #e8e2d9; border-radius: 14px; padding: 22px 24px;">
            <h4 style="color: var(--brand-forest); margin-bottom: 8px; font-size: 16px;">Q2. Are Healing Hastha products authentic when purchased online?</h4>
            <p style="font-size: 14px; color: var(--text-body); line-height: 1.6; margin: 0;">Absolutely. We supply products through authorised sales channels. Each product unit is tamper-evident sealed and carries the official Healing Hastha batch authentication hologram to help customers identify genuine products.</p>
          </div>
          <div class="faq-item" style="background: #faf8f5; border: 1px solid #e8e2d9; border-radius: 14px; padding: 22px 24px;">
            <h4 style="color: var(--brand-forest); margin-bottom: 8px; font-size: 16px;">Q3. What are the benefits of ordering directly from Healing Hastha?</h4>
            <p style="font-size: 14px; color: var(--text-body); line-height: 1.6; margin: 0;">Ordering directly from Healing Hastha gives you access to fresh manufacturing batches straight from our AYUSH facility, complimentary telephonic consultation with our in-house Ayurvedic physicians and free delivery on eligible orders above ₹500.</p>
          </div>
          <div class="faq-item" style="background: #faf8f5; border: 1px solid #e8e2d9; border-radius: 14px; padding: 22px 24px;">
            <h4 style="color: var(--brand-forest); margin-bottom: 8px; font-size: 16px;">Q4. How long does delivery take?</h4>
            <p style="font-size: 14px; color: var(--text-body); line-height: 1.6; margin: 0;">Delivery timelines depend on your location and chosen ordering platform. Customers in Hyderabad and supported metro locations can check Apollo 24/7 and MedPlus Mart for faster local delivery options. Nationwide delivery is available through Amazon.</p>
          </div>
          <div class="faq-item" style="background: #faf8f5; border: 1px solid #e8e2d9; border-radius: 14px; padding: 22px 24px;">
            <h4 style="color: var(--brand-forest); margin-bottom: 8px; font-size: 16px;">Q5. Can I get medical guidance before purchasing a product?</h4>
            <p style="font-size: 14px; color: var(--text-body); line-height: 1.6; margin: 0;">Yes. You can use the 'Consult Ayurvedic Doctor' option on our website to connect with our certified Ayurvedic physicians. They can help you understand product suitability and provide guidance on the recommended application or usage routine.</p>
          </div>
          <div class="faq-item" style="background: #faf8f5; border: 1px solid #e8e2d9; border-radius: 14px; padding: 22px 24px;">
            <h4 style="color: var(--brand-forest); margin-bottom: 8px; font-size: 16px;">Q6. Can I purchase Healing Hastha products in bulk?</h4>
            <p style="font-size: 14px; color: var(--text-body); line-height: 1.6; margin: 0;">For bulk orders, product availability and commercial enquiries, please contact our customer support team through the website's contact section.</p>
          </div>
        </div>
      </section>

    </div>
  </main>

  <!-- Footer -->
  
<!-- Cart Drawer Overlay & Sidebar -->
  <div class="cart-drawer-overlay" id="cartDrawerOverlay" onclick="closeCart()"></div>
  <aside class="cart-drawer" id="cartDrawer" aria-label="Remedies Shopping Basket">
    <div class="cart-drawer-header">
      <h3>Your Remedies Basket</h3>
      <button type="button" class="cart-drawer-close" onclick="closeCart()" aria-label="Close basket">&times;</button>
    </div>
    <div class="cart-free-shipping-bar" id="cartFreeShippingBar">
      <div id="freeShippingText">
        <span>🚚 Orders above <strong>₹500</strong> get <strong>FREE Delivery</strong></span>
      </div>
      <div class="free-shipping-progress">
        <div class="free-shipping-progress-fill" id="freeShippingFill" style="width: 0%;"></div>
      </div>
    </div>
    <div class="cart-drawer-body" id="cartDrawerItems">
      <!-- Populated via JavaScript -->
    </div>
    <div class="cart-drawer-footer">
      <div class="cart-total-row">
        <span>Subtotal</span>
        <span id="cartSubtotal" style="font-weight: 800; color: var(--brand-forest); font-size: 20px;">₹0</span>
      </div>
      <p style="font-size: 11.5px; color: #64748b; margin: 0;">Taxes and shipping calculated at checkout. Free shipping on orders ₹500+.</p>
      <a href="checkout.php" class="btn-checkout-direct">Proceed to Secure Checkout →</a>
    </div>
  </aside>

  
<footer class="site-footer">
    <div class="hh-container">
      <div class="footer-grid-exact">
        
        <div class="footer-col-exact">
          <a href="index.php">
            <img src="https://healinghastha.com/wp-content/themes/flash-child/assets/Healing-Hastha-logo-White.png" alt="Healing Hastha" width="200" height="48">
          </a>
          <p style="margin-top:14px; font-size:13.5px; color:#cbd5e1;">
            Bringing you 23 years of clinical Ayurvedic wisdom in every bottle. 100% active botanicals, zero liquid paraffin.
          </p>
        </div>

        <div class="footer-col-exact">
          <h4>Quick Links</h4>
          <ul class="footer-links-list">
            <li><a href="index.php">Home</a></li>
            <li><a href="our-products.php">Herbal Remedies</a></li>
            <li><a href="our-story.php">Our Story &amp; Dr. Masthan</a></li>
            <li><a href="orders.php">Order History</a></li>
            <li><a href="contact-us.php">Contact Us</a></li>
            <li><a href="#shipping-policy">Shipping Policy</a></li>
          </ul>
        </div>

        <div class="footer-col-exact">
          <h4>Our Remedies</h4>
          <ul class="footer-products-list">
            <li><a href="product-dr-maya.php">Dr. MAYA Pain Relief Oil</a></li>
            <li><a href="product-relx-oil.php">Relx Oil (Stress &amp; Headache)</a></li>
            <li><a href="product-sleep-8.php">Sleep 8 Pain Relief Balm</a></li>
            <li><a href="product-kaidarya-hair-oil.php">Kaidarya Herbal Hair Oil</a></li>
            <li><a href="product-six-e.php">Six-E Immunity Capsules</a></li>
            <li><a href="product-tytus-slim-powder.php">Tytus Slim Powder</a></li>
          </ul>
        </div>

        <div class="footer-col-exact">
          <h4>Get in Touch</h4>
          <div class="footer-contact-item">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <div><a href="tel:+919000990005">+91 9000990005</a></div>
          </div>
          <div class="footer-contact-item">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            <div><a href="mailto:products@healinghastha.com">products@healinghastha.com</a></div>
          </div>
          <div class="footer-contact-item">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            <div>10/C/1, 1st Floor, Plot No.17, Movva Nest, Nizampet X-Road, Kukatpally, Hyderabad &ndash; 500090, TS</div>
          </div>
        </div>

      </div>

      <div class="footer-trust-micro-strip">
        <span>🌿 100% Active Botanicals</span> &bull; 
        <span>🇮🇳 AYUSH Standardized</span> &bull; 
        <span>🔬 Zero Mineral Oil</span> &bull; 
        <span>⭐ 23+ Years Clinical Trust</span>
      </div>

      <div class="footer-bottom-exact">
        <div>
          &copy; 2026 Healing Hastha Health Private Limited. All rights reserved.<br>
          Designed &amp; developed by <a href="https://gadigitalsolutions.com" target="_blank" rel="noopener" style="color:#cbd5e1;">GA Digital Solutions</a>
        </div>
        <div class="footer-legal-links">
          <a href="#privacy-policy">Privacy Policy</a>
          <a href="#terms-and-conditions">Terms &amp; Conditions</a>
          <a href="#refund-returns">Refund Policy</a>
          <a href="#shipping-policy">Shipping Policy</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Floating WhatsApp Action -->
  <a href="https://wa.me/919000990005?text=Hello%20Healing%20Hastha,%20I%20would%20like%20guidance%20on%20Ayurvedic%20products" 
     target="_blank" 
     rel="noopener noreferrer" 
     class="floating-wa-btn-exact" 
     aria-label="Chat on WhatsApp with Healing Hastha">
    <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2M12.05 3.67C14.25 3.67 16.31 4.53 17.87 6.09C19.42 7.65 20.28 9.72 20.28 11.92C20.28 16.46 16.58 20.15 12.04 20.15C10.56 20.15 9.11 19.76 7.85 19L7.55 18.83L4.43 19.65L5.26 16.61L5.06 16.29C4.24 14.99 3.81 13.47 3.81 11.91C3.81 7.37 7.5 3.67 12.05 3.67Z"/></svg>
  </a>

  <script>
    function handleContactSubmit(e) {
      e.preventDefault();
      const btn = document.getElementById('submitBtn');
      btn.innerHTML = '<span>Submitting Inquiry...</span>';
      btn.disabled = true;

      setTimeout(() => {
        document.getElementById('contactForm').style.display = 'none';
        document.getElementById('formSuccessMessage').style.display = 'block';
      }, 700);
    }
  </script>


  <script>
    // Cart Data
    let cart = [];
    try {
      const savedCart = localStorage.getItem('hh_cart');
      if (savedCart) {
        cart = JSON.parse(savedCart);
      }
    } catch(e) {
      console.log('localStorage unavailable', e);
    }

    function saveCart() {
      try {
        localStorage.setItem('hh_cart', JSON.stringify(cart));
      } catch(e) {}
    }

    function updateCartUI() {
      const totalCount = cart.reduce((sum, item) => sum + (item.qty || item.quantity || 1), 0);
      const countBadges = document.querySelectorAll('[data-cart-badge]');
      countBadges.forEach(b => { b.textContent = totalCount; });

      // Update card button states
      const cards = document.querySelectorAll('.catalog-product-card');
      cards.forEach(card => {
        const idAttr = card.getAttribute('data-id');
        if (!idAttr) return;
        const cardId = parseInt(idAttr, 10);
        const inCart = cart.some(item => item.id === cardId);
        const btn = card.querySelector('.btn-card-add');
        if (!btn) return;
        if (inCart) {
          btn.classList.add('in-cart');
          btn.innerHTML = `
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            <span>In Cart</span>
          `;
        } else {
          btn.classList.remove('in-cart');
          btn.innerHTML = `
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            <span>Add to Cart</span>
          `;
        }
      });

      const itemsContainer = document.getElementById('cartDrawerItems');
      const subtotalEl = document.getElementById('cartSubtotal');
      const fillBar = document.getElementById('freeShippingFill');
      const shippingText = document.getElementById('freeShippingText');
      if (!itemsContainer || !subtotalEl) return;

      if (cart.length === 0) {
        itemsContainer.innerHTML = `
          <div style="text-align: center; color: #94a3b8; padding: 50px 0;">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin: 0 auto 12px; display:block; opacity: 0.5;"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
            <p style="font-size: 15px; font-weight: 600; color: #475569;">Your basket is empty</p>
            <p style="font-size: 13px; margin-top: 4px;">Explore our 100% natural Ayurvedic remedies above.</p>
          </div>
        `;
        subtotalEl.textContent = '₹0';
        if (fillBar) fillBar.style.width = '0%';
        if (shippingText) shippingText.innerHTML = '<span>🚚 Orders above <strong>₹500</strong> get <strong>FREE Delivery</strong></span>';
        return;
      }

      let subtotal = 0;
      let html = '';
      cart.forEach(item => {
        const itemTotal = item.price * (item.qty || item.quantity || 1);
        subtotal += itemTotal;
        html += `
          <div class="cart-item-row">
            <img src="${item.img}" alt="${item.name}" class="cart-item-img">
            <div class="cart-item-info">
              <div class="cart-item-title">${item.name}</div>
              <div class="cart-item-price">₹${item.price} × ${item.qty || item.quantity || 1}</div>
            </div>
            <button type="button" class="cart-item-remove" onclick="removeFromCart(${item.id})" aria-label="Remove item">&times;</button>
          </div>
        `;
      });
      itemsContainer.innerHTML = html;
      subtotalEl.textContent = '₹' + subtotal.toLocaleString('en-IN');

      if (fillBar && shippingText) {
        if (subtotal >= 500) {
          fillBar.style.width = '100%';
          fillBar.style.background = '#16a34a';
          shippingText.innerHTML = '<span>🎉 <strong>You unlocked FREE Delivery!</strong></span>';
        } else {
          const pct = Math.min(100, Math.round((subtotal / 500) * 100));
          fillBar.style.width = pct + '%';
          fillBar.style.background = '#e27d60';
          const needed = 500 - subtotal;
          shippingText.innerHTML = `<span>Add <strong>₹${needed}</strong> more for <strong>FREE Delivery</strong></span>`;
        }
      }
    }

    function addToCart(id, name, price, img) {
      const existing = cart.find(item => item.id === id);
      if (existing) {
        existing.qty += 1;
      } else {
        cart.push({ id, name, price, img, qty: 1 });
      }
      saveCart();
      updateCartUI();
      openCart();
    }

    function removeFromCart(id) {
      cart = cart.filter(item => item.id !== id);
      saveCart();
      updateCartUI();
    }

    function openCart() {
      const drawer = document.getElementById('cartDrawer');
      const overlay = document.getElementById('cartDrawerOverlay');
      if (drawer && overlay) {
        drawer.classList.add('active');
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
      }
    }

    function closeCart() {
      const drawer = document.getElementById('cartDrawer');
      const overlay = document.getElementById('cartDrawerOverlay');
      if (drawer && overlay) {
        drawer.classList.remove('active');
        overlay.classList.remove('active');
        document.body.style.overflow = '';
      }
    }

    function openMobileNav() {
      const drawer = document.getElementById('mobileNavDrawer');
      const overlay = document.getElementById('mobileNavOverlay');
      if (drawer && overlay) {
        drawer.classList.add('active');
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
      }
    }

    function closeMobileNav() {
      const drawer = document.getElementById('mobileNavDrawer');
      const overlay = document.getElementById('mobileNavOverlay');
      if (drawer && overlay) {
        drawer.classList.remove('active');
        overlay.classList.remove('active');
        document.body.style.overflow = '';
      }
    }

    
    document.addEventListener('DOMContentLoaded', updateCartUI);
  </script>


  <script>
    // Sync User Account state in Header and Mobile Navigation
    (function() {
      try {
        const rawUser = localStorage.getItem('hh_user');
        if (rawUser) {
          const user = JSON.parse(rawUser);
          if (user && user.loggedIn) {
            const headerName = document.getElementById('headerUserName');
            const headerBtn = document.getElementById('headerUserBtn');
            const mobLink = document.getElementById('mobileAccountLink');
            const shortName = user.name ? user.name.split(' ')[0] : 'Account';
            if (headerName) headerName.textContent = shortName;
            if (headerBtn) {
              headerBtn.title = `Signed in as ${user.name} (View Orders / Account)`;
              headerBtn.href = 'orders.php';
            }
            if (mobLink) {
              mobLink.textContent = `👤 ${shortName} (Account)`;
              mobLink.href = 'orders.php';
            }
          }
        }
      } catch(e) {}
    })();
  </script>

  <!-- Unified Mobile Nav Drawer & Cart Controls -->
  <script>
    function openMobileNav() {
      const drawer = document.getElementById('mobileNavDrawer');
      const overlay = document.getElementById('mobileNavOverlay');
      if (drawer) drawer.classList.add('active');
      if (overlay) overlay.classList.add('active');
      document.body.style.overflow = 'hidden';
    }
    function closeMobileNav() {
      const drawer = document.getElementById('mobileNavDrawer');
      const overlay = document.getElementById('mobileNavOverlay');
      if (drawer) drawer.classList.remove('active');
      if (overlay) overlay.classList.remove('active');
      document.body.style.overflow = '';
    }

    if (typeof window.openCart !== 'function') {
      window.openCart = function() {
        const drawer = document.getElementById('cartDrawer');
        const overlay = document.getElementById('cartDrawerOverlay');
        if (drawer && overlay) {
          drawer.classList.add('active');
          overlay.classList.add('active');
          document.body.style.overflow = 'hidden';
        } else {
          window.location.href = 'our-products.php';
        }
      };
    }
    if (typeof window.closeCart !== 'function') {
      window.closeCart = function() {
        const drawer = document.getElementById('cartDrawer');
        const overlay = document.getElementById('cartDrawerOverlay');
        if (drawer) drawer.classList.remove('active');
        if (overlay) overlay.classList.remove('active');
        document.body.style.overflow = '';
      };
    }

    function updateNavCartBadges() {
      try {
        const saved = localStorage.getItem('hh_cart') || localStorage.getItem('cart');
        let count = 0;
        if (saved) {
          const items = JSON.parse(saved);
          if (Array.isArray(items)) {
            count = items.reduce((acc, item) => acc + (item.qty || item.quantity || 1), 0);
          }
        }
        document.querySelectorAll('[data-cart-badge], .header__cart-badge').forEach(function(b) {
          b.textContent = count;
        });
      } catch(e) {}
    }

    document.addEventListener('DOMContentLoaded', function() {
      updateNavCartBadges();
      const currentUser = localStorage.getItem('hh_user');
      if (currentUser) {
        try {
          const user = JSON.parse(currentUser);
          const headerName = document.getElementById('headerUserName');
          const headerBtn = document.getElementById('headerUserBtn');
          const mobLink = document.getElementById('mobileAccountLink');
          const shortName = user.name ? user.name.split(' ')[0] : 'Account';
          if (headerName) headerName.textContent = shortName;
          if (headerBtn) {
            headerBtn.title = 'Signed in as ' + (user.name || user.email);
            headerBtn.href = 'orders.php';
          }
          if (mobLink) {
            mobLink.innerHTML = '👤 ' + shortName + ' (Account)';
            mobLink.href = 'orders.php';
          }
        } catch(e) {}
      }
    });
  </script>


  <script>
    /* Smooth Section Scroll Reveal */
    (function() {
      function initSectionScrollReveal() {
        const sections = Array.from(document.querySelectorAll('main section, body > section, .knowledge-hub-page__container section'));
        if (!sections.length) return;

        // Keep top hero sections immediately visible without waiting for scroll
        const skipClasses = ['hero', 'pdp-hero-section', 'orders-hero', 'our-story-page__header', 'knowledge-hub-page__header'];
        const targets = sections.filter((sec, idx) => {
          if (idx === 0 && sec.getBoundingClientRect().top < window.innerHeight * 0.6) return false;
          return !skipClasses.some(cls => sec.classList.contains(cls));
        });

        targets.forEach(sec => sec.classList.add('hh-scroll-reveal'));
        document.documentElement.classList.add('hh-reveal-ready');

        const revealIfVisible = (el) => {
          const rect = el.getBoundingClientRect();
          if (rect.top < window.innerHeight * 0.94) {
            el.classList.add('is-visible');
            return true;
          }
          return false;
        };

        const checkAllVisible = () => {
          targets.forEach(sec => {
            if (!sec.classList.contains('is-visible')) {
              revealIfVisible(sec);
            }
          });
        };

        if ('IntersectionObserver' in window) {
          const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
              if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                obs.unobserve(entry.target);
              }
            });
          }, { threshold: 0.05, rootMargin: '0px 0px -20px 0px' });

          targets.forEach(sec => {
            if (!revealIfVisible(sec)) {
              observer.observe(sec);
            }
          });
          window.addEventListener('scroll', checkAllVisible, { passive: true });
        } else {
          targets.forEach(sec => sec.classList.add('is-visible'));
        }
      }

      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSectionScrollReveal);
      } else {
        initSectionScrollReveal();
      }
    })();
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
