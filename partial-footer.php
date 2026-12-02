<?php
/**
 * Healing Hastha - Master Website Footer Partial
 * Exact unified footer design used across all main pages, subpages, and policy pages.
 */
?>
<style>
  .site-footer {
    background: #144333 !important;
    color: #e2e8f0 !important;
    padding: 56px 0 28px !important;
    font-family: 'Montserrat', sans-serif !important;
    margin-top: 0 !important;
    margin-bottom: 0 !important;
  }
  .site-footer__container {
    max-width: 1280px !important;
    margin: 0 auto !important;
    padding: 0 24px !important;
    box-sizing: border-box !important;
  }
  .site-footer__grid {
    display: grid !important;
    grid-template-columns: 1.5fr 1fr 1.6fr 1.3fr !important;
    gap: 36px !important;
    margin-bottom: 40px !important;
    align-items: start !important;
  }
  .site-footer__brand-desc {
    color: rgba(255, 255, 255, 0.85) !important;
    font-size: 14px !important;
    line-height: 1.65 !important;
    margin: 0 0 18px 0 !important;
    max-width: 300px !important;
  }
  .site-footer__socials {
    display: flex !important;
    gap: 10px !important;
    flex-wrap: wrap !important;
  }
  .site-footer__social-link {
    width: 38px !important;
    height: 38px !important;
    border-radius: 50% !important;
    background: rgba(255, 255, 255, 0.12) !important;
    color: #ffffff !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    text-decoration: none !important;
    transition: background 0.2s ease, transform 0.2s ease !important;
  }
  .site-footer__social-link svg {
    width: 16px !important;
    height: 16px !important;
  }
  .site-footer__social-link:hover {
    background: #E27D60 !important;
    color: #ffffff !important;
    transform: translateY(-2px) !important;
  }
  .site-footer__heading {
    font-family: 'Playfair Display', serif !important;
    font-size: 17px !important;
    font-weight: 700 !important;
    color: #ffffff !important;
    margin: 0 0 16px 0 !important;
  }
  .site-footer__list {
    list-style: none !important;
    padding: 0 !important;
    margin: 0 !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 10px !important;
  }
  .site-footer__link {
    color: rgba(255, 255, 255, 0.82) !important;
    text-decoration: none !important;
    font-size: 14px !important;
    transition: color 0.2s ease !important;
  }
  .site-footer__link:hover {
    color: #FFFFFF !important;
  }
  .footer-product-list {
    list-style: disc !important;
    padding-left: 18px !important;
    margin: 0 !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 8px !important;
    color: #ffffff !important;
  }
  .footer-product-item {
    line-height: 1.45 !important;
  }
  .footer-product-link {
    color: rgba(255, 255, 255, 0.82) !important;
    font-size: 14px !important;
    text-decoration: none !important;
    transition: color 0.2s ease !important;
  }
  .footer-product-link:hover,
  .footer-product-link:hover .footer-product-name,
  .footer-product-link:hover .footer-product-category {
    color: #FFFFFF !important;
  }
  .site-footer__contact-item {
    display: flex !important;
    align-items: flex-start !important;
    gap: 10px !important;
    color: rgba(255, 255, 255, 0.82) !important;
    font-size: 14px !important;
    line-height: 1.55 !important;
    text-decoration: none !important;
    transition: color 0.2s ease !important;
  }
  .site-footer__contact-item:hover {
    color: #FFFFFF !important;
  }
  .site-footer__bottom {
    border-top: 1px solid rgba(255, 255, 255, 0.14) !important;
    padding-top: 22px !important;
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    flex-wrap: wrap !important;
    gap: 14px !important;
    font-size: 13px !important;
    color: rgba(255, 255, 255, 0.78) !important;
  }
  .site-footer__bottom-links {
    display: flex !important;
    flex-wrap: wrap !important;
    gap: 20px !important;
  }
  .site-footer__bottom-link {
    color: rgba(255, 255, 255, 0.82) !important;
    text-decoration: none !important;
    font-size: 13px !important;
    transition: color 0.2s ease !important;
  }
  .site-footer__bottom-link:hover {
    color: #FFFFFF !important;
    text-decoration: underline !important;
  }
  .site-footer__badges {
    margin-top: 22px !important;
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    flex-wrap: wrap !important;
    gap: 12px !important;
    font-size: 12.5px !important;
    color: rgba(255, 255, 255, 0.72) !important;
  }
  @media (max-width: 992px) {
    .site-footer__grid {
      grid-template-columns: 1fr 1fr !important;
      gap: 28px !important;
    }
  }
  @media (max-width: 640px) {
    .site-footer {
      padding: 44px 0 24px !important;
    }
    .site-footer__grid {
      grid-template-columns: 1fr !important;
      gap: 26px !important;
    }
    .site-footer__bottom {
      flex-direction: column !important;
      align-items: flex-start !important;
    }
  }
