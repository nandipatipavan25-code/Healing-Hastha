<?php
/**
 * Healing Hastha - Shared Policy Page Template
 * Consistent typography (no 68px headings), responsive layout, and Healing Hastha branding.
 */
require_once __DIR__ . '/policy-data.php';

if (empty($policy_slug)) {
  $policy_slug = $_GET['policy'] ?? '';
}
if (empty($policy_slug)) {
  $req_path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
  $req_base = preg_replace('/\.php$/', '', basename($req_path));
  if (isset($hh_policies[$req_base])) {
    $policy_slug = $req_base;
  }
}

$policy = $hh_policies[$policy_slug] ?? null;
if (!$policy) {
  http_response_code(404);
  if (file_exists(__DIR__ . '/404.php')) {
    require __DIR__ . '/404.php';
  } else {
    echo '<h1>404 - Policy Not Found</h1>';
  }
  exit;
}

$req_uri_path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$base_href = str_starts_with($req_uri_path, '/healing-hastha/') ? '/healing-hastha/' : '/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <base href="<?php echo htmlspecialchars($base_href, ENT_QUOTES, 'UTF-8'); ?>">
  <title><?php echo htmlspecialchars($policy['meta_title'], ENT_QUOTES, 'UTF-8'); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($policy['meta_desc'], ENT_QUOTES, 'UTF-8'); ?>">
  <link rel="icon" href="https://healinghastha.com/wp-content/uploads/2025/06/Healing-Hastha-logo.png" type="image/png">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">

  <script src="https://unpkg.com/lucide@latest"></script>
  <link rel="stylesheet" href="live-style.css">

  <style>
    :root {
      --brand-forest: #1b4d3e;
      --brand-forest-dark: #0f3329;
      --brand-terracotta: #E27D60;
      --brand-cream: #fdfaf6;
      --brand-mint: #e8f5f0;
      --text-main: #1f2937;
      --text-body: #334155;
      --text-muted: #64748b;
      --border-subtle: #e2e8f0;
      --font-heading: 'Playfair Display', serif;
      --font-body: 'Manrope', sans-serif;
    }

    body {
      background-color: var(--brand-cream);
      color: var(--text-main);
      font-family: var(--font-body);
      margin: 0;
    }

    .announcement-bar {
      background: #0d2820 !important;
      color: #e2e8f0 !important;
      font-family: 'Manrope', sans-serif !important;
      font-size: 12px !important;
      font-weight: 500 !important;
      letter-spacing: 0.3px !important;
      text-align: center !important;
      padding: 8px 16px !important;
      position: sticky !important;
      top: 0 !important;
      z-index: 1001 !important;
    }

    .header {
      position: sticky !important;
      top: var(--hh-ann-h, 34px) !important;
      z-index: 1000 !important;
    }

    .header__account-btn {
      display: flex !important;
      align-items: center !important;
      gap: 6px !important;
      font-size: 13px !important;
      font-weight: 600 !important;
      color: #374151 !important;
      text-decoration: none !important;
      padding: 6px 12px !important;
      border-radius: 9999px !important;
      border: 1px solid var(--border-subtle) !important;
      background: #ffffff !important;
    }
    .header__account-btn:hover {
      background: #f3f4f6 !important;
      color: var(--brand-forest) !important;
      border-color: var(--brand-forest) !important;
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
      border: none !important;
      color: var(--brand-forest) !important;
      text-decoration: none !important;
    }
    .header__cart-btn:hover {
      background: var(--brand-forest) !important;
      color: #ffffff !important;
    }
    .header__cart-badge {
      position: absolute !important;
      top: -2px !important;
      right: -2px !important;
      background: #E27D60 !important;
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
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15) !important;
    }
    .header__mobile-toggle {
      display: none !important;
      background: none !important;
      border: none !important;
      color: var(--brand-forest) !important;
      cursor: pointer !important;
      padding: 8px !important;
    }

    .mobile-nav-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.5);
      backdrop-filter: blur(4px);
      z-index: 1998;
      display: none;
    }
    .mobile-nav-overlay.open {
      display: block;
    }
    .mobile-nav-drawer {
      position: fixed;
      top: 0;
      left: 0;
      width: 300px;
      max-width: 85vw;
      height: 100vh;
      background: #ffffff;
      box-shadow: 4px 0 24px rgba(0, 0, 0, 0.15);
      z-index: 1999;
      display: none;
      overflow-y: auto;
    }
    .mobile-nav-drawer.open {
      display: block;
    }
    .mobile-nav-header {
      padding: 18px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid #f1f5f9;
    }
    .mobile-nav-links {
      display: flex;
      flex-direction: column;
      padding: 12px 16px;
      gap: 6px;
    }
    .mobile-nav-item {
      display: block;
      padding: 10px 14px;
      border-radius: 10px;
      text-decoration: none;
      color: #1f2937;
      font-weight: 600;
      font-size: 14.5px;
    }
    .mobile-nav-item:hover {
      background: var(--brand-mint);
      color: var(--brand-forest);
    }

    .policy-page {
      max-width: 1280px;
      margin: 0 auto;
      padding: 36px 24px 72px;
      box-sizing: border-box;
    }

    .policy-breadcrumbs {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 8px;
      margin: 0 0 20px 0;
      font-size: 13px;
      color: var(--text-muted);
    }
    .policy-breadcrumbs a {
      color: var(--brand-forest);
      text-decoration: none;
      font-weight: 600;
    }
    .policy-breadcrumbs a:hover {
      color: var(--brand-terracotta);
      text-decoration: underline;
    }

    .policy-hero {
      background: linear-gradient(135deg, #ffffff 0%, #f4f8f5 100%);
      border: 1px solid var(--border-subtle);
      border-radius: 20px;
      padding: 32px 36px;
      min-height: 180px;
      margin-bottom: 32px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
      display: flex;
      flex-direction: column;
      justify-content: center;
      position: relative;
      overflow: hidden;
    }
    .policy-hero__eyebrow {
      display: inline-flex;
      align-items: center;
      align-self: flex-start;
      gap: 6px;
      background: rgba(27, 77, 62, 0.1);
      color: var(--brand-forest);
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      padding: 4px 12px;
      border-radius: 9999px;
      margin-bottom: 12px;
    }
    .policy-hero__title {
      font-family: var(--font-heading) !important;
      font-size: clamp(26px, 3vw, 34px) !important;
      font-weight: 700 !important;
      line-height: 1.25 !important;
      color: var(--brand-forest) !important;
      margin: 0 0 8px 0 !important;
    }
    .policy-hero__subtitle {
      font-family: var(--font-body) !important;
      font-size: 15px !important;
      line-height: 1.6 !important;
      color: #475569 !important;
      max-width: 640px;
      margin: 0 !important;
    }

    .policy-grid {
      display: grid;
      grid-template-columns: minmax(0, 1fr) 320px;
      gap: 32px;
      align-items: start;
    }

    .policy-card {
      background: #ffffff;
      border: 1px solid var(--border-subtle);
      border-radius: 20px;
      padding: 36px 40px;
      box-shadow: 0 6px 24px rgba(0, 0, 0, 0.03);
    }

    .policy-card h2 {
      font-family: var(--font-heading) !important;
      font-size: clamp(20px, 2.2vw, 24px) !important;
      font-weight: 700 !important;
      color: var(--brand-forest) !important;
      margin: 0 0 16px 0 !important;
      line-height: 1.3 !important;
    }

    .policy-card h3 {
      font-family: var(--font-heading) !important;
      font-size: 19px !important;
      font-weight: 700 !important;
      color: var(--brand-forest) !important;
      margin: 26px 0 10px 0 !important;
      line-height: 1.35 !important;
    }

    .policy-lead {
      font-size: 16px !important;
      line-height: 1.75 !important;
      color: var(--text-main) !important;
      margin: 0 0 18px 0 !important;
    }

    .policy-card p {
      font-family: var(--font-body) !important;
      font-size: 15.5px !important;
      line-height: 1.75 !important;
      color: var(--text-body) !important;
      margin: 0 0 14px 0 !important;
    }

    .policy-card ul {
      margin: 0 0 18px 0;
      padding-left: 22px;
    }

    .policy-card li {
      font-family: var(--font-body) !important;
      font-size: 15.5px !important;
      line-height: 1.75 !important;
      color: var(--text-body) !important;
      margin-bottom: 8px;
    }

    .policy-card a {
      color: var(--brand-terracotta);
      font-weight: 600;
      text-decoration: underline;
    }

    .policy-contact-callout {
      margin-top: 24px;
      padding: 18px 22px;
      background: #f4f8f5;
      border: 1px solid #d5e5dc;
      border-radius: 14px;
    }
    .policy-contact-callout p {
      margin: 0 !important;
    }

    .policy-sidebar {
      position: sticky;
      top: 112px;
      display: flex;
      flex-direction: column;
      gap: 20px;
    }
    .policy-sidebar-card {
      background: #ffffff;
      border: 1px solid var(--border-subtle);
      border-radius: 18px;
      padding: 24px;
      box-shadow: 0 4px 18px rgba(0, 0, 0, 0.03);
    }
    .policy-sidebar-eyebrow {
      font-size: 11.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.6px;
      color: var(--brand-terracotta);
      display: block;
      margin-bottom: 12px;
    }
    .policy-nav-list {
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      gap: 8px;
    }
    .policy-nav-list a {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 10px 14px;
      border-radius: 10px;
      text-decoration: none;
      font-size: 14px;
      font-weight: 600;
      color: var(--text-main);
      background: #f8faf9;
      border: 1px solid transparent;
      transition: all 0.2s ease;
    }
    .policy-nav-list a:hover {
      border-color: #cbd5e1;
      color: var(--brand-forest);
    }
    .policy-nav-list a.active {
      background: var(--brand-forest);
      color: #ffffff;
    }

    @media (max-width: 992px) {
      .policy-grid {
        grid-template-columns: 1fr;
      }
      .policy-sidebar {
        position: static;
      }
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
      .header__container {
        padding: 0 14px !important;
        gap: 8px !important;
      }
      .header__logo-img {
        max-height: 40px !important;
        width: auto !important;
      }
      .header__actions {
        gap: 8px !important;
      }
      .header__cart-btn {
        width: 40px !important;
        height: 40px !important;
      }
    }

    @media (max-width: 640px) {
      .policy-page {
        padding: 24px 16px 56px;
      }
      .policy-hero {
        padding: 24px 20px;
        min-height: auto;
        border-radius: 18px;
      }
      .policy-card {
        padding: 24px 20px;
        border-radius: 18px;
      }
    }

    /* Ensure main-site footer logo size never overflows */
    .site-footer .header__logo-img {
      max-width: 220px !important;
      width: 180px !important;
      height: auto !important;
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
        <a href="index.php" class="nav-link-custom">Home</a>
        <a href="our-products.php" class="nav-link-custom">Products</a>
        <a href="our-story.php" class="nav-link-custom">Our Story</a>
        <a href="knowledge-hub.php" class="nav-link-custom">Knowledge Hub</a>
        <a href="orders.php" class="nav-link-custom">Orders</a>
        <a href="contact-us.php" class="nav-link-custom">Contact</a>
      </nav>

      <div class="header__actions">
        <a href="login.php" class="header__account-btn" id="headerUserBtn" title="Account / Sign In">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
            <circle cx="12" cy="7" r="4"></circle>
          </svg>
          <span class="header__account-text" id="headerUserName">Sign In</span>
        </a>
        <a href="checkout.php" class="header__cart-btn" aria-label="Shopping cart" style="text-decoration:none;">
          <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
          </svg>
          <span data-cart-badge class="header__cart-badge">0</span>
        </a>
      </div>
    </div>
  </header>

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

  <main class="policy-page">
    <nav class="policy-breadcrumbs" aria-label="Breadcrumb">
      <a href="index.php">Home</a>
      <span>/</span>
      <span><?php echo htmlspecialchars($policy['title'], ENT_QUOTES, 'UTF-8'); ?></span>
    </nav>

    <section class="policy-hero">
      <span class="policy-hero__eyebrow">🌿 <?php echo htmlspecialchars($policy['eyebrow'], ENT_QUOTES, 'UTF-8'); ?></span>
      <h1 class="policy-hero__title"><?php echo htmlspecialchars($policy['title'], ENT_QUOTES, 'UTF-8'); ?></h1>
      <p class="policy-hero__subtitle"><?php echo htmlspecialchars($policy['subtitle'], ENT_QUOTES, 'UTF-8'); ?></p>
    </section>

    <div class="policy-grid">
      <article class="policy-card">
        <?php echo $policy['content_html']; ?>
      </article>

      <aside class="policy-sidebar">
        <div class="policy-sidebar-card">
          <span class="policy-sidebar-eyebrow">Official Policies</span>
          <ul class="policy-nav-list">
            <?php foreach ($hh_policies as $item): ?>
              <li>
                <a href="<?php echo htmlspecialchars($item['slug'], ENT_QUOTES, 'UTF-8'); ?>.php"<?php echo $item['slug'] === $policy['slug'] ? ' class="active"' : ''; ?>>
                  <span><?php echo htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8'); ?></span>
                  <i data-lucide="chevron-right" style="width:16px; height:16px;"></i>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="policy-sidebar-card">
          <span class="policy-sidebar-eyebrow">Need Assistance?</span>
          <p style="font-size: 14px; line-height: 1.6; color: #475569; margin: 0 0 12px 0;">
            Questions about your order, delivery, or product suitability? Reach out to our support team.
          </p>
          <p style="font-size: 13.5px; margin: 0 0 6px 0;">
            <strong>Email:</strong> <a href="mailto:products@healinghastha.com" style="color: var(--brand-terracotta);">products@healinghastha.com</a>
          </p>
          <p style="font-size: 13.5px; margin: 0;">
            <strong>Phone:</strong> <a href="tel:+919000990005" style="color: var(--brand-forest); text-decoration:none; font-weight:600;">+91 9000990005</a>
          </p>
        </div>
      </aside>
    </div>
  </main>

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
            <li><a href="contact-us.php#faqs" class="site-footer__link">FAQs</a></li>
          </ul>
        </div>

        <!-- Footer Products -->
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
          Designed &amp; developed by <a href="https://gadigitalsolutions.com" style="color: #e27d60;">GA Digital Solutions</a>
        </p>
        <div class="site-footer__bottom-links">
          <a href="privacy-policy.php" class="site-footer__bottom-link">Privacy Policy</a>
          <a href="terms-and-conditions.php" class="site-footer__bottom-link">Terms &amp; Conditions</a>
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

  <script>
    function openMobileNav() {
      document.getElementById('mobileNavDrawer')?.classList.add('open');
      document.getElementById('mobileNavOverlay')?.classList.add('open');
    }
    function closeMobileNav() {
      document.getElementById('mobileNavDrawer')?.classList.remove('open');
      document.getElementById('mobileNavOverlay')?.classList.remove('open');
    }
    document.addEventListener('DOMContentLoaded', () => {
      if (window.lucide) lucide.createIcons();
      try {
        const cart = JSON.parse(localStorage.getItem('healing_hastha_cart') || '[]');
        const count = cart.reduce((sum, item) => sum + (item.qty || 1), 0);
        document.querySelectorAll('[data-cart-badge]').forEach(el => el.textContent = count);
      } catch (e) {}
    });
  </script>
</body>
</html>
