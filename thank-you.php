<?php
/**
 * Healing Hastha - Authentic Ayurvedic Formulations
 * Page: thank-you
 * AYUSH Licensed Facility - Hyderabad
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order Confirmed | Thank You - Healing Hastha Authentic Ayurveda</title>
  <meta name="description" content="Thank you for ordering with Healing Hastha. Your authentic AYUSH remedies are being prepared directly at our licensed facility in Hyderabad.">
  <link rel="icon" href="https://healinghastha.com/wp-content/uploads/2025/06/Healing-Hastha-logo.png" type="image/png">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;0,800;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    :root {
      --brand-forest: #1b4d3e;
      --brand-forest-dark: #14382d;
      --brand-forest-light: #2a6f5a;
      --brand-terracotta: #E27D60;
      --brand-cream: #fbf9f5;
      --brand-sand: #f4ede2;
      --text-dark: #1e293b;
      --text-body: #475569;
      --text-muted: #64748b;
      --border-color: #ede8e1;
      --font-heading: 'Playfair Display', Georgia, serif;
      --font-body: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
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
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
      overflow-x: hidden;
    }

    a {
      color: inherit;
      text-decoration: none;
    }

    /* Top Announcement */
    .top-announcement {
      background: var(--brand-forest);
      color: #ffffff;
      font-size: 13px;
      font-weight: 600;
      text-align: center;
      padding: 9px 16px;
      letter-spacing: 0.3px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
    }

    /* Capsule Pill Header */
    .header {
      background: rgba(255, 255, 255, 0.98) !important;
      backdrop-filter: blur(12px) !important;
      position: sticky !important;
      top: 0 !important;
      z-index: 1000 !important;
      border-bottom: 1px solid #e8e3dc !important;
      padding: 0 24px !important;
    }
    .header__container {
      max-width: 1300px !important;
      margin: 0 auto !important;
      height: 76px !important;
      display: flex !important;
      align-items: center !important;
      justify-content: space-between !important;
      gap: 20px !important;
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
      line-height: 1.2 !important;
    }
    .header__nav-desktop .nav-link-custom:hover {
      color: var(--brand-forest) !important;
      background: rgba(27, 77, 62, 0.08) !important;
    }

    @media (max-width: 860px) {
      .header__nav-desktop {
        display: none !important;
      }
    }

    /* Thank You Page Container */
    .thank-you-wrapper {
      max-width: 1100px;
      margin: 40px auto 80px auto;
      padding: 0 24px;
    }

    /* Hero Confirmation Card */
    .confirmation-hero {
      background: #ffffff;
      border: 1px solid var(--border-color);
      border-radius: 24px;
      padding: 48px 36px 36px 36px;
      text-align: center;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.03);
      position: relative;
      margin-bottom: 32px;
    }
    .check-icon-circle {
      width: 76px;
      height: 76px;
      background: linear-gradient(135deg, #10b981 0%, #059669 100%);
      color: #ffffff;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 38px;
      box-shadow: 0 8px 24px rgba(16, 185, 129, 0.35);
      margin-bottom: 20px;
    }
    .confirmation-hero h1 {
      font-family: var(--font-heading);
      font-size: 32px;
      color: var(--brand-forest);
      margin-bottom: 12px;
      line-height: 1.3;
    }
    .confirmation-hero p.subtitle {
      font-size: 16px;
      color: var(--text-body);
      max-width: 680px;
      margin: 0 auto 28px auto;
      line-height: 1.6;
    }

    /* Meta Badges Ribbon */
    .order-meta-ribbon {
      background: #faf8f5;
      border: 1px solid #ede8e1;
      border-radius: 14px;
      padding: 16px 24px;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-around;
      gap: 18px;
    }
    .meta-item {
      text-align: left;
    }
    .meta-item-label {
      font-size: 11.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: var(--text-muted);
      margin-bottom: 4px;
    }
    .meta-item-value {
      font-size: 15px;
      font-weight: 700;
      color: var(--brand-forest);
    }

    /* Order Tracker Progress Stepper */
    .order-stepper-box {
      background: #ffffff;
      border: 1px solid var(--border-color);
      border-radius: 18px;
      padding: 28px 32px;
      margin-bottom: 32px;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.02);
    }
    .stepper-title {
      font-family: var(--font-heading);
      font-size: 18px;
      font-weight: 700;
      color: var(--brand-forest);
      margin-bottom: 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .stepper-track {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      position: relative;
      gap: 16px;
    }
    @media (max-width: 680px) {
      .stepper-track {
        grid-template-columns: 1fr;
        gap: 20px;
      }
    }
    .step-node {
      text-align: center;
      position: relative;
    }
    .step-node-icon {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: #f1ede7;
      color: var(--text-muted);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 15px;
      font-weight: 700;
      margin-bottom: 10px;
      position: relative;
      z-index: 2;
    }
    .step-node.active .step-node-icon {
      background: var(--brand-forest);
      color: #ffffff;
      box-shadow: 0 4px 12px rgba(27, 77, 62, 0.28);
    }
    .step-node.completed .step-node-icon {
      background: #dcfce7;
      color: #166534;
    }
    .step-node-title {
      font-size: 13.5px;
      font-weight: 700;
      color: #1e293b;
      margin-bottom: 3px;
    }
    .step-node-desc {
      font-size: 12px;
      color: var(--text-muted);
      line-height: 1.4;
    }

    /* 2-Column Details Layout */
    .details-grid {
      display: grid;
      grid-template-columns: 1.2fr 1fr;
      gap: 32px;
      align-items: start;
    }
    @media (max-width: 860px) {
      .details-grid {
        grid-template-columns: 1fr;
      }
    }

    /* Left Card: Items Ordered */
    .details-box {
      background: #ffffff;
      border: 1px solid var(--border-color);
      border-radius: 18px;
      padding: 28px;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.02);
    }
    .box-title {
      font-family: var(--font-heading);
      font-size: 19px;
      font-weight: 700;
      color: var(--brand-forest);
      margin-bottom: 18px;
      padding-bottom: 12px;
      border-bottom: 1.5px solid #f1ede7;
    }
    .ordered-item {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 12px 0;
      border-bottom: 1px dashed #e2e8f0;
    }
    .ordered-item:last-child {
      border-bottom: none;
    }
    .ordered-item-img {
      width: 60px;
      height: 60px;
      border-radius: 10px;
      object-fit: cover;
      background: #faf8f5;
      border: 1px solid #ede8e1;
      flex-shrink: 0;
    }
    .ordered-item-info {
      flex: 1;
    }
    .ordered-item-name {
      font-weight: 700;
      font-size: 14.5px;
      color: #1e293b;
      margin-bottom: 2px;
    }
    .ordered-item-qty {
      font-size: 12.5px;
      color: var(--text-muted);
    }
    .ordered-item-price {
      font-weight: 700;
      font-size: 15px;
      color: var(--brand-forest);
    }

    .order-summary-totals {
      margin-top: 18px;
      padding-top: 14px;
      border-top: 1px solid #f1ede7;
    }
    .total-line {
      display: flex;
      justify-content: space-between;
      font-size: 13.5px;
      color: var(--text-body);
      margin-bottom: 8px;
    }
    .total-line.grand {
      font-family: var(--font-heading);
      font-size: 18px;
      font-weight: 700;
      color: var(--brand-forest);
      margin-top: 10px;
      padding-top: 10px;
      border-top: 1.5px solid #ede8e1;
    }

    .shipping-summary-card {
      background: #faf8f5;
      border: 1px solid #ede8e1;
      border-radius: 16px;
      padding: 22px;
      margin-bottom: 24px;
    }
    .shipping-summary-card h4 {
      font-family: var(--font-heading);
      font-size: 16px;
      color: var(--brand-forest);
      margin-bottom: 8px;
    }
    .shipping-summary-card p {
      font-size: 13.5px;
      color: #475569;
      line-height: 1.5;
    }

    /* Action CTA Buttons */
    .thank-you-actions {
      margin-top: 36px;
      display: flex;
      flex-wrap: wrap;
      gap: 14px;
      justify-content: center;
    }
    .btn-action-primary {
      background: var(--brand-forest);
      color: #ffffff;
      padding: 14px 28px;
      border-radius: 12px;
      font-weight: 700;
      font-size: 15px;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: background 0.2s ease;
    }
    .btn-action-primary:hover {
      background: var(--brand-forest-dark);
    }
    .btn-action-secondary {
      background: #ffffff;
      color: var(--brand-forest);
      border: 1.5px solid var(--brand-forest);
      padding: 14px 24px;
      border-radius: 12px;
      font-weight: 700;
      font-size: 15px;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: all 0.2s ease;
      cursor: pointer;
    }
    .btn-action-secondary:hover {
      background: #f1ede7;
    }
    .btn-action-whatsapp {
      background: #25d366;
      color: #ffffff;
      padding: 14px 24px;
      border-radius: 12px;
      font-weight: 700;
      font-size: 15px;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: background 0.2s ease;
    }
    .btn-action-whatsapp:hover {
      background: #1eb956;
    }

    /* Site Footer */
    .site-footer {
      background: #102920;
      color: #ffffff;
      padding: 60px 0 30px 0;
      margin-top: 60px;
    }
    .footer-container {
      max-width: 1240px;
      margin: 0 auto;
      padding: 0 24px;
    }
    .footer-grid-exact {
      display: grid;
      grid-template-columns: 1.4fr 1fr 1fr 1fr;
      gap: 40px;
      margin-bottom: 40px;
    }
    @media (max-width: 768px) {
      .footer-grid-exact {
        grid-template-columns: 1fr;
        gap: 30px;
      }
    }
    .footer-col-exact h4 {
      font-family: var(--font-heading);
      font-size: 17px;
      margin-bottom: 16px;
      color: #ffffff;
    }
    .footer-links-list {
      list-style: none;
    }
    .footer-links-list li {
      margin-bottom: 9px;
    }
    .footer-links-list a {
      color: #cbd5e1;
      font-size: 13.5px;
    }
    .footer-links-list a:hover {
      color: #ffffff;
      text-decoration: underline;
    }
    .footer-bottom {
      border-top: 1px solid rgba(255, 255, 255, 0.08);
      padding-top: 24px;
      text-align: center;
      font-size: 12.5px;
      color: #94a3b8;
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
        <a href="contact-us.php" class="nav-link-custom">Contact</a>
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
      <a href="contact-us.php" class="mobile-nav-item">📞 Contact Us</a>
      <a href="login.php" class="mobile-nav-item" id="mobileAccountLink">👤 Sign In / Register</a>
    </nav>
  </aside>

  <!-- Main Thank You Wrapper -->
  <main class="thank-you-wrapper">

    <!-- Hero Card -->
    <div class="confirmation-hero">
      <div class="check-icon-circle">✓</div>
      <h1>Order Placed Successfully! Namaste.</h1>
      <p class="subtitle">
        Thank you for trusting Healing Hastha. Your authentic Ayurvedic formulation order has been safely received and is being prepared with freshly harvested botanical ingredients at our AYUSH-certified facility.
      </p>

      <!-- Meta Ribbon -->
      <div class="order-meta-ribbon">
        <div class="meta-item">
          <div class="meta-item-label">Order Number</div>
          <div class="meta-item-value" id="displayOrderId">#HH-948215</div>
        </div>
        <div class="meta-item">
          <div class="meta-item-label">Order Date</div>
          <div class="meta-item-value" id="displayOrderDate">30 Nov 2026</div>
        </div>
        <div class="meta-item">
          <div class="meta-item-label">Payment Status</div>
          <div class="meta-item-value" id="displayPaymentMethod">Confirmed (UPI)</div>
        </div>
        <div class="meta-item">
          <div class="meta-item-label">Estimated Delivery</div>
          <div class="meta-item-value">2–4 Business Days</div>
        </div>
      </div>
    </div>

    <!-- Stepper Tracker -->
    <div class="order-stepper-box">
      <div class="stepper-title">
        <span>Shipment Preparation Progress</span>
        <span style="font-size: 12px; color: #166534; font-weight: 700; background: #dcfce7; padding: 3px 10px; border-radius: 20px;">Direct From AYUSH Facility</span>
      </div>

      <div class="stepper-track">
        <div class="step-node completed">
          <div class="step-node-icon">✓</div>
          <div class="step-node-title">1. Order Confirmed</div>
          <div class="step-node-desc">Received & payment recorded</div>
        </div>

        <div class="step-node active">
          <div class="step-node-icon">🌿</div>
          <div class="step-node-title">2. Batch Verification</div>
          <div class="step-node-desc">Inspected & hologram applied</div>
        </div>

        <div class="step-node">
          <div class="step-node-icon">📦</div>
          <div class="step-node-title">3. Dispatched</div>
          <div class="step-node-desc">Courier airway bill generated</div>
        </div>

        <div class="step-node">
          <div class="step-node-icon">🏠</div>
          <div class="step-node-title">4. Delivered</div>
          <div class="step-node-desc">Tamper-evident doorstep delivery</div>
        </div>
      </div>
    </div>

    <!-- 2-Column Detailed Review -->
    <div class="details-grid">

      <!-- Left Column: Items Ordered -->
      <div class="details-box">
        <h2 class="box-title">Remedies In Your Order</h2>
        <div id="orderedItemsList">
          <!-- Populated by JS -->
        </div>

        <div class="order-summary-totals">
          <div class="total-line">
            <span>Items Subtotal:</span>
            <span id="displaySubtotal">₹698</span>
          </div>
          <div class="total-line">
            <span>Standard Courier:</span>
            <span id="displayShipping">FREE</span>
          </div>
          <div class="total-line" id="displayDiscountRow" style="color: #16a34a; font-weight: 600; display: none;">
            <span>Coupon Savings:</span>
            <span>-₹0</span>
          </div>
          <div class="total-line grand">
            <span>Total Amount:</span>
            <span id="displayGrandTotal">₹698</span>
          </div>
        </div>
      </div>

      <!-- Right Column: Consultation & Shipping Details -->
      <div>

        <!-- Shipping Address Details -->
        <div class="shipping-summary-card">
          <h4>Shipping & Recipient Details</h4>
          <p id="displayShippingAddress">
            <strong>Suresh Kumar</strong><br>
            Plot 108, Botanical Garden Road, Kondapur<br>
            Near Heritage Fresh<br>
            Hyderabad, Telangana - 500084<br>
            📞 +91 9000990005
          </p>
        </div>

        <!-- Direct Facility Authenticity Guarantee -->
        <div style="background:#ffffff; border:1px solid var(--border-color); border-radius:16px; padding:20px; font-size:13px; color:var(--text-muted);">
          <div style="display:flex; align-items:center; gap:8px; font-weight:700; color:var(--brand-forest); margin-bottom:6px;">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
            <span>Authentic Batch Guarantee</span>
          </div>
          <p style="margin:0; line-height:1.5;">
            Every product unit in this consignment carries an individual tamper-evident seal and batch authentication hologram direct from our Kukatpally AYUSH manufacturing unit.
          </p>
        </div>

      </div>

    </div>

    <!-- Action Buttons -->
    <div class="thank-you-actions">
      <a href="orders.php" class="btn-action-primary" style="background:var(--brand-terracotta);">📦 View Order History</a>
      <a href="our-products.php" class="btn-action-primary">← Explore More Remedies</a>
      <button type="button" class="btn-action-secondary" onclick="window.print()">🖨️ Print Receipt</button>
      <a href="https://wa.me/919000990005?text=Hello%20Healing%20Hastha%20Team%2C%20I%20just%20placed%20order%20and%20would%20like%20to%20confirm%20delivery" target="_blank" class="btn-action-whatsapp">💬 Support on WhatsApp</a>
    </div>

  </main>

  <!-- Site Footer -->
  <footer class="site-footer">
    <div class="footer-container">
      <div class="footer-grid-exact">
        <div class="footer-col-exact">
          <a href="index.php">
            <img src="https://healinghastha.com/wp-content/themes/flash-child/assets/Healing-Hastha-logo-White.png" alt="Healing Hastha" width="180" height="44">
          </a>
          <p style="margin-top: 14px; font-size: 13.5px; color: #cbd5e1; line-height: 1.6;">
            Bringing you 23+ years of Ayurvedic clinical excellence. Licensed by AYUSH, trusted across India.
          </p>
        </div>

        <div class="footer-col-exact">
          <h4>Quick Links</h4>
          <ul class="footer-links-list">
            <li><a href="index.php">Home</a></li>
            <li><a href="our-products.php">All Remedies</a></li>
            <li><a href="our-story.php">Our Story</a></li>
            <li><a href="orders.php">Order History</a></li>
            <li><a href="contact-us.php">Contact Us</a></li>
          </ul>
        </div>

        <div class="footer-col-exact">
          <h4>Top Formulations</h4>
          <ul class="footer-links-list">
            <li><a href="product-dr-maya-pain-relief-oil.php">Dr. MAYA Oil</a></li>
            <li><a href="product-relx-oil.php">Relx Roll-On</a></li>
            <li><a href="product-sleep-8.php">Sleep 8 Balm</a></li>
            <li><a href="product-kaidarya-hair-oil.php">Kaidarya Hair Oil</a></li>
          </ul>
        </div>

        <div class="footer-col-exact">
          <h4>Helpline & Pharmacy</h4>
          <ul class="footer-links-list">
            <li style="color: #cbd5e1; font-size: 13.5px;">📞 +91 9000990005</li>
            <li style="color: #cbd5e1; font-size: 13.5px;">💬 WhatsApp: +91 9000990005</li>
            <li style="color: #cbd5e1; font-size: 13.5px;">📍 10/C/1, 1st Floor, Plot No.17, Movva Nest, Nizampet X-Road, Kukatpally, Hyderabad – 500090, TS</li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <p>© <?php echo date("Y"); ?> Healing Hastha Herbals Pvt. Ltd. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <!-- Retrieve and Display Order Info -->
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      let order = null;
      try {
        const stored = localStorage.getItem('hh_last_order');
        if (stored) {
          order = JSON.parse(stored);
        }
      } catch (e) {}

      // Default sample if accessed directly
      if (!order) {
        order = {
          orderId: 'HH-' + Math.floor(100000 + Math.random() * 900000),
          date: new Date().toLocaleDateString('en-IN', { day: 'numeric', month: 'short', year: 'numeric' }),
          items: [
            { name: "Dr. MAYA Pain Relief Oil", price: 599, quantity: 1, img: "https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-1.webp" },
            { name: "Relx Oil Roll-On", price: 99, quantity: 1, img: "https://healinghastha.com/wp-content/uploads/2021/03/Healing-Hastha-Relx-Oil-12.webp" }
          ],
          subtotal: 698,
          deliveryFee: 0,
          discount: 0,
          grandTotal: 698,
          paymentMethod: 'UPI',
          customer: {
            name: "Suresh Kumar",
            phone: "+91 9000990005",
            address: "Plot 108, Botanical Garden Road, Kondapur",
            city: "Hyderabad",
            state: "Telangana",
            pinCode: "500084"
          }
        };
      }

      // Populate meta ribbon
      document.getElementById('displayOrderId').textContent = '#' + (order.orderId || 'HH-849201');
      document.getElementById('displayOrderDate').textContent = order.date || 'Today';
      document.getElementById('displayPaymentMethod').textContent = `Confirmed (${order.paymentMethod || 'UPI'})`;

      // Populate Items List
      const itemsContainer = document.getElementById('orderedItemsList');
      if (itemsContainer && order.items) {
        let html = '';
        order.items.forEach(item => {
          const qty = item.quantity || 1;
          html += `
            <div class="ordered-item">
              <img src="${item.img || 'https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-1.webp'}" alt="${item.name}" class="ordered-item-img">
              <div class="ordered-item-info">
                <div class="ordered-item-name">${item.name}</div>
                <div class="ordered-item-qty">Quantity: ${qty} • ₹${item.price} each</div>
              </div>
              <div class="ordered-item-price">₹${item.price * qty}</div>
            </div>
          `;
        });
        itemsContainer.innerHTML = html;
      }

      // Populate Totals
      document.getElementById('displaySubtotal').textContent = `₹${order.subtotal || 698}`;
      document.getElementById('displayShipping').textContent = (order.deliveryFee === 0 || !order.deliveryFee) ? 'FREE' : `₹${order.deliveryFee}`;

      if (order.discount && order.discount > 0) {
        const discRow = document.getElementById('displayDiscountRow');
        discRow.style.display = 'flex';
        document.getElementById('displayDiscount').textContent = `-₹${order.discount}`;
      }

      document.getElementById('displayGrandTotal').textContent = `₹${order.grandTotal || 698}`;

      // Populate Address
      if (order.customer) {
        document.getElementById('displayShippingAddress').innerHTML = `
          <strong>${order.customer.name || 'Valued Customer'}</strong><br>
          ${order.customer.address || 'Direct Delivery Address'}<br>
          ${order.customer.city || 'Hyderabad'}, ${order.customer.state || 'Telangana'} - ${order.customer.pinCode || '500084'}<br>
          📞 ${order.customer.phone || '+91 9000990005'}
        `;
      }
    });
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
