<?php
/**
 * Healing Hastha - Authentic Ayurvedic Formulations
 * Page: knowledge-hub (Ayurvedic Clinical Journal & Wellness Hub)
 * AYUSH Licensed Facility - Hyderabad
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Knowledge Hub | Healing Hastha - Authentic Ayurvedic Wisdom & Science</title>
  <meta name="description" content="Explore Ayurvedic clinical wisdom, herbal formulation science, dosha balance, and natural healing routines curated by Dr. B. Masthan Yadav with 30+ years of clinical expertise.">
  <link rel="icon" href="https://healinghastha.com/wp-content/uploads/2025/06/Healing-Hastha-logo.png" type="image/png">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">

  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <!-- Live Theme CSS -->
  <link rel="stylesheet" href="live-style.css">

  <style>
    :root {
      --brand-forest: #1b4d3e;
      --brand-forest-dark: #0f3329;
      --brand-forest-light: #e8f0ec;
      --brand-terracotta: #c06c52;
      --brand-terracotta-dark: #a8563d;
      --brand-cream: #fdfaf6;
      --brand-cream-card: #f9f5ef;
      --brand-mint: #e8f5f0;
      --brand-peach: #fdf0eb;
      --brand-lavender: #f0eef8;
      
      --text-main: #23201d;
      --text-body: #475569;
      --text-muted: #64748b;
      --border-subtle: #ebdcd0;
      --border-light: #e2e8f0;

      --font-heading: 'Playfair Display', Georgia, serif;
      --font-body: 'Manrope', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      
      --radius-sm: 8px;
      --radius-md: 14px;
      --radius-lg: 20px;
      --radius-full: 9999px;
      --shadow-soft: 0 4px 20px rgba(0,0,0,0.04);
      --shadow-hover: 0 10px 30px rgba(27,77,62,0.08);
      --transition: all 0.25s ease;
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

    /* Unified Capsule Pill Navigation Bar */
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
    .header__logo-img {
      height: 48px !important;
      width: auto !important;
      object-fit: contain !important;
    }
    .header__nav-desktop {
      display: flex !important;
      align-items: center !important;
      gap: 6px !important;
      background: #f1ede7 !important;
      padding: 5px 8px !important;
      border-radius: 9999px !important;
      border: 1px solid rgba(27, 77, 62, 0.1) !important;
      box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.03) !important;
    }
    .header__nav-desktop .nav-link-custom {
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      padding: 7px 18px !important;
      border-radius: 9999px !important;
      font-size: 14px !important;
      font-weight: 600 !important;
      color: #4b5563 !important;
      text-decoration: none !important;
      transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
      line-height: 1.2 !important;
    }
    .header__nav-desktop .nav-link-custom:hover:not(.active) {
      color: var(--brand-forest) !important;
      background: rgba(27, 77, 62, 0.08) !important;
    }
    .header__nav-desktop .nav-link-custom.active {
      background: var(--brand-forest) !important;
      color: #ffffff !important;
      font-weight: 700 !important;
      box-shadow: 0 2px 10px rgba(27, 77, 62, 0.28) !important;
    }

    .header__actions {
      display: flex;
      align-items: center;
      gap: 16px;
    }
    .header__cart-btn {
      position: relative;
      background: transparent;
      border: none;
      cursor: pointer;
      color: var(--brand-forest);
      padding: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .header__cart-badge {
      position: absolute;
      top: -2px;
      right: -4px;
      background: var(--brand-terracotta);
      color: #ffffff;
      font-size: 11px;
      font-weight: 800;
      width: 18px;
      height: 18px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .header__mobile-toggle {
      display: none !important;
      background: none !important;
      border: none !important;
      color: var(--brand-forest) !important;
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

    /* Mobile Drawer */
    .mobile-drawer {
      position: fixed;
      top: 0;
      left: 0;
      width: 280px;
      height: 100vh;
      background: #ffffff;
      z-index: 2000;
      box-shadow: 4px 0 24px rgba(0,0,0,0.15);
      transform: translateX(-100%);
      transition: transform 0.3s ease;
      display: flex;
      flex-direction: column;
    }
    .mobile-drawer.open {
      transform: translateX(0);
    }
    .mobile-drawer-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.5);
      z-index: 1999;
      display: none;
    }
    .mobile-drawer-overlay.open {
      display: block;
    }
    .mobile-drawer-header {
      padding: 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 1px solid var(--border-light);
    }
    .mobile-nav-links {
      padding: 20px;
      display: flex;
      flex-direction: column;
      gap: 8px;
    }
    .mobile-nav-item {
      padding: 12px 16px;
      font-size: 15px;
      font-weight: 600;
      color: #334155;
      border-radius: 8px;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .mobile-nav-item.active {
      background: var(--brand-forest);
      color: #ffffff;
    }

    /* Page Container */
    .kh-container {
      max-width: 1280px;
      margin: 0 auto;
      padding: 40px 24px 80px 24px;
    }

    /* Breadcrumbs */
    .breadcrumbs {
      font-size: 13px;
      color: var(--text-muted);
      margin-bottom: 24px;
      display: flex;
      gap: 8px;
      align-items: center;
    }
    .breadcrumbs a {
      color: var(--brand-forest);
      font-weight: 600;
    }

    /* Hero Banner */
    .kh-hero {
      background: linear-gradient(135deg, #1b4d3e 0%, #0f3329 100%);
      border-radius: var(--radius-lg);
      padding: 50px 48px;
      color: #ffffff;
      margin-bottom: 40px;
      box-shadow: 0 10px 40px rgba(27, 77, 62, 0.15);
      position: relative;
      overflow: hidden;
    }
    .kh-hero::after {
      content: '';
      position: absolute;
      top: -100px;
      right: -80px;
      width: 320px;
      height: 320px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(192, 108, 82, 0.25) 0%, transparent 70%);
      pointer-events: none;
    }
    .kh-hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(255, 255, 255, 0.15);
      border: 1px solid rgba(255, 255, 255, 0.25);
      padding: 6px 14px;
      border-radius: var(--radius-full);
      font-size: 12px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 1px;
      margin-bottom: 16px;
    }
    .kh-hero h1 {
      font-family: var(--font-heading);
      font-size: 38px;
      line-height: 1.25;
      font-weight: 700;
      margin-bottom: 14px;
      max-width: 700px;
      color: #ffffff !important;
    }
    .kh-hero p {
      font-size: 16px;
      color: #e2e8f0;
      line-height: 1.6;
      max-width: 680px;
      margin-bottom: 28px;
    }

    /* Search & Filter Toolbar */
    .kh-toolbar {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      background: #ffffff;
      padding: 18px 24px;
      border-radius: var(--radius-md);
      border: 1px solid var(--border-subtle);
      box-shadow: var(--shadow-soft);
      margin-bottom: 36px;
    }
    .kh-filter-tabs {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
    }
    .kh-filter-btn {
      background: #f8fafc;
      border: 1px solid var(--border-light);
      padding: 8px 18px;
      border-radius: var(--radius-full);
      font-size: 13.5px;
      font-weight: 600;
      color: var(--text-body);
      cursor: pointer;
      transition: var(--transition);
    }
    .kh-filter-btn:hover {
      background: var(--brand-forest-light);
      color: var(--brand-forest);
    }
    .kh-filter-btn.active {
      background: var(--brand-forest);
      color: #ffffff;
      border-color: var(--brand-forest);
    }
    .kh-search-box {
      position: relative;
      flex: 1;
      max-width: 320px;
    }
    .kh-search-input {
      width: 100%;
      padding: 10px 14px 10px 38px;
      border-radius: var(--radius-full);
      border: 1.5px solid var(--border-light);
      background: #faf8f5;
      font-size: 13.5px;
      outline: none;
      transition: var(--transition);
    }
    .kh-search-input:focus {
      border-color: var(--brand-forest);
      background: #ffffff;
    }
    .kh-search-icon {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text-muted);
      pointer-events: none;
    }

    /* Featured Lead Article */
    .kh-featured {
      display: grid;
      grid-template-columns: 1.1fr 1fr;
      gap: 36px;
      background: #ffffff;
      border-radius: var(--radius-lg);
      border: 1px solid var(--border-subtle);
      overflow: hidden;
      margin-bottom: 48px;
      box-shadow: var(--shadow-soft);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .kh-featured:hover {
      box-shadow: var(--shadow-hover);
      transform: translateY(-4px);
    }
    .kh-featured-img-wrap {
      position: relative;
      min-height: 380px;
    }
    .kh-featured-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .kh-featured-content {
      padding: 40px 40px 40px 10px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .kh-category-tag {
      display: inline-block;
      align-self: flex-start;
      background: rgba(192, 108, 82, 0.12);
      color: var(--brand-terracotta);
      font-size: 12px;
      font-weight: 700;
      padding: 4px 12px;
      border-radius: var(--radius-full);
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 12px;
    }
    .kh-featured-title {
      font-family: var(--font-heading);
      font-size: 28px;
      font-weight: 700;
      color: var(--brand-forest);
      line-height: 1.3;
      margin-bottom: 14px;
    }
    .kh-featured-desc {
      font-size: 15px;
      color: var(--text-body);
      line-height: 1.65;
      margin-bottom: 24px;
    }
    .kh-article-meta {
      display: flex;
      align-items: center;
      gap: 16px;
      font-size: 13px;
      color: var(--text-muted);
      margin-bottom: 24px;
    }
    .kh-author {
      display: flex;
      align-items: center;
      gap: 8px;
      font-weight: 600;
      color: var(--text-main);
    }
    .kh-author-img {
      width: 28px;
      height: 28px;
      border-radius: 50%;
      object-fit: cover;
    }
    .btn-read-article {
      background: var(--brand-forest);
      color: #ffffff;
      padding: 12px 24px;
      border-radius: var(--radius-full);
      font-weight: 700;
      font-size: 14px;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      border: none;
      transition: background 0.2s ease;
      align-self: flex-start;
    }
    .btn-read-article:hover {
      background: var(--brand-forest-dark);
    }

    /* Articles Grid */
    .kh-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 30px;
      margin-bottom: 50px;
    }
    .kh-card {
      background: #ffffff;
      border-radius: var(--radius-md);
      border: 1px solid var(--border-subtle);
      overflow: hidden;
      display: flex;
      flex-direction: column;
      box-shadow: var(--shadow-soft);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      cursor: pointer;
    }
    .kh-card:hover {
      transform: translateY(-6px);
      box-shadow: var(--shadow-hover);
    }
    .kh-card-img-wrap {
      position: relative;
      height: 220px;
      overflow: hidden;
    }
    .kh-card-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.4s ease;
    }
    .kh-card:hover .kh-card-img {
      transform: scale(1.05);
    }
    .kh-card-badge {
      position: absolute;
      top: 14px;
      left: 14px;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(4px);
      color: var(--brand-forest);
      font-size: 11.5px;
      font-weight: 700;
      padding: 4px 12px;
      border-radius: var(--radius-full);
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    .kh-card-body {
      padding: 24px;
      display: flex;
      flex-direction: column;
      flex: 1;
    }
    .kh-card-title {
      font-family: var(--font-heading);
      font-size: 20px;
      font-weight: 700;
      color: var(--brand-forest);
      line-height: 1.35;
      margin-bottom: 10px;
    }
    .kh-card-excerpt {
      font-size: 14px;
      color: var(--text-body);
      line-height: 1.6;
      margin-bottom: 18px;
      flex: 1;
    }
    .kh-card-footer {
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-top: 1px solid #f1ede7;
      padding-top: 14px;
      font-size: 12.5px;
      color: var(--text-muted);
    }
    .kh-card-link-text {
      color: var(--brand-terracotta);
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      gap: 4px;
      transition: gap 0.2s ease;
    }
    .kh-card:hover .kh-card-link-text {
      gap: 8px;
    }

    /* Doctor Consultation CTA Section */
    .kh-cta-box {
      background: linear-gradient(135deg, #f4ede2 0%, #fae8df 100%);
      border: 1.5px solid var(--border-subtle);
      border-radius: var(--radius-lg);
      padding: 40px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 32px;
      margin-top: 20px;
    }
    .kh-cta-text h3 {
      font-family: var(--font-heading);
      font-size: 26px;
      font-weight: 700;
      color: var(--brand-forest);
      margin-bottom: 8px;
    }
    .kh-cta-text p {
      font-size: 15px;
      color: var(--text-body);
      max-width: 620px;
    }
    .btn-cta-whatsapp {
      background: #25d366;
      color: #ffffff;
      padding: 14px 28px;
      border-radius: var(--radius-full);
      font-weight: 700;
      font-size: 14.5px;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      white-space: nowrap;
      transition: background 0.2s ease;
    }
    .btn-cta-whatsapp:hover {
      background: #1eb956;
    }

    /* Full Article Modal */
    .article-modal {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.7);
      z-index: 3000;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 24px;
      backdrop-filter: blur(5px);
    }
    .article-modal.open {
      display: flex;
    }
    .article-modal-card {
      background: #ffffff;
      border-radius: var(--radius-lg);
      max-width: 800px;
      width: 100%;
      max-height: 90vh;
      overflow-y: auto;
      box-shadow: 0 24px 60px rgba(0,0,0,0.25);
      position: relative;
      padding: 40px;
    }
    .modal-close-btn {
      position: absolute;
      top: 20px;
      right: 20px;
      background: #f1f5f9;
      border: 1px solid #cbd5e1;
      width: 36px;
      height: 36px;
      border-radius: 50%;
      font-size: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      color: #475569;
      transition: all 0.2s ease;
      z-index: 10;
    }
    .modal-close-btn:hover {
      background: #e2e8f0;
      color: #1e293b;
    }
    .modal-article-header {
      border-bottom: 1.5px solid #ede8e1;
      padding-bottom: 24px;
      margin-bottom: 24px;
    }
    .modal-article-title {
      font-family: var(--font-heading);
      font-size: 30px;
      color: var(--brand-forest);
      font-weight: 700;
      line-height: 1.25;
      margin-bottom: 14px;
    }
    .modal-article-body {
      font-size: 15.5px;
      color: var(--text-body);
      line-height: 1.8;
    }
    .modal-article-body h4 {
      font-family: var(--font-heading);
      color: var(--brand-forest);
      font-size: 20px;
      margin: 24px 0 10px 0;
    }
    .modal-article-body p {
      margin-bottom: 16px;
    }
    .modal-article-body ul {
      margin: 12px 0 18px 24px;
      color: var(--text-body);
    }
    .modal-article-body li {
      margin-bottom: 8px;
    }
    .modal-callout-remedy {
      background: #faf8f5;
      border: 1.5px solid var(--border-subtle);
      border-radius: var(--radius-md);
      padding: 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      margin-top: 28px;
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
    .footer-col-exact h4 {
      font-family: var(--font-heading);
      color: #ffffff;
      font-size: 18px;
      margin-bottom: 18px;
    }
    .footer-links-list {
      list-style: none;
    }
    .footer-links-list li {
      margin-bottom: 10px;
    }
    .footer-links-list a {
      color: #cbd5e1;
      font-size: 14px;
      transition: color 0.2s ease;
    }
    .footer-links-list a:hover {
      color: #ffffff;
    }
    .footer-bottom {
      border-top: 1px solid rgba(255,255,255,0.1);
      padding-top: 24px;
      text-align: center;
      font-size: 13px;
      color: #94a3b8;
    }

    @media (max-width: 991px) {
      .kh-featured {
        grid-template-columns: 1fr;
      }
      .kh-featured-content {
        padding: 28px;
      }
      .kh-grid {
        grid-template-columns: repeat(2, 1fr);
      }
      .kh-cta-box {
        flex-direction: column;
        align-items: flex-start;
      }
    }

    @media (max-width: 768px) {
      .kh-grid {
        grid-template-columns: 1fr;
      }
      .footer-grid-exact {
        grid-template-columns: 1fr;
        gap: 28px;
      }
      .kh-hero {
        padding: 32px 24px;
      }
      .kh-hero h1 {
        font-size: 28px;
      }
      .article-modal-card {
        padding: 24px;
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

    <!-- Top Announcement Bar -->
  <div class="announcement-bar">
    🌿 Free Delivery on all prepaid orders above ₹500 • <span>Authentic Classical Ayurveda direct from Valaja</span> • Certified AYUSH Facility
  </div>

<!-- Header with Capsule Pill Navigation -->
  <header class="header">
    <div class="header__container">
      <!-- Brand Logo -->
      <a href="index.php" class="header__logo-link">
        <img src="https://healinghastha.com/wp-content/uploads/2025/06/Healing-Hastha-logo.png" alt="Healing Hastha" class="header__logo-img" width="180" height="50" fetchpriority="high" decoding="async">
      </a>

      <!-- Desktop Navigation Links (Capsule Pill Style) -->
      <nav class="header__nav-desktop">
        <a href="index.php" class="nav-link-custom">Home</a>
        <a href="our-products.php" class="nav-link-custom">Products</a>
        <a href="our-story.php" class="nav-link-custom">Our Story</a>
        <a href="knowledge-hub.php" class="nav-link-custom active">Knowledge Hub</a>
        <a href="orders.php" class="nav-link-custom">Orders</a>
        <a href="contact-us.php" class="nav-link-custom">Contact</a>
      </nav>

      <!-- Cart Action & Mobile Toggle -->
      <div class="header__actions">
                <!-- Account / Sign In Action -->
        <a href="login.php" class="header__account-btn" id="headerUserBtn" title="Account / Sign In">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
            <circle cx="12" cy="7" r="4"></circle>
          </svg>
          <span class="header__account-text" id="headerUserName">Sign In</span>
        </a>
<a href="checkout.php" class="header__cart-btn" aria-label="Shopping cart">
          <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
          </svg>
          <span id="headerCartBadge" class="header__cart-badge">0</span>
        </a>

        <button type="button" class="header__mobile-toggle" onclick="toggleMobileNav()" aria-label="Toggle Navigation Menu">
          ☰
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Drawer -->
  <div class="mobile-drawer-overlay" id="mobileOverlay" onclick="toggleMobileNav()"></div>
  <aside class="mobile-drawer" id="mobileDrawer">
    <div class="mobile-drawer-header">
      <img src="https://healinghastha.com/wp-content/uploads/2025/06/Healing-Hastha-logo.png" alt="Healing Hastha" style="height:36px;">
      <button type="button" style="background:none; border:none; font-size:22px; cursor:pointer;" onclick="toggleMobileNav()">✕</button>
    </div>
    <nav class="mobile-nav-links">
      <a href="index.php" class="mobile-nav-item">🏠 Home</a>
      <a href="our-products.php" class="mobile-nav-item">🌿 Our Herbal Products</a>
      <a href="our-story.php" class="mobile-nav-item">🩺 Our Story (Dr. Masthan)</a>
      <a href="knowledge-hub.php" class="mobile-nav-item active">📖 Knowledge Hub</a>
      <a href="orders.php" class="mobile-nav-item">📦 My Orders</a>
      <a href="contact-us.php" class="mobile-nav-item">📞 Contact Us</a>
          <a href="login.php" class="mobile-nav-item" id="mobileAccountLink">👤 Sign In / Register</a>
</nav>
  </aside>

  <!-- Main Container -->
  <main class="kh-container">

    <!-- Breadcrumbs -->
    <nav class="breadcrumbs">
      <a href="index.php">Home</a>
      <span>/</span>
      <span>Knowledge Hub</span>
    </nav>

    <!-- Page Hero Banner -->
    <section class="kh-hero">
      <span class="kh-hero-badge">🌿 Ayurvedic Clinical Wisdom</span>
      <h1>Knowledge Hub & Holistic Living</h1>
      <p>
        Explore evidence-based Ayurvedic medicine, multi-herb synergy, dosha balance, and restorative routines formulated by Dr. B. Masthan Yadav with over three decades of clinical practice.
      </p>
    </section>

    <!-- Filter & Search Toolbar -->
    <section class="kh-toolbar">
      <div class="kh-filter-tabs">
        <button type="button" class="kh-filter-btn active" onclick="filterArticles('all', this)">All Topics</button>
        <button type="button" class="kh-filter-btn" onclick="filterArticles('pain', this)">Pain & Joint Health</button>
        <button type="button" class="kh-filter-btn" onclick="filterArticles('sleep', this)">Sleep & Stress</button>
        <button type="button" class="kh-filter-btn" onclick="filterArticles('hair', this)">Hair & Scalp</button>
        <button type="button" class="kh-filter-btn" onclick="filterArticles('lifestyle', this)">Daily Ayurveda</button>
      </div>

      <div class="kh-search-box">
        <svg class="kh-search-icon" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
        <input type="text" id="khSearchInput" class="kh-search-input" placeholder="Search remedies, herbs, symptoms..." oninput="handleArticleSearch()">
      </div>
    </section>

    <!-- Featured Lead Editorial Article -->
    <section class="kh-featured" id="featuredArticleSection">
      <div class="kh-featured-img-wrap">
        <img src="https://healinghastha.com/wp-content/uploads/2026/11/Muscle_Stiffness_and_Everyday_Aches_Sleep_8_Pain_Relief_Balm-1024x470.webp" alt="Sleep 8 Pain Relief Balm: Everyday Muscle Care and Comfort" class="kh-featured-img">
      </div>
      <div class="kh-featured-content">
        <span class="kh-category-tag">Herbal Products</span>
        <h2 class="kh-featured-title">Sleep 8 Pain Relief Balm: Everyday Muscle Care and Comfort</h2>
        <p class="kh-featured-desc">
          A stiff neck after a long day at your desk, sore shoulders after a busy week, or tight legs after standing for hours can make everyday life feel heavier. Discover how targeted Ayurvedic botanicals release deep muscular tension to promote restful restorative sleep.
        </p>
        <div class="kh-article-meta">
          <div class="kh-author">
            <img src="https://healinghastha.com/wp-content/themes/flash-child/assets/doctor-sitting.png" alt="Dr. B. Masthan Yadav" class="kh-author-img">
            <span>By Dr. B. Masthan Yadav</span>
          </div>
          <span>•</span>
          <span>November 13, 2026</span>
          <span>•</span>
          <span>10 min read</span>
        </div>
        <button type="button" class="btn-read-article" onclick="openArticleModal(1)">
          Read Full Article <span>→</span>
        </button>
      </div>
    </section>

    <!-- Articles Grid Section -->
    <section class="kh-grid" id="articlesGrid">
      <!-- Populated via JavaScript -->
    </section>

    
    <!-- =========================================
         WATCH & LEARN - YOUTUBE VIDEO SECTION (FROM ORIGINAL WEBSITE)
    ========================================== -->
    <section class="kh-youtube-section" style="margin-top: 4rem; margin-bottom: 3.5rem; background: #ffffff; border-radius: 24px; border: 1px solid rgba(27,77,62,0.1); padding: 2.5rem 2rem; box-shadow: 0 10px 30px rgba(0,0,0,0.03);">
      <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; margin-bottom: 2rem; gap: 1rem;">
        <div>
          <span style="text-transform: uppercase; color: var(--brand-terracotta); font-weight: 700; letter-spacing: 1.5px; font-size: 12px; display: block; margin-bottom: 4px;">Expert Clinical Video Guidance</span>
          <h2 style="font-family: var(--font-heading); color: var(--brand-forest); font-size: clamp(24px, 2.5vw, 32px); margin: 0; font-weight: 700;">Watch &amp; Learn with Dr. Masthan Yadav</h2>
          <p style="color: var(--text-muted); font-size: 14.5px; margin: 6px 0 0 0;">Authentic Ayurvedic formulations, self-care routines, and herb science videos</p>
        </div>
        <a href="https://www.youtube.com/@DrMastanYadav/videos" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 8px; background: #ff0000; color: #ffffff; padding: 10px 22px; border-radius: 50px; font-weight: 600; font-size: 13.5px; text-decoration: none; box-shadow: 0 4px 15px rgba(255,0,0,0.25); transition: all 0.2s ease;">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
          Visit Official YouTube Channel →
        </a>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
        <!-- Video Card 1 -->
        <a href="https://www.youtube.com/@DrMastanYadav/videos" target="_blank" rel="noopener noreferrer" style="background: var(--brand-cream-card); border-radius: 16px; overflow: hidden; border: 1px solid rgba(27,77,62,0.08); text-decoration: none; color: inherit; transition: transform 0.2s, box-shadow 0.2s; display: flex; flex-direction: column;">
          <div style="position: relative; height: 160px; background: #000; overflow: hidden; display: flex; align-items: center; justify-content: center;">
            <img src="https://healinghastha.com/wp-content/uploads/2026/11/Muscle_Stiffness_and_Everyday_Aches_Sleep_8_Pain_Relief_Balm-1024x470.webp" alt="Neck & Shoulder Pain Relief Video" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.85;">
            <div style="position: absolute; width: 44px; height: 44px; border-radius: 50%; background: rgba(226,125,96,0.95); display: flex; align-items: center; justify-content: center; color: white; box-shadow: 0 4px 15px rgba(0,0,0,0.3);">
              ▶
            </div>
          </div>
          <div style="padding: 1.25rem;">
            <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--brand-terracotta);">Clinical Routine</span>
            <h4 style="font-size: 15px; font-weight: 700; color: var(--brand-forest); margin: 6px 0 8px 0; line-height: 1.35;">Managing Severe Neck &amp; Lower Back Spasms at Home</h4>
            <span style="font-size: 12.5px; color: var(--text-muted);">Watch with Dr. Masthan Yadav • YouTube</span>
          </div>
        </a>

        <!-- Video Card 2 -->
        <a href="https://www.youtube.com/@DrMastanYadav/videos" target="_blank" rel="noopener noreferrer" style="background: var(--brand-cream-card); border-radius: 16px; overflow: hidden; border: 1px solid rgba(27,77,62,0.08); text-decoration: none; color: inherit; transition: transform 0.2s, box-shadow 0.2s; display: flex; flex-direction: column;">
          <div style="position: relative; height: 160px; background: #000; overflow: hidden; display: flex; align-items: center; justify-content: center;">
            <img src="https://healinghastha.com/wp-content/uploads/2026/10/Healing-Hastha-RELX-Oil-Nightstand-Scene-1024x469.png" alt="Nocturnal Breathing & Congestion Video" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.85;">
            <div style="position: absolute; width: 44px; height: 44px; border-radius: 50%; background: rgba(226,125,96,0.95); display: flex; align-items: center; justify-content: center; color: white; box-shadow: 0 4px 15px rgba(0,0,0,0.3);">
              ▶
            </div>
          </div>
          <div style="padding: 1.25rem;">
            <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--brand-terracotta);">Sleep Wellness</span>
            <h4 style="font-size: 15px; font-weight: 700; color: var(--brand-forest); margin: 6px 0 8px 0; line-height: 1.35;">Nighttime Congestion &amp; Snoring: Natural Ayurvedic Solutions</h4>
            <span style="font-size: 12.5px; color: var(--text-muted);">Watch with Dr. Masthan Yadav • YouTube</span>
          </div>
        </a>

        <!-- Video Card 3 -->
        <a href="https://www.youtube.com/@DrMastanYadav/videos" target="_blank" rel="noopener noreferrer" style="background: var(--brand-cream-card); border-radius: 16px; overflow: hidden; border: 1px solid rgba(27,77,62,0.08); text-decoration: none; color: inherit; transition: transform 0.2s, box-shadow 0.2s; display: flex; flex-direction: column;">
          <div style="position: relative; height: 160px; background: #000; overflow: hidden; display: flex; align-items: center; justify-content: center;">
            <img src="https://healinghastha.com/wp-content/uploads/2022/04/Bhringraj-Blog-4.jpg" alt="Bhringraj & Hair Care Video" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.85;">
            <div style="position: absolute; width: 44px; height: 44px; border-radius: 50%; background: rgba(226,125,96,0.95); display: flex; align-items: center; justify-content: center; color: white; box-shadow: 0 4px 15px rgba(0,0,0,0.3);">
              ▶
            </div>
          </div>
          <div style="padding: 1.25rem;">
            <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--brand-terracotta);">Herb Science</span>
            <h4 style="font-size: 15px; font-weight: 700; color: var(--brand-forest); margin: 6px 0 8px 0; line-height: 1.35;">Bhringraj &amp; Kaidarya: How Traditional Herbal Oils Reverse Hair Fall</h4>
            <span style="font-size: 12.5px; color: var(--text-muted);">Watch with Dr. Masthan Yadav • YouTube</span>
          </div>
        </a>
      </div>
    </section>

    <!-- Doctor Consultation Callout -->
    <section class="kh-cta-box">
      <div class="kh-cta-text">
        <h3>Have a Specific Health Concern or Dosha Imbalance?</h3>
        <p>
          Connect directly with certified Ayurvedic physicians from Dr. Masthan Yadav's clinical team. We provide personalized dosage recommendations, herbal application timings, and holistic lifestyle guidance.
        </p>
      </div>
      <a href="https://wa.me/919000990005?text=Hello%20Healing%20Hastha%20Team%2C%20I%20would%20like%20Ayurvedic%20guidance" target="_blank" class="btn-cta-whatsapp">
        💬 Consult Doctor on WhatsApp
      </a>
    </section>

  </main>

  <!-- Full Article Modal -->
  <div class="article-modal" id="articleModal">
    <div class="article-modal-card">
      <button type="button" class="modal-close-btn" onclick="closeArticleModal()" aria-label="Close modal">✕</button>
      
      <div class="modal-article-header">
        <span class="kh-category-tag" id="modalCategory">Pain & Joint Health</span>
        <h2 class="modal-article-title" id="modalTitle">Article Title</h2>
        <div class="kh-article-meta" style="margin-bottom: 0;">
          <div class="kh-author">
            <img src="https://healinghastha.com/wp-content/themes/flash-child/assets/doctor-sitting.png" alt="Dr. B. Masthan Yadav" class="kh-author-img">
            <span>By Dr. B. Masthan Yadav (B.A.M.S)</span>
          </div>
          <span>•</span>
          <span id="modalReadTime">6 min read</span>
        </div>
      </div>

      <div class="modal-article-body" id="modalBody">
        <!-- Injected via JavaScript -->
      </div>

      <div class="modal-callout-remedy" id="modalRemedyBox">
        <div>
          <strong style="color: var(--brand-forest); font-size: 14.5px;" id="modalRemedyName">Recommended Remedy</strong>
          <p style="font-size: 13px; color: var(--text-muted); margin: 2px 0 0 0;" id="modalRemedyDesc">Formulated with 100% natural herbs at our Hyderabad AYUSH facility.</p>
        </div>
        <a href="our-products.php" id="modalRemedyLink" class="btn-read-article" style="white-space: nowrap; font-size: 13px; padding: 10px 20px;">
          View Formulation →
        </a>
      </div>
    </div>
  </div>

  <!-- Site Footer -->
  <footer class="site-footer">
    <div class="footer-container">
      <div class="footer-grid-exact">
        <div class="footer-col-exact">
          <a href="index.php">
            <img src="https://healinghastha.com/wp-content/themes/flash-child/assets/Healing-Hastha-logo-White.png" alt="Healing Hastha" width="180" height="44">
          </a>
          <p style="margin-top: 14px; font-size: 13.5px; color: #cbd5e1; line-height: 1.6;">
            Bringing you 23+ years of Ayurvedic clinical excellence. Licensed by AYUSH, formulated by Dr. B. Masthan Yadav.
          </p>
        </div>

        <div class="footer-col-exact">
          <h4>Quick Links</h4>
          <ul class="footer-links-list">
            <li><a href="index.php">Home</a></li>
            <li><a href="our-products.php">All Remedies</a></li>
            <li><a href="our-story.php">Our Story</a></li>
            <li><a href="knowledge-hub.php">Knowledge Hub</a></li>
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
            <li style="color: #cbd5e1; font-size: 13.5px;">📞 +91 94943 00800</li>
            <li style="color: #cbd5e1; font-size: 13.5px;">💬 WhatsApp: +91 9000990005</li>
            <li style="color: #cbd5e1; font-size: 13.5px;">📍 Kukatpally, Hyderabad, India</li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <p>© <?php echo date("Y"); ?> Healing Hastha Herbals Pvt. Ltd. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <!-- Knowledge Hub Script -->
  <script>
    const articlesData = [
      {
            "id": 1,
            "title": "Sleep 8 Pain Relief Balm: Everyday Muscle Care and Comfort",
            "category": "pain",
            "categoryLabel": "Pain Relief & Muscle Care",
            "readTime": "10 min read",
            "date": "November 13, 2026",
            "img": "https://healinghastha.com/wp-content/uploads/2026/11/Muscle_Stiffness_and_Everyday_Aches_Sleep_8_Pain_Relief_Balm-1024x470.webp",
            "excerpt": "A stiff neck after a long day at your desk, sore shoulders after a busy week, or tight legs after standing can disrupt your night. Discover how targeted Ayurvedic botanicals release deep muscular tension to promote restful sleep.",
            "remedyName": "Sleep 8 Pain Relief Balm (50g)",
            "remedyDesc": "Soothing camphor, wintergreen and menthol balm for desk-neck, back tension, and stiffness.",
            "remedyLink": "product-sleep-8.php",
            "bodyHtml": "\n          <h4>Everyday Muscle Care and Restorative Comfort</h4>\n          <p>A stiff neck after a long day at your desk, sore shoulders after a busy week, or tight legs after standing for hours can make everyday life feel heavier than it needs to be. For many people, this daily discomfort is simply accepted as part of modern living.</p>\n          <h4>Why Muscle Discomfort Strikes After Work</h4>\n          <p>Prolonged sitting at screens and repetitive strain place continuous stress on muscle fibers in the neck, upper back, and shoulders. In Ayurvedic physiology, this is governed by aggravated Vata dosha creating stiffness (stambha) and localized circulatory sluggishness.</p>\n          <h4>The Power of Camphor, Menthol & Wintergreen</h4>\n          <p>Ayurvedic herbs provide deep penetrative warmth followed by a long-lasting cooling relief. Camphor (Karpoora) stimulates peripheral blood vessels to flush metabolic waste, while Wintergreen oil (Gandhapura Taila) delivers natural methyl salicylate to relax tight connective tissues.</p>\n          <h4>Clinical Application Ritual</h4>\n          <p>Gently massage a pea-sized amount onto the neck, trapezoids, or lower back 15\u201320 minutes before bedtime. Inhale the soothing aromatic vapors to calm the nervous system and transition into deep sleep.</p>\n        "
      },
      {
            "id": 2,
            "title": "Blocked Nose at Night? Causes, Natural Relief & Tips for Better Sleep",
            "category": "sleep",
            "categoryLabel": "Sleep & Breathing",
            "readTime": "6 min read",
            "date": "October 16, 2026",
            "img": "https://healinghastha.com/wp-content/uploads/2026/10/Healing-Hastha-RELX-Oil-Nightstand-Scene-1024x469.png",
            "excerpt": "A blocked or stuffy nose can make even a normal night feel uncomfortable. When breathing through the nose becomes difficult, falling asleep takes longer and morning dryness sets in. Learn natural ways to clear nocturnal congestion.",
            "remedyName": "Relx Roll-On Inhalant Oil",
            "remedyDesc": "Fast-acting Eucalyptus and Nilgiri herbal roll-on for clear nighttime nasal passages.",
            "remedyLink": "product-relx-oil.php",
            "bodyHtml": "\n          <h4>Nocturnal Nasal Congestion & Sleep Architecture</h4>\n          <p>A blocked or stuffy nose can make even a normal night feel uncomfortable. When breathing through the nose becomes difficult, falling asleep takes longer, and frequent awakenings leave you groggy and fatigued by sunrise.</p>\n          <h4>Why Congestion Worsens When Lying Flat</h4>\n          <p>When you transition from upright posture to lying down, blood flow redistribution naturally increases mucosal swelling in nasal turbinates. In Ayurveda, the nocturnal hours from 6 PM to 10 PM are dominated by Kapha dosha, which naturally accumulates heaviness, mucous, and fluid retention.</p>\n          <h4>Herbal Inhalants vs Chemical Decongestants</h4>\n          <p>Over-the-counter chemical nasal sprays frequently cause rebound congestion (rhinitis medicamentosa) within 3 to 5 days. Plant aromatics such as Eucalyptus (Nilgiri), Pudina Satva (Menthol), and Karpoora provide gentle mucosal opening without damaging delicate ciliated respiratory epithelium.</p>\n          <h4>Nightstand Routine</h4>\n          <p>Apply 2 to 3 glides of Relx Roll-On onto your temples, chest, or pillow sham before resting your head. The micro-vapors gently open airways and encourage effortless diaphragmatic breathing.</p>\n        "
      },
      {
            "id": 3,
            "title": "Benefits of Aloe Vera for Hair",
            "category": "hair",
            "categoryLabel": "Hair Care & Scalp Health",
            "readTime": "4 min read",
            "date": "May 5, 2022",
            "img": "https://healinghastha.com/wp-content/uploads/2022/05/Benefits-of-Aloe-Vera-for-Hair.jpg",
            "excerpt": "Aloe vera is a well-known super-hydrator that you've probably smeared on your body and face\u2014but it also works wonders on your scalp. Discover how Kumari strengthens roots, removes dandruff, and locks in moisture.",
            "remedyName": "Kaidarya Herbal Hair Oil",
            "remedyDesc": "Pure Ayurvedic hair revitalizer infused with Kumari (Aloe Vera), Curry Leaves, and Bhringraj.",
            "remedyLink": "product-kaidarya-hair-oil.php",
            "bodyHtml": "\n          <h4>The Ancient 'Kumari' Plant for Follicular Vitality</h4>\n          <p>Aloe vera, known classically in Sanskrit as <em>Kumari</em> (the youthful maiden), is celebrated in the Charaka Samhita as a cooling rejuvenator (Sheeta virya rasayana). While renowned for sun-parched skin, its botanical gel holds unmatched benefits for scalp ecology.</p>\n          <h4>Enzymatic Cleansing & Dandruff Elimination</h4>\n          <p>Aloe vera contains proteolytic enzymes which safely break down dead skin cells and sebum plugs clogging the hair follicles. By unclogging the follicular ostia, hair strands emerge thicker and free from flaking or scalp pruritus.</p>\n          <h4>Moisture Lock & Natural Conditioning</h4>\n          <p>Rich in polysaccharides and essential amino acids, Aloe mimics keratin structure. It binds deep moisture into the hair cortex, reducing breakage, frizz, and heat damage without leaving artificial silicone residue.</p>\n          <h4>How to Combine with Ayurvedic Oils</h4>\n          <p>When infused into cold-pressed coconut or sesame oil with Bhringraj, Aloe acts as a carrier vehicle that drives cooling therapeutic alkaloids directly into deep dermal papillae.</p>\n        "
      },
      {
            "id": 4,
            "title": "Curry Leaves For Hair Growth: 6 Surprising Benefits You Must Know",
            "category": "hair",
            "categoryLabel": "Hair Care & Scalp Health",
            "readTime": "3 min read",
            "date": "April 5, 2022",
            "img": "https://healinghastha.com/wp-content/uploads/2022/04/Curry-leaves.jpg",
            "excerpt": "Healthy and voluminous hair is a dream come true for everyone. Curry leaves (Kaidarya) are packed with beta-carotene, amino acids, and essential minerals that stop shedding and reverse premature greying at the roots.",
            "remedyName": "Kaidarya Herbal Hair Oil",
            "remedyDesc": "Rich in antioxidants and beta-carotene from fresh curry leaves to arrest premature greying.",
            "remedyLink": "product-kaidarya-hair-oil.php",
            "bodyHtml": "\n          <h4>Kaidarya: The Secret Gem of Traditional Kitchens</h4>\n          <p>While curry leaves are an essential tempering agent across South Indian culinary heritage, their therapeutic application in Ayurvedic hair oils (Keshya thailams) has been preserved for over two millennia under the Sanskrit title <em>Kaidarya</em>.</p>\n          <h4>Rich in Beta-Carotene & Plant Proteins</h4>\n          <p>Hair is predominantly keratin protein. Curry leaves are exceptionally high in amino acids, antioxidants, and beta-carotene, which strengthen the hair shaft and actively inhibit follicular miniaturization.</p>\n          <h4>Arresting Premature Greying (Akalapalitya)</h4>\n          <p>Premature greying is attributed to aggravated Pitta burning away natural melanin pigment. Curry leaves contain rich trace minerals\u2014including copper, iron, and flavonoids\u2014that protect melanocyte cellular integrity.</p>\n          <h4>Clinical Oil Preparation</h4>\n          <p>Traditional preparation involves slow-simmering fresh leaves in cold-pressed sesame oil until the moisture completely evaporates, leaving behind a deep emerald oil rich in fat-soluble botanical compounds.</p>\n        "
      },
      {
            "id": 5,
            "title": "Bhringraj \u2013 The Ayurvedic Wonder Herb for Hair",
            "category": "hair",
            "categoryLabel": "Classical Herbs",
            "readTime": "3 min read",
            "date": "April 5, 2022",
            "img": "https://healinghastha.com/wp-content/uploads/2022/04/Bhringraj-Blog-4.jpg",
            "excerpt": "Hair has always been the crowning glory of human beauty. Known as 'Keshraj' (King of Hair), Bhringraj stimulates anagen hair growth cycles, improves blood flow to the scalp, and calms an overactive nervous system.",
            "remedyName": "Kaidarya Herbal Hair Oil",
            "remedyDesc": "Keshya rasayana formulation with certified wild-crafted Bhringraj extract for follicular strength.",
            "remedyLink": "product-kaidarya-hair-oil.php",
            "bodyHtml": "\n          <h4>The Botanical King of Hair: Eclipta Alba</h4>\n          <p>In the Bhavaprakasha Nighantu, Bhringraj (Eclipta prostrata) is titled <em>Keshraja</em>. Renowned for its distinctive small white flowers, this marsh herb has been scientifically documented to transition resting telogen follicles back into active anagen growth.</p>\n          <h4>Micro-Circulation Enhancement</h4>\n          <p>Massaging scalp tissues with warm Bhringraj thailam promotes local vasodilation. Nutrient-dense blood flows directly to the root bulb, reinforcing thin, brittle strands against mechanical traction and styling stress.</p>\n          <h4>Calming Stress-Induced Hair Fall</h4>\n          <p>Telogen effluvium (sudden hair shedding) is frequently triggered by mental overload, cortisol spikes, and poor sleep. Bhringraj is a recognized neuro-tonic (Medhya rasayana) that cools the head and lowers central nervous tension.</p>\n          <h4>Application Technique</h4>\n          <p>Apply 10\u201315 drops directly to scalp sections, gently massaging with fingertip circular motions for 5 minutes before leaving overnight or washing with an herbal cleanser.</p>\n        "
      },
      {
            "id": 6,
            "title": "Choose the Best Ayurvedic Herbs",
            "category": "lifestyle",
            "categoryLabel": "Ayurvedic Wisdom",
            "readTime": "2 min read",
            "date": "March 18, 2021",
            "img": "https://healinghastha.com/wp-content/uploads/2021/03/blog-image-1-1024x294.jpg",
            "excerpt": "Ayurveda is an ancient medicinal body of knowledge that dates back over 10,000 years. Discover the critical criteria Dr. Masthan Yadav uses to source, harvest, and extract authentic medicinal botanicals with zero adulteration.",
            "remedyName": "Ekha Mukhi Face Oil",
            "remedyDesc": "Handcrafted single-source Ayurvedic face nectar for balanced Tridosha equilibrium.",
            "remedyLink": "product-ekhamukhi-oil.php",
            "bodyHtml": "\n          <h4>The Siddha & Vedic Lineage of Botanical Harvesting</h4>\n          <p>Ayurveda is an ancient medicinal body of knowledge that dates back to the Tamil Siddhas in the South over 10,000 years ago. Siddhas discovered the natural secrets of longevity and the profound healing signatures hidden in regional plants.</p>\n          <h4>The 4 Pillars of Authentic Herb Selection</h4>\n          <ul>\n            <li><strong>Desha (Native Habitat):</strong> Herbs harvested from their native wild soil possess vastly higher active phytonutrients than greenhouse monocultures.</li>\n            <li><strong>Kala (Seasonal Timing):</strong> Roots are gathered in autumn, leaves in monsoon, and bark in spring when sap concentration is at its peak.</li>\n            <li><strong>Shuddhi (Purification):</strong> Rigorous classical shodhana protocols remove heavy metals, dust, and microbial contaminants.</li>\n            <li><strong>Paka (Traditional Slow Cooking):</strong> Authentic Taila Paka Vidhi requires 72 to 96 hours of controlled temperature simmering.</li>\n          </ul>\n        "
      },
      {
            "id": 7,
            "title": "Why is Ayurveda Relevant Even Today?",
            "category": "lifestyle",
            "categoryLabel": "Holistic Healing",
            "readTime": "2 min read",
            "date": "March 18, 2021",
            "img": "https://healinghastha.com/wp-content/uploads/2021/03/blog-image1-1024x294.jpg",
            "excerpt": "Ayurveda is a simple yet effective body of medicine stemming from the ancient Vedas. In a world of chronic lifestyle ailments, synthetic pills, and stress, discover why root-cause natural medicine is more essential than ever.",
            "remedyName": "Dr. MAYA Pain Relief Oil",
            "remedyDesc": "30+ years of clinical formulations bridging classical Vedic texts with modern lifestyle aches.",
            "remedyLink": "product-dr-maya.php",
            "bodyHtml": "\n          <h4>Timeless Medicine for the Modern Lifestyle Epidemic</h4>\n          <p>Ayurveda is a simple yet effective body of medicine that stems from the ancient Vedas and has been an intrinsic part of Indian civilization for millenia. While modern pharmacology excels in acute trauma, chronic diseases require lifestyle harmony.</p>\n          <h4>Treating the Root Cause (Hetu Viparita)</h4>\n          <p>Conventional medicine frequently manages symptoms by suppressing chemical cascades\u2014often shifting toxicity deeper into secondary tissues. Ayurveda identifies the root imbalance (Dosha Vaishamya) and purges systemic Ama (undigested metabolic waste).</p>\n          <h4>Personalized Bio-Individuality</h4>\n          <p>No two people have the exact same constitution (Prakriti). What nourishes a dry, cold Vata type can aggravate an inflammatory Pitta type. Ayurvedic medicine tailors therapies to your exact physiological balance.</p>\n        "
      },
      {
            "id": 8,
            "title": "Is Ayurveda Better Than Allopathy & Homeopathy?",
            "category": "lifestyle",
            "categoryLabel": "Integrative Health",
            "readTime": "2 min read",
            "date": "March 18, 2021",
            "img": "https://healinghastha.com/wp-content/uploads/2021/03/blog-image2-1-1024x294.jpg",
            "excerpt": "Ayurveda believes that every plant has medicinal value and can cure a plethora of diseases. Compare how Ayurveda works alongside allopathy and homeopathy to restore complete vitality without toxic dependency.",
            "remedyName": "Tytus Slim Herbal Powder",
            "remedyDesc": "Natural metabolic catalyst that detoxifies gut ama without chemical stimulants or harsh rebound.",
            "remedyLink": "product-tytus-slim-powder.php",
            "bodyHtml": "\n          <h4>A Comparative Perspective on Healing Philosophies</h4>\n          <p>Ayurveda believes that nature provides an antidote for every human ailment. When comparing medical systems, it is essential to understand their distinct objectives and strengths.</p>\n          <h4>Allopathy, Homeopathy & Ayurveda Compared</h4>\n          <ul>\n            <li><strong>Allopathy (Emergency & Acute Care):</strong> Invaluable for acute trauma, surgical intervention, and emergency stabilization, but carries risk of side-effects in long-term chronic care.</li>\n            <li><strong>Homeopathy (Energetic Micro-Dosing):</strong> Utilizes potentized natural substances based on the principle of 'like cures like'.</li>\n            <li><strong>Ayurveda (Comprehensive Biotherapy):</strong> A complete holistic lifestyle science combining medicinal botanical extracts, dietary regimens (Pathya), detoxification (Panchakarma), and psychological wellness (Sattvavajaya).</li>\n          </ul>\n          <h4>Conclusion: Root Cause Restoration</h4>\n          <p>Ayurveda does not merely mask the fire alarm\u2014it extinguishes the underlying metabolic fire and rebuilds cellular resilience from within.</p>\n        "
      }
];

    let activeFilter = 'all';
    let searchQuery = '';

    // Mobile nav toggle
    function toggleMobileNav() {
      const drawer = document.getElementById('mobileDrawer');
      const overlay = document.getElementById('mobileOverlay');
      if (drawer && overlay) {
        drawer.classList.toggle('open');
        overlay.classList.toggle('open');
      }
    }

    // Header Cart Badge
    function updateCartBadge() {
      try {
        const cart = JSON.parse(localStorage.getItem('hh_cart') || '[]');
        const count = cart.reduce((sum, item) => sum + (item.quantity || item.qty || 1), 0);
        const badge = document.getElementById('headerCartBadge');
        if (badge) badge.textContent = count;
      } catch (e) {}
    }

    // Filter Articles
    function filterArticles(category, btn) {
      activeFilter = category;
      document.querySelectorAll('.kh-filter-btn').forEach(b => b.classList.remove('active'));
      if (btn) btn.classList.add('active');
      renderArticles();
    }

    // Search Articles
    function handleArticleSearch() {
      searchQuery = document.getElementById('khSearchInput').value.trim().toLowerCase();
      renderArticles();
    }

    // Render Grid
    function renderArticles() {
      const grid = document.getElementById('articlesGrid');
      if (!grid) return;

      const filtered = articlesData.filter(art => {
        if (activeFilter !== 'all' && art.category !== activeFilter) return false;
        if (searchQuery) {
          const inTitle = art.title.toLowerCase().includes(searchQuery);
          const inExcerpt = art.excerpt.toLowerCase().includes(searchQuery);
          const inCat = art.categoryLabel.toLowerCase().includes(searchQuery);
          if (!inTitle && !inExcerpt && !inCat) return false;
        }
        return true;
      });

      if (filtered.length === 0) {
        grid.innerHTML = `
          <div style="grid-column: 1 / -1; background:#ffffff; border:1px dashed var(--border-subtle); border-radius:16px; padding:48px 24px; text-align:center;">
            <p style="font-size:16px; color:var(--text-muted); margin-bottom:14px;">No articles found matching "${searchQuery}".</p>
            <button type="button" class="btn-read-article" style="margin:0 auto;" onclick="filterArticles('all', document.querySelectorAll('.kh-filter-btn')[0]); document.getElementById('khSearchInput').value='';">
              Reset Filters
            </button>
          </div>
        `;
        return;
      }

      let html = '';
      filtered.forEach(art => {
        html += `
          <article class="kh-card" onclick="openArticleModal(${art.id})">
            <div class="kh-card-img-wrap">
              <img src="${art.img}" alt="${art.title}" class="kh-card-img" loading="lazy">
              <span class="kh-card-badge">${art.categoryLabel}</span>
            </div>
            <div class="kh-card-body">
              <h3 class="kh-card-title">${art.title}</h3>
              <p class="kh-card-excerpt">${art.excerpt}</p>
              <div class="kh-card-footer">
                <span>⏱️ ${art.readTime}</span>
                <span class="kh-card-link-text">Read Article →</span>
              </div>
            </div>
          </article>
        `;
      });

      grid.innerHTML = html;
    }

    // Article Modal
    function openArticleModal(articleId) {
      const art = articlesData.find(a => a.id === articleId);
      if (!art) return;

      document.getElementById('modalCategory').textContent = art.categoryLabel;
      document.getElementById('modalTitle').textContent = art.title;
      document.getElementById('modalReadTime').textContent = art.readTime;
      document.getElementById('modalBody').innerHTML = art.bodyHtml;

      document.getElementById('modalRemedyName').textContent = art.remedyName;
      document.getElementById('modalRemedyDesc').textContent = art.remedyDesc;
      document.getElementById('modalRemedyLink').href = art.remedyLink;

      document.getElementById('articleModal').classList.add('open');
      document.body.style.overflow = 'hidden';
    }

    function closeArticleModal() {
      document.getElementById('articleModal').classList.remove('open');
      document.body.style.overflow = '';
    }

    // Close on backdrop click
    window.addEventListener('click', (e) => {
      const modal = document.getElementById('articleModal');
      if (e.target === modal) {
        closeArticleModal();
      }
    });

    // Close on ESC
    window.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeArticleModal();
    });

    // Init on DOM load
    document.addEventListener('DOMContentLoaded', () => {
      updateCartBadge();
      renderArticles();
      if (window.lucide) {
        window.lucide.createIcons();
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
</body>
</html>
