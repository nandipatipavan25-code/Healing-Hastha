<?php
/**
 * Healing Hastha - Detailed Blog / Knowledge Hub Article Page
 * AYUSH Licensed Facility - Hyderabad
 */
require_once __DIR__ . '/blog-data.php';

if (empty($blog_slug)) {
  $blog_slug = $_GET['slug'] ?? '';
}
if (empty($blog_slug)) {
  $req_path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
  $req_base = basename($req_path);
  $req_base = preg_replace('/\.php$/', '', $req_base);
  if (isset($blog_articles[$req_base])) {
    $blog_slug = $req_base;
  }
}

$article = $blog_articles[$blog_slug] ?? null;
if (!$article) {
  http_response_code(404);
  if (file_exists(__DIR__ . '/404.php')) {
    require __DIR__ . '/404.php';
  } else {
    echo '<h1>404 - Article Not Found</h1>';
  }
  exit;
}

$related_articles = array_filter($blog_articles, function ($item) use ($article) {
  return $item['slug'] !== $article['slug'];
});
$related_articles = array_slice($related_articles, 0, 3);

$req_uri_path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$base_href = str_starts_with($req_uri_path, '/healing-hastha/') ? '/healing-hastha/' : '/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <base href="<?php echo htmlspecialchars($base_href, ENT_QUOTES, 'UTF-8'); ?>">
  <title><?php echo htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8'); ?> | Healing Hastha</title>
  <meta name="description" content="<?php echo htmlspecialchars($article['excerpt'], ENT_QUOTES, 'UTF-8'); ?>">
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
      position: sticky !important;
      top: 0 !important;
      z-index: 1001 !important;
    }

    .header {
      position: sticky !important;
      top: var(--hh-ann-h, 34px) !important;
      z-index: 1000 !important;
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
    .mobile-nav-item.active,
    .mobile-nav-item:hover {
      background: var(--brand-mint);
      color: var(--brand-forest);
    }

    .blog-detail-container {
      max-width: 1280px;
      margin: 0 auto;
      padding: 36px 24px 72px;
    }

    .blog-breadcrumbs {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 8px;
      margin: 0 0 20px 0;
      font-size: 13px;
      color: var(--text-muted);
    }

    .blog-breadcrumbs a {
      color: var(--brand-forest);
      text-decoration: none;
      font-weight: 600;
    }

    .blog-breadcrumbs a:hover {
      color: var(--brand-terracotta);
      text-decoration: underline;
    }

    .blog-hero-card {
      background: linear-gradient(135deg, #ffffff 0%, #f4f8f5 100%);
      border: 1px solid var(--border-subtle);
      border-radius: 20px;
      padding: 36px 40px;
      margin-bottom: 32px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
    }

    .blog-category-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: rgba(27, 77, 62, 0.1);
      color: var(--brand-forest);
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      padding: 4px 12px;
      border-radius: 9999px;
      margin-bottom: 14px;
    }

    .blog-hero-title {
      font-family: var(--font-heading) !important;
      font-size: clamp(28px, 3.2vw, 40px) !important;
      font-weight: 700 !important;
      line-height: 1.25 !important;
      color: var(--brand-forest) !important;
      margin: 0 0 14px 0 !important;
    }

    .blog-hero-meta {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 18px;
      font-size: 13.5px;
      color: var(--text-muted);
    }

    .blog-hero-meta span {
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .blog-hero-meta svg,
    .blog-hero-meta i {
      width: 15px;
      height: 15px;
      color: var(--brand-forest);
    }

    .blog-layout-grid {
      display: grid;
      grid-template-columns: minmax(0, 1fr) 340px;
      gap: 32px;
      align-items: start;
    }

    .blog-article-surface {
      background: #ffffff;
      border: 1px solid #eef2f0;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 8px 28px rgba(0, 0, 0, 0.04);
    }

    .blog-featured-img-wrap {
      width: 100%;
      max-height: 460px;
      overflow: hidden;
      background: #f4f8f5;
    }

    .blog-featured-img {
      width: 100%;
      height: 100%;
      max-height: 460px;
      object-fit: cover;
      display: block;
    }

    .blog-article-body {
      padding: 36px 40px 44px;
      font-size: 16px;
      line-height: 1.75;
      color: #334155;
    }

    .blog-article-body h2,
    .blog-article-body h3,
    .blog-article-body h4,
    .blog-article-body h5,
    .blog-article-body h6 {
      font-family: var(--font-heading) !important;
      color: var(--brand-forest) !important;
      margin-top: 28px !important;
      margin-bottom: 12px !important;
      line-height: 1.35 !important;
    }

    .blog-article-body h2 { font-size: 25px !important; }
    .blog-article-body h3 { font-size: 21px !important; }
    .blog-article-body h4 { font-size: 20px !important; }
    .blog-article-body h5 { font-size: 17px !important; font-family: var(--font-body) !important; font-weight: 700 !important; }
    .blog-article-body h6 { font-size: 16px !important; font-family: var(--font-body) !important; font-weight: 700 !important; }

    .blog-article-body p {
      margin: 0 0 16px 0;
    }

    .blog-article-body ul,
    .blog-article-body ol {
      margin: 0 0 18px 0;
      padding-left: 22px;
    }

    .blog-article-body li {
      margin-bottom: 8px;
    }

    .blog-article-body a {
      color: var(--brand-terracotta);
      font-weight: 600;
      text-decoration: underline;
    }

    .blog-table-wrap {
      overflow-x: auto;
      margin: 24px 0;
      border: 1px solid #e2e8f0;
      border-radius: 14px;
    }

    .blog-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 14.5px;
    }

    .blog-table th {
      background: var(--brand-forest);
      color: #ffffff;
      text-align: left;
      padding: 12px 16px;
      font-weight: 700;
    }

    .blog-table td {
      padding: 12px 16px;
      border-top: 1px solid #e2e8f0;
      vertical-align: top;
    }

    .blog-table tr:nth-child(even) td {
      background: #f8faf9;
    }

    .blog-faq-list {
      display: flex;
      flex-direction: column;
      gap: 12px;
      margin: 16px 0 24px;
    }

    .blog-faq-item {
      background: #f8faf9;
      border: 1px solid #e2e8f0;
      border-radius: 14px;
      padding: 16px 20px;
    }

    .blog-faq-item h5 {
      margin: 0 0 6px 0 !important;
      color: var(--brand-forest) !important;
    }

    .blog-faq-item p {
      margin: 0 !important;
      font-size: 14.5px;
    }

    .blog-sidebar {
      position: sticky;
      top: 112px;
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .blog-sidebar-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 18px;
      padding: 24px;
      box-shadow: 0 4px 18px rgba(0, 0, 0, 0.03);
    }

    .blog-sidebar-card--mint {
      background: linear-gradient(135deg, #ffffff 0%, #f1f8f5 100%);
      border-color: #cde3d8;
    }

    .blog-sidebar-eyebrow {
      font-size: 11.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.6px;
      color: var(--brand-terracotta);
      margin-bottom: 8px;
      display: block;
    }

    .blog-sidebar-title {
      font-family: var(--font-heading);
      font-size: 20px;
      font-weight: 700;
      color: var(--brand-forest);
      margin: 0 0 10px 0;
    }

    .blog-sidebar-desc {
      font-size: 14px;
      line-height: 1.6;
      color: #475569;
      margin: 0 0 18px 0;
    }

    .blog-remedy-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      width: 100%;
      padding: 12px 18px;
      border-radius: 9999px;
      background: var(--brand-forest);
      color: #ffffff;
      text-decoration: none;
      font-size: 14px;
      font-weight: 700;
      transition: background 0.2s ease, transform 0.2s ease;
      box-sizing: border-box;
    }

    .blog-remedy-btn:hover {
      background: var(--brand-forest-dark);
      color: #ffffff;
      transform: translateY(-1px);
    }

    .blog-quick-list {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .blog-quick-list a {
      display: block;
      text-decoration: none;
      color: #1f2937;
      font-size: 13.5px;
      font-weight: 600;
      line-height: 1.45;
      padding-bottom: 10px;
      border-bottom: 1px solid #f1f5f9;
      transition: color 0.2s ease;
    }

    .blog-quick-list li:last-child a {
      border-bottom: none;
      padding-bottom: 0;
    }

    .blog-quick-list a:hover {
      color: var(--brand-terracotta);
    }

    .blog-back-link {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      margin-top: 28px;
      color: var(--brand-forest);
      font-weight: 700;
      font-size: 14.5px;
      text-decoration: none;
    }

    .blog-back-link:hover {
      color: var(--brand-terracotta);
    }

    .blog-related-section {
      margin-top: 56px;
    }

    .blog-related-heading {
      font-family: var(--font-heading);
      font-size: 28px;
      font-weight: 700;
      color: var(--brand-forest);
      margin: 0 0 24px 0;
    }

    .blog-related-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 24px;
    }

    .blog-related-card {
      display: flex;
      flex-direction: column;
      background: #ffffff;
      border: 1px solid #eef2f0;
      border-radius: 16px;
      overflow: hidden;
      text-decoration: none;
      color: inherit;
      transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .blog-related-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 14px 30px rgba(0, 0, 0, 0.07);
    }

    .blog-related-img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      display: block;
    }

    .blog-related-body {
      padding: 18px 20px 20px;
      display: flex;
      flex-direction: column;
      flex: 1;
    }

    .blog-related-title {
      font-family: var(--font-heading);
      font-size: 18px;
      font-weight: 700;
      line-height: 1.4;
      color: var(--brand-forest-dark);
      margin: 0 0 8px 0;
    }

    .blog-related-meta {
      margin-top: auto;
      font-size: 12.5px;
      color: var(--text-muted);
      font-weight: 600;
    }

    @media (max-width: 992px) {
      .blog-layout-grid {
        grid-template-columns: 1fr;
      }
      .blog-sidebar {
        position: static;
      }
      .blog-related-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }

    @media (max-width: 640px) {
      .blog-hero-card {
        padding: 24px 20px;
      }
      .blog-article-body {
        padding: 24px 20px 30px;
      }
      .blog-related-grid {
        grid-template-columns: 1fr;
      }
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
        <a href="knowledge-hub.php" class="nav-link-custom active">Knowledge Hub</a>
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
      <a href="knowledge-hub.php" class="mobile-nav-item active">📖 Knowledge Hub</a>
      <a href="orders.php" class="mobile-nav-item">📦 My Orders</a>
      <a href="contact-us.php" class="mobile-nav-item">📞 Contact Us</a>
      <a href="login.php" class="mobile-nav-item" id="mobileAccountLink">👤 Sign In / Register</a>
    </nav>
  </aside>

  <main class="blog-detail-container">
    <nav class="blog-breadcrumbs" aria-label="Breadcrumb">
      <a href="index.php">Home</a>
      <span>/</span>
      <a href="knowledge-hub.php">Knowledge Hub</a>
      <span>/</span>
      <span><?php echo htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8'); ?></span>
    </nav>

    <section class="blog-hero-card">
      <span class="blog-category-pill">📖 <?php echo htmlspecialchars($article['category'], ENT_QUOTES, 'UTF-8'); ?></span>
      <h1 class="blog-hero-title"><?php echo htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8'); ?></h1>
      <div class="blog-hero-meta">
        <span><i data-lucide="user"></i> Dr. B. Masthan Yadav</span>
        <span><i data-lucide="calendar"></i> <?php echo htmlspecialchars($article['date'], ENT_QUOTES, 'UTF-8'); ?></span>
        <span><i data-lucide="clock"></i> <?php echo htmlspecialchars($article['read_time'], ENT_QUOTES, 'UTF-8'); ?></span>
      </div>
    </section>

    <div class="blog-layout-grid">
      <article class="blog-article-surface">
        <div class="blog-featured-img-wrap">
          <img
            src="<?php echo htmlspecialchars($article['img_full'], ENT_QUOTES, 'UTF-8'); ?>"
            alt="<?php echo htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8'); ?>"
            class="blog-featured-img"
          >
        </div>

        <div class="blog-article-body">
          <?php echo $article['content_html']; ?>

          <a href="knowledge-hub.php" class="blog-back-link">
            <i data-lucide="arrow-left" style="width:16px; height:16px;"></i>
            Back to All Knowledge Hub Articles
          </a>
        </div>
      </article>

      <aside class="blog-sidebar">
        <div class="blog-sidebar-card blog-sidebar-card--mint">
          <span class="blog-sidebar-eyebrow">🌿 Recommended Formulation</span>
          <h3 class="blog-sidebar-title"><?php echo htmlspecialchars($article['remedy_name'], ENT_QUOTES, 'UTF-8'); ?></h3>
          <p class="blog-sidebar-desc"><?php echo htmlspecialchars($article['remedy_desc'], ENT_QUOTES, 'UTF-8'); ?></p>
          <a href="<?php echo htmlspecialchars($article['remedy_link'], ENT_QUOTES, 'UTF-8'); ?>" class="blog-remedy-btn">
            View Formulation <i data-lucide="arrow-right" style="width:16px; height:16px;"></i>
          </a>
        </div>

        <div class="blog-sidebar-card">
          <span class="blog-sidebar-eyebrow">All Articles</span>
          <ul class="blog-quick-list">
            <?php foreach ($blog_articles as $nav_item): ?>
              <li>
                <a href="<?php echo htmlspecialchars($nav_item['slug'], ENT_QUOTES, 'UTF-8'); ?>.php"<?php echo $nav_item['slug'] === $article['slug'] ? ' style="color: var(--brand-forest); font-weight: 800;"' : ''; ?>>
                  <?php echo htmlspecialchars($nav_item['title'], ENT_QUOTES, 'UTF-8'); ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </aside>
    </div>

    <section class="blog-related-section">
      <h2 class="blog-related-heading">More from Knowledge Hub</h2>
      <div class="blog-related-grid">
        <?php foreach ($related_articles as $rel): ?>
          <a href="<?php echo htmlspecialchars($rel['slug'], ENT_QUOTES, 'UTF-8'); ?>.php" class="blog-related-card">
            <img
              src="<?php echo htmlspecialchars($rel['img_listing'], ENT_QUOTES, 'UTF-8'); ?>"
              alt="<?php echo htmlspecialchars($rel['title'], ENT_QUOTES, 'UTF-8'); ?>"
              class="blog-related-img"
              loading="lazy"
            >
            <div class="blog-related-body">
              <h3 class="blog-related-title"><?php echo htmlspecialchars($rel['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
              <div class="blog-related-meta"><?php echo htmlspecialchars($rel['date'], ENT_QUOTES, 'UTF-8'); ?> • <?php echo htmlspecialchars($rel['read_time'], ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </section>
  </main>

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
