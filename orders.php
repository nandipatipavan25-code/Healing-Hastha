<?php
/**
 * Healing Hastha - Authentic Ayurvedic Formulations
 * Page: orders (My Orders & History)
 * AYUSH Licensed Facility - Hyderabad
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Orders & History | Healing Hastha - Authentic Ayurvedic Formulations</title>
  <meta name="description" content="View your past orders, track real-time delivery status, view invoices, and reorder authentic AYUSH remedies from Healing Hastha.">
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
      box-shadow: none !important;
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
      border-bottom: 1px solid var(--border-color);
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

    /* Main Container */
    .orders-page {
      max-width: 1280px;
      margin: 0 auto;
      padding: 36px 24px 72px 24px;
    }

    /* Breadcrumbs */
    .breadcrumbs {
      font-size: 13px;
      color: var(--text-muted);
      margin-bottom: 20px;
      display: flex;
      gap: 8px;
      align-items: center;
    }
    .breadcrumbs a {
      color: var(--brand-forest);
      font-weight: 600;
    }

    /* Hero / Page Banner */
    .orders-hero {
      background: linear-gradient(135deg, #ffffff 0%, #f4f8f5 100%);
      border: 1px solid var(--border-color);
      border-radius: 20px;
      padding: 32px 36px;
      min-height: 196px;
      margin-bottom: 36px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.03);
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 24px;
    }
    .orders-hero-content {
      max-width: 600px;
    }
    .orders-hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: rgba(27, 77, 62, 0.1);
      color: var(--brand-forest);
      font-size: 12px;
      font-weight: 700;
      padding: 4px 12px;
      border-radius: 9999px;
      margin-bottom: 12px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .orders-hero h1 {
      font-family: var(--font-heading);
      font-size: 32px;
      font-weight: 700;
      color: var(--brand-forest);
      line-height: 1.25;
      margin-bottom: 8px;
    }
    .orders-hero p {
      font-size: 15px;
      color: var(--text-body);
      line-height: 1.6;
    }
    .orders-stats-pills {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
    }
    .stat-pill {
      background: #ffffff;
      border: 1px solid var(--border-color);
      padding: 12px 18px;
      border-radius: 14px;
      min-width: 120px;
      text-align: center;
      box-shadow: 0 2px 8px rgba(0,0,0,0.02);
    }
    .stat-pill-num {
      font-size: 24px;
      font-weight: 800;
      color: var(--brand-forest);
      line-height: 1;
      margin-bottom: 4px;
    }
    .stat-pill-label {
      font-size: 12px;
      color: var(--text-muted);
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    /* Filter & Search Bar */
    .orders-toolbar {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      margin-bottom: 28px;
      background: #ffffff;
      padding: 16px 20px;
      border-radius: 16px;
      border: 1px solid var(--border-color);
      box-shadow: 0 2px 8px rgba(0,0,0,0.02);
    }
    .filter-tabs {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
    }
    .filter-tab {
      background: #f8fafc;
      border: 1px solid var(--border-color);
      color: var(--text-body);
      font-size: 13.5px;
      font-weight: 600;
      padding: 8px 16px;
      border-radius: 9999px;
      cursor: pointer;
      transition: all 0.2s ease;
    }
    .filter-tab:hover {
      background: #f1ede7;
      color: var(--brand-forest);
    }
    .filter-tab.active {
      background: var(--brand-forest);
      color: #ffffff;
      border-color: var(--brand-forest);
    }
    .search-box {
      position: relative;
      flex: 1;
      max-width: 320px;
    }
    .search-input {
      width: 100%;
      padding: 9px 14px 9px 36px;
      font-size: 13.5px;
      border: 1.5px solid var(--border-color);
      border-radius: 9999px;
      background: #faf8f5;
      color: var(--text-dark);
      outline: none;
      transition: border-color 0.2s ease;
    }
    .search-input:focus {
      border-color: var(--brand-forest);
      background: #ffffff;
    }
    .search-icon {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text-muted);
      pointer-events: none;
    }

    /* Order Card */
    .order-card {
      background: #ffffff;
      border: 1.5px solid var(--border-color);
      border-radius: 18px;
      margin-bottom: 28px;
      overflow: hidden;
      box-shadow: 0 4px 16px rgba(0,0,0,0.03);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .order-card:hover {
      box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    }
    .order-card-header {
      background: #faf8f5;
      border-bottom: 1px solid var(--border-color);
      padding: 18px 24px;
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
    }
    .order-meta-group {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 20px;
    }
    .order-id-badge {
      font-size: 16px;
      font-weight: 800;
      color: var(--brand-forest);
      font-family: var(--font-heading);
      letter-spacing: 0.5px;
    }
    .order-date-text {
      font-size: 13.5px;
      color: var(--text-muted);
    }
    .order-payment-pill {
      background: #e2e8f0;
      color: #334155;
      font-size: 11.5px;
      font-weight: 700;
      padding: 3px 10px;
      border-radius: 6px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .order-status-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 6px 14px;
      border-radius: 9999px;
      font-size: 13px;
      font-weight: 700;
    }
    .status-delivered {
      background: #dcfce7;
      color: #15803d;
    }
    .status-transit {
      background: #e0f2fe;
      color: #0369a1;
    }
    .status-processing {
      background: #fef3c7;
      color: #b45309;
    }

    /* Order Card Body */
    .order-card-body {
      padding: 24px;
    }

    /* Progress Tracker */
    .tracking-timeline {
      margin-bottom: 24px;
      background: #faf8f5;
      padding: 18px 20px;
      border-radius: 12px;
      border: 1px solid #ede8e1;
    }
    .tracking-steps {
      display: flex;
      justify-content: space-between;
      position: relative;
    }
    .tracking-steps::before {
      content: '';
      position: absolute;
      top: 14px;
      left: 20px;
      right: 20px;
      height: 3px;
      background: #e2e8f0;
      z-index: 1;
    }
    .tracking-step {
      position: relative;
      z-index: 2;
      text-align: center;
      flex: 1;
    }
    .tracking-dot {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      background: #ffffff;
      border: 2px solid #cbd5e1;
      margin: 0 auto 6px auto;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 12px;
      font-weight: 700;
      color: #94a3b8;
    }
    .tracking-step.completed .tracking-dot {
      background: var(--brand-forest);
      border-color: var(--brand-forest);
      color: #ffffff;
    }
    .tracking-step.current .tracking-dot {
      background: var(--brand-terracotta);
      border-color: var(--brand-terracotta);
      color: #ffffff;
      box-shadow: 0 0 0 4px rgba(192, 108, 82, 0.2);
    }
    .tracking-label {
      font-size: 11.5px;
      font-weight: 600;
      color: var(--text-muted);
    }
    .tracking-step.completed .tracking-label,
    .tracking-step.current .tracking-label {
      color: var(--text-dark);
      font-weight: 700;
    }

    /* Order Items List */
    .order-items-grid {
      display: flex;
      flex-direction: column;
      gap: 16px;
      margin-bottom: 24px;
    }
    .order-item-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      padding-bottom: 16px;
      border-bottom: 1px solid #f1ede7;
    }
    .order-item-row:last-child {
      border-bottom: none;
      padding-bottom: 0;
    }
    .item-left {
      display: flex;
      align-items: center;
      gap: 16px;
    }
    .item-img {
      width: 64px;
      height: 64px;
      border-radius: 10px;
      object-fit: cover;
      background: #faf8f5;
      border: 1px solid var(--border-color);
      flex-shrink: 0;
    }
    .item-info-title {
      font-weight: 700;
      font-size: 14.5px;
      color: var(--text-dark);
      margin-bottom: 4px;
    }
    .item-info-meta {
      font-size: 13px;
      color: var(--text-muted);
    }
    .item-right {
      text-align: right;
    }
    .item-total-price {
      font-size: 15.5px;
      font-weight: 800;
      color: var(--brand-forest);
    }

    /* Order Card Footer */
    .order-card-footer {
      background: #faf8f5;
      border-top: 1px solid var(--border-color);
      padding: 18px 24px;
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
    }
    .shipping-quick-info {
      font-size: 12.5px;
      color: var(--text-muted);
      line-height: 1.5;
    }
    .shipping-quick-info strong {
      color: var(--text-dark);
    }
    .order-footer-actions {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }
    .btn-order-action {
      padding: 9px 18px;
      border-radius: 10px;
      font-size: 13px;
      font-weight: 700;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: all 0.2s ease;
      text-decoration: none;
    }
    .btn-action-view {
      background: #ffffff;
      border: 1.5px solid var(--border-color);
      color: var(--brand-forest);
    }
    .btn-action-view:hover {
      background: #f1ede7;
      border-color: var(--brand-forest);
    }
    .btn-action-reorder {
      background: var(--brand-forest);
      border: 1.5px solid var(--brand-forest);
      color: #ffffff;
    }
    .btn-action-reorder:hover {
      background: var(--brand-forest-dark);
    }
    .btn-action-whatsapp-order {
      background: #25d366;
      border: 1.5px solid #25d366;
      color: #ffffff;
    }
    .btn-action-whatsapp-order:hover {
      background: #1eb956;
    }

    /* Empty State */
    .empty-orders-state {
      background: #ffffff;
      border: 1.5px dashed var(--border-color);
      border-radius: 20px;
      padding: 60px 24px;
      text-align: center;
      margin: 40px 0;
    }
    .empty-orders-icon {
      font-size: 48px;
      margin-bottom: 16px;
      display: inline-block;
    }
    .empty-orders-title {
      font-family: var(--font-heading);
      font-size: 24px;
      color: var(--brand-forest);
      margin-bottom: 8px;
    }
    .empty-orders-desc {
      font-size: 14.5px;
      color: var(--text-muted);
      max-width: 440px;
      margin: 0 auto 24px auto;
    }
    .btn-browse-products {
      background: var(--brand-forest);
      color: #ffffff;
      padding: 12px 28px;
      border-radius: 12px;
      font-weight: 700;
      font-size: 14px;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      text-decoration: none;
      transition: background 0.2s ease;
    }
    .btn-browse-products:hover {
      background: var(--brand-forest-dark);
    }

    /* Modal for Invoice / Details */
    .invoice-modal {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.6);
      z-index: 3000;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 20px;
      backdrop-filter: blur(4px);
    }
    .invoice-modal.open {
      display: flex;
    }
    .invoice-modal-content {
      background: #ffffff;
      border-radius: 20px;
      max-width: 640px;
      width: 100%;
      max-height: 90vh;
      overflow-y: auto;
      box-shadow: 0 20px 40px rgba(0,0,0,0.2);
      padding: 32px;
      position: relative;
    }
    .invoice-modal-close {
      position: absolute;
      top: 18px;
      right: 18px;
      background: #f1f5f9;
      border: 1px solid #cbd5e1;
      width: 32px;
      height: 32px;
      border-radius: 50%;
      font-size: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      color: #64748b;
      transition: all 0.2s ease;
      z-index: 10;
    }
    .invoice-modal-close:hover {
      background: #e2e8f0;
      color: #1e293b;
    }
    .invoice-header-brand {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      border-bottom: 1.5px solid #ede8e1;
      padding-bottom: 20px;
      margin-bottom: 20px;
      padding-right: 44px;
    }
    .invoice-table {
      width: 100%;
      border-collapse: collapse;
      margin: 20px 0;
      font-size: 13.5px;
    }
    .invoice-table th {
      text-align: left;
      padding: 10px 12px;
      background: #faf8f5;
      color: var(--brand-forest);
      font-weight: 700;
      border-bottom: 1.5px solid #ede8e1;
    }
    .invoice-table td {
      padding: 12px;
      border-bottom: 1px solid #f1ede7;
    }
    .invoice-summary-box {
      margin-left: auto;
      max-width: 260px;
      font-size: 13.5px;
    }
    .invoice-summary-row {
      display: flex;
      justify-content: space-between;
      padding: 4px 0;
      color: var(--text-body);
    }
    .invoice-summary-row.total {
      font-weight: 800;
      font-size: 16px;
      color: var(--brand-forest);
      border-top: 1.5px solid #ede8e1;
      padding-top: 8px;
      margin-top: 8px;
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

    @media (max-width: 768px) {
      .footer-grid-exact {
        grid-template-columns: 1fr;
        gap: 28px;
      }
      .orders-hero {
        padding: 24px;
      }
      .order-card-header,
      .order-card-body,
      .order-card-footer {
        padding: 16px;
      }
      .tracking-steps {
        flex-direction: column;
        gap: 12px;
      }
      .tracking-steps::before {
        display: none;
      }
      .tracking-step {
        display: flex;
        align-items: center;
        gap: 12px;
        text-align: left;
      }
      .tracking-dot {
        margin: 0;
        flex-shrink: 0;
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
        <a href="knowledge-hub.php" class="nav-link-custom">Knowledge Hub</a>
        <a href="orders.php" class="nav-link-custom active">Orders</a>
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
      <a href="orders.php" class="mobile-nav-item active">📦 My Orders</a>
      <a href="contact-us.php" class="mobile-nav-item">📞 Contact Us</a>
      <a href="login.php" class="mobile-nav-item" id="mobileAccountLink">👤 Sign In / Register</a>
    </nav>
  </aside>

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
      <a href="knowledge-hub.php" class="mobile-nav-item">📖 Knowledge Hub</a>
      <a href="orders.php" class="mobile-nav-item active">📦 My Orders</a>
      <a href="contact-us.php" class="mobile-nav-item">📞 Contact Us</a>
          <a href="login.php" class="mobile-nav-item" id="mobileAccountLink">👤 Sign In / Register</a>
</nav>
  </aside>

  <!-- Main Orders Page Content -->
  <main class="orders-page">

    <!-- Breadcrumbs -->
    <nav class="breadcrumbs">
      <a href="index.php">Home</a>
      <span>/</span>
      <span>My Orders & Shipment History</span>
    </nav>

    <!-- Page Hero Banner -->
    <section class="orders-hero">
      <div class="orders-hero-content">
        <span class="orders-hero-badge">📦 Direct Dispatch Facility</span>
        <h1>My Orders & Shipment History</h1>
        <p>
          Track your real-time courier dispatches, view digital tax invoices, and easily reorder your personalized Ayurvedic formulations formulated by Dr. B. Masthan Yadav.
        </p>
      </div>
      <div class="orders-stats-pills">
        <div class="stat-pill">
          <div class="stat-pill-num" id="totalOrdersCount">0</div>
          <div class="stat-pill-label">Total Orders</div>
        </div>
        <div class="stat-pill">
          <div class="stat-pill-num" id="inTransitCount" style="color: #0369a1;">0</div>
          <div class="stat-pill-label">In Transit</div>
        </div>
        <div class="stat-pill">
          <div class="stat-pill-num" id="deliveredCount" style="color: #15803d;">0</div>
          <div class="stat-pill-label">Delivered</div>
        </div>
      </div>

      <!-- User Signed In Greeting / Account Card -->
      <div id="userGreetingCard" style="display:none; width: 100%; margin-top: 16px; padding: 14px 20px; background: #ffffff; border: 1px solid var(--border-color); border-radius: 14px; box-shadow: 0 2px 8px rgba(0,0,0,0.02); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
        <div style="display: flex; align-items: center; gap: 12px;">
          <div style="width: 38px; height: 38px; border-radius: 50%; background: var(--brand-forest); color: #ffffff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 15px;" id="userAvatarInitial">S</div>
          <div>
            <div style="font-size: 15px; font-weight: 700; color: var(--brand-forest);" id="userGreetingName">Namaste, Suresh Kumar</div>
            <div style="font-size: 12.5px; color: var(--text-muted);" id="userGreetingEmail">suresh.kumar@example.com • AYUSH Member</div>
          </div>
        </div>
        <div style="display: flex; gap: 8px;">
          <button type="button" onclick="handleLogout()" style="padding: 7px 14px; border: 1px solid #cbd5e1; background: #ffffff; color: #64748b; font-size: 13px; font-weight: 600; border-radius: 8px; cursor: pointer;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#ffffff'">Sign Out</button>
        </div>
      </div>
    </section>

    <!-- Filter and Search Toolbar -->
    <section class="orders-toolbar">
      <div class="filter-tabs">
        <button type="button" class="filter-tab active" onclick="setFilter('all', this)">All Orders</button>
        <button type="button" class="filter-tab" onclick="setFilter('transit', this)">In Transit & Processing</button>
        <button type="button" class="filter-tab" onclick="setFilter('delivered', this)">Delivered</button>
      </div>
      <div class="search-box">
        <svg class="search-icon" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
        <input type="text" id="orderSearchInput" class="search-input" placeholder="Search Order ID or Remedy..." oninput="handleSearch()">
      </div>
    </section>

    <!-- Orders Cards Container -->
    <section id="ordersListContainer">
      <!-- Populated dynamically via JS -->
    </section>

  </main>

  <!-- Invoice / Details Modal -->
  <div class="invoice-modal" id="invoiceModal">
    <div class="invoice-modal-content">
      <button type="button" class="invoice-modal-close" onclick="closeInvoiceModal()">✕</button>

      <div class="invoice-header-brand">
        <div>
          <img src="https://healinghastha.com/wp-content/uploads/2025/06/Healing-Hastha-logo.png" alt="Healing Hastha" style="height: 40px; margin-bottom: 8px;">
          <p style="font-size: 12px; color: var(--text-muted); line-height: 1.4;">
            Healing Hastha Herbals Pvt. Ltd.<br>
            AYUSH Licensed Facility: TS-AYU-2018-09<br>
            Kukatpally, Hyderabad, Telangana - 500072
          </p>
        </div>
        <div style="text-align: right;">
          <h3 style="font-family: var(--font-heading); color: var(--brand-forest); font-size: 20px;">TAX INVOICE</h3>
          <p style="font-size: 13px; font-weight: 700; color: var(--text-dark);" id="modalInvoiceId">#HH-849201</p>
          <p style="font-size: 12px; color: var(--text-muted);" id="modalInvoiceDate">30 Nov 2026</p>
        </div>
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; font-size: 12.5px; margin-bottom: 20px; background: #faf8f5; padding: 14px; border-radius: 12px; border: 1px solid #ede8e1;">
        <div>
          <strong style="color: var(--brand-forest);">Billed & Shipped To:</strong>
          <div id="modalCustomerDetails" style="margin-top: 4px; color: var(--text-body);">
            <!-- Populated via JS -->
          </div>
        </div>
        <div>
          <strong style="color: var(--brand-forest);">Payment & Dispatch:</strong>
          <div id="modalPaymentDetails" style="margin-top: 4px; color: var(--text-body);">
            <!-- Populated via JS -->
          </div>
        </div>
      </div>

      <table class="invoice-table">
        <thead>
          <tr>
            <th>Item & Formulation</th>
            <th style="text-align:center;">Qty</th>
            <th style="text-align:right;">Unit Price</th>
            <th style="text-align:right;">Amount</th>
          </tr>
        </thead>
        <tbody id="modalInvoiceItemsBody">
          <!-- Populated via JS -->
        </tbody>
      </table>

      <div class="invoice-summary-box">
        <div class="invoice-summary-row">
          <span>Subtotal:</span>
          <span id="modalSubtotal">₹0</span>
        </div>
        <div class="invoice-summary-row">
          <span>Courier Shipping:</span>
          <span id="modalShipping">FREE</span>
        </div>
        <div class="invoice-summary-row" id="modalDiscountRow" style="display: none; color: #16a34a;">
          <span>Coupon Discount:</span>
          <span id="modalDiscount">-₹0</span>
        </div>
        <div class="invoice-summary-row">
          <span>GST (12% AYUSH Included):</span>
          <span>Included</span>
        </div>
        <div class="invoice-summary-row total">
          <span>Total Paid:</span>
          <span id="modalGrandTotal">₹0</span>
        </div>
      </div>

      <div style="margin-top: 24px; display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid #ede8e1; padding-top: 18px;">
        <button type="button" class="btn-order-action btn-action-view" onclick="window.print()">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
          Print Invoice
        </button>
        <button type="button" class="btn-order-action btn-action-reorder" onclick="closeInvoiceModal()">Close</button>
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

  <!-- Orders Script -->
  <script>
    let allOrders = [];
    let currentFilter = 'all';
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

    // Check user session
    function checkUserSession() {
      try {
        const rawUser = localStorage.getItem('hh_user');
        const greetingCard = document.getElementById('userGreetingCard');
        if (rawUser) {
          const user = JSON.parse(rawUser);
          if (user && user.loggedIn && greetingCard) {
            greetingCard.style.display = 'flex';
            const nameEl = document.getElementById('userGreetingName');
            const emailEl = document.getElementById('userGreetingEmail');
            const initialEl = document.getElementById('userAvatarInitial');
            if (nameEl) nameEl.textContent = 'Namaste, ' + (user.name || 'Valued Patron');
            if (emailEl) emailEl.textContent = (user.email || user.phone || '') + ' • AYUSH Member';
            if (initialEl && user.name) initialEl.textContent = user.name.charAt(0).toUpperCase();
          }
        } else if (greetingCard) {
          greetingCard.style.display = 'none';
        }
      } catch(e) {}
    }

    function handleLogout() {
      if (confirm('Are you sure you want to sign out of your Healing Hastha account?')) {
        localStorage.removeItem('hh_user');
        window.location.reload();
      }
    }

    // Initialize Orders Page
    function initOrdersPage() {
      // 1. Update cart badge & user session
      updateHeaderCartBadge();
      checkUserSession();

      // 2. Load orders from localStorage
      let storedOrders = [];
      try {
        storedOrders = JSON.parse(localStorage.getItem('hh_orders') || '[]');
        if (!Array.isArray(storedOrders)) storedOrders = [];
      } catch (e) {
        storedOrders = [];
      }

      // 3. Check if hh_last_order exists and is not yet in hh_orders
      try {
        const lastOrder = JSON.parse(localStorage.getItem('hh_last_order') || 'null');
        if (lastOrder && lastOrder.orderId) {
          const alreadyPresent = storedOrders.some(o => o.orderId === lastOrder.orderId);
          if (!alreadyPresent) {
            storedOrders.unshift(lastOrder);
            localStorage.setItem('hh_orders', JSON.stringify(storedOrders));
          }
        }
      } catch (e) {}

      // 4. If no orders exist yet, seed with authentic high-trust sample orders
      if (storedOrders.length === 0) {
        storedOrders = [
          {
            orderId: 'HH-849201',
            date: '28 Nov 2026',
            status: 'Delivered',
            trackingStep: 4,
            deliveryCarrier: 'BlueDart Air Express • Tracking #BD849201948',
            paymentMethod: 'UPI (GPay Confirmed)',
            deliveryFee: 0,
            discount: 0,
            subtotal: 698,
            grandTotal: 698,
            items: [
              {
                name: 'Dr. MAYA Pain Relief Oil (100ml)',
                price: 599,
                quantity: 1,
                img: 'https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-1.webp'
              },
              {
                name: 'Relx Oil Roll-On (10ml)',
                price: 99,
                quantity: 1,
                img: 'https://healinghastha.com/wp-content/uploads/2021/03/Healing-Hastha-Relx-Oil-12.webp'
              }
            ],
            customer: {
              name: 'Suresh Kumar',
              phone: '+91 9000990005',
              address: 'Plot 108, Botanical Garden Road, Kondapur',
              city: 'Hyderabad',
              state: 'Telangana',
              pinCode: '500084'
            }
          },
          {
            orderId: 'HH-623190',
            date: '29 Nov 2026',
            status: 'In Transit',
            trackingStep: 3,
            deliveryCarrier: 'Delhivery Surface Express • Tracking #DL62319042',
            paymentMethod: 'Cash on Delivery (COD)',
            deliveryFee: 0,
            discount: 40,
            subtotal: 439,
            grandTotal: 399,
            items: [
              {
                name: 'Kaidarya Ayurvedic Herbal Hair Oil (200ml)',
                price: 439,
                quantity: 1,
                img: 'https://healinghastha.com/wp-content/uploads/2021/03/Kaidarya-Hair-Oil-Cover-image-1024x1024.webp'
              }
            ],
            customer: {
              name: 'Suresh Kumar',
              phone: '+91 9000990005',
              address: 'Plot 108, Botanical Garden Road, Kondapur',
              city: 'Hyderabad',
              state: 'Telangana',
              pinCode: '500084'
            }
          }
        ];
        try {
          localStorage.setItem('hh_orders', JSON.stringify(storedOrders));
        } catch (e) {}
      }

      allOrders = storedOrders.map((o, idx) => {
        let status = o.status;
        if (!status) {
          status = idx === 0 ? 'In Transit' : 'Delivered';
        }
        return {
          ...o,
          status: status
        };
      });
      updateStats();
      renderOrders();
    }

    // Update Header Cart Badge
    function updateHeaderCartBadge() {
      try {
        const cart = JSON.parse(localStorage.getItem('hh_cart') || '[]');
        const count = cart.reduce((sum, item) => sum + (item.quantity || item.qty || 1), 0);
        const badge = document.getElementById('headerCartBadge');
        if (badge) badge.textContent = count;
      } catch (e) {}
    }

    // Update Stats Pills
    function updateStats() {
      const total = allOrders.length;
      let inTransit = 0;
      let delivered = 0;

      allOrders.forEach(o => {
        const status = (o.status || 'Delivered').toLowerCase();
        if (status.includes('transit') || status.includes('dispatched') || status.includes('confirmed') || status.includes('processing')) {
          inTransit++;
        } else if (status.includes('delivered')) {
          delivered++;
        }
      });

      document.getElementById('totalOrdersCount').textContent = total;
      document.getElementById('inTransitCount').textContent = inTransit;
      document.getElementById('deliveredCount').textContent = delivered;
    }

    // Set Active Filter
    function setFilter(filterType, element) {
      currentFilter = filterType;
      document.querySelectorAll('.filter-tab').forEach(tab => tab.classList.remove('active'));
      if (element) element.classList.add('active');
      renderOrders();
    }

    // Live Search
    function handleSearch() {
      searchQuery = document.getElementById('orderSearchInput').value.trim().toLowerCase();
      renderOrders();
    }

    // Render Orders
    function renderOrders() {
      const container = document.getElementById('ordersListContainer');
      if (!container) return;

      // Filter logic
      const filtered = allOrders.filter(order => {
        // Status filter
        const status = (order.status || 'Delivered').toLowerCase();
        if (currentFilter === 'transit') {
          if (!status.includes('transit') && !status.includes('dispatched') && !status.includes('processing') && !status.includes('confirmed')) {
            return false;
          }
        } else if (currentFilter === 'delivered') {
          if (!status.includes('delivered')) {
            return false;
          }
        }

        // Search query filter
        if (searchQuery) {
          const matchId = (order.orderId || '').toLowerCase().includes(searchQuery);
          const matchItem = (order.items || []).some(item => (item.name || '').toLowerCase().includes(searchQuery));
          const matchCity = (order.customer && order.customer.city || '').toLowerCase().includes(searchQuery);
          if (!matchId && !matchItem && !matchCity) return false;
        }

        return true;
      });

      if (filtered.length === 0) {
        container.innerHTML = `
          <div class="empty-orders-state">
            <span class="empty-orders-icon">📦</span>
            <h3 class="empty-orders-title">No orders found</h3>
            <p class="empty-orders-desc">
              ${searchQuery ? `No orders matched your search "${searchQuery}".` : 'You do not have any orders under this filter.'}
            </p>
            <a href="our-products.php" class="btn-browse-products">Explore AYUSH Remedies →</a>
          </div>
        `;
        return;
      }

      let html = '';
      filtered.forEach((order, index) => {
        const orderId = order.orderId || `HH-${840000 + index}`;
        const date = order.date || 'Recent';
        const status = order.status || (index === 0 ? 'In Transit' : 'Delivered');
        const paymentMethod = order.paymentMethod || 'UPI';
        const totalAmount = order.grandTotal || order.subtotal || 0;
        const carrier = order.deliveryCarrier || 'AYUSH Direct Courier • Bluedart Logistics Hub';

        let statusClass = 'status-delivered';
        let statusIcon = '✓';
        let trackingStep = 4;

        if (status.toLowerCase().includes('transit') || status.toLowerCase().includes('dispatched')) {
          statusClass = 'status-transit';
          statusIcon = '🚚';
          trackingStep = 3;
        } else if (status.toLowerCase().includes('confirmed') || status.toLowerCase().includes('processing')) {
          statusClass = 'status-processing';
          statusIcon = '⏳';
          trackingStep = 2;
        }

        // Items HTML
        let itemsHtml = '';
        (order.items || []).forEach(item => {
          const qty = item.quantity || item.qty || 1;
          const itemPrice = item.price || 0;
          const itemTotal = itemPrice * qty;
          let imgSrc = item.img || 'https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-1.webp';
          if (imgSrc.includes('Healing-Hastha-Kaidarya-Hair-Oil.webp')) {
            imgSrc = 'https://healinghastha.com/wp-content/uploads/2021/03/Kaidarya-Hair-Oil-Cover-image-1024x1024.webp';
          }

          itemsHtml += `
            <div class="order-item-row">
              <div class="item-left">
                <img src="${imgSrc}" alt="${item.name}" class="item-img" onerror="this.onerror=null;this.src='https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-1.webp';">
                <div>
                  <div class="item-info-title">${item.name}</div>
                  <div class="item-info-meta">Qty: ${qty} • ₹${itemPrice} each</div>
                </div>
              </div>
              <div class="item-right">
                <div class="item-total-price">₹${itemTotal}</div>
              </div>
            </div>
          `;
        });

        // Customer & shipping text
        const customer = order.customer || {};
        const shippingText = customer.address ? 
          `Delivered to <strong>${customer.name || 'Valued Customer'}</strong>, ${customer.address}, ${customer.city || 'Hyderabad'} - ${customer.pinCode || '500084'}` :
          `Direct courier delivery to Hyderabad Licensed Facility Hub`;

        // Tracking steps HTML
        const step1Class = trackingStep >= 1 ? 'completed' : '';
        const step2Class = trackingStep >= 2 ? (trackingStep === 2 ? 'current' : 'completed') : '';
        const step3Class = trackingStep >= 3 ? (trackingStep === 3 ? 'current' : 'completed') : '';
        const step4Class = trackingStep >= 4 ? 'completed' : '';

        html += `
          <div class="order-card">
            <!-- Header -->
            <div class="order-card-header">
              <div class="order-meta-group">
                <span class="order-id-badge">#${orderId}</span>
                <span class="order-date-text">📅 Placed on ${date}</span>
                <span class="order-payment-pill">${paymentMethod}</span>
              </div>
              <div>
                <span class="order-status-badge ${statusClass}">
                  <span>${statusIcon}</span>
                  <span>${status}</span>
                </span>
              </div>
            </div>

            <!-- Body -->
            <div class="order-card-body">
              <!-- Tracking Progress -->
              <div class="tracking-timeline">
                <div class="tracking-steps">
                  <div class="tracking-step ${step1Class}">
                    <div class="tracking-dot">1</div>
                    <div class="tracking-label">Order Placed</div>
                  </div>
                  <div class="tracking-step ${step2Class}">
                    <div class="tracking-dot">2</div>
                    <div class="tracking-label">Tamper Seal Check</div>
                  </div>
                  <div class="tracking-step ${step3Class}">
                    <div class="tracking-dot">3</div>
                    <div class="tracking-label">Dispatched (Direct)</div>
                  </div>
                  <div class="tracking-step ${step4Class}">
                    <div class="tracking-dot">4</div>
                    <div class="tracking-label">${trackingStep === 4 ? 'Delivered' : 'Doorstep Delivery'}</div>
                  </div>
                </div>
                <div style="margin-top: 10px; font-size: 11.5px; color: var(--text-muted); text-align: center;">
                  📍 ${carrier}
                </div>
              </div>

              <!-- Items List -->
              <div class="order-items-grid">
                ${itemsHtml}
              </div>
            </div>

            <!-- Footer -->
            <div class="order-card-footer">
              <div class="shipping-quick-info">
                ${shippingText}
              </div>
              <div class="order-footer-actions">
                <span style="font-weight: 800; font-size: 16px; color: var(--brand-forest); margin-right: 8px;">
                  Total: ₹${totalAmount}
                </span>
                <button type="button" class="btn-order-action btn-action-view" onclick="viewInvoice('${orderId}')">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><line x1="10" y1="9" x2="8" y2="9"/></svg>
                  View Invoice
                </button>
                <a href="https://wa.me/919000990005?text=Hello%20Healing%20Hastha%20Support%2C%20inquiry%20regarding%20Order%20${orderId}" target="_blank" class="btn-order-action btn-action-whatsapp-order">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                  Track on WhatsApp
                </a>
                <button type="button" class="btn-order-action btn-action-reorder" onclick="reorderItems('${orderId}')">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
                  Reorder
                </button>
              </div>
            </div>
          </div>
        `;
      });

      container.innerHTML = html;
    }

    // View Invoice Modal
    function viewInvoice(orderId) {
      const order = allOrders.find(o => o.orderId === orderId);
      if (!order) return;

      document.getElementById('modalInvoiceId').textContent = '#' + order.orderId;
      document.getElementById('modalInvoiceDate').textContent = order.date || 'Recent';

      const cust = order.customer || {};
      document.getElementById('modalCustomerDetails').innerHTML = `
        <strong>${cust.name || 'Valued Customer'}</strong><br>
        ${cust.address || 'Direct Shipping Address'}<br>
        ${cust.city || 'Hyderabad'}, ${cust.state || 'Telangana'} - ${cust.pinCode || '500084'}<br>
        📞 ${cust.phone || '+91 9000990005'}
      `;

      document.getElementById('modalPaymentDetails').innerHTML = `
        <strong>Method:</strong> ${order.paymentMethod || 'UPI'}<br>
        <strong>Status:</strong> ${order.status || 'Confirmed'}<br>
        <strong>AYUSH Facility:</strong> Kukatpally Direct<br>
        <strong>Batch:</strong> Hologram Sealed
      `;

      // Table items
      let itemsHtml = '';
      (order.items || []).forEach(item => {
        const qty = item.quantity || item.qty || 1;
        const price = item.price || 0;
        itemsHtml += `
          <tr>
            <td><strong>${item.name}</strong></td>
            <td style="text-align:center;">${qty}</td>
            <td style="text-align:right;">₹${price}</td>
            <td style="text-align:right; font-weight:700;">₹${price * qty}</td>
          </tr>
        `;
      });
      document.getElementById('modalInvoiceItemsBody').innerHTML = itemsHtml;

      document.getElementById('modalSubtotal').textContent = `₹${order.subtotal || order.grandTotal || 0}`;
      document.getElementById('modalShipping').textContent = (order.deliveryFee === 0 || !order.deliveryFee) ? 'FREE' : `₹${order.deliveryFee}`;

      const discRow = document.getElementById('modalDiscountRow');
      if (order.discount && order.discount > 0) {
        discRow.style.display = 'flex';
        document.getElementById('modalDiscount').textContent = `-₹${order.discount}`;
      } else {
        discRow.style.display = 'none';
      }

      document.getElementById('modalGrandTotal').textContent = `₹${order.grandTotal || order.subtotal || 0}`;

      document.getElementById('invoiceModal').classList.add('open');
    }

    function closeInvoiceModal() {
      document.getElementById('invoiceModal').classList.remove('open');
    }

    // Reorder Items
    function reorderItems(orderId) {
      const order = allOrders.find(o => o.orderId === orderId);
      if (!order || !order.items) return;

      try {
        let cart = [];
        try {
          cart = JSON.parse(localStorage.getItem('hh_cart') || '[]');
          if (!Array.isArray(cart)) cart = [];
        } catch (e) { cart = []; }

        order.items.forEach(item => {
          const qty = item.quantity || item.qty || 1;
          const existing = cart.find(c => c.name === item.name);
          if (existing) {
            const newQty = (existing.quantity || existing.qty || 1) + qty;
            existing.quantity = newQty;
            existing.qty = newQty;
          } else {
            cart.push({ ...item, qty: qty, quantity: qty });
          }
        });

        localStorage.setItem('hh_cart', JSON.stringify(cart));
        window.location.href = 'checkout.php';
      } catch (e) {
        window.location.href = 'our-products.php';
      }
    }

    // On Load
    document.addEventListener('DOMContentLoaded', initOrdersPage);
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