</style>

<footer class="site-footer">
  <div class="site-footer__container">
    <div class="site-footer__grid">
      <!-- Brand column -->
      <div>
        <img src="https://healinghastha.com/wp-content/themes/flash-child/assets/Healing-Hastha-logo-White.png" alt="Healing Hastha Footer logo" width="180" height="50" loading="lazy" decoding="async" style="max-width: 220px; width: 180px; height: auto; margin-bottom: 1rem; display: block;">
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
          <li><a href="index.php" class="site-footer__link">Home</a></li>
          <li><a href="our-products.php" class="site-footer__link">Products</a></li>
          <li><a href="our-story.php" class="site-footer__link">Our Story</a></li>
          <li><a href="knowledge-hub.php" class="site-footer__link">Knowledge Hub</a></li>
          <li><a href="orders.php" class="site-footer__link">Orders</a></li>
          <li><a href="orders.php" class="site-footer__link">Order Tracking</a></li>
          <li><a href="contact-us.php" class="site-footer__link">Contact</a></li>
          <li><a href="signup.php" class="site-footer__link">Sign Up</a></li>
        </ul>
      </div>

      <!-- Footer Products -->
      <div class="footer-products">
        <h4 class="site-footer__heading">Our Products</h4>
        <ul class="footer-product-list">
          <li class="footer-product-item">
            <a href="product-dr-maya.php" class="footer-product-link">
              <span class="footer-product-name">Dr. MAYA Pain Relief Oil</span>
              <span class="footer-product-category">(Herbal Products)</span>
            </a>
          </li>
          <li class="footer-product-item">
            <a href="product-relx-oil.php" class="footer-product-link">
              <span class="footer-product-name">Relx Oil</span>
              <span class="footer-product-category">(Herbal Products)</span>
            </a>
          </li>
          <li class="footer-product-item">
            <a href="product-sleep-8.php" class="footer-product-link">
              <span class="footer-product-name">Sleep 8</span>
              <span class="footer-product-category">(Herbal Products)</span>
            </a>
          </li>
          <li class="footer-product-item">
            <a href="product-tytus-slim-powder.php" class="footer-product-link">
              <span class="footer-product-name">Tytus Slim Powder</span>
              <span class="footer-product-category">(Herbal Products)</span>
            </a>
          </li>
          <li class="footer-product-item">
            <a href="product-u-clean.php" class="footer-product-link">
              <span class="footer-product-name">U Clean &#8211; Herbal Hand Sanitizer</span>
              <span class="footer-product-category">(Herbal Products)</span>
            </a>
          </li>
          <li class="footer-product-item">
            <a href="product-six-e.php" class="footer-product-link">
              <span class="footer-product-name">SIX E</span>
              <span class="footer-product-category">(Herbal Products)</span>
            </a>
          </li>
          <li class="footer-product-item">
            <a href="product-kaidarya-hair-oil.php" class="footer-product-link">
              <span class="footer-product-name">Kaidarya Herbal Hair Oil</span>
              <span class="footer-product-category">(Herbal Products)</span>
            </a>
          </li>
          <li class="footer-product-item">
            <a href="product-ekhamukhi-oil.php" class="footer-product-link">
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
              <i data-lucide="phone" style="width: 14px; height: 14px; margin-top: 4px; flex-shrink: 0;"></i>
              <span>+91 9000990005</span>
            </a>
          </li>
          <li>
            <a href="mailto:products@healinghastha.com" class="site-footer__contact-item">
              <i data-lucide="mail" style="width: 14px; height: 14px; margin-top: 4px; flex-shrink: 0;"></i>
              <span>products@healinghastha.com</span>
            </a>
          </li>
          <li>
            <div class="site-footer__contact-item">
              <i data-lucide="map-pin" style="width: 14px; height: 14px; margin-top: 4px; flex-shrink: 0;"></i>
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
      <p class="mb-0" style="margin: 0;">
        © <?php echo date("Y"); ?> Healing Hastha Health Private Limited. All rights reserved.<br>
        Designed &amp; developed by <a href="https://gadigitalsolutions.com" style="color: #E27D60; text-decoration: none;">GA Digital Solutions</a>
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
