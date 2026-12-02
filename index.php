<?php
/**
 * Healing Hastha - Authentic Ayurvedic Formulations
 * Page: index
 * AYUSH Licensed Facility - Hyderabad
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Healing Hastha Health | 20 Years of Nature. Now in Your Hands.</title>
  <meta name="description" content="Experience the power of Ayurvedic healing with our 100% natural herbal products, formulated by Dr. Masthan Yadav with 30+ years of clinical expertise.">
  <link rel="icon" href="https://healinghastha.com/wp-content/uploads/2021/03/cropped-favicon-32x32.jpg" sizes="32x32">
  <link rel="icon" href="https://healinghastha.com/wp-content/uploads/2021/03/cropped-favicon-192x192.jpg" sizes="192x192">
  <link rel="apple-touch-icon" href="https://healinghastha.com/wp-content/uploads/2021/03/cropped-favicon-180x180.jpg">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 Grid Utilities & Live Theme CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="live-style.css">

  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <style>
    /* Restore Authentic Live Website Hero Styling & Perfect Viewport Scaling */
    .hero {
      position: relative !important;
      min-height: calc(100vh - 78px) !important;
      height: auto !important;
      padding: clamp(16px, 2.5vh, 36px) 0 !important;
      display: flex !important;
      align-items: center !important;
      overflow: hidden !important;
      box-sizing: border-box !important;
    }
    .hero__carousel-indicators-top {
      display: none !important;
    }
    .hero__carousel-stage {
      height: clamp(340px, 44vh, 440px) !important;
      min-height: clamp(340px, 44vh, 440px) !important;
      margin-bottom: 0.75rem !important;
      position: relative !important;
      width: 100% !important;
      perspective: 1000px !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
    }
    
    /* Lock hero product card scale, proportions, and clarity */
    .carousel-3d-card {
      width: clamp(262px, 34vh, 339px) !important;
      height: clamp(340px, 44vh, 440px) !important;
      aspect-ratio: 285 / 370 !important;
    }
    .carousel-3d-card img {
      width: 100% !important;
      height: 100% !important;
      object-fit: cover !important;
      image-rendering: -webkit-optimize-contrast !important;
    }

    .carousel-3d-card {
      width: clamp(262px, 34vh, 339px) !important;
      height: clamp(340px, 44vh, 440px) !important;
      margin-left: calc(-1 * clamp(262px, 34vh, 339px) / 2) !important;
      border-radius: 20px !important;
      position: absolute !important;
      left: 50% !important;
      bottom: 0 !important;
    }

    .hero-product-slider .info-pane h3,
    .hero-product-slider h3.h1,
    .hero-product-slider h3.h2,
    .hero__carousel-info-container h3,
    .hero__product-title {
      font-size: clamp(20px, 2.4vw, 30px) !important;
      line-height: 1.2 !important;
      margin-bottom: 0.35rem !important;
    }
    .hero__carousel-info-container {
      min-height: auto !important;
      display: flex !important;
      flex-direction: column !important;
      align-items: center !important;
      gap: 0.6rem !important;
      width: 100% !important;
    }
    .hero__carousel-info-container p,
    .hero__product-desc {
      font-size: 13px !important;
      line-height: 1.45 !important;
      max-width: 360px !important;
      margin: 0 auto 0.6rem auto !important;
      opacity: 0.85 !important;
    }
    .hero__carousel-info-container a {
      padding: 7px 22px !important;
      font-size: 13px !important;
      border-radius: 9999px !important;
    }
    .hero__carousel-controls {
      display: flex !important;
      gap: 0.75rem !important;
      justify-content: center !important;
      margin-top: 0.35rem !important;
    }
    .hero__carousel-btn {
      width: 36px !important;
      height: 36px !important;
    }

    /* Left Content Responsiveness */
    .hero__title {
      font-size: clamp(34px, 3.8vw, 56px) !important;
      line-height: 1.15 !important;
      margin-bottom: 1rem !important;
    }
    .hero__description {
      font-size: clamp(14px, 1.25vw, 16.5px) !important;
      line-height: 1.55 !important;
      margin-bottom: 1.25rem !important;
    }
    .hero__actions {
      display: flex !important;
      justify-content: flex-start !important;
      align-items: center !important;
      flex-wrap: wrap !important;
      margin-bottom: 1.5rem !important;
      gap: 0.85rem !important;
    }
    @media (max-width: 991px) {
      .hero__actions {
        justify-content: center !important;
      }
    }
    .hero__btn-primary, .hero__btn-secondary {
      padding: 0.65rem 1.6rem !important;
      font-size: 14px !important;
    }
    .hero__badges-grid {
      gap: 0.75rem !important;
      margin-bottom: 1rem !important;
    }
    .hero__badge-card {
      width: clamp(72px, 7vw, 92px) !important;
      padding: 0.35rem 0.2rem !important;
      background: transparent !important;
      border: none !important;
      box-shadow: none !important;
    }
    .founder__metric-card {
      background: transparent !important;
      border: none !important;
      box-shadow: none !important;
      border-radius: 0 !important;
      padding: 1rem 0.75rem !important;
      text-align: center !important;
    }
    .founder__metric-card:hover {
      transform: none !important;
      box-shadow: none !important;
    }
    .hero__badge-icon-wrapper {
      width: 38px !important;
      height: 38px !important;
      margin-bottom: 0.35rem !important;
    }
    .hero__badge-icon {
      width: 17px !important;
      height: 17px !important;
    }
    .hero__badge-text {
      font-size: 10px !important;
    }
    .hero__inline-badges {
      gap: 1rem !important;
      font-size: 11.5px !important;
    }
    .founder__title, .home-knowledge__title, .home-testimonials__title {
      font-size: clamp(24px, 3.2vw, 34px) !important;
      line-height: 1.25 !important;
      font-family: var(--font-display, 'Playfair Display', serif) !important;
    }
    .founder__bio-lead {
      font-size: 17.5px !important;
      line-height: 1.6 !important;
      color: var(--brand-forest);
      font-weight: 700;
    }
    .index-about {
      font-size: 14.5px !important;
      line-height: 1.7 !important;
      margin-bottom: 12px !important;
      color: var(--text-body, #334155) !important;
    }
    .founder__quote-text {
      font-size: 16.5px !important;
      line-height: 1.5 !important;
      font-style: italic;
    }
    .home-knowledge__card-title {
      font-size: 16.5px !important;
      line-height: 1.4 !important;
    }
    .home-testimonials__text {
      font-size: 14.5px !important;
      line-height: 1.65 !important;
    }
    .reveal {
      opacity: 1 !important;
      transform: none !important;
      visibility: visible !important;
    }

    /* Header Navigation Desktop Pill Bar & Active Pill Style */
    .header__nav-desktop {
      display: none;
    }
    @media (min-width: 992px) {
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
        display: none !important; /* Replaced underline with active pill capsule */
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
    }

    .mobile-nav-item.active {
      background: var(--brand-forest, #1b4d3e) !important;
      color: #ffffff !important;
      border-radius: 9999px !important;
      font-weight: 700 !important;
      padding: 10px 18px !important;
    }

    /* Catalog Section Custom Controls & Card Styles */
    .catalog-controls-section {
      background: #faf8f5;
      padding: 36px 0 20px 0;
      border-top: 1px solid #ede8e1;
    }
    .catalog-filter-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 16px;
    }
    .filter-pills-group {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
    }
    .filter-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 8px 16px;
      border-radius: 9999px;
      border: 1px solid #dcd7cf;
      background: #ffffff;
      color: #334155;
      font-size: 13.5px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .filter-pill:hover:not(.active) {
      border-color: var(--brand-forest, #1b4d3e);
      color: var(--brand-forest, #1b4d3e);
      background: #f8faf8;
      transform: translateY(-1px);
    }
    .filter-pill.active {
      background: var(--brand-forest, #1b4d3e) !important;
      border-color: var(--brand-forest, #1b4d3e) !important;
      color: #ffffff !important;
      box-shadow: 0 6px 16px rgba(27, 77, 62, 0.22) !important;
      transform: translateY(-1px);
    }
    .filter-pill.active::before {
      content: "✓";
      font-size: 12px;
      font-weight: 800;
      color: #a7f3d0;
      margin-right: 1px;
    }
    .filter-pill.active .filter-pill-icon {
      background: #ffffff !important;
      padding: 3px 8px !important;
      border-radius: 9999px !important;
      height: 24px !important;
      max-height: 24px !important;
      max-width: 72px !important;
      box-sizing: border-box !important;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.16) !important;
    }
    .filter-pill .pill-count {
      font-size: 11px;
      padding: 1px 6px;
      border-radius: 10px;
      background: rgba(0, 0, 0, 0.08);
      transition: all 0.2s ease;
    }
    .filter-pill.active .pill-count {
      background: rgba(255, 255, 255, 0.25);
      color: #ffffff;
    }
    .condition-quick-pill {
      cursor: pointer;
      font-size: 12px;
      font-weight: 700;
      padding: 5px 12px;
      border-radius: 20px;
      transition: all 0.2s ease;
    }
    .condition-quick-pill:hover {
      transform: translateY(-1px);
      box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    }
    .condition-quick-pill.active {
      background: var(--brand-forest, #1b4d3e) !important;
      color: #ffffff !important;
      border-color: var(--brand-forest, #1b4d3e) !important;
      box-shadow: 0 2px 10px rgba(27, 77, 62, 0.25) !important;
      transform: translateY(-1px);
    }
    .search-input-wrap {
      position: relative;
      min-width: 280px;
    }
    .search-input-wrap .search-icon {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: #94a3b8;
    }
    .search-input {
      width: 100%;
      padding: 9px 16px 9px 40px;
      border-radius: 9999px;
      border: 1px solid #dcd7cf;
      background: #ffffff;
      font-size: 13.5px;
      outline: none;
      transition: border-color 0.2s ease;
    }
    .search-input:focus {
      border-color: var(--brand-forest, #1b4d3e);
      box-shadow: 0 0 0 3px rgba(27, 77, 62, 0.1);
    }

    /* Products Grid Section - Compact & Unified Product Cards */
    .products-grid-section {
      background: #faf8f5;
      padding: 10px 0 36px 0;
    }
    .products-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px;
    }
    @media (max-width: 992px) {
      .products-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
      }
    }
    @media (max-width: 580px) {
      .products-grid {
        grid-template-columns: 1fr;
        gap: 12px;
      }
    }
    .product-card {
      background: #ffffff;
      border-radius: 16px;
      border: 1px solid #ede8e1;
      padding: 13px 13px 11px 13px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
      transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
      box-sizing: border-box;
      height: 100%;
    }
    .product-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 14px 30px rgba(27, 77, 62, 0.08);
      border-color: #dcd3c6;
    }
    .card-media-box {
      display: block !important;
      margin-bottom: 8px;
    }
    .card-media-link {
      display: flex;
      align-items: center;
      justify-content: center;
      background: #fbf9f6;
      border-radius: 12px;
      overflow: hidden;
      aspect-ratio: 1 / 1;
      padding: 8px;
      text-decoration: none;
      border: 1px solid #f1ede7;
      transition: all 0.28s ease;
      position: relative;
    }
    .card-media-link img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .product-card:hover .card-media-link img {
      transform: scale(1.06);
    }
    .card-mini-gallery-strip {
      display: flex !important;
      align-items: center;
      justify-content: space-between;
      padding: 4px 2px 0 2px;
    }
    .card-mini-thumb {
      cursor: pointer;
      border-radius: 6px;
      transition: transform 0.15s ease, border-color 0.15s ease;
    }
    .card-mini-thumb:hover {
      transform: scale(1.1);
    }
    .product-tagline {
      display: -webkit-box !important;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      font-size: 13.5px !important;
      color: #64748b;
      line-height: 1.5;
      margin-bottom: 8px;
      min-height: 41px;
    }
    .card-body {
      padding: 0 !important;
      display: flex;
      flex-direction: column;
      flex-grow: 1;
      justify-content: flex-start;
    }
    .product-title {
      font-size: 21px !important;
      font-weight: 700;
      color: var(--brand-forest, #1b4d3e);
      margin: 6px 0 8px 0;
      line-height: 1.28;
      font-family: var(--font-display, serif);
      min-height: 54px;
      display: flex;
      align-items: center;
    }
    .product-title a {
      font-size: inherit !important;
      line-height: inherit !important;
      font-family: inherit !important;
      font-weight: inherit !important;
      color: inherit;
      text-decoration: none;
      transition: color 0.2s ease;
    }
    .product-title a:hover {
      color: var(--brand-terracotta, #c86d51);
    }
    .price-row {
      display: flex;
      align-items: baseline;
      justify-content: space-between;
      gap: 6px;
      margin-top: auto;
      margin-bottom: 8px;
      padding-top: 8px;
      border-top: 1px dashed #e8e3dc;
    }
    .current-price {
      font-size: 22px !important;
      font-weight: 800;
      color: var(--brand-forest, #1b4d3e);
    }
    .taxes-note {
      font-size: 12px !important;
      color: #78716c;
      white-space: nowrap;
    }
    .card-actions-hub {
      margin-top: 0;
    }
    .card-action-buttons {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 6px;
      margin-bottom: 0;
    }
    .btn-view-product {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 4px;
      padding: 0 8px;
      height: 38px;
      border-radius: 9px;
      background: #ffffff;
      border: 1.5px solid #cbd5e1;
      color: #334155;
      font-size: 13px !important;
      font-weight: 700;
      text-decoration: none;
      transition: all 0.2s ease;
      white-space: nowrap;
      box-sizing: border-box;
    }
    .btn-view-product:hover {
      border-color: var(--brand-forest, #1b4d3e);
      color: var(--brand-forest, #1b4d3e);
      background: #f8fafc;
    }
    .btn-add-cart-primary,
    .btn-card-add-cart {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 5px;
      padding: 0 8px;
      height: 38px;
      border-radius: 9px;
      background: var(--brand-terracotta, #E27D60);
      border: none;
      color: #ffffff;
      font-size: 13px !important;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.2s ease;
      box-shadow: 0 3px 10px rgba(192, 108, 82, 0.25);
      white-space: nowrap;
      text-decoration: none;
      box-sizing: border-box;
    }
    .btn-add-cart-primary:hover,
    .btn-card-add-cart:hover {
      background: var(--brand-terracotta-dark, #a8543b);
      transform: translateY(-1px);
      box-shadow: 0 5px 14px rgba(192, 108, 82, 0.35);
    }
    .btn-add-cart-primary.in-cart {
      background: var(--brand-forest, #1b4d3e);
      color: #ffffff;
    }
    
    /* Retailer Channel Strip */
    .retail-channels-box {
      background: #fafaf9;
      border: 1px solid #e7e5e4;
      border-radius: 9px;
      padding: 5px 8px;
      margin-top: 6px;
      min-height: 46px;
      box-sizing: border-box;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .retail-channels-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 3px;
      gap: 4px;
    }
    .retail-channels-title {
      font-size: 10px;
      font-weight: 700;
      color: #57534e;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      white-space: nowrap;
    }
    .btn-where-to-buy-link {
      font-size: 10px;
      color: var(--brand-terracotta, #E27D60);
      font-weight: 700;
      text-decoration: underline;
      background: none;
      border: none;
      cursor: pointer;
      padding: 0;
      white-space: nowrap;
    }
    .retail-buttons-group {
      display: flex;
      flex-wrap: nowrap;
      gap: 4px;
      width: 100%;
    }
    .btn-retailer-chip {
      flex: 1 1 0;
      min-width: 0;
      padding: 3px 6px;
      border-radius: 6px;
      font-size: 10px;
      font-weight: 700;
      text-decoration: none;
      text-align: center;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 3px;
      border: 1px solid transparent;
      transition: all 0.2s ease;
      white-space: nowrap;
      height: 24px;
      box-sizing: border-box;
      overflow: hidden;
    }
    .btn-retailer-chip.apollo span.chip-brand-name,
    .btn-retailer-chip.medplus span.chip-brand-name,
    .btn-retailer-chip.amazon span.chip-brand-name {
      display: none;
    }
    .btn-retailer-chip img.chip-logo {
      height: 14px;
      width: auto;
      max-width: 58px;
      object-fit: contain;
      display: block;
      margin: 0 auto;
      flex-shrink: 0;
    }
    .btn-retailer-chip.apollo {
      background: #e6f6f4;
      color: #0f3a30;
      border-color: #99f6e4;
    }
    .btn-retailer-chip.apollo:hover {
      background: #d1fae5;
      color: #0f3a30;
      border-color: #027668;
      transform: translateY(-1px);
      box-shadow: 0 2px 8px rgba(2, 118, 104, 0.16);
    }
    .btn-retailer-chip.medplus {
      background: #fde8e8;
      color: #881337;
      border-color: #fecaca;
    }
    .btn-retailer-chip.medplus:hover {
      background: #fee2e2;
      color: #881337;
      border-color: #e53935;
      transform: translateY(-1px);
      box-shadow: 0 2px 8px rgba(229, 57, 53, 0.16);
    }
    .btn-retailer-chip.amazon {
      background: #fffbeb;
      color: #78350f;
      border-color: #fde68a;
    }
    .btn-retailer-chip.amazon:hover {
      background: #fef3c7;
      color: #78350f;
      border-color: #d97706;
      transform: translateY(-1px);
      box-shadow: 0 2px 8px rgba(217, 119, 6, 0.16);
    }
    .btn-retailer-chip.direct-only {
      background: #f0fdf4;
      color: #166534;
      border-color: #bbf7d0;
      width: 100%;
    }
    .delivery-options-trigger {
      font-size: 11.5px;
      color: #64748b;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding-top: 8px;
      border-top: 1px dashed #e2e8f0;
    }

    /* Cart Drawer Strict Styling */
    .cart-drawer-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.5);
      backdrop-filter: blur(2px);
      z-index: 9998;
      display: none;
      opacity: 0;
      transition: opacity 0.3s ease;
    }
    .cart-drawer-overlay.active {
      display: block;
      opacity: 1;
    }
    .cart-drawer {
      position: fixed;
      top: 0;
      right: 0;
      width: 100%;
      max-width: 420px;
      height: 100%;
      background: #ffffff;
      z-index: 9999;
      box-shadow: -4px 0 24px rgba(0, 0, 0, 0.25);
      display: flex;
      flex-direction: column;
      transform: translateX(100%);
      transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .cart-drawer.active {
      transform: translateX(0);
    }
    .cart-drawer-header {
      background: var(--brand-forest, #1b4d3e) !important;
      color: #ffffff !important;
      padding: 20px 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .cart-drawer-header h3 {
      color: #ffffff !important;
      font-family: var(--font-display, 'Playfair Display', serif) !important;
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
      background: var(--brand-forest, #1b4d3e) !important;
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

    /* Strict Partner & Retailer Logo Sizing */
    .filter-pill-icon {
      height: 18px !important;
      max-height: 18px !important;
      max-width: 60px !important;
      width: auto !important;
      object-fit: contain !important;
      display: inline-block !important;
      vertical-align: middle !important;
    }
    .chip-logo {
      height: 16px !important;
      max-height: 16px !important;
      max-width: 55px !important;
      width: auto !important;
      object-fit: contain !important;
      display: inline-block !important;
      vertical-align: middle !important;
    }
    .apollo-chip-logo, .apollo-filter .filter-pill-icon {
      height: 18px !important;
      max-height: 18px !important;
      max-width: 60px !important;
      object-fit: contain !important;
    }
    .medplus-chip-logo, .medplus-filter .filter-pill-icon {
      height: 15px !important;
      max-height: 15px !important;
      max-width: 65px !important;
      object-fit: contain !important;
    }
    .amazon-chip-logo, .amazon-filter .filter-pill-icon {
      height: 14px !important;
      max-height: 14px !important;
      max-width: 50px !important;
      object-fit: contain !important;
    }

    /* Force Home Testimonials Visible & Horizontal Auto-Scroll Marquee */
    .home-testimonials {
      display: block !important;
      visibility: visible !important;
      opacity: 1 !important;
      overflow: hidden !important;
    }
    .home-testimonials__marquee {
      position: relative;
      width: 100%;
      overflow: hidden;
      padding: 8px 0 12px;
      -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 4%, #000 96%, transparent 100%);
      mask-image: linear-gradient(to right, transparent 0%, #000 4%, #000 96%, transparent 100%);
    }
    .home-testimonials__track {
      display: flex !important;
      flex-wrap: nowrap !important;
      align-items: stretch !important;
      gap: 24px !important;
      width: max-content !important;
      animation: homeTestimonialsScroll 42s linear infinite;
      will-change: transform;
    }
    .home-testimonials__marquee:hover .home-testimonials__track {
      animation-play-state: paused;
    }
    .home-testimonials__slide {
      flex: 0 0 360px !important;
      width: 360px !important;
      display: flex !important;
    }
    .home-testimonials__slide .home-testimonials__card {
      width: 100% !important;
      height: 100% !important;
      display: flex !important;
      flex-direction: column !important;
      justify-content: space-between !important;
    }
    @keyframes homeTestimonialsScroll {
      0% { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }
    @media (max-width: 640px) {
      .home-testimonials__slide {
        flex: 0 0 300px !important;
        width: 300px !important;
      }
      .home-testimonials__track {
        gap: 16px !important;
      }
    }
    @media (prefers-reduced-motion: reduce) {
      .home-testimonials__track {
        animation: none !important;
      }
      .home-testimonials__marquee {
        overflow-x: auto !important;
      }
    }
    /* Omnichannel Pharmacy & Online Platforms Trust Ribbon */
    .omnichannel-trust-ribbon {
      background: transparent;
      border: none;
      border-bottom: 1px solid #e8e2d9;
      border-radius: 0;
      padding: 0 0 20px 0;
      margin-top: 0;
      margin-bottom: 22px;
      position: relative;
      z-index: 20;
      box-shadow: none;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 24px;
    }
    .trust-ribbon-text {
      flex: 1 1 auto;
      min-width: 280px;
    }
    .partner-logos-row {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      align-items: center;
      gap: 12px;
      flex: 0 0 auto;
    }
    .partner-logo-pill {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 8px 14px;
      height: 48px;
      border-radius: 10px;
      border: 1px solid #e2e8f0;
      background: #ffffff;
      text-decoration: none;
      transition: all 0.25s ease;
      box-sizing: border-box;
      white-space: nowrap;
      cursor: pointer;
    }
    .partner-logo-pill:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 14px rgba(0,0,0,0.08);
    }
    .partner-logo-pill.apollo {
      border-color: #bbf7d0;
      background: #e6f6f4;
    }
    .partner-logo-pill.medplus {
      border-color: #fecaca;
      background: #fde8e8;
    }
    .partner-logo-pill.amazon {
      border-color: #fde68a;
      background: #fffbeb;
    }
    @media (max-width: 992px) {
      .omnichannel-trust-ribbon {
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
        padding: 20px;
      }
      .partner-logos-row {
        width: 100%;
        grid-template-columns: repeat(3, 1fr);
      }
    }
    @media (max-width: 680px) {
      .partner-logos-row {
        grid-template-columns: 1fr;
      }
    }

  
    /* Founder Bio Section Below Products */
    .founder-bio-section {
      background: #faf8f5;
      padding: 56px 0;
      border-top: 1px solid #ede8e1;
      border-bottom: 1px solid #ede8e1;
    }

    .founder-bio-card {
      background: transparent;
      border-radius: 0;
      border: none;
      box-shadow: none;
      padding: 16px 0;
      display: grid;
      grid-template-columns: 220px 1fr;
      gap: 36px;
      align-items: center;
      max-width: 1040px;
      margin: 0 auto;
    }

    @media (max-width: 768px) {
      .founder-bio-card {
        grid-template-columns: 1fr;
        padding: 28px 20px;
        text-align: center;
        gap: 20px;
      }
    }

    .founder-photo-wrap {
      position: relative;
      text-align: center;
    }

    .founder-photo {
      width: 195px;
      height: 195px;
      border-radius: 50%;
      object-fit: cover;
      object-position: top center;
      border: 4px solid #ffffff;
      box-shadow: 0 8px 24px rgba(27, 77, 62, 0.15);
      background: #e8f0ec;
      display: inline-block;
    }

    .founder-exp-badge {
      position: absolute;
      bottom: 4px;
      right: 12px;
      background: var(--brand-forest, #1b4d3e);
      color: #ffffff;
      font-size: 11px;
      font-weight: 800;
      padding: 5px 12px;
      border-radius: 9999px;
      border: 2px solid #ffffff;
      box-shadow: 0 4px 10px rgba(0,0,0,0.15);
      white-space: nowrap;
    }

    .founder-content-wrap .founder-eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 11.5px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: var(--brand-terracotta, #E27D60);
      margin-bottom: 8px;
    }

    .founder-content-wrap h3 {
      font-family: var(--font-heading, 'Playfair Display', serif);
      letter-spacing: -0.01em;
      font-size: 24px;
      font-weight: 700;
      color: var(--brand-forest, #1b4d3e);
      margin: 0 0 12px 0;
      line-height: 1.3;
    }

    .founder-bio-text {
      font-size: 14.5px;
      line-height: 1.65;
      color: #4a453e;
      margin-bottom: 12px;
    }

    .founder-action-link {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-size: 14.5px;
      font-weight: 700;
      color: var(--brand-terracotta, #E27D60);
      text-decoration: none;
      transition: all 0.2s ease;
      margin-top: 4px;
    }

    .founder-action-link:hover {
      color: var(--brand-forest, #1b4d3e);
      transform: translateX(4px);
    }

  
    /* Universal Section & Container Alignment (1300px Grid Symmetry) */
    .hh-container {
      max-width: 1300px !important;
      margin-left: auto !important;
      margin-right: auto !important;
      padding-left: 1.5rem !important;
      padding-right: 1.5rem !important;
      width: 100% !important;
      box-sizing: border-box !important;
    }


    /* Perfect Horizontal Centering of Hero Split & Products in Green Background */
    @media (min-width: 992px) {
      .hero__container-main {
        max-width: 100% !important;
        width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
        display: flex !important;
        align-items: center !important;
      }
      .hero__left-content {
        width: 50% !important;
        padding-left: max(5vw, calc((100vw - 1280px) / 2 + 24px)) !important;
        padding-right: 3rem !important;
        margin-bottom: 0 !important;
        box-sizing: border-box !important;
      }
      .hero__right-carousel {
        width: 50% !important;
        padding: 0 !important;
        margin: 0 !important;
        box-sizing: border-box !important;
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
      }
      .hero-carousel-wrapper {
        width: 100% !important;
        max-width: 580px !important;
        margin: 0 auto !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
      }
      .hero__carousel-stage {
        width: 100% !important;
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
      }
    }
    @media (max-width: 991px) {
      .hero__container-main {
        max-width: 100% !important;
        padding-left: 1.5rem !important;
        padding-right: 1.5rem !important;
        width: 100% !important;
        box-sizing: border-box !important;
      }
      .hero__left-content {
        width: 100% !important;
        padding: 0 !important;
        margin-bottom: 2.5rem !important;
      }
      .hero__right-carousel {
        width: 100% !important;
        padding: 0 !important;
      }
    }

    /* Products Grid: 3 Equal Columns on Desktop */
    .products-grid {
      display: grid !important;
      grid-template-columns: repeat(3, 1fr) !important;
      gap: 16px !important;
      width: 100% !important;
    }
    @media (max-width: 992px) {
      .products-grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 14px !important;
      }
    }
    @media (max-width: 580px) {
      .products-grid {
        grid-template-columns: 1fr !important;
        gap: 12px !important;
      }
    }

    /* FAQ Section Alignment & Card Styles */
    .catalog-faq-section {
      background: #ffffff;
      border-top: 1px solid #ede8e1;
      padding: 64px 0 72px 0;
    }
    .faq-header {
      text-align: center;
      max-width: 760px;
      margin: 0 auto 36px auto;
    }
    .faq-header h2 {
      font-family: var(--font-heading, 'Playfair Display', serif);
      font-size: clamp(26px, 3.2vw, 34px);
      color: var(--brand-forest, #1b4d3e);
      margin-bottom: 10px;
      font-weight: 700;
    }
    .faq-header p {
      font-size: 15px;
      color: var(--text-muted, #64748b);
      line-height: 1.6;
      margin: 0;
    }
    .faq-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
      margin-bottom: 48px;
    }
    @media (max-width: 768px) {
      .faq-grid {
        grid-template-columns: 1fr;
        gap: 16px;
      }
    }
    .faq-card {
      background: transparent;
      border: none;
      border-bottom: 1px solid #e8e2d9;
      border-radius: 0;
      padding: 18px 8px;
      transition: all 0.2s ease;
      display: flex;
      flex-direction: column;
    }
    .faq-card:hover {
      box-shadow: none;
      border-color: var(--brand-terracotta, #E27D60);
      transform: none;
    }
    .faq-card h4 {
      font-family: var(--font-heading, 'Playfair Display', serif);
      font-size: 18px !important;
      font-weight: 700;
      color: var(--brand-forest, #1b4d3e);
      margin-bottom: 10px;
      line-height: 1.4;
    }
    .faq-card p {
      font-size: 14.5px !important;
      color: var(--text-body, #4a453e);
      line-height: 1.6;
      margin: 0;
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
        <a href="index.php" class="nav-link-custom active">Home</a>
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
      <a href="index.php" class="mobile-nav-item active">🏠 Home</a>
      <a href="our-products.php" class="mobile-nav-item">🌿 Our Herbal Products</a>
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
      <a href="index.php" class="mobile-nav-item active">🏠 Home</a>
      <a href="our-products.php" class="mobile-nav-item">🌿 Our Herbal Products</a>
      <a href="our-story.php" class="mobile-nav-item">🩺 Our Story (Dr. Masthan)</a>
      <a href="knowledge-hub.php" class="mobile-nav-item">📖 Knowledge Hub</a>
      <a href="orders.php" class="mobile-nav-item">📦 My Orders</a>
      <a href="contact-us.php" class="mobile-nav-item">📞 Contact Us</a>
          <a href="login.php" class="mobile-nav-item" id="mobileAccountLink">👤 Sign In / Register</a>
</nav>
  </aside>

  <!-- Live 3D Hero Section -->
  <section class="hero">

    <!-- Backgrounds -->

    <div class="hero__bg-left">

      <!-- Decorative blurry backdrops -->

      <div class="hero__background-effects">

        <div class="hero__blur-circle-1"></div>

        <div class="hero__blur-circle-2"></div>

      </div>

    </div>

    <div class="hero__bg-right"></div>



    <!-- Content Container (Max width 1300px) -->

    <div class="hero__container-main">

      

      <!-- Left Hero Content -->

      <div class="hero__left-content">

        <div class="hero__header">

          <!-- Text animations -->

          <h1 class="hero__title reveal active">

            20 Years of<br>Nature. Now in<br>Your Hands.

          </h1>

        </div>



        <p class="hero__description reveal active">

          Experience the power of Ayurvedic healing with<br>

          our 100% natural herbal products, formulated by<br>

          Dr. Masthan Yadav with 30+ years of clinical<br>

          expertise.

        </p>



        <div class="hero__actions reveal active">

          <a href="#products" class="btn-brand-terracotta hero__btn-primary">Shop Now</a>

          <a href="our-story.php" class="btn-outline-brand-forest hero__btn-secondary">Learn More</a>

        </div>



        <!-- Large Badges grid -->

        <div class="hero__badges-grid reveal active">

          <div class="hero__badge-card">

            <div class="hero__badge-icon-wrapper hero__badge-icon-wrapper--success">

              <i data-lucide="leaf" class="hero__badge-icon hero__badge-icon--success"></i>

            </div>

            <span class="hero__badge-text">100%<br>Natural</span>

          </div>

          

          <div class="hero__badge-card">

            <div class="hero__badge-icon-wrapper hero__badge-icon-wrapper--primary">

              <i data-lucide="shield" class="hero__badge-icon hero__badge-icon--primary"></i>

            </div>

            <span class="hero__badge-text">100%<br>Safe</span>

          </div>

          

          <div class="hero__badge-card">

            <div class="hero__badge-icon-wrapper hero__badge-icon-wrapper--success">

              <i data-lucide="sprout" class="hero__badge-icon hero__badge-icon--success"></i>

            </div>

            <span class="hero__badge-text">100%<br>Vegetarian</span>

          </div>

          

          <div class="hero__badge-card">

            <div class="hero__badge-icon-wrapper hero__badge-icon-wrapper--warning">

              <i data-lucide="award" class="hero__badge-icon hero__badge-icon--warning"></i>

            </div>

            <span class="hero__badge-text">Best<br>Quality</span>

          </div>

        </div>



        <!-- Small inline badges -->

        <div class="hero__inline-badges reveal active">

          <div class="hero__inline-badge">

            <i data-lucide="leaf" class="hero__inline-badge-icon text-success"></i>

            <span>100% Herbal</span>

          </div>

          <div class="hero__inline-badge">

            <i data-lucide="shield" class="hero__inline-badge-icon text-primary"></i>

            <span>Paraben Free</span>

          </div>

          <div class="hero__inline-badge">

            <i data-lucide="award" class="hero__inline-badge-icon text-warning"></i>

            <span>GMP Certified</span>

          </div>

          <div class="hero__inline-badge">

            <i data-lucide="droplet" class="hero__inline-badge-icon text-info"></i>

            <span>Chemical Free</span>

          </div>

        </div>

      </div>



      <!-- Right pane (Carousel) -->

      <div class="hero__right-carousel reveal active" style="animation-delay: 0.4s;">

        <div class="hero-carousel-wrapper">

          

          <!-- Indicators above carousel -->

          <div class="hero__carousel-indicators-top">

              <div data-carousel-indicators style="display: flex; gap: 0.5rem; justify-content: center; min-height: 8px;">

                                                      <button class="indicator-pill" aria-label="Go to slide 1" style="width: 36px; background-color: transparent;">

                                              <div class="indicator-progress" style="width: 100%; height: 100%; border-radius: 3px; background: linear-gradient(90deg, #E27D60, #C7E9D0);"></div>

                                          </button>

                                      <button class="indicator-pill" aria-label="Go to slide 2" style="width: 8px; background-color: rgba(255,255,255,0.2);">

                                          </button>

                                      <button class="indicator-pill" aria-label="Go to slide 3" style="width: 8px; background-color: rgba(255,255,255,0.2);">

                                          </button>

                                      <button class="indicator-pill" aria-label="Go to slide 4" style="width: 8px; background-color: rgba(255,255,255,0.2);">

                                          </button>

                                      <button class="indicator-pill" aria-label="Go to slide 5" style="width: 8px; background-color: rgba(255,255,255,0.2);">

                                          </button>

                                      <button class="indicator-pill" aria-label="Go to slide 6" style="width: 8px; background-color: rgba(255,255,255,0.2);">

                                          </button>

                                      <button class="indicator-pill" aria-label="Go to slide 7" style="width: 8px; background-color: rgba(255,255,255,0.2);">

                                          </button>

                                      <button class="indicator-pill" aria-label="Go to slide 8" style="width: 8px; background-color: rgba(255,255,255,0.2);">

                                          </button>

                                                </div>

          </div>



          <!-- Carousel Stage with active card pre-rendered for instant painting & zero CLS -->

          <div data-carousel-stage class="hero__carousel-stage">

                          <div class="carousel-3d-card" data-index="0" style="z-index: 10; opacity: 1; transform: translate3d(0px, 0, 0px) scale(1) rotateY(0deg);">

                <div class="w-100 h-100 position-relative rounded-4 overflow-hidden shadow-lg" style="transition: var(--transition-smooth, all 0.4s ease); cursor: pointer;">

                  <div class="active-border position-absolute" style="inset: -3px; z-index: 0; border-radius: 26px; overflow: hidden;">

                    <div style="width: 100%; height: 100%; background: conic-gradient(from var(--border-angle, 0deg), #E27D60, #1B4D3E, #C7E9D0, #E27D60, #FFE5D9, #1B4D3E, #E27D60); animation: spinBorder 3s linear infinite;"></div>

                  </div>

                  <div class="position-relative w-100 h-100 bg-white rounded-4 overflow-hidden shadow" style="z-index: 1;">

                    <img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-1.webp" alt="Dr. MAYA Pain Relief Oil" class="w-100 h-100 object-fit-cover" width="280" height="380" fetchpriority="high">

                  </div>

                </div>

              </div>

                      </div>

          

          <!-- Carousel Info (Below carousel) pre-rendered to lock initial container height -->

          <div class="hero__carousel-info-container">

              <div data-carousel-info style="text-align: center; min-height: 160px;">

                                  <span class="d-inline-block px-3 py-1 text-uppercase text-white rounded-pill mb-2 font-semibold" style="background: rgba(226,125,96,0.85); font-size: 10px; letter-spacing: 1px;">Herbal Products</span>

                  <h3 class="h1 text-white mb-2 font-display" style="font-family: var(--font-display, serif); font-size: 2.5rem; font-weight: 500; letter-spacing: -0.5px;">Dr. MAYA Pain Relief Oil</h3>

                  <p class="text-white-50 text-sm mb-3 max-w-250 mx-auto" style="font-size: 13px; line-height: 1.45; font-weight: 300; max-width: 320px;">An Ayurvedic herbal massage oil formulated to provide soothing relief from everyday aches.</p>

                  <a href="product-dr-maya.php" class="d-inline-flex align-items-center gap-2 px-4 py-2 border border-white-20 rounded-pill text-white text-decoration-none text-sm font-semibold hover-bg-white-text-forest" style="transition: var(--transition-smooth, all 0.3s ease);">View Product</a>

                              </div>

              

              <!-- Prev/Next Controls -->

              <div class="hero__carousel-controls">

                  <button data-carousel-prev class="hero__carousel-btn" aria-label="Previous product">

                      <i data-lucide="chevron-left" class="w-4 h-4"></i>

                  </button>

                  <button data-carousel-next class="hero__carousel-btn" aria-label="Next product">

                      <i data-lucide="chevron-right" class="w-4 h-4"></i>

                  </button>

              </div>

          </div>

        </div>

      </div>

    </div>

  </section>

  <!-- Live Founder Section (Dr. B. Masthan Yadav) -->
  <section id="founder" class="founder">

    <div class="founder__container">

      <!-- Header -->

      <div class="founder__header reveal active">

        <span class="founder__subtitle">Meet the Healer: Dr. B. Masthan Yadav</span>

        <h2 class="founder__title">

          23 Years of Healing.

          <span class="founder__title-highlight">One Vision.</span>

        </h2>

        <p class="founder__description">Our Founder: Dr. B. Masthan Yadav</p>

      </div>



      <div class="founder__grid">

        <!-- Left Column: Sitting Doctor Photo -->

        <div class="reveal active">

          <div class="founder__image-wrapper">

            <!-- Photo Card wrapper -->

            <div class="founder__image-card">

              <img src="https://healinghastha.com/wp-content/themes/flash-child/assets/doctor-sitting.png" alt="Dr. B. Masthan Yadav" class="founder__image" loading="lazy" decoding="async" width="400" height="400" onerror="this.onerror=null; this.src='https://healinghastha.com/wp-content/themes/flash-child/assets/doctor-sitting.png';">

            </div>



            <!-- Float years badge -->

            <div class="founder__badge">

              <span class="founder__badge-value">30+</span>

              <span class="founder__badge-label">Years of<br />Healing</span>

            </div>

          </div>

        </div>



        <!-- Right Column: Biography content details -->

        <div class="founder__bio reveal active">

          <div class="founder__bio-text">

            <p class="founder__bio-lead">

              For over two decades, Dr. Masthan Yadav has done what painkillers could not—he has healed.

            </p>

            <p class="index-about">

              A Naturopathy Physician trained at NTR University of Health Sciences and certified in Sports Medicine & Ergonomics from Singapore General Hospital, Dr. Yadav has treated thousands of patients suffering from chronic pain, joint stiffness, and lifestyle diseases.

            </p>

            <p class="founder__bio-highlight">

              But his true calling lay beyond the clinic walls.

            </p>

             <p class="index-about">

              Inspired by the resilience of nature itself, he spent five years in research and development—assembling a team of eminent scientists—to create what no one else had: pharmaceutical-grade herbal products that are 100% natural, scientifically validated, and accessible to all.

            </p>

            <p class="index-about">

              Today, his creation— MY Dr Pain Relief Oil — brings instant, chemical-free relief to millions across the globe.

            </p>

          </div>



          <!-- Quote Block -->

          <div class="founder__quote-block">

            <i data-lucide="quote" class="founder__quote-icon"></i>

            <p class="founder__quote-text">

              "The body has an innate capacity to heal. We simply give it the purest tools."

            </p>

            <div class="founder__quote-author-wrapper">

              <div class="founder__quote-line"></div>

              <span class="founder__quote-author">— DR. B. MASHTHAN YADAV</span>

            </div>

          </div>

        </div>

      </div>



      <!-- Centered Read Story Button -->

      <div class="founder__cta-wrapper reveal active">

        <a href="our-story.php" class="btn-brand-terracotta founder__cta-btn">

          Read His Full Story

          <i data-lucide="chevron-right" class="w-5 h-5"></i>

        </a>

      </div>



      <!-- Qualifications and innovation grid metrics -->

      <div class="founder__metrics reveal active">

        <h4 class="founder__metrics-title">At a Glance</h4>

        <div class="founder__metrics-grid">

          <div>

            <div class="founder__metric-card">

              <div class="founder__metric-icon-wrapper">

                <i data-lucide="graduation-cap" class="founder__metric-icon"></i>

              </div>

              <h5 class="founder__metric-title">Qualifications</h5>

              <p class="founder__metric-desc">

                BNYS (NTR University), Fellowship in Sports Medicine (Apollo), Ergonomics (SGH Singapore)

              </p>

            </div>

          </div>

          <div>

            <div class="founder__metric-card">

              <div class="founder__metric-icon-wrapper">

                <i data-lucide="trophy" class="founder__metric-icon"></i>

              </div>

              <h5 class="founder__metric-title">Awards</h5>

              <p class="founder__metric-desc">

                Global Health Excellence, Udyoga Ratan Award, Yoga Mitra Award & 4 more

              </p>

            </div>

          </div>

          <div>

            <div class="founder__metric-card">

              <div class="founder__metric-icon-wrapper">

                <i data-lucide="leaf" class="founder__metric-icon"></i>

              </div>

              <h5 class="founder__metric-title">Mission</h5>

              <p class="founder__metric-desc">

                Bringing pharmaceutical-grade herbs to every home globally

              </p>

            </div>

          </div>

          <div>

            <div class="founder__metric-card">

              <div class="founder__metric-icon-wrapper">

                <i data-lucide="lightbulb" class="founder__metric-icon"></i>

              </div>

              <h5 class="founder__metric-title">Innovation</h5>

              <p class="founder__metric-desc">

                Creator of MY Dr Pain Relief Oil & "Healing Hastha Manipulative Technique"

              </p>

            </div>

          </div>

        </div>

      </div>

    </div>

  </section>

  <!-- Overhauled Product Catalog Section (Kept exact with conditions, filter, ratings, badges & cart) -->
  <!-- Catalog Controls: Filter & Search -->
  <section class="catalog-controls-section" id="products">
    <div class="hh-container">

      <!-- Omnichannel Pharmacy & Online Platforms Ribbon -->
      <div class="omnichannel-trust-ribbon">
        <div class="trust-ribbon-text">
          <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:8px;">
            <h3 style="margin:0; font-family:var(--font-display, 'Playfair Display', serif); font-size:18px; font-weight:700; color:var(--brand-forest, #1b4d3e); display:flex; align-items:center; gap:8px;">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--brand-terracotta, #E27D60)" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
              Available at Leading Pharmacy &amp; Online Platforms
            </h3>
            <span style="background:#e8f5e9; color:#1b4d3e; border:1px solid #bbf7d0; font-size:11.5px; font-weight:700; padding:3px 10px; border-radius:12px; display:inline-flex; align-items:center; gap:4px;">📍 Currently available in Hyderabad</span>
          </div>
          <p style="font-size:14px; color:#4a453e; margin:0; line-height:1.55;">Find authentic Healing Hastha products at Apollo Pharmacy and MedPlus outlets across Hyderabad. You can also shop our products on Amazon India, with nationwide availability.</p>
        </div>

        <div class="partner-logos-row">
          <!-- Apollo Pharmacy -->
          <a href="javascript:void(0)" class="partner-logo-pill apollo" onclick="setFilter('apollo')" title="Filter Apollo Pharmacy products">
            <div style="width:34px; height:30px; display:flex; align-items:center; justify-content:center; background:#fff; border-radius:6px; padding:2px; box-shadow:0 1px 2px rgba(0,0,0,0.05);"><img src="apollo_pharmacy_logo.png" alt="Apollo Pharmacy" style="max-height:100%; max-width:100%; object-fit:contain;"></div>
            <div class="partner-text-block">
              <span class="partner-name" style="font-size:13.5px; font-weight:700; color:#0f3a30;">Apollo Pharmacy</span>
            </div>
          </a>

          <!-- MedPlus Mart -->
          <a href="javascript:void(0)" class="partner-logo-pill medplus" onclick="setFilter('medplus')" title="Filter MedPlus Mart products">
            <div style="width:34px; height:30px; display:flex; align-items:center; justify-content:center; background:#fff; border-radius:6px; padding:2px; box-shadow:0 1px 2px rgba(0,0,0,0.05);"><img src="medplus_logo.jpg" alt="MedPlus Mart" style="max-height:100%; max-width:100%; object-fit:contain; border-radius:3px;"></div>
            <div class="partner-text-block">
              <span class="partner-name" style="font-size:13.5px; font-weight:700; color:#881337;">MedPlus Mart</span>
            </div>
          </a>

          <!-- Amazon India -->
          <a href="javascript:void(0)" class="partner-logo-pill amazon" onclick="setFilter('amazon')" title="Filter Amazon India products">
            <div style="width:34px; height:30px; display:flex; align-items:center; justify-content:center; background:#fff; border-radius:6px; padding:2px; box-shadow:0 1px 2px rgba(0,0,0,0.05);"><img src="Amazon_logo.svg" alt="Amazon India" style="max-height:100%; max-width:100%; object-fit:contain;"></div>
            <div class="partner-text-block">
              <span class="partner-name" style="font-size:13.5px; font-weight:700; color:#78350f;">Amazon India</span>
            </div>
          </a>
        </div>
      </div>
      <div class="catalog-filter-bar">
        <div class="filter-pills-group" id="filterPills">
          <button type="button" class="filter-pill active" data-filter="all">
            All Products <span class="pill-count">8</span>
          </button>
          <button type="button" class="filter-pill apollo-filter" data-filter="apollo">
            <img src="apollo_pharmacy_logo.png" alt="Apollo" class="filter-pill-icon">
            <span>Apollo Pharmacy</span>
            <span class="pill-count">2</span>
          </button>
          <button type="button" class="filter-pill medplus-filter" data-filter="medplus">
            <img src="medplus_logo.jpg" alt="MedPlus" class="filter-pill-icon">
            <span>MedPlus</span>
            <span class="pill-count">2</span>
          </button>
          <button type="button" class="filter-pill amazon-filter" data-filter="amazon">
            <img src="Amazon_logo.svg" alt="Amazon" class="filter-pill-icon">
            <span>Amazon</span>
            <span class="pill-count">2</span>
          </button>
          <button type="button" class="filter-pill" data-filter="pain">
            Pain Care
          </button>
          <button type="button" class="filter-pill" data-filter="sleep">
            Sleep &amp; Stress
          </button>
          <button type="button" class="filter-pill" data-filter="skin">
            Skin &amp; Hair
          </button>
        </div>

        <div class="search-input-wrap">
          <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <input type="text" class="search-input" id="catalogSearch" placeholder="Search remedy, oil, or condition...">
        </div>
        <!-- Quick Problem-Solving Condition Filter Strip -->
        <div class="symptom-quick-strip" style="display:flex; align-items:center; flex-wrap:wrap; gap:8px; margin-top:14px; padding-top:14px; border-top:1px dashed #e2e8f0;">
          <span style="font-size:12px; font-weight:800; color:#1c1917; text-transform:uppercase; letter-spacing:0.04em;">What does your body need?</span>
          <button type="button" class="condition-quick-pill" onclick="filterByCondition('2305', 'Joint & Knee Pain', this)" style="background:#f0fdf4; color:#1b4d3e; border:1px solid #bbf7d0;">🦵 Joint &amp; Knee Pain</button>
          <button type="button" class="condition-quick-pill" onclick="filterByCondition('736', 'Headache & Snoring', this)" style="background:#eff6ff; color:#1e40af; border:1px solid #bfdbfe;">⚡ Headache &amp; Snoring</button>
          <button type="button" class="condition-quick-pill" onclick="filterByCondition('2267', 'Neck & Shoulder Discomfort', this)" style="background:#fef3c7; color:#92400e; border:1px solid #fde68a;">💆 Neck &amp; Shoulder Discomfort</button>
          <button type="button" class="condition-quick-pill" onclick="filterByCondition('1144', 'Hair Fall & Dandruff', this)" style="background:#f0fdf4; color:#1b4d3e; border:1px solid #bbf7d0;">🌱 Hair Fall &amp; Dandruff</button>
          <button type="button" class="condition-quick-pill" onclick="filterByCondition('1009', 'Fatigue & Low Stamina', this)" style="background:#eff6ff; color:#1e40af; border:1px solid #bfdbfe;">⚡ Fatigue &amp; Low Stamina</button>
          <button type="button" class="condition-quick-pill" onclick="filterByCondition('738', 'Metabolism & Bloating', this)" style="background:#fef3c7; color:#92400e; border:1px solid #fde68a;">🔥 Metabolism &amp; Bloating</button>
          <button type="button" class="condition-quick-pill" onclick="filterByCondition('737', 'Sun Tanning & Dullness', this)" style="background:#fdf2f8; color:#9d174d; border:1px solid #fbcfe8;">✨ Sun Tanning &amp; Facial Glow</button>
          <button type="button" class="condition-quick-pill" onclick="filterByCondition('1107', 'Hand Sanitizing', this)" style="background:#f0fdf4; color:#1b4d3e; border:1px solid #bbf7d0;">🦠 99.9% Antiseptic Defense</button>
        </div>
      </div>
    </div>
  </section>

  <!-- Product Catalog Grid -->
  <section class="products-grid-section">
    <div class="hh-container">
      <div class="products-grid" id="productsGrid">

        <!-- ================= PRODUCT 1: Dr. MAYA Pain Relief Oil ================= -->
        <div class="product-card" data-id="2305" data-category="pain" data-retailers="amazon" data-name="dr maya pain relief oil">
          <div class="card-media-box">
            <a href="product-dr-maya.php" class="card-media-link" aria-label="View Dr. MAYA Pain Relief Oil">
              <img id="card-img-2305" src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-1-1024x1024.webp" alt="Dr. MAYA Pain Relief Oil" loading="lazy">
            </a>
            <div class="card-mini-gallery-strip" style="display:flex; align-items:center; justify-content:space-between; padding:6px 10px 0 10px; margin-top:4px;">
              <div style="display:flex; gap:6px;">
                <button type="button" class="card-mini-thumb" onclick="switchCardImage(2305, 'https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-1.webp', this)" onmouseenter="switchCardImage(2305, 'https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-1.webp', this)" title="Bottle & Box" style="width:34px; height:34px; padding:2px; border-radius:6px; border:1.5px solid var(--brand-terracotta, #c86d51); background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.15s;"><img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-1.webp" alt="Bottle & Box" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
                <button type="button" class="card-mini-thumb" onclick="switchCardImage(2305, 'https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-2.webp', this)" onmouseenter="switchCardImage(2305, 'https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-2.webp', this)" title="Herbs & Purity" style="width:34px; height:34px; padding:2px; border-radius:6px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.15s;"><img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-2.webp" alt="Herbs & Purity" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
                <button type="button" class="card-mini-thumb" onclick="switchCardImage(2305, 'https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-3.webp', this)" onmouseenter="switchCardImage(2305, 'https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-3.webp', this)" title="Deep Joint Action" style="width:34px; height:34px; padding:2px; border-radius:6px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.15s;"><img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-3.webp" alt="Deep Joint Action" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
                <button type="button" class="card-mini-thumb" onclick="switchCardImage(2305, 'https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-5.webp', this)" onmouseenter="switchCardImage(2305, 'https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-5.webp', this)" title="Massage Method" style="width:34px; height:34px; padding:2px; border-radius:6px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.15s;"><img src="https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-5.webp" alt="Massage Method" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
              </div>
              <a href="product-dr-maya.php#tab-gallery" style="font-size:11px; font-weight:800; color:var(--brand-forest); text-decoration:none; background:#f1f5f9; padding:2px 8px; border-radius:12px; white-space:nowrap;" title="View all 14 authentic photos">📷 14 Photos</a>
            </div>
          </div>
          <div class="card-body">
            <div class="rating-row"><div class="rating-stars" style="color: #e27d60; letter-spacing: 2px;">★★★★★</div></div>
            <div style="display:flex; flex-wrap:wrap; gap:4px; margin: 4px 0 6px 0;">
              <span style="font-size:10.5px; font-weight:700; color:#1b4d3e; background:#f0fdf4; border:1px solid #bbf7d0; padding:1px 6px; border-radius:4px;">Joint &amp; Knee Pain</span>
              <span style="font-size:10.5px; font-weight:700; color:#1e40af; background:#eff6ff; border:1px solid #bfdbfe; padding:1px 6px; border-radius:4px;">Arthritis Stiffness</span>
              <span style="font-size:10.5px; font-weight:700; color:#92400e; background:#fef3c7; border:1px solid #fde68a; padding:1px 6px; border-radius:4px;">Backache &amp; Sciatica</span>
            </div>
            <h3 class="product-title">
              <a href="product-dr-maya.php">Dr. MAYA Pain Relief Oil</a>
            </h3>
            <p class="product-tagline">
              An Ayurvedic herbal massage oil formulated to provide soothing relief from everyday back, neck, shoulder, knee and muscle aches. Its non-sticky, non-greasy formula makes application easy.
            </p>
            <div class="price-row">
              <span class="current-price">₹599</span>
              <span class="taxes-note">100ml</span>
            </div>
            <div class="card-actions-hub">
              <div class="card-action-buttons">
                <a href="product-dr-maya.php" class="btn-view-product">
                  <span>View Product</span>
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <button type="button" class="btn-add-cart-primary" onclick="addToCart(2305, 'Dr. MAYA Pain Relief Oil', 599, 'https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-1-1024x1024.webp')">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                  <span>Add to Cart</span>
                </button>
              </div>
              <div class="retail-channels-box">
                <div class="retail-channels-header">
                  <span class="retail-channels-title">Available At:</span>
                  <button type="button" class="btn-where-to-buy-link" onclick="openWhereToBuy(2305)">Delivery ▾</button>
                </div>
                <div class="retail-buttons-group">
                  <a href="https://www.amazon.in/dp/B0HMWXMLBF" target="_blank" rel="noopener noreferrer" class="btn-retailer-chip amazon" title="Buy on Amazon" aria-label="Buy on Amazon">
                    <img src="Amazon_logo.svg" alt="Amazon" class="chip-logo amazon-chip-logo">
                    <span class="chip-brand-name">Amazon</span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- ================= PRODUCT 2: Relx Oil ================= -->
        <div class="product-card" data-id="736" data-category="sleep pain" data-retailers="medplus apollo amazon" data-name="relx oil relix oil headache snoring nose stiffness roll on">
          <div class="card-media-box">
            <a href="product-relx-oil.php" class="card-media-link" aria-label="View Relx Oil">
              <img id="card-img-736" src="https://healinghastha.com/wp-content/uploads/2021/03/Healing-Hastha-Relx-Oil-12-1024x1024.webp" alt="Relx Oil" loading="lazy">
            </a>
            <div class="card-mini-gallery-strip" style="display:flex; align-items:center; justify-content:space-between; padding:6px 10px 0 10px; margin-top:4px;">
              <div style="display:flex; gap:6px;">
                <button type="button" class="card-mini-thumb" onclick="switchCardImage(736, 'https://healinghastha.com/wp-content/uploads/2021/03/Healing-Hastha-Relx-Oil-12.webp', this)" onmouseenter="switchCardImage(736, 'https://healinghastha.com/wp-content/uploads/2021/03/Healing-Hastha-Relx-Oil-12.webp', this)" title="Bottle & Pack" style="width:34px; height:34px; padding:2px; border-radius:6px; border:1.5px solid var(--brand-terracotta, #c86d51); background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.15s;"><img src="https://healinghastha.com/wp-content/uploads/2021/03/Healing-Hastha-Relx-Oil-12.webp" alt="Bottle & Pack" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
                <button type="button" class="card-mini-thumb" onclick="switchCardImage(736, 'https://healinghastha.com/wp-content/uploads/2021/03/Healing-Hastha-Relx-Oil-2.webp', this)" onmouseenter="switchCardImage(736, 'https://healinghastha.com/wp-content/uploads/2021/03/Healing-Hastha-Relx-Oil-2.webp', this)" title="Headache Care" style="width:34px; height:34px; padding:2px; border-radius:6px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.15s;"><img src="https://healinghastha.com/wp-content/uploads/2021/03/Healing-Hastha-Relx-Oil-2.webp" alt="Headache Care" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
                <button type="button" class="card-mini-thumb" onclick="switchCardImage(736, 'https://healinghastha.com/wp-content/uploads/2021/03/Healing-Hastha-Relx-Oil-3.webp', this)" onmouseenter="switchCardImage(736, 'https://healinghastha.com/wp-content/uploads/2021/03/Healing-Hastha-Relx-Oil-3.webp', this)" title="Nose Stiffness" style="width:34px; height:34px; padding:2px; border-radius:6px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.15s;"><img src="https://healinghastha.com/wp-content/uploads/2021/03/Healing-Hastha-Relx-Oil-3.webp" alt="Nose Stiffness" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
                <button type="button" class="card-mini-thumb" onclick="switchCardImage(736, 'https://healinghastha.com/wp-content/uploads/2021/03/Healing-Hastha-Relx-Oil-5.webp', this)" onmouseenter="switchCardImage(736, 'https://healinghastha.com/wp-content/uploads/2021/03/Healing-Hastha-Relx-Oil-5.webp', this)" title="Snoring Relief" style="width:34px; height:34px; padding:2px; border-radius:6px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.15s;"><img src="https://healinghastha.com/wp-content/uploads/2021/03/Healing-Hastha-Relx-Oil-5.webp" alt="Snoring Relief" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
              </div>
              <a href="product-relx-oil.php#tab-gallery" style="font-size:11px; font-weight:800; color:var(--brand-forest); text-decoration:none; background:#f1f5f9; padding:2px 8px; border-radius:12px; white-space:nowrap;" title="View all 10 authentic photos">📷 10 Photos</a>
            </div>
          </div>
          <div class="card-body">
            <div class="rating-row"><div class="rating-stars" style="color: #e27d60; letter-spacing: 2px;">★★★★★</div></div>
            <div style="display:flex; flex-wrap:wrap; gap:4px; margin: 4px 0 6px 0;">
              <span style="font-size:10.5px; font-weight:700; color:#1b4d3e; background:#f0fdf4; border:1px solid #bbf7d0; padding:1px 6px; border-radius:4px;">Headache</span>
              <span style="font-size:10.5px; font-weight:700; color:#1e40af; background:#eff6ff; border:1px solid #bfdbfe; padding:1px 6px; border-radius:4px;">Nose Stiffness</span>
              <span style="font-size:10.5px; font-weight:700; color:#92400e; background:#fef3c7; border:1px solid #fde68a; padding:1px 6px; border-radius:4px;">Snoring</span>
            </div>
            <h3 class="product-title">
              <a href="product-relx-oil.php">Relx Oil (Headache &amp; Snoring Relief)</a>
            </h3>
            <p class="product-tagline">
              A convenient Ayurvedic roll-on featuring aromatic botanical oils. Designed for easy external application to support comfort during headaches and nasal congestion.
            </p>
            <div class="price-row">
              <span class="current-price">₹99</span>
              <span class="taxes-note">8ml Roll-on</span>
            </div>
            <div class="card-actions-hub">
              <div class="card-action-buttons">
                <a href="product-relx-oil.php" class="btn-view-product">
                  <span>View Product</span>
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <button type="button" class="btn-add-cart-primary" onclick="addToCart(736, 'Relx Oil', 99, 'https://healinghastha.com/wp-content/uploads/2021/03/Healing-Hastha-Relx-Oil-12-1024x1024.webp')">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                  <span>Add to Cart</span>
                </button>
              </div>
              <div class="retail-channels-box">
                <div class="retail-channels-header">
                  <span class="retail-channels-title">Available At:</span>
                  <button type="button" class="btn-where-to-buy-link" onclick="openWhereToBuy(736)">Delivery ▾</button>
                </div>
                <div class="retail-buttons-group">
                  <a href="https://www.medplusmart.com/product/relx-oil-roll-on-8ml_relx0001" target="_blank" rel="noopener noreferrer" class="btn-retailer-chip medplus" title="Buy on MedPlus Mart" aria-label="Buy on MedPlus Mart">
                    <img src="medplus_logo.jpg" alt="MedPlus Mart" class="chip-logo medplus-chip-logo">
                    <span class="chip-brand-name">MedPlus</span>
                  </a>
                  <a href="https://www.apollopharmacy.in/otc/relx-oil-rollon-8ml" target="_blank" rel="noopener noreferrer" class="btn-retailer-chip apollo" title="Buy on Apollo Pharmacy" aria-label="Buy on Apollo Pharmacy">
                    <img src="apollo_pharmacy_logo.png" alt="Apollo Pharmacy" class="chip-logo apollo-chip-logo">
                    <span class="chip-brand-name">Apollo</span>
                  </a>
                  <a href="https://www.amazon.in/dp/B0HL592Z79" target="_blank" rel="noopener noreferrer" class="btn-retailer-chip amazon" title="Buy on Amazon" aria-label="Buy on Amazon">
                    <img src="Amazon_logo.svg" alt="Amazon" class="chip-logo amazon-chip-logo">
                    <span class="chip-brand-name">Amazon</span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- ================= PRODUCT 3: Sleep 8 ================= -->
        <div class="product-card" data-id="2267" data-category="sleep" data-retailers="apollo medplus" data-name="sleep 8 insomnia deep sleep drops">
          <div class="card-media-box">
            <a href="product-sleep-8.php" class="card-media-link" aria-label="View Sleep 8">
              <img id="card-img-2267" src="https://healinghastha.com/wp-content/uploads/2026/09/Sleep-8-2-1024x1024.webp" alt="Sleep 8" loading="lazy">
            </a>
            <div class="card-mini-gallery-strip" style="display:flex; align-items:center; justify-content:space-between; padding:6px 10px 0 10px; margin-top:4px;">
              <div style="display:flex; gap:6px;">
                <button type="button" class="card-mini-thumb" onclick="switchCardImage(2267, 'https://healinghastha.com/wp-content/uploads/2026/09/Sleep-8-2.webp', this)" onmouseenter="switchCardImage(2267, 'https://healinghastha.com/wp-content/uploads/2026/09/Sleep-8-2.webp', this)" title="50g Glass Jar" style="width:34px; height:34px; padding:2px; border-radius:6px; border:1.5px solid var(--brand-terracotta, #c86d51); background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.15s;"><img src="https://healinghastha.com/wp-content/uploads/2026/09/Sleep-8-2.webp" alt="50g Glass Jar" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
                <button type="button" class="card-mini-thumb" onclick="switchCardImage(2267, 'https://healinghastha.com/wp-content/uploads/2026/09/Sleep-8.webp', this)" onmouseenter="switchCardImage(2267, 'https://healinghastha.com/wp-content/uploads/2026/09/Sleep-8.webp', this)" title="Balm Texture" style="width:34px; height:34px; padding:2px; border-radius:6px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.15s;"><img src="https://healinghastha.com/wp-content/uploads/2026/09/Sleep-8.webp" alt="Balm Texture" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
                <button type="button" class="card-mini-thumb" onclick="switchCardImage(2267, 'https://healinghastha.com/wp-content/uploads/2026/09/Sleep-8-3.webp', this)" onmouseenter="switchCardImage(2267, 'https://healinghastha.com/wp-content/uploads/2026/09/Sleep-8-3.webp', this)" title="Neck & Shoulder" style="width:34px; height:34px; padding:2px; border-radius:6px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.15s;"><img src="https://healinghastha.com/wp-content/uploads/2026/09/Sleep-8-3.webp" alt="Neck & Shoulder" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
                <button type="button" class="card-mini-thumb" onclick="switchCardImage(2267, 'https://healinghastha.com/wp-content/uploads/2026/09/Sleep-8-4.webp', this)" onmouseenter="switchCardImage(2267, 'https://healinghastha.com/wp-content/uploads/2026/09/Sleep-8-4.webp', this)" title="Muscle Recovery" style="width:34px; height:34px; padding:2px; border-radius:6px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.15s;"><img src="https://healinghastha.com/wp-content/uploads/2026/09/Sleep-8-4.webp" alt="Muscle Recovery" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
              </div>
              <a href="product-sleep-8.php#tab-gallery" style="font-size:11px; font-weight:800; color:var(--brand-forest); text-decoration:none; background:#f1f5f9; padding:2px 8px; border-radius:12px; white-space:nowrap;" title="View all 11 authentic photos">📷 11 Photos</a>
            </div>
          </div>
          <div class="card-body">
            <div class="rating-row"><div class="rating-stars" style="color: #e27d60; letter-spacing: 2px;">★★★★★</div></div>
            <div style="display:flex; flex-wrap:wrap; gap:4px; margin: 4px 0 6px 0;">
              <span style="font-size:10.5px; font-weight:700; color:#1b4d3e; background:#f0fdf4; border:1px solid #bbf7d0; padding:1px 6px; border-radius:4px;">Neck &amp; Shoulder Discomfort</span>
              <span style="font-size:10.5px; font-weight:700; color:#1e40af; background:#eff6ff; border:1px solid #bfdbfe; padding:1px 6px; border-radius:4px;">Post-Workout Muscle Discomfort</span>
              <span style="font-size:10.5px; font-weight:700; color:#92400e; background:#fef3c7; border:1px solid #fde68a; padding:1px 6px; border-radius:4px;">Everyday Aches</span>
            </div>
            <h3 class="product-title">
              <a href="product-sleep-8.php">Sleep 8</a>
            </h3>
            <p class="product-tagline">
              A classical Ayurvedic balm formulated with aromatic oils for gentle massage on the temples and forehead. A soothing addition to your relaxation and bedtime routine.
            </p>
            <div class="price-row">
              <span class="current-price">₹199</span>
              <span class="taxes-note">50g Balm</span>
            </div>
            <div class="card-actions-hub">
              <div class="card-action-buttons">
                <a href="product-sleep-8.php" class="btn-view-product">
                  <span>View Product</span>
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <button type="button" class="btn-add-cart-primary" onclick="addToCart(2267, 'Sleep 8', 199, 'https://healinghastha.com/wp-content/uploads/2026/09/Sleep-8-2-1024x1024.webp')">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                  <span>Add to Cart</span>
                </button>
              </div>
              <div class="retail-channels-box">
                <div class="retail-channels-header">
                  <span class="retail-channels-title">Available At:</span>
                  <button type="button" class="btn-where-to-buy-link" onclick="openWhereToBuy(2267)">Delivery ▾</button>
                </div>
                <div class="retail-buttons-group">
                  <a href="https://www.apollopharmacy.in/otc/sleep-8-pain-relief-balm-50g" target="_blank" rel="noopener noreferrer" class="btn-retailer-chip apollo" title="Buy on Apollo Pharmacy" aria-label="Buy on Apollo Pharmacy">
                    <img src="apollo_pharmacy_logo.png" alt="Apollo Pharmacy" class="chip-logo apollo-chip-logo">
                    <span class="chip-brand-name">Apollo</span>
                  </a>
                  <a href="https://www.medplusmart.com/product/sleep-8-pain-relief-balm-50gm_slee0027" target="_blank" rel="noopener noreferrer" class="btn-retailer-chip medplus" title="Buy on MedPlus Mart" aria-label="Buy on MedPlus Mart">
                    <img src="medplus_logo.jpg" alt="MedPlus Mart" class="chip-logo medplus-chip-logo">
                    <span class="chip-brand-name">MedPlus</span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- ================= PRODUCT 4: Tytus Slim Powder ================= -->
        <div class="product-card" data-id="738" data-category="wellness" data-retailers="" data-name="tytus slim powder metabolism detox">
          <div class="card-media-box">
            <a href="product-tytus-slim-powder.php" class="card-media-link" aria-label="View Tytus Slim Powder">
              <img id="card-img-738" src="https://healinghastha.com/wp-content/uploads/2021/03/Slim_Powder_Img-1024x1024.jpg" alt="Tytus Slim Powder" loading="lazy">
            </a>
            <div class="card-mini-gallery-strip" style="display:flex; align-items:center; justify-content:space-between; padding:6px 10px 0 10px; margin-top:4px;">
              <div style="display:flex; gap:6px;">
                <button type="button" class="card-mini-thumb" onclick="switchCardImage(738, 'https://healinghastha.com/wp-content/uploads/2021/03/Slim_Powder_Img-1024x1024.jpg', this)" onmouseenter="switchCardImage(738, 'https://healinghastha.com/wp-content/uploads/2021/03/Slim_Powder_Img-1024x1024.jpg', this)" title="Jar Pack" style="width:34px; height:34px; padding:2px; border-radius:6px; border:1.5px solid var(--brand-terracotta, #c86d51); background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.15s;"><img src="https://healinghastha.com/wp-content/uploads/2021/03/Slim_Powder_Img-1024x1024.jpg" alt="Jar Pack" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
                <button type="button" class="card-mini-thumb" onclick="switchCardImage(738, 'https://healinghastha.com/wp-content/uploads/2021/03/Slim_Powder_Front_Img.jpg', this)" onmouseenter="switchCardImage(738, 'https://healinghastha.com/wp-content/uploads/2021/03/Slim_Powder_Front_Img.jpg', this)" title="Front View" style="width:34px; height:34px; padding:2px; border-radius:6px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.15s;"><img src="https://healinghastha.com/wp-content/uploads/2021/03/Slim_Powder_Front_Img.jpg" alt="Front View" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
                <button type="button" class="card-mini-thumb" onclick="switchCardImage(738, 'https://healinghastha.com/wp-content/uploads/2021/03/Slim_Powder_Back_Img.jpg', this)" onmouseenter="switchCardImage(738, 'https://healinghastha.com/wp-content/uploads/2021/03/Slim_Powder_Back_Img.jpg', this)" title="Back Facts" style="width:34px; height:34px; padding:2px; border-radius:6px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.15s;"><img src="https://healinghastha.com/wp-content/uploads/2021/03/Slim_Powder_Back_Img.jpg" alt="Back Facts" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
              </div>
              <a href="product-tytus-slim-powder.php#tab-gallery" style="font-size:11px; font-weight:800; color:var(--brand-forest); text-decoration:none; background:#f1f5f9; padding:2px 8px; border-radius:12px; white-space:nowrap;" title="View all 3 authentic photos">📷 3 Photos</a>
            </div>
          </div>
          <div class="card-body">
            <div class="rating-row"><div class="rating-stars" style="color: #e27d60; letter-spacing: 2px;">★★★★★</div></div>
            <div style="display:flex; flex-wrap:wrap; gap:4px; margin: 4px 0 6px 0;">
              <span style="font-size:10.5px; font-weight:700; color:#1b4d3e; background:#f0fdf4; border:1px solid #bbf7d0; padding:1px 6px; border-radius:4px;">Sluggish Metabolism</span>
              <span style="font-size:10.5px; font-weight:700; color:#1e40af; background:#eff6ff; border:1px solid #bfdbfe; padding:1px 6px; border-radius:4px;">Digestive Bloating</span>
              <span style="font-size:10.5px; font-weight:700; color:#92400e; background:#fef3c7; border:1px solid #fde68a; padding:1px 6px; border-radius:4px;">Sugar &amp; Snack Cravings</span>
            </div>
            <h3 class="product-title">
              <a href="product-tytus-slim-powder.php">Tytus Slim Powder</a>
            </h3>
            <p class="product-tagline">
              An herbal green tea blend featuring Yashthimadhu, Shunthi, Dalchini, Vrukshamla, Amlaki and Haridra. A refreshing beverage to complement your weight management and wellness routine.
            </p>
            <div class="price-row">
              <span class="current-price">₹750</span>
              <span class="taxes-note">200g</span>
            </div>
            <div class="card-actions-hub">
              <div class="card-action-buttons">
                <a href="product-tytus-slim-powder.php" class="btn-view-product">
                  <span>View Product</span>
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <button type="button" class="btn-add-cart-primary" onclick="addToCart(738, 'Tytus Slim Powder', 750, 'https://healinghastha.com/wp-content/uploads/2021/03/Slim_Powder_Img-1024x1024.jpg')">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                  <span>Add to Cart</span>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- ================= PRODUCT 5: Kaidarya Herbal Hair Oil ================= -->
        <div class="product-card" data-id="1144" data-category="hair skin" data-retailers="" data-name="kaidarya herbal hair oil hairfall dandruff hair growth">
          <div class="card-media-box">
            <a href="product-kaidarya-hair-oil.php" class="card-media-link" aria-label="View Kaidarya Herbal Hair Oil">
              <img id="card-img-1144" src="https://healinghastha.com/wp-content/uploads/2021/03/Kaidarya-Hair-Oil-Cover-image-1024x1024.webp" alt="Kaidarya Herbal Hair Oil" loading="lazy">
            </a>
            <div class="card-mini-gallery-strip" style="display:flex; align-items:center; justify-content:space-between; padding:6px 10px 0 10px; margin-top:4px;">
              <div style="display:flex; gap:6px;">
                <button type="button" class="card-mini-thumb" onclick="switchCardImage(1144, 'https://healinghastha.com/wp-content/uploads/2021/03/Kaidarya-Hair-Oil-Cover-image-1024x1024.webp', this)" onmouseenter="switchCardImage(1144, 'https://healinghastha.com/wp-content/uploads/2021/03/Kaidarya-Hair-Oil-Cover-image-1024x1024.webp', this)" title="Cover Pack" style="width:34px; height:34px; padding:2px; border-radius:6px; border:1.5px solid var(--brand-terracotta, #c86d51); background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.15s;"><img src="https://healinghastha.com/wp-content/uploads/2021/03/Kaidarya-Hair-Oil-Cover-image-1024x1024.webp" alt="Cover Pack" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
                <button type="button" class="card-mini-thumb" onclick="switchCardImage(1144, 'https://healinghastha.com/wp-content/uploads/2021/03/Kaidarya-Hair-Oil-1.webp', this)" onmouseenter="switchCardImage(1144, 'https://healinghastha.com/wp-content/uploads/2021/03/Kaidarya-Hair-Oil-1.webp', this)" title="Curry Leaf Actives" style="width:34px; height:34px; padding:2px; border-radius:6px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.15s;"><img src="https://healinghastha.com/wp-content/uploads/2021/03/Kaidarya-Hair-Oil-1.webp" alt="Curry Leaf Actives" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
                <button type="button" class="card-mini-thumb" onclick="switchCardImage(1144, 'https://healinghastha.com/wp-content/uploads/2021/03/Kaidarya-Hair-Oil-2.webp', this)" onmouseenter="switchCardImage(1144, 'https://healinghastha.com/wp-content/uploads/2021/03/Kaidarya-Hair-Oil-2.webp', this)" title="Hair Root Nourish" style="width:34px; height:34px; padding:2px; border-radius:6px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.15s;"><img src="https://healinghastha.com/wp-content/uploads/2021/03/Kaidarya-Hair-Oil-2.webp" alt="Hair Root Nourish" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
                <button type="button" class="card-mini-thumb" onclick="switchCardImage(1144, 'https://healinghastha.com/wp-content/uploads/2021/03/Kaidarya-Hair-Oil-3.webp', this)" onmouseenter="switchCardImage(1144, 'https://healinghastha.com/wp-content/uploads/2021/03/Kaidarya-Hair-Oil-3.webp', this)" title="Dandruff Defense" style="width:34px; height:34px; padding:2px; border-radius:6px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.15s;"><img src="https://healinghastha.com/wp-content/uploads/2021/03/Kaidarya-Hair-Oil-3.webp" alt="Dandruff Defense" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
              </div>
              <a href="product-kaidarya-hair-oil.php#tab-gallery" style="font-size:11px; font-weight:800; color:var(--brand-forest); text-decoration:none; background:#f1f5f9; padding:2px 8px; border-radius:12px; white-space:nowrap;" title="View all 13 authentic photos">📷 13 Photos</a>
            </div>
          </div>
          <div class="card-body">
            <div class="rating-row"><div class="rating-stars" style="color: #e27d60; letter-spacing: 2px;">★★★★★</div></div>
            <div style="display:flex; flex-wrap:wrap; gap:4px; margin: 4px 0 6px 0;">
              <span style="font-size:10.5px; font-weight:700; color:#1b4d3e; background:#f0fdf4; border:1px solid #bbf7d0; padding:1px 6px; border-radius:4px;">Severe Hair Fall</span>
              <span style="font-size:10.5px; font-weight:700; color:#1e40af; background:#eff6ff; border:1px solid #bfdbfe; padding:1px 6px; border-radius:4px;">Dandruff &amp; Itch</span>
              <span style="font-size:10.5px; font-weight:700; color:#92400e; background:#fef3c7; border:1px solid #fde68a; padding:1px 6px; border-radius:4px;">Premature Greying</span>
            </div>
            <h3 class="product-title">
              <a href="product-kaidarya-hair-oil.php">Kaidarya Herbal Hair Oil</a>
            </h3>
            <p class="product-tagline">
              A traditional Ayurvedic herbal hair oil formulated to nourish the scalp and hair, support hair care and maintain healthy-looking, naturally shiny hair.
            </p>
            <div class="price-row">
              <span class="current-price">₹199</span>
              <span class="taxes-note">100ml</span>
            </div>
            <div class="card-actions-hub">
              <div class="card-action-buttons">
                <a href="product-kaidarya-hair-oil.php" class="btn-view-product">
                  <span>View Product</span>
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <button type="button" class="btn-add-cart-primary" onclick="addToCart(1144, 'Kaidarya Herbal Hair Oil', 199, 'https://healinghastha.com/wp-content/uploads/2021/03/Kaidarya-Hair-Oil-Cover-image-1024x1024.webp')">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                  <span>Add to Cart</span>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- ================= PRODUCT 6: SIX E ================= -->
        <div class="product-card" data-id="1009" data-category="wellness" data-retailers="" data-name="six e herbal immunity energy vitality">
          <div class="card-media-box">
            <a href="product-six-e.php" class="card-media-link" aria-label="View SIX E">
              <img id="card-img-1009" src="https://healinghastha.com/wp-content/uploads/2021/03/Six_E_Img-2-1024x1024.jpg" alt="SIX E" loading="lazy">
            </a>
            <div class="card-mini-gallery-strip" style="display:flex; align-items:center; justify-content:space-between; padding:6px 10px 0 10px; margin-top:4px;">
              <div style="display:flex; gap:6px;">
                <button type="button" class="card-mini-thumb" onclick="switchCardImage(1009, 'https://healinghastha.com/wp-content/uploads/2021/03/Six_E_Img-2-1024x1024.jpg', this)" onmouseenter="switchCardImage(1009, 'https://healinghastha.com/wp-content/uploads/2021/03/Six_E_Img-2-1024x1024.jpg', this)" title="Bottle & Box" style="width:34px; height:34px; padding:2px; border-radius:6px; border:1.5px solid var(--brand-terracotta, #c86d51); background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.15s;"><img src="https://healinghastha.com/wp-content/uploads/2021/03/Six_E_Img-2-1024x1024.jpg" alt="Bottle & Box" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
                <button type="button" class="card-mini-thumb" onclick="switchCardImage(1009, 'https://healinghastha.com/wp-content/uploads/2021/03/Six_E_Img-1.jpg', this)" onmouseenter="switchCardImage(1009, 'https://healinghastha.com/wp-content/uploads/2021/03/Six_E_Img-1.jpg', this)" title="Energy & Stamina" style="width:34px; height:34px; padding:2px; border-radius:6px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.15s;"><img src="https://healinghastha.com/wp-content/uploads/2021/03/Six_E_Img-1.jpg" alt="Energy & Stamina" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
                <button type="button" class="card-mini-thumb" onclick="switchCardImage(1009, 'https://healinghastha.com/wp-content/uploads/2021/03/Six_E_Img-3.jpg', this)" onmouseenter="switchCardImage(1009, 'https://healinghastha.com/wp-content/uploads/2021/03/Six_E_Img-3.jpg', this)" title="Herbal Facts" style="width:34px; height:34px; padding:2px; border-radius:6px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.15s;"><img src="https://healinghastha.com/wp-content/uploads/2021/03/Six_E_Img-3.jpg" alt="Herbal Facts" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
              </div>
              <a href="product-six-e.php#tab-gallery" style="font-size:11px; font-weight:800; color:var(--brand-forest); text-decoration:none; background:#f1f5f9; padding:2px 8px; border-radius:12px; white-space:nowrap;" title="View all 3 authentic photos">📷 3 Photos</a>
            </div>
          </div>
          <div class="card-body">
            <div class="rating-row"><div class="rating-stars" style="color: #e27d60; letter-spacing: 2px;">★★★★★</div></div>
            <div style="display:flex; flex-wrap:wrap; gap:4px; margin: 4px 0 6px 0;">
              <span style="font-size:10.5px; font-weight:700; color:#1b4d3e; background:#f0fdf4; border:1px solid #bbf7d0; padding:1px 6px; border-radius:4px;">Chronic Fatigue</span>
              <span style="font-size:10.5px; font-weight:700; color:#1e40af; background:#eff6ff; border:1px solid #bfdbfe; padding:1px 6px; border-radius:4px;">Low Stamina</span>
              <span style="font-size:10.5px; font-weight:700; color:#92400e; background:#fef3c7; border:1px solid #fde68a; padding:1px 6px; border-radius:4px;">Stress &amp; Burnout</span>
            </div>
            <h3 class="product-title">
              <a href="product-six-e.php">SIX E</a>
            </h3>
            <p class="product-tagline">
              An Ayurvedic men's vitality formulation featuring Ashwagandha, Gokhru, Safed Musli, Vidarikhand, Shatavari, Kapikachhu, Shilajit and Akkarkarabha. Designed to complement men's wellness routines.
            </p>
            <div class="price-row">
              <span class="current-price">₹499</span>
              <span class="taxes-note">60 Caps</span>
            </div>
            <div class="card-actions-hub">
              <div class="card-action-buttons">
                <a href="product-six-e.php" class="btn-view-product">
                  <span>View Product</span>
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <button type="button" class="btn-add-cart-primary" onclick="addToCart(1009, 'SIX E', 499, 'https://healinghastha.com/wp-content/uploads/2021/03/Six_E_Img-2-1024x1024.jpg')">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                  <span>Add to Cart</span>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- ================= PRODUCT 7: Ekhamukhi Oil ================= -->
        <div class="product-card" data-id="737" data-category="skin" data-retailers="" data-name="ekhamukhi oil facial serum radiant glow skin care 24k gold almond coconut">
          <div class="card-media-box">
            <a href="product-ekhamukhi-oil.php" class="card-media-link" aria-label="View Ekhamukhi Oil">
              <img id="card-img-737" src="https://healinghastha.com/wp-content/uploads/2021/03/WhatsApp-Image-2025-06-06-at-17.06.56_4d0cbf66-1024x1024.jpg" alt="Ekhamukhi Oil – 24K Gold Radiant Facial Serum" loading="lazy">
            </a>
            <div class="card-mini-gallery-strip" style="display:flex; align-items:center; justify-content:space-between; padding:6px 10px 0 10px; margin-top:4px;">
              <div style="display:flex; gap:6px;">
                <button type="button" class="card-mini-thumb" onclick="switchCardImage(737, 'https://healinghastha.com/wp-content/uploads/2021/03/WhatsApp-Image-2025-06-06-at-17.06.56_4d0cbf66-1024x1024.jpg', this)" onmouseenter="switchCardImage(737, 'https://healinghastha.com/wp-content/uploads/2021/03/WhatsApp-Image-2025-06-06-at-17.06.56_4d0cbf66-1024x1024.jpg', this)" title="Gold Dropper" style="width:34px; height:34px; padding:2px; border-radius:6px; border:1.5px solid var(--brand-terracotta, #c86d51); background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.15s;"><img src="https://healinghastha.com/wp-content/uploads/2021/03/WhatsApp-Image-2025-06-06-at-17.06.56_4d0cbf66-1024x1024.jpg" alt="Gold Dropper" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
                <button type="button" class="card-mini-thumb" onclick="switchCardImage(737, 'https://healinghastha.com/wp-content/uploads/2021/03/WhatsApp-Image-2025-06-06-at-17.06.56_2b195840.jpg', this)" onmouseenter="switchCardImage(737, 'https://healinghastha.com/wp-content/uploads/2021/03/WhatsApp-Image-2025-06-06-at-17.06.56_2b195840.jpg', this)" title="Packaging Box" style="width:34px; height:34px; padding:2px; border-radius:6px; border:1.5px solid #cbd5e1; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.15s;"><img src="https://healinghastha.com/wp-content/uploads/2021/03/WhatsApp-Image-2025-06-06-at-17.06.56_2b195840.jpg" alt="Packaging Box" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
              </div>
              <a href="product-ekhamukhi-oil.php#tab-gallery" style="font-size:11px; font-weight:800; color:var(--brand-forest); text-decoration:none; background:#f1f5f9; padding:2px 8px; border-radius:12px; white-space:nowrap;" title="View all 2 authentic photos">📷 2 Photos</a>
            </div>
          </div>
          <div class="card-body">
            <div class="rating-row"><div class="rating-stars" style="color: #e27d60; letter-spacing: 2px;">★★★★★</div></div>
            <div style="display:flex; flex-wrap:wrap; gap:4px; margin: 4px 0 6px 0;">
              <span style="font-size:10.5px; font-weight:700; color:#1b4d3e; background:#f0fdf4; border:1px solid #bbf7d0; padding:1px 6px; border-radius:4px;">Sun Tanning &amp; Dullness</span>
              <span style="font-size:10.5px; font-weight:700; color:#1e40af; background:#eff6ff; border:1px solid #bfdbfe; padding:1px 6px; border-radius:4px;">Dark Spots &amp; Blemishes</span>
              <span style="font-size:10.5px; font-weight:700; color:#92400e; background:#fef3c7; border:1px solid #fde68a; padding:1px 6px; border-radius:4px;">Loss of Facial Glow</span>
            </div>
            <h3 class="product-title">
              <a href="product-ekhamukhi-oil.php">Ekhamukhi Oil</a>
            </h3>
            <p class="product-tagline">
              Experience luxurious skincare with 24K gold flakes, almond milk, coconut milk and germ seed oil. This premium serum oil helps nourish the skin and enhance its natural-looking radiance and glow.
            </p>
            <div class="price-row">
              <span class="current-price">₹4999</span>
              <span class="taxes-note">30ml Dropper</span>
            </div>
            <div class="card-actions-hub">
              <div class="card-action-buttons">
                <a href="product-ekhamukhi-oil.php" class="btn-view-product">
                  <span>View Product</span>
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <button type="button" class="btn-add-cart-primary" onclick="addToCart(737, 'Ekhamukhi Oil', 4999, 'https://healinghastha.com/wp-content/uploads/2021/03/WhatsApp-Image-2025-06-06-at-17.06.56_4d0cbf66-1024x1024.jpg')">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                  <span>Add to Cart</span>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- ================= PRODUCT 8: U Clean – Herbal Sanitizer ================= -->
        <div class="product-card" data-id="1107" data-category="wellness" data-retailers="" data-name="u clean herbal hand sanitizer neem tulsi">
          <div class="card-media-box">
            <a href="product-u-clean.php" class="card-media-link" aria-label="View U Clean – Herbal Sanitizer">
              <img id="card-img-1107" src="https://healinghastha.com/wp-content/uploads/2021/04/WhatsApp-Image-2025-06-06-at-17.17.23_171c8683-1024x1024.jpg" alt="U Clean – Herbal Sanitizer" loading="lazy">
            </a>
            <div class="card-mini-gallery-strip" style="display:flex; align-items:center; justify-content:space-between; padding:6px 10px 0 10px; margin-top:4px;">
              <div style="display:flex; gap:6px;">
                <button type="button" class="card-mini-thumb" onclick="switchCardImage(1107, 'https://healinghastha.com/wp-content/uploads/2021/04/WhatsApp-Image-2025-06-06-at-17.17.23_171c8683-1024x1024.jpg', this)" onmouseenter="switchCardImage(1107, 'https://healinghastha.com/wp-content/uploads/2021/04/WhatsApp-Image-2025-06-06-at-17.17.23_171c8683-1024x1024.jpg', this)" title="Neem & Tulsi" style="width:34px; height:34px; padding:2px; border-radius:6px; border:1.5px solid var(--brand-terracotta, #c86d51); background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.15s;"><img src="https://healinghastha.com/wp-content/uploads/2021/04/WhatsApp-Image-2025-06-06-at-17.17.23_171c8683-1024x1024.jpg" alt="Neem & Tulsi" style="max-width:100%; max-height:100%; object-fit:contain;" loading="lazy"></button>
              </div>
              <a href="product-u-clean.php#tab-gallery" style="font-size:11px; font-weight:800; color:var(--brand-forest); text-decoration:none; background:#f1f5f9; padding:2px 8px; border-radius:12px; white-space:nowrap;" title="View authentic photo">📷 1 Photo</a>
            </div>
          </div>
          <div class="card-body">
            <div class="rating-row"><div class="rating-stars" style="color: #e27d60; letter-spacing: 2px;">★★★★★</div></div>
            <div style="display:flex; flex-wrap:wrap; gap:4px; margin: 4px 0 6px 0;">
              <span style="font-size:10.5px; font-weight:700; color:#1b4d3e; background:#f0fdf4; border:1px solid #bbf7d0; padding:1px 6px; border-radius:4px;">99.9% Defense</span>
              <span style="font-size:10.5px; font-weight:700; color:#1e40af; background:#eff6ff; border:1px solid #bfdbfe; padding:1px 6px; border-radius:4px;">Dryness &amp; Peeling</span>
              <span style="font-size:10.5px; font-weight:700; color:#92400e; background:#fef3c7; border:1px solid #fde68a; padding:1px 6px; border-radius:4px;">Cracked Skin Barrier</span>
            </div>
            <h3 class="product-title">
              <a href="product-u-clean.php">U Clean – Herbal Sanitizer</a>
            </h3>
            <p class="product-tagline">
              A 70% isopropyl alcohol-based hand sanitizer enriched with Aloe Vera, Tulasi, Neem and Turmeric extracts, along with Glycerine and Vitamin E for everyday hand hygiene.
            </p>
            <div class="price-row">
              <span class="current-price">₹50</span>
              <span class="taxes-note">100ml</span>
            </div>
            <div class="card-actions-hub">
              <div class="card-action-buttons">
                <a href="product-u-clean.php" class="btn-view-product">
                  <span>View Product</span>
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <button type="button" class="btn-add-cart-primary" onclick="addToCart(1107, 'U Clean – Herbal Sanitizer', 50, 'https://healinghastha.com/wp-content/uploads/2021/04/WhatsApp-Image-2025-06-06-at-17.17.23_171c8683-1024x1024.jpg')">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                  <span>Add to Cart</span>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= THE VISION BEHIND HEALING HASTHA (DR. B. MASTHAN YADAV) ================= -->
  <section class="founder-bio-section" id="founder-story">
    <div class="hh-container">
      <div class="founder-bio-card">
        
        <!-- Doctor Portrait -->
        <div class="founder-photo-wrap">
          <img src="doctor-headshot.png" alt="Dr. B. Masthan Yadav - Naturopathy Physician & Herbal Researcher" class="founder-photo" width="195" height="195" loading="lazy">
          <span class="founder-exp-badge">30+ Yrs Clinical Heritage</span>
        </div>

        <!-- Bio & Story Link -->
        <div class="founder-content-wrap">
          <span class="founder-eyebrow">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            CLINICAL EXPERIENCE &amp; AYURVEDIC FORMULATION
          </span>
          <h3>The Vision Behind Healing Hastha: Dr. B. Masthan Yadav</h3>
          <p class="founder-bio-text">
            Healing Hastha's formulations are guided by the experience and knowledge of Dr. B. Masthan Yadav, a Naturopathy Physician and Herbal Researcher with over 30 years of clinical experience.
          </p>
          <p class="founder-bio-text" style="margin-top: -4px;">
            Drawing on his understanding of traditional Ayurvedic practices, herbal ingredients and classical formulations, he focuses on developing products that bring traditional wellness approaches into convenient everyday routines.
          </p>
          <a href="our-story.php" class="founder-action-link">
            <span>Explore the Story Behind Healing Hastha &rarr;</span>
          </a>
        </div>

      </div>
    </div>
  </section>

  <!-- Live Knowledge Hub Section -->
  <section class="home-knowledge">

  <div class="home-knowledge__container">



    <!-- Section Header -->

    <div class="home-knowledge__header reveal active">



      <div class="home-knowledge__title-wrapper">



        <span class="home-knowledge__subtitle">

          Knowledge Hub

        </span>



        <h2 class="home-knowledge__title">

          Learn About

          <span class="home-knowledge__title-highlight">

            Natural Care

          </span>

        </h2>



      </div>



      <!-- View All Articles -->

      <a

        href="knowledge-hub.php"

        class="nav-link-custom home-knowledge__view-all"

      >

        View All Articles



        <i

          data-lucide="arrow-right"

          class="home-knowledge__view-all-icon animate-float"

        ></i>



      </a>



    </div>





    <!-- =========================================

         BLOG GRID

    ========================================== -->



    <div class="home-knowledge__grid">



      



        

          



          



          <!-- =========================================

               BLOG CARD

          ========================================== -->



          <div class="reveal active">





            <!--

              IMPORTANT:

              The complete card is inside this link.

              Therefore clicking anywhere on the card

              opens the individual blog.

            -->



            <a

              href="sleep-8-pain-relief-balm-muscle-care.php"

              class="home-knowledge__card-link"

            >





              <article class="home-knowledge__card">





                <!-- =================================

                     BLOG IMAGE

                ================================== -->



                <div class="home-knowledge__image-wrapper">



                  <img

                    src="https://healinghastha.com/wp-content/uploads/2026/11/Muscle_Stiffness_and_Everyday_Aches_Sleep_8_Pain_Relief_Balm-1024x470.webp"

                    alt="Sleep 8 Pain Relief Balm: Everyday Muscle Care and Comfort"

                    class="home-knowledge__image"

                    loading="lazy"

                    decoding="async"

                    width="400"

                    height="240"

                  />





                  <!-- Category -->



                  <span class="home-knowledge__category">



                    Herbal Products

                  </span>



                </div>





                <!-- =================================

                     BLOG CONTENT

                ================================== -->



                <div class="home-knowledge__content">





                  <!-- Reading Time -->



                  <div class="home-knowledge__meta">



                    <i data-lucide="clock"></i>



                    10                    min read



                  </div>





                  <!-- Blog Title -->



                  <h4 class="home-knowledge__card-title">



                    Sleep 8 Pain Relief Balm: Everyday Muscle Care and Comfort

                  </h4>





                  <!-- Blog Description -->



                  <p class="home-knowledge__card-desc">



                    Introduction A stiff neck after a long day at your desk, sore shoulders after a busy week, or tight legs [&hellip;]

                  </p>





                  <!-- Read More -->



                  <span class="home-knowledge__read-more">



                    Read Article



                    <i data-lucide="arrow-right"></i>



                  </span>





                </div>





              </article>





            </a>





          </div>





        

          



          



          <!-- =========================================

               BLOG CARD

          ========================================== -->



          <div class="reveal active">





            <!--

              IMPORTANT:

              The complete card is inside this link.

              Therefore clicking anywhere on the card

              opens the individual blog.

            -->



            <a

              href="blocked-nose-at-night-causes-natural-relief-tips-for-better-sleep.php"

              class="home-knowledge__card-link"

            >





              <article class="home-knowledge__card">





                <!-- =================================

                     BLOG IMAGE

                ================================== -->



                <div class="home-knowledge__image-wrapper">



                  <img

                    src="https://healinghastha.com/wp-content/uploads/2026/10/Healing-Hastha-RELX-Oil-Nightstand-Scene-1024x469.png"

                    alt="Blocked Nose at Night? Causes, Natural Relief &amp; Tips for Better Sleep"

                    class="home-knowledge__image"

                    loading="lazy"

                    decoding="async"

                    width="400"

                    height="240"

                  />





                  <!-- Category -->



                  <span class="home-knowledge__category">



                    Herbal Products

                  </span>



                </div>





                <!-- =================================

                     BLOG CONTENT

                ================================== -->



                <div class="home-knowledge__content">





                  <!-- Reading Time -->



                  <div class="home-knowledge__meta">



                    <i data-lucide="clock"></i>



                    6                    min read



                  </div>





                  <!-- Blog Title -->



                  <h4 class="home-knowledge__card-title">



                    Blocked Nose at Night? Causes, Natural Relief &amp; Tips for Better Sleep

                  </h4>





                  <!-- Blog Description -->



                  <p class="home-knowledge__card-desc">



                    Introduction A blocked or stuffy nose can make even a normal night feel uncomfortable. When breathing through the nose becomes [&hellip;]

                  </p>





                  <!-- Read More -->



                  <span class="home-knowledge__read-more">



                    Read Article



                    <i data-lucide="arrow-right"></i>



                  </span>





                </div>





              </article>





            </a>





          </div>





        

          



          



          <!-- =========================================

               BLOG CARD

          ========================================== -->



          <div class="reveal active">





            <!--

              IMPORTANT:

              The complete card is inside this link.

              Therefore clicking anywhere on the card

              opens the individual blog.

            -->



            <a

              href="benefits-of-aloe-vera-for-hair.php"

              class="home-knowledge__card-link"

            >





              <article class="home-knowledge__card">





                <!-- =================================

                     BLOG IMAGE

                ================================== -->



                <div class="home-knowledge__image-wrapper">



                  <img

                    src="https://healinghastha.com/wp-content/uploads/2022/05/Benefits-of-Aloe-Vera-for-Hair.jpg"

                    alt="Benefits of Aloe Vera for Hair"

                    class="home-knowledge__image"

                    loading="lazy"

                    decoding="async"

                    width="400"

                    height="240"

                  />





                  <!-- Category -->



                  <span class="home-knowledge__category">



                    Herbal Products

                  </span>



                </div>





                <!-- =================================

                     BLOG CONTENT

                ================================== -->



                <div class="home-knowledge__content">





                  <!-- Reading Time -->



                  <div class="home-knowledge__meta">



                    <i data-lucide="clock"></i>



                    4                    min read



                  </div>





                  <!-- Blog Title -->



                  <h4 class="home-knowledge__card-title">



                    Benefits of Aloe Vera for Hair

                  </h4>





                  <!-- Blog Description -->



                  <p class="home-knowledge__card-desc">



                    Aloe vera is a well-known super-hydrator that you&#8217;ve probably smeared on your body and face to help treat sunburned skin—but [&hellip;]

                  </p>





                  <!-- Read More -->



                  <span class="home-knowledge__read-more">



                    Read Article



                    <i data-lucide="arrow-right"></i>



                  </span>





                </div>





              </article>





            </a>





          </div>





        



      



      

    </div>



  </div>

</section>

  <!-- Live Testimonials Section -->
  <section class="home-testimonials">

    <div class="home-testimonials__spotlights">

      <div class="home-testimonials__spotlight-1"></div>

      <div class="home-testimonials__spotlight-2"></div>

    </div>



    <div class="home-testimonials__container">

      <!-- Header -->

      <div class="home-testimonials__header reveal active">

        <span class="home-testimonials__subtitle">Testimonials</span>

        <h2 class="home-testimonials__title">What Others Say</h2>

        <p class="home-testimonials__description">

          Join thousands of satisfied customers who have transformed their lives with our products.

        </p>

      </div>



      <!-- Horizontal Auto-Scrolling Reviews Marquee -->
      <?php
        $home_reviews = [
          [
            'name' => 'Priya Sharma',
            'location' => 'Mumbai',
            'seed' => 'Priya',
            'text' => '"After trying countless products, Healing Hastha\'s pain relief oil finally stopped my joint stiffness. Within days, I could walk without discomfort and the effect lasts so long!"'
          ],
          [
            'name' => 'Rajesh Kumar',
            'location' => 'Bangalore',
            'seed' => 'Rajesh',
            'text' => '"As someone who values natural products, I\'m impressed by the authentic Ayurvedic formula. No side effects, just pure goodness. My skin has never felt healthier."'
          ],
          [
            'name' => 'Ananya Patel',
            'location' => 'Delhi',
            'seed' => 'Ananya',
            'text' => '"The weight management powder is a game-changer! Combining it with lifestyle suggestions from Dr. Yadav, my digestion is better, and I feel so energetic and light."'
          ],
          [
            'name' => 'Suresh Reddy',
            'location' => 'Hyderabad',
            'seed' => 'Suresh',
            'text' => '"My parents have been using Dr. Maya Pain Relief Oil for knee discomfort for months now. The warming herbal relief is gentle, fast, and genuinely soothing."'
          ],
          [
            'name' => 'Meera Krishnan',
            'location' => 'Chennai',
            'seed' => 'Meera',
            'text' => '"Kaya Kalp Hair Oil noticeably reduced my hair fall within three weeks. It feels light, smells purely herbal, and leaves my scalp calm and nourished."'
          ],
          [
            'name' => 'Vikram Joshi',
            'location' => 'Pune',
            'seed' => 'Vikram',
            'text' => '"Relx Oil has been a lifesaver for my evening headaches and sinus congestion. Just a small drop gives calm, cooling relief without any harsh chemical smell."'
          ],
        ];
      ?>
      <div class="home-testimonials__marquee">
        <div class="home-testimonials__track">
          <?php for ($loop = 0; $loop < 2; $loop++): ?>
            <?php foreach ($home_reviews as $rev): ?>
              <div class="home-testimonials__slide"<?php echo $loop === 1 ? ' aria-hidden="true"' : ''; ?>>
                <div class="home-testimonials__card">
                  <div>
                    <div class="home-testimonials__quote-icon">
                      <i data-lucide="quote"></i>
                    </div>
                    <div class="home-testimonials__stars">
                      <i data-lucide="star"></i><i data-lucide="star"></i><i data-lucide="star"></i><i data-lucide="star"></i><i data-lucide="star"></i>
                    </div>
                    <p class="home-testimonials__text">
                      <?php echo htmlspecialchars($rev['text'], ENT_QUOTES, 'UTF-8'); ?>
                    </p>
                  </div>
                  <div class="home-testimonials__author-info">
                    <div class="home-testimonials__avatar">
                      <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=<?php echo urlencode($rev['seed']); ?>" alt="<?php echo htmlspecialchars($rev['name'], ENT_QUOTES, 'UTF-8'); ?>" />
                    </div>
                    <div>
                      <h5 class="home-testimonials__author-name"><?php echo htmlspecialchars($rev['name'], ENT_QUOTES, 'UTF-8'); ?></h5>
                      <span class="home-testimonials__author-location"><?php echo htmlspecialchars($rev['location'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endfor; ?>
        </div>
      </div>



      <!-- Dynamic numbers statistics row -->

      <div class="home-testimonials__stats-grid reveal active">

        <div>

          <div class="home-testimonials__stat-value">20+</div>

          <div class="home-testimonials__stat-label">Years Experience</div>

        </div>

        <div>

          <div class="home-testimonials__stat-value">50K+</div>

          <div class="home-testimonials__stat-label">Happy Customers</div>

        </div>

        <div>

          <div class="home-testimonials__stat-value">4.8</div>

          <div class="home-testimonials__stat-label">Average Rating</div>

        </div>

        <div>

          <div class="home-testimonials__stat-value">100%</div>

          <div class="home-testimonials__stat-label">Natural Ingredients</div>

        </div>

      </div>

    </div>

  </section>

  <!-- Comprehensive FAQs Section -->
    <!-- Comprehensive FAQs Section -->
  <section class="catalog-faq-section" id="faqs">
    <div class="hh-container">
      <div class="faq-header">
        <span style="font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: var(--brand-terracotta, #E27D60); background: #fdf2ee; padding: 4px 12px; border-radius: 20px; display: inline-block; margin-bottom: 10px;">Got Questions?</span>
        <h2>Frequently Asked Questions</h2>
        <p>Everything you need to know about Healing Hastha products, authenticity, authorized pharmacies, and Ayurvedic consultations.</p>
      </div>

      <div class="faq-grid">
        <div class="faq-card">
          <h4>Q1. Are Healing Hastha products available on Amazon, Apollo Pharmacy and MedPlus?</h4>
          <p>
            Yes. Healing Hastha products are available through our official Amazon Brand Store and authorised pharmacy partners, including Apollo Pharmacy and MedPlus. Our pharmacy availability currently covers Hyderabad, while Amazon provides nationwide access.
          </p>
        </div>

        <div class="faq-card">
          <h4>Q2. Are Healing Hastha products authentic when purchased online?</h4>
          <p>
            Absolutely. We supply products through authorised sales channels. Each product unit is tamper-evident sealed and carries the official Healing Hastha batch authentication hologram to help customers identify genuine products.
          </p>
        </div>

        <div class="faq-card">
          <h4>Q3. What are the benefits of ordering directly from Healing Hastha?</h4>
          <p>
            Ordering directly from Healing Hastha gives you access to fresh manufacturing batches straight from our AYUSH facility, complimentary telephonic consultation with our in-house Ayurvedic physicians and free delivery on eligible orders above ₹500.
          </p>
        </div>

        <div class="faq-card">
          <h4>Q4. How long does delivery take?</h4>
          <p>
            Delivery timelines depend on your location and chosen ordering platform. Customers in Hyderabad and supported metro locations can check Apollo 24/7 and MedPlus Mart for faster local delivery options. Nationwide delivery is available through Amazon.
          </p>
        </div>

        <div class="faq-card">
          <h4>Q5. Can I get medical guidance before purchasing a product?</h4>
          <p>
            Yes. You can use the 'Consult Ayurvedic Doctor' option on our website to connect with our certified Ayurvedic physicians. They can help you understand product suitability and provide guidance on the recommended application or usage routine.
          </p>
        </div>

        <div class="faq-card">
          <h4>Q6. Can I purchase Healing Hastha products in bulk?</h4>
          <p>
            For bulk orders, product availability and commercial enquiries, please contact our customer support team through the website's contact section.
          </p>
        </div>
      </div>
    </div>
  </section>

  <footer class="site-footer">
      <div class="site-footer__container">
        <div class="site-footer__grid">
          <!-- Brand column -->
          <div>
            <img src="https://healinghastha.com/wp-content/themes/flash-child/assets/Healing-Hastha-logo-White.png" alt="Healing Hastha Footer logo" class="header__logo-img" width="180" height="50" loading="lazy" decoding="async" style="max-width: 220px; margin-bottom: 1rem;">
            <p class="site-footer__brand-desc">
              Bringing you 20 years of Ayurvedic wisdom in every bottle.
              Natural, effective, and trusted by thousands.
            </p>
            <div class="site-footer__socials">
              <a href="https://www.facebook.com/profile.php?id=61581195128184" class="site-footer__social-link" target="_blank" rel="noopener noreferrer" title="Facebook" aria-label="Facebook">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
                  <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                </svg>
              </a>

              <a href="https://www.instagram.com/healing_hastha_health_private_/" class="site-footer__social-link" target="_blank" rel="noopener noreferrer" title="Instagram" aria-label="Instagram">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                  <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                  <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                </svg>
              </a>

              <a href="https://www.youtube.com/@HEALINGHASTAHEALTHPRIVATELIMIT" class="site-footer__social-link" target="_blank" rel="noopener noreferrer" title="YouTube" aria-label="YouTube">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
                  <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                </svg>
              </a>

              <a href="https://x.com/healinghasthapl" class="site-footer__social-link" target="_blank" rel="noopener noreferrer" title="X (Twitter)" aria-label="X (Twitter)">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
                  <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                </svg>
              </a>

            </div>
          </div>

          <!-- Quick Links -->
          <div>
            <h4 class="site-footer__heading">Quick Links</h4>
            <ul class="site-footer__list">
              <li><a href="our-products.php" class="site-footer__link">Products</a></li>
              <li><a href="our-story.php" class="site-footer__link">Our Story</a></li>
              <li><a href="knowledge-hub.php" class="site-footer__link">Knowledge Hub</a></li>
              <li><a href="contact-us.php" class="site-footer__link">Contact</a></li>
              <li><a href="#" class="site-footer__link">FAQs</a></li>
            </ul>
          </div>

          <!-- FOOTER PRODUCTS (Cached with transient for instant loading) -->
          <div class="footer-products">
            <h4 class="site-footer__heading">Our Products</h4>
            <ul class="footer-product-list">
                                    <li class="footer-product-item">
                          <a href="product-dr-maya.php" class="footer-product-link" style="color: #fff !important; font-size:14px; text-decoration:none;">
                              <span class="footer-product-name">Dr. MAYA Pain Relief Oil</span>
                                                                <span class="footer-product-category">(Herbal Products)</span>
                                                        </a>
                      </li>
                                            <li class="footer-product-item">
                          <a href="product-relx-oil.php" class="footer-product-link" style="color: #fff !important; font-size:14px; text-decoration:none;">
                              <span class="footer-product-name">Relx Oil</span>
                                                                <span class="footer-product-category">(Herbal Products)</span>
                                                        </a>
                      </li>
                                            <li class="footer-product-item">
                          <a href="product-sleep-8.php" class="footer-product-link" style="color: #fff !important; font-size:14px; text-decoration:none;">
                              <span class="footer-product-name">Sleep 8</span>
                                                                <span class="footer-product-category">(Herbal Products)</span>
                                                        </a>
                      </li>
                                            <li class="footer-product-item">
                          <a href="product-tytus-slim-powder.php" class="footer-product-link" style="color: #fff !important; font-size:14px; text-decoration:none;">
                              <span class="footer-product-name">Tytus Slim Powder</span>
                                                                <span class="footer-product-category">(Herbal Products)</span>
                                                        </a>
                      </li>
                                            <li class="footer-product-item">
                          <a href="product-u-clean.php" class="footer-product-link" style="color: #fff !important; font-size:14px; text-decoration:none;">
                              <span class="footer-product-name">U Clean &#8211; Herbal Hand Sanitizer</span>
                                                                <span class="footer-product-category">(Herbal Products)</span>
                                                        </a>
                      </li>
                                            <li class="footer-product-item">
                          <a href="product-six-e.php" class="footer-product-link" style="color: #fff !important; font-size:14px; text-decoration:none;">
                              <span class="footer-product-name">SIX E</span>
                                                                <span class="footer-product-category">(Herbal Products)</span>
                                                        </a>
                      </li>
                                            <li class="footer-product-item">
                          <a href="product-kaidarya-hair-oil.php" class="footer-product-link" style="color: #fff !important; font-size:14px; text-decoration:none;">
                              <span class="footer-product-name">Kaidarya Herbal Hair Oil</span>
                                                                <span class="footer-product-category">(Herbal Products)</span>
                                                        </a>
                      </li>
                                            <li class="footer-product-item">
                          <a href="product-ekhamukhi-oil.php" class="footer-product-link" style="color: #fff !important; font-size:14px; text-decoration:none;">
                              <span class="footer-product-name">Ekhamukhi Oil</span>
                                                                <span class="footer-product-category">(Herbal Products)</span>
                                                        </a>
                      </li>
                                  </ul>
          </div>

          <!-- Get In Touch info -->
          <div>
            <h4 class="site-footer__heading">Get in Touch</h4>
            <ul class="site-footer__list">
              <li>
                <a href="tel:+919000990005" class="site-footer__contact-item">
                  <i data-lucide="phone" style="width: 14px; height: 14px; margin-top: 5px;"></i>
                  <span>+91 9000990005</span>
                </a>
              </li>
              <li>
                <a href="mailto:products@healinghastha.com" class="site-footer__contact-item">
                  <i data-lucide="mail" style="width: 14px; height: 14px; margin-top: 5px;"></i>
                  <span>products@healinghastha.com</span>
                </a>
              </li>
              <li>
                <div class="site-footer__contact-item">
                  <i data-lucide="map-pin" style="width: 14px; height: 14px; margin-top: 5px;"></i>
                  <span>
                    10/C/1, 1st Floor, Plot No.17,<br />
                    Movva Nest, Nizampet X-Road,<br />
                    Kukatpally, Hyderabad – 500090, TS
                  </span>
                </div>
              </li>
            </ul>
          </div>
        </div>

        <!-- Bottom Bar -->
        <div class="site-footer__bottom">
          <p class="mb-0">
            © <?php echo date("Y"); ?> Healing Hastha Health Private Limited. All rights reserved.<br>
            Designed & developed by <a href="https://gadigitalsolutions.com" style="color: #e27d60;">GA Digital Solutions</a>
          </p>
          <div class="site-footer__bottom-links">
            <a href="privacy-policy.php" class="site-footer__bottom-link">Privacy Policy</a>
            <a href="terms-and-conditions.php" class="site-footer__bottom-link">Terms & Conditions</a>
            <a href="refund-policy.php" class="site-footer__bottom-link">Refund Policy</a>
            <a href="shipping-policy.php" class="site-footer__bottom-link">Shipping Policy</a>
          </div>
        </div>

        <!-- SEO Badges -->
        <div class="site-footer__badges">
          <span>🌿 100% Natural</span>
          <span>•</span>
          <span>🇮🇳 Made in India</span>
          <span>•</span>
          <span>✨ Chemical Free</span>
          <span>•</span>
          <span>⭐ Trusted by 50,000+</span>
        </div>
      </div>
    </footer>

  
  <!-- Slide-Out Cart Drawer -->
  <div class="cart-drawer-overlay" id="cartDrawerOverlay" onclick="closeCart()"></div>
  <aside class="cart-drawer" id="cartDrawer" aria-label="Remedies Shopping Basket">
    <div class="cart-drawer-header">
      <h3 style="margin:0; font-family:var(--font-display, 'Playfair Display', serif); font-size:20px; font-weight:700;">Your Remedies Basket</h3>
      <button type="button" class="cart-drawer-close" onclick="closeCart()" aria-label="Close basket">&times;</button>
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
        <span id="cartSubtotal" style="font-weight:700; color:var(--brand-forest);">₹0</span>
      </div>
      <a href="checkout.php" class="btn-checkout-direct">Proceed to Secure Checkout →</a>
      <button type="button" class="btn-continue-shopping" onclick="closeCart()" style="background:none; border:none; cursor:pointer; width:100%; text-align:center; padding:8px 0; color:var(--text-muted); font-size:13.5px; font-weight:600;">← Continue Exploring Remedies</button>
    </div>
  </aside>

<!-- Scripts -->
  <script>
  
  // 3D Carousel Products Definition
  window.products = [
    {
      id: 2305,
      slug: "dr-maya-pain-relief-oil",
      name: "Dr. MAYA Pain Relief Oil",
      category: "Herbal Products",
      price: 599,
      regularPrice: 599,
      salePrice: 0,
      onSale: false,
      image: "https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-1.webp",
      permalink: "product-dr-maya.php",
      shortDescription: "An Ayurvedic herbal massage oil formulated to provide soothing relief from everyday back, neck, shoulder, knee and muscle aches. Its non-sticky, non-greasy formula makes application easy.",
      rating: 5,
      reviewCount: 5
    },
    {
      id: 736,
      slug: "relx-oil",
      name: "Relx Oil",
      category: "Herbal Products",
      price: 99,
      regularPrice: 99,
      salePrice: 0,
      onSale: false,
      image: "https://healinghastha.com/wp-content/uploads/2021/03/Healing-Hastha-Relx-Oil-12.webp",
      permalink: "product-relx-oil.php",
      shortDescription: "A convenient Ayurvedic roll-on featuring aromatic botanical oils. Designed for easy external application to support comfort during headaches and nasal congestion.",
      rating: 5,
      reviewCount: 5
    },
    {
      id: 2267,
      slug: "sleep-8",
      name: "Sleep 8",
      category: "Herbal Products",
      price: 199,
      regularPrice: 199,
      salePrice: 0,
      onSale: false,
      image: "https://healinghastha.com/wp-content/uploads/2026/09/Sleep-8-2.webp",
      permalink: "product-sleep-8.php",
      shortDescription: "A classical Ayurvedic balm formulated with aromatic oils for gentle massage on the temples and forehead. A soothing addition to your relaxation and bedtime routine.",
      rating: 5,
      reviewCount: 5
    },
    {
      id: 738,
      slug: "tytus-slim-powder",
      name: "Tytus Slim Powder",
      category: "Herbal Products",
      price: 750,
      regularPrice: 1179,
      salePrice: 750,
      onSale: true,
      image: "https://healinghastha.com/wp-content/uploads/2021/03/Slim_Powder_Img-1024x1024.jpg",
      permalink: "product-tytus-slim-powder.php",
      shortDescription: "An herbal green tea blend featuring Yashthimadhu, Shunthi, Dalchini, Vrukshamla, Amlaki and Haridra. A refreshing beverage to complement your weight management and wellness routine.",
      rating: 5,
      reviewCount: 5
    },
    {
      id: 1107,
      slug: "u-clean-herbal-hand-sanitizer",
      name: "U Clean - Herbal Hand Sanitizer",
      category: "Herbal Products",
      price: 50,
      regularPrice: 80,
      salePrice: 50,
      onSale: true,
      image: "https://healinghastha.com/wp-content/uploads/2021/04/WhatsApp-Image-2025-06-06-at-17.17.23_171c8683-1024x1024.jpg",
      permalink: "product-u-clean.php",
      shortDescription: "A 70% isopropyl alcohol-based hand sanitizer enriched with Aloe Vera, Tulasi, Neem and Turmeric extracts, along with Glycerine and Vitamin E for everyday hand hygiene.",
      rating: 5,
      reviewCount: 5
    },
    {
      id: 1009,
      slug: "six-e",
      name: "SIX E",
      category: "Herbal Products",
      price: 499,
      regularPrice: 499,
      salePrice: 0,
      onSale: false,
      image: "https://healinghastha.com/wp-content/uploads/2021/03/Six_E_Img-2-1024x1024.jpg",
      permalink: "product-six-e.php",
      shortDescription: "An Ayurvedic men's vitality formulation featuring Ashwagandha, Gokhru, Safed Musli, Vidarikhand, Shatavari, Kapikachhu, Shilajit and Akkarkarabha. Designed to complement men's wellness routines.",
      rating: 5,
      reviewCount: 5
    },
    {
      id: 1144,
      slug: "kaidarya-herbal-hair-oil",
      name: "Kaidarya Herbal Hair Oil",
      category: "Herbal Products",
      price: 199,
      regularPrice: 199,
      salePrice: 0,
      onSale: false,
      image: "https://healinghastha.com/wp-content/uploads/2021/03/Kaidarya-Hair-Oil-Cover-image-1024x1024.webp",
      permalink: "product-kaidarya-hair-oil.php",
      shortDescription: "A traditional Ayurvedic herbal hair oil formulated to nourish the scalp and hair, support hair care and maintain healthy-looking, naturally shiny hair.",
      rating: 5,
      reviewCount: 5
    },
    {
      id: 737,
      slug: "ekhamukhi-oil",
      name: "Ekhamukhi Oil",
      category: "Herbal Products",
      price: 4999,
      regularPrice: 8000,
      salePrice: 4999,
      onSale: true,
      image: "https://healinghastha.com/wp-content/uploads/2021/03/WhatsApp-Image-2025-06-06-at-17.06.56_4d0cbf66-1024x1024.jpg",
      permalink: "product-ekhamukhi-oil.php",
      shortDescription: "Experience luxurious skincare with 24K gold flakes, almond milk, coconut milk and germ seed oil. This premium serum oil helps nourish the skin and enhance its natural-looking radiance and glow.",
      rating: 5,
      reviewCount: 5
    }
  ];

  function init3DCarousel() {
    var stage = document.querySelector('[data-carousel-stage]');
    var infoContainer = document.querySelector('[data-carousel-info]');
    var prevBtn = document.querySelector('[data-carousel-prev]');
    var nextBtn = document.querySelector('[data-carousel-next]');
    var indicatorsContainer = document.querySelector('[data-carousel-indicators]');
    if (!stage || !window.products || !Array.isArray(window.products) || window.products.length === 0) return;

    var carouselProducts = window.products;
    var total = carouselProducts.length;
    var current = 0;
    var autoplayInterval = null;

    if (indicatorsContainer) {
      indicatorsContainer.innerHTML = '';
      carouselProducts.forEach(function (_, idx) {
        var btn = document.createElement('button');
        btn.className = 'indicator-pill';
        btn.setAttribute('aria-label', 'Go to slide ' + (idx + 1));
        btn.style.width = idx === current ? '36px' : '8px';
        btn.style.backgroundColor = idx === current ? 'transparent' : 'rgba(255,255,255,0.2)';
        if (idx === current) {
          btn.innerHTML = '<div class="indicator-progress" style="width: 100%; height: 100%; border-radius: 3px; background: linear-gradient(90deg, #E27D60, #C7E9D0);"></div>';
        }
        btn.addEventListener('click', function () {
          current = idx;
          updateCarousel();
          resetAutoplay();
        });
        indicatorsContainer.appendChild(btn);
      });
    }

    stage.innerHTML = '';
    carouselProducts.forEach(function (product, idx) {
      var card = document.createElement('div');
      card.className = 'carousel-3d-card';
      card.dataset.index = idx;
      var imageUrl = product.image || '';
      card.innerHTML =
        '<div class="w-100 h-100 position-relative rounded-4 overflow-hidden shadow-lg" style="transition: var(--transition-smooth, all 0.4s ease); cursor: pointer;">' +
        '<div class="active-border d-none position-absolute" style="inset: -3px; z-index: 0; border-radius: 26px; overflow: hidden;">' +
        '<div style="width: 100%; height: 100%; background: conic-gradient(from var(--border-angle, 0deg), #E27D60, #1B4D3E, #C7E9D0, #E27D60, #FFE5D9, #1B4D3E, #E27D60); animation: spinBorder 3s linear infinite;"></div>' +
        '</div>' +
        '<div class="position-relative w-100 h-100 bg-white rounded-4 overflow-hidden shadow" style="z-index: 1;">' +
        '<img src="' + imageUrl + '" alt="' + (product.name || '') + '" class="w-100 h-100 object-fit-cover" loading="eager">' +
        '<div class="position-absolute inset-0 pointer-events-none" style="background: linear-gradient(135deg, rgba(255,255,255,0.18) 0%, rgba(255,255,255,0.04) 30%, transparent 55%);"></div>' +
        '<div class="position-absolute inset-0 pointer-events-none" style="background: linear-gradient(to top, rgba(0,0,0,0.2) 0%, transparent 50%);"></div>' +
        '</div>' +
        '</div>';

      card.addEventListener('click', function () {
        var offset = idx - current;
        if (offset > total / 2) offset -= total;
        if (offset < -total / 2) offset += total;
        if (Math.abs(offset) === 1) {
          current = idx;
          updateCarousel();
          resetAutoplay();
        } else if (offset === 0 && product.permalink && product.permalink !== '#') {
          window.location.href = product.permalink;
        }
      });
      stage.appendChild(card);
    });

    function updateCarousel(isInitial) {
      var cards = stage.querySelectorAll('.carousel-3d-card');
      cards.forEach(function (card) {
        var idx = parseInt(card.dataset.index, 10);
        var offset = idx - current;
        if (offset > total / 2) offset -= total;
        if (offset < -total / 2) offset += total;
        var isActive = (offset === 0);
        var isSide = (Math.abs(offset) === 1);
        var cardInner = card.querySelector('.w-100');
        var activeBorder = card.querySelector('.active-border');

        if (isActive) {
          card.style.zIndex = '10';
          card.style.pointerEvents = 'auto';
          card.style.cursor = 'default';
          card.style.filter = 'blur(0px)';
          card.style.opacity = '1';
          card.style.transform = 'translate3d(0, 0, 60px) scale(1) rotateY(0deg)';
          if (cardInner) {
            cardInner.style.animation = 'heroCardFloat 3s ease-in-out infinite';
            cardInner.style.boxShadow = '0 30px 60px rgba(0,0,0,0.4), 0 0 40px rgba(226,125,96,0.15)';
          }
          if (activeBorder) activeBorder.classList.remove('d-none');
        } else if (isSide) {
          card.style.zIndex = '5';
          card.style.pointerEvents = 'auto';
          card.style.cursor = 'pointer';
          card.style.filter = 'blur(1.5px)';
          card.style.opacity = '0.55';
          if (cardInner) {
            cardInner.style.animation = 'none';
            cardInner.style.boxShadow = '0 16px 30px rgba(0,0,0,0.3)';
          }
          var angle = offset === -1 ? 42 : -42;
          var shiftX = offset === -1 ? '-76%' : '76%';
          card.style.transform = 'translate3d(' + shiftX + ', 0, -60px) scale(0.6) rotateY(' + angle + 'deg)';
          if (activeBorder) activeBorder.classList.add('d-none');
        } else {
          card.style.zIndex = '0';
          card.style.pointerEvents = 'none';
          card.style.cursor = 'default';
          card.style.filter = 'blur(4px)';
          card.style.opacity = '0';
          if (cardInner) cardInner.style.animation = 'none';
          var hideShiftX = offset < 0 ? '-100%' : '100%';
          card.style.transform = 'translate3d(' + hideShiftX + ', 0, -200px) scale(0.45) rotateY(0deg)';
          if (activeBorder) activeBorder.classList.add('d-none');
        }
      });

      if (indicatorsContainer) {
        var pills = indicatorsContainer.querySelectorAll('.indicator-pill');
        pills.forEach(function (pill, idx) {
          pill.style.width = idx === current ? '36px' : '8px';
          pill.style.backgroundColor = idx === current ? 'transparent' : 'rgba(255,255,255,0.2)';
          if (idx === current) {
            pill.innerHTML = '<div class="indicator-progress" style="width: ' + (isInitial ? '100%' : '0%') + '; height: 100%; border-radius: 3px; background: linear-gradient(90deg, #E27D60, #C7E9D0);' + (isInitial ? '' : ' animation: progressBarAnim 4s linear forwards;') + '"></div>';
          } else {
            pill.innerHTML = '';
          }
        });
      }

      if (infoContainer) {
        var activeProd = carouselProducts[current];
        if (activeProd) {
          if (isInitial && infoContainer.innerHTML.trim().length > 0) {
            infoContainer.style.opacity = '1';
            infoContainer.style.transform = 'none';
          } else {
            infoContainer.style.opacity = '0';
            infoContainer.style.transform = 'translateY(10px)';
            setTimeout(function () {
              infoContainer.innerHTML =
                '<span class="d-inline-block px-3 py-1 text-uppercase text-white rounded-pill mb-2 font-semibold" style="background: rgba(226,125,96,0.9); font-size: 11px; letter-spacing: 1px;">' + (activeProd.category || 'Herbal Products').toUpperCase() + '</span>' +
                '<h3 class="h1 text-white mb-2 font-display" style="font-family: var(--font-display, serif); font-size: 2.3rem; font-weight: 600; letter-spacing: -0.5px;">' + (activeProd.name || '') + '</h3>' +
                '<p class="text-white-50 text-sm mb-4 mx-auto" style="min-height: 20px; font-weight: 300; max-width: 380px; font-size: 14px; line-height: 1.55;">' + (activeProd.shortDescription || '') + '</p>' +
                '<a href="' + (activeProd.permalink || 'our-products.php') + '" class="d-inline-flex align-items-center gap-2 px-4 py-2 border border-white-20 rounded-pill text-white text-decoration-none text-sm font-semibold hover-bg-white-text-forest" style="transition: var(--transition-smooth, all 0.3s ease); background: rgba(255,255,255,0.08); border: 1.5px solid rgba(255,255,255,0.35); font-size: 14px;">' +
                'View Product &rarr;' +
                '</a>';
              infoContainer.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
              infoContainer.style.opacity = '1';
              infoContainer.style.transform = 'translateY(0)';
            }, 150);
          }
        }
      }
    }

    if (prevBtn) {
      prevBtn.addEventListener('click', function () {
        current = (current - 1 + total) % total;
        updateCarousel(false);
        resetAutoplay();
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', function () {
        current = (current + 1) % total;
        updateCarousel(false);
        resetAutoplay();
      });
    }

    function startAutoplay() {
      autoplayInterval = setInterval(function () {
        current = (current + 1) % total;
        updateCarousel(false);
      }, 4000);
    }

    function resetAutoplay() {
      if (autoplayInterval) clearInterval(autoplayInterval);
      startAutoplay();
    }

    updateCarousel(true);
    startAutoplay();
  }


  
    // Product Database for Multi-Channel Routing
    const productCatalog = {
      2305: {
        name: "Dr. MAYA Pain Relief Oil",
        price: 599,
        img: "https://healinghastha.com/wp-content/uploads/2026/09/Dr-maya-1-1024x1024.webp",
        channels: [
          {
            name: "Healing Hastha Official",
            badge: "Best Deal",
            badgeClass: "best-deal",
            desc: "Guaranteed freshest manufacturing batch straight from clinic • Free delivery on orders above ₹500",
            btnText: "Buy Direct (₹599)",
            btnClass: "direct",
            url: "/our-products/?add-to-cart=2305"
          },
          {
            name: "Amazon India", logo: "Amazon_logo.svg",
            badge: "Official Store",
            badgeClass: "prime",
            desc: "Official brand store & fast doorstep delivery",
            btnText: "Buy on Amazon →",
            btnClass: "partner",
            url: "https://www.amazon.in/dp/B0HMWXMLBF"
          }
        ]
      },
      736: {
        name: "Relx Oil (Headache, Nose Stiffness & Snoring Roll-on)",
        price: 99,
        img: "https://healinghastha.com/wp-content/uploads/2021/03/Healing-Hastha-Relx-Oil-12-1024x1024.webp",
        channels: [
          {
            name: "Healing Hastha Official",
            badge: "Direct Value",
            badgeClass: "best-deal",
            desc: "Direct batch assurance & WhatsApp doctor guidance",
            btnText: "Buy Direct (₹99)",
            btnClass: "direct",
            url: "/our-products/?add-to-cart=736"
          },
          {
            name: "MedPlus Mart", logo: "medplus_logo.jpg",
            badge: "Stores & Online",
            badgeClass: "express",
            desc: "Available at neighborhood MedPlus pharmacies across Telangana & AP",
            btnText: "Buy on MedPlus →",
            btnClass: "partner",
            url: "https://www.medplusmart.com/product/relx-oil-roll-on-8ml_relx0001"
          },
          {
            name: "Apollo Pharmacy", logo: "apollo_pharmacy_logo.png",
            badge: "In-Store & Online",
            badgeClass: "express",
            desc: "Available via Apollo 24/7 or in-store across Hyderabad",
            btnText: "Buy on Apollo →",
            btnClass: "partner",
            url: "https://www.apollopharmacy.in/otc/relx-oil-rollon-8ml"
          },
          {
            name: "Amazon India", logo: "Amazon_logo.svg",
            badge: "Doorstep Delivery",
            badgeClass: "prime",
            desc: "Official brand store & fast doorstep delivery",
            btnText: "Buy on Amazon →",
            btnClass: "partner",
            url: "https://www.amazon.in/dp/B0HL592Z79"
          }
        ]
      },
      2267: {
        name: "Sleep 8 Pain Relief Balm (50g)",
        price: 199,
        img: "https://healinghastha.com/wp-content/uploads/2026/09/Sleep-8-2-1024x1024.webp",
        channels: [
          {
            name: "Healing Hastha Official",
            badge: "Direct Value",
            badgeClass: "best-deal",
            desc: "Includes free physician consultation for chronic sleep guidance",
            btnText: "Buy Direct (₹199)",
            btnClass: "direct",
            url: "/our-products/?add-to-cart=2267"
          },
          {
            name: "Apollo Pharmacy", logo: "apollo_pharmacy_logo.png",
            badge: "In-Store & Online",
            badgeClass: "express",
            desc: "Order on Apollo 24/7 app or pickup at nearest Apollo chemist",
            btnText: "Buy on Apollo →",
            btnClass: "partner",
            url: "https://www.apollopharmacy.in/otc/sleep-8-pain-relief-balm-50g"
          },
          {
            name: "MedPlus Mart", logo: "medplus_logo.jpg",
            badge: "Pharmacy Pickup",
            badgeClass: "express",
            desc: "Same-day delivery and reward points on MedPlus",
            btnText: "Buy on MedPlus →",
            btnClass: "partner",
            url: "https://www.medplusmart.com/product/sleep-8-pain-relief-balm-50gm_slee0027"
          }
        ]
      }
    };

    // Cart Management
    let cart = [];

    // Load cart from localStorage if available
    try {
      const savedCart = localStorage.getItem('hh_cart');
      if (savedCart) {
        cart = JSON.parse(savedCart);
      }
    } catch(e) {
      console.log('localStorage unavailable', e);
    }
    updateCartUI();

    function saveCart() {
      try {
        localStorage.setItem('hh_cart', JSON.stringify(cart));
      } catch(e) {}
    }

    function addToCart(id, name, price, img) {
      const existing = cart.find(item => item.id === id);
      if (existing) {
        openCart();
        return;
      }
      cart.push({ id, name, price, img, qty: 1 });
      saveCart();
      updateCartUI();
      openCart();
    }

    function updateCatalogCardButtons() {
      const cards = document.querySelectorAll('.product-card');
      cards.forEach(card => {
        const idAttr = card.getAttribute('data-id');
        if (!idAttr) return;
        const cardId = parseInt(idAttr, 10);
        const cartItem = cart.find(item => item.id === cardId);
        const btn = card.querySelector('.btn-add-cart-primary');
        if (!btn) return;

        if (cartItem && cartItem.qty > 0) {
          btn.classList.add('in-cart');
          btn.innerHTML = `
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
            <span>View Basket</span>
          `;
          btn.setAttribute('aria-label', `View ${cartItem.name} in basket`);
          btn.title = `In your basket (${cartItem.qty}). Click to view basket.`;
        } else {
          btn.classList.remove('in-cart');
          btn.innerHTML = `
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            <span>Add to Cart</span>
          `;
          btn.setAttribute('aria-label', 'Add to Cart');
          btn.title = 'Add to Cart';
        }
      });
    }

        function updateCartUI() {
      const totalCount = cart.reduce((sum, item) => sum + (item.qty || item.quantity || 1), 0);
      const countBadges = document.querySelectorAll('#cartCountBadge, #cartBadge, [data-cart-badge]');
      countBadges.forEach(b => { b.textContent = totalCount; });

      updateCatalogCardButtons();

      const itemsContainer = document.getElementById('cartDrawerItems');
      const subtotalEl = document.getElementById('cartSubtotal');
      if (!itemsContainer || !subtotalEl) return;

      if (cart.length === 0) {
        itemsContainer.innerHTML = `
          <div style="text-align: center; color: var(--text-muted); padding: 40px 0;">
            <p>Your basket is currently empty.</p>
          </div>
        `;
        subtotalEl.textContent = "₹0";
        return;
      }

      let subtotal = 0;
      let html = '<div style="display:flex; flex-direction:column; gap:16px;">';
      cart.forEach(item => {
        const itemTotal = item.price * (item.qty || item.quantity || 1);
        subtotal += itemTotal;
        html += `
          <div style="display:flex; align-items:center; gap:12px; padding-bottom:14px; border-bottom:1px solid #e2e8f0;">
            <img src="${item.img}" style="width:52px; height:52px; object-fit:contain; background:#ffffff; border:1px solid #e2e8f0; border-radius:8px; padding:4px;">
            <div style="flex-grow:1;">
              <h5 style="font-size:14px; font-weight:700; color:var(--text-main); line-height:1.2;">${item.name}</h5>
              <div style="font-size:13px; color:var(--brand-forest); font-weight:800; margin-top:2px;">₹${item.price} &times; ${item.qty || item.quantity || 1} = ₹${itemTotal}</div>
            </div>
            <button onclick="removeFromCart(${item.id})" style="background:none; border:none; color:#ef4444; font-size:18px; cursor:pointer; padding:4px;">&times;</button>
          </div>
        `;
      });
      html += '</div>';
      itemsContainer.innerHTML = html;
      subtotalEl.textContent = '₹' + subtotal.toLocaleString('en-IN');
    }

    function removeFromCart(id) {
      cart = cart.filter(item => item.id !== id);
      saveCart();
      updateCartUI();
    }

    
      // Check if opened from PDP with #cart
      if (window.location.hash === '#cart') {
        setTimeout(() => {
          openCart();
        }, 150);
      }

    function openCart() {
      document.getElementById('cartDrawerOverlay').classList.add('active');
      document.getElementById('cartDrawer').classList.add('active');
    }

    function closeCart() {
      document.getElementById('cartDrawerOverlay').classList.remove('active');
      document.getElementById('cartDrawer').classList.remove('active');
    }

    var openCartBtnEl = document.getElementById('openCartBtn'); if (openCartBtnEl) openCartBtnEl.addEventListener('click', openCart);

    // "Where to Buy" Modal Handlers
    function openWhereToBuy(productId) {
      const data = productCatalog[productId];
      if (!data) return;

      document.getElementById('modalProductName').textContent = "Where to Buy: " + data.name;
      document.getElementById('modalProductHeading').textContent = data.name;
      document.getElementById('modalProductPrice').textContent = "₹" + data.price;
      document.getElementById('modalProductImg').src = data.img;

      let channelsHtml = '';
      data.channels.forEach(ch => {
        channelsHtml += `
          <div class="modal-channel-card ${ch.btnClass === 'direct' ? 'highlight' : ''}">
            <div class="modal-channel-info">
              <div class="modal-channel-name" style="display:flex; align-items:center; gap:8px;">
                ${ch.logo ? `<img src="${ch.logo}" alt="${ch.name}" style="height:20px; width:auto; max-width:32px; object-fit:contain; border-radius:3px;">` : ''}
                <span>${ch.name}</span>
                <span class="modal-channel-badge ${ch.badgeClass}">${ch.badge}</span>
              </div>
              <div class="modal-channel-desc">${ch.desc}</div>
            </div>
            <div class="modal-channel-action">
              <a href="${ch.url}" target="_blank" rel="noopener noreferrer" class="btn-channel-go ${ch.btnClass}">
                ${ch.btnText}
              </a>
            </div>
          </div>
        `;
      });

      document.getElementById('modalChannelsContainer').innerHTML = channelsHtml;
      document.getElementById('whereToBuyModal').classList.add('active');
    }

    function closeWhereToBuy() {
      document.getElementById('whereToBuyModal').classList.remove('active');
    }

    // Category & Retailer Filters
    const filterButtons = document.querySelectorAll('.filter-pill');
    const conditionPills = document.querySelectorAll('.condition-quick-pill');
    const productCards = document.querySelectorAll('.product-card');

    function setFilter(filterVal) {
      filterButtons.forEach(btn => {
        if (btn.getAttribute('data-filter') === filterVal) {
          btn.classList.add('active');
        } else {
          btn.classList.remove('active');
        }
      });

      productCards.forEach(card => {
        const cat = card.getAttribute('data-category') || '';
        const retailers = card.getAttribute('data-retailers') || '';

        if (filterVal === 'all') {
          card.style.display = 'flex';
        } else if (filterVal === 'apollo' || filterVal === 'medplus' || filterVal === 'amazon') {
          if (retailers.includes(filterVal)) {
            card.style.display = 'flex';
          } else {
            card.style.display = 'none';
          }
        } else {
          const categories = cat.split(/\s+/);
          if (categories.includes(filterVal)) {
            card.style.display = 'flex';
          } else {
            card.style.display = 'none';
          }
        }
      });
    }

    function switchCardImage(productId, imgUrl, btnEl) {
      const img = document.getElementById('card-img-' + productId);
      if (img) {
        img.src = imgUrl;
      }
      if (btnEl && btnEl.parentElement) {
        const siblings = btnEl.parentElement.querySelectorAll('.card-mini-thumb');
        siblings.forEach(s => { s.style.borderColor = '#cbd5e1'; });
        btnEl.style.borderColor = 'var(--brand-terracotta, #c86d51)';
      }
    }
    window.switchCardImage = switchCardImage;

    window.filterByCondition = function(targetIds, label, btnElement) {
      const wasActive = btnElement && btnElement.classList.contains('active');
      conditionPills.forEach(p => p.classList.remove('active'));
      if (wasActive) {
        setFilter('all');
        return;
      }
      if (btnElement) {
        btnElement.classList.add('active');
      }
      filterButtons.forEach(btn => btn.classList.remove('active'));
      const allowedIds = String(targetIds).split(',').map(s => s.trim());
      productCards.forEach(card => {
        const cardId = (card.getAttribute('data-id') || '').trim();
        card.style.display = allowedIds.includes(cardId) ? 'flex' : 'none';
      });
      const searchInput = document.getElementById('catalogSearch');
      if (searchInput) searchInput.value = '';
    };

    filterButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        conditionPills.forEach(p => p.classList.remove('active'));
        const f = btn.getAttribute('data-filter');
        setFilter(f);
      });
    });

    // Real-time Search
    const searchInput = document.getElementById('catalogSearch');
    if (searchInput) searchInput.addEventListener('input', (e) => {
      const term = e.target.value.toLowerCase().trim();
      productCards.forEach(card => {
        const name = card.getAttribute('data-name') || '';
        if (name.includes(term) || term === '') {
          card.style.display = 'flex';
        } else {
          card.style.display = 'none';
        }
      });
    });
  
    // ================= AUTOMATIC HORIZONTAL REVIEWS SLIDER =================
    let indexRevIndex = 0;
    let indexRevAutoTimer = null;
    let indexRevIsHovered = false;

    function initIndexReviewsSlider() {
      const track = document.getElementById('indexReviewsSliderTrack');
      const container = document.getElementById('indexReviewsSliderTrackContainer');
      const dotsContainer = document.getElementById('indexRevDots');
      if (!track || !container) return;

      const cards = track.querySelectorAll('.patient-review-card');
      const totalCards = cards.length;
      if (totalCards <= 1) return;

      if (dotsContainer) {
        dotsContainer.innerHTML = '';
        cards.forEach((_, idx) => {
          const dot = document.createElement('button');
          dot.type = 'button';
          dot.className = 'rev-dot' + (idx === 0 ? ' active' : '');
          dot.setAttribute('aria-label', 'Go to review ' + (idx + 1));
          dot.addEventListener('click', () => scrollToIndexReview(idx));
          dotsContainer.appendChild(dot);
        });
      }

      container.addEventListener('mouseenter', () => { indexRevIsHovered = true; });
      container.addEventListener('mouseleave', () => { indexRevIsHovered = false; });
      container.addEventListener('touchstart', () => { indexRevIsHovered = true; }, { passive: true });
      container.addEventListener('touchend', () => {
        setTimeout(() => { indexRevIsHovered = false; }, 2000);
      }, { passive: true });

      container.addEventListener('scroll', () => {
        const cardWidth = (cards[0].offsetWidth || 320) + 24;
        const currentPos = container.scrollLeft;
        const activeIdx = Math.round(currentPos / cardWidth);
        updateIndexReviewDots(Math.min(activeIdx, totalCards - 1));
      }, { passive: true });

      startIndexReviewAutoScroll();
    }

    function scrollToIndexReview(idx) {
      const container = document.getElementById('indexReviewsSliderTrackContainer');
      const track = document.getElementById('indexReviewsSliderTrack');
      if (!container || !track) return;

      const cards = track.querySelectorAll('.patient-review-card');
      if (!cards[idx]) return;

      indexRevIndex = idx;
      const targetLeft = cards[idx].offsetLeft - track.offsetLeft;
      container.scrollTo({ left: targetLeft, behavior: 'smooth' });
      updateIndexReviewDots(idx);
    }

    function scrollIndexReviews(direction) {
      const container = document.getElementById('indexReviewsSliderTrackContainer');
      const track = document.getElementById('indexReviewsSliderTrack');
      if (!container || !track) return;

      const cards = track.querySelectorAll('.patient-review-card');
      const total = cards.length;
      if (total === 0) return;

      indexRevIndex = (indexRevIndex + direction + total) % total;
      scrollToIndexReview(indexRevIndex);
    }

    function updateIndexReviewDots(activeIdx) {
      const dots = document.querySelectorAll('#indexRevDots .rev-dot');
      dots.forEach((dot, idx) => {
        if (idx === activeIdx) dot.classList.add('active');
        else dot.classList.remove('active');
      });
    }

    function startIndexReviewAutoScroll() {
      if (indexRevAutoTimer) clearInterval(indexRevAutoTimer);
      indexRevAutoTimer = setInterval(() => {
        if (indexRevIsHovered) return;
        const track = document.getElementById('indexReviewsSliderTrack');
        const container = document.getElementById('indexReviewsSliderTrackContainer');
        if (!track || !container) return;
        const cards = track.querySelectorAll('.patient-review-card');
        const total = cards.length;
        if (total <= 1) return;

        if (container.scrollLeft + container.clientWidth >= container.scrollWidth - 30) {
          indexRevIndex = 0;
        } else {
          indexRevIndex = (indexRevIndex + 1) % total;
        }
        scrollToIndexReview(indexRevIndex);
      }, 3800);
    }

    // Initialize on load
    function renderAllLucideIcons() {
      if (window.lucide && typeof window.lucide.createIcons === 'function') {
        window.lucide.createIcons();
      }
    }

    function openCartDrawer() {
      openCart();
    }

    // Expose cart functions globally
    window.openCart = openCart;
    window.openCartDrawer = openCartDrawer;
    window.closeCart = closeCart;
    window.addToCart = addToCart;
        window.removeFromCart = removeFromCart;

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

    document.addEventListener('DOMContentLoaded', function () {
      renderAllLucideIcons();
      if (typeof init3DCarousel === 'function') {
        init3DCarousel();
      }
      updateCartUI();
      const mobileBtn = document.getElementById('mobile-menu-open-btn');
      if (mobileBtn) {
        mobileBtn.addEventListener('click', openMobileNav);
      }
    });

    if (document.readyState !== 'loading') {
      renderAllLucideIcons();
      if (typeof init3DCarousel === 'function') {
        init3DCarousel();
      }
      updateCartUI();
    }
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
