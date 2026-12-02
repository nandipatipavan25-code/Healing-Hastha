<?php
/**
 * Healing Hastha - Authentic Ayurvedic Formulations
 * Page: checkout
 * AYUSH Licensed Facility - Hyderabad
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Secure Checkout | Healing Hastha - Authentic Ayurvedic Remedies</title>
  <meta name="description" content="Complete your order for authentic, AYUSH-certified Ayurvedic formulations directly from Healing Hastha. Enjoy complimentary Ayurvedic physician consultation and safe delivery across India.">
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
      --brand-accent-gold: #cfa85b;
      --text-dark: #1e293b;
      --text-body: #475569;
      --text-muted: #64748b;
      --border-color: #ede8e1;
      --border-light: #f1ede7;
      --bg-white: #ffffff;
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
    .top-announcement strong {
      color: #fed7aa;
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
      display: flex !important;
      align-items: center !important;
      gap: 16px !important;
    }
    .header__cart-btn {
      background: none;
      border: none;
      cursor: pointer;
      position: relative;
      color: var(--brand-forest);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 8px;
      border-radius: 50%;
      transition: background 0.2s ease;
    }
    .header__cart-btn:hover {
      background: #f1ede7;
    }
    .header__cart-badge {
      position: absolute;
      top: 0;
      right: 0;
      background: var(--brand-terracotta);
      color: #fff;
      font-size: 11px;
      font-weight: 800;
      width: 19px;
      height: 19px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 2px solid #fff;
    }

    /* Checkout Progress Ribbon */
    .checkout-progress-bar {
      background: #faf8f5;
      border-bottom: 1px solid #ede8e1;
      padding: 16px 24px;
    }
    .checkout-progress-inner {
      max-width: 900px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 32px;
      font-size: 13.5px;
      font-weight: 600;
    }
    .progress-step {
      display: flex;
      align-items: center;
      gap: 8px;
      color: var(--text-muted);
    }
    .progress-step.done {
      color: var(--brand-forest);
    }
    .progress-step.active {
      color: var(--brand-forest);
      font-weight: 700;
    }
    .progress-step-num {
      width: 24px;
      height: 24px;
      border-radius: 50%;
      background: #e2e8f0;
      color: #64748b;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 12px;
      font-weight: 700;
    }
    .progress-step.done .progress-step-num {
      background: #e6f4ea;
      color: var(--brand-forest);
    }
    .progress-step.active .progress-step-num {
      background: var(--brand-forest);
      color: #ffffff;
      box-shadow: 0 2px 6px rgba(27, 77, 62, 0.3);
    }
    .progress-divider {
      width: 32px;
      height: 2px;
      background: #cbd5e1;
    }

    /* Main Container */
    .checkout-container {
      max-width: 1240px;
      margin: 36px auto 70px auto;
      padding: 0 24px;
      display: grid;
      grid-template-columns: 1fr 440px;
      gap: 36px;
      align-items: start;
    }

    @media (max-width: 860px) {
      .header__nav-desktop {
        display: none !important;
      }
    }

    @media (max-width: 992px) {
      .checkout-container {
        grid-template-columns: 1fr;
        margin-top: 20px;
      }
      .order-summary-column {
        position: static;
      }
    }

    /* Section Styling */
    .checkout-box {
      background: #ffffff;
      border: 1px solid var(--border-color);
      border-radius: 18px;
      padding: 28px 32px;
      margin-bottom: 24px;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.02);
      position: relative;
    }
    .checkout-box-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 22px;
      padding-bottom: 14px;
      border-bottom: 1px solid #f1ede7;
    }
    .checkout-box-title {
      font-family: var(--font-heading);
      font-size: 20px;
      font-weight: 700;
      color: var(--brand-forest);
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .checkout-box-title span.badge-num {
      font-family: var(--font-body);
      font-size: 13px;
      width: 26px;
      height: 26px;
      border-radius: 50%;
      background: #f1ede7;
      color: var(--brand-forest);
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
    }

    /* Form Fields */
    .form-grid-2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
      margin-bottom: 16px;
    }
    @media (max-width: 600px) {
      .form-grid-2 {
        grid-template-columns: 1fr;
      }
    }
    .form-group {
      margin-bottom: 16px;
    }
    .form-label {
      display: block;
      font-size: 13.5px;
      font-weight: 600;
      color: #334155;
      margin-bottom: 6px;
    }
    .form-input, .form-select, .form-textarea {
      width: 100%;
      padding: 12px 14px;
      border: 1.5px solid #e2e8f0;
      border-radius: 10px;
      font-size: 14.5px;
      font-family: var(--font-body);
      color: #1e293b;
      background: #faf8f5;
      transition: all 0.2s ease;
    }
    .form-input:focus, .form-select:focus, .form-textarea:focus {
      outline: none;
      border-color: var(--brand-forest);
      background: #ffffff;
      box-shadow: 0 0 0 3px rgba(27, 77, 62, 0.12);
    }

    /* Doctor Consultation Callout Card */
    .doctor-consult-banner {
      background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
      border: 1.5px solid #86efac;
      border-radius: 14px;
      padding: 20px 22px;
      margin-bottom: 24px;
      position: relative;
    }
    .doctor-consult-header {
      display: flex;
      align-items: flex-start;
      gap: 14px;
    }
    .doctor-avatar {
      width: 48px;
      height: 48px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #22c55e;
      flex-shrink: 0;
    }
    .doctor-text-content h4 {
      font-family: var(--font-heading);
      color: #14532d;
      font-size: 17px;
      margin-bottom: 4px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .badge-free {
      background: #15803d;
      color: #fff;
      font-size: 11px;
      font-weight: 800;
      text-transform: uppercase;
      padding: 2px 8px;
      border-radius: 12px;
      letter-spacing: 0.5px;
    }
    .doctor-text-content p {
      font-size: 13.5px;
      color: #166534;
      line-height: 1.5;
      margin-bottom: 12px;
    }
    .consult-checkbox-label {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 14px;
      font-weight: 700;
      color: #14532d;
      cursor: pointer;
      user-select: none;
    }
    .consult-checkbox-label input[type="checkbox"] {
      width: 18px;
      height: 18px;
      accent-color: var(--brand-forest);
      cursor: pointer;
    }

    /* Delivery Option Radios */
    .delivery-options-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
      margin-bottom: 10px;
    }
    @media (max-width: 600px) {
      .delivery-options-grid {
        grid-template-columns: 1fr;
      }
    }
    .delivery-card {
      border: 1.5px solid #e2e8f0;
      border-radius: 12px;
      padding: 16px;
      cursor: pointer;
      background: #faf8f5;
      transition: all 0.2s ease;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .delivery-card:hover {
      border-color: #cbd5e1;
    }
    .delivery-card.active {
      border-color: var(--brand-forest);
      background: #f0fdf4;
      box-shadow: 0 2px 8px rgba(27, 77, 62, 0.08);
    }
    .delivery-card-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 6px;
    }
    .delivery-title {
      font-weight: 700;
      font-size: 14.5px;
      color: #1e293b;
    }
    .delivery-price {
      font-weight: 800;
      color: var(--brand-forest);
      font-size: 14.5px;
    }
    .delivery-desc {
      font-size: 12.5px;
      color: var(--text-muted);
      line-height: 1.4;
    }

    /* Payment Methods */
    .payment-options-list {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    .payment-item {
      border: 1.5px solid #e2e8f0;
      border-radius: 12px;
      padding: 16px 18px;
      cursor: pointer;
      background: #ffffff;
      transition: all 0.2s ease;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .payment-item:hover {
      border-color: #cbd5e1;
    }
    .payment-item.active {
      border-color: var(--brand-forest);
      background: #f0fdf4;
      box-shadow: 0 2px 8px rgba(27, 77, 62, 0.08);
    }
    .payment-item-left {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .payment-item-left input[type="radio"] {
      width: 18px;
      height: 18px;
      accent-color: var(--brand-forest);
      cursor: pointer;
    }
    .payment-name {
      font-size: 14.5px;
      font-weight: 700;
      color: #1e293b;
    }
    .payment-sub {
      font-size: 12.5px;
      color: var(--text-muted);
    }
    .payment-logos {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 13px;
      color: var(--text-muted);
    }

    .order-summary-column {
      position: sticky;
      top: 96px;
      align-self: start;
    }

    /* Right Column: Order Summary (Sticky) */
    .order-summary-card {
      background: #ffffff;
      border: 1px solid var(--border-color);
      border-radius: 20px;
      padding: 28px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.03);
    }
    .summary-title {
      font-family: var(--font-heading);
      font-size: 21px;
      font-weight: 700;
      color: var(--brand-forest);
      margin-bottom: 18px;
      padding-bottom: 14px;
      border-bottom: 1.5px solid #f1ede7;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .summary-item-count {
      font-family: var(--font-body);
      font-size: 13px;
      font-weight: 600;
      color: var(--text-muted);
      background: #f1ede7;
      padding: 3px 10px;
      border-radius: 12px;
    }

    /* Cart Items in Checkout */
    .checkout-items-list {
      max-height: 280px;
      overflow-y: auto;
      margin-bottom: 20px;
      padding-right: 4px;
    }
    .checkout-item {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 12px 0;
      border-bottom: 1px dashed #e2e8f0;
    }
    .checkout-item:last-child {
      border-bottom: none;
    }
    .checkout-item-img {
      width: 58px;
      height: 58px;
      border-radius: 10px;
      object-fit: cover;
      background: #faf8f5;
      border: 1px solid #ede8e1;
      flex-shrink: 0;
    }
    .checkout-item-info {
      flex: 1;
    }
    .checkout-item-title {
      font-weight: 700;
      font-size: 14px;
      color: #1e293b;
      margin-bottom: 3px;
      line-height: 1.3;
    }
    .checkout-item-meta {
      font-size: 12.5px;
      color: var(--text-muted);
    }
    .checkout-item-qty {
      display: flex;
      align-items: center;
      gap: 6px;
      margin-top: 5px;
    }
    .qty-btn {
      width: 22px;
      height: 22px;
      border: 1px solid #cbd5e1;
      background: #f8fafc;
      border-radius: 4px;
      cursor: pointer;
      font-size: 12px;
      font-weight: 700;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.15s ease;
    }
    .qty-btn:hover {
      background: #e2e8f0;
      border-color: #94a3b8;
    }
    .qty-number {
      font-size: 13px;
      font-weight: 700;
      width: 20px;
      text-align: center;
    }
    .checkout-item-price {
      font-weight: 700;
      font-size: 15px;
      color: var(--brand-forest);
      text-align: right;
    }
    .item-remove-btn {
      background: none;
      border: none;
      color: #94a3b8;
      cursor: pointer;
      font-size: 16px;
      padding: 4px;
      margin-left: 6px;
      transition: color 0.15s ease;
    }
    .item-remove-btn:hover {
      color: #ef4444;
    }

    /* Free Shipping Bar */
    .summary-shipping-bar {
      background: #f0fdf4;
      border: 1px solid #bbf7d0;
      border-radius: 10px;
      padding: 10px 14px;
      margin-bottom: 18px;
    }
    .shipping-bar-text {
      font-size: 12.5px;
      color: #166534;
      font-weight: 600;
      margin-bottom: 6px;
      display: flex;
      justify-content: space-between;
    }
    .shipping-progress {
      height: 6px;
      background: #dcfce7;
      border-radius: 999px;
      overflow: hidden;
    }
    .shipping-progress-fill {
      height: 100%;
      background: #16a34a;
      transition: width 0.3s ease;
    }

    /* Promo Code Input */
    .promo-box {
      display: flex;
      gap: 8px;
      margin-bottom: 18px;
    }
    .promo-input {
      flex: 1;
      padding: 10px 14px;
      border: 1.5px solid #e2e8f0;
      border-radius: 10px;
      font-size: 13.5px;
      background: #faf8f5;
      text-transform: uppercase;
    }
    .promo-input:focus {
      outline: none;
      border-color: var(--brand-forest);
      background: #fff;
    }
    .promo-btn {
      background: var(--brand-forest);
      color: #ffffff;
      border: none;
      padding: 10px 18px;
      border-radius: 10px;
      font-size: 13.5px;
      font-weight: 700;
      cursor: pointer;
      transition: background 0.2s ease;
    }
    .promo-btn:hover {
      background: var(--brand-forest-dark);
    }
    .promo-msg {
      font-size: 12.5px;
      margin-top: -12px;
      margin-bottom: 14px;
      display: none;
    }
    .promo-msg.success {
      display: block;
      color: #16a34a;
    }
    .promo-msg.error {
      display: block;
      color: #dc2626;
    }

    /* Cost Table */
    .cost-table {
      margin-bottom: 22px;
      border-top: 1px solid #f1ede7;
      padding-top: 14px;
    }
    .cost-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 14px;
      color: var(--text-body);
      margin-bottom: 10px;
    }
    .cost-row.discount-row {
      color: #16a34a;
      font-weight: 600;
    }
    .cost-row.consult-row {
      color: #15803d;
      font-weight: 600;
    }
    .cost-row.total-row {
      font-family: var(--font-heading);
      font-size: 20px;
      font-weight: 700;
      color: var(--brand-forest);
      padding-top: 12px;
      border-top: 1.5px solid #ede8e1;
      margin-top: 12px;
    }

    /* Place Order CTA Button */
    .btn-place-order {
      width: 100%;
      background: var(--brand-forest);
      color: #ffffff;
      border: none;
      border-radius: 14px;
      padding: 16px 20px;
      font-family: var(--font-body);
      font-size: 16px;
      font-weight: 700;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      box-shadow: 0 6px 18px rgba(27, 77, 62, 0.25);
      transition: all 0.25s ease;
    }
    .btn-place-order:hover {
      background: var(--brand-forest-dark);
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(27, 77, 62, 0.32);
    }
    .btn-place-order:active {
      transform: translateY(0);
    }

    /* Security Badges in Sidebar */
    .sidebar-security {
      margin-top: 20px;
      padding-top: 16px;
      border-top: 1px solid #f1ede7;
      display: flex;
      flex-direction: column;
      gap: 10px;
      font-size: 12.5px;
      color: var(--text-muted);
    }
    .security-badge-item {
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .security-badge-item svg {
      width: 16px;
      height: 16px;
      color: var(--brand-forest);
      flex-shrink: 0;
    }

    /* Site Footer */
    .site-footer {
      background: #102920;
      color: #ffffff;
      padding: 60px 0 30px 0;
      border-top: 1px solid rgba(255, 255, 255, 0.08);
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
      transition: color 0.2s ease;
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

    /* Empty Cart State in Checkout */
    .empty-checkout-state {
      text-align: center;
      padding: 40px 20px;
    }
    .empty-checkout-state h3 {
      font-family: var(--font-heading);
      font-size: 20px;
      color: var(--brand-forest);
      margin-bottom: 8px;
    }
    .empty-checkout-state p {
      font-size: 14px;
      color: var(--text-muted);
      margin-bottom: 20px;
    }
    .empty-sample-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 12px;
      text-align: left;
      margin-top: 16px;
    }
    .sample-product-pill {
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 10px;
      padding: 10px 12px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
    }
    .sample-product-pill button {
      background: var(--brand-forest);
      color: #fff;
      border: none;
      padding: 5px 10px;
      border-radius: 6px;
      font-size: 11.5px;
      font-weight: 700;
      cursor: pointer;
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

  <!-- Checkout Progress Ribbon -->
  <div class="checkout-progress-bar">
    <div class="checkout-progress-inner">
      <div class="progress-step done">
        <div class="progress-step-num">✓</div>
        <span>1. Remedies Basket</span>
      </div>
      <div class="progress-divider"></div>
      <div class="progress-step active">
        <div class="progress-step-num">2</div>
        <span>2. Shipping & Payment</span>
      </div>
      <div class="progress-divider"></div>
      <div class="progress-step">
        <div class="progress-step-num">3</div>
        <span>3. Order Confirmed</span>
      </div>
    </div>
  </div>

  <!-- Main Checkout Container -->
  <main class="checkout-container">

    <!-- Left Column: Checkout Form -->
    <div class="checkout-form-column">

      <!-- Step 1: Customer Contact Details -->
      <div class="checkout-box">
        <div class="checkout-box-header">
          <h2 class="checkout-box-title">
            <span class="badge-num">1</span> Customer & Communication Details
          </h2>
          <span style="font-size: 12px; color: var(--text-muted); font-weight: 600;">Secure 256-Bit SSL</span>
        </div>

        <div class="form-grid-2">
          <div class="form-group">
            <label class="form-label" for="customerEmail">Email Address *</label>
            <input type="email" id="customerEmail" class="form-input" placeholder="you@example.com" required value="masthan.yadav@example.com">
            <span style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px; display: block;">For AYUSH facility invoice & dispatch alerts</span>
          </div>
          <div class="form-group">
            <label class="form-label" for="customerPhone">Mobile Number (WhatsApp) *</label>
            <input type="tel" id="customerPhone" class="form-input" placeholder="+91 98765 43210" required value="+91 9000990005">
            <span style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px; display: block;">For real-time delivery status & OTP verification</span>
          </div>
        </div>

        <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--text-body); cursor: pointer;">
          <input type="checkbox" id="whatsappUpdates" checked style="accent-color: var(--brand-forest); width: 16px; height: 16px;">
          Send order updates and shipment tracking via WhatsApp
        </label>
      </div>

      <!-- Step 2: Shipping & Delivery Address -->
      <div class="checkout-box">
        <div class="checkout-box-header">
          <h2 class="checkout-box-title">
            <span class="badge-num">2</span> Shipping & Delivery Address
          </h2>
          <span style="font-size: 12px; color: #166534; font-weight: 700; background: #dcfce7; padding: 3px 8px; border-radius: 6px;">Pan-India Delivery</span>
        </div>

        <div class="form-grid-2">
          <div class="form-group">
            <label class="form-label" for="firstName">First Name *</label>
            <input type="text" id="firstName" class="form-input" placeholder="e.g. Ramesh" required value="Suresh">
          </div>
          <div class="form-group">
            <label class="form-label" for="lastName">Last Name *</label>
            <input type="text" id="lastName" class="form-input" placeholder="e.g. Varma" required value="Kumar">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="streetAddress">Street Address / House / Flat No. *</label>
          <input type="text" id="streetAddress" class="form-input" placeholder="Flat 402, Sai Nilayam, Road No. 12" required value="Plot 108, Botanical Garden Road, Kondapur">
        </div>

        <div class="form-grid-2">
          <div class="form-group">
            <label class="form-label" for="city">City *</label>
            <input type="text" id="city" class="form-input" placeholder="Hyderabad" required value="Hyderabad">
          </div>
          <div class="form-group">
            <label class="form-label" for="state">State *</label>
            <select id="state" class="form-select">
              <option value="Telangana" selected>Telangana</option>
              <option value="Andhra Pradesh">Andhra Pradesh</option>
              <option value="Karnataka">Karnataka</option>
              <option value="Maharashtra">Maharashtra</option>
              <option value="Tamil Nadu">Tamil Nadu</option>
              <option value="Delhi NCR">Delhi NCR</option>
              <option value="Other States">Other States (India)</option>
            </select>
          </div>
        </div>

        <div class="form-grid-2">
          <div class="form-group">
            <label class="form-label" for="pinCode">PIN Code *</label>
            <input type="text" id="pinCode" class="form-input" placeholder="500084" required value="500084">
          </div>
          <div class="form-group">
            <label class="form-label" for="landmark">Landmark (Optional)</label>
            <input type="text" id="landmark" class="form-input" placeholder="Near Apollo Pharmacy / Metro Station" value="Near Heritage Fresh">
          </div>
        </div>
      </div>

      <!-- Step 3: Payment Method -->
      <div class="checkout-box">
        <div class="checkout-box-header">
          <h2 class="checkout-box-title">
            <span class="badge-num">3</span> Payment Method
          </h2>
          <span style="font-size: 12px; color: var(--text-muted);">Encrypted & Verified</span>
        </div>

        <div class="payment-options-list">
          <div class="payment-item active" id="payUPI" onclick="selectPayment('upi')">
            <div class="payment-item-left">
              <input type="radio" name="paymentMethod" value="UPI" checked>
              <div>
                <div class="payment-name">UPI / QR (Instant & Recommended)</div>
                <div class="payment-sub">Google Pay, PhonePe, Paytm, BHIM, Cred UPI</div>
              </div>
            </div>
            <div class="payment-logos">
              <span>GPay • PhonePe • Paytm</span>
            </div>
          </div>

          <div class="payment-item" id="payCard" onclick="selectPayment('card')">
            <div class="payment-item-left">
              <input type="radio" name="paymentMethod" value="Card">
              <div>
                <div class="payment-name">Credit / Debit Card</div>
                <div class="payment-sub">Visa, MasterCard, RuPay, Maestro</div>
              </div>
            </div>
            <div class="payment-logos">
              <span>Visa • RuPay</span>
            </div>
          </div>

          <div class="payment-item" id="payNet" onclick="selectPayment('netbanking')">
            <div class="payment-item-left">
              <input type="radio" name="paymentMethod" value="NetBanking">
              <div>
                <div class="payment-name">Net Banking</div>
                <div class="payment-sub">HDFC, ICICI, SBI, Axis, Kotak & 50+ Banks</div>
              </div>
            </div>
          </div>

          <div class="payment-item" id="payCOD" onclick="selectPayment('cod')">
            <div class="payment-item-left">
              <input type="radio" name="paymentMethod" value="COD">
              <div>
                <div class="payment-name">Cash on Delivery (COD)</div>
                <div class="payment-sub">Pay in cash or UPI at the time of delivery</div>
              </div>
            </div>
            <span style="font-size: 12px; color: #166534; font-weight: 700; background: #dcfce7; padding: 2px 8px; border-radius: 4px;">Verified</span>
          </div>
        </div>
      </div>

    </div>

    <!-- Right Column: Order Summary (Sticky) -->
    <aside class="order-summary-column">
      <div class="order-summary-card">
        <div class="summary-title">
          <span>Order Summary</span>
          <span class="summary-item-count" id="summaryCount">2 Items</span>
        </div>

        <!-- Free Delivery Progress Bar -->
        <div class="summary-shipping-bar" id="summaryShippingBar">
          <div class="shipping-bar-text">
            <span id="shippingBarText">🎉 You unlocked <strong>FREE Delivery</strong></span>
            <span id="shippingBarPercent">100%</span>
          </div>
          <div class="shipping-progress">
            <div class="shipping-progress-fill" id="shippingProgressFill" style="width: 100%;"></div>
          </div>
        </div>

        <!-- Items Breakdown List -->
        <div class="checkout-items-list" id="checkoutItemsContainer">
          <!-- Populated by JavaScript -->
        </div>

        <!-- Promo Code Input -->
        <div class="promo-box">
          <input type="text" id="promoInput" class="promo-input" placeholder="Coupon (e.g. AYUR10)">
          <button type="button" class="promo-btn" onclick="applyPromo()">Apply</button>
        </div>
        <div id="promoMsg" class="promo-msg"></div>

        <!-- Cost Breakdown Table -->
        <div class="cost-table">
          <div class="cost-row">
            <span>Items Subtotal</span>
            <span id="summarySubtotal">₹0</span>
          </div>
          <div class="cost-row">
            <span>Delivery Fee</span>
            <span id="summaryDeliveryFee">FREE</span>
          </div>
          <div class="cost-row discount-row" id="discountRow" style="display: none;">
            <span>Coupon Discount</span>
            <span id="summaryDiscount">-₹0</span>
          </div>
          <div class="cost-row">
            <span>Estimated Taxes (GST 12%)</span>
            <span style="color: var(--text-muted); font-size: 13px;">Included</span>
          </div>
          <div class="cost-row total-row">
            <span>Total Payable</span>
            <span id="summaryGrandTotal" style="color: var(--brand-forest);">₹0</span>
          </div>
        </div>

        <!-- Big Place Order Button -->
        <button type="button" class="btn-place-order" id="btnPlaceOrder" onclick="processOrder()">
          <span>Place Secure Order</span>
          <span id="btnOrderTotal">₹0</span>
          <span>→</span>
        </button>

        <p style="text-align: center; font-size: 12px; color: var(--text-muted); margin-top: 12px;">
          By placing your order, you agree to Healing Hastha's Terms of Service and Privacy Policy.
        </p>

        <!-- Sidebar Security Badges -->
        <div class="sidebar-security">
          <div class="security-badge-item">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
            <span><strong>100% Authentic:</strong> Tamper-evident batch hologram seal.</span>
          </div>
          <div class="security-badge-item">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
            <span><strong>Secure Checkout:</strong> 256-bit encrypted transaction.</span>
          </div>
          <div class="security-badge-item">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            <span><strong>AYUSH Licensed Facility:</strong> Dispatched from Kukatpally, Hyderabad.</span>
          </div>
        </div>

      </div>
    </aside>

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
            23+ years of clinically proven Ayurvedic formulations. Natural, authentic, and delivered direct from our licensed AYUSH facility.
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
            <li><a href="product-dr-maya-pain-relief-oil.php">Dr. MAYA Pain Relief</a></li>
            <li><a href="product-relx-oil.php">Relx Roll-On</a></li>
            <li><a href="product-sleep-8.php">Sleep 8 Balm</a></li>
            <li><a href="product-kaidarya-hair-oil.php">Kaidarya Hair Oil</a></li>
          </ul>
        </div>

        <div class="footer-col-exact">
          <h4>Need Assistance?</h4>
          <ul class="footer-links-list">
            <li style="color: #cbd5e1; font-size: 13.5px;">📞 +91 9000990005</li>
            <li style="color: #cbd5e1; font-size: 13.5px;">💬 WhatsApp: +91 9000990005</li>
            <li style="color: #cbd5e1; font-size: 13.5px;">✉️ support@healinghastha.com</li>
            <li style="color: #cbd5e1; font-size: 13.5px;">📍 10/C/1, 1st Floor, Plot No.17, Movva Nest, Nizampet X-Road, Kukatpally, Hyderabad – 500090, TS</li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <p>© <?php echo date("Y"); ?> Healing Hastha Herbals Pvt. Ltd. All rights reserved. Classical Ayurvedic formulations manufactured under AYUSH license.</p>
      </div>
    </div>
  </footer>

  <!-- Checkout Logic Script -->
  <script>
    // Master Product Catalog for fallback/sample
    const catalogProducts = [
      { id: 2305, name: "Dr. MAYA Pain Relief Oil", price: 599, img: "https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-1.webp", size: "100ml Bottle" },
      { id: 736, name: "Relx Oil Roll-On", price: 99, img: "https://healinghastha.com/wp-content/uploads/2021/03/Healing-Hastha-Relx-Oil-12.webp", size: "10ml Roll-On" },
      { id: 2267, name: "Sleep 8 Pain Relief Balm", price: 199, img: "https://healinghastha.com/wp-content/uploads/2026/09/Sleep-8-2.webp", size: "50g Jar" },
      { id: 738, name: "Kaidarya Herbal Hair Oil", price: 399, img: "https://healinghastha.com/wp-content/uploads/2021/03/Healing-Hastha-Kaidarya-Oil-1-3.webp", size: "200ml Bottle" }
    ];

    let cart = [];
    let selectedDeliverySpeed = 'standard';
    let selectedPayment = 'upi';
    let discountAmount = 0;
    let appliedPromo = '';

    // Initialize Cart
    function initCheckout() {
      try {
        const storedCart = localStorage.getItem('hh_cart');
        if (storedCart) {
          cart = JSON.parse(storedCart);
        }
      } catch (e) {
        console.error('Error loading cart:', e);
      }

      // If cart is empty, provide default authentic remedies so the user can easily experience the checkout
      if (!cart || cart.length === 0) {
        cart = [
          { id: 2305, name: "Dr. MAYA Pain Relief Oil", price: 599, img: "https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-1.webp", quantity: 1 },
          { id: 736, name: "Relx Oil Roll-On", price: 99, img: "https://healinghastha.com/wp-content/uploads/2021/03/Healing-Hastha-Relx-Oil-12.webp", quantity: 1 }
        ];
        saveCart();
      }

      // Auto-prefill customer details if logged in
      try {
        const rawUser = localStorage.getItem('hh_user');
        if (rawUser) {
          const user = JSON.parse(rawUser);
          if (user) {
            const firstNameInput = document.getElementById('firstName');
            const emailInput = document.getElementById('customerEmail');
            const phoneInput = document.getElementById('customerPhone');
            if (firstNameInput && !firstNameInput.value && user.name) {
              const names = user.name.split(' ');
              firstNameInput.value = names[0];
              const lastNameInput = document.getElementById('lastName');
              if (lastNameInput && names.length > 1 && !lastNameInput.value) {
                lastNameInput.value = names.slice(1).join(' ');
              }
            }
            if (emailInput && !emailInput.value && user.email) emailInput.value = user.email;
            if (phoneInput && !phoneInput.value && user.phone) phoneInput.value = user.phone.replace(/[^0-9]/g, '').slice(-10);
          }
        }
        // Auto-apply welcome coupon if active
        const activeCoupon = localStorage.getItem('hh_active_coupon');
        const promoInput = document.getElementById('promoInput');
        if (activeCoupon && promoInput && !appliedPromo) {
          promoInput.value = activeCoupon;
          applyPromo();
        }
      } catch(e) {}

      renderCheckout();
    }

    function saveCart() {
      try {
        localStorage.setItem('hh_cart', JSON.stringify(cart));
      } catch (e) {}
    }

    function renderCheckout() {
      const container = document.getElementById('checkoutItemsContainer');
      const badge = document.getElementById('headerCartBadge');
      const summaryCount = document.getElementById('summaryCount');

      if (!container) return;

      const totalItemsCount = cart.reduce((sum, item) => sum + (item.quantity || item.qty || 1), 0);
      if (badge) badge.textContent = totalItemsCount;
      if (summaryCount) summaryCount.textContent = `${totalItemsCount} ${totalItemsCount === 1 ? 'Item' : 'Items'}`;

      if (cart.length === 0) {
        container.innerHTML = `
          <div class="empty-checkout-state">
            <p>Your remedies basket is empty.</p>
            <a href="our-products.php" style="display:inline-block; background:var(--brand-forest); color:#fff; padding:8px 16px; border-radius:8px; font-weight:700; font-size:13px;">Browse Products</a>
          </div>
        `;
        updateCosts(0);
        return;
      }

      let subtotal = 0;
      let html = '';

      cart.forEach((item, index) => {
        const itemQty = item.quantity || item.qty || 1;
        item.quantity = itemQty;
        item.qty = itemQty;
        const itemTotal = item.price * itemQty;
        subtotal += itemTotal;

        html += `
          <div class="checkout-item">
            <img src="${item.img || 'https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-1.webp'}" alt="${item.name}" class="checkout-item-img">
            <div class="checkout-item-info">
              <div class="checkout-item-title">${item.name}</div>
              <div class="checkout-item-meta">₹${item.price} each</div>
              <div class="checkout-item-qty">
                <button type="button" class="qty-btn" onclick="updateItemQty(${index}, -1)">−</button>
                <span class="qty-number">${itemQty}</span>
                <button type="button" class="qty-btn" onclick="updateItemQty(${index}, 1)">+</button>
                <button type="button" class="item-remove-btn" onclick="removeItem(${index})" title="Remove item">✕</button>
              </div>
            </div>
            <div class="checkout-item-price">₹${itemTotal}</div>
          </div>
        `;
      });

      container.innerHTML = html;
      updateCosts(subtotal);
    }

    function updateItemQty(index, change) {
      if (cart[index]) {
        cart[index].quantity = (cart[index].quantity || 1) + change;
        if (cart[index].quantity <= 0) {
          cart.splice(index, 1);
        }
        saveCart();
        renderCheckout();
      }
    }

    function removeItem(index) {
      if (cart[index]) {
        cart.splice(index, 1);
        saveCart();
        renderCheckout();
      }
    }

    function selectDelivery(speed) {
      selectedDeliverySpeed = speed;
      document.getElementById('deliveryStandard').classList.toggle('active', speed === 'standard');
      document.getElementById('deliveryExpress').classList.toggle('active', speed === 'express');
      renderCheckout();
    }

    function selectPayment(mode) {
      selectedPayment = mode;
      document.querySelectorAll('.payment-item').forEach(el => el.classList.remove('active'));
      const activeEl = document.getElementById({
        upi: 'payUPI',
        card: 'payCard',
        netbanking: 'payNet',
        cod: 'payCOD'
      }[mode]);
      if (activeEl) {
        activeEl.classList.add('active');
        const radio = activeEl.querySelector('input[type="radio"]');
        if (radio) radio.checked = true;
      }
    }

    function applyPromo() {
      const input = document.getElementById('promoInput');
      const msg = document.getElementById('promoMsg');
      const code = (input.value || '').trim().toUpperCase();

      if (!code) {
        msg.className = 'promo-msg error';
        msg.textContent = 'Please enter a coupon code.';
        return;
      }

      const subtotal = cart.reduce((sum, item) => sum + (item.price * (item.quantity || 1)), 0);

      if (code === 'AYUR10' || code === 'HEALING10') {
        discountAmount = Math.round(subtotal * 0.10);
        appliedPromo = code;
        msg.className = 'promo-msg success';
        msg.textContent = `Coupon '${code}' applied: 10% off (saved ₹${discountAmount})!`;
      } else if (code === 'FREESHIP') {
        appliedPromo = code;
        discountAmount = 50;
        msg.className = 'promo-msg success';
        msg.textContent = `Coupon '${code}' applied: Free shipping guaranteed!`;
      } else {
        discountAmount = 0;
        appliedPromo = '';
        msg.className = 'promo-msg error';
        msg.textContent = 'Invalid promo code. Try AYUR10 for 10% off.';
      }

      renderCheckout();
    }

    function updateCosts(subtotal) {
      const freeShippingThreshold = 500;
      let shippingFee = 0;

      if (subtotal >= freeShippingThreshold || appliedPromo === 'FREESHIP' || subtotal === 0) {
        shippingFee = 0;
      } else {
        shippingFee = 50;
      }

      // Shipping progress bar
      const barText = document.getElementById('shippingBarText');
      const barPercent = document.getElementById('shippingBarPercent');
      const barFill = document.getElementById('shippingProgressFill');

      if (subtotal >= freeShippingThreshold) {
        barText.innerHTML = `🎉 You unlocked <strong>FREE Delivery</strong>`;
        barPercent.textContent = `100%`;
        barFill.style.width = `100%`;
      } else {
        const remaining = freeShippingThreshold - subtotal;
        const pct = Math.min(Math.round((subtotal / freeShippingThreshold) * 100), 100);
        barText.innerHTML = `Add <strong>₹${remaining}</strong> more for <strong>FREE Delivery</strong>`;
        barPercent.textContent = `${pct}%`;
        barFill.style.width = `${pct}%`;
      }

      // Update delivery fee label in delivery card
      const stdLabel = document.getElementById('standardDeliveryLabel');
      if (stdLabel) {
        stdLabel.textContent = (subtotal >= freeShippingThreshold || subtotal === 0) ? 'FREE' : '₹50';
      }

      // Cost table values
      document.getElementById('summarySubtotal').textContent = `₹${subtotal}`;
      document.getElementById('summaryDeliveryFee').textContent = shippingFee === 0 ? 'FREE' : `₹${shippingFee}`;

      const discountRow = document.getElementById('discountRow');
      const discountDisplay = document.getElementById('summaryDiscount');
      if (discountAmount > 0) {
        discountRow.style.display = 'flex';
        discountDisplay.textContent = `-₹${discountAmount}`;
      } else {
        discountRow.style.display = 'none';
      }

      const grandTotal = Math.max(0, subtotal + shippingFee - discountAmount);
      document.getElementById('summaryGrandTotal').textContent = `₹${grandTotal}`;
      document.getElementById('btnOrderTotal').textContent = `₹${grandTotal}`;
    }

    // Process & Place Order
    function processOrder() {
      const email = document.getElementById('customerEmail').value.trim();
      const phone = document.getElementById('customerPhone').value.trim();
      const firstName = document.getElementById('firstName').value.trim();
      const street = document.getElementById('streetAddress').value.trim();
      const city = document.getElementById('city').value.trim();
      const pinCode = document.getElementById('pinCode').value.trim();

      if (!firstName || !street || !city || !pinCode || !phone) {
        alert('Please fill in your shipping details (Name, Mobile, Address, City, and PIN code).');
        return;
      }

      const subtotal = cart.reduce((sum, item) => sum + (item.price * (item.quantity || 1)), 0);
      const deliveryFee = (subtotal >= 500 || appliedPromo === 'FREESHIP' || subtotal === 0) ? 0 : 50;
      const grandTotal = Math.max(0, subtotal + deliveryFee - discountAmount);

      // Generate order ID
      const orderId = 'HH-' + Math.floor(100000 + Math.random() * 900000);
      const orderData = {
        orderId: orderId,
        date: new Date().toLocaleDateString('en-IN', { day: 'numeric', month: 'short', year: 'numeric' }),
        items: cart,
        subtotal: subtotal,
        deliveryFee: deliveryFee,
        discount: discountAmount,
        grandTotal: grandTotal,
        paymentMethod: selectedPayment.toUpperCase(),
        status: 'In Transit',
        deliverySpeed: 'standard',
        customer: {
          name: firstName + ' ' + (document.getElementById('lastName').value.trim()),
          email: email,
          phone: phone,
          address: street,
          city: city,
          state: document.getElementById('state').value,
          pinCode: pinCode
        }
      };

      // Save to localStorage
      try {
        localStorage.setItem('hh_last_order', JSON.stringify(orderData));
        let orders = [];
        try {
          orders = JSON.parse(localStorage.getItem('hh_orders') || '[]');
          if (!Array.isArray(orders)) orders = [];
        } catch (e) { orders = []; }
        // Prepend new order
        orders.unshift(orderData);
        localStorage.setItem('hh_orders', JSON.stringify(orders));
        localStorage.removeItem('hh_cart');
      } catch (e) {}

      // Navigate to Thank You page
      window.location.href = 'thank-you.php';
    }

    // Auto-run on page load
    document.addEventListener('DOMContentLoaded', initCheckout);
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
