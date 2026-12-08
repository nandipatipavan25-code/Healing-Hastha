<?php
/**
 * Healing Hastha - Master Header & Announcement Bar Partial
 * Expected optional variable: $active_nav ('home'|'products'|'story'|'knowledge'|'orders'|'contact'|'')
 */
$active_nav = $active_nav ?? '';
?>
<style>
  .announcement-bar {
    background: #0d2820 !important;
    color: #e2e8f0 !important;
    font-family: 'Montserrat', sans-serif !important;
    font-size: 12px !important;
    font-weight: 500 !important;
    letter-spacing: 0.3px !important;
    text-align: center !important;
    padding: 8px 16px !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
    position: sticky !important;
    top: 0 !important;
    z-index: 1001 !important;
    line-height: 1.4 !important;
  }
  .announcement-bar span {
    color: #f4d35e !important;
    font-weight: 600 !important;
  }

  .header {
    background: rgba(255, 255, 255, 0.96) !important;
    backdrop-filter: blur(12px) !important;
    -webkit-backdrop-filter: blur(12px) !important;
    border-bottom: 1px solid rgba(27, 77, 62, 0.08) !important;
    position: sticky !important;
    top: var(--hh-ann-h, 33px) !important;
    z-index: 1000 !important;
    width: 100% !important;
    margin: 0 !important;
    padding: 0 !important;
  }

  .header__container {
    max-width: 1280px !important;
    margin: 0 auto !important;
    padding: 12px 24px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 16px !important;
    box-sizing: border-box !important;
  }

  .header__logo-link {
    display: inline-flex !important;
    align-items: center !important;
    text-decoration: none !important;
    flex-shrink: 0 !important;
  }

  .header__logo-img {
    height: 46px !important;
    width: auto !important;
    max-width: 190px !important;
    object-fit: contain !important;
    display: block !important;
  }

  .header__nav-desktop {
    display: flex !important;
    align-items: center !important;
    gap: 6px !important;
  }

  .nav-link-custom {
    font-family: 'Montserrat', sans-serif !important;
    font-size: 14px !important;
    font-weight: 600 !important;
    color: #334155 !important;
    text-decoration: none !important;
    padding: 8px 16px !important;
    border-radius: 9999px !important;
    transition: all 0.2s ease !important;
    white-space: nowrap !important;
  }

  .nav-link-custom:hover {
    color: #1b4d3e !important;
    background: #f1f5f3 !important;
  }

  .nav-link-custom.active {
    background: #1b4d3e !important;
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(27, 77, 62, 0.22) !important;
  }

  .header__actions {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    flex-shrink: 0 !important;
  }

  .header__account-btn {
    display: flex !important;
    align-items: center !important;
    gap: 6px !important;
    font-family: 'Montserrat', sans-serif !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    color: #374151 !important;
    text-decoration: none !important;
    padding: 7px 14px !important;
    border-radius: 9999px !important;
    border: 1px solid #e2e8f0 !important;
    background: #ffffff !important;
    transition: all 0.2s ease !important;
    white-space: nowrap !important;
  }

  .header__account-btn:hover {
    background: #f3f4f6 !important;
    border-color: #9ca3af !important;
    color: #1b4d3e !important;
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
    color: #1b4d3e !important;
    text-decoration: none !important;
    border: none !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
    flex-shrink: 0 !important;
    padding: 0 !important;
  }

  .header__cart-btn:hover {
    background: #1b4d3e !important;
    color: #ffffff !important;
    transform: translateY(-1px) !important;
  }

  .header__cart-badge {
    position: absolute !important;
    top: -2px !important;
    right: -2px !important;
    background: #E27D60 !important;
    color: #ffffff !important;
    font-size: 11px !important;
    font-weight: 600 !important;
    height: 20px !important;
    min-width: 20px !important;
    border-radius: 10px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 0 5px !important;
    border: 2px solid #ffffff !important;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15) !important;
  }

  .header__mobile-toggle {
    display: none !important;
    background: none !important;
    border: none !important;
    color: #1b4d3e !important;
    cursor: pointer !important;
    padding: 8px !important;
  }

  .mobile-nav-overlay {
    position: fixed !important;
    inset: 0 !important;
    background: rgba(0, 0, 0, 0.5) !important;
    backdrop-filter: blur(4px) !important;
    z-index: 1998 !important;
    display: none !important;
    opacity: 0 !important;
    transition: opacity 0.3s ease !important;
  }

  .mobile-nav-overlay.active,
  .mobile-nav-overlay.open {
    display: block !important;
    opacity: 1 !important;
  }

  .mobile-nav-drawer {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    width: 300px !important;
    max-width: 85vw !important;
    height: 100vh !important;
    background: #ffffff !important;
    box-shadow: 4px 0 24px rgba(0, 0, 0, 0.15) !important;
    z-index: 1999 !important;
    transform: translateX(-100%) !important;
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
    display: flex !important;
    flex-direction: column !important;
  }

  .mobile-nav-drawer.active,
  .mobile-nav-drawer.open {
    transform: translateX(0) !important;
  }

  .mobile-nav-header {
    padding: 20px 24px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    border-bottom: 1px solid #f1f5f9 !important;
  }

  .mobile-nav-links {
    display: flex !important;
    flex-direction: column !important;
    padding: 16px 0 !important;
    overflow-y: auto !important;
  }

  .mobile-nav-item {
    padding: 14px 24px !important;
    font-size: 15px !important;
    font-weight: 600 !important;
    color: #334155 !important;
    text-decoration: none !important;
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    transition: all 0.2s ease !important;
  }

  .mobile-nav-item:hover {
    background: #f8fafc !important;
    color: #1b4d3e !important;
  }

  .mobile-nav-item.active {
    background: #1b4d3e !important;
    color: #ffffff !important;
  }

  .mobile-nav-icon {
    width: 20px !important;
    height: 20px !important;
    flex-shrink: 0 !important;
    color: #1b4d3e !important;
    stroke: currentColor !important;
    transition: color 0.2s ease !important;
  }

  .mobile-nav-item.active .mobile-nav-icon {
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
    .header__container {
      padding: 10px 14px !important;
      gap: 8px !important;
    }
    .header__logo-img {
      height: 40px !important;
      max-height: 40px !important;
      width: auto !important;
    }
    .header__actions {
      gap: 8px !important;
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
    .header__cart-btn {
      width: 40px !important;
      height: 40px !important;
    }
  }
</style>

<!-- Top Announcement Bar -->
<div class="announcement-bar">
  🌿 Free Delivery on all prepaid orders above ₹500 • <span>Authentic Classical Ayurveda direct from Valaja</span> • Certified AYUSH Facility
</div>

<header class="header">
  <div class="header__container">
    <button class="header__mobile-toggle" id="mobile-menu-open-btn" onclick="openMobileNav()" aria-label="Toggle Navigation Menu">
      <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <line x1="3" y1="12" x2="21" y2="12"></line>
        <line x1="3" y1="6" x2="21" y2="6"></line>
        <line x1="3" y1="18" x2="21" y2="18"></line>
      </svg>
    </button>

    <a href="index.php" class="header__logo-link">
      <img src="https://healinghastha.com/wp-content/uploads/2025/06/Healing-Hastha-logo.png" alt="Healing Hastha" class="header__logo-img" width="180" height="50" fetchpriority="high" decoding="async">
    </a>

    <nav class="header__nav-desktop">
      <a href="index.php" class="nav-link-custom<?php echo $active_nav === 'home' ? ' active' : ''; ?>">Home</a>
      <a href="our-products.php" class="nav-link-custom<?php echo $active_nav === 'products' ? ' active' : ''; ?>">Products</a>
      <a href="our-story.php" class="nav-link-custom<?php echo $active_nav === 'story' ? ' active' : ''; ?>">Our Story</a>
      <a href="knowledge-hub.php" class="nav-link-custom<?php echo $active_nav === 'knowledge' ? ' active' : ''; ?>">Knowledge Hub</a>
      <a href="orders.php" class="nav-link-custom<?php echo $active_nav === 'orders' ? ' active' : ''; ?>">Orders</a>
      <a href="contact-us.php" class="nav-link-custom<?php echo $active_nav === 'contact' ? ' active' : ''; ?>">Contact</a>
      <a href="signup.php" class="nav-link-custom<?php echo $active_nav === 'signup' ? ' active' : ''; ?>">Sign Up</a>
    </nav>

    <div class="header__actions">
      <a href="login.php" class="header__account-btn" id="headerUserBtn" title="Account / Sign In">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
          <circle cx="12" cy="7" r="4"></circle>
        </svg>
        <span class="header__account-text" id="headerUserName">Sign In</span>
      </a>
      <button type="button" class="header__cart-btn" onclick="if(typeof openCart === 'function'){ openCart(); } else { window.location.href='checkout.php'; }" aria-label="Shopping cart">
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
    <a href="index.php" class="mobile-nav-item<?php echo $active_nav === 'home' ? ' active' : ''; ?>">
      <svg class="mobile-nav-icon" viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 10.5L12 3l9 7.5"/><path d="M5 9.5V20a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1V9.5"/></svg>
      <span>Home</span>
    </a>
    <a href="our-products.php" class="mobile-nav-item<?php echo $active_nav === 'products' ? ' active' : ''; ?>">
      <svg class="mobile-nav-icon" viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
      <span>Our Herbal Products</span>
    </a>
    <a href="our-story.php" class="mobile-nav-item<?php echo $active_nav === 'story' ? ' active' : ''; ?>">
      <svg class="mobile-nav-icon" viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6V4a2 2 0 0 0-2-2h-1a.2.2 0 1 0 .3.3"/><path d="M8 15v1a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6v-4"/><circle cx="20" cy="10" r="2"/></svg>
      <span>Our Story (Dr. Masthan)</span>
    </a>
    <a href="knowledge-hub.php" class="mobile-nav-item<?php echo $active_nav === 'knowledge' ? ' active' : ''; ?>">
      <svg class="mobile-nav-icon" viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
      <span>Knowledge Hub</span>
    </a>
    <a href="orders.php" class="mobile-nav-item<?php echo $active_nav === 'orders' ? ' active' : ''; ?>">
      <svg class="mobile-nav-icon" viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
      <span>My Orders</span>
    </a>
    <a href="contact-us.php" class="mobile-nav-item<?php echo $active_nav === 'contact' ? ' active' : ''; ?>">
      <svg class="mobile-nav-icon" viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
      <span>Contact Us</span>
    </a>
    <a href="signup.php" class="mobile-nav-item<?php echo $active_nav === 'signup' ? ' active' : ''; ?>">
      <svg class="mobile-nav-icon" viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
      <span>Sign Up</span>
    </a>
    <a href="login.php" class="mobile-nav-item" id="mobileAccountLink">
      <svg class="mobile-nav-icon" viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      <span>Sign In / Register</span>
    </a>
  </nav>
</aside>

<script>
  window.openMobileNav = window.openMobileNav || function () {
    document.getElementById('mobileNavDrawer')?.classList.add('active', 'open');
    document.getElementById('mobileNavOverlay')?.classList.add('active', 'open');
  };
  window.closeMobileNav = window.closeMobileNav || function () {
    document.getElementById('mobileNavDrawer')?.classList.remove('active', 'open');
    document.getElementById('mobileNavOverlay')?.classList.remove('active', 'open');
  };
  (function () {
    function syncAnnHeight() {
      var bar = document.querySelector('.announcement-bar');
      if (bar) {
        document.documentElement.style.setProperty('--hh-ann-h', bar.offsetHeight + 'px');
      }
    }
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', syncAnnHeight);
    } else {
      syncAnnHeight();
    }
    window.addEventListener('resize', syncAnnHeight);
  })();
</script>
