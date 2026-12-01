<?php
/**
 * Healing Hastha - Authentic Ayurvedic Formulations
 * Page: product-dr-maya
 * AYUSH Licensed Facility - Hyderabad
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dr. MAYA Pain Relief Oil | Healing Hastha Authentic Ayurveda</title>
  <meta name="description" content="Fast-penetrating Ayurvedic oil for chronic arthritis knee aches, joint stiffness, backache, neck rigidity & athletic muscle soreness. Order direct online or purchase via authorized pharmacy partners.">
  <link rel="canonical" href="https://healinghastha.com/product/dr-maya-pain-relief-oil/">

  <!-- Fonts: Manrope (modern UI) & Playfair Display (classical Ayurvedic heritage) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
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
      
      --partner-apollo: #027668;
      --partner-apollo-bg: #e6f6f4;
      --partner-medplus: #e53935;
      --partner-medplus-bg: #fde8e8;
      --partner-amazon: #f59e0b;
      --partner-amazon-bg: #fffbeb;
      
      --text-main: #23201d;
      --text-body: #4a453e;
      --text-muted: #736c64;
      --border-subtle: #ebdcd0;
      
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

    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: var(--font-sans);
      background-color: var(--brand-cream);
      color: var(--text-body);
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
      padding-bottom: 70px; /* Space for mobile sticky bar */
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

    .hh-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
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

    .top-announcement-bar strong { color: #fed7aa; }

    /* Header */
    .site-header {
      background: #ffffff;
      border-bottom: 1px solid var(--border-subtle);
      position: sticky;
      top: 0;
      z-index: 90;
      box-shadow: 0 2px 10px rgba(0,0,0,0.03);
    }

    .header-inner {
      display: flex;
      align-items: center;
      justify-content: space-between;
      height: 78px;
    }

    .brand-logo-img {
      height: 52px;
      width: auto;
      max-width: 200px;
      object-fit: contain;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 28px;
      list-style: none;
    }

    .nav-links a {
      text-decoration: none;
      color: var(--text-main);
      font-size: 15px;
      font-weight: 600;
      transition: color 0.2s ease;
    }

    .nav-links a:hover, .nav-links a.active {
      color: var(--brand-terracotta);
    }

    .cart-trigger-btn {
      background: var(--brand-terracotta-light);
      border: 1px solid var(--border-subtle);
      color: var(--brand-terracotta-dark);
      padding: 9px 18px;
      border-radius: var(--radius-full);
      font-size: 14px;
      font-weight: 700;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .cart-count-badge {
      background: var(--brand-forest);
      color: #ffffff;
      font-size: 11px;
      font-weight: 800;
      width: 20px;
      height: 20px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    /* Breadcrumbs */
    .pdp-breadcrumbs {
      padding: 16px 0;
      font-size: 13px;
      color: var(--text-muted);
    }

    .pdp-breadcrumbs a {
      color: var(--text-muted);
      text-decoration: none;
    }

    .pdp-breadcrumbs a:hover {
      color: var(--brand-terracotta);
    }

    .pdp-breadcrumbs span.curr {
      color: var(--text-main);
      font-weight: 600;
    }

    /* Main PDP Hero Grid */
    .pdp-hero-section {
      padding: 10px 0 48px 0;
    }

    .pdp-hero-grid {
      display: grid;
      grid-template-columns: minmax(0, 1fr) minmax(0, 1.15fr);
      gap: 48px;
      align-items: start;
      margin-bottom: 50px;
    }

    .pdp-gallery-col {
      min-width: 0;
      max-width: 100%;
    }

    .pdp-details-col {
      min-width: 0;
      max-width: 100%;
    }

    .pdp-gallery-col {
      min-width: 0;
      max-width: 100%;
    }

    .pdp-details-col {
      min-width: 0;
      max-width: 100%;
    }

    /* Gallery */
    .pdp-gallery-col {
      position: -webkit-sticky;
      position: sticky;
      top: 90px;
      align-self: start;
      height: fit-content;
      z-index: 10;
      min-width: 0;
      max-width: 100%;
    }

    .main-stage-img-wrap {
      width: 100%;
      height: 480px;
      border-radius: 16px;
      overflow: hidden;
      background: #ffffff;
      border: 1px solid #e2e8f0;
      box-shadow: 0 4px 20px rgba(0,0,0,0.04);
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }

    .main-stage-img-wrap img {
      width: 100%;
      height: auto;
      max-height: 480px;
      object-fit: contain;
      border-radius: var(--radius-md, 8px);
      transition: transform 0.3s ease;
      display: block;
    }

    .thumbs-row {
      display: flex;
      gap: 10px;
      overflow-x: auto;
      scroll-behavior: smooth;
      padding: 6px 4px 10px 4px;
      margin: 0 -4px;
      max-width: 100%;
      -webkit-overflow-scrolling: touch;
      scrollbar-width: thin;
      scrollbar-color: #cbd5e1 #f8fafc;
    }

    .thumbs-row::-webkit-scrollbar {
      height: 6px;
    }

    .thumbs-row::-webkit-scrollbar-track {
      background: #f8fafc;
      border-radius: 4px;
    }

    .thumbs-row::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 4px;
    }

    .thumbs-row::-webkit-scrollbar-thumb:hover {
      background: #94a3b8;
    }

    .thumbs-row::-webkit-scrollbar {
      height: 6px;
    }

    .thumbs-row::-webkit-scrollbar-track {
      background: #f8fafc;
      border-radius: 4px;
    }

    .thumbs-row::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 4px;
    }

    .thumbs-row::-webkit-scrollbar-thumb:hover {
      background: #94a3b8;
    }

    .thumbs-row::-webkit-scrollbar {
      height: 6px;
    }
    .thumbs-row::-webkit-scrollbar-track {
      background: #f1f5f9;
      border-radius: 4px;
    }
    .thumbs-row::-webkit-scrollbar-thumb {
      background: var(--brand-terracotta);
      border-radius: 4px;
    }

    .thumb-btn {
      width: 72px;
      height: 72px;
      min-width: 72px;
      flex-shrink: 0;
      background: #ffffff;
      border-radius: var(--radius-md, 8px);
      border: 1.5px solid #e2e8f0;
      padding: 4px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.2s ease;
    }

    .thumb-btn.active, .thumb-btn:hover {
      border-color: var(--brand-terracotta);
      background: #ffffff;
    }

    .thumb-btn img {
      max-width: 100%;
      max-height: 100%;
      object-fit: contain;
    }

    /* PDP Details & Buy Box */
    .pdp-details-col {
      background: #ffffff;
      border-radius: var(--radius-lg);
      border: 1px solid var(--border-subtle);
      padding: 36px 32px;
      box-shadow: var(--shadow-sm);
      min-width: 0;
      max-width: 100%;
    }

    .pdp-eyebrow-tag {
      display: inline-block;
      font-size: 11px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      color: var(--brand-terracotta);
      background: var(--brand-terracotta-light);
      padding: 4px 12px;
      border-radius: var(--radius-full);
      margin-bottom: 12px;
    }

    .pdp-product-title {
      font-family: var(--font-heading);
      font-size: 32px;
      font-weight: 700;
      color: var(--text-main);
      line-height: 1.25;
      margin-bottom: 10px;
    }

    .pdp-rating-strip {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 16px;
    }

    .pdp-rating-stars {
      color: #f59e0b;
      font-size: 16px;
    }

    .pdp-rating-val {
      font-size: 13px;
      font-weight: 700;
      color: var(--text-main);
    }

    .pdp-rating-reviews {
      font-size: 13px;
      color: var(--text-muted);
    }

    .pdp-stock-status {
      margin-left: auto;
      font-size: 12px;
      font-weight: 700;
      color: #10b981;
      background: #d1fae5;
      padding: 3px 10px;
      border-radius: var(--radius-full);
    }

    .pdp-price-box {
      display: flex;
      align-items: baseline;
      gap: 12px;
      padding: 16px 0;
      border-top: 1px dashed #e2e8f0;
      border-bottom: 1px dashed #e2e8f0;
      margin-bottom: 20px;
    }

    .pdp-sale-price {
      font-size: 32px;
      font-weight: 800;
      color: var(--brand-forest);
    }

    .pdp-mrp-price { display: none !important; }

    

    .pdp-tax-note {
      font-size: 12px;
      color: var(--text-muted);
      margin-left: auto;
    }

    .pdp-short-desc {
      font-size: 14.5px;
      color: var(--text-body);
      line-height: 1.6;
      margin-bottom: 22px;
    }

    /* Direct Benefit Highlight Banner */

    /* Action Buttons */
    
    /* Select Size & Quantity Bundle Box */
    .bundle-select-box {
      margin-bottom: 20px;
    }

    .bundle-title {
      font-size: 13px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: #23201d;
      margin-bottom: 10px;
    }

    .bundle-options-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 10px;
    }

    .bundle-option {
      border: 1.5px solid #dbe2ea;
      border-radius: 10px;
      padding: 12px 6px;
      text-align: center;
      cursor: pointer;
      background: #ffffff;
      transition: all 0.2s ease;
      user-select: none;
    }

    .bundle-option:hover {
      border-color: #c06c52;
      transform: translateY(-1px);
    }

    .bundle-option.active {
      border-color: #c06c52;
      background: #fdf6f0;
      box-shadow: 0 2px 8px rgba(192, 108, 82, 0.12);
    }

    .bundle-qty {
      font-size: 13.5px;
      font-weight: 800;
      color: #23201d;
      margin-bottom: 4px;
    }

    .bundle-price {
      font-size: 16px;
      font-weight: 800;
      color: #1b4d3e;
      margin-bottom: 4px;
    }

    .bundle-save {
      font-size: 11px;
      font-weight: 700;
      color: #15803d;
    }

    .pdp-direct-actions {
      display: flex;
      gap: 12px;
      margin-bottom: 24px;
    }

    .qty-picker {
      display: flex;
      align-items: center;
      border: 1px solid #cbd5e1;
      border-radius: var(--radius-md);
      background: #f8fafc;
      overflow: hidden;
    }

    .qty-btn {
      background: none;
      border: none;
      width: 38px;
      height: 48px;
      font-size: 18px;
      font-weight: 700;
      color: var(--text-main);
      cursor: pointer;
    }

    .qty-input {
      width: 44px;
      border: none;
      background: none;
      text-align: center;
      font-size: 15px;
      font-weight: 700;
      color: var(--text-main);
    }

    .btn-add-pdp-cart.in-cart {
      background: var(--brand-forest, #1b4d3e) !important;
      color: #ffffff !important;
      border-color: #14382d !important;
    }
    .btn-add-pdp-cart.in-cart:hover {
      background: #14382d !important;
      box-shadow: 0 4px 14px rgba(27, 77, 62, 0.35) !important;
    }
    .btn-sticky-cart.in-cart {
      background: var(--brand-forest, #1b4d3e) !important;
      color: #ffffff !important;
    }
    .btn-add-pdp-cart {
      flex-grow: 1;
      background: var(--brand-terracotta);
      color: #ffffff;
      border: none;
      border-radius: var(--radius-md);
      font-size: 15px;
      font-weight: 700;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      transition: all 0.2s ease;
      box-shadow: 0 4px 14px rgba(192, 108, 82, 0.3);
    }

    .btn-add-pdp-cart:hover {
      background: var(--brand-terracotta-dark);
      transform: translateY(-2px);
    }

    /* Primary "Buy on" Retail Partners Box */
    .pdp-partner-priority-box {
      background: #fcfbf9;
      border: 1.5px solid #e7e5e4;
      border-radius: 14px;
      padding: 18px 20px 20px;
      margin-bottom: 24px;
      box-shadow: 0 2px 12px rgba(27,77,62,0.04);
      box-sizing: border-box;
    }

    .partner-priority-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 8px;
      margin-bottom: 14px;
    }

    .partner-priority-title {
      font-size: 13px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: #1c1917;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .partner-priority-badge {
      background: #e8f5e9;
      color: #1b4d3e;
      border: 1px solid #bbf7d0;
      font-size: 11px;
      font-weight: 700;
      padding: 3px 9px;
      border-radius: 9999px;
    }

    .partner-priority-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 10px;
    }

    .btn-partner-buy {
      background: #ffffff;
      border: 1.5px solid #e2e8f0;
      border-radius: 10px;
      padding: 10px 8px;
      text-decoration: none;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 4px;
      transition: all 0.2s ease;
      box-shadow: 0 1px 3px rgba(0,0,0,0.03);
      min-height: 76px;
      text-align: center;
      box-sizing: border-box;
    }

    .btn-partner-buy:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(0,0,0,0.08);
    }

    .partner-buy-top {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 5px;
      width: 100%;
      min-height: 28px;
    }

    .buy-on-label {
      font-size: 13px;
      font-weight: 800;
      color: #1c1917;
      letter-spacing: 0.01em;
      white-space: nowrap;
    }

    .partner-buy-logo {
      object-fit: contain;
      display: inline-block;
      vertical-align: middle;
      transition: transform 0.2s ease;
    }

    .partner-buy-logo.amazon-logo {
      height: 18px;
      max-width: 68px;
      margin-top: 2px;
    }

    .partner-buy-logo.medplus-logo {
      height: 19px;
      max-width: 72px;
      border-radius: 3px;
    }

    .partner-buy-logo.apollo-logo {
      height: 26px;
      max-width: 42px;
    }

    .apollo-name-tag {
      font-size: 13px;
      font-weight: 800;
      color: #027668;
      letter-spacing: -0.01em;
    }

    .partner-delivery-note {
      font-size: 10.5px;
      font-weight: 600;
      color: #64748b;
      line-height: 1.2;
    }

    /* Brand accents */
    .btn-partner-buy.amazon {
      border-color: #fed7aa;
    }
    .btn-partner-buy.amazon:hover {
      border-color: #f59e0b;
      box-shadow: 0 6px 16px rgba(245, 158, 11, 0.16);
    }

    .btn-partner-buy.medplus {
      border-color: #fecaca;
    }
    .btn-partner-buy.medplus:hover {
      border-color: #e53935;
      box-shadow: 0 6px 16px rgba(229, 57, 53, 0.16);
    }

    .btn-partner-buy.apollo {
      border-color: #a7f3d0;
    }
    .btn-partner-buy.apollo:hover {
      border-color: #027668;
      box-shadow: 0 6px 16px rgba(2, 118, 104, 0.16);
    }

    /* Secondary direct dispensary order wrap */
    .pdp-direct-order-wrap {
      border-top: 1px dashed #e2e8f0;
      padding-top: 16px;
      margin-top: 16px;
    }

    .direct-order-subhead {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 12px;
    }

    .direct-order-title {
      font-size: 11.5px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: #64748b;
    }

    .direct-order-badge {
      font-size: 11px;
      font-weight: 600;
      color: #1b4d3e;
    }

    .btn-pdp-buynow-direct {
      width: 100%;
      background: #ffffff;
      color: #1b4d3e;
      border: 1.5px solid #1b4d3e;
      padding: 11px 16px;
      border-radius: 8px;
      font-size: 13.5px;
      font-weight: 700;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      text-decoration: none;
      box-sizing: border-box;
      transition: all 0.2s ease;
      margin-top: 10px;
    }

    .btn-pdp-buynow-direct:hover {
      background: #f0fdf4;
      color: #153c30;
      border-color: #153c30;
    }

    .partner-card-icon {
      font-size: 20px;
    }

    .partner-card-info {
      display: flex;
      flex-direction: column;
      flex-grow: 1;
    }

    .partner-card-info strong {
      font-size: 13.5px;
      color: var(--text-main);
      line-height: 1.2;
    }

    .partner-card-info span {
      font-size: 11px;
      color: var(--text-muted);
    }

    .partner-card-arrow {
      font-size: 12px;
      font-weight: 800;
      color: var(--brand-terracotta);
    }

    /* Trust Guarantees */
        /* Animated Trust Badges */
    .pdp-trust-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 12px;
      padding-top: 20px;
      border-top: none;
      margin-top: 24px;
    }

    .pdp-trust-item {
      text-align: center;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      transition: transform 0.25s ease;
    }

    .pdp-trust-item:hover {
      transform: translateY(-3px);
    }

    .trust-anim-icon-wrap {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      background: #eef7f2;
      border: 1px solid #d1e7dd;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 8px;
      position: relative;
      transition: all 0.25s ease;
      color: #1b4d3e;
    }

    .pdp-trust-item:hover .trust-anim-icon-wrap {
      background: #1b4d3e;
      color: #ffffff;
      border-color: #1b4d3e;
      box-shadow: 0 4px 14px rgba(27, 77, 62, 0.25);
    }

    .trust-svg-icon {
      overflow: visible;
      transition: transform 0.25s ease;
    }

    /* 1. Shield Pulse Animation */
    .anim-shield .trust-svg-icon {
      animation: shieldFloat 2.6s infinite ease-in-out;
    }

    .anim-shield .anim-shield-check {
      stroke: #16a34a;
      animation: shieldGlow 2.6s infinite ease-in-out;
    }

    .pdp-trust-item:hover .anim-shield .anim-shield-check {
      stroke: #a7f3d0;
    }

    @keyframes shieldFloat {
      0%, 100% {
        transform: translateY(0) scale(1);
      }
      50% {
        transform: translateY(-3px) scale(1.08);
      }
    }

    @keyframes shieldGlow {
      0%, 100% {
        opacity: 0.8;
      }
      50% {
        opacity: 1;
        stroke-width: 2.5;
      }
    }

    /* 2. Smile Happy Nod & Blink Animation */
    .anim-smile .trust-svg-icon {
      animation: smileGentleNod 3s infinite ease-in-out;
      transform-origin: center;
    }

    .anim-smile .anim-smile-mouth {
      animation: smileWiden 3s infinite ease-in-out;
    }

    @keyframes smileGentleNod {
      0%, 100% {
        transform: rotate(0deg) scale(1);
      }
      25% {
        transform: rotate(-6deg) scale(1.06);
      }
      75% {
        transform: rotate(6deg) scale(1.06);
      }
    }

    @keyframes smileWiden {
      0%, 100% {
        stroke-width: 2;
      }
      50% {
        stroke-width: 2.6;
      }
    }

    /* 3. Truck Drive & Suspension Animation */
    .anim-truck .trust-svg-icon {
      animation: truckRoadBounce 1.4s infinite ease-in-out;
    }

    .anim-truck .anim-speedline {
      stroke: #c06c52;
      stroke-dasharray: 4 2;
      animation: speedLineMove 0.8s infinite linear;
    }

    .pdp-trust-item:hover .anim-truck .anim-speedline {
      stroke: #fed7aa;
    }

    @keyframes truckRoadBounce {
      0%, 100% {
        transform: translateY(0) translateX(0);
      }
      25% {
        transform: translateY(-2px) translateX(1px);
      }
      50% {
        transform: translateY(0) translateX(2px);
      }
      75% {
        transform: translateY(-1px) translateX(0);
      }
    }

    @keyframes speedLineMove {
      0% {
        opacity: 0;
        transform: translateX(4px);
      }
      50% {
        opacity: 1;
      }
      100% {
        opacity: 0;
        transform: translateX(-4px);
      }
    }

    /* 4. Factory Fresh Sparkle & Rotation Ping Animation */
    .anim-fresh .trust-svg-icon {
      animation: freshPulse 2.4s infinite ease-in-out;
      transform-origin: center;
    }

    .anim-fresh .anim-fresh-check {
      stroke: #c06c52;
      animation: freshCheckTwinkle 2.4s infinite ease-in-out;
    }

    .pdp-trust-item:hover .anim-fresh .anim-fresh-check {
      stroke: #fed7aa;
    }

    @keyframes freshPulse {
      0%, 100% {
        transform: scale(1) rotate(0deg);
      }
      50% {
        transform: scale(1.1) rotate(8deg);
      }
    }

    @keyframes freshCheckTwinkle {
      0%, 100% {
        opacity: 0.85;
        stroke-width: 2;
      }
      50% {
        opacity: 1;
        stroke-width: 2.8;
      }
    }

    .pdp-trust-item span {
      display: block;
      font-size: 11px;
      font-weight: 700;
      color: var(--text-body, #4a453e);
      line-height: 1.25;
    }

    /* Detailed Tabs Section */
    .pdp-info-tabs-section {
      padding: 48px 0;
    }

    .tabs-nav-bar {
      display: flex;
      gap: 16px;
      border-bottom: 2px solid #e2e8f0;
      margin-bottom: 28px;
    }

    .tab-nav-btn {
      background: none;
      border: none;
      font-family: var(--font-sans);
      font-size: 16px;
      font-weight: 700;
      color: var(--text-muted);
      padding: 12px 18px;
      cursor: pointer;
      position: relative;
      transition: color 0.2s ease;
    }

    .tab-nav-btn.active {
      color: var(--brand-forest);
    }

    .tab-nav-btn.active::after {
      content: '';
      position: absolute;
      bottom: -2px;
      left: 0;
      width: 100%;
      height: 3px;
      background: var(--brand-forest);
      border-radius: 3px;
    }

    .tab-content-panel {
      display: none;
      background: #ffffff;
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-lg);
      padding: 36px 40px;
      box-shadow: var(--shadow-sm);
    }

    .tab-content-panel.active {
      display: block;
    }

    .tab-content-panel h3 {
      font-family: var(--font-heading);
      font-size: 24px;
      color: var(--brand-forest);
      margin-bottom: 16px;
    }

    .tab-content-panel p {
      font-size: 15px;
      color: var(--text-body);
      line-height: 1.7;
      margin-bottom: 16px;
    }

    .ingredients-grid-list {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 16px;
      list-style: none;
      margin-top: 16px;
    }

    .ingredients-grid-list li {
      background: #f8fafc;
      border: 1px solid #ebdcd0;
      border-radius: var(--radius-md);
      padding: 14px 18px;
      font-size: 14px;
    }

    /* FAQs */
    .pdp-faq-item {
      border: 1px solid #e2e8f0;
      border-radius: var(--radius-md);
      margin-bottom: 12px;
      overflow: hidden;
    }

    .pdp-faq-toggle {
      width: 100%;
      background: #ffffff;
      border: none;
      padding: 16px 20px;
      text-align: left;
      font-size: 15px;
      font-weight: 700;
      color: var(--brand-forest);
      display: flex;
      align-items: center;
      justify-content: space-between;
      cursor: pointer;
    }

    .pdp-faq-content {
      display: none;
      padding: 0 20px 16px 20px;
      font-size: 14px;
      color: var(--text-body);
      line-height: 1.6;
    }

    .pdp-faq-item.open .pdp-faq-content {
      display: block;
    }

    .pdp-faq-item.open .chevron {
      transform: rotate(180deg);
    }

    /* Sticky Mobile Buy Bar */
    .mobile-sticky-buy-bar {
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      background: #ffffff;
      border-top: 1px solid var(--border-subtle);
      padding: 10px 16px;
      display: none;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      z-index: 95;
      box-shadow: 0 -4px 16px rgba(0,0,0,0.08);
    }

    .sticky-price-group {
      display: flex;
      flex-direction: column;
    }

    .sticky-price {
      font-size: 18px;
      font-weight: 800;
      color: var(--brand-forest);
      line-height: 1.1;
    }

    .sticky-mrp { display: none !important; }

    .sticky-actions-row {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .btn-sticky-cart {
      background: var(--brand-terracotta);
      color: #ffffff;
      border: none;
      padding: 10px 18px;
      border-radius: var(--radius-md);
      font-size: 13.5px;
      font-weight: 800;
      cursor: pointer;
    }

    .btn-sticky-partner {
      background: #111827;
      color: #fbbf24;
      border: none;
      padding: 10px 14px;
      border-radius: var(--radius-md);
      font-size: 12px;
      font-weight: 800;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 4px;
    }

    @media (max-width: 900px) {
      .pdp-hero-grid {
        grid-template-columns: 1fr;
      }
      .pdp-gallery-col {
        position: static;
      }
      .bundle-options-grid {
        grid-template-columns: 1fr;
      }
      .ingredients-grid-list {
        grid-template-columns: 1fr;
      }
      .mobile-sticky-buy-bar {
        display: flex;
      }
      .pdp-trust-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }
  
    /* =========================================================
       ORIGINAL HEALING HASTHA EXACT HEADER STYLES
       ========================================================= */
    .header {
      background-color: rgba(249, 246, 240, 0.98);
      min-height: 68px;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 1px 8px rgba(0, 0, 0, 0.04);
      border-bottom: 1px solid rgba(0, 0, 0, 0.05);
      backdrop-filter: blur(8px);
    }
    .header__container {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0.6rem 1.25rem;
      max-width: 1300px;
      margin: 0 auto;
    }
    .header__logo-link {
      display: flex;
      align-items: center;
      text-decoration: none;
    }
    .header__logo-img {
      width: 180px;
      height: 50px;
      aspect-ratio: 180 / 50;
      object-fit: contain;
    }
    .header__nav-desktop {
      display: flex;
      align-items: center;
      gap: 32px;
    }
    .nav-link-custom {
      text-decoration: none;
      color: #23201d;
      font-size: 15px;
      font-weight: 600;
      transition: color 0.2s ease;
      position: relative;
      padding: 6px 0;
    }
    .nav-link-custom:hover {
      color: #e27d60;
    }
    .nav-link-custom.active {
      color: #e27d60 !important;
      font-weight: 700;
    }
    .nav-link-custom::after,
    .nav-link-custom.active::after {
      display: none !important;
      content: none !important;
    }
    .header__actions {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .header__cart-btn {
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      width: 44px;
      height: 44px;
      border-radius: 50%;
      background: rgba(226, 125, 96, 0.1);
      color: #e27d60;
      text-decoration: none;
      border: 1px solid rgba(226, 125, 96, 0.2);
      cursor: pointer;
      transition: all 0.2s ease;
    }
    .header__cart-btn:hover {
      background: #e27d60;
      color: #ffffff;
      transform: translateY(-1px);
    }
    .header__cart-badge {
      position: absolute;
      top: -2px;
      right: -2px;
      background: #1b4d3e;
      color: #ffffff;
      font-size: 11px;
      font-weight: 800;
      width: 20px;
      height: 20px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 2px solid #ffffff;
    }
    .header__mobile-toggle {
      display: none;
      background: none;
      border: none;
      color: #23201d;
      cursor: pointer;
      padding: 6px;
    }
    @media (max-width: 900px) {
      .header__nav-desktop {
        display: none;
      }
      .header__mobile-toggle {
        display: flex;
        align-items: center;
        justify-content: center;
      }
    }

  
    /* Shared Cart Drawer & Related Section */
    .cart-drawer-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.5);
      z-index: 1000;
      display: none;
    }
    .cart-drawer-overlay.active {
      display: block;
    }
    .cart-drawer {
      position: fixed;
      top: 0;
      right: 0;
      width: 100%;
      max-width: 420px;
      height: 100%;
      background: #ffffff;
      z-index: 1001;
      box-shadow: -4px 0 24px rgba(0,0,0,0.15);
      display: flex;
      flex-direction: column;
      transform: translateX(100%);
      transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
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
      font-family: var(--font-heading);
      font-size: 20px;
      margin: 0;
    }
    .cart-drawer-close {
      background: none;
      border: none;
      color: #ffffff;
      font-size: 26px;
      cursor: pointer;
      line-height: 1;
    }
    .cart-drawer-body {
      padding: 20px 24px;
      flex-grow: 1;
      overflow-y: auto;
    }
    .cart-drawer-item {
      display: flex;
      gap: 14px;
      padding: 14px 0;
      border-bottom: 1px solid #f1f5f9;
      align-items: center;
    }
    .cart-drawer-item img {
      width: 60px;
      height: 60px;
      object-fit: contain;
      background: #fafaf9;
      border-radius: 6px;
      padding: 4px;
      border: 1px solid #e2e8f0;
    }
    .cart-item-details {
      flex: 1;
    }
    .cart-item-title {
      font-weight: 700;
      font-size: 14px;
      color: var(--brand-forest);
      margin-bottom: 4px;
    }
    .cart-item-price {
      font-size: 13px;
      font-weight: 600;
      color: var(--brand-terracotta);
    }
    .cart-item-qty-row {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-top: 6px;
    }
    .cart-qty-btn {
      width: 24px;
      height: 24px;
      background: #f1f5f9;
      border: 1px solid #cbd5e1;
      border-radius: 4px;
      cursor: pointer;
      font-size: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
    }
    .cart-item-remove {
      color: #ef4444;
      background: none;
      border: none;
      font-size: 12px;
      cursor: pointer;
      margin-left: auto;
      text-decoration: underline;
    }
    .cart-drawer-footer {
      padding: 20px 24px;
      border-top: 1px solid #e2e8f0;
      background: #f8fafc;
    }
    .cart-total-row {
      display: flex;
      justify-content: space-between;
      font-size: 17px;
      font-weight: 800;
      margin-bottom: 16px;
      color: var(--brand-forest);
    }
    .btn-checkout-direct {
      display: block;
      width: 100%;
      text-align: center;
      background: var(--brand-terracotta);
      color: #ffffff;
      padding: 13px;
      border-radius: var(--radius-md);
      font-weight: 700;
      text-decoration: none;
      margin-bottom: 10px;
      transition: background 0.2s;
    }
    .btn-checkout-direct:hover {
      background: var(--brand-terracotta-dark);
    }
    .btn-continue-shopping {
      display: block;
      width: 100%;
      text-align: center;
      background: #ffffff;
      color: var(--brand-forest);
      border: 1px solid var(--brand-forest);
      padding: 10px;
      border-radius: var(--radius-md);
      font-size: 13px;
      font-weight: 600;
      text-decoration: none;
    }
    .btn-continue-shopping:hover {
      background: var(--brand-forest-light);
    }

    /* Back Link Pill in Breadcrumbs */
    .pdp-back-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 6px 12px;
      background: #ffffff;
      color: var(--brand-forest);
      border: 1.5px solid var(--brand-forest);
      border-radius: 20px;
      font-size: 12px;
      font-weight: 700;
      text-decoration: none;
      margin-right: 14px;
      transition: all 0.2s;
    }
    .pdp-back-pill:hover {
      background: var(--brand-forest);
      color: #ffffff;
    }

    /* Related Remedies Grid */
    .related-remedies-section {
      background: var(--brand-cream);
      padding: 48px 0;
      margin-top: 48px;
      border-top: 1px solid var(--border-subtle);
    }
    .related-header {
      text-align: center;
      margin-bottom: 32px;
    }
    .related-header h3 {
      font-family: var(--font-heading);
      font-size: 26px;
      color: var(--brand-forest);
      margin-bottom: 8px;
    }
    .related-header p {
      font-size: 14px;
      color: var(--text-muted);
      margin: 0;
    }
    .related-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 24px;
    }
    .related-card {
      background: #ffffff;
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-md);
      overflow: hidden;
      display: flex;
      flex-direction: column;
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .related-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 10px 24px rgba(27, 77, 62, 0.08);
    }
    .related-card-media {
      background: #ffffff;
      padding: 16px;
      height: 190px;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      border-bottom: 1px solid #f1f5f9;
    }

    .related-card-media a {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 100%;
      height: 100%;
    }

    .related-card-media img {
      max-width: 100%;
      max-height: 160px;
      width: auto;
      height: auto;
      object-fit: contain;
      transition: transform 0.3s ease;
    }
    .related-card:hover .related-card-media img {
      transform: scale(1.05);
    }
    .related-card-body {
      padding: 18px;
      display: flex;
      flex-direction: column;
      flex-grow: 1;
    }
    .related-card-title {
      font-family: var(--font-heading);
      font-size: 17px;
      color: var(--brand-forest);
      margin: 0 0 4px 0;
    }
    .related-card-title a {
      color: inherit;
      text-decoration: none;
    }
    .related-card-title a:hover {
      color: var(--brand-terracotta);
    }
    .related-card-subtitle {
      font-size: 12px;
      color: var(--text-muted);
      margin-bottom: 12px;
    }
    .related-price-row {
      display: flex;
      align-items: baseline;
      gap: 8px;
      margin-bottom: 12px;
    }
    .rel-curr-price {
      font-size: 17px;
      font-weight: 800;
      color: var(--brand-forest);
    }
    .rel-mrp { display: none !important; }
    .rel-retailer {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      padding: 3px 7px;
      border-radius: 4px;
      font-size: 11px;
      font-weight: 600;
      margin-bottom: 14px;
      background: #f1f5f9;
      color: #334155;
      width: fit-content;
    }
    .btn-view-remedy {
      margin-top: auto;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      padding: 9px 12px;
      border: 1.5px solid var(--brand-forest);
      color: var(--brand-forest);
      border-radius: var(--radius-md);
      font-size: 12px;
      font-weight: 700;
      text-decoration: none;
      transition: all 0.2s;
    }
    .btn-view-remedy:hover {
      background: var(--brand-forest);
      color: #ffffff;
    }

  
    /* =========================================================
       AUTHENTIC HEALING HASTHA EXACT FOOTER STYLES
       ========================================================= */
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
      grid-template-columns: 1.3fr 0.8fr 1.4fr 1.2fr;
      gap: 40px;
      margin-bottom: 40px;
    }

    @media (max-width: 1024px) {
      .footer-grid-exact {
        grid-template-columns: repeat(2, 1fr);
        gap: 32px;
      }
    }

    @media (max-width: 640px) {
      .footer-grid-exact {
        grid-template-columns: 1fr;
        gap: 28px;
      }
    }

    .footer-col-exact h4 {
      font-family: var(--font-heading);
      font-size: 18px;
      font-weight: 700;
      color: #ffffff;
      margin: 0 0 18px 0;
      letter-spacing: 0.3px;
    }

    .footer-brand-exact img {
      height: 48px;
      width: auto;
      max-width: 210px;
      object-fit: contain;
      margin-bottom: 18px;
      display: block;
    }

    .footer-brand-exact p {
      color: #cbd5e1;
      font-size: 14px;
      line-height: 1.65;
      margin-bottom: 20px;
      max-width: 320px;
    }

    .footer-social-row {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .footer-social-btn {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.12);
      color: #ffffff;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      transition: all 0.25s ease;
    }

    .footer-social-btn:hover {
      background: var(--brand-terracotta, #e27d60);
      color: #ffffff;
      transform: translateY(-2px);
    }

    .footer-links-list {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .footer-links-list li {
      margin-bottom: 10px;
      color: #cbd5e1;
    }

    .footer-links-list a {
      color: #cbd5e1;
      text-decoration: none;
      transition: color 0.2s ease;
      display: inline-block;
    }

    .footer-links-list a:hover {
      color: #ffffff;
      text-decoration: underline;
    }

    .footer-products-list {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .footer-products-list li {
      margin-bottom: 9px;
      position: relative;
      padding-left: 14px;
      color: #cbd5e1;
      font-size: 13.5px;
    }

    .footer-products-list li::before {
      content: "•";
      position: absolute;
      left: 0;
      color: rgba(255, 255, 255, 0.6);
      font-size: 14px;
    }

    .footer-products-list a {
      color: #cbd5e1;
      text-decoration: none;
      transition: color 0.2s ease;
    }

    .footer-products-list a:hover {
      color: #ffffff;
    }

    .footer-contact-item {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      margin-bottom: 14px;
      color: #cbd5e1;
      font-size: 13.5px;
      line-height: 1.55;
    }

    .footer-contact-item svg {
      flex-shrink: 0;
      margin-top: 3px;
      color: #a7f3d0;
    }

    .footer-contact-item a {
      color: #cbd5e1;
      text-decoration: none;
      transition: color 0.2s ease;
    }

    .footer-contact-item a:hover {
      color: #ffffff;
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

    .footer-trust-micro-strip span {
      margin: 0 10px;
      white-space: nowrap;
    }

    .footer-bottom-exact {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 16px;
      font-size: 13px;
      color: #94a3b8;
    }

    .footer-bottom-left {
      line-height: 1.6;
    }

    .footer-bottom-left a.dev-link {
      color: #e27d60;
      text-decoration: none;
      font-weight: 600;
    }

    .footer-bottom-left a.dev-link:hover {
      text-decoration: underline;
    }

    .footer-legal-links {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 16px;
    }

    .footer-legal-links a {
      color: #94a3b8;
      text-decoration: none;
      transition: color 0.2s;
    }

    .footer-legal-links a:hover {
      color: #ffffff;
    }

    /* Floating WhatsApp Button */
    .floating-wa-btn-exact {
      position: fixed;
      bottom: 24px;
      left: 24px;
      width: 52px;
      height: 52px;
      border-radius: 50%;
      background: #25d366;
      color: #ffffff;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 16px rgba(37, 211, 102, 0.4);
      z-index: 999;
      text-decoration: none;
      transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .floating-wa-btn-exact:hover {
      transform: scale(1.1);
      box-shadow: 0 6px 20px rgba(37, 211, 102, 0.55);
    }

    .floating-scrolltop-btn-exact {
      position: fixed;
      bottom: 24px;
      right: 24px;
      width: 44px;
      height: 44px;
      border-radius: 50%;
      background: var(--brand-terracotta, #e27d60);
      color: #ffffff;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 14px rgba(226, 125, 96, 0.35);
      z-index: 990;
      text-decoration: none;
      border: none;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .floating-scrolltop-btn-exact:hover {
      transform: translateY(-3px);
      background: #d66c4e;
    }


    /* ================= PATIENT TESTIMONIALS & CLINICAL REVIEWS ================= */
    .pdp-reviews-section {
      background: #fafaf9;
      padding: 64px 0 72px 0;
      border-top: 1px solid var(--border-subtle, #e2e8f0);
    }

    .reviews-section-header {
      text-align: center;
      max-width: 760px;
      margin: 0 auto 36px auto;
    }

    .reviews-eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 11.5px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      color: #c06c52;
      background: #fdf2e9;
      padding: 4px 12px;
      border-radius: 20px;
      margin-bottom: 12px;
    }

    .reviews-section-header h2 {
      font-family: var(--font-heading);
      font-size: 32px;
      font-weight: 800;
      color: var(--brand-forest, #1b4d3e);
      margin: 0 0 10px 0;
      line-height: 1.25;
    }

    .reviews-section-header p {
      font-size: 15px;
      color: var(--text-muted, #64748b);
      line-height: 1.6;
      margin: 0;
    }

    /* Overall Rating Summary Card */
    .pdp-rating-summary-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 16px;
      padding: 32px;
      margin-bottom: 40px;
      box-shadow: 0 4px 20px rgba(27, 77, 62, 0.05);
      display: grid;
      grid-template-columns: 240px 1fr 1fr;
      gap: 36px;
      align-items: center;
    }

    @media (max-width: 991px) {
      .pdp-rating-summary-card {
        grid-template-columns: 1fr;
        gap: 24px;
        padding: 24px;
      }
    }

    .rating-score-box {
      text-align: center;
      border-right: 1px solid #f1f5f9;
      padding-right: 28px;
    }

    @media (max-width: 991px) {
      .rating-score-box {
        border-right: none;
        border-bottom: 1px solid #f1f5f9;
        padding-right: 0;
        padding-bottom: 24px;
      }
    }

    .score-large {
      font-size: 56px;
      font-weight: 800;
      line-height: 1;
      color: var(--brand-forest, #1b4d3e);
      font-family: var(--font-heading);
      margin-bottom: 6px;
    }

    .score-stars {
      color: #e27d60;
      font-size: 20px;
      letter-spacing: 3px;
      margin-bottom: 6px;
    }

    .score-count {
      font-size: 13px;
      font-weight: 600;
      color: #64748b;
      margin-bottom: 10px;
    }

    .score-recommend {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 12px;
      font-weight: 700;
      color: #1b4d3e;
      background: #e8f5e9;
      padding: 4px 10px;
      border-radius: 12px;
    }

    /* Rating Bars */
    .rating-bars-breakdown {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .rating-bar-row {
      display: flex;
      align-items: center;
      gap: 12px;
      font-size: 13px;
    }

    .bar-label {
      width: 54px;
      color: #475569;
      font-weight: 600;
    }

    .bar-track {
      flex: 1;
      height: 8px;
      background: #f1f5f9;
      border-radius: 4px;
      overflow: hidden;
    }

    .bar-fill {
      height: 100%;
      background: #1b4d3e;
      border-radius: 4px;
    }

    .bar-pct {
      width: 65px;
      text-align: right;
      color: #64748b;
      font-size: 12px;
      font-weight: 600;
    }

    /* Rating Highlights */
    .rating-highlights-box {
      border-left: 1px solid #f1f5f9;
      padding-left: 28px;
    }

    @media (max-width: 991px) {
      .rating-highlights-box {
        border-left: none;
        border-top: 1px solid #f1f5f9;
        padding-left: 0;
        padding-top: 20px;
      }
    }

    .rating-highlights-box h4 {
      font-size: 14px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.6px;
      color: #1b4d3e;
      margin: 0 0 12px 0;
    }

    .rating-highlights-box ul {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .rating-highlights-box li {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      font-size: 13px;
      line-height: 1.45;
      color: #475569;
    }

    .rating-highlights-box li svg {
      flex-shrink: 0;
      margin-top: 2px;
    }

    /* Reviews Grid */
    
    /* Reviews Auto-Scroll Carousel Slider */
    .reviews-slider-wrapper {
      position: relative;
      margin-bottom: 36px;
    }

    .reviews-slider-track-container {
      overflow-x: auto;
      scroll-behavior: smooth;
      scroll-snap-type: x mandatory;
      scrollbar-width: none;
      -ms-overflow-style: none;
      padding: 10px 4px 18px 4px;
    }

    .reviews-slider-track-container::-webkit-scrollbar {
      display: none;
    }

    .reviews-slider-track {
      display: flex;
      gap: 20px;
      transition: all 0.3s ease;
    }

    .reviews-slider-track .pdp-review-card {
      flex: 0 0 calc((100% - 40px) / 3);
      min-width: 0;
      scroll-snap-align: start;
      margin-bottom: 0;
    }

    @media (max-width: 1024px) {
      .reviews-slider-track .pdp-review-card {
        flex: 0 0 calc((100% - 20px) / 2);
      }
    }

    @media (max-width: 640px) {
      .reviews-slider-track .pdp-review-card {
        flex: 0 0 88%;
      }
    }

    .reviews-carousel-controls {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 16px;
      margin-top: 14px;
    }

    .rev-nav-btn {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: #ffffff;
      border: 1.5px solid #cbd5e1;
      color: #1b4d3e;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      box-shadow: 0 2px 8px rgba(0,0,0,0.06);
      transition: all 0.2s ease;
    }

    .rev-nav-btn:hover {
      background: #1b4d3e;
      color: #ffffff;
      border-color: #1b4d3e;
      transform: scale(1.06);
    }

    .rev-dots {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .rev-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: #cbd5e1;
      border: none;
      padding: 0;
      cursor: pointer;
      transition: all 0.25s ease;
    }

    .rev-dot.active {
      width: 22px;
      border-radius: 6px;
      background: #c06c52;
    }

    .pdp-reviews-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
      margin-bottom: 36px;
    }

    @media (max-width: 1080px) {
      .pdp-reviews-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 680px) {
      .pdp-reviews-grid {
        grid-template-columns: 1fr;
      }
    }

    .pdp-review-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 14px;
      padding: 24px;
      display: flex;
      flex-direction: column;
      box-shadow: 0 4px 14px rgba(0,0,0,0.03);
      transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }

    .pdp-review-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 10px 24px rgba(27, 77, 62, 0.08);
      border-color: #cbd5e1;
    }

    .pdp-review-top-meta {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      margin-bottom: 12px;
    }

    .pdp-review-stars {
      color: #e27d60;
      font-size: 15px;
      letter-spacing: 2px;
    }

    .pdp-review-condition-tag {
      font-size: 11px;
      font-weight: 700;
      background: #f1f5f9;
      color: #1b4d3e;
      padding: 3px 8px;
      border-radius: 6px;
      white-space: nowrap;
    }

    .pdp-review-headline {
      font-size: 15px;
      font-weight: 700;
      color: #1b4d3e;
      margin: 0 0 10px 0;
      line-height: 1.35;
      font-family: var(--font-heading);
    }

    .pdp-review-quote {
      font-size: 13.5px;
      line-height: 1.6;
      color: #4b5563;
      margin: 0 0 18px 0;
      flex-grow: 1;
    }

    .pdp-review-author-wrap {
      display: flex;
      align-items: center;
      gap: 12px;
      border-top: 1px solid #f1f5f9;
      padding-top: 14px;
      margin-top: auto;
    }

    .pdp-review-avatar {
      width: 38px;
      height: 38px;
      border-radius: 50%;
      background: #e8f0ec;
      color: #1b4d3e;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      font-size: 13px;
      flex-shrink: 0;
    }

    .pdp-review-author-details {
      flex: 1;
      font-size: 12.5px;
      line-height: 1.35;
    }

    .pdp-review-author-name {
      font-weight: 700;
      color: #111827;
      margin: 0 0 2px 0;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .pdp-review-verified-badge {
      color: #16a34a;
      font-weight: 700;
      font-size: 11px;
      background: #f0fdf4;
      padding: 1px 5px;
      border-radius: 4px;
      border: 1px solid #bbf7d0;
    }

    .pdp-review-author-meta {
      color: #6b7280;
      font-size: 11.5px;
    }

    .pdp-review-helpful-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-top: 12px;
      padding-top: 10px;
      border-top: 1px dashed #f1f5f9;
      font-size: 11.5px;
      color: #94a3b8;
    }

    .btn-helpful {
      background: transparent;
      border: 1px solid #e2e8f0;
      padding: 3px 8px;
      border-radius: 4px;
      font-size: 11.5px;
      color: #475569;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 4px;
      transition: all 0.2s;
    }

    .btn-helpful:hover {
      background: #f8fafc;
      border-color: #cbd5e1;
      color: #1b4d3e;
    }

  
    /* =========================================================
       COMPREHENSIVE MOBILE VIEW POLISH & RESPONSIVE FIXES
       ========================================================= */
    html, body {
      overflow-x: clip;
      max-width: 100%;
    }

    @media (max-width: 900px) {
      body {
        padding-bottom: 76px; /* Room for fixed bottom buy bar */
      }

      .pdp-hero-section {
        padding: 16px 0 28px 0;
      }

      .pdp-hero-grid {
        grid-template-columns: 1fr;
        gap: 22px;
      }

      .pdp-gallery-col {
        position: static;
        max-width: 100%;
      }

      .main-stage-img-wrap {
        max-height: 380px;
        margin: 0 auto;
      }

      .main-stage-img-wrap img {
        max-height: 380px;
        width: auto;
        max-width: 100%;
        margin: 0 auto;
      }

      .pdp-product-title {
        font-size: 24px;
        line-height: 1.25;
        margin-bottom: 10px;
      }

      .pdp-rating-strip {
        flex-wrap: wrap;
        gap: 6px;
        font-size: 13px;
        margin-bottom: 14px;
      }

      .pdp-price-box {
        margin-bottom: 14px;
      }

      .pdp-sale-price {
        font-size: 28px;
      }

      /* Horizontal Scrollable Tabs on Mobile */
      .tabs-nav-bar {
        display: flex;
        gap: 10px;
        border-bottom: 2px solid #e2e8f0;
        margin-bottom: 22px;
        overflow-x: auto;
        white-space: nowrap;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        padding-bottom: 4px;
      }

      .tabs-nav-bar::-webkit-scrollbar {
        display: none;
      }

      .tab-nav-btn {
        padding: 10px 14px;
        font-size: 13.5px;
        flex-shrink: 0;
        white-space: nowrap;
      }

      /* Partner Cards on Mobile */
      .partner-priority-grid {
        grid-template-columns: 1fr;
        gap: 8px;
      }

      .btn-partner-buy {
        flex-direction: row;
        justify-content: space-between;
        padding: 10px 16px;
        min-height: 50px;
      }

      .partner-buy-top {
        justify-content: flex-start;
        width: auto;
      }

      .partner-delivery-note {
        text-align: right;
      }

      /* Sticky Mobile Buy Bar */
      .mobile-sticky-buy-bar {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        width: 100%;
        max-width: 100vw;
        box-sizing: border-box;
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        z-index: 999;
        box-shadow: 0 -4px 16px rgba(0,0,0,0.08);
      }

      .sticky-price-group {
        flex-shrink: 0;
      }

      .sticky-price {
        font-size: 18px;
        font-weight: 800;
        color: var(--brand-forest, #1b4d3e);
        line-height: 1.1;
      }

      .sticky-actions-row {
        display: flex;
        align-items: center;
        gap: 6px;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        max-width: calc(100% - 75px);
        padding: 2px 0;
      }

      .sticky-actions-row::-webkit-scrollbar {
        display: none;
      }

      .btn-sticky-cart {
        background: var(--brand-terracotta, #c06c52);
        color: #ffffff;
        border: none;
        padding: 10px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
        flex-shrink: 0;
        box-shadow: 0 2px 8px rgba(192, 108, 82, 0.25);
      }

      .btn-sticky-partner {
        padding: 9px 10px;
        font-size: 11.5px;
        border-radius: 8px;
        white-space: nowrap;
        flex-shrink: 0;
      }

      /* Floating Elements Repositioned to Clear Sticky Bar */
      .floating-wa-btn-exact {
        bottom: 84px !important;
        left: 16px !important;
        width: 46px !important;
        height: 46px !important;
        z-index: 990 !important;
      }

      .scroll-top-btn {
        bottom: 84px !important;
        right: 16px !important;
        width: 44px !important;
        height: 44px !important;
        z-index: 990 !important;
      }

      /* Clinical Badge Mobile Adjustments */
      .pdp-founder-mini-badge {
        padding: 14px 14px !important;
        margin: 18px 0 !important;
      }

      .pdp-founder-mini-badge img {
        width: 50px !important;
        height: 50px !important;
      }

      .pdp-founder-mini-badge h4 {
        font-size: 14px !important;
      }

      .pdp-founder-mini-badge p {
        font-size: 12.5px !important;
        line-height: 1.5 !important;
      }
    }

    @media (max-width: 480px) {

      .bundle-options-grid {
        gap: 6px !important;
      }

      .bundle-option {
        padding: 10px 4px !important;
        border-radius: 8px !important;
      }

      .bundle-qty {
        font-size: 11.5px !important;
      }

      .bundle-price {
        font-size: 14.5px !important;
      }

      .bundle-save {
        font-size: 10px !important;
      }

      .hh-container {
        padding: 0 14px;
      }

      .pdp-direct-actions {
        flex-direction: row;
        gap: 8px;
      }

      .qty-btn {
        width: 32px;
        height: 44px;
      }

      .qty-input {
        width: 36px;
      }

      .btn-add-pdp-cart {
        font-size: 13.5px;
        padding: 12px 10px;
      }

      .btn-pdp-buynow {
        padding: 13px 10px;
        font-size: 13.5px;
      }

      .pdp-trust-grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 8px !important;
      }

      .pdp-trust-item {
        padding: 10px 6px !important;
      }

      .pdp-trust-item span {
        font-size: 11px !important;
      }

      .reviews-section-header h2 {
        font-size: 22px !important;
      }

      .pdp-rating-summary-card {
        padding: 18px 12px !important;
      }

      .score-large {
        font-size: 42px !important;
      }
    }

    /* Mobile Navigation Drawer Styles */
    .mobile-nav-drawer-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.5);
      backdrop-filter: blur(4px);
      z-index: 10000;
      display: none;
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .mobile-nav-drawer-overlay.active {
      display: block;
      opacity: 1;
    }

    .mobile-nav-drawer {
      position: fixed;
      top: 0;
      left: 0;
      width: 290px;
      max-width: 85vw;
      height: 100%;
      background: #ffffff;
      z-index: 10001;
      box-shadow: 4px 0 24px rgba(0, 0, 0, 0.15);
      display: flex;
      flex-direction: column;
      transform: translateX(-100%);
      transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .mobile-nav-drawer.active {
      transform: translateX(0);
    }

    .mobile-nav-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 18px 20px;
      border-bottom: 1px solid #e2e8f0;
      background: #fafaf9;
    }

    .mobile-nav-close {
      background: none;
      border: none;
      font-size: 28px;
      color: #334155;
      cursor: pointer;
      line-height: 1;
      padding: 0 4px;
    }

    .mobile-nav-links {
      display: flex;
      flex-direction: column;
      padding: 16px 0;
      flex-grow: 1;
      overflow-y: auto;
    }

    .mobile-nav-item {
      padding: 14px 24px;
      font-size: 15px;
      font-weight: 600;
      color: #1e293b;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 10px;
      border-bottom: 1px solid #f1f5f9;
      transition: background 0.2s, color 0.2s;
    }

    .mobile-nav-item:hover, .mobile-nav-item.active {
      background: #f0fdf4;
      color: var(--brand-forest, #1b4d3e);
    }

    .mobile-nav-footer {
      padding: 18px 20px;
      border-top: 1px solid #e2e8f0;
      background: #f8fafc;
    }

    .mobile-nav-wa-btn {
      display: block;
      background: #25d366;
      color: #ffffff;
      text-align: center;
      padding: 11px 16px;
      border-radius: 8px;
      font-size: 13.5px;
      font-weight: 700;
      text-decoration: none;
    }

  
    /* Related Other Products Section */
    .pdp-related-products-section {
      background: #fbfbfb;
      padding: 64px 0 72px 0;
      border-top: 1px solid var(--border-subtle, #e2e8f0);
    }

    .related-section-header {
      text-align: center;
      max-width: 680px;
      margin: 0 auto 36px auto;
    }

    .related-eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 11.5px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      color: #c06c52;
      background: #fdf2e9;
      padding: 4px 12px;
      border-radius: 20px;
      margin-bottom: 12px;
    }

    .related-section-header h2 {
      font-family: var(--font-heading);
      font-size: 30px;
      font-weight: 800;
      color: var(--brand-forest, #1b4d3e);
      margin: 0 0 10px 0;
      line-height: 1.25;
    }

    .related-section-header p {
      font-size: 15px;
      color: var(--text-muted, #64748b);
      line-height: 1.6;
      margin: 0;
    }

    .related-products-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 22px;
      margin-bottom: 36px;
    }

    @media (max-width: 1080px) {
      .related-products-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
      }
    }

    @media (max-width: 600px) {
      .related-products-grid {
        display: flex;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        scrollbar-width: none;
        -webkit-overflow-scrolling: touch;
        gap: 14px;
        padding-bottom: 8px;
      }

      .related-products-grid::-webkit-scrollbar {
        display: none;
      }

      .related-product-card {
        flex: 0 0 82%;
        scroll-snap-align: start;
      }
    }

    .related-product-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 14px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      box-shadow: 0 3px 12px rgba(0,0,0,0.03);
      transition: all 0.25s ease;
      position: relative;
    }

    .related-product-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 10px 24px rgba(27, 77, 62, 0.08);
      border-color: #cbd5e1;
    }

    .related-card-media {
      background: #ffffff;
      padding: 16px;
      height: 190px;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      border-bottom: 1px solid #f1f5f9;
    }

    .related-card-media a {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 100%;
      height: 100%;
    }

    .related-card-media img {
      max-width: 100%;
      max-height: 160px;
      width: auto;
      height: auto;
      object-fit: contain;
      transition: transform 0.3s ease;
    }

    .related-product-card:hover .related-card-media img {
      transform: scale(1.06);
    }

    .related-card-body {
      padding: 18px;
      display: flex;
      flex-direction: column;
      flex-grow: 1;
    }

    .related-card-category {
      font-size: 11px;
      font-weight: 700;
      color: #c06c52;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 4px;
    }

    .related-card-title {
      font-family: var(--font-heading);
      font-size: 16px;
      font-weight: 800;
      color: #1b4d3e;
      margin: 0 0 6px 0;
      line-height: 1.35;
    }

    .related-card-title a {
      color: inherit;
      text-decoration: none;
      transition: color 0.2s ease;
    }

    .related-card-title a:hover {
      color: #c06c52;
    }

    .related-card-tagline {
      font-size: 12.5px;
      color: #4b5563;
      line-height: 1.5;
      margin: 0 0 14px 0;
      flex-grow: 1;
    }

    .related-card-price-row {
      display: flex;
      align-items: baseline;
      justify-content: space-between;
      gap: 6px;
      margin-bottom: 14px;
      border-top: 1px dashed #e2e8f0;
      padding-top: 10px;
    }

    .related-card-price {
      font-size: 18px;
      font-weight: 800;
      color: #1b4d3e;
    }

    .related-card-size {
      font-size: 11.5px;
      color: #64748b;
      font-weight: 600;
    }

    .related-card-actions {
      display: grid;
      grid-template-columns: 1fr;
      gap: 8px;
    }

    .btn-related-view {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      background: var(--brand-forest, #1b4d3e);
      color: #ffffff;
      padding: 10px 14px;
      border-radius: 8px;
      font-size: 13.5px;
      font-weight: 700;
      text-decoration: none;
      transition: all 0.2s ease;
    }

    .btn-related-view:hover {
      background: #14392e;
      transform: translateY(-1px);
    }

    .related-browse-all {
      text-align: center;
      margin-top: 24px;
    }

    .btn-browse-all-remedies {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: #ffffff;
      border: 1.5px solid #1b4d3e;
      color: #1b4d3e;
      padding: 12px 24px;
      border-radius: 30px;
      font-size: 14px;
      font-weight: 800;
      text-decoration: none;
      transition: all 0.2s ease;
      box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }

    .btn-browse-all-remedies:hover {
      background: #1b4d3e;
      color: #ffffff;
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(27,77,62,0.15);
    }

  
    /* Fixed Responsive Header & Mobile Nav Drawer */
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
      transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
      line-height: 1.2 !important;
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
    .header__mobile-toggle {
      display: none !important;
      background: none;
      border: none;
      color: #23201d;
      cursor: pointer;
      padding: 6px;
    }
    @media (max-width: 768px) {
      .header__nav-desktop {
        display: none !important;
      }
      .header__mobile-toggle {
        display: flex !important;
        align-items: center;
        justify-content: center;
      }
    }

    /* Mobile Nav Drawer Overlay & Container */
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


    /* ================= PDP DEDICATED FAQ & CTA SECTIONS ================= */
    .pdp-faq-section {
      background: #fdfaf6;
      padding: 64px 0;
      border-top: 1px solid #ede8e1;
    }
    .pdp-faq-header {
      text-align: center;
      max-width: 680px;
      margin: 0 auto 38px auto;
    }
    .pdp-faq-eyebrow {
      display: inline-block;
      font-size: 11.5px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: var(--brand-terracotta, #c06c52);
      background: #fdf2ee;
      padding: 4px 12px;
      border-radius: 20px;
      margin-bottom: 10px;
    }
    .pdp-faq-header h2 {
      font-family: var(--font-heading, 'Playfair Display', Georgia, serif);
      font-size: clamp(24px, 3vw, 32px);
      color: var(--brand-forest, #1b4d3e);
      margin: 0 0 10px 0;
      font-weight: 700;
    }
    .pdp-faq-header p {
      font-size: 14.5px;
      color: #64748b;
      margin: 0;
      line-height: 1.6;
    }
    .pdp-faq-list {
      max-width: 860px;
      margin: 0 auto;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    .pdp-faq-item {
      background: #ffffff;
      border: 1px solid #e8e2d9;
      border-radius: 14px;
      overflow: hidden;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .pdp-faq-item.open {
      border-color: var(--brand-forest, #1b4d3e);
      box-shadow: 0 6px 20px rgba(27, 77, 62, 0.06);
    }
    .pdp-faq-question {
      width: 100%;
      background: none;
      border: none;
      padding: 18px 22px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      text-align: left;
      cursor: pointer;
      font-family: var(--font-body, 'Manrope', sans-serif);
      font-size: 15.5px;
      font-weight: 700;
      color: var(--brand-forest, #1b4d3e);
    }
    .pdp-faq-icon {
      flex-shrink: 0;
      width: 26px;
      height: 26px;
      border-radius: 50%;
      background: #f1ede7;
      color: var(--brand-forest, #1b4d3e);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      font-weight: 700;
      transition: transform 0.25s ease, background 0.25s ease, color 0.25s ease;
    }
    .pdp-faq-item.open .pdp-faq-icon {
      background: var(--brand-forest, #1b4d3e);
      color: #ffffff;
      transform: rotate(45deg);
    }
    .pdp-faq-answer {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease, padding 0.3s ease;
      padding: 0 22px;
    }
    .pdp-faq-item.open .pdp-faq-answer {
      max-height: 320px;
      padding: 0 22px 18px 22px;
    }
    .pdp-faq-answer p {
      margin: 0;
      font-size: 14px;
      color: #475569;
      line-height: 1.65;
    }

    /* Strategic PDP CTA Section */
    .pdp-cta-section {
      background: #faf8f5;
      padding: 20px 0 68px 0;
    }
    .pdp-cta-banner {
      background: linear-gradient(135deg, #1b4d3e 0%, #0f3329 100%);
      border-radius: 22px;
      padding: 48px 40px;
      text-align: center;
      color: #ffffff;
      position: relative;
      overflow: hidden;
      box-shadow: 0 18px 44px rgba(15, 51, 41, 0.22);
    }
    .pdp-cta-eyebrow {
      display: inline-block;
      background: rgba(255, 255, 255, 0.14);
      border: 1px solid rgba(255, 255, 255, 0.24);
      color: #fed7aa;
      font-size: 11.5px;
      font-weight: 800;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      padding: 5px 14px;
      border-radius: 9999px;
      margin-bottom: 14px;
    }
    .pdp-cta-banner h2 {
      font-family: var(--font-heading, 'Playfair Display', Georgia, serif);
      font-size: clamp(26px, 3.4vw, 36px);
      font-weight: 700;
      color: #ffffff !important;
      margin: 0 0 12px 0;
      line-height: 1.25;
    }
    .pdp-cta-banner p {
      max-width: 640px;
      margin: 0 auto 26px auto;
      font-size: 15.5px;
      color: #e2e8f0;
      line-height: 1.65;
    }
    .pdp-cta-actions {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 14px;
      flex-wrap: wrap;
      margin-bottom: 22px;
    }
    .btn-pdp-cta-primary {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 13px 28px;
      border-radius: 9999px;
      background: var(--brand-terracotta, #c06c52);
      color: #ffffff;
      font-size: 14.5px;
      font-weight: 700;
      text-decoration: none;
      border: none;
      cursor: pointer;
      box-shadow: 0 6px 20px rgba(192, 108, 82, 0.35);
      transition: transform 0.2s ease, background 0.2s ease;
    }
    .btn-pdp-cta-primary:hover {
      background: #a8563d;
      transform: translateY(-2px);
      color: #ffffff;
    }
    .btn-pdp-cta-secondary {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 12px 26px;
      border-radius: 9999px;
      background: rgba(255, 255, 255, 0.1);
      border: 1.5px solid rgba(255, 255, 255, 0.4);
      color: #ffffff;
      font-size: 14.5px;
      font-weight: 700;
      text-decoration: none;
      transition: background 0.2s ease, transform 0.2s ease;
    }
    .btn-pdp-cta-secondary:hover {
      background: rgba(255, 255, 255, 0.2);
      transform: translateY(-2px);
      color: #ffffff;
    }
    .pdp-cta-trust-row {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 20px;
      flex-wrap: wrap;
      font-size: 12.5px;
      font-weight: 600;
      color: #cbd5e1;
    }
    @media (max-width: 640px) {
      .pdp-cta-banner {
        padding: 34px 20px;
      }
      .pdp-faq-question {
        padding: 15px 16px;
        font-size: 14.5px;
      }
      .pdp-faq-item.open .pdp-faq-answer {
        padding: 0 16px 16px 16px;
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
      left: -15% !important;
      top: auto !important;
      bottom: -175% !important;
      width: 130% !important;
      height: 210% !important;
      border-radius: 42% 45% 0 0 !important;
      z-index: -1 !important;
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
        <a href="our-products.php" class="nav-link-custom active">Products</a>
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
      <a href="our-products.php" class="mobile-nav-item active">🌿 Our Herbal Products</a>
      <a href="our-story.php" class="mobile-nav-item">🩺 Our Story (Dr. Masthan)</a>
      <a href="knowledge-hub.php" class="mobile-nav-item">📖 Knowledge Hub</a>
      <a href="orders.php" class="mobile-nav-item">📦 My Orders</a>
      <a href="contact-us.php" class="mobile-nav-item">📞 Contact Us</a>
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
      <a href="our-products.php" class="mobile-nav-item active">🌿 Our Herbal Products</a>
      <a href="orders.php" class="mobile-nav-item">📦 My Orders</a>
      <a href="our-story.php" class="mobile-nav-item">🩺 Our Story (Dr. Masthan)</a>
      <a href="knowledge-hub.php" class="mobile-nav-item">📖 Knowledge Hub</a>
      <a href="contact-us.php" class="mobile-nav-item">📞 Contact Us</a>
    </nav>
  </aside>



    <!-- Breadcrumbs with Return to Catalog -->
  <div class="hh-container">
    <div class="pdp-breadcrumbs" style="display:flex; align-items:center; flex-wrap:wrap; padding:16px 0;">
      <a href="our-products.php" class="pdp-back-pill">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
        <span>All Products</span>
      </a>
      <div style="display:flex; align-items:center; gap:6px;">
        <a href="index.php">Home</a> &rsaquo;
        <a href="our-products.php">Herbal Products</a> &rsaquo;
        <span class="curr">Dr. MAYA Pain Relief Oil</span>
      </div>
    </div>
  </div>

  <!-- Main PDP Hero Section -->
  <section class="pdp-hero-section">
    <div class="hh-container">
      <div class="pdp-hero-grid">
        
        <!-- Left: Gallery Column -->
        <div class="pdp-gallery-col">
          <div class="main-stage-img-wrap">
            <img id="mainPdpImage" src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-1.webp" alt="Dr. MAYA Pain Relief Oil">
          </div>

          <div class="thumbs-row" style="display:flex; gap:10px; margin-top:16px; overflow-x:auto; padding-bottom:8px; scroll-behavior:smooth;">
            <button type="button" class="thumb-btn active" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-1.webp', this)" title="Dr. MAYA Pain Relief Oil - Bottle & Carton Packaging" style="width:72px; height:72px; min-width:72px; padding:3px; border-radius:8px; border:1.5px solid var(--brand-terracotta, #c86d51); background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.2s;"><img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-1.webp" alt="Dr. MAYA Pain Relief Oil - Bottle & Carton Packaging" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
            <button type="button" class="thumb-btn " onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-2.webp', this)" title="Dr. MAYA - 100% Herbal Purity & Cold Pressed Extracts" style="width:72px; height:72px; min-width:72px; padding:3px; border-radius:8px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.2s;"><img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-2.webp" alt="Dr. MAYA - 100% Herbal Purity & Cold Pressed Extracts" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
            <button type="button" class="thumb-btn " onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-3.webp', this)" title="Dr. MAYA - Fast Deep Penetration Formula" style="width:72px; height:72px; min-width:72px; padding:3px; border-radius:8px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.2s;"><img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-3.webp" alt="Dr. MAYA - Fast Deep Penetration Formula" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
            <button type="button" class="thumb-btn " onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-4.webp', this)" title="Dr. MAYA - Chronic Arthritis Knee & Joint Care" style="width:72px; height:72px; min-width:72px; padding:3px; border-radius:8px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.2s;"><img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-4.webp" alt="Dr. MAYA - Chronic Arthritis Knee & Joint Care" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
            <button type="button" class="thumb-btn " onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-5.webp', this)" title="Dr. MAYA - 2 to 3 Minute Gentle Massage Technique" style="width:72px; height:72px; min-width:72px; padding:3px; border-radius:8px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.2s;"><img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-5.webp" alt="Dr. MAYA - 2 to 3 Minute Gentle Massage Technique" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
            <button type="button" class="thumb-btn " onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-6.webp', this)" title="Dr. MAYA - Classical Ayurvedic Pharmacopeia Standard" style="width:72px; height:72px; min-width:72px; padding:3px; border-radius:8px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.2s;"><img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-6.webp" alt="Dr. MAYA - Classical Ayurvedic Pharmacopeia Standard" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
            <button type="button" class="thumb-btn " onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-7.webp', this)" title="Dr. MAYA - Directions for Daily Usage & Application" style="width:72px; height:72px; min-width:72px; padding:3px; border-radius:8px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.2s;"><img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-7.webp" alt="Dr. MAYA - Directions for Daily Usage & Application" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
            <button type="button" class="thumb-btn " onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-8.webp', this)" title="Dr. MAYA - Pure Sesame Taila Decoction Base" style="width:72px; height:72px; min-width:72px; padding:3px; border-radius:8px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.2s;"><img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-8.webp" alt="Dr. MAYA - Pure Sesame Taila Decoction Base" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
            <button type="button" class="thumb-btn " onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-9.webp', this)" title="Dr. MAYA - Laboratory Batch Tested Quality" style="width:72px; height:72px; min-width:72px; padding:3px; border-radius:8px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.2s;"><img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-9.webp" alt="Dr. MAYA - Laboratory Batch Tested Quality" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
            <button type="button" class="thumb-btn " onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-10.webp', this)" title="Dr. MAYA - Legacy Herbal Heritage by Dr. Masthan" style="width:72px; height:72px; min-width:72px; padding:3px; border-radius:8px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.2s;"><img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-10.webp" alt="Dr. MAYA - Legacy Herbal Heritage by Dr. Masthan" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
            <button type="button" class="thumb-btn " onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-11.webp', this)" title="Dr. MAYA - Non-Sticky Warm Soothing Sensation" style="width:72px; height:72px; min-width:72px; padding:3px; border-radius:8px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.2s;"><img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-11.webp" alt="Dr. MAYA - Non-Sticky Warm Soothing Sensation" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
            <button type="button" class="thumb-btn " onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-12.webp', this)" title="Dr. MAYA - Backache, Shoulder Stiffness & Sciatica Relief" style="width:72px; height:72px; min-width:72px; padding:3px; border-radius:8px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.2s;"><img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-12.webp" alt="Dr. MAYA - Backache, Shoulder Stiffness & Sciatica Relief" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
            <button type="button" class="thumb-btn " onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-13.webp', this)" title="Dr. MAYA - GMP Certified Manufacturing Standard" style="width:72px; height:72px; min-width:72px; padding:3px; border-radius:8px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.2s;"><img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-13.webp" alt="Dr. MAYA - GMP Certified Manufacturing Standard" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
            <button type="button" class="thumb-btn " onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-14.webp', this)" title="Dr. MAYA - Complete Joint Care Solution" style="width:72px; height:72px; min-width:72px; padding:3px; border-radius:8px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.2s;"><img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-14.webp" alt="Dr. MAYA - Complete Joint Care Solution" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
          </div>
        </div>

        <!-- Right: Details & Buy Box Column -->
        <div class="pdp-details-col">
          <span class="pdp-eyebrow-tag">Joint & Muscle Care</span>
          <h1 class="pdp-product-title">Dr. MAYA Pain Relief Oil</h1>

                    <div class="pdp-rating-strip">
            <div class="pdp-rating-stars" style="color: #e27d60; font-size: 16px;">★★★★★</div>
            <span class="pdp-rating-val" style="margin-left: 6px; font-weight: 700;">4.9</span>
            <a href="#pdp-reviews-section" style="margin-left: 8px; font-size: 13px; color: #1b4d3e; text-decoration: underline; font-weight: 600;">(Verified Patient Reviews)</a>
            <span class="pdp-stock-status" style="margin-left: auto;">In Stock</span>
          </div>

          <div class="pdp-price-box">
            <span class="pdp-sale-price">₹599</span>
            <span class="pdp-tax-note"><strong>🚚 Free Delivery Included</strong> (Orders ₹500+)</span>
          </div>

          <p class="pdp-short-desc">
            Fast-penetrating Ayurvedic oil for chronic arthritis knee aches, joint stiffness, backache, neck rigidity & athletic muscle soreness.
          </p>

          <!-- Key Indications Badges -->
          <div class="pdp-indication-highlights" style="display:flex; flex-wrap:wrap; gap:8px; margin: 12px 0 16px 0;">
            <span style="display:inline-flex; align-items:center; gap:5px; background:#f0fdf4; color:#1b4d3e; border:1px solid #bbf7d0; padding:4px 10px; border-radius:20px; font-size:12px; font-weight:700;">
              🦵 Joint &amp; Knee Pain
            </span>
            <span style="display:inline-flex; align-items:center; gap:5px; background:#eff6ff; color:#1e40af; border:1px solid #bfdbfe; padding:4px 10px; border-radius:20px; font-size:12px; font-weight:700;">
              🦴 Arthritis &amp; Morning Stiffness
            </span>
            <span style="display:inline-flex; align-items:center; gap:5px; background:#fef3c7; color:#92400e; border:1px solid #fde68a; padding:4px 10px; border-radius:20px; font-size:12px; font-weight:700;">
              ⚡ Backache &amp; Sciatica Cramps
            </span>
          </div>

          <!-- Select Size & Quantity Bundle Box -->
          <div class="bundle-select-box">
            <div class="bundle-title">SELECT SIZE &amp; QUANTITY (SAVE MORE):</div>
            <div class="bundle-options-grid">
              <div class="bundle-option active" onclick="selectBundle(1, 599, this)">
                <div class="bundle-qty">1 Bottle (100ml)</div>
                <div class="bundle-price">₹599</div>
                <div class="bundle-save">Standard Pack</div>
              </div>
              <div class="bundle-option" onclick="selectBundle(2, 1018, this)">
                <div class="bundle-qty">Pack of 2</div>
                <div class="bundle-price">₹1018</div>
                <div class="bundle-save">Save Extra 15%</div>
              </div>
              <div class="bundle-option" onclick="selectBundle(3, 1438, this)">
                <div class="bundle-qty">Pack of 3</div>
                <div class="bundle-price">₹1438</div>
                <div class="bundle-save">Save Extra 20%</div>
              </div>
            </div>
          </div>
          <!-- Priority "Buy on" Retail Partners (Top Priority) -->
          <div class="pdp-partner-priority-box">
            <div class="partner-priority-header">
              <span class="partner-priority-title">Buy on Trusted Stores &amp; Online:</span>
              <span class="partner-priority-badge">📍 Hyderabad Stores &amp; Pan-India</span>
            </div>
            <div class="partner-priority-grid">
              <!-- Buy on Amazon -->
              <a href="https://www.amazon.in/dp/B0HMWXMLBF" target="_blank" rel="noopener" class="btn-partner-buy amazon" title="Buy on Amazon India">
                <div class="partner-buy-top">
                  <span class="buy-on-label">Buy on</span>
                  <img src="Amazon_logo.svg" alt="Amazon India" class="partner-buy-logo amazon-logo">
                </div>
                <div class="partner-delivery-note">Pan-India Fast Delivery</div>
              </a>

              <!-- Buy on MedPlus -->
              <a href="https://www.medplusmart.com/" target="_blank" rel="noopener" class="btn-partner-buy medplus" title="Buy on MedPlus Mart">
                <div class="partner-buy-top">
                  <span class="buy-on-label">Buy on</span>
                  <img src="medplus_logo.jpg" alt="MedPlus Mart" class="partner-buy-logo medplus-logo">
                </div>
                <div class="partner-delivery-note">Hyderabad Outlets &amp; Online</div>
              </a>

              <!-- Buy on Apollo -->
              <a href="https://www.apollopharmacy.in/" target="_blank" rel="noopener" class="btn-partner-buy apollo" title="Buy on Apollo Pharmacy">
                <div class="partner-buy-top">
                  <span class="buy-on-label">Buy on</span>
                  <img src="apollo_pharmacy_logo.png" alt="Apollo Pharmacy" class="partner-buy-logo apollo-logo">
                  <span class="apollo-name-tag">Apollo</span>
                </div>
                <div class="partner-delivery-note">2-Hr Express / Stores</div>
              </a>
            </div>

            <!-- Direct AYUSH Order Section (Secondary to Retail Partners) -->
            <div class="pdp-direct-order-wrap">
              <div class="direct-order-subhead">
                <span class="direct-order-title">Or Order Direct from AYUSH Dispensary:</span>
                <span class="direct-order-badge">Fresh Batch • Direct Dispatch</span>
              </div>
              
              <div class="pdp-direct-actions">
                <div class="qty-picker">
                  <button type="button" class="qty-btn" onclick="adjustQty(-1)">&minus;</button>
                  <input type="text" class="qty-input" id="pdpQtyInput" value="1" readonly>
                  <button type="button" class="qty-btn" onclick="adjustQty(1)">&plus;</button>
                </div>
                <button type="button" class="btn-add-pdp-cart" onclick="addPdpToCart()">
                  <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                  Add to Basket (Direct ₹<span id="btnPriceDisplay">599</span>)
                </button>
              </div>

              <a href="checkout.php" class="btn-pdp-buynow-direct">
                <span>⚡ Direct Online Checkout (Cash on Delivery / UPI Available)</span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </a>
            </div>
          </div>

          <!-- Doctor / Founder Clinical Authority Card -->
          <div class="pdp-founder-mini-badge" style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:14px 18px; margin:18px 0; box-shadow:0 3px 12px rgba(27,77,62,0.05); text-align:left;">
            <div style="display:flex; align-items:center; gap:14px;">
              <div style="flex-shrink:0; text-align:center;">
                <img src="doctor-headshot.png" alt="Dr. B. Masthan Yadav - Ayurvedic Physician &amp; Formulator" style="width:52px; height:52px; border-radius:50%; object-fit:cover; border:2px solid #1b4d3e; box-shadow:0 2px 8px rgba(0,0,0,0.1); display:block; margin:0 auto;">
                <span style="display:inline-block; font-size:9.5px; font-weight:800; color:#1b4d3e; background:#e8f5e9; padding:1px 5px; border-radius:4px; margin-top:4px; text-transform:uppercase; letter-spacing:0.3px;">Verified</span>
              </div>
              <div style="flex:1;">
                <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:4px; margin-bottom:3px;">
                  <span style="font-size:10.5px; font-weight:800; text-transform:uppercase; letter-spacing:0.7px; color:#c06c52;">The Clinical Mind Behind The Formula</span>
                  <span style="font-size:11px; font-weight:700; color:#1b4d3e; background:#f0fdf4; padding:1px 7px; border-radius:10px; border:1px solid #bbf7d0;">23+ Yrs Practice</span>
                </div>
                <h4 style="font-size:14.5px; font-weight:700; color:#1b4d3e; margin:0 0 4px 0; font-family:var(--font-heading);">
                  Dr. B. Masthan Yadav <span style="font-size:12px; font-weight:500; color:#6b7280;">(Senior Ayurvedic Physician)</span>
                </h4>
                <p style="margin:0 0 6px 0; font-size:12.5px; color:#4a453e; line-height:1.45;">
                  Crafted via authentic <em>Taila Pakavidhi</em> with zero mineral oils to deeply penetrate joints and relieve chronic arthritis and stiffness at the root.
                </p>
                <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:6px; border-top:1px dashed #e2e8f0; padding-top:6px; margin-top:4px;">
                  <span style="font-size:11.5px; color:#1b4d3e; font-weight:600;">🌿 100% Active Botanicals • 0% Liquid Paraffin</span>
                  <a href="our-story.php" target="_blank" rel="noopener" style="font-size:12px; color:#c06c52; font-weight:700; text-decoration:none; display:inline-flex; align-items:center; gap:3px;">
                    <span>Read Our Story</span>
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                  </a>
                </div>
              </div>
            </div>
          </div>

                    <!-- Trust Badges (Animated) -->
          <div class="pdp-trust-grid">
            <div class="pdp-trust-item">
              <div class="trust-anim-icon-wrap anim-shield">
                <svg class="trust-svg-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path class="anim-shield-body" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                  <path class="anim-shield-check" d="m9 12 2 2 4-4"/>
                </svg>
              </div>
              <span>AYUSH Certified Formulation</span>
            </div>

            <div class="pdp-trust-item">
              <div class="trust-anim-icon-wrap anim-smile">
                <svg class="trust-svg-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="12" cy="12" r="10"/>
                  <path class="anim-smile-mouth" d="M8 14s1.5 2 4 2 4-2 4-2"/>
                  <line class="anim-eye-l" x1="9" y1="9" x2="9.01" y2="9"/>
                  <line class="anim-eye-r" x1="15" y1="9" x2="15.01" y2="9"/>
                </svg>
              </div>
              <span>Non-Habit &amp; Chemical Free</span>
            </div>

            <div class="pdp-trust-item">
              <div class="trust-anim-icon-wrap anim-truck">
                <svg class="trust-svg-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <g class="anim-truck-cab">
                    <rect x="1" y="3" width="15" height="13"/>
                    <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/>
                  </g>
                  <circle class="anim-wheel" cx="5.5" cy="18.5" r="2.5"/>
                  <circle class="anim-wheel" cx="18.5" cy="18.5" r="2.5"/>
                  <line class="anim-speedline line-1" x1="-3" y1="7" x2="0" y2="7"/>
                  <line class="anim-speedline line-2" x1="-4" y1="11" x2="-1" y2="11"/>
                </svg>
              </div>
              <span>Dispatched Within 24 Hours</span>
            </div>

            <div class="pdp-trust-item">
              <div class="trust-anim-icon-wrap anim-fresh">
                <svg class="trust-svg-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path class="anim-fresh-ring" d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                  <polyline class="anim-fresh-check" points="22 4 12 14.01 9 11.01"/>
                </svg>
              </div>
              <span>Direct Factory Freshness</span>
            </div>
          </div>

        </div>

      </div>
    </div>
  </section>

  <!-- Detailed Tabbed Information -->
  <section class="pdp-info-tabs-section">
    <div class="hh-container">
      <div class="tabs-nav-bar">
        <button type="button" class="tab-nav-btn active" onclick="switchPdpTab('benefits', this)">Benefits &amp; Indications</button>
        <button type="button" class="tab-nav-btn" onclick="switchPdpTab('uses', this)">Uses</button>
        <button type="button" class="tab-nav-btn" onclick="switchPdpTab('ingredients', this)">Ingredients &amp; Science</button>
        <button type="button" class="tab-nav-btn" onclick="switchPdpTab('howtouse', this)">How to Use</button>
        <button type="button" class="tab-nav-btn" onclick="switchPdpTab('gallery', this)">📸 Authentic Gallery (14)</button>
        <button type="button" class="tab-nav-btn" onclick="switchPdpTab('faqs', this)">Doctor FAQs</button>
      </div>

      <!-- Tab 1: Benefits -->
      <div class="tab-content-panel active" id="tab-benefits">
        <h3>Clinical Indications &amp; Healing Action</h3>
        <p>Dr. MAYA Pain Relief Oil is a classical proprietary Ayurvedic medicine formulated to provide deep soothing penetrative warmth for chronic and acute musculoskeletal discomfort. Its non-greasy micro-emulsion absorbs within 60 seconds without staining clothing.</p>
        <div style="background: #f8fafc; border-left: 4px solid var(--brand-forest); padding: 18px 24px; border-radius: var(--radius-md); margin-top: 20px;">
          <h4 style="font-size: 16px; font-weight: 800; color: var(--brand-forest); margin-bottom: 6px;">Key Therapeutic Indications:</h4>
          <p style="margin: 0; font-size: 14.5px;">Osteoarthritis joint stiffness, Cervical spondylosis neck strain, Lower back ache (Kati shoola), Frozen shoulder, Post-workout muscle fatigue.</p>
        </div>
      </div>

      <!-- Tab: Uses -->
      <div class="tab-content-panel" id="tab-uses">
        <h3 style="font-family: var(--font-heading, 'Playfair Display', serif); font-size: 24px; color: var(--brand-forest, #1b4d3e); margin-bottom: 8px;">Recommended Uses &amp; Daily Applications</h3>
        <p style="font-size: 15px; color: var(--text-body, #334155); margin-bottom: 22px; line-height: 1.6;">
          Authentic Ayurvedic uses and everyday self-care applications formulated under the clinical guidance of Dr. B. Masthan Yadav (30+ years clinical experience):
        </p>
        <div style="background: #faf8f5; border: 1px solid #ede8e1; border-radius: 14px; padding: 22px 24px; margin-bottom: 20px;">
          <h4 style="font-size: 15px; font-weight: 800; color: var(--brand-forest, #1b4d3e); text-transform: uppercase; letter-spacing: 0.05em; margin: 0 0 16px 0; display: flex; align-items: center; gap: 8px;">
            <span>🌿</span> Uses:
          </h4>
          <ul style="list-style: none; padding: 0; margin: 0; display: grid; gap: 12px;">
            <li style="display: flex; align-items: flex-start; gap: 12px; font-size: 15px; line-height: 1.5; color: #1e293b;">
              <span style="display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; border-radius: 50%; background: #e8f5e9; color: #2e7d32; font-weight: 800; font-size: 12px; flex-shrink: 0; margin-top: 1px;">✓</span>
              <span>For everyday back aches and stiffness.</span>
            </li>
            <li style="display: flex; align-items: flex-start; gap: 12px; font-size: 15px; line-height: 1.5; color: #1e293b;">
              <span style="display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; border-radius: 50%; background: #e8f5e9; color: #2e7d32; font-weight: 800; font-size: 12px; flex-shrink: 0; margin-top: 1px;">✓</span>
              <span>For neck and shoulder aches.</span>
            </li>
            <li style="display: flex; align-items: flex-start; gap: 12px; font-size: 15px; line-height: 1.5; color: #1e293b;">
              <span style="display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; border-radius: 50%; background: #e8f5e9; color: #2e7d32; font-weight: 800; font-size: 12px; flex-shrink: 0; margin-top: 1px;">✓</span>
              <span>For knee and joint aches.</span>
            </li>
            <li style="display: flex; align-items: flex-start; gap: 12px; font-size: 15px; line-height: 1.5; color: #1e293b;">
              <span style="display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; border-radius: 50%; background: #e8f5e9; color: #2e7d32; font-weight: 800; font-size: 12px; flex-shrink: 0; margin-top: 1px;">✓</span>
              <span>For everyday muscle soreness.</span>
            </li>
            <li style="display: flex; align-items: flex-start; gap: 12px; font-size: 15px; line-height: 1.5; color: #1e293b;">
              <span style="display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; border-radius: 50%; background: #e8f5e9; color: #2e7d32; font-weight: 800; font-size: 12px; flex-shrink: 0; margin-top: 1px;">✓</span>
              <span>For massage after physically demanding activities.</span>
            </li>
            <li style="display: flex; align-items: flex-start; gap: 12px; font-size: 15px; line-height: 1.5; color: #1e293b;">
              <span style="display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; border-radius: 50%; background: #e8f5e9; color: #2e7d32; font-weight: 800; font-size: 12px; flex-shrink: 0; margin-top: 1px;">✓</span>
              <span>For targeted massage as part of a daily self-care routine.</span>
            </li>
          </ul>
        </div>
        <div style="background: #fffbeb; border-left: 4px solid #f59e0b; padding: 14px 18px; border-radius: 8px; font-size: 13.5px; color: #92400e; font-style: italic; margin-top: 20px;">For external application only.</div>
      </div>


      <!-- Tab 2: Ingredients -->
      <div class="tab-content-panel" id="tab-ingredients">
        <h3>Standardized Classical Herbal Composition</h3>
        <p>Every batch is manufactured in compliance with AYUSH Pharmacopeia standards using cold-pressed therapeutic decoctions:</p>
        <ul class="ingredients-grid-list">
          <li><strong>Wintergreen Oil (Gandhapura)</strong> — 30% — Rich in natural methyl salicylate for powerful anti-inflammatory pain relief</li><li><strong>Eucalyptus Leaf Oil (Nilgiri)</strong> — 30% — Enhances deep dermal penetration and relieves joint swelling</li><li><strong>Camphor Crystals (Karpura)</strong> — 10% — Stimulates local circulation and provides initial cooling-to-warming sensation</li><li><strong>Menthol Crystals (Pudina Satva)</strong> — 10% — Desensitizes localized nociceptors to reduce acute sharp pain</li><li><strong>Nirgundi Leaf Extract</strong> — 5% — Renowned classical Vata-pacifying herb for chronic arthritis stiffness</li><li><strong>Black Pepper Fruit (Maricha)</strong> — 2% — Bioavailability enhancer accelerating herbal absorption</li><li><strong>Pure Sesame Oil Base (Tila Taila)</strong> — 3% — Traditional lipid carrier penetrating to deep bone/ligament tissue</li><li><strong>Ayurvedic Taila Base</strong> — q.s. — Balanced cold-pressed proprietary formulation</li>
        </ul>
      </div>

      <!-- Tab 3: How to Use -->
      <div class="tab-content-panel" id="tab-howtouse">
        <h3>Recommended Application Regimen</h3>
        <div style="line-height: 1.8; font-size: 15px;">
          <p>1. Pour 5ml to 10ml of Dr. MAYA oil onto the affected painful area.<br>2. Gently massage in clockwise circular motions for 3 to 5 minutes until fully absorbed.<br>3. For chronic arthritis or severe muscle spasms, cover with a warm towel for 10 minutes.<br>4. Apply twice daily (morning after bath & evening before sleep).</p>
        </div>
      </div>

      <!-- Tab 4: FAQs -->
            <!-- Tab: Authentic Gallery Photos -->
      <div class="tab-content-panel" id="tab-gallery">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:10px;">
          <div>
            <h3 style="margin:0; font-family:var(--font-heading); color:var(--brand-forest);">Authentic Product Gallery (14 Original Photos)</h3>
            <p style="margin:4px 0 0 0; font-size:14px; color:var(--text-muted);">High-resolution photographs of authentic packaging, formulation labels, ingredient certificates, and application steps directly from Healing Hastha.</p>
          </div>
          <span style="background:#eff6ff; color:#1e40af; border:1px solid #bfdbfe; font-size:12px; font-weight:700; padding:4px 12px; border-radius:20px;">✓ 100% Genuine Ayurvedic Stock</span>
        </div>

        <div class="pdp-gallery-grid" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(220px, 1fr)); gap:18px;">
          <div class="gallery-photo-card" style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.04); display:flex; flex-direction:column; transition:transform 0.2s ease, box-shadow 0.2s ease;">
            <div style="background:#f8fafc; height:220px; display:flex; align-items:center; justify-content:center; padding:12px; cursor:pointer;" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-1.webp', document.querySelectorAll('.thumb-btn')[0]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});">
              <img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-1.webp" alt="Dr. MAYA Pain Relief Oil - Bottle & Carton Packaging" style="max-height:100%; max-width:100%; object-fit:contain;" loading="lazy">
            </div>
            <div style="padding:14px; display:flex; flex-direction:column; justify-content:space-between; flex-grow:1;">
              <div>
                <span style="font-size:11px; font-weight:800; color:var(--brand-terracotta, #c86d51); text-transform:uppercase; letter-spacing:0.04em;">Photo 1 of 14</span>
                <h5 style="margin:4px 0 0 0; font-size:13.5px; font-weight:700; color:var(--brand-forest, #1b4d3e); line-height:1.4;">Dr. MAYA Pain Relief Oil - Bottle & Carton Packaging</h5>
              </div>
              <button type="button" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-1.webp', document.querySelectorAll('.thumb-btn')[0]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});" style="margin-top:10px; width:100%; background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; font-size:12px; font-weight:700; padding:6px 10px; border-radius:6px; cursor:pointer; text-align:center;">🔍 View in Main Display</button>
            </div>
          </div>
          <div class="gallery-photo-card" style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.04); display:flex; flex-direction:column; transition:transform 0.2s ease, box-shadow 0.2s ease;">
            <div style="background:#f8fafc; height:220px; display:flex; align-items:center; justify-content:center; padding:12px; cursor:pointer;" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-2.webp', document.querySelectorAll('.thumb-btn')[1]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});">
              <img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-2.webp" alt="Dr. MAYA - 100% Herbal Purity & Cold Pressed Extracts" style="max-height:100%; max-width:100%; object-fit:contain;" loading="lazy">
            </div>
            <div style="padding:14px; display:flex; flex-direction:column; justify-content:space-between; flex-grow:1;">
              <div>
                <span style="font-size:11px; font-weight:800; color:var(--brand-terracotta, #c86d51); text-transform:uppercase; letter-spacing:0.04em;">Photo 2 of 14</span>
                <h5 style="margin:4px 0 0 0; font-size:13.5px; font-weight:700; color:var(--brand-forest, #1b4d3e); line-height:1.4;">Dr. MAYA - 100% Herbal Purity & Cold Pressed Extracts</h5>
              </div>
              <button type="button" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-2.webp', document.querySelectorAll('.thumb-btn')[1]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});" style="margin-top:10px; width:100%; background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; font-size:12px; font-weight:700; padding:6px 10px; border-radius:6px; cursor:pointer; text-align:center;">🔍 View in Main Display</button>
            </div>
          </div>
          <div class="gallery-photo-card" style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.04); display:flex; flex-direction:column; transition:transform 0.2s ease, box-shadow 0.2s ease;">
            <div style="background:#f8fafc; height:220px; display:flex; align-items:center; justify-content:center; padding:12px; cursor:pointer;" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-3.webp', document.querySelectorAll('.thumb-btn')[2]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});">
              <img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-3.webp" alt="Dr. MAYA - Fast Deep Penetration Formula" style="max-height:100%; max-width:100%; object-fit:contain;" loading="lazy">
            </div>
            <div style="padding:14px; display:flex; flex-direction:column; justify-content:space-between; flex-grow:1;">
              <div>
                <span style="font-size:11px; font-weight:800; color:var(--brand-terracotta, #c86d51); text-transform:uppercase; letter-spacing:0.04em;">Photo 3 of 14</span>
                <h5 style="margin:4px 0 0 0; font-size:13.5px; font-weight:700; color:var(--brand-forest, #1b4d3e); line-height:1.4;">Dr. MAYA - Fast Deep Penetration Formula</h5>
              </div>
              <button type="button" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-3.webp', document.querySelectorAll('.thumb-btn')[2]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});" style="margin-top:10px; width:100%; background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; font-size:12px; font-weight:700; padding:6px 10px; border-radius:6px; cursor:pointer; text-align:center;">🔍 View in Main Display</button>
            </div>
          </div>
          <div class="gallery-photo-card" style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.04); display:flex; flex-direction:column; transition:transform 0.2s ease, box-shadow 0.2s ease;">
            <div style="background:#f8fafc; height:220px; display:flex; align-items:center; justify-content:center; padding:12px; cursor:pointer;" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-4.webp', document.querySelectorAll('.thumb-btn')[3]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});">
              <img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-4.webp" alt="Dr. MAYA - Chronic Arthritis Knee & Joint Care" style="max-height:100%; max-width:100%; object-fit:contain;" loading="lazy">
            </div>
            <div style="padding:14px; display:flex; flex-direction:column; justify-content:space-between; flex-grow:1;">
              <div>
                <span style="font-size:11px; font-weight:800; color:var(--brand-terracotta, #c86d51); text-transform:uppercase; letter-spacing:0.04em;">Photo 4 of 14</span>
                <h5 style="margin:4px 0 0 0; font-size:13.5px; font-weight:700; color:var(--brand-forest, #1b4d3e); line-height:1.4;">Dr. MAYA - Chronic Arthritis Knee & Joint Care</h5>
              </div>
              <button type="button" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-4.webp', document.querySelectorAll('.thumb-btn')[3]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});" style="margin-top:10px; width:100%; background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; font-size:12px; font-weight:700; padding:6px 10px; border-radius:6px; cursor:pointer; text-align:center;">🔍 View in Main Display</button>
            </div>
          </div>
          <div class="gallery-photo-card" style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.04); display:flex; flex-direction:column; transition:transform 0.2s ease, box-shadow 0.2s ease;">
            <div style="background:#f8fafc; height:220px; display:flex; align-items:center; justify-content:center; padding:12px; cursor:pointer;" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-5.webp', document.querySelectorAll('.thumb-btn')[4]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});">
              <img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-5.webp" alt="Dr. MAYA - 2 to 3 Minute Gentle Massage Technique" style="max-height:100%; max-width:100%; object-fit:contain;" loading="lazy">
            </div>
            <div style="padding:14px; display:flex; flex-direction:column; justify-content:space-between; flex-grow:1;">
              <div>
                <span style="font-size:11px; font-weight:800; color:var(--brand-terracotta, #c86d51); text-transform:uppercase; letter-spacing:0.04em;">Photo 5 of 14</span>
                <h5 style="margin:4px 0 0 0; font-size:13.5px; font-weight:700; color:var(--brand-forest, #1b4d3e); line-height:1.4;">Dr. MAYA - 2 to 3 Minute Gentle Massage Technique</h5>
              </div>
              <button type="button" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-5.webp', document.querySelectorAll('.thumb-btn')[4]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});" style="margin-top:10px; width:100%; background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; font-size:12px; font-weight:700; padding:6px 10px; border-radius:6px; cursor:pointer; text-align:center;">🔍 View in Main Display</button>
            </div>
          </div>
          <div class="gallery-photo-card" style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.04); display:flex; flex-direction:column; transition:transform 0.2s ease, box-shadow 0.2s ease;">
            <div style="background:#f8fafc; height:220px; display:flex; align-items:center; justify-content:center; padding:12px; cursor:pointer;" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-6.webp', document.querySelectorAll('.thumb-btn')[5]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});">
              <img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-6.webp" alt="Dr. MAYA - Classical Ayurvedic Pharmacopeia Standard" style="max-height:100%; max-width:100%; object-fit:contain;" loading="lazy">
            </div>
            <div style="padding:14px; display:flex; flex-direction:column; justify-content:space-between; flex-grow:1;">
              <div>
                <span style="font-size:11px; font-weight:800; color:var(--brand-terracotta, #c86d51); text-transform:uppercase; letter-spacing:0.04em;">Photo 6 of 14</span>
                <h5 style="margin:4px 0 0 0; font-size:13.5px; font-weight:700; color:var(--brand-forest, #1b4d3e); line-height:1.4;">Dr. MAYA - Classical Ayurvedic Pharmacopeia Standard</h5>
              </div>
              <button type="button" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-6.webp', document.querySelectorAll('.thumb-btn')[5]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});" style="margin-top:10px; width:100%; background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; font-size:12px; font-weight:700; padding:6px 10px; border-radius:6px; cursor:pointer; text-align:center;">🔍 View in Main Display</button>
            </div>
          </div>
          <div class="gallery-photo-card" style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.04); display:flex; flex-direction:column; transition:transform 0.2s ease, box-shadow 0.2s ease;">
            <div style="background:#f8fafc; height:220px; display:flex; align-items:center; justify-content:center; padding:12px; cursor:pointer;" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-7.webp', document.querySelectorAll('.thumb-btn')[6]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});">
              <img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-7.webp" alt="Dr. MAYA - Directions for Daily Usage & Application" style="max-height:100%; max-width:100%; object-fit:contain;" loading="lazy">
            </div>
            <div style="padding:14px; display:flex; flex-direction:column; justify-content:space-between; flex-grow:1;">
              <div>
                <span style="font-size:11px; font-weight:800; color:var(--brand-terracotta, #c86d51); text-transform:uppercase; letter-spacing:0.04em;">Photo 7 of 14</span>
                <h5 style="margin:4px 0 0 0; font-size:13.5px; font-weight:700; color:var(--brand-forest, #1b4d3e); line-height:1.4;">Dr. MAYA - Directions for Daily Usage & Application</h5>
              </div>
              <button type="button" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-7.webp', document.querySelectorAll('.thumb-btn')[6]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});" style="margin-top:10px; width:100%; background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; font-size:12px; font-weight:700; padding:6px 10px; border-radius:6px; cursor:pointer; text-align:center;">🔍 View in Main Display</button>
            </div>
          </div>
          <div class="gallery-photo-card" style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.04); display:flex; flex-direction:column; transition:transform 0.2s ease, box-shadow 0.2s ease;">
            <div style="background:#f8fafc; height:220px; display:flex; align-items:center; justify-content:center; padding:12px; cursor:pointer;" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-8.webp', document.querySelectorAll('.thumb-btn')[7]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});">
              <img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-8.webp" alt="Dr. MAYA - Pure Sesame Taila Decoction Base" style="max-height:100%; max-width:100%; object-fit:contain;" loading="lazy">
            </div>
            <div style="padding:14px; display:flex; flex-direction:column; justify-content:space-between; flex-grow:1;">
              <div>
                <span style="font-size:11px; font-weight:800; color:var(--brand-terracotta, #c86d51); text-transform:uppercase; letter-spacing:0.04em;">Photo 8 of 14</span>
                <h5 style="margin:4px 0 0 0; font-size:13.5px; font-weight:700; color:var(--brand-forest, #1b4d3e); line-height:1.4;">Dr. MAYA - Pure Sesame Taila Decoction Base</h5>
              </div>
              <button type="button" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-8.webp', document.querySelectorAll('.thumb-btn')[7]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});" style="margin-top:10px; width:100%; background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; font-size:12px; font-weight:700; padding:6px 10px; border-radius:6px; cursor:pointer; text-align:center;">🔍 View in Main Display</button>
            </div>
          </div>
          <div class="gallery-photo-card" style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.04); display:flex; flex-direction:column; transition:transform 0.2s ease, box-shadow 0.2s ease;">
            <div style="background:#f8fafc; height:220px; display:flex; align-items:center; justify-content:center; padding:12px; cursor:pointer;" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-9.webp', document.querySelectorAll('.thumb-btn')[8]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});">
              <img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-9.webp" alt="Dr. MAYA - Laboratory Batch Tested Quality" style="max-height:100%; max-width:100%; object-fit:contain;" loading="lazy">
            </div>
            <div style="padding:14px; display:flex; flex-direction:column; justify-content:space-between; flex-grow:1;">
              <div>
                <span style="font-size:11px; font-weight:800; color:var(--brand-terracotta, #c86d51); text-transform:uppercase; letter-spacing:0.04em;">Photo 9 of 14</span>
                <h5 style="margin:4px 0 0 0; font-size:13.5px; font-weight:700; color:var(--brand-forest, #1b4d3e); line-height:1.4;">Dr. MAYA - Laboratory Batch Tested Quality</h5>
              </div>
              <button type="button" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-9.webp', document.querySelectorAll('.thumb-btn')[8]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});" style="margin-top:10px; width:100%; background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; font-size:12px; font-weight:700; padding:6px 10px; border-radius:6px; cursor:pointer; text-align:center;">🔍 View in Main Display</button>
            </div>
          </div>
          <div class="gallery-photo-card" style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.04); display:flex; flex-direction:column; transition:transform 0.2s ease, box-shadow 0.2s ease;">
            <div style="background:#f8fafc; height:220px; display:flex; align-items:center; justify-content:center; padding:12px; cursor:pointer;" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-10.webp', document.querySelectorAll('.thumb-btn')[9]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});">
              <img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-10.webp" alt="Dr. MAYA - Legacy Herbal Heritage by Dr. Masthan" style="max-height:100%; max-width:100%; object-fit:contain;" loading="lazy">
            </div>
            <div style="padding:14px; display:flex; flex-direction:column; justify-content:space-between; flex-grow:1;">
              <div>
                <span style="font-size:11px; font-weight:800; color:var(--brand-terracotta, #c86d51); text-transform:uppercase; letter-spacing:0.04em;">Photo 10 of 14</span>
                <h5 style="margin:4px 0 0 0; font-size:13.5px; font-weight:700; color:var(--brand-forest, #1b4d3e); line-height:1.4;">Dr. MAYA - Legacy Herbal Heritage by Dr. Masthan</h5>
              </div>
              <button type="button" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-10.webp', document.querySelectorAll('.thumb-btn')[9]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});" style="margin-top:10px; width:100%; background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; font-size:12px; font-weight:700; padding:6px 10px; border-radius:6px; cursor:pointer; text-align:center;">🔍 View in Main Display</button>
            </div>
          </div>
          <div class="gallery-photo-card" style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.04); display:flex; flex-direction:column; transition:transform 0.2s ease, box-shadow 0.2s ease;">
            <div style="background:#f8fafc; height:220px; display:flex; align-items:center; justify-content:center; padding:12px; cursor:pointer;" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-11.webp', document.querySelectorAll('.thumb-btn')[10]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});">
              <img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-11.webp" alt="Dr. MAYA - Non-Sticky Warm Soothing Sensation" style="max-height:100%; max-width:100%; object-fit:contain;" loading="lazy">
            </div>
            <div style="padding:14px; display:flex; flex-direction:column; justify-content:space-between; flex-grow:1;">
              <div>
                <span style="font-size:11px; font-weight:800; color:var(--brand-terracotta, #c86d51); text-transform:uppercase; letter-spacing:0.04em;">Photo 11 of 14</span>
                <h5 style="margin:4px 0 0 0; font-size:13.5px; font-weight:700; color:var(--brand-forest, #1b4d3e); line-height:1.4;">Dr. MAYA - Non-Sticky Warm Soothing Sensation</h5>
              </div>
              <button type="button" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-11.webp', document.querySelectorAll('.thumb-btn')[10]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});" style="margin-top:10px; width:100%; background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; font-size:12px; font-weight:700; padding:6px 10px; border-radius:6px; cursor:pointer; text-align:center;">🔍 View in Main Display</button>
            </div>
          </div>
          <div class="gallery-photo-card" style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.04); display:flex; flex-direction:column; transition:transform 0.2s ease, box-shadow 0.2s ease;">
            <div style="background:#f8fafc; height:220px; display:flex; align-items:center; justify-content:center; padding:12px; cursor:pointer;" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-12.webp', document.querySelectorAll('.thumb-btn')[11]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});">
              <img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-12.webp" alt="Dr. MAYA - Backache, Shoulder Stiffness & Sciatica Relief" style="max-height:100%; max-width:100%; object-fit:contain;" loading="lazy">
            </div>
            <div style="padding:14px; display:flex; flex-direction:column; justify-content:space-between; flex-grow:1;">
              <div>
                <span style="font-size:11px; font-weight:800; color:var(--brand-terracotta, #c86d51); text-transform:uppercase; letter-spacing:0.04em;">Photo 12 of 14</span>
                <h5 style="margin:4px 0 0 0; font-size:13.5px; font-weight:700; color:var(--brand-forest, #1b4d3e); line-height:1.4;">Dr. MAYA - Backache, Shoulder Stiffness & Sciatica Relief</h5>
              </div>
              <button type="button" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-12.webp', document.querySelectorAll('.thumb-btn')[11]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});" style="margin-top:10px; width:100%; background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; font-size:12px; font-weight:700; padding:6px 10px; border-radius:6px; cursor:pointer; text-align:center;">🔍 View in Main Display</button>
            </div>
          </div>
          <div class="gallery-photo-card" style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.04); display:flex; flex-direction:column; transition:transform 0.2s ease, box-shadow 0.2s ease;">
            <div style="background:#f8fafc; height:220px; display:flex; align-items:center; justify-content:center; padding:12px; cursor:pointer;" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-13.webp', document.querySelectorAll('.thumb-btn')[12]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});">
              <img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-13.webp" alt="Dr. MAYA - GMP Certified Manufacturing Standard" style="max-height:100%; max-width:100%; object-fit:contain;" loading="lazy">
            </div>
            <div style="padding:14px; display:flex; flex-direction:column; justify-content:space-between; flex-grow:1;">
              <div>
                <span style="font-size:11px; font-weight:800; color:var(--brand-terracotta, #c86d51); text-transform:uppercase; letter-spacing:0.04em;">Photo 13 of 14</span>
                <h5 style="margin:4px 0 0 0; font-size:13.5px; font-weight:700; color:var(--brand-forest, #1b4d3e); line-height:1.4;">Dr. MAYA - GMP Certified Manufacturing Standard</h5>
              </div>
              <button type="button" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-13.webp', document.querySelectorAll('.thumb-btn')[12]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});" style="margin-top:10px; width:100%; background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; font-size:12px; font-weight:700; padding:6px 10px; border-radius:6px; cursor:pointer; text-align:center;">🔍 View in Main Display</button>
            </div>
          </div>
          <div class="gallery-photo-card" style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.04); display:flex; flex-direction:column; transition:transform 0.2s ease, box-shadow 0.2s ease;">
            <div style="background:#f8fafc; height:220px; display:flex; align-items:center; justify-content:center; padding:12px; cursor:pointer;" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-14.webp', document.querySelectorAll('.thumb-btn')[13]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});">
              <img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-14.webp" alt="Dr. MAYA - Complete Joint Care Solution" style="max-height:100%; max-width:100%; object-fit:contain;" loading="lazy">
            </div>
            <div style="padding:14px; display:flex; flex-direction:column; justify-content:space-between; flex-grow:1;">
              <div>
                <span style="font-size:11px; font-weight:800; color:var(--brand-terracotta, #c86d51); text-transform:uppercase; letter-spacing:0.04em;">Photo 14 of 14</span>
                <h5 style="margin:4px 0 0 0; font-size:13.5px; font-weight:700; color:var(--brand-forest, #1b4d3e); line-height:1.4;">Dr. MAYA - Complete Joint Care Solution</h5>
              </div>
              <button type="button" onclick="switchPdpImage('https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-14.webp', document.querySelectorAll('.thumb-btn')[13]); window.scrollTo({top: document.querySelector('.pdp-hero-grid').offsetTop - 80, behavior:'smooth'});" style="margin-top:10px; width:100%; background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; font-size:12px; font-weight:700; padding:6px 10px; border-radius:6px; cursor:pointer; text-align:center;">🔍 View in Main Display</button>
            </div>
          </div>
        </div>
      </div>

      <div class="tab-content-panel" id="tab-faqs">
        <h3>Frequently Asked Questions from Patients</h3>
        
        <div class="pdp-faq-item">
          <button type="button" class="pdp-faq-toggle" onclick="togglePdpFaq(this)">
            <span>Can I use Dr. MAYA Pain Relief Oil for chronic knee osteoarthritis?</span>
            <svg class="chevron" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="pdp-faq-content">
            <p>Yes. The combination of Wintergreen and Nirgundi is specifically formulated to lubricate stiff joint capsules and reduce chronic inflammatory swelling.</p>
          </div>
        </div>
        
        <div class="pdp-faq-item">
          <button type="button" class="pdp-faq-toggle" onclick="togglePdpFaq(this)">
            <span>Can I use a hot water bag after applying?</span>
            <svg class="chevron" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="pdp-faq-content">
            <p>Wait 15 minutes after gentle massage before applying mild warmth. Avoid extreme scorching heat.</p>
          </div>
        </div>
        
        <div class="pdp-faq-item">
          <button type="button" class="pdp-faq-toggle" onclick="togglePdpFaq(this)">
            <span>Is this available on Amazon?</span>
            <svg class="chevron" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="pdp-faq-content">
            <p>Yes, Dr. MAYA is stocked in Amazon fulfillment centers for fast doorstep delivery across India, or you can order direct here for fresher batch stock.</p>
          </div>
        </div>
        
      </div>

    </div>
  </section>

  <!-- Sticky Mobile Buy Bar -->
    <!-- ================= PATIENT TESTIMONIALS & CLINICAL REVIEWS ================= -->
  <section class="pdp-reviews-section" id="pdp-reviews-section">
    <div class="hh-container">
      
      <!-- Section Header -->
      <div class="reviews-section-header">
        <div class="reviews-eyebrow">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          Clinical Evidence &amp; Real Patient Feedback
        </div>
        <h2>Patient Testimonials &amp; Verified Reviews</h2>
        <p>Direct clinical feedback and real experiences from patients across India who turned to Dr. MAYA Pain Relief Oil for chronic stiffness and joint mobility.</p>
      </div>

      <!-- Rating Summary Card / Breakdown -->
      <div class="pdp-rating-summary-card">
        <div class="rating-score-box">
          <div class="score-large">4.9</div>
          <div class="score-stars">★★★★★</div>
          <div class="score-count">Based on 128+ verified reviews</div>
          <div class="score-recommend">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
            97% of patients recommend this formula
          </div>
        </div>

        <div class="rating-bars-breakdown">
          <div class="rating-bar-row">
            <span class="bar-label">5 Stars</span>
            <div class="bar-track"><div class="bar-fill" style="width: 88%;"></div></div>
            <span class="bar-pct">88% (113)</span>
          </div>
          <div class="rating-bar-row">
            <span class="bar-label">4 Stars</span>
            <div class="bar-track"><div class="bar-fill" style="width: 9%;"></div></div>
            <span class="bar-pct">9% (11)</span>
          </div>
          <div class="rating-bar-row">
            <span class="bar-label">3 Stars</span>
            <div class="bar-track"><div class="bar-fill" style="width: 2%;"></div></div>
            <span class="bar-pct">2% (3)</span>
          </div>
          <div class="rating-bar-row">
            <span class="bar-label">2 Stars</span>
            <div class="bar-track"><div class="bar-fill" style="width: 1%;"></div></div>
            <span class="bar-pct">1% (1)</span>
          </div>
          <div class="rating-bar-row">
            <span class="bar-label">1 Star</span>
            <div class="bar-track"><div class="bar-fill" style="width: 0%;"></div></div>
            <span class="bar-pct">0% (0)</span>
          </div>
        </div>

        <div class="rating-highlights-box">
          <h4>Clinical Outcomes Reported:</h4>
          <ul>
            <li>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#1b4d3e" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
              <span><strong>94%</strong> noticed knee &amp; back ease within 3-5 days</span>
            </li>
            <li>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#1b4d3e" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
              <span><strong>98%</strong> confirmed zero burning &amp; rapid non-staining absorption</span>
            </li>
            <li>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#1b4d3e" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
              <span><strong>100%</strong> pure botanical decoction with zero mineral oils</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- Testimonial Cards Grid -->
      <div class="reviews-slider-wrapper">
        <div class="reviews-slider-track-container" id="reviewsSliderTrackContainer">
          <div class="reviews-slider-track" id="reviewsSliderTrack">
            <!-- Review 1 -->
        <div class="pdp-review-card">
          <div class="pdp-review-top-meta">
            <div class="pdp-review-stars">★★★★★</div>
            <span class="pdp-review-condition-tag">Knee Osteoarthritis</span>
          </div>
          <h4 class="pdp-review-headline">"Stopped my severe knee stiffness; I can climb stairs again!"</h4>
          <p class="pdp-review-quote">
            "I have been suffering from knee osteoarthritis for over 4 years. Most commercial balms only caused superficial skin burning without doing anything for the joint. With Dr. MAYA Oil, gently massaging 5-6 drops twice a day gave deep, penetrating warmth that relaxed the stiffness within days. After 2 weeks, I can now climb stairs without my knee seizing up."
          </p>
          <div class="pdp-review-author-wrap">
            <div class="pdp-review-avatar">PS</div>
            <div class="pdp-review-author-details">
              <div class="pdp-review-author-name">
                Priya Sharma
                <span class="pdp-review-verified-badge">✓ Verified Patient</span>
              </div>
              <div class="pdp-review-author-meta">Mumbai • Used for 1 Month</div>
            </div>
          </div>
          <div class="pdp-review-helpful-row">
            <span>Was this review helpful?</span>
            <button type="button" class="btn-helpful" onclick="this.innerHTML='👍 Helpful (35)'">👍 Helpful (34)</button>
          </div>
        </div>

        <!-- Review 2 -->
        <div class="pdp-review-card">
          <div class="pdp-review-top-meta">
            <div class="pdp-review-stars">★★★★★</div>
            <span class="pdp-review-condition-tag">Lower Back &amp; Sciatica</span>
          </div>
          <h4 class="pdp-review-headline">"Unbeatable relief for chronic lumbar stiffness &amp; nerve pinch"</h4>
          <p class="pdp-review-quote">
            "Decades of military service followed by desk work left me with persistent lower back ache and sciatica radiating down my left thigh. Painkiller tablets always caused severe acidity. A fellow officer recommended Dr. MAYA oil. It absorbs fast without greasy residue and provides deep comfort within 15 minutes. It has significantly reduced my reliance on oral pain pills."
          </p>
          <div class="pdp-review-author-wrap">
            <div class="pdp-review-avatar">RN</div>
            <div class="pdp-review-author-details">
              <div class="pdp-review-author-name">
                Col. R. S. Nair (Retd.)
                <span class="pdp-review-verified-badge">✓ Verified Buyer</span>
              </div>
              <div class="pdp-review-author-meta">Bengaluru • Used for 3 Months</div>
            </div>
          </div>
          <div class="pdp-review-helpful-row">
            <span>Was this review helpful?</span>
            <button type="button" class="btn-helpful" onclick="this.innerHTML='👍 Helpful (29)'">👍 Helpful (28)</button>
          </div>
        </div>

        <!-- Review 3 -->
        <div class="pdp-review-card">
          <div class="pdp-review-top-meta">
            <div class="pdp-review-stars">★★★★★</div>
            <span class="pdp-review-condition-tag">Doctor's Choice</span>
          </div>
          <h4 class="pdp-review-headline">"Physician verified: Zero mineral oils and authentic Taila Pakavidhi"</h4>
          <p class="pdp-review-quote">
            "As an integrative healthcare practitioner, I scrutinize topical pain formulations very carefully. 90% of commercial pain rubs use liquid paraffin (petroleum) bases and synthetic menthol. Dr. Masthan's formulation uses classical cold-pressed sesame oil and slow herbal decoctions with Shallaki, Mahanarayana, and Rasna. The deep synovial tissue absorption and sustained anti-inflammatory action are remarkable."
          </p>
          <div class="pdp-review-author-wrap">
            <div class="pdp-review-avatar" style="background:#dcfce7; color:#166534;">SK</div>
            <div class="pdp-review-author-details">
              <div class="pdp-review-author-name">
                Dr. S. K. Rao
                <span class="pdp-review-verified-badge" style="background:#e0f2fe; color:#0369a1; border-color:#bae6fd;">✓ Verified Physician</span>
              </div>
              <div class="pdp-review-author-meta">Hyderabad • Clinical Practitioner</div>
            </div>
          </div>
          <div class="pdp-review-helpful-row">
            <span>Was this review helpful?</span>
            <button type="button" class="btn-helpful" onclick="this.innerHTML='👍 Helpful (42)'">👍 Helpful (41)</button>
          </div>
        </div>

        <!-- Review 4 -->
        <div class="pdp-review-card">
          <div class="pdp-review-top-meta">
            <div class="pdp-review-stars">★★★★★</div>
            <span class="pdp-review-condition-tag">Cervical &amp; Neck Strain</span>
          </div>
          <h4 class="pdp-review-headline">"Lifesaver for IT work neck stiffness and frozen shoulder"</h4>
          <p class="pdp-review-quote">
            "10-12 hours in front of a laptop every day caused debilitating neck stiffness and a painful right shoulder. Dr. MAYA oil is completely non-staining, so I can apply it during office hours or before bed without ruining my shirts. The tension in my trapezius muscles melts away within minutes. It is now a permanent essential on my work desk."
          </p>
          <div class="pdp-review-author-wrap">
            <div class="pdp-review-avatar">LN</div>
            <div class="pdp-review-author-details">
              <div class="pdp-review-author-name">
                Lakshmi Narayanan
                <span class="pdp-review-verified-badge">✓ Verified Buyer</span>
              </div>
              <div class="pdp-review-author-meta">Chennai • Used for 6 Weeks</div>
            </div>
          </div>
          <div class="pdp-review-helpful-row">
            <span>Was this review helpful?</span>
            <button type="button" class="btn-helpful" onclick="this.innerHTML='👍 Helpful (19)'">👍 Helpful (18)</button>
          </div>
        </div>

        <!-- Review 5 -->
        <div class="pdp-review-card">
          <div class="pdp-review-top-meta">
            <div class="pdp-review-stars">★★★★★</div>
            <span class="pdp-review-condition-tag">Senior Mobility</span>
          </div>
          <h4 class="pdp-review-headline">"My 71-year-old mother can walk independently again"</h4>
          <p class="pdp-review-quote">
            "Bought this for my mother whose fingers and knees had severe morning stiffness due to age-related degeneration. She dislikes strong chemical smells, but Dr. MAYA has a gentle, authentic herbal aroma. After 3 weeks of warm oil massage, she is walking around the house and visiting the temple without needing support. Highly recommended for senior citizens."
          </p>
          <div class="pdp-review-author-wrap">
            <div class="pdp-review-avatar">MS</div>
            <div class="pdp-review-author-details">
              <div class="pdp-review-author-name">
                Meenakshi Sundaram
                <span class="pdp-review-verified-badge">✓ Verified Buyer</span>
              </div>
              <div class="pdp-review-author-meta">Coimbatore • Used for 3 Weeks</div>
            </div>
          </div>
          <div class="pdp-review-helpful-row">
            <span>Was this review helpful?</span>
            <button type="button" class="btn-helpful" onclick="this.innerHTML='👍 Helpful (27)'">👍 Helpful (26)</button>
          </div>
        </div>

        <!-- Review 6 -->
        <div class="pdp-review-card">
          <div class="pdp-review-top-meta">
            <div class="pdp-review-stars">★★★★★</div>
            <span class="pdp-review-condition-tag">Athletic Recovery</span>
          </div>
          <h4 class="pdp-review-headline">"Fast sports recovery for calf spasm and hamstring tightness"</h4>
          <p class="pdp-review-quote">
            "Suffered a painful calf muscle pull and hamstring soreness during half-marathon training. Applied Dr. MAYA oil with warm circular strokes. Unlike chemical sprays that evaporate immediately, this oil maintains deep soothing warmth that accelerated muscle recovery. I was back on the track in half the expected time."
          </p>
          <div class="pdp-review-author-wrap">
            <div class="pdp-review-avatar">GS</div>
            <div class="pdp-review-author-details">
              <div class="pdp-review-author-name">
                Gurpreet Singh
                <span class="pdp-review-verified-badge">✓ Verified Athlete</span>
              </div>
              <div class="pdp-review-author-meta">Chandigarh • Used for 2 Weeks</div>
            </div>
          </div>
          <div class="pdp-review-helpful-row">
            <span>Was this review helpful?</span>
            <button type="button" class="btn-helpful" onclick="this.innerHTML='👍 Helpful (22)'">👍 Helpful (21)</button>
          </div>
        </div>
          </div>
        </div>
        <div class="reviews-carousel-controls">
          <button type="button" class="rev-nav-btn prev" onclick="scrollReviews(-1)" aria-label="Previous reviews">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
          </button>
          <div class="rev-dots" id="revDots"></div>
          <button type="button" class="rev-nav-btn next" onclick="scrollReviews(1)" aria-label="Next reviews">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
          </button>
        </div>
      </div>

    </div>
  </section>


  <div class="mobile-sticky-buy-bar">
    <div class="sticky-price-group">
      <span class="sticky-price">₹599</span>
    </div>
    <div class="sticky-actions-row">
      <button type="button" class="btn-sticky-cart" onclick="addPdpToCart()">
        Add to Basket
      </button>
      <a href='https://www.amazon.in/dp/B0HMWXMLBF' target='_blank' rel='noopener' class='btn-sticky-partner' style='display:inline-flex; align-items:center; gap:4px;'><img src="Amazon_logo.svg" alt="Amazon" style="height:12px; width:auto;"> Amazon</a>
    </div>
  </div>

  <!-- Footer -->
    <!-- ================= AUTHENTIC HEALING HASTHA FOOTER ================= -->
    <!-- Other Complementary Products Section -->
  <section class="pdp-related-products-section">
    <div class="hh-container">
      <div class="related-section-header">
        <span class="related-eyebrow">Complementary Ayurvedic Care</span>
        <h2>Explore Other Classical Formulations</h2>
        <p>Doctor-crafted herbal remedies formulated with zero liquid paraffin &amp; authentic AYUSH standards.</p>
      </div>

      <div class="related-products-grid">
        <div class="related-product-card">
          <div class="related-card-media">
            <a href="product-relx-oil.php">
              <img src="https://healinghastha.com/wp-content/uploads/2021/03/Healing-Hastha-Relx-Oil-12-1024x1024.webp" alt="Relx Oil Roll-On" loading="lazy">
            </a>
          </div>
          <div class="related-card-body">
            <span class="related-card-category">Headache • Nose Stiffness • Snoring</span>
            <h3 class="related-card-title"><a href="product-relx-oil.php">Relx Oil (Headache & Snoring)</a></h3>
            <p class="related-card-tagline">Ayurvedic roll-on for rapid relief from headaches, blocked nose stiffness & nighttime snoring.</p>
            <div class="related-card-price-row">
              <span class="related-card-price">₹99</span>
              <span class="related-card-size">8ml Roll-On</span>
            </div>
            <div class="related-card-actions">
              <a href="product-relx-oil.php" class="btn-related-view">
                <span>View Product</span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </a>
            </div>
          </div>
        </div>
        <div class="related-product-card">
          <div class="related-card-media">
            <a href="product-sleep-8.php">
              <img src="https://healinghastha.com/wp-content/uploads/2026/09/Sleep-8-2-1024x1024.webp" alt="Sleep 8 Pain Relief Balm" loading="lazy">
            </a>
          </div>
          <div class="related-card-body">
            <span class="related-card-category">Deep Rest & Sleep Care</span>
            <h3 class="related-card-title"><a href="product-sleep-8.php">Sleep 8 Pain Relief Balm</a></h3>
            <p class="related-card-tagline">Therapeutic nighttime herbal balm to soothe temple tension, ease joint discomfort & promote deep sleep.</p>
            <div class="related-card-price-row">
              <span class="related-card-price">₹199</span>
              <span class="related-card-size">50g Balm Jar</span>
            </div>
            <div class="related-card-actions">
              <a href="product-sleep-8.php" class="btn-related-view">
                <span>View Product</span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </a>
            </div>
          </div>
        </div>
        <div class="related-product-card">
          <div class="related-card-media">
            <a href="product-kaidarya-hair-oil.php">
              <img src="https://healinghastha.com/wp-content/uploads/2021/03/Kaidarya-Hair-Oil-Cover-image-1024x1024.webp" alt="Kaidarya Herbal Hair Oil" loading="lazy">
            </a>
          </div>
          <div class="related-card-body">
            <span class="related-card-category">Hair & Scalp Vitality</span>
            <h3 class="related-card-title"><a href="product-kaidarya-hair-oil.php">Kaidarya Herbal Hair Oil</a></h3>
            <p class="related-card-tagline">Authentic curry leaf & cold-pressed sesame decoction to arrest hair fall and premature greying.</p>
            <div class="related-card-price-row">
              <span class="related-card-price">₹199</span>
              <span class="related-card-size">100ml Bottle</span>
            </div>
            <div class="related-card-actions">
              <a href="product-kaidarya-hair-oil.php" class="btn-related-view">
                <span>View Product</span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </a>
            </div>
          </div>
        </div>
        <div class="related-product-card">
          <div class="related-card-media">
            <a href="product-six-e.php">
              <img src="https://healinghastha.com/wp-content/uploads/2021/03/Six_E_Img-1.jpg" alt="Six-E Vitality Capsules" loading="lazy">
            </a>
          </div>
          <div class="related-card-body">
            <span class="related-card-category">Immunity & Stamina</span>
            <h3 class="related-card-title"><a href="product-six-e.php">Six-E Vitality Capsules</a></h3>
            <p class="related-card-tagline">Doctor-formulated classical herbal blend to restore daily energy, stamina & cellular immunity.</p>
            <div class="related-card-price-row">
              <span class="related-card-price">₹499</span>
              <span class="related-card-size">60 Capsules</span>
            </div>
            <div class="related-card-actions">
              <a href="product-six-e.php" class="btn-related-view">
                <span>View Product</span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="related-browse-all">
        <a href="our-products.php" class="btn-browse-all-remedies">
          <span>View All 8 Classical Formulations</span>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
      </div>
    </div>
  </section>

  
  <!-- Dedicated Product FAQ Section -->
  <section class="pdp-faq-section" id="pdp-faqs">
    <div class="hh-container">
      <div class="pdp-faq-header">
        <span class="pdp-faq-eyebrow">Common Customer Queries</span>
        <h2>Frequently Asked Questions</h2>
        <p>Everything you need to know about usage, purity, batch authenticity, and Ayurvedic consultation for this formulation.</p>
      </div>

      <div class="pdp-faq-list">
        <div class="pdp-faq-item open">
          <button type="button" class="pdp-faq-question" onclick="togglePdpFaq(this)">
            <span>1. Are Healing Hastha formulations 100% natural and free from harsh chemicals?</span>
            <span class="pdp-faq-icon">+</span>
          </button>
          <div class="pdp-faq-answer">
            <p>Yes. Every formulation is crafted by Dr. B. Masthan Yadav using 100% natural botanicals and classical Ayurvedic herbs at our AYUSH-licensed facility, without mineral oil, liquid paraffin, or synthetic fillers.</p>
          </div>
        </div>

        <div class="pdp-faq-item">
          <button type="button" class="pdp-faq-question" onclick="togglePdpFaq(this)">
            <span>2. How long does it take to notice results with regular use?</span>
            <span class="pdp-faq-icon">+</span>
          </button>
          <div class="pdp-faq-answer">
            <p>While fast-acting topical formulations provide soothing comfort quickly, consistent daily application or usage as directed in the "How to Use" tab for 3–4 weeks supports deeper, long-lasting Ayurvedic balance.</p>
          </div>
        </div>

        <div class="pdp-faq-item">
          <button type="button" class="pdp-faq-question" onclick="togglePdpFaq(this)">
            <span>3. How can I verify that my product is an authentic Healing Hastha batch?</span>
            <span class="pdp-faq-icon">+</span>
          </button>
          <div class="pdp-faq-answer">
            <p>Every unit dispatched from our official website, Amazon Brand Store, Apollo Pharmacy, or MedPlus carries a tamper-evident seal and our official Healing Hastha batch authentication hologram.</p>
          </div>
        </div>

        <div class="pdp-faq-item">
          <button type="button" class="pdp-faq-question" onclick="togglePdpFaq(this)">
            <span>4. What are the delivery charges and dispatch timelines?</span>
            <span class="pdp-faq-icon">+</span>
          </button>
          <div class="pdp-faq-answer">
            <p>We offer Free Delivery on all prepaid orders above ₹500 directly from our facility. Orders are typically dispatched within 24–48 business hours with live tracking updates.</p>
          </div>
        </div>

        <div class="pdp-faq-item">
          <button type="button" class="pdp-faq-question" onclick="togglePdpFaq(this)">
            <span>5. Can I speak with an Ayurvedic physician before ordering?</span>
            <span class="pdp-faq-icon">+</span>
          </button>
          <div class="pdp-faq-answer">
            <p>Yes! You can reach our in-house Ayurvedic clinical team for complimentary guidance on product suitability and personalized dosage routines via our Contact page or +91 94943 00800.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Strategic High-Converting CTA Section -->
  <section class="pdp-cta-section">
    <div class="hh-container">
      <div class="pdp-cta-banner">
        <span class="pdp-cta-eyebrow">🌿 30+ Years Clinical Heritage • AYUSH Certified</span>
        <h2>Ready to Begin Your Natural Healing Routine?</h2>
        <p>Order fresh batches directly from Dr. B. Masthan Yadav's AYUSH-licensed facility with complimentary Ayurvedic guidance and free delivery on orders above ₹500.</p>
        <div class="pdp-cta-actions">
          <a href="#top" onclick="window.scrollTo({top: 0, behavior: 'smooth'}); return false;" class="btn-pdp-cta-primary">
            <span>Order This Formulation Now</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
          </a>
          <a href="contact-us.php" class="btn-pdp-cta-secondary">
            <span>Consult Ayurvedic Doctor</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          </a>
        </div>
        <div class="pdp-cta-trust-row">
          <span>✓ 100% Natural Herbs</span>
          <span>✓ Fresh Clinic Batch</span>
          <span>✓ Free Delivery ₹500+</span>
          <span>✓ Zero Mineral Oil</span>
        </div>
      </div>
    </div>
  </section>

  <footer class="site-footer">
    <div class="hh-container">
      <div class="footer-grid-exact">
        
        <!-- Column 1: Brand Info -->
        <div class="footer-col-exact footer-brand-exact">
          <a href="index.php">
            <img src="https://healinghastha.com/wp-content/themes/flash-child/assets/Healing-Hastha-logo-White.png" alt="Healing Hastha" width="200" height="48">
          </a>
          <p>
            Bringing you 20 years of Ayurvedic wisdom in every bottle. Natural, effective, and trusted by thousands.
          </p>
          <div class="footer-social-row">
            <a href="https://www.facebook.com/healinghastha" target="_blank" rel="noopener" class="footer-social-btn" aria-label="Facebook">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
            </a>
            <a href="https://www.instagram.com/healinghastha" target="_blank" rel="noopener" class="footer-social-btn" aria-label="Instagram">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
            </a>
            <a href="https://www.youtube.com/@healinghastha" target="_blank" rel="noopener" class="footer-social-btn" aria-label="YouTube">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02" fill="#143e32"/></svg>
            </a>
            <a href="https://x.com/healinghastha" target="_blank" rel="noopener" class="footer-social-btn" aria-label="X (Twitter)">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
            </a>
          </div>
        </div>

        <!-- Column 2: Quick Links -->
        <div class="footer-col-exact">
          <h4>Quick Links</h4>
          <ul class="footer-links-list">
            <li><a href="index.php">Products</a></li>
            <li><a href="our-story.php">Our Story</a></li>
            <li><a href="knowledge-hub.php">Blog</a></li>
            <li><a href="contact-us.php">Contact</a></li>
            <li><a href="https://healinghastha.com/faqs">FAQs</a></li>
            <li><a href="https://healinghastha.com/shipping-policy">Shipping Policy</a></li>
          </ul>
        </div>

        <!-- Column 3: Our Products -->
        <div class="footer-col-exact">
          <h4>Our Products</h4>
          <ul class="footer-products-list">
            <li><a href="product-dr-maya.php">Dr. MAYA Pain Relief Oil (Herbal Products)</a></li>
            <li><a href="product-relx-oil.php">Relx Oil (Herbal Products)</a></li>
            <li><a href="product-sleep-8.php">Sleep 8 (Herbal Products)</a></li>
            <li><a href="product-tytus-slim-powder.php">Tytus Slim Powder (Herbal Products)</a></li>
            <li><a href="product-u-clean.php">U Clean &ndash; Herbal Hand Sanitizer (Herbal Products)</a></li>
            <li><a href="product-six-e.php">SIX E (Herbal Products)</a></li>
            <li><a href="product-kaidarya-hair-oil.php">Kaidarya Herbal Hair Oil (Herbal Products)</a></li>
            <li><a href="product-ekhamukhi-oil.php">Ekhamukhi Oil (Herbal Products)</a></li>
          </ul>
        </div>

        <!-- Column 4: Get in Touch -->
        <div class="footer-col-exact">
          <h4>Get in Touch</h4>
          <div class="footer-contact-item">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <div>
              <a href="tel:+919000990005">+91 9000990005</a>
            </div>
          </div>
          <div class="footer-contact-item">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            <div>
              <a href="mailto:products@healinghastha.com">products@healinghastha.com</a>
            </div>
          </div>
          <div class="footer-contact-item">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            <div>
              10/C/1, 1st Floor, Plot No.17, Movva Nest, Nizampet X-Road, Kukatpally, Hyderabad &ndash; 500090, TS
            </div>
          </div>
        </div>

      </div>

      <!-- Trust Micro-Strip -->
      <div class="footer-trust-micro-strip">
        <span>🌿 100% Natural</span> &bull; 
        <span>🇮🇳 Made in India</span> &bull; 
        <span>🔬 Chemical Free</span> &bull; 
        <span>⭐ Trusted by 50,000+</span>
      </div>

      <!-- Footer Bottom Copyright & Legal Links -->
      <div class="footer-bottom-exact">
        <div class="footer-bottom-left">
          &copy; 2026 Healing Hastha Health Private Limited. All rights reserved.<br>
          Designed &amp; developed by <a href="https://gadigitalsolutions.com" target="_blank" rel="noopener" class="dev-link">GA Digital Solutions</a>
        </div>
        <div class="footer-legal-links">
          <a href="https://healinghastha.com/privacy-policy/">Privacy Policy</a>
          <a href="https://healinghastha.com/terms-and-conditions/">Terms &amp; Conditions</a>
          <a href="https://healinghastha.com/refund-returns/">Refund Policy</a>
          <a href="https://healinghastha.com/shipping-policy/">Shipping Policy</a>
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

  <!-- Floating Scroll to Top -->
  <button type="button" class="floating-scrolltop-btn-exact" onclick="window.scrollTo({top:0, behavior:'smooth'})" aria-label="Back to top">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="18 15 12 9 6 15"/></svg>
  </button>


  <script>
    let currentQty = 1;
    const unitPrice = 599;

    function switchPdpImage(src, btn) {
      const mainImg = document.getElementById('mainPdpImage');
      if (mainImg) mainImg.src = src;
      document.querySelectorAll('.thumb-btn').forEach(b => {
        b.classList.remove('active');
        b.style.borderColor = '#cbd5e1';
      });
      if (btn) {
        btn.classList.add('active');
        btn.style.borderColor = 'var(--brand-terracotta, #c86d51)';
      }
    }

            const productId = 2305;
    const productName = "Dr. MAYA Pain Relief Oil";
    const productImg = "https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-1-1024x1024.webp";
    let selectedBundlePrice = null;

    function selectBundle(qty, price, el) {
      currentQty = qty;
      selectedBundlePrice = price;
      
      const options = document.querySelectorAll('.bundle-option');
      options.forEach(opt => opt.classList.remove('active'));
      if (el) {
        el.classList.add('active');
      } else if (options.length >= qty) {
        options[qty - 1].classList.add('active');
      }
      
      const input = document.getElementById('pdpQtyInput');
      if (input) input.value = currentQty;
      
      updatePriceDisplay();
      initReviewsSlider();
    }

    function adjustQty(delta) {
      currentQty = Math.max(1, currentQty + delta);
      const input = document.getElementById('pdpQtyInput');
      if (input) input.value = currentQty;
      updatePriceDisplay();
    }

    function updatePriceDisplay() {
      let displayPrice;
      if (currentQty === 1) {
        displayPrice = unitPrice;
      } else if (currentQty === 2) {
        displayPrice = Math.round(unitPrice * 2 * 0.85);
      } else if (currentQty === 3) {
        displayPrice = Math.round(unitPrice * 3 * 0.80);
      } else {
        displayPrice = Math.round(unitPrice * currentQty * 0.80);
      }
      
      const el = document.getElementById('btnPriceDisplay');
      if (el) el.textContent = displayPrice;
      
      const stickyPrice = document.querySelector('.sticky-price');
      if (stickyPrice) stickyPrice.textContent = '₹' + displayPrice;
      
      const options = document.querySelectorAll('.bundle-option');
      if (options && options.length >= 3) {
        options.forEach(opt => opt.classList.remove('active'));
        if (currentQty === 1) options[0].classList.add('active');
        else if (currentQty === 2) options[1].classList.add('active');
        else if (currentQty === 3) options[2].classList.add('active');
      }
    }

    function addPdpToCart() {
      const cartKey = 'hh_cart';
      let cart = [];
      try {
        cart = JSON.parse(localStorage.getItem(cartKey)) || [];
      } catch (e) {
        cart = [];
      }

      const existingItem = cart.find(item => item.id === productId);
      if (existingItem) {
        window.location.href = 'index.html#cart';
        return;
      }
      
      let pricePerUnit = unitPrice;
      if (currentQty === 2) {
        pricePerUnit = Math.round(unitPrice * 0.85);
      } else if (currentQty >= 3) {
        pricePerUnit = Math.round(unitPrice * 0.80);
      }

      const existing = cart.find(item => item.id === productId);
      if (existing) {
        existing.qty += currentQty;
        existing.price = pricePerUnit;
      } else {
        cart.push({
          id: productId,
          name: productName,
          price: pricePerUnit,
          img: productImg,
          qty: currentQty
        });
      }
      localStorage.setItem(cartKey, JSON.stringify(cart));
      updatePdpBadge();
      window.location.href = 'index.html#cart';
    }

    function updatePdpBadge() {
      try {
        const cart = JSON.parse(localStorage.getItem('hh_cart')) || [];
        const count = cart.reduce((sum, item) => sum + item.qty, 0);
        document.querySelectorAll('[data-cart-badge]').forEach(badge => {
          badge.textContent = count;
          badge.style.display = count > 0 ? 'inline-block' : 'none';
        });

        const inCart = cart.find(item => item.id === productId);
        const pdpCartBtn = document.querySelector('.btn-add-pdp-cart');
        const stickyCartBtn = document.querySelector('.btn-sticky-cart');
        if (pdpCartBtn) {
          if (inCart) {
            pdpCartBtn.classList.add('in-cart');
            pdpCartBtn.innerHTML = `
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
              <span>View Basket (Added)</span>
            `;
            pdpCartBtn.title = "Item is in your basket. Click to view basket.";
          }
        }
        if (stickyCartBtn && inCart) {
          stickyCartBtn.classList.add('in-cart');
          stickyCartBtn.innerHTML = `<span>View Basket (Added)</span>`;
        }
      } catch(e) {}
    }

    
    // Reviews Auto-Scroll Carousel Engine
    let revAutoTimer = null;
    let revIndex = 0;
    let revIsHovered = false;

    function initReviewsSlider() {
      const track = document.getElementById('reviewsSliderTrack');
      const container = document.getElementById('reviewsSliderTrackContainer');
      const dotsContainer = document.getElementById('revDots');
      if (!track || !container) return;

      const cards = track.querySelectorAll('.pdp-review-card');
      const totalCards = cards.length;
      if (totalCards <= 1) return;

      if (dotsContainer) {
        dotsContainer.innerHTML = '';
        cards.forEach((_, idx) => {
          const dot = document.createElement('button');
          dot.type = 'button';
          dot.className = 'rev-dot' + (idx === 0 ? ' active' : '');
          dot.setAttribute('aria-label', 'Go to review ' + (idx + 1));
          dot.addEventListener('click', () => scrollToReview(idx));
          dotsContainer.appendChild(dot);
        });
      }

      container.addEventListener('mouseenter', () => { revIsHovered = true; });
      container.addEventListener('mouseleave', () => { revIsHovered = false; });
      container.addEventListener('touchstart', () => { revIsHovered = true; }, { passive: true });
      container.addEventListener('touchend', () => {
        setTimeout(() => { revIsHovered = false; }, 2000);
      }, { passive: true });

      container.addEventListener('scroll', () => {
        const cardWidth = (cards[0].offsetWidth || 300) + 20;
        const currentPos = container.scrollLeft;
        const activeIdx = Math.round(currentPos / cardWidth);
        updateReviewDots(Math.min(activeIdx, totalCards - 1));
      }, { passive: true });

      startReviewAutoScroll();
    }

    function scrollToReview(idx) {
      const container = document.getElementById('reviewsSliderTrackContainer');
      const track = document.getElementById('reviewsSliderTrack');
      if (!container || !track) return;

      const cards = track.querySelectorAll('.pdp-review-card');
      if (!cards[idx]) return;

      revIndex = idx;
      const targetLeft = cards[idx].offsetLeft - track.offsetLeft;
      container.scrollTo({ left: targetLeft, behavior: 'smooth' });
      updateReviewDots(idx);
    }

    function scrollReviews(direction) {
      const container = document.getElementById('reviewsSliderTrackContainer');
      const track = document.getElementById('reviewsSliderTrack');
      if (!container || !track) return;

      const cards = track.querySelectorAll('.pdp-review-card');
      const total = cards.length;
      if (total === 0) return;

      revIndex = (revIndex + direction + total) % total;
      scrollToReview(revIndex);
    }

    function updateReviewDots(activeIdx) {
      const dots = document.querySelectorAll('.rev-dot');
      dots.forEach((dot, idx) => {
        if (idx === activeIdx) dot.classList.add('active');
        else dot.classList.remove('active');
      });
    }

    function startReviewAutoScroll() {
      if (revAutoTimer) clearInterval(revAutoTimer);
      revAutoTimer = setInterval(() => {
        if (revIsHovered) return;
        const track = document.getElementById('reviewsSliderTrack');
        const container = document.getElementById('reviewsSliderTrackContainer');
        if (!track || !container) return;
        const cards = track.querySelectorAll('.pdp-review-card');
        const total = cards.length;
        if (total <= 1) return;

        if (container.scrollLeft + container.clientWidth >= container.scrollWidth - 20) {
          revIndex = 0;
        } else {
          revIndex = (revIndex + 1) % total;
        }
        scrollToReview(revIndex);
      }, 4000);
    }

    function switchPdpTab(tabId, btn) {
      document.querySelectorAll('.tab-nav-btn').forEach(b => b.classList.remove('active'));
      document.querySelectorAll('.tab-content-panel').forEach(p => p.classList.remove('active'));
      if (btn) btn.classList.add('active');
      const target = document.getElementById('tab-' + tabId);
      if (target) target.classList.add('active');
    }

    function togglePdpFaq(btn) {
      const item = btn.closest('.pdp-faq-item');
      if (item) item.classList.toggle('open');
    }

    document.addEventListener('DOMContentLoaded', () => {
      updatePdpBadge();
      updatePriceDisplay();
      initReviewsSlider();
      if (window.location.hash === '#tab-gallery') {
        const gBtn = document.querySelector('.tab-nav-btn[onclick*="gallery"]');
        if (gBtn) switchPdpTab('gallery', gBtn);
      }
    }
    );
    if (document.readyState !== 'loading') {
      initReviewsSlider();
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

  const mobToggleBtn = document.getElementById('mobile-menu-open-btn');
  if (mobToggleBtn) {
    mobToggleBtn.addEventListener('click', openMobileNav);
  }

</script>

  <!-- Shared Cart Drawer Overlay & Panel -->
  <div class="cart-drawer-overlay" id="cartDrawerOverlay" onclick="closeCart()"></div>
  <div class="cart-drawer" id="cartDrawer">
    <div class="cart-drawer-header">
      <h3>Your Remedies Basket</h3>
      <button type="button" class="cart-drawer-close" onclick="closeCart()">&times;</button>
    </div>
    <div class="cart-free-shipping-bar" id="cartFreeShippingBar">
      <div class="free-shipping-text" id="freeShippingText">
        <span>🚚 Orders above <strong>₹500</strong> get <strong>FREE Delivery</strong></span>
      </div>
      <div class="free-shipping-progress">
        <div class="free-shipping-progress-fill" id="freeShippingFill" style="width: 0%;"></div>
      </div>
    </div>
    <div class="cart-drawer-body" id="cartDrawerItems">
      <div style="text-align: center; color: var(--text-muted); padding: 40px 0;">
        <p>Your basket is currently empty.</p>
        <p style="font-size: 13px; margin-top: 6px;">Add a formulation to order direct or choose pharmacy delivery.</p>
      </div>
    </div>
    <div class="cart-drawer-footer">
      <div class="cart-total-row">
        <span>Subtotal:</span>
        <span id="cartSubtotal">₹0</span>
      </div>
      <a href="checkout.php" class="btn-checkout-direct">Proceed to Direct Checkout →</a>
      <a href="our-products.php" class="btn-continue-shopping">← Browse All Products</a>
    </div>
  </div>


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

    function togglePdpFaq(btn) {
      const item = btn.closest('.pdp-faq-item');
      if (!item) return;
      const wasOpen = item.classList.contains('open');
      document.querySelectorAll('.pdp-faq-item').forEach(el => el.classList.remove('open'));
      if (!wasOpen) item.classList.add('open');
    }
    window.togglePdpFaq = togglePdpFaq;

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
