<?php
/**
 * Healing Hastha - Authentic Ayurvedic Formulations
 * Page: 404
 * AYUSH Licensed Facility - Hyderabad
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>404 - Formulation Not Found | Healing Hastha Authentic Ayurveda</title>
  <meta name="description" content="The remedy or page you are looking for is not found in our Ayurvedic dispensary. Explore our classical handcrafted herbal formulations.">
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
      --brand-terracotta-dark: #a8553d;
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

    /* Top Announcement Bar */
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
      transition: all 0.2s ease;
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

    /* 404 Hero Section */
    .not-found-hero {
      max-width: 960px;
      margin: 40px auto 60px auto;
      padding: 0 24px;
      text-align: center;
    }
    .apothecary-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: #fdf2ee;
      color: var(--brand-terracotta);
      font-size: 12.5px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 1px;
      padding: 6px 16px;
      border-radius: 30px;
      margin-bottom: 24px;
    }
    .error-number-graphic {
      font-family: var(--font-heading);
      font-size: clamp(100px, 16vw, 150px);
      font-weight: 800;
      line-height: 1;
      color: rgba(27, 77, 62, 0.12);
      letter-spacing: -4px;
      margin-bottom: -30px;
      position: relative;
      user-select: none;
    }
    .error-graphic-overlay {
      width: 90px;
      height: 90px;
      border-radius: 50%;
      background: #ffffff;
      border: 2px dashed #cbd5e1;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 42px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
      position: relative;
      z-index: 2;
      margin-bottom: 24px;
    }
    .not-found-hero h1 {
      font-family: var(--font-heading);
      font-size: clamp(28px, 4vw, 40px);
      color: var(--brand-forest);
      margin-bottom: 14px;
      line-height: 1.25;
    }
    .not-found-hero p.subtitle {
      font-size: 16px;
      color: var(--text-body);
      max-width: 620px;
      margin: 0 auto 30px auto;
      line-height: 1.6;
    }

    /* Search & CTAs */
    .search-remedy-bar {
      max-width: 520px;
      margin: 0 auto 32px auto;
      display: flex;
      gap: 8px;
      background: #ffffff;
      padding: 6px;
      border-radius: 9999px;
      border: 1.5px solid #e2e8f0;
      box-shadow: 0 4px 14px rgba(0, 0, 0, 0.03);
    }
    .search-remedy-input {
      flex: 1;
      border: none;
      padding: 10px 20px;
      font-size: 14.5px;
      outline: none;
      background: transparent;
      font-family: var(--font-body);
    }
    .search-remedy-btn {
      background: var(--brand-forest);
      color: #ffffff;
      border: none;
      padding: 10px 22px;
      border-radius: 9999px;
      font-weight: 700;
      font-size: 13.5px;
      cursor: pointer;
      transition: background 0.2s ease;
    }
    .search-remedy-btn:hover {
      background: var(--brand-forest-dark);
    }

    @media (max-width: 500px) {
      .search-remedy-bar {
        flex-direction: column;
        border-radius: 16px;
        padding: 8px;
      }
      .search-remedy-btn {
        width: 100%;
        border-radius: 10px;
        padding: 12px;
      }
    }

    .hero-action-buttons {
      display: flex;
      flex-wrap: wrap;
      gap: 14px;
      justify-content: center;
    }
    .btn-hero-primary {
      background: var(--brand-forest);
      color: #ffffff;
      padding: 14px 28px;
      border-radius: 12px;
      font-weight: 700;
      font-size: 14.5px;
      transition: all 0.2s ease;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    .btn-hero-primary:hover {
      background: var(--brand-forest-dark);
      transform: translateY(-2px);
    }
    .btn-hero-secondary {
      background: #ffffff;
      color: var(--brand-forest);
      border: 1.5px solid #cbd5e1;
      padding: 14px 24px;
      border-radius: 12px;
      font-weight: 700;
      font-size: 14.5px;
      transition: all 0.2s ease;
    }
    .btn-hero-secondary:hover {
      background: #f1ede7;
      border-color: var(--brand-forest);
    }

    /* Popular Products Section */
    .popular-remedies-section {
      max-width: 1240px;
      margin: 0 auto 80px auto;
      padding: 0 24px;
    }
    .section-title-wrap {
      text-align: center;
      margin-bottom: 36px;
    }
    .section-title-wrap h2 {
      font-family: var(--font-heading);
      font-size: 28px;
      color: var(--brand-forest);
      margin-bottom: 8px;
    }
    .section-title-wrap p {
      font-size: 15px;
      color: var(--text-muted);
    }

    .products-grid-4 {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 24px;
    }
    @media (max-width: 1024px) {
      .products-grid-4 {
        grid-template-columns: repeat(2, 1fr);
      }
    }
    @media (max-width: 580px) {
      .products-grid-4 {
        grid-template-columns: 1fr;
      }
    }

    .product-remedy-card {
      background: #ffffff;
      border: 1px solid var(--border-color);
      border-radius: 18px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      box-shadow: 0 4px 14px rgba(0, 0, 0, 0.02);
      transition: all 0.3s ease;
    }
    .product-remedy-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 28px rgba(0, 0, 0, 0.06);
      border-color: #cbd5e1;
    }
    .card-img-wrap {
      background: #faf8f5;
      padding: 24px 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-bottom: 1px solid #f1ede7;
      height: 220px;
    }
    .card-img-wrap img {
      max-height: 100%;
      max-width: 100%;
      object-fit: contain;
      transition: transform 0.3s ease;
    }
    .product-remedy-card:hover .card-img-wrap img {
      transform: scale(1.05);
    }
    .card-content {
      padding: 20px;
      display: flex;
      flex-direction: column;
      flex-grow: 1;
    }
    .card-cat-badge {
      font-size: 11px;
      font-weight: 800;
      color: var(--brand-terracotta);
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 6px;
    }
    .card-title {
      font-family: var(--font-heading);
      font-size: 17px;
      font-weight: 700;
      color: var(--brand-forest);
      margin-bottom: 8px;
      line-height: 1.35;
    }
    .card-desc {
      font-size: 13px;
      color: var(--text-muted);
      line-height: 1.5;
      margin-bottom: 16px;
      flex-grow: 1;
    }
    .card-footer {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding-top: 14px;
      border-top: 1px solid #f1ede7;
    }
    .card-price {
      font-size: 18px;
      font-weight: 800;
      color: var(--brand-forest);
    }
    .card-btn {
      background: #f1ede7;
      color: var(--brand-forest);
      font-size: 13px;
      font-weight: 700;
      padding: 8px 14px;
      border-radius: 8px;
      transition: all 0.2s ease;
    }
    .card-btn:hover {
      background: var(--brand-forest);
      color: #ffffff;
    }

    /* Doctor Help Banner */
    .doctor-help-banner {
      max-width: 1240px;
      margin: 0 auto 70px auto;
      padding: 0 24px;
    }
    .doctor-help-inner {
      background: linear-gradient(135deg, #1b4d3e 0%, #14382d 100%);
      border-radius: 20px;
      padding: 36px 40px;
      color: #ffffff;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 30px;
    }
    @media (max-width: 800px) {
      .doctor-help-inner {
        flex-direction: column;
        text-align: center;
        padding: 30px 24px;
      }
    }
    .doctor-help-text h3 {
      font-family: var(--font-heading);
      font-size: 24px;
      margin-bottom: 8px;
    }
    .doctor-help-text p {
      font-size: 14.5px;
      color: #cbd5e1;
      max-width: 580px;
      line-height: 1.5;
    }
    .btn-doctor-whatsapp {
      background: #25d366;
      color: #ffffff;
      padding: 14px 26px;
      border-radius: 12px;
      font-weight: 700;
      font-size: 14.5px;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      flex-shrink: 0;
      transition: background 0.2s ease;
    }
    .btn-doctor-whatsapp:hover {
      background: #1eb956;
    }

    /* Site Footer */
    .site-footer {
      background: #102920;
      color: #ffffff;
      padding: 60px 0 30px 0;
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

  <!-- 404 Hero Section -->
  <main class="not-found-hero">
    <div class="apothecary-badge">
      <span>🌿 AYURVEDIC APOTHECARY • 404 REMEDY NOT FOUND</span>
    </div>

    <div class="error-number-graphic">404</div>
    <div class="error-graphic-overlay">🌱</div>

    <h1>This Remedy Has Wandered Off The Beaten Path</h1>
    <p class="subtitle">
      The botanical formulation or page you are seeking seems to have dissolved into the quiet natural groves. It may have been relocated in our dispensary, renamed, or prepared under a different classical formulation.
    </p>

    <!-- Interactive Remedy Search Bar -->
    <form class="search-remedy-bar" action="our-products.php" method="get">
      <input type="text" name="q" class="search-remedy-input" placeholder="Search remedies (e.g. pain oil, balm, hair care)...">
      <button type="submit" class="search-remedy-btn">Search Remedies</button>
    </form>

    <div class="hero-action-buttons">
      <a href="our-products.php" class="btn-hero-primary">Browse All 8 Remedies →</a>
      <a href="index.php" class="btn-hero-secondary">Return to Homepage</a>
    </div>
  </main>

  <!-- Popular Authentic Formulations Section -->
  <section class="popular-remedies-section">
    <div class="section-title-wrap">
      <h2>Explore Our Signature Formulations</h2>
      <p>Handcrafted classical AYUSH preparations trusted by thousands across India.</p>
    </div>

    <div class="products-grid-4">

      <!-- Product 1: Dr. MAYA -->
      <div class="product-remedy-card">
        <div class="card-img-wrap">
          <img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-1.webp" alt="Dr. MAYA Pain Relief Oil">
        </div>
        <div class="card-content">
          <div class="card-cat-badge">Joint & Muscle Care</div>
          <h3 class="card-title">Dr. MAYA Pain Relief Oil</h3>
          <p class="card-desc">Non-sticky Ayurvedic herbal oil for everyday back, neck, shoulder, and knee stiffness.</p>
          <div class="card-footer">
            <div class="card-price">₹599</div>
            <a href="product-dr-maya.php" class="card-btn">View Product →</a>
          </div>
        </div>
      </div>

      <!-- Product 2: Relx Oil -->
      <div class="product-remedy-card">
        <div class="card-img-wrap">
          <img src="https://healinghastha.com/wp-content/uploads/2021/03/Healing-Hastha-Relx-Oil-12.webp" alt="Relx Oil Roll-On">
        </div>
        <div class="card-content">
          <div class="card-cat-badge">Head & Congestion Comfort</div>
          <h3 class="card-title">Relx Oil Roll-On</h3>
          <p class="card-desc">Pocket botanical roll-on with Karpooram for soothing headache and stuffy-nose comfort.</p>
          <div class="card-footer">
            <div class="card-price">₹99</div>
            <a href="product-relx-oil.php" class="card-btn">View Product →</a>
          </div>
        </div>
      </div>

      <!-- Product 3: Sleep 8 Balm -->
      <div class="product-remedy-card">
        <div class="card-img-wrap">
          <img src="https://healinghastha.com/wp-content/uploads/2026/09/Sleep-8-2.webp" alt="Sleep 8 Pain Relief Balm">
        </div>
        <div class="card-content">
          <div class="card-cat-badge">Relaxing Balm</div>
          <h3 class="card-title">Sleep 8 Pain Relief Balm</h3>
          <p class="card-desc">Gentle temple & forehead massage balm for soothing evening personal care routines.</p>
          <div class="card-footer">
            <div class="card-price">₹199</div>
            <a href="product-sleep-8.php" class="card-btn">View Product →</a>
          </div>
        </div>
      </div>

      <!-- Product 4: Kaidarya Hair Oil -->
      <div class="product-remedy-card">
        <div class="card-img-wrap">
          <img src="https://healinghastha.com/wp-content/uploads/2021/03/Kaidarya-Hair-Oil-Cover-image-1024x1024.webp" alt="Kaidarya Herbal Hair Oil">
        </div>
        <div class="card-content">
          <div class="card-cat-badge">Hair & Scalp Vitality</div>
          <h3 class="card-title">Kaidarya Herbal Hair Oil</h3>
          <p class="card-desc">Traditional herbal blend for deep scalp massage, conditioning, and natural hair lustre.</p>
          <div class="card-footer">
            <div class="card-price">₹399</div>
            <a href="product-kaidarya-hair-oil.php" class="card-btn">View Product →</a>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- Doctor Consultation Banner -->
  <section class="doctor-help-banner">
    <div class="doctor-help-inner">
      <div class="doctor-help-text">
        <h3>Need Help Finding the Right Ayurvedic Remedy?</h3>
        <p>
          Our certified in-house Ayurvedic physicians can evaluate your symptoms and recommend the exact dosage and massage routine for chronic pain, stress, or hair care.
        </p>
      </div>
      <a href="https://wa.me/919000990005?text=Hello%20Dr.%20Masthan%20Yadav%20clinic%2C%20I%20would%20like%20to%20consult%20an%20Ayurvedic%20doctor%20regarding%20suitable%20remedies." target="_blank" class="btn-doctor-whatsapp">
        💬 Consult Doctor on WhatsApp
      </a>
    </div>
  </section>

  <!-- Site Footer -->
  <footer class="site-footer">
    <div class="footer-container">
      <div class="footer-grid-exact">
        <div class="footer-col-exact">
          <a href="index.php">
            <img src="https://healinghastha.com/wp-content/themes/flash-child/assets/Healing-Hastha-logo-White.png" alt="Healing Hastha" width="180" height="44">
          </a>
          <p style="margin-top: 14px; font-size: 13.5px; color: #cbd5e1; line-height: 1.6;">
            23+ years of clinically proven Ayurvedic formulations. Licensed by AYUSH, trusted across India.
          </p>
        </div>

        <div class="footer-col-exact">
          <h4>Navigation</h4>
          <ul class="footer-links-list">
            <li><a href="index.php">Home</a></li>
            <li><a href="our-products.php">All Remedies</a></li>
            <li><a href="our-story.php">Our Story</a></li>
            <li><a href="orders.php">Order History</a></li>
            <li><a href="contact-us.php">Contact Us</a></li>
          </ul>
        </div>

        <div class="footer-col-exact">
          <h4>Authentic Remedies</h4>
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
