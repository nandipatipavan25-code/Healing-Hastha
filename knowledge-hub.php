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

  <!-- Google Fonts: Manrope (Body) & Playfair Display (Headings) -->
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
      --brand-terracotta: #E27D60;
      --brand-terracotta-dark: #a8563d;
      --brand-cream: #fdfaf6;
      --brand-cream-card: #f9f5ef;
      --brand-mint: #e8f5f0;
      --brand-peach: #fdf0eb;
      --brand-lavender: #f0eef8;
      --text-main: #1f2937;
      --text-muted: #64748b;
      --border-subtle: #e2e8f0;
      --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.04);
      --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.06);
      --shadow-lg: 0 16px 36px rgba(0, 0, 0, 0.1);
      --font-body: 'Manrope', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      --font-heading: 'Playfair Display', Georgia, serif;
    }

    body {
      font-family: var(--font-body);
      color: var(--text-main);
      background-color: var(--brand-cream);
      margin: 0;
      padding: 0;
      line-height: 1.6;
    }

    /* Announcement Bar */
    .announcement-bar {
      background: #1b4d3e !important;
      color: #ffffff !important;
      font-family: 'Manrope', sans-serif !important;
      font-size: 13px !important;
      font-weight: 500 !important;
      letter-spacing: 0.3px !important;
      text-align: center !important;
      padding: 9px 16px !important;
      border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
      position: relative !important;
      z-index: 1001 !important;
      line-height: 1.4 !important;
    }

    .announcement-bar span {
      color: #fed7aa !important;
    }

    /* Header & Navigation */
    .header {
      background: #ffffff;
      border-bottom: 1px solid var(--border-subtle);
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .header__container {
      max-width: 1280px;
      margin: 0 auto;
      padding: 12px 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .header__logo-link {
      display: flex;
      align-items: center;
      text-decoration: none;
    }

    .header__logo-img {
      height: 48px;
      width: auto;
      object-fit: contain;
    }

    /* Desktop Navigation Capsule Bar */
    .header__nav-desktop {
      display: flex;
      align-items: center;
      background: #f1f5f3;
      padding: 4px 6px;
      border-radius: 9999px;
      gap: 2px;
      position: relative;
    }

    .nav-link-custom {
      font-size: 13.5px;
      font-weight: 600;
      color: #4b5563;
      text-decoration: none !important;
      border-bottom: none !important;
      padding: 7px 18px;
      border-radius: 9999px;
      transition: all 0.2s ease;
      white-space: nowrap;
      position: relative;
    }

    .nav-link-custom::after,
    .nav-link-custom::before {
      display: none !important;
      content: none !important;
    }

    .nav-link-custom:hover {
      color: var(--brand-forest);
      background: rgba(27, 77, 62, 0.06);
      text-decoration: none !important;
    }

    .nav-link-custom.active {
      background: var(--brand-forest) !important;
      color: #ffffff !important;
      box-shadow: 0 2px 6px rgba(27, 77, 62, 0.25);
      border-bottom: none !important;
      text-decoration: none !important;
    }

    .header__actions {
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .header__account-btn {
      display: flex;
      align-items: center;
      gap: 6px;
      font-size: 13.5px;
      font-weight: 600;
      color: #374151;
      text-decoration: none;
      padding: 6px 12px;
      border-radius: 9999px;
      border: 1px solid var(--border-subtle);
      transition: all 0.2s ease;
    }

    .header__account-btn:hover {
      background: #f8fafc;
      color: var(--brand-forest);
      border-color: var(--brand-forest);
    }

    .header__cart-btn {
      position: relative;
      background: #f1f5f3;
      border: 1px solid rgba(27, 77, 62, 0.15);
      color: var(--brand-forest);
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      transition: all 0.2s ease;
    }

    .header__cart-btn:hover {
      background: var(--brand-forest);
      color: #ffffff;
    }

    .header__cart-badge {
      position: absolute;
      top: -4px;
      right: -4px;
      background: var(--brand-terracotta);
      color: #ffffff;
      font-size: 11px;
      font-weight: 700;
      width: 18px;
      height: 18px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .header__mobile-toggle {
      display: none;
      background: none;
      border: none;
      font-size: 24px;
      color: var(--brand-forest);
      cursor: pointer;
    }

    /* Mobile Navigation Drawer */
    .mobile-nav-drawer {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.6);
      z-index: 2000;
      backdrop-filter: blur(4px);
    }

    .mobile-nav-drawer.open {
      display: flex;
    }

    .mobile-nav-panel {
      width: 80%;
      max-width: 320px;
      background: #ffffff;
      height: 100%;
      padding: 24px 20px;
      display: flex;
      flex-direction: column;
      gap: 16px;
      box-shadow: 4px 0 24px rgba(0, 0, 0, 0.15);
    }

    .mobile-nav-close {
      align-self: flex-end;
      background: none;
      border: none;
      font-size: 24px;
      cursor: pointer;
      color: #64748b;
    }

    .mobile-nav-link {
      font-size: 16px;
      font-weight: 600;
      color: #1f2937;
      text-decoration: none;
      padding: 10px 14px;
      border-radius: 8px;
      transition: background 0.2s;
    }

    .mobile-nav-link.active,
    .mobile-nav-link:hover {
      background: var(--brand-mint);
      color: var(--brand-forest);
    }

    /* Breadcrumbs (Left-aligned above card matching Orders) */
    .kh-breadcrumbs {
      display: flex;
      align-items: center;
      gap: 8px;
      margin: 0 0 20px 0;
      padding: 0;
      font-size: 13px;
      color: #64748b;
    }

    .kh-breadcrumbs a {
      color: var(--brand-forest, #1b4d3e);
      text-decoration: none;
      font-weight: 600;
      transition: color 0.2s;
    }

    .kh-breadcrumbs a:hover {
      color: var(--brand-terracotta, #E27D60);
      text-decoration: underline;
    }

    /* =========================================================
       TYPOGRAPHY FINE-TUNING OVERRIDES FOR KNOWLEDGE HUB
       ========================================================= */
    .knowledge-hub-page__container {
      max-width: 1280px;
      margin: 0 auto;
      padding: 36px 24px 72px;
    }

    .knowledge-hub-page__header {
      background: linear-gradient(135deg, #ffffff 0%, #f4f8f5 100%) !important;
      border: 1px solid #e2e8f0 !important;
      border-radius: 20px !important;
      padding: 32px 36px !important;
      min-height: 196px !important;
      text-align: left !important;
      margin-bottom: 36px !important;
      position: relative !important;
      overflow: hidden !important;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03) !important;
      display: flex !important;
      flex-wrap: wrap !important;
      justify-content: space-between !important;
      align-items: center !important;
      gap: 24px !important;
      box-sizing: border-box !important;
    }
    .knowledge-hub-page__header-content {
      position: relative;
      z-index: 1;
      max-width: 600px !important;
      flex: 1 1 320px !important;
    }
    .knowledge-hub-page__eyebrow {
      position: relative;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: rgba(27, 77, 62, 0.1);
      color: var(--brand-forest, #1b4d3e);
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      padding: 4px 12px;
      border-radius: 9999px;
      margin-bottom: 12px;
    }

    /* Page Title Fine-Tuning */
    .knowledge-hub-page__title {
      position: relative;
      font-family: var(--font-heading, 'Playfair Display', serif) !important;
      font-size: 32px !important;
      font-weight: 700 !important;
      line-height: 1.25 !important;
      letter-spacing: -0.5px !important;
      color: var(--brand-forest, #1b4d3e) !important;
      margin: 0 0 8px 0 !important;
    }
    .header-leaf-decor {
      position: absolute;
      pointer-events: none;
      color: var(--brand-forest, #1b4d3e);
      opacity: 0.12;
      z-index: 0;
    }
    .header-leaf-decor--tr {
      top: -14px;
      right: 18px;
      transform: rotate(22deg);
    }
    .header-leaf-decor--br {
      bottom: -18px;
      right: -12px;
      transform: rotate(155deg);
    }

    .knowledge-hub-page__description {
      position: relative;
      font-family: var(--font-body, 'Manrope', sans-serif) !important;
      font-size: 15px !important;
      line-height: 1.6 !important;
      color: #475569 !important;
      max-width: 600px !important;
      margin: 0 !important;
    }
    .knowledge-hub-page__meta-pills {
      position: relative;
      z-index: 1;
      flex: 0 0 auto !important;
      display: flex !important;
      align-items: stretch !important;
      justify-content: flex-start !important;
      gap: 12px !important;
      flex-wrap: wrap !important;
    }
    .knowledge-hub-page__meta-pill {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 14px;
      padding: 12px 18px;
      text-align: center;
      min-width: 120px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .kh-stat-num {
      font-size: 24px;
      font-weight: 800;
      color: var(--brand-forest, #1b4d3e);
      line-height: 1.2;
    }
    .kh-stat-label {
      font-size: 11px;
      color: #64748b;
      font-weight: 600;
      text-transform: uppercase;
      margin-top: 3px;
      letter-spacing: 0.4px;
    }
    @media (max-width: 640px) {
      .knowledge-hub-page__header {
        padding: 24px 20px;
        min-height: auto;
        border-radius: 18px;
      }
    }

    
    /* Ensure all reveal sections are immediately visible */
    .reveal {
      opacity: 1 !important;
      transform: none !important;
    }

    /* Section Titles: 32px */
    .knowledge-hub-page__section-title {
      font-family: var(--font-heading, 'Playfair Display', serif) !important;
      font-size: 32px !important;
      font-weight: 700 !important;
      line-height: 1.25 !important;
      color: var(--brand-forest, #1b4d3e) !important;
      margin-bottom: 6px !important;
    }

    .knowledge-hub-page__section-subtitle {
      font-family: var(--font-body, 'Manrope', sans-serif) !important;
      font-size: 15px !important;
      color: #64748b !important;
      margin-bottom: 0 !important;
    }

    /* Featured Article Typography */
    .knowledge-hub-page__featured-title {
      font-family: var(--font-heading, 'Playfair Display', serif) !important;
      font-size: 28px !important;
      font-weight: 700 !important;
      line-height: 1.3 !important;
      color: var(--brand-forest, #1b4d3e) !important;
      margin: 12px 0 16px !important;
      cursor: pointer;
    }

    .knowledge-hub-page__featured-title:hover {
      color: var(--brand-terracotta, #E27D60) !important;
    }

    .knowledge-hub-page__featured-desc {
      font-family: var(--font-body, 'Manrope', sans-serif) !important;
      font-size: 15px !important;
      line-height: 1.65 !important;
      color: #475569 !important;
      margin-bottom: 20px !important;
    }

    /* Article Card Typography: 19px title, 13.5px body, 12px meta */
    .knowledge-hub-page__article-title {
      font-family: var(--font-heading, 'Playfair Display', serif) !important;
      font-size: 19px !important;
      font-weight: 700 !important;
      line-height: 1.4 !important;
      color: #0f3329 !important;
      margin-bottom: 10px !important;
      transition: color 0.2s ease;
    }

    .knowledge-hub-page__article-card:hover .knowledge-hub-page__article-title {
      color: var(--brand-terracotta, #E27D60) !important;
    }

    .knowledge-hub-page__article-desc {
      font-family: var(--font-body, 'Manrope', sans-serif) !important;
      font-size: 13.5px !important;
      line-height: 1.6 !important;
      color: #64748b !important;
      display: -webkit-box;
      -webkit-line-clamp: 3;
      -webkit-box-orient: vertical;
      overflow: hidden;
      margin-bottom: 16px !important;
    }

    .knowledge-hub-page__article-meta {
      font-family: var(--font-body, 'Manrope', sans-serif) !important;
      font-size: 12px !important;
      color: #94a3b8 !important;
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .knowledge-hub-page__article-meta span {
      display: inline-flex;
      align-items: center;
      gap: 5px;
    }

    .knowledge-hub-page__article-meta i {
      width: 14px;
      height: 14px;
    }

    /* Newsletter Typography */
    .knowledge-hub-page__newsletter-title {
      font-family: var(--font-heading, 'Playfair Display', serif) !important;
      font-size: 32px !important;
      font-weight: 700 !important;
      color: #ffffff !important;
      margin-bottom: 12px !important;
    }

    .knowledge-hub-page__newsletter-desc {
      font-family: var(--font-body, 'Manrope', sans-serif) !important;
      font-size: 15px !important;
      line-height: 1.6 !important;
      color: rgba(255, 255, 255, 0.88) !important;
      max-width: 580px !important;
      margin: 0 auto 24px !important;
    }

    /* Clickable Card Enhancements */
    .knowledge-hub-page__featured-card {
      cursor: pointer;
      background: #ffffff;
      border: 1px solid #eef2f0;
      border-radius: 20px;
      overflow: hidden;
      transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .knowledge-hub-page__featured-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 16px 36px rgba(0, 0, 0, 0.08);
    }

    .knowledge-hub-page__featured-inner {
      display: grid !important;
      grid-template-columns: 1.05fr 1fr !important;
      align-items: stretch !important;
      width: 100% !important;
      gap: 0 !important;
    }

    .knowledge-hub-page__featured-image-col {
      position: relative !important;
      width: 100% !important;
      max-width: none !important;
      min-width: 0 !important;
      height: auto !important;
      min-height: 360px !important;
      overflow: hidden !important;
    }

    .knowledge-hub-page__featured-image {
      width: 100% !important;
      max-width: none !important;
      height: 100% !important;
      max-height: none !important;
      object-fit: cover !important;
      display: block !important;
    }

    .knowledge-hub-page__featured-content {
      width: 100% !important;
      max-width: none !important;
      min-width: 0 !important;
      padding: 40px 44px !important;
      display: flex !important;
      flex-direction: column !important;
      justify-content: center !important;
      align-items: flex-start !important;
      box-sizing: border-box !important;
    }

    @media (max-width: 768px) {
      .knowledge-hub-page__featured-inner {
        grid-template-columns: 1fr !important;
      }
      .knowledge-hub-page__featured-image-col {
        min-height: 220px !important;
        height: 220px !important;
      }
      .knowledge-hub-page__featured-content {
        padding: 24px 20px !important;
      }
    }

    .knowledge-hub-page__article-card {
      cursor: pointer;
      display: flex;
      flex-direction: column;
      height: 100%;
      background: #ffffff;
      border: 1px solid #eef2f0;
      border-radius: 16px;
      overflow: hidden;
      transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }

    .knowledge-hub-page__article-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 28px rgba(0, 0, 0, 0.07);
      border-color: #cbd5e1;
    }

    .knowledge-hub-page__article-image-wrap {
      position: relative;
      aspect-ratio: 16 / 9;
      overflow: hidden;
      background: #f1f5f3;
    }

    .knowledge-hub-page__article-image {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.4s ease;
    }

    .knowledge-hub-page__article-card:hover .knowledge-hub-page__article-image {
      transform: scale(1.04);
    }

    .knowledge-hub-page__article-badge {
      position: absolute;
      top: 14px;
      left: 14px;
      background: rgba(27, 77, 62, 0.92);
      color: #ffffff;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      padding: 4px 10px;
      border-radius: 9999px;
      backdrop-filter: blur(4px);
    }

    .knowledge-hub-page__article-content {
      padding: 20px;
      display: flex;
      flex-direction: column;
      flex-grow: 1;
    }

    .knowledge-hub-page__btn-link {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 13.5px;
      font-weight: 700;
      color: var(--brand-forest);
      background: none;
      border: none;
      padding: 0;
      cursor: pointer;
      margin-top: 14px;
      transition: gap 0.2s ease, color 0.2s ease;
    }

    .knowledge-hub-page__article-card:hover .knowledge-hub-page__btn-link,
    .knowledge-hub-page__btn-link:hover {
      color: var(--brand-terracotta);
      gap: 10px;
    }

    /* Video Player Modal */
    .video-modal-backdrop {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.85);
      z-index: 10000;
      align-items: center;
      justify-content: center;
      padding: 20px;
      backdrop-filter: blur(6px);
    }

    .video-modal-backdrop.open {
      display: flex;
    }

    .video-modal-dialog {
      width: 100%;
      max-width: 860px;
      background: #000000;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 24px 60px rgba(0, 0, 0, 0.4);
    }

    .video-modal-header {
      background: #111827;
      padding: 14px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      color: #ffffff;
      font-weight: 600;
      font-size: 14.5px;
    }

    .video-modal-close {
      background: none;
      border: none;
      color: #ffffff;
      font-size: 22px;
      cursor: pointer;
      line-height: 1;
    }

    .video-modal-body {
      position: relative;
      padding-top: 56.25%; /* 16:9 ratio */
      background: #000000;
    }

    .video-modal-body iframe {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      border: none;
    }

    /* Article Reading Drawer Modal */
    .article-modal-backdrop {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(15, 23, 42, 0.65);
      z-index: 9999;
      justify-content: flex-end;
      backdrop-filter: blur(4px);
    }

    .article-modal-backdrop.open {
      display: flex;
    }

    .article-modal-drawer {
      width: 100%;
      max-width: 680px;
      height: 100%;
      background: #ffffff;
      box-shadow: -8px 0 32px rgba(0, 0, 0, 0.15);
      display: flex;
      flex-direction: column;
      animation: slideInRight 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes slideInRight {
      from { transform: translateX(100%); }
      to { transform: translateX(0); }
    }

    .article-modal-header {
      padding: 20px 24px;
      border-bottom: 1px solid var(--border-subtle);
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: #fdfaf6;
    }

    .article-modal-close {
      background: #f1f5f3;
      border: none;
      width: 36px;
      height: 36px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      color: #475569;
      font-size: 18px;
      transition: all 0.2s;
    }

    .article-modal-close:hover {
      background: #e2e8f0;
      color: #0f172a;
    }

    .article-modal-content {
      padding: 32px 28px;
      overflow-y: auto;
      flex-grow: 1;
    }

    .article-modal-content h3 {
      font-family: var(--font-heading);
      font-size: 26px;
      color: var(--brand-forest);
      line-height: 1.3;
      margin-bottom: 16px;
    }

    .article-modal-meta {
      display: flex;
      align-items: center;
      gap: 16px;
      font-size: 13px;
      color: #64748b;
      margin-bottom: 24px;
      padding-bottom: 16px;
      border-bottom: 1px solid #f1f5f9;
    }

    .article-modal-body {
      font-size: 15px;
      line-height: 1.75;
      color: #334155;
    }

    .article-modal-body h4 {
      font-family: var(--font-heading);
      font-size: 20px;
      color: var(--brand-forest);
      margin: 24px 0 10px;
    }

    .article-modal-body p {
      margin-bottom: 16px;
    }

    .article-modal-remedy {
      margin-top: 32px;
      padding: 20px;
      background: var(--brand-mint);
      border-radius: 12px;
      border-left: 4px solid var(--brand-forest);
    }

    .article-modal-remedy h5 {
      margin: 0 0 6px;
      font-size: 15px;
      font-weight: 700;
      color: var(--brand-forest);
    }

    .article-modal-remedy p {
      margin: 0 0 14px;
      font-size: 13.5px;
      color: #475569;
    }

    .btn-view-remedy {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: var(--brand-forest);
      color: #ffffff;
      padding: 8px 18px;
      border-radius: 8px;
      font-size: 13px;
      font-weight: 600;
      text-decoration: none;
      transition: background 0.2s;
    }

    .btn-view-remedy:hover {
      background: var(--brand-forest-dark);
      color: #ffffff;
    }

    
    /* Footer Exact Styling */
    .site-footer {
      background: #0f3329 !important;
      color: #ffffff !important;
      padding: 60px 0 24px !important;
      margin-top: 60px !important;
    }

    .footer-container {
      max-width: 1280px !important;
      margin: 0 auto !important;
      padding: 0 24px !important;
    }

    .footer-grid-exact {
      display: grid !important;
      grid-template-columns: 2fr 1fr 1fr 1fr !important;
      gap: 36px !important;
      margin-bottom: 40px !important;
    }

    .footer-logo-img {
      max-width: 180px !important;
      height: auto !important;
      object-fit: contain !important;
    }

    .footer-tagline {
      margin-top: 14px !important;
      font-size: 13.5px !important;
      color: #cbd5e1 !important;
      line-height: 1.6 !important;
    }

    .footer-heading {
      font-size: 15px !important;
      font-weight: 700 !important;
      color: #ffffff !important;
      margin-bottom: 18px !important;
      letter-spacing: 0.5px !important;
    }

    .footer-nav-exact {
      list-style: none !important;
      padding: 0 !important;
      margin: 0 !important;
      display: flex !important;
      flex-direction: column !important;
      gap: 10px !important;
    }

    .footer-nav-exact a {
      color: #cbd5e1 !important;
      text-decoration: none !important;
      font-size: 13.5px !important;
      transition: color 0.2s !important;
    }

    .footer-nav-exact a:hover {
      color: #ffffff !important;
    }

    .footer-social-exact {
      display: flex !important;
      gap: 12px !important;
      margin-top: 16px !important;
    }

    .footer-social-exact a {
      color: #cbd5e1 !important;
      background: rgba(255, 255, 255, 0.08) !important;
      width: 34px !important;
      height: 34px !important;
      border-radius: 50% !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      text-decoration: none !important;
      transition: background 0.2s, color 0.2s !important;
    }

    .footer-social-exact a:hover {
      background: var(--brand-forest) !important;
      color: #ffffff !important;
    }

    .footer-contact-item {
      display: flex !important;
      align-items: center !important;
      gap: 10px !important;
      color: #cbd5e1 !important;
      font-size: 13.5px !important;
      margin-bottom: 12px !important;
    }

    .footer-bottom-exact {
      border-top: 1px solid rgba(255, 255, 255, 0.1) !important;
      padding-top: 24px !important;
      display: flex !important;
      justify-content: space-between !important;
      font-size: 12.5px !important;
      color: #94a3b8 !important;
      flex-wrap: wrap !important;
      gap: 12px !important;
    }

    .footer-legal-links {
      display: flex !important;
      gap: 16px !important;
    }

    .footer-legal-links a {
      color: #94a3b8 !important;
      text-decoration: none !important;
      transition: color 0.2s !important;
    }

    .footer-legal-links a:hover {
      color: #ffffff !important;
    }

    @media (max-width: 991px) {
      .header__nav-desktop,
      .header__account-btn {
        display: none;
      }
      .header__mobile-toggle {
        display: block;
      }
      .knowledge-hub-page__title {
        font-size: 36px !important;
      }
      .knowledge-hub-page__section-title {
        font-size: 26px !important;
      }
      .knowledge-hub-page__featured-title {
        font-size: 22px !important;
      }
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
      left: 0 !important;
      top: auto !important;
      bottom: -100% !important;
      width: 100% !important;
      height: 100% !important;
      border-radius: 0 !important;
      z-index: -1 !important;
      pointer-events: none !important;
      transition: bottom 0.38s cubic-bezier(0.22, 1, 0.36, 1) !important;
      transform: none !important;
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
      bottom: 0 !important;
      transform: none !important;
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
        <a href="knowledge-hub.php" class="nav-link-custom active">Knowledge Hub</a>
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
      <a href="knowledge-hub.php" class="mobile-nav-item active">📖 Knowledge Hub</a>
      <a href="orders.php" class="mobile-nav-item">📦 My Orders</a>
      <a href="contact-us.php" class="mobile-nav-item">📞 Contact Us</a>
      <a href="login.php" class="mobile-nav-item" id="mobileAccountLink">👤 Sign In / Register</a>
    </nav>
  </aside>

  <!-- Mobile Navigation Drawer -->
  <div class="mobile-nav-drawer" id="mobileNavDrawer" onclick="if(event.target === this) toggleMobileNav()">
    <div class="mobile-nav-panel">
      <button type="button" class="mobile-nav-close" onclick="toggleMobileNav()">✕</button>
      <a href="index.php" class="mobile-nav-link">Home</a>
      <a href="our-products.php" class="mobile-nav-link">Products</a>
      <a href="our-story.php" class="mobile-nav-link">Our Story</a>
      <a href="knowledge-hub.php" class="mobile-nav-link active">Knowledge Hub</a>
      <a href="orders.php" class="mobile-nav-link" id="mobileAccountLink">Orders & Account</a>
      <a href="contact-us.php" class="mobile-nav-link">Contact</a>
    </div>
  </div>

  <!-- =========================================================
       AUTHENTIC LIVE KNOWLEDGE HUB CONTAINER & SECTIONS
       ========================================================= -->
  <div class="knowledge-hub-page__container">

    <!-- Breadcrumbs -->
    <nav class="kh-breadcrumbs" aria-label="Breadcrumb">
      <a href="index.php">Home</a>
      <span>/</span>
      <span>Knowledge Hub</span>
    </nav>

    <!-- 1. Page Header -->
    <div class="knowledge-hub-page__header reveal active">
      <svg class="header-leaf-decor header-leaf-decor--tr" width="140" height="140" viewBox="0 0 120 120" fill="none" aria-hidden="true">
        <path d="M18 102C18 52 52 18 102 18C102 68 68 102 18 102Z" fill="currentColor"/>
        <path d="M18 102C45 75 72 48 102 18" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>
        <path d="M46 74L38 56M64 56L56 38M46 74L64 82M64 56L82 64" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round"/>
      </svg>
      <svg class="header-leaf-decor header-leaf-decor--br" width="150" height="150" viewBox="0 0 120 120" fill="none" aria-hidden="true">
        <path d="M18 102C18 52 52 18 102 18C102 68 68 102 18 102Z" fill="currentColor"/>
        <path d="M18 102C45 75 72 48 102 18" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>
        <path d="M46 74L38 56M64 56L56 38M46 74L64 82M64 56L82 64" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round"/>
      </svg>
      <div class="knowledge-hub-page__header-content">
        <span class="knowledge-hub-page__eyebrow">📖 Ayurvedic Research &amp; Guides</span>
        <h1 class="knowledge-hub-page__title">Knowledge Hub</h1>
        <p class="knowledge-hub-page__description">
          Explore our library of articles on Ayurveda, herbal remedies, and natural wellness. Learn from 20+ years of clinical experience.
        </p>
      </div>
      <div class="knowledge-hub-page__meta-pills">
        <div class="knowledge-hub-page__meta-pill">
          <div class="kh-stat-num">20+</div>
          <div class="kh-stat-label">Years Clinical</div>
        </div>
        <div class="knowledge-hub-page__meta-pill">
          <div class="kh-stat-num" style="color: #0369a1;">Dr.</div>
          <div class="kh-stat-label">Masthan Yadav</div>
        </div>
        <div class="knowledge-hub-page__meta-pill">
          <div class="kh-stat-num" style="color: #15803d;">100%</div>
          <div class="kh-stat-label">Evidence-Based</div>
        </div>
      </div>
    </div>

    <!-- 2. Watch & Learn (YouTube Section) -->
    <section class="knowledge-hub-page__youtube-section reveal active">
      <div class="knowledge-hub-page__youtube-header">
        <div>
          <h2 class="knowledge-hub-page__section-title">Watch &amp; Learn</h2>
          <p class="knowledge-hub-page__section-subtitle">
            Expert videos by Dr. Masthan Yadav on Ayurveda &amp; natural wellness
          </p>
        </div>
        <a class="knowledge-hub-page__youtube-link" href="https://www.youtube.com/@DrMastanYadav/videos" rel="noopener noreferrer" target="_blank">
          <i data-lucide="youtube"></i>
          View YouTube Channel
        </a>
      </div>

      <!-- Video Category Filter Pills -->
      <div class="knowledge-hub-page__youtube-categories" id="youtube-categories">
        <button class="btn btn-sm rounded-pill knowledge-hub-page__youtube-filter active" onclick="filterVideos('all', this)">All Videos</button>
        <button class="btn btn-sm rounded-pill knowledge-hub-page__youtube-filter" onclick="filterVideos('pain', this)">Pain Care</button>
        <button class="btn btn-sm rounded-pill knowledge-hub-page__youtube-filter" onclick="filterVideos('sleep', this)">Sleep &amp; Stress</button>
        <button class="btn btn-sm rounded-pill knowledge-hub-page__youtube-filter" onclick="filterVideos('hair', this)">Hair Care</button>
        <button class="btn btn-sm rounded-pill knowledge-hub-page__youtube-filter" onclick="filterVideos('science', this)">Ayurvedic Science</button>
      </div>

      <!-- YouTube Grid -->
      <div class="knowledge-hub-page__youtube-grid" id="youtube-grid">
        <!-- Video 1: Pain Care -->
        <div class="knowledge-hub-page__youtube-card-wrap" data-cat="pain">
          <button type="button" class="knowledge-hub-page__youtube-card" onclick="openVideoModal('3q3rY5sL_j0', 'Dr. Masthan Yadav: Clinical Ayurveda for Chronic Joint &amp; Back Care')" style="position:relative; aspect-ratio:16/9; display:block; cursor:pointer;">
            <img src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=720&q=80" alt="Ayurvedic Joint Care" class="knowledge-hub-page__youtube-thumb">
            <div class="knowledge-hub-page__youtube-overlay">
              <div class="knowledge-hub-page__youtube-play-btn">
                <i data-lucide="play" style="color: #ff0000; fill: #ff0000;"></i>
              </div>
            </div>
            <div class="knowledge-hub-page__youtube-title-wrap">
              <p class="knowledge-hub-page__youtube-title-text">Dr. Masthan Yadav: Clinical Ayurveda for Chronic Joint &amp; Back Care</p>
            </div>
          </button>
        </div>

        <!-- Video 2: Sleep & Stress -->
        <div class="knowledge-hub-page__youtube-card-wrap" data-cat="sleep">
          <button type="button" class="knowledge-hub-page__youtube-card" onclick="openVideoModal('dQw4w9WgXcQ', 'Natural Solutions for Everyday Desk-Neck &amp; Restful Sleep')" style="position:relative; aspect-ratio:16/9; display:block; cursor:pointer;">
            <img src="https://images.unsplash.com/photo-1512290903671-17adc82f0744?auto=format&fit=crop&w=720&q=80" alt="Restful Sleep & Muscle Ease" class="knowledge-hub-page__youtube-thumb">
            <div class="knowledge-hub-page__youtube-overlay">
              <div class="knowledge-hub-page__youtube-play-btn">
                <i data-lucide="play" style="color: #ff0000; fill: #ff0000;"></i>
              </div>
            </div>
            <div class="knowledge-hub-page__youtube-title-wrap">
              <p class="knowledge-hub-page__youtube-title-text">Natural Solutions for Everyday Desk-Neck &amp; Restful Sleep</p>
            </div>
          </button>
        </div>

        <!-- Video 3: Hair Care -->
        <div class="knowledge-hub-page__youtube-card-wrap" data-cat="hair">
          <button type="button" class="knowledge-hub-page__youtube-card" onclick="openVideoModal('3q3rY5sL_j0', 'Curry Leaves, Aloe &amp; Bhringraj: The Science of Hair Rejuvenation')" style="position:relative; aspect-ratio:16/9; display:block; cursor:pointer;">
            <img src="https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=720&q=80" alt="Herbal Hair Science" class="knowledge-hub-page__youtube-thumb">
            <div class="knowledge-hub-page__youtube-overlay">
              <div class="knowledge-hub-page__youtube-play-btn">
                <i data-lucide="play" style="color: #ff0000; fill: #ff0000;"></i>
              </div>
            </div>
            <div class="knowledge-hub-page__youtube-title-wrap">
              <p class="knowledge-hub-page__youtube-title-text">Curry Leaves, Aloe &amp; Bhringraj: The Science of Hair Rejuvenation</p>
            </div>
          </button>
        </div>

        <!-- Video 4: Science -->
        <div class="knowledge-hub-page__youtube-card-wrap" data-cat="science">
          <button type="button" class="knowledge-hub-page__youtube-card" onclick="openVideoModal('dQw4w9WgXcQ', 'Why Classical Ayurveda Stays Relevant in Modern Healthcare')" style="position:relative; aspect-ratio:16/9; display:block; cursor:pointer;">
            <img src="https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=720&q=80" alt="Ayurveda Relevance" class="knowledge-hub-page__youtube-thumb">
            <div class="knowledge-hub-page__youtube-overlay">
              <div class="knowledge-hub-page__youtube-play-btn">
                <i data-lucide="play" style="color: #ff0000; fill: #ff0000;"></i>
              </div>
            </div>
            <div class="knowledge-hub-page__youtube-title-wrap">
              <p class="knowledge-hub-page__youtube-title-text">Why Classical Ayurveda Stays Relevant in Modern Healthcare</p>
            </div>
          </button>
        </div>
      </div>
    </section>

    <!-- 3. Featured Article Section -->
    <section class="knowledge-hub-page__featured reveal active">
      <div class="knowledge-hub-page__featured-card" onclick="window.location.href='sleep-8-pain-relief-balm-muscle-care.php'">
        <div class="knowledge-hub-page__featured-inner">
          <!-- IMAGE -->
          <div class="knowledge-hub-page__featured-image-col">
            <img src="https://healinghastha.com/wp-content/uploads/2026/11/Muscle_Stiffness_and_Everyday_Aches_Sleep_8_Pain_Relief_Balm-1024x470.webp" alt="Sleep 8 Pain Relief Balm: Everyday Muscle Care and Comfort" class="knowledge-hub-page__featured-image" loading="lazy">
          </div>
          <!-- CONTENT -->
          <div class="knowledge-hub-page__featured-content">
            <span class="knowledge-hub-page__article-tag">Herbal Products</span>
            <h2 class="knowledge-hub-page__featured-title">Sleep 8 Pain Relief Balm: Everyday Muscle Care and Comfort</h2>
            <p class="knowledge-hub-page__featured-desc">
              Introduction A stiff neck after a long day at your desk, sore shoulders after a busy week, or tight legs after standing can disrupt your night. Discover how targeted Ayurvedic botanicals release deep muscular tension to promote restful sleep.
            </p>
            <div class="knowledge-hub-page__featured-meta">
              <span><i data-lucide="calendar"></i> November 13, 2026</span>
              <span><i data-lucide="clock"></i> 10 min read</span>
            </div>
            <a href="sleep-8-pain-relief-balm-muscle-care.php" class="knowledge-hub-page__btn-link" onclick="event.stopPropagation();">
              Read More <i data-lucide="arrow-right"></i>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- 4. More Articles Grid (7 Authentic Articles from Live Site) -->
    <section class="knowledge-hub-page__articles reveal active">
      <h2 class="knowledge-hub-page__section-title text-center mb-5" style="text-align: center; margin-bottom: 2rem;">
        More Articles
      </h2>

      <div class="knowledge-hub-page__articles-grid">

        <!-- Card 1 (ID 2): Blocked Nose at Night -->
        <div class="knowledge-hub-page__article-col">
          <article class="knowledge-hub-page__article-card" onclick="window.location.href='blocked-nose-at-night-causes-natural-relief-tips-for-better-sleep.php'">
            <div class="knowledge-hub-page__article-image-wrap">
              <img src="https://healinghastha.com/wp-content/uploads/2026/10/Healing-Hastha-RELX-Oil-Nightstand-Scene-1024x469.png" alt="Blocked Nose at Night? Causes, Natural Relief &amp; Tips for Better Sleep" class="knowledge-hub-page__article-image" loading="lazy">
              <span class="knowledge-hub-page__article-badge">Herbal Products</span>
            </div>
            <div class="knowledge-hub-page__article-content">
              <h4 class="knowledge-hub-page__article-title">Blocked Nose at Night? Causes, Natural Relief &amp; Tips for Better Sleep</h4>
              <p class="knowledge-hub-page__article-desc">
                Introduction A blocked or stuffy nose can make even a normal night feel uncomfortable. When breathing through the nose becomes difficult, falling asleep or staying asleep turns into a challenge.
              </p>
              <div class="knowledge-hub-page__article-meta mb-3 mt-auto" style="margin-top: auto; margin-bottom: 0.75rem;">
                <span><i data-lucide="calendar"></i> October 16, 2026</span>
                <span><i data-lucide="clock"></i> 6 min read</span>
              </div>
              <a href="blocked-nose-at-night-causes-natural-relief-tips-for-better-sleep.php" class="knowledge-hub-page__btn-link" onclick="event.stopPropagation();">
                Read More <i data-lucide="arrow-right"></i>
              </a>
            </div>
          </article>
        </div>

        <!-- Card 2 (ID 3): Benefits of Aloe Vera for Hair -->
        <div class="knowledge-hub-page__article-col">
          <article class="knowledge-hub-page__article-card" onclick="window.location.href='benefits-of-aloe-vera-for-hair.php'">
            <div class="knowledge-hub-page__article-image-wrap">
              <img src="https://healinghastha.com/wp-content/uploads/2022/05/Benefits-of-Aloe-Vera-for-Hair.jpg" alt="Benefits of Aloe Vera for Hair" class="knowledge-hub-page__article-image" loading="lazy">
              <span class="knowledge-hub-page__article-badge">Herbal Products</span>
            </div>
            <div class="knowledge-hub-page__article-content">
              <h4 class="knowledge-hub-page__article-title">Benefits of Aloe Vera for Hair</h4>
              <p class="knowledge-hub-page__article-desc">
                Aloe vera is a well-known super-hydrator that you’ve probably used for sunburns or dry skin. But did you know this miracle plant works wonders on hair too?
              </p>
              <div class="knowledge-hub-page__article-meta mb-3 mt-auto" style="margin-top: auto; margin-bottom: 0.75rem;">
                <span><i data-lucide="calendar"></i> May 5, 2022</span>
                <span><i data-lucide="clock"></i> 4 min read</span>
              </div>
              <a href="benefits-of-aloe-vera-for-hair.php" class="knowledge-hub-page__btn-link" onclick="event.stopPropagation();">
                Read More <i data-lucide="arrow-right"></i>
              </a>
            </div>
          </article>
        </div>

        <!-- Card 3 (ID 4): Curry Leaves For Hair Growth -->
        <div class="knowledge-hub-page__article-col">
          <article class="knowledge-hub-page__article-card" onclick="window.location.href='curry-leaves-for-hair-growth-6-surprising-benefits-you-must-know.php'">
            <div class="knowledge-hub-page__article-image-wrap">
              <img src="https://healinghastha.com/wp-content/uploads/2022/04/Curry-leaves.jpg" alt="Curry Leaves For Hair Growth: 6 Surprising Benefits You Must Know" class="knowledge-hub-page__article-image" loading="lazy">
              <span class="knowledge-hub-page__article-badge">Herbal Products</span>
            </div>
            <div class="knowledge-hub-page__article-content">
              <h4 class="knowledge-hub-page__article-title">Curry Leaves For Hair Growth: 6 Surprising Benefits You Must Know</h4>
              <p class="knowledge-hub-page__article-desc">
                Healthy and voluminous hair are a dream come true for everyone. Learn the 6 proven clinical benefits of curry leaves rich in beta-carotene and amino acids.
              </p>
              <div class="knowledge-hub-page__article-meta mb-3 mt-auto" style="margin-top: auto; margin-bottom: 0.75rem;">
                <span><i data-lucide="calendar"></i> April 5, 2022</span>
                <span><i data-lucide="clock"></i> 3 min read</span>
              </div>
              <a href="curry-leaves-for-hair-growth-6-surprising-benefits-you-must-know.php" class="knowledge-hub-page__btn-link" onclick="event.stopPropagation();">
                Read More <i data-lucide="arrow-right"></i>
              </a>
            </div>
          </article>
        </div>

        <!-- Card 4 (ID 5): Bhringraj – The Ayurvedic Wonder Herb -->
        <div class="knowledge-hub-page__article-col">
          <article class="knowledge-hub-page__article-card" onclick="window.location.href='bhringraj-the-ayurvedic-wonder-herb-for-hair.php'">
            <div class="knowledge-hub-page__article-image-wrap">
              <img src="https://healinghastha.com/wp-content/uploads/2022/04/Bhringraj-Blog-4.jpg" alt="Bhringraj – The Ayurvedic wonder herb for hair" class="knowledge-hub-page__article-image" loading="lazy">
              <span class="knowledge-hub-page__article-badge">Herbal Products</span>
            </div>
            <div class="knowledge-hub-page__article-content">
              <h4 class="knowledge-hub-page__article-title">Bhringraj – The Ayurvedic wonder herb for hair</h4>
              <p class="knowledge-hub-page__article-desc">
                Hair has always been the crowning glory of a woman’s beauty. Discover why Bhringraj (Keshraj) is hailed as the supreme king of herbs for halting premature greying and hair loss.
              </p>
              <div class="knowledge-hub-page__article-meta mb-3 mt-auto" style="margin-top: auto; margin-bottom: 0.75rem;">
                <span><i data-lucide="calendar"></i> April 5, 2022</span>
                <span><i data-lucide="clock"></i> 3 min read</span>
              </div>
              <a href="bhringraj-the-ayurvedic-wonder-herb-for-hair.php" class="knowledge-hub-page__btn-link" onclick="event.stopPropagation();">
                Read More <i data-lucide="arrow-right"></i>
              </a>
            </div>
          </article>
        </div>

        <!-- Card 5 (ID 6): Choose the best Ayurvedic herbs -->
        <div class="knowledge-hub-page__article-col">
          <article class="knowledge-hub-page__article-card" onclick="window.location.href='how-to-choose-the-best-ayurvedic-herbs.php'">
            <div class="knowledge-hub-page__article-image-wrap">
              <img src="https://healinghastha.com/wp-content/uploads/2021/03/blog-image-1-1024x294.jpg" alt="Choose the best Ayurvedic herbs" class="knowledge-hub-page__article-image" loading="lazy">
              <span class="knowledge-hub-page__article-badge">Herbal Products</span>
            </div>
            <div class="knowledge-hub-page__article-content">
              <h4 class="knowledge-hub-page__article-title">Choose the best Ayurvedic herbs</h4>
              <p class="knowledge-hub-page__article-desc">
                Ayurveda is an ancient medicinal body of knowledge that dates back millennia. Discover how to identify pure, authentic therapeutic herbs without adulteration.
              </p>
              <div class="knowledge-hub-page__article-meta mb-3 mt-auto" style="margin-top: auto; margin-bottom: 0.75rem;">
                <span><i data-lucide="calendar"></i> March 18, 2021</span>
                <span><i data-lucide="clock"></i> 2 min read</span>
              </div>
              <a href="how-to-choose-the-best-ayurvedic-herbs.php" class="knowledge-hub-page__btn-link" onclick="event.stopPropagation();">
                Read More <i data-lucide="arrow-right"></i>
              </a>
            </div>
          </article>
        </div>

        <!-- Card 6 (ID 7): Why is Ayurveda relevant even today? -->
        <div class="knowledge-hub-page__article-col">
          <article class="knowledge-hub-page__article-card" onclick="window.location.href='why-is-ayurveda-relevant-even-today.php'">
            <div class="knowledge-hub-page__article-image-wrap">
              <img src="https://healinghastha.com/wp-content/uploads/2021/03/blog-image1-1024x294.jpg" alt="Why is Ayurveda relevant even today?" class="knowledge-hub-page__article-image" loading="lazy">
              <span class="knowledge-hub-page__article-badge">Herbal Products</span>
            </div>
            <div class="knowledge-hub-page__article-content">
              <h4 class="knowledge-hub-page__article-title">Why is Ayurveda relevant even today?</h4>
              <p class="knowledge-hub-page__article-desc">
                Ayurveda is a simple yet effective body of medicine that stems from nature. Modern sedentary living creates chronic root causes that classical balancing directly solves.
              </p>
              <div class="knowledge-hub-page__article-meta mb-3 mt-auto" style="margin-top: auto; margin-bottom: 0.75rem;">
                <span><i data-lucide="calendar"></i> March 18, 2021</span>
                <span><i data-lucide="clock"></i> 2 min read</span>
              </div>
              <a href="why-is-ayurveda-relevant-even-today.php" class="knowledge-hub-page__btn-link" onclick="event.stopPropagation();">
                Read More <i data-lucide="arrow-right"></i>
              </a>
            </div>
          </article>
        </div>

        <!-- Card 7 (ID 8): Is Ayurveda better than Allopathy & Homeopathy ? -->
        <div class="knowledge-hub-page__article-col">
          <article class="knowledge-hub-page__article-card" onclick="window.location.href='is-ayurveda-better-than-homeopathy.php'">
            <div class="knowledge-hub-page__article-image-wrap">
              <img src="https://healinghastha.com/wp-content/uploads/2021/03/blog-image2-1-1024x294.jpg" alt="Is Ayurveda better than Allopathy &amp; Homeopathy ?" class="knowledge-hub-page__article-image" loading="lazy">
              <span class="knowledge-hub-page__article-badge">Herbal Products</span>
            </div>
            <div class="knowledge-hub-page__article-content">
              <h4 class="knowledge-hub-page__article-title">Is Ayurveda better than Allopathy &amp; Homeopathy ?</h4>
              <p class="knowledge-hub-page__article-desc">
                Ayurveda believes that every plant has a medicinal value and treats the human body as an integrated ecosystem, eliminating root imbalances rather than merely masking symptoms.
              </p>
              <div class="knowledge-hub-page__article-meta mb-3 mt-auto" style="margin-top: auto; margin-bottom: 0.75rem;">
                <span><i data-lucide="calendar"></i> March 18, 2021</span>
                <span><i data-lucide="clock"></i> 2 min read</span>
              </div>
              <a href="is-ayurveda-better-than-homeopathy.php" class="knowledge-hub-page__btn-link" onclick="event.stopPropagation();">
                Read More <i data-lucide="arrow-right"></i>
              </a>
            </div>
          </article>
        </div>

      </div>
    </section>

    <!-- 5. Stay Updated (Newsletter Section) -->
    <div class="knowledge-hub-page__newsletter reveal active" style="margin-top: 3.5rem;">
      <div class="knowledge-hub-page__newsletter-glow knowledge-hub-page__newsletter-glow--1"></div>
      <div class="knowledge-hub-page__newsletter-glow knowledge-hub-page__newsletter-glow--2"></div>
      <div class="knowledge-hub-page__newsletter-content">
        <h3 class="knowledge-hub-page__newsletter-title">Stay Updated</h3>
        <p class="knowledge-hub-page__newsletter-desc">
          Subscribe to our newsletter and receive the latest articles, wellness tips, and exclusive offers.
        </p>
        <form class="knowledge-hub-page__newsletter-form" onsubmit="event.preventDefault(); alert('Thank you for subscribing to Healing Hastha updates!');">
          <input type="email" placeholder="Enter your email address" class="knowledge-hub-page__newsletter-input" required>
          <button type="submit" class="knowledge-hub-page__newsletter-btn">Subscribe</button>
        </form>
      </div>
    </div>

  </div>

  <!-- Video Player Modal -->
  <div class="video-modal-backdrop" id="videoModal" onclick="if(event.target === this) closeVideoModal()">
    <div class="video-modal-dialog">
      <div class="video-modal-header">
        <span id="videoModalTitle">Video Player</span>
        <button type="button" class="video-modal-close" onclick="closeVideoModal()">&times;</button>
      </div>
      <div class="video-modal-body">
        <iframe id="videoModalIframe" src="" title="YouTube Video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
      </div>
    </div>
  </div>

  <!-- Article Full Reading Drawer Modal -->
  <div class="article-modal-backdrop" id="articleModal" onclick="if(event.target === this) closeArticleModal()">
    <div class="article-modal-drawer">
      <div class="article-modal-header">
        <span id="modalCategory" style="font-size:12px; font-weight:700; color:var(--brand-forest); text-transform:uppercase; letter-spacing:0.5px;">Herbal Products</span>
        <button type="button" class="article-modal-close" onclick="closeArticleModal()">&times;</button>
      </div>
      <div class="article-modal-content">
        <h3 id="modalTitle">Article Title</h3>
        <div class="article-modal-meta">
          <span id="modalDate"></span>
          <span id="modalReadTime"></span>
        </div>
        <div class="article-modal-body" id="modalBody">
          <!-- Article full body goes here -->
        </div>
        <div class="article-modal-remedy">
          <h5>🌿 Recommended Authentic Formulation:</h5>
          <h6 id="modalRemedyName" style="font-size:14px; font-weight:700; margin:4px 0 6px; color:#1b4d3e;">Formulation Name</h6>
          <p id="modalRemedyDesc">Formulation description</p>
          <a href="#" id="modalRemedyLink" class="btn-view-remedy">
            View Formulation <i data-lucide="arrow-right" style="width:14px; height:14px;"></i>
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="site-footer">
    <div class="footer-container">
      <div class="footer-grid-exact">
        <div class="footer-col-exact">
          <a href="index.php">
            <img src="https://healinghastha.com/wp-content/themes/flash-child/assets/Healing-Hastha-logo-White.png" alt="Healing Hastha" class="footer-logo-img">
          </a>
          <p class="footer-tagline">
            We are dedicated to revitalise the traditional system of Ayurvedic medicine, with a view to establish it as a viable system of medicine.
          </p>
          <div class="footer-social-exact">
            <a href="#" aria-label="Facebook"><i data-lucide="facebook"></i></a>
            <a href="#" aria-label="Instagram"><i data-lucide="instagram"></i></a>
            <a href="#" aria-label="YouTube"><i data-lucide="youtube"></i></a>
            <a href="#" aria-label="LinkedIn"><i data-lucide="linkedin"></i></a>
          </div>
        </div>

        <div class="footer-col-exact">
          <h4 class="footer-heading">Quick Links</h4>
          <ul class="footer-nav-exact">
            <li><a href="our-products.php">Products</a></li>
            <li><a href="our-story.php">Our Story</a></li>
            <li><a href="knowledge-hub.php">Blog</a></li>
            <li><a href="contact-us.php">Contact</a></li>
            <li><a href="checkout.php">FAQ</a></li>
            <li><a href="privacy-policy.php">Privacy Policy</a></li>
          </ul>
        </div>

        <div class="footer-col-exact">
          <h4 class="footer-heading">Our Products</h4>
          <ul class="footer-nav-exact">
            <li><a href="product-dr-maya.php">Dr. Maya Pain Relief Oil (Joints &amp; Knees)</a></li>
            <li><a href="product-sleep-8.php">Sleep 8 Pain Relief Balm (Back &amp; Neck)</a></li>
            <li><a href="product-relx-oil.php">Relx Roll-On (Headache &amp; Snoring)</a></li>
            <li><a href="product-kaidarya-hair-oil.php">Kaidarya Herbal Hair Oil (Hair Fall &amp; Dandruff)</a></li>
            <li><a href="product-ekhamukhi-oil.php">Ekhamukhi 24K Gold Facial Glow Oil</a></li>
            <li><a href="product-six-e.php">SIX E Vitality Formula</a></li>
            <li><a href="product-tytus-slim-powder.php">Tytus Slim Herbal Powder</a></li>
            <li><a href="product-u-clean.php">U-Clean Hand Sanitizer</a></li>
          </ul>
        </div>

        <div class="footer-col-exact">
          <h4 class="footer-heading">Get in Touch</h4>
          <div class="footer-contact-item">
            <i data-lucide="phone"></i>
            <span>+91 9000990005</span>
          </div>
          <div class="footer-contact-item">
            <i data-lucide="mail"></i>
            <span>products@healinghastha.com</span>
          </div>
          <div class="footer-contact-item">
            <i data-lucide="map-pin"></i>
            <span>10/C/1, 1st Floor, Plot No.17, Movva Nest, Nizampet X-Road, Kukatpally, Hyderabad – 500090, TS</span>
          </div>
        </div>
      </div>

      <div class="footer-bottom-exact">
        <p>&copy; 2026 Healing Hastha Herbals Pvt Ltd. All rights reserved. AYUSH Certified Facility.</p>
        <div class="footer-legal-links">
          <a href="privacy-policy.php">Privacy Policy</a>
          <a href="terms-and-conditions.php">Terms &amp; Conditions</a>
          <a href="refund-policy.php">Refund Policy</a>
          <a href="shipping-policy.php">Shipping Policy</a>
          <a href="#">Clinical Trials</a>
          <a href="#">AYUSH License</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <script>
    // Authentic 8 Articles Data
    const articlesData = [
      {
        "id": 1,
        "title": "Sleep 8 Pain Relief Balm: Everyday Muscle Care and Comfort",
        "category": "pain",
        "categoryLabel": "Herbal Products",
        "readTime": "10 min read",
        "date": "November 13, 2026",
        "img": "https://healinghastha.com/wp-content/uploads/2026/11/Muscle_Stiffness_and_Everyday_Aches_Sleep_8_Pain_Relief_Balm-1024x470.webp",
        "excerpt": "A stiff neck after a long day at your desk, sore shoulders after a busy week, or tight legs after standing can disrupt your night. Discover how targeted Ayurvedic botanicals release deep muscular tension to promote restful sleep.",
        "remedyName": "Sleep 8 Pain Relief Balm (50g)",
        "remedyDesc": "Soothing camphor, wintergreen and menthol balm for desk-neck, back tension, and stiffness.",
        "remedyLink": "product-sleep-8.php",
        "bodyHtml": `
          <h4>Everyday Muscle Care and Restorative Comfort</h4>
          <p>A stiff neck after a long day at your desk, sore shoulders after a busy week, or tight legs after standing for hours can make everyday life feel heavier than it needs to be. For many people, this daily discomfort is simply accepted as part of modern living.</p>
          <h4>Why Muscle Discomfort Strikes After Work</h4>
          <p>Prolonged sitting at screens and repetitive strain place continuous stress on muscle fibers in the neck, upper back, and shoulders. Over hours of low-level contraction, lactic acid accumulates and local micro-circulation slows, leaving tissues rigid and sore.</p>
          <h4>Targeted Botanical Relief</h4>
          <p>Sleep 8 Pain Relief Balm harnesses classical Gandhapura Taila (Wintergreen oil with natural methyl salicylate), Pudina Satva (Menthol), and Karpoora (Camphor). In synergistic combination, these botanicals activate thermo-receptors, trigger immediate vasodilation, and soothe tightened muscle bands without sticky residue.</p>
        `
      },
      {
        "id": 2,
        "title": "Blocked Nose at Night? Causes, Natural Relief & Tips for Better Sleep",
        "category": "sleep",
        "categoryLabel": "Herbal Products",
        "readTime": "6 min read",
        "date": "October 16, 2026",
        "img": "https://healinghastha.com/wp-content/uploads/2026/10/Healing-Hastha-RELX-Oil-Nightstand-Scene-1024x469.png",
        "excerpt": "A blocked or stuffy nose can make even a normal night feel uncomfortable. When breathing through the nose becomes difficult, falling asleep or staying asleep turns into a challenge.",
        "remedyName": "RELX Roll-On Aromatherapy Oil (10ml)",
        "remedyDesc": "Pure Eucalyptus, Peppermint & Nilgiri infusion for immediate nasal clearance & stress relief.",
        "remedyLink": "product-relx-oil.php",
        "bodyHtml": `
          <h4>Causes of Nocturnal Nasal Congestion</h4>
          <p>When you lie flat, venous blood pressure in the head and nasal mucosa increases, swelling turbinates and narrowing the nasal airway. Dry air-conditioned rooms and airborne irritants further exacerbate mucosal inflammation.</p>
          <h4>Natural Inhalation Therapy</h4>
          <p>In classical Ayurveda, Pradhamana and Nasya techniques use volatile essential oils to stimulate olfactory receptors and clear Kapha obstruction. Formulations infused with Nilgiri Taila (Eucalyptus) and Pudina Satva relax the smooth musculature of the upper respiratory tract.</p>
        `
      },
      {
        "id": 3,
        "title": "Benefits of Aloe Vera for Hair",
        "category": "hair",
        "categoryLabel": "Herbal Products",
        "readTime": "4 min read",
        "date": "May 5, 2022",
        "img": "https://healinghastha.com/wp-content/uploads/2022/05/Benefits-of-Aloe-Vera-for-Hair.jpg",
        "excerpt": "Aloe vera is a well-known super-hydrator that you’ve probably used for sunburns or dry skin. But did you know this miracle plant works wonders on hair too?",
        "remedyName": "Kaidarya Herbal Hair Oil (100ml)",
        "remedyDesc": "Classical infusion of Kumari (Aloe Vera), Bhringraj & Curry leaves in pure cold-pressed sesame oil.",
        "remedyLink": "product-kaidarya-hair-oil.php",
        "bodyHtml": `
          <h4>Proteolytic Enzymes for Scalp Repair</h4>
          <p>Aloe Vera (Kumari in Sanskrit) contains proteolytic enzymes which naturally repair dead skin cells on the scalp. It acts as a great conditioner and leaves your hair all smooth and shiny.</p>
          <h4>Balanced pH & Dandruff Defense</h4>
          <p>It promotes hair growth, prevents itching on the scalp, reduces dandruff and conditions your hair. Aloe vera has a chemical makeup similar to that of keratin, the primary protein of hair.</p>
        `
      },
      {
        "id": 4,
        "title": "Curry Leaves For Hair Growth: 6 Surprising Benefits You Must Know",
        "category": "hair",
        "categoryLabel": "Herbal Products",
        "readTime": "3 min read",
        "date": "April 5, 2022",
        "img": "https://healinghastha.com/wp-content/uploads/2022/04/Curry-leaves.jpg",
        "excerpt": "Healthy and voluminous hair are a dream come true for everyone. Learn the 6 proven clinical benefits of curry leaves rich in beta-carotene and amino acids.",
        "remedyName": "Kaidarya Herbal Hair Oil (100ml)",
        "remedyDesc": "Kaidarya (Murraya koenigii / Curry Leaf) herbal oil boiled according to classical Taila Paka Vidhi.",
        "remedyLink": "product-kaidarya-hair-oil.php",
        "bodyHtml": `
          <h4>Rich in Antioxidants & Beta-Carotene</h4>
          <p>Curry leaves (Kaidarya) are rich in antioxidants and amino acids that moisturize the scalp, clear dead follicles, and restore strength to brittle roots.</p>
          <h4>Preventing Premature Greying</h4>
          <p>The rich vitamin B complex and iron content in curry leaves stimulate melanin synthesis in follicular melanocytes, naturally safeguarding original hair pigmentation.</p>
        `
      },
      {
        "id": 5,
        "title": "Bhringraj – The Ayurvedic wonder herb for hair",
        "category": "hair",
        "categoryLabel": "Herbal Products",
        "readTime": "3 min read",
        "date": "April 5, 2022",
        "img": "https://healinghastha.com/wp-content/uploads/2022/04/Bhringraj-Blog-4.jpg",
        "excerpt": "Hair has always been the crowning glory of a woman’s beauty. Discover why Bhringraj (Keshraj) is hailed as the supreme king of herbs for halting premature greying and hair loss.",
        "remedyName": "Kaidarya Herbal Hair Oil (100ml)",
        "remedyDesc": "Synergistic Bhringraj, Amla & Brahmi extract for dense, healthy follicular regeneration.",
        "remedyLink": "product-kaidarya-hair-oil.php",
        "bodyHtml": `
          <h4>Keshraj: The King of Hair Rejuvenators</h4>
          <p>Bhringraj (Eclipta alba) is literally called 'Keshraj' in Ayurvedic classical texts. Its cooling Pitta-pacifying potency relieves excess heat from the scalp, which is the primary cause of sudden hair thinning.</p>
          <h4>Deep Follicular Penetration</h4>
          <p>When prepared according to traditional Taila Paka Vidhi with pure cold-pressed oils, Bhringraj penetrates into the sub-dermal dermal papilla, stimulating micro-circulation and revitalizing dormant follicles.</p>
        `
      },
      {
        "id": 6,
        "title": "Choose the best Ayurvedic herbs",
        "category": "science",
        "categoryLabel": "Herbal Products",
        "readTime": "2 min read",
        "date": "March 18, 2021",
        "img": "https://healinghastha.com/wp-content/uploads/2021/03/blog-image-1-1024x294.jpg",
        "excerpt": "Ayurveda is an ancient medicinal body of knowledge that dates back millennia. Discover how to identify pure, authentic therapeutic herbs without adulteration.",
        "remedyName": "Dr. Maya Pain Relief Oil (100ml)",
        "remedyDesc": "Formulated strictly with authenticated Shodhita botanicals sourced from certified Western Ghats farmers.",
        "remedyLink": "product-dr-maya.php",
        "bodyHtml": `
          <h4>Authentic Sourcing & Pharmacognosy</h4>
          <p>Selecting therapeutic herbs requires rigorous botanical identification, checking harvest seasonality (Ritu Charyaa), and screening for active phytochemical potency.</p>
          <h4>Classical Purification (Shodhana)</h4>
          <p>Raw herbs must undergo meticulous traditional Shodhana processes to neutralize unwanted impurities while maximizing bio-availability.</p>
        `
      },
      {
        "id": 7,
        "title": "Why is Ayurveda relevant even today?",
        "category": "science",
        "categoryLabel": "Herbal Products",
        "readTime": "2 min read",
        "date": "March 18, 2021",
        "img": "https://healinghastha.com/wp-content/uploads/2021/03/blog-image1-1024x294.jpg",
        "excerpt": "Ayurveda is a simple yet effective body of medicine that stems from nature. Modern sedentary living creates chronic root causes that classical balancing directly solves.",
        "remedyName": "SIX E Vitality Formula (60 Capsules)",
        "remedyDesc": "Ashwagandha, Shilajit, Safed Musli and Gokshura for cellular energy and vitality.",
        "remedyLink": "product-six-e.php",
        "bodyHtml": `
          <h4>Holistic Root-Cause Treatment</h4>
          <p>While modern medicine provides unmatched acute interventions, chronic metabolic, musculoskeletal, and lifestyle ailments require holistic root-cause balance.</p>
          <h4>Balancing Doshas in Modern Life</h4>
          <p>High screen time, irregular meal cycles, and stress elevate Vata and Pitta. Classical Ayurveda provides time-tested daily protocols (Dinacharya) to maintain natural equilibrium.</p>
        `
      },
      {
        "id": 8,
        "title": "Is Ayurveda better than Allopathy & Homeopathy ?",
        "category": "science",
        "categoryLabel": "Herbal Products",
        "readTime": "2 min read",
        "date": "March 18, 2021",
        "img": "https://healinghastha.com/wp-content/uploads/2021/03/blog-image2-1-1024x294.jpg",
        "excerpt": "Ayurveda believes that every plant has a medicinal value and treats the human body as an integrated ecosystem, eliminating root imbalances rather than merely masking symptoms.",
        "remedyName": "Healing Hastha Complete Care Series",
        "remedyDesc": "Integrative botanical formulations certified by AYUSH for natural healing.",
        "remedyLink": "our-products.php",
        "bodyHtml": `
          <h4>An Integrated Systemic Philosophy</h4>
          <p>Rather than viewing the human body as isolated compartments, Ayurveda treats each individual as a cohesive ecosystem of Doshas, Dhatus, and Malas.</p>
          <h4>Sustainable Healing without Side Effects</h4>
          <p>Ayurvedic formulations emphasize harmonizing metabolism (Agni) and eliminating metabolic toxins (Ama), providing sustainable health without drug dependency.</p>
        `
      }
    ];

    // Video Filter
    function filterVideos(category, btn) {
      const buttons = document.querySelectorAll('.knowledge-hub-page__youtube-filter');
      buttons.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      const cards = document.querySelectorAll('.knowledge-hub-page__youtube-card-wrap');
      cards.forEach(card => {
        if (category === 'all' || card.getAttribute('data-cat') === category) {
          card.style.display = 'flex';
        } else {
          card.style.display = 'none';
        }
      });
    }

    // Video Modal Handlers
    function openVideoModal(videoId, title) {
      const modal = document.getElementById('videoModal');
      const iframe = document.getElementById('videoModalIframe');
      const titleSpan = document.getElementById('videoModalTitle');
      
      if (titleSpan) titleSpan.textContent = title || 'Video Player';
      if (iframe) iframe.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(videoId) + '?autoplay=1&rel=0';
      
      modal.classList.add('open');
      document.body.style.overflow = 'hidden';
    }

    function closeVideoModal() {
      const modal = document.getElementById('videoModal');
      const iframe = document.getElementById('videoModalIframe');
      
      if (iframe) iframe.src = '';
      modal.classList.remove('open');
      document.body.style.overflow = '';
    }

    // Article Modal Handlers
    function openArticleModal(articleId) {
      const art = articlesData.find(a => a.id === articleId);
      if (!art) return;

      document.getElementById('modalCategory').textContent = art.categoryLabel || 'Herbal Products';
      document.getElementById('modalTitle').textContent = art.title;
      document.getElementById('modalDate').textContent = art.date;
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

    // Mobile Navigation Toggle
    function toggleMobileNav() {
      const drawer = document.getElementById('mobileNavDrawer');
      if (drawer) drawer.classList.toggle('open');
    }

    // Cart Badge Update
    function updateCartBadge() {
      try {
        const cart = JSON.parse(localStorage.getItem('hh_cart') || '[]');
        const count = cart.reduce((total, item) => total + (item.quantity || 1), 0);
        const badge = document.getElementById('headerCartBadge');
        if (badge) badge.textContent = count;
      } catch (e) {}
    }

    // Close on ESC
    window.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        closeArticleModal();
        closeVideoModal();
      }
    });

    // Init on DOM load
    document.addEventListener('DOMContentLoaded', () => {
      updateCartBadge();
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
