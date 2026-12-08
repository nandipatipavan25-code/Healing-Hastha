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
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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
      --font-heading: 'Times New Roman', serif;
      --font-body: 'Montserrat', sans-serif;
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
      font-family: 'Montserrat', sans-serif !important;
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
      font-weight: 600;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      padding: 4px 12px;
      border-radius: 9999px;
      margin-bottom: 12px;
    }
    .policy-hero__title {
      font-family: var(--font-heading) !important;
      font-size: clamp(26px, 3vw, 36px) !important;
      font-weight: 600 !important;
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
      font-weight: 600 !important;
      color: var(--brand-forest) !important;
      margin: 0 0 16px 0 !important;
      line-height: 1.3 !important;
    }

    .policy-card h3 {
      font-family: var(--font-heading) !important;
      font-size: 19px !important;
      font-weight: 600 !important;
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
      font-weight: 600;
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
<style id="dm-serif-spacing-fix">
h1, h2, h3, .font-serif, .pdp-faq-header h2, .pdp-cta-banner h2, .tab-content-panel h3, .related-section-header h2, .pdp-reviews-header h2, .founder__title, .home-knowledge__title, .home-testimonials__title {
  font-weight: 400 !important;
  letter-spacing: 0.01em !important;
}
.pdp-product-title, .product-title, .product-title a, .related-card-title, .related-card-title a {
  font-weight: 600 !important;
}
</style>
</head>
<body>

    <?php $active_nav = ''; include __DIR__ . '/partial-header.php'; ?>

  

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

    <?php include __DIR__ . '/partial-footer.php'; ?>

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
