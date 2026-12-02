<?php
/**
 * Healing Hastha - Authentic Ayurvedic Formulations
 * Page: our-story
 * AYUSH Licensed Facility - Hyderabad
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Our Story | Healing Hastha - 23 Years of Ayurvedic Wisdom</title>
  <meta name="description" content="Discover the journey of Healing Hastha and our commitment to pure Ayurveda. Founded by Dr. B. Masthan Yadav, bringing 23 years of clinical healing.">

  <!-- Google Fonts: Playfair Display (Serif) & Manrope (Sans-Serif) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,400;1,600&display=swap" rel="stylesheet">

  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>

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
      
      --text-main: #23201d;
      --text-body: #475569;
      --text-muted: #64748b;
      --border-subtle: #ebdcd0;
      --border-light: #e2e8f0;

      --font-heading: 'Playfair Display', Georgia, serif;
      --font-body: 'Manrope', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      
      --radius-sm: 8px;
      --radius-md: 14px;
      --radius-lg: 20px;
      --radius-full: 9999px;
      --shadow-soft: 0 4px 20px rgba(0,0,0,0.04);
      --shadow-hover: 0 10px 30px rgba(27,77,62,0.08);
      --transition: all 0.25s ease;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: var(--font-body);
      color: var(--text-main);
      background-color: var(--brand-cream);
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
    }

    /* Container Utility */
    .hh-container {
      width: 100%;
      max-width: 1240px;
      margin: 0 auto;
      padding: 0 24px;
    }

    /* Top Announcement Bar */
    .announcement-bar {
      background: var(--brand-forest-dark);
      color: #e2e8f0;
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 0.02em;
      padding: 8px 16px;
      text-align: center;
      border-bottom: 1px solid rgba(255,255,255,0.08);
    }
    .announcement-bar span {
      color: #fed7aa;
    }

    /* Header Navigation */
    .site-header {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      position: sticky;
      top: 0;
      z-index: 900;
      border-bottom: 1px solid var(--border-subtle);
      transition: var(--transition);
    }

    .header-content {
      display: flex;
      align-items: center;
      justify-content: space-between;
      height: 76px;
    }

    .brand-logo img {
      height: 48px;
      width: auto;
      display: block;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 32px;
    }

    .nav-links a {
      text-decoration: none;
      font-size: 14.5px;
      font-weight: 600;
      color: var(--text-main);
      transition: var(--transition);
      position: relative;
      padding: 6px 0;
    }

    .nav-links a:hover,
    .nav-links a.active {
      color: var(--brand-forest);
    }

    .nav-links a::after,
    .nav-links a.active::after {
      display: none !important;
      content: none !important;
    }

    .header-cta-group {
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .btn-consult-header {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: var(--brand-forest);
      color: #ffffff;
      text-decoration: none;
      font-size: 13.5px;
      font-weight: 700;
      padding: 9px 18px;
      border-radius: var(--radius-full);
      transition: var(--transition);
    }
    .btn-consult-header:hover {
      background: var(--brand-forest-dark);
      transform: translateY(-1px);
    }

    /* ================= OUR STORY PAGE MAIN ================= */
    .our-story-page {
      padding-top: 36px;
      padding-bottom: 72px;
    }
    .our-story-page .hh-container {
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 24px;
    }

    /* Breadcrumb (Left-aligned above card matching Orders) */
    .story-breadcrumb {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 13px;
      color: #64748b;
      margin-bottom: 20px;
    }
    .story-breadcrumb a {
      color: var(--brand-forest, #1b4d3e);
      text-decoration: none;
      font-weight: 600;
      transition: color 0.2s ease;
    }
    .story-breadcrumb a:hover {
      color: var(--brand-terracotta, #E27D60);
      text-decoration: underline;
    }

    /* 1. Page Header Block (Exact Orders Card Style) */
    .our-story-page__header {
      background: linear-gradient(135deg, #ffffff 0%, #f4f8f5 100%);
      border: 1px solid #e2e8f0;
      border-radius: 20px;
      padding: 32px 36px;
      min-height: 196px;
      text-align: left;
      margin-bottom: 36px;
      position: relative;
      overflow: hidden;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 24px;
    }
    .our-story-page__header-content {
      position: relative;
      z-index: 1;
      max-width: 600px;
    }
    .our-story-page__eyebrow {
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
    .our-story-page__title {
      position: relative;
      font-family: var(--font-heading);
      font-size: 32px !important;
      line-height: 1.25;
      font-weight: 700;
      color: var(--brand-forest, #1b4d3e);
      margin-bottom: 8px;
      letter-spacing: -0.02em;
    }
    .our-story-page__description {
      position: relative;
      font-size: 15px;
      line-height: 1.6;
      color: #475569;
      max-width: 600px;
      margin: 0;
    }
    .our-story-page__meta-pills {
      position: relative;
      z-index: 1;
      display: flex;
      align-items: stretch;
      justify-content: flex-start;
      gap: 12px;
      flex-wrap: wrap;
    }
    .our-story-page__meta-pill {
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
    .story-stat-num {
      font-size: 24px;
      font-weight: 800;
      color: var(--brand-forest, #1b4d3e);
      line-height: 1.2;
    }
    .story-stat-label {
      font-size: 11px;
      color: #64748b;
      font-weight: 600;
      text-transform: uppercase;
      margin-top: 3px;
      letter-spacing: 0.4px;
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
    @media (max-width: 640px) {
      .our-story-page__header {
        padding: 24px 20px;
        min-height: auto;
        border-radius: 18px;
      }
      .our-story-page__description {
        font-size: 15px;
      }
    }

    /* 2. Welcome Section */
    .our-story-page__welcome {
      background: #ffffff;
      border-radius: var(--radius-lg);
      padding: 44px 40px;
      margin-bottom: 56px;
      box-shadow: var(--shadow-soft);
      border: 1px solid var(--border-light);
      display: grid;
      grid-template-columns: 1.15fr 0.85fr;
      align-items: center;
      gap: 40px;
    }

    .our-story-page__welcome-badge {
      display: inline-block;
      background: rgba(192, 108, 82, 0.1);
      color: var(--brand-terracotta);
      font-size: 11.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      padding: 6px 14px;
      border-radius: var(--radius-full);
      margin-bottom: 16px;
    }

    .our-story-page__welcome-title {
      font-family: var(--font-heading);
      font-size: clamp(23px, 3.2vw, 30px);
      line-height: 1.35;
      font-weight: 700;
      color: var(--brand-forest);
      margin-bottom: 16px;
      letter-spacing: -0.01em;
    }

    .our-story-page__welcome-divider {
      width: 52px;
      height: 3px;
      background: var(--brand-terracotta);
      border-radius: 2px;
      margin-bottom: 20px;
    }

    .our-story-page__welcome-text {
      font-size: 15.5px;
      line-height: 1.72;
      color: var(--text-body);
    }

    .our-story-page__welcome-image-wrapper {
      position: relative;
      display: flex;
      justify-content: center;
    }

    .our-story-page__welcome-image-inner img {
      width: 100%;
      max-width: 440px;
      height: auto;
      border-radius: var(--radius-md);
      box-shadow: 0 10px 25px rgba(27,77,62,0.12);
      display: block;
      object-fit: cover;
    }

    /* 3. Philosophy Section */
    .our-story-page__philosophy {
      background: #ffffff;
      border-radius: var(--radius-lg);
      padding: 48px 40px;
      margin-bottom: 56px;
      box-shadow: var(--shadow-soft);
      border: 1px solid var(--border-light);
    }

    .our-story-page__section-header {
      text-align: center;
      margin-bottom: 36px;
    }

    .our-story-page__section-title {
      font-family: var(--font-heading);
      font-size: clamp(26px, 3.5vw, 34px);
      line-height: 1.25;
      font-weight: 700;
      color: var(--brand-forest);
      margin-bottom: 8px;
      letter-spacing: -0.01em;
    }

    .our-story-page__section-subtitle {
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--brand-terracotta);
    }

    .our-story-page__philosophy-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
      margin-bottom: 36px;
    }

    .our-story-page__philosophy-item {
      background: var(--brand-cream);
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-md);
      padding: 24px 20px;
      text-align: center;
      transition: var(--transition);
    }
    .our-story-page__philosophy-item:hover {
      transform: translateY(-3px);
      box-shadow: var(--shadow-hover);
      border-color: #cbd5e1;
    }

    .our-story-page__philosophy-icon {
      width: 48px;
      height: 48px;
      margin: 0 auto 14px auto;
      background: #ffffff;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--brand-forest);
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .our-story-page__philosophy-name {
      font-family: var(--font-heading);
      font-size: 17px;
      font-weight: 700;
      color: var(--brand-forest);
      margin-bottom: 6px;
    }

    .our-story-page__philosophy-desc {
      font-size: 13.5px;
      line-height: 1.5;
      color: var(--text-muted);
    }

    /* Details Grid (Heritage & Rigor) */
    .our-story-page__details-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 24px;
      margin-bottom: 32px;
    }

    .our-story-page__details-card {
      background: #fafaf9;
      border: 1px solid var(--border-light);
      border-radius: var(--radius-md);
      padding: 24px 22px;
    }

    .our-story-page__details-title {
      font-family: var(--font-heading);
      font-size: 18px;
      font-weight: 700;
      color: var(--brand-forest);
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 10px;
    }

    .our-story-page__details-accent {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: var(--brand-terracotta);
      display: inline-block;
    }

    .our-story-page__details-text {
      font-size: 14.5px;
      line-height: 1.7;
      color: var(--text-body);
    }

    /* Highlighted Dark Card Quote */
    .our-story-page__quote-card {
      background: linear-gradient(135deg, var(--brand-forest-dark) 0%, var(--brand-forest) 100%);
      color: #ffffff;
      border-radius: var(--radius-md);
      padding: 28px 32px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 24px;
    }

    .our-story-page__quote-text {
      font-family: var(--font-heading);
      font-size: clamp(17px, 2.2vw, 21px);
      line-height: 1.55;
      font-style: italic;
      color: #f8fafc;
    }

    .our-story-page__quote-icon {
      color: rgba(255, 255, 255, 0.4);
      flex-shrink: 0;
      width: 44px;
      height: 44px;
    }

    /* 4. Glance Section */
    .our-story-page__glance {
      background: #ffffff;
      border-radius: var(--radius-lg);
      padding: 48px 40px;
      margin-bottom: 56px;
      box-shadow: var(--shadow-soft);
      border: 1px solid var(--border-light);
    }

    .our-story-page__glance-scroll {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 18px;
    }

    .our-story-page__glance-card {
      background: var(--brand-cream);
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-md);
      padding: 22px 18px;
      display: flex;
      flex-direction: column;
      transition: var(--transition);
    }
    .our-story-page__glance-card:hover {
      transform: translateY(-3px);
      box-shadow: var(--shadow-hover);
      border-color: #cbd5e1;
    }

    .our-story-page__glance-icon-wrap {
      width: 42px;
      height: 42px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 14px;
    }
    .bg-brand-mint { background: var(--brand-mint); color: #166534; }
    .bg-brand-peach { background: var(--brand-peach); color: #E27D60; }
    .bg-brand-lavender { background: var(--brand-lavender); color: #6b21a8; }

    .our-story-page__glance-name {
      font-family: var(--font-heading);
      font-size: 17px;
      font-weight: 700;
      color: var(--brand-forest);
      margin-bottom: 4px;
    }

    .our-story-page__glance-tag {
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--brand-terracotta);
      margin-bottom: 10px;
      display: inline-block;
    }

    .our-story-page__glance-desc {
      font-size: 13.5px;
      line-height: 1.6;
      color: var(--text-body);
      flex-grow: 1;
      margin-bottom: 14px;
    }

    .our-story-page__glance-footer {
      border-top: 1px solid rgba(0, 0, 0, 0.08);
      padding-top: 14px;
      margin-top: auto;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .our-story-page__glance-stat {
      display: flex !important;
      flex-direction: column !important;
      align-items: flex-start !important;
      gap: 4px !important;
    }
    .our-story-page__glance-stat span {
      display: block !important;
      font-size: 11px !important;
      font-weight: 700 !important;
      text-transform: uppercase !important;
      letter-spacing: 0.06em !important;
      color: var(--text-muted, #718096) !important;
      margin-bottom: 2px !important;
    }
    .our-story-page__glance-stat strong {
      display: block !important;
      color: var(--brand-forest, #1b4d3e) !important;
      font-size: 13.5px !important;
      font-weight: 700 !important;
      line-height: 1.35 !important;
    }
    .our-story-page__glance-stat span {
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: var(--text-muted, #718096);
    }
    .our-story-page__glance-stat strong {
      color: var(--brand-forest, #1b4d3e);
      font-size: 13.5px;
      font-weight: 700;
      line-height: 1.35;
      word-break: normal;
    }

    /* 5. Meet the Founder Section */
    .our-story-page__founder {
      background: #ffffff;
      border-radius: var(--radius-lg);
      padding: 52px 40px;
      margin-bottom: 56px;
      box-shadow: var(--shadow-soft);
      border: 1px solid var(--border-light);
    }

    .our-story-page__founder-heading {
      font-family: var(--font-heading);
      font-size: clamp(28px, 3.8vw, 36px);
      line-height: 1.25;
      font-weight: 700;
      color: var(--brand-forest);
      text-align: center;
      margin-bottom: 40px;
    }

    .our-story-page__founder-grid {
      display: grid;
      grid-template-columns: 0.85fr 1.15fr;
      gap: 44px;
      align-items: start;
      margin-bottom: 48px;
    }

    .our-story-page__founder-photo-frame img {
      width: 100%;
      height: auto;
      border-radius: var(--radius-md);
      box-shadow: 0 10px 25px rgba(27,77,62,0.12);
      display: block;
      object-fit: cover;
    }

    .our-story-page__founder-name {
      font-family: var(--font-heading);
      font-size: clamp(22px, 3vw, 26px);
      font-weight: 700;
      color: var(--brand-forest);
      margin-bottom: 4px;
    }

    .our-story-page__founder-title {
      font-size: 14.5px;
      font-weight: 600;
      color: var(--brand-terracotta);
      margin-bottom: 14px;
    }

    .our-story-page__founder-bio {
      font-size: 15px;
      line-height: 1.7;
      color: var(--text-main);
      margin-bottom: 24px;
    }

    .our-story-page__accordions {
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .our-story-acc {
      background: var(--brand-cream);
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-md);
      padding: 16px 20px;
    }

    .our-story-acc-header {
      display: flex;
      align-items: center;
      gap: 10px;
      color: var(--brand-forest);
      font-size: 15px;
      font-weight: 700;
      margin-bottom: 10px;
    }

    .our-story-acc-content {
      color: var(--text-body);
      font-size: 13.5px;
      line-height: 1.65;
    }
    .our-story-acc-content ul {
      list-style: none;
      padding-left: 0;
    }
    .our-story-acc-content li {
      margin-bottom: 6px;
    }

    /* Timeline */
    .our-story-page__timeline-wrapper {
      border-top: 1px solid var(--border-light);
      padding-top: 36px;
    }

    .our-story-page__timeline-heading {
      font-family: var(--font-heading);
      font-size: 20px;
      font-weight: 700;
      color: var(--brand-forest);
      text-align: center;
      margin-bottom: 28px;
    }

    .our-story-page__timeline-desktop {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
      position: relative;
    }

    .our-story-page__timeline-item {
      background: var(--brand-cream);
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-md);
      padding: 20px 16px;
      text-align: center;
      display: flex;
      flex-direction: column;
      align-items: center;
      transition: var(--transition);
    }
    .our-story-page__timeline-item:hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow-hover);
    }

    .our-story-page__timeline-dot {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      background: var(--brand-forest);
      color: #ffffff;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 12px;
    }

    .our-story-page__timeline-text strong {
      display: block;
      font-family: var(--font-heading);
      font-size: 17px;
      color: var(--brand-forest);
      margin-bottom: 4px;
    }

    .our-story-page__timeline-text span {
      font-size: 13px;
      line-height: 1.45;
      color: var(--text-muted);
    }

    /* 6. Vision & Mission Section */
    .our-story-page__vision-mission {
      background: #ffffff;
      border-radius: var(--radius-lg);
      padding: 48px 40px;
      margin-bottom: 56px;
      box-shadow: var(--shadow-soft);
      border: 1px solid var(--border-light);
    }

    .our-story-page__vision-mission-heading {
      font-family: var(--font-heading);
      font-size: clamp(28px, 3.8vw, 36px);
      line-height: 1.25;
      font-weight: 700;
      color: var(--brand-forest);
      text-align: center;
      margin-bottom: 36px;
    }

    .our-story-page__vision-mission-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 32px;
    }

    .our-story-page__vision,
    .our-story-page__mission {
      background: var(--brand-cream);
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-md);
      padding: 32px 28px;
      display: flex;
      flex-direction: column;
    }

    .our-story-page__vision-icon,
    .our-story-page__mission-icon {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      background: #ffffff;
      color: var(--brand-terracotta);
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 16px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .our-story-page__vision-title,
    .our-story-page__mission-title {
      font-family: var(--font-heading);
      font-size: 20px;
      font-weight: 700;
      color: var(--brand-forest);
      margin-bottom: 12px;
    }

    .our-story-page__vision-text,
    .our-story-page__mission-text {
      font-size: 14.5px;
      line-height: 1.7;
      color: var(--text-body);
      margin-bottom: 12px;
    }

    .our-story-page__vision-quote {
      font-family: var(--font-heading);
      font-size: 15px;
      font-style: italic;
      color: var(--brand-forest);
      margin-top: auto;
      padding-top: 10px;
      border-top: 1px solid rgba(0,0,0,0.06);
    }

    /* 7. Core Promises (4 Pillars) */
    .our-story-page__promises {
      margin-bottom: 56px;
    }

    .our-story-page__promises-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
    }

    .our-story-page__promise-card {
      background: #ffffff;
      border: 1px solid var(--border-light);
      border-radius: var(--radius-md);
      padding: 24px 20px;
      text-align: center;
      box-shadow: var(--shadow-soft);
      transition: var(--transition);
    }
    .our-story-page__promise-card:hover {
      transform: translateY(-3px);
      box-shadow: var(--shadow-hover);
      border-color: #cbd5e1;
    }

    .our-story-page__promise-icon {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      background: var(--brand-mint);
      color: var(--brand-forest);
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 12px auto;
    }

    .our-story-page__promise-title {
      font-family: var(--font-heading);
      font-size: 16px;
      font-weight: 700;
      color: var(--brand-forest);
      margin-bottom: 6px;
    }

    .our-story-page__promise-desc {
      font-size: 13px;
      line-height: 1.5;
      color: var(--text-muted);
    }

    /* 8. Legacy & Closing CTA */
    .our-story-page__legacy {
      background: linear-gradient(135deg, var(--brand-forest-dark) 0%, var(--brand-forest) 100%);
      color: #ffffff;
      border-radius: var(--radius-lg);
      padding: 56px 40px;
      text-align: center;
      box-shadow: var(--shadow-soft);
    }

    .our-story-page__legacy-text {
      font-size: clamp(16px, 2.2vw, 19px);
      line-height: 1.75;
      font-weight: 400;
      max-width: 780px;
      margin: 0 auto 30px auto;
      color: #f1f5f9;
    }

    .our-story-page__legacy-actions {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 16px;
      flex-wrap: wrap;
    }

    .our-story-page__btn-primary {
      background: var(--brand-terracotta);
      color: #ffffff;
      text-decoration: none;
      font-size: 14.5px;
      font-weight: 700;
      padding: 13px 30px;
      border-radius: var(--radius-full);
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    .our-story-page__btn-primary:hover {
      background: var(--brand-terracotta-dark);
      transform: translateY(-2px);
    }

    .our-story-page__btn-secondary {
      background: transparent;
      color: #ffffff;
      border: 1.5px solid rgba(255,255,255,0.6);
      text-decoration: none;
      font-size: 14.5px;
      font-weight: 700;
      padding: 12px 28px;
      border-radius: var(--radius-full);
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    .our-story-page__btn-secondary:hover {
      border-color: #ffffff;
      background: rgba(255,255,255,0.1);
      transform: translateY(-2px);
    }

    /* ================= FOOTER ================= */
    .site-footer {
      background: var(--brand-forest-dark);
      color: #94a3b8;
      padding: 64px 0 32px 0;
      border-top: 1px solid rgba(255,255,255,0.08);
      margin-top: 60px;
    }

    .footer-grid-exact {
      display: grid;
      grid-template-columns: 1.4fr 1fr 1.3fr 1fr;
      gap: 40px;
      margin-bottom: 48px;
    }

    .footer-col-exact h4 {
      font-family: var(--font-heading);
      color: #ffffff;
      font-size: 18px;
      font-weight: 700;
      margin-bottom: 18px;
    }

    .footer-links-list,
    .footer-products-list {
      list-style: none;
      padding: 0;
    }

    .footer-links-list li,
    .footer-products-list li {
      margin-bottom: 10px;
    }

    .footer-links-list a,
    .footer-products-list a {
      color: #cbd5e1;
      text-decoration: none;
      font-size: 13.5px;
      transition: var(--transition);
    }
    .footer-links-list a:hover,
    .footer-products-list a:hover {
      color: #ffffff;
      padding-left: 4px;
    }

    .footer-social-row {
      display: flex;
      gap: 10px;
      margin-top: 18px;
    }

    .footer-social-btn {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: rgba(255,255,255,0.1);
      color: #ffffff;
      display: flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      transition: var(--transition);
    }
    .footer-social-btn:hover {
      background: var(--brand-terracotta);
      transform: scale(1.08);
    }

    .footer-contact-item {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      margin-bottom: 14px;
      font-size: 13.5px;
      color: #cbd5e1;
    }
    .footer-contact-item a {
      color: #ffffff;
      text-decoration: none;
    }

    .footer-bottom-bar {
      border-top: 1px solid rgba(255,255,255,0.08);
      padding-top: 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: 12.5px;
      color: #64748b;
      flex-wrap: wrap;
      gap: 12px;
    }

    /* Responsive Breakpoints */
    @media (max-width: 1024px) {
      .our-story-page__welcome {
        grid-template-columns: 1fr;
      }
      .our-story-page__founder-grid {
        grid-template-columns: 1fr;
      }
      .our-story-page__glance-scroll {
        grid-template-columns: repeat(3, 1fr);
      }
      .our-story-page__promises-grid {
        grid-template-columns: repeat(2, 1fr);
      }
      .footer-grid-exact {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 768px) {
      .our-story-page__philosophy-grid {
        grid-template-columns: 1fr;
      }
      .our-story-page__details-grid {
        grid-template-columns: 1fr;
      }
      .our-story-page__glance-scroll {
        grid-template-columns: 1fr;
      }
      .our-story-page__timeline-desktop {
        grid-template-columns: repeat(2, 1fr);
      }
      .our-story-page__vision-mission-grid {
        grid-template-columns: 1fr;
      }
      .our-story-page__promises-grid {
        grid-template-columns: 1fr;
      }
      .our-story-page__quote-card {
        flex-direction: column;
        text-align: center;
      }
      .footer-grid-exact {
        grid-template-columns: 1fr;
      }
      .header-content {
        height: 68px;
      }
      .nav-links {
        display: none; /* simple mobile state */
      }
      .our-story-page__welcome {
        padding: 28px 20px;
      }
      .our-story-page__philosophy,
      .our-story-page__glance,
      .our-story-page__founder,
      .our-story-page__vision-mission,
      .our-story-page__legacy {
        padding: 32px 20px;
      }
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

  /* Cart Drawer Modal */
    .cart-drawer-overlay {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.55);
      backdrop-filter: blur(4px);
      z-index: 2000;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .cart-drawer-overlay.active {
      opacity: 1;
      visibility: visible;
    }
    .cart-drawer {
      position: fixed;
      top: 0;
      right: 0;
      width: 440px;
      max-width: 92vw;
      height: 100%;
      background: #ffffff;
      z-index: 2001;
      box-shadow: -8px 0 32px rgba(0, 0, 0, 0.18);
      transform: translateX(100%);
      transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
      display: flex;
      flex-direction: column;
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
      color: #ffffff !important;
      font-family: var(--font-heading) !important;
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
      background: var(--brand-forest) !important;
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

    /* Cart Item Card */
    .cart-item-row {
      display: flex;
      gap: 14px;
      padding: 14px 0;
      border-bottom: 1px solid #f0ede8;
      align-items: center;
    }
    .cart-item-img {
      width: 60px;
      height: 60px;
      border-radius: 8px;
      object-fit: contain;
      background: #fbf9f6;
      border: 1px solid #ede8e1;
    }
    .cart-item-info {
      flex-grow: 1;
    }
    .cart-item-title {
      font-size: 13.5px;
      font-weight: 700;
      color: var(--brand-forest);
      margin-bottom: 4px;
      line-height: 1.3;
    }
    .cart-item-price {
      font-size: 14px;
      font-weight: 800;
      color: var(--brand-terracotta);
    }
    .cart-item-remove {
      background: none;
      border: none;
      color: #94a3b8;
      cursor: pointer;
      font-size: 18px;
      padding: 4px;
      transition: color 0.2s;
    }
    .cart-item-remove:hover {
      color: #ef4444;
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
        <a href="our-story.php" class="nav-link-custom active">Our Story</a>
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
      <a href="our-story.php" class="mobile-nav-item active">🩺 Our Story (Dr. Masthan)</a>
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
      <a href="our-products.php" class="mobile-nav-item">🌿 Our Herbal Products</a>
      <a href="our-story.php" class="mobile-nav-item active">🩺 Our Story (Dr. Masthan)</a>
      <a href="knowledge-hub.php" class="mobile-nav-item">📖 Knowledge Hub</a>
      <a href="orders.php" class="mobile-nav-item">📦 My Orders</a>
      <a href="contact-us.php" class="mobile-nav-item">📞 Contact Us</a>
          <a href="login.php" class="mobile-nav-item" id="mobileAccountLink">👤 Sign In / Register</a>
</nav>
  </aside>


  <main class="our-story-page">
    <div class="hh-container">

      <!-- Breadcrumb -->
      <nav class="story-breadcrumb" aria-label="Breadcrumb">
        <a href="index.php">Home</a>
        <span>/</span>
        <span>Our Story</span>
      </nav>

      <!-- 1. Page Header Block -->
      <div class="our-story-page__header">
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
        <div class="our-story-page__header-content">
          <span class="our-story-page__eyebrow">🌿 Clinical Ayurveda Heritage</span>
          <h1 class="our-story-page__title">Our Story</h1>
          <p class="our-story-page__description">
            20 Years of Nature. Now in Your Hands. Discover the journey of Healing Hastha and our commitment to pure, classical Ayurveda.
          </p>
        </div>
        <div class="our-story-page__meta-pills">
          <div class="our-story-page__meta-pill">
            <div class="story-stat-num">23+</div>
            <div class="story-stat-label">Years Heritage</div>
          </div>
          <div class="our-story-page__meta-pill">
            <div class="story-stat-num" style="color: #0369a1;">AYUSH</div>
            <div class="story-stat-label">Certified Facility</div>
          </div>
          <div class="our-story-page__meta-pill">
            <div class="story-stat-num" style="color: #15803d;">100%</div>
            <div class="story-stat-label">Pure Herbs</div>
          </div>
        </div>
      </div>

      <!-- 2. Welcome Block - The Invitation -->
      <section class="our-story-page__welcome">
        <div class="our-story-page__welcome-content">
          <span class="our-story-page__welcome-badge">Welcome to the beginning of a healthier tomorrow</span>
          <h2 class="our-story-page__welcome-title">At Healing Hastha Herbals, we exist to bring Active Herbal—the purest form of nature's wisdom.</h2>
          <div class="our-story-page__welcome-divider"></div>
          <p class="our-story-page__welcome-text">
            We are not just a company; we are a bridge between ancient Ayurvedic texts and modern wellness needs. Every product we formulate begins with a simple question: How can nature heal this best? We take rare, potent herbs, process them according to classical Ayurvedic standards, and deliver them in convenient, modern formats—so you can experience genuine, unadulterated healing.
          </p>
        </div>
        <div class="our-story-page__welcome-image-wrapper">
          <div class="our-story-page__welcome-image-inner">
            <img src="story-hero.png" alt="Herbal processing and classical formulation at Healing Hastha">
          </div>
        </div>
      </section>

      <!-- 3. Philosophy Indicators block -->
      <section class="our-story-page__philosophy">
        <div class="our-story-page__section-header">
          <h2 class="our-story-page__section-title">Our Core Philosophy</h2>
          <p class="our-story-page__section-subtitle">Nature meets Science</p>
        </div>

        <div class="our-story-page__philosophy-grid">
          <div class="our-story-page__philosophy-item">
            <div class="our-story-page__philosophy-icon">
              <i data-lucide="shield-check"></i>
            </div>
            <h4 class="our-story-page__philosophy-name">AYUSH Approved</h4>
            <p class="our-story-page__philosophy-desc">Government-recognized manufacturing facility complying with strict Ayurvedic pharmacopoeia.</p>
          </div>

          <div class="our-story-page__philosophy-item">
            <div class="our-story-page__philosophy-icon">
              <i data-lucide="microscope"></i>
            </div>
            <h4 class="our-story-page__philosophy-name">GMP Certified</h4>
            <p class="our-story-page__philosophy-desc">Quality tested and accredited from our very first batch, ensuring absolute botanical purity.</p>
          </div>

          <div class="our-story-page__philosophy-item">
            <div class="our-story-page__philosophy-icon">
              <i data-lucide="award"></i>
            </div>
            <h4 class="our-story-page__philosophy-name">Trademark Registered</h4>
            <p class="our-story-page__philosophy-desc">Original proprietary formulations and authenticated heritage trademarks.</p>
          </div>
        </div>

        <!-- Detail Cards Description -->
        <div class="our-story-page__details-grid">
          <div class="our-story-page__details-card">
            <h4 class="our-story-page__details-title">
              <span class="our-story-page__details-accent"></span>
              Our Heritage
            </h4>
            <p class="our-story-page__details-text">
              We research, trial, manufacture, market, and export international-quality herbal products. Our flagship, MY Dr PAIN RELIEF OIL, is born from 23 years of clinical observation and profound understanding of neuromuscular conditions.
            </p>
          </div>

          <div class="our-story-page__details-card">
            <h4 class="our-story-page__details-title">
              <span class="our-story-page__details-accent"></span>
              Our Rigor
            </h4>
            <p class="our-story-page__details-text">
              All products are developed at our in-house R&D unit by eminent doctors and scientists. We refer to ancient herbal texts, identify indigenous herbs, and subject every formulation to modern pharmacological, toxicological, and safety tests.
            </p>
          </div>
        </div>

        <!-- Highlighted Dark Card Quote -->
        <div class="our-story-page__quote-card">
          <div class="our-story-page__quote-content">
            <p class="our-story-page__quote-text">
              "Our factory received GMP accreditation with its very first batch—a testament to our commitment to quality from day one."
            </p>
          </div>
          <i data-lucide="microscope" class="our-story-page__quote-icon"></i>
        </div>
      </section>

      <!-- 4. Healing Hastha at a Glance -->
      <section class="our-story-page__glance">
        <div class="our-story-page__section-header">
          <h2 class="our-story-page__section-title">Healing Hastha at a Glance</h2>
          <p class="our-story-page__section-subtitle">2010 – Present | Hyderabad | Global Vision</p>
        </div>

        <div class="our-story-page__glance-scroll">
          <!-- Card 1 -->
          <div class="our-story-page__glance-card">
            <div class="our-story-page__glance-icon-wrap bg-brand-mint">
              <i data-lucide="leaf"></i>
            </div>
            <h5 class="our-story-page__glance-name">Our Logo</h5>
            <span class="our-story-page__glance-tag">Symbolism & Ethos</span>
            <p class="our-story-page__glance-desc">Herbal leaf embracing human form – symbolizing nature protecting humanity. Represents our vision to encircle the world with herbal wellness.</p>
            <div class="our-story-page__glance-footer">
              <div class="our-story-page__glance-stat"><span>Founded: </span><strong>2010 • Hyderabad</strong></div>
            </div>
          </div>

          <!-- Card 2 -->
          <div class="our-story-page__glance-card">
            <div class="our-story-page__glance-icon-wrap bg-brand-peach">
              <i data-lucide="grid"></i>
            </div>
            <h5 class="our-story-page__glance-name">Our Range</h5>
            <span class="our-story-page__glance-tag">Diverse Solutions</span>
            <div class="our-story-page__glance-desc">
              <div>• Herbal Pharmaceutical</div>
              <div>• Herbal Personal Care</div>
              <div>• Single Herbs & Decocations</div>
              <div>• Herbal Teas & Supplements</div>
            </div>
            <div class="our-story-page__glance-footer">
              <div class="our-story-page__glance-stat"><span>Promise: </span><strong>Honors herbal integrity</strong></div>
            </div>
          </div>

          <!-- Card 3 -->
          <div class="our-story-page__glance-card">
            <div class="our-story-page__glance-icon-wrap bg-brand-lavender">
              <i data-lucide="map-pin"></i>
            </div>
            <h5 class="our-story-page__glance-name">Presence</h5>
            <span class="our-story-page__glance-tag">Scaling Reach</span>
            <p class="our-story-page__glance-desc">Active States: Telangana • Andhra Pradesh • Gujarat • Maharashtra • Karnataka.</p>
            <div class="our-story-page__glance-footer">
              <div class="our-story-page__glance-stat"><span>Distribution: </span><strong>Super Stockists Network</strong></div>
            </div>
          </div>

          <!-- Card 4 -->
          <div class="our-story-page__glance-card">
            <div class="our-story-page__glance-icon-wrap bg-brand-mint">
              <i data-lucide="shopping-cart"></i>
            </div>
            <h5 class="our-story-page__glance-name">E-commerce</h5>
            <span class="our-story-page__glance-tag">Digital Milestone</span>
            <p class="our-story-page__glance-desc">Launched on Amazon.in and pharmacy channels. Reached 5,000+ happy customers in first 4 months.</p>
            <div class="our-story-page__glance-footer">
              <div class="our-story-page__glance-stat"><span>Partners: </span><strong>Apollo, MedPlus, Amazon</strong></div>
            </div>
          </div>

          <!-- Card 5 -->
          <div class="our-story-page__glance-card">
            <div class="our-story-page__glance-icon-wrap bg-brand-peach">
              <i data-lucide="trending-up"></i>
            </div>
            <h5 class="our-story-page__glance-name">Turnover</h5>
            <span class="our-story-page__glance-tag">Company Turnover</span>
            <p class="our-story-page__glance-desc">₹3 Crore+ (FY) for MY Dr Pain Relief Oil alone. Trusted by thousands across urban and rural India.</p>
            <div class="our-story-page__glance-footer">
              <div class="our-story-page__glance-stat"><span>Turnover: </span><strong>₹3 Crore+</strong></div>
            </div>
          </div>
        </div>
      </section>

      <!-- 5. Meet the Founder Section -->
      <section class="our-story-page__founder">
        <h2 class="our-story-page__founder-heading">Meet the Healer</h2>

        <div class="our-story-page__founder-grid">
          <div class="our-story-page__founder-photo">
            <div class="our-story-page__founder-photo-frame">
              <img src="doctor-lab.png" alt="Dr. B. Masthan Yadav in Lab">
            </div>
          </div>

          <div class="our-story-page__founder-info">
            <h3 class="our-story-page__founder-name">Dr. B. Masthan Yadav</h3>
            <p class="our-story-page__founder-title">Naturopathy Physician & Herbal Researcher</p>
            <p class="our-story-page__founder-bio">
              Founder & Managing Director of Healing Hastha Herbals, Dr. Yadav is a visionary leader with over 23 years of experience in natural medicine. His journey from the classroom to the clinic, and finally to the R&D lab, is fueled by a singular passion: making healing simple and chemical-free.
            </p>

            <div class="our-story-page__accordions">
              <!-- Section 1 -->
              <div class="our-story-acc">
                <div class="our-story-acc-header">
                  <i data-lucide="graduation-cap"></i>
                  <span>Qualifications & Training</span>
                </div>
                <div class="our-story-acc-content">
                  <ul>
                    <li>• BNYS (Naturopathy & Yogic Sciences) - NTR University of Health Sciences</li>
                    <li>• Fellowship in Sports Medicine - Apollo Hospitals</li>
                    <li>• Certification in Ergonomics - Singapore General Hospital</li>
                    <li>• Research Specialist in Herbal Formulations - 15+ years</li>
                  </ul>
                </div>
              </div>

              <!-- Section 2 -->
              <div class="our-story-acc">
                <div class="our-story-acc-header">
                  <i data-lucide="award"></i>
                  <span>Awards & Recognition</span>
                </div>
                <div class="our-story-acc-content">
                  <ul>
                    <li>• Global Health Excellence Award</li>
                    <li>• Udyoga Ratan Award</li>
                    <li>• Yoga Mitra Award</li>
                    <li>• Prakruthi Vidya Pravina Award (2010)</li>
                    <li>• Excellence in Naturopathy (State Level Honors)</li>
                  </ul>
                </div>
              </div>

              <!-- Section 3 -->
              <div class="our-story-acc">
                <div class="our-story-acc-header">
                  <i data-lucide="lightbulb"></i>
                  <span>The MY Dr Breakthrough</span>
                </div>
                <div class="our-story-acc-content">
                  <p>
                    Determined to find a solution for chronic pain that didn't rely on synthetic painkillers or mineral oils, Dr. Yadav spent 5 years in intensive R&D to develop the "Active Herbal" formula. This led to the creation of MY Dr Pain Relief Oil, now a household name for instant, natural healing.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Timeline Row -->
        <div class="our-story-page__timeline-wrapper">
          <h4 class="our-story-page__timeline-heading">The Journey Timeline</h4>
          <div class="our-story-page__timeline-desktop">
            <div class="our-story-page__timeline-item">
              <div class="our-story-page__timeline-dot"><i data-lucide="graduation-cap"></i></div>
              <div class="our-story-page__timeline-text">
                <strong>1995</strong>
                <span>Graduated BNYS, NTR University</span>
              </div>
            </div>

            <div class="our-story-page__timeline-item">
              <div class="our-story-page__timeline-dot"><i data-lucide="trophy"></i></div>
              <div class="our-story-page__timeline-text">
                <strong>2010</strong>
                <span>Prakruthi Vidya Award</span>
              </div>
            </div>

            <div class="our-story-page__timeline-item">
              <div class="our-story-page__timeline-dot"><i data-lucide="briefcase"></i></div>
              <div class="our-story-page__timeline-text">
                <strong>2018</strong>
                <span>Singapore General Hospital Ergonomics</span>
              </div>
            </div>

            <div class="our-story-page__timeline-item">
              <div class="our-story-page__timeline-dot"><i data-lucide="users"></i></div>
              <div class="our-story-page__timeline-text">
                <strong>Today</strong>
                <span>23+ Years, Millions Healed</span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 6. Vision & Mission Section -->
      <section class="our-story-page__vision-mission">
        <h2 class="our-story-page__vision-mission-heading">Our Philosophy & Purpose</h2>
        <div class="our-story-page__vision-mission-grid">
          <!-- Vision -->
          <div class="our-story-page__vision">
            <div class="our-story-page__vision-icon">
              <i data-lucide="star"></i>
            </div>
            <h3 class="our-story-page__vision-title">Our Vision</h3>
            <p class="our-story-page__vision-text">
              To awaken the innate natural healing capacity within every individual. We envision a world where holistic well-being is accessible to all—where a healthy body and mind are not luxuries, but birthrights.
            </p>
            <div class="our-story-page__vision-quote">"Healing from within, naturally."</div>
          </div>

          <!-- Mission -->
          <div class="our-story-page__mission">
            <div class="our-story-page__mission-icon">
              <i data-lucide="target"></i>
            </div>
            <h3 class="our-story-page__mission-title">Our Mission</h3>
            <p class="our-story-page__mission-text">
              To offer effective, high-quality nature cure treatment that is both curative (relief from existing problems) and preventive (stopping recurrence).
            </p>
            <p class="our-story-page__mission-text">
              To become the world's leading healthcare provider in natural healing by promoting a healthy lifestyle and enriching lives—enhancing bodily functions and restoring health naturally, safely, and permanently.
            </p>
          </div>
        </div>
      </section>

      <!-- 7. Core Promises (4 Pillars) -->
      <section class="our-story-page__promises">
        <div class="our-story-page__promises-grid">
          <div class="our-story-page__promise-card">
            <div class="our-story-page__promise-icon">
              <i data-lucide="microscope"></i>
            </div>
            <h5 class="our-story-page__promise-title">Science-Backed Herbs</h5>
            <p class="our-story-page__promise-desc">Formulated by doctors, validated by clinical pharmacological research.</p>
          </div>

          <div class="our-story-page__promise-card">
            <div class="our-story-page__promise-icon">
              <i data-lucide="leaf"></i>
            </div>
            <h5 class="our-story-page__promise-title">100% Natural</h5>
            <p class="our-story-page__promise-desc">Zero liquid paraffin, no synthetic dyes, and zero chemical pain suppressants.</p>
          </div>

          <div class="our-story-page__promise-card">
            <div class="our-story-page__promise-icon">
              <i data-lucide="shield-check"></i>
            </div>
            <h5 class="our-story-page__promise-title">23+ Years of Trust</h5>
            <p class="our-story-page__promise-desc">Over two decades of clinical OPD patient practice and proven relief.</p>
          </div>

          <div class="our-story-page__promise-card">
            <div class="our-story-page__promise-icon">
              <i data-lucide="heart-pulse"></i>
            </div>
            <h5 class="our-story-page__promise-title">Holistic Healing</h5>
            <p class="our-story-page__promise-desc">Addresses the root neuro-muscular trigger rather than masking pain temporarily.</p>
          </div>
        </div>
      </section>

      <!-- 8. Legacy & Closing CTA -->
      <section class="our-story-page__legacy">
        <div class="our-story-page__legacy-content">
          <p class="our-story-page__legacy-text">
            What started as a single clinic in Hyderabad has grown into a GMP-certified, AYUSH-approved manufacturing unit exporting world-class herbal products to multiple countries. But success, for us, is still measured in healing moments—for people of every generation.
          </p>
          <div class="our-story-page__legacy-actions">
            <a href="our-products.php" class="our-story-page__btn-primary">
              <span>Explore Our Products</span>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </a>
            <a href="contact-us.php" class="our-story-page__btn-secondary">
              <span>Book a Consultation</span>
            </a>
          </div>
        </div>
      </section>

    </div>
  </main>

  <!-- Site Footer -->
  
<!-- Cart Drawer Overlay & Sidebar -->
  <div class="cart-drawer-overlay" id="cartDrawerOverlay" onclick="closeCart()"></div>
  <aside class="cart-drawer" id="cartDrawer" aria-label="Remedies Shopping Basket">
    <div class="cart-drawer-header">
      <h3>Your Remedies Basket</h3>
      <button type="button" class="cart-drawer-close" onclick="closeCart()" aria-label="Close basket">&times;</button>
    </div>
    <div class="cart-free-shipping-bar" id="cartFreeShippingBar">
      <div id="freeShippingText">
        <span>🚚 Orders above <strong>₹500</strong> get <strong>FREE Delivery</strong></span>
      </div>
      <div class="free-shipping-progress">
        <div class="free-shipping-progress-fill" id="freeShippingFill" style="width: 0%;"></div>
      </div>
    </div>
    <div class="cart-drawer-body" id="cartDrawerItems">
      <!-- Populated via JavaScript -->
    </div>
    <div class="cart-drawer-footer">
      <div class="cart-total-row">
        <span>Subtotal</span>
        <span id="cartSubtotal" style="font-weight: 800; color: var(--brand-forest); font-size: 20px;">₹0</span>
      </div>
      <p style="font-size: 11.5px; color: #64748b; margin: 0;">Taxes and shipping calculated at checkout. Free shipping on orders ₹500+.</p>
      <a href="checkout.php" class="btn-checkout-direct">Proceed to Secure Checkout →</a>
    </div>
  </aside>

  
<footer class="site-footer">
    <div class="hh-container">
      <div class="footer-grid-exact">
        
        <!-- Column 1: Brand Info -->
        <div class="footer-col-exact footer-brand-exact">
          <a href="index.php">
            <img src="https://healinghastha.com/wp-content/themes/flash-child/assets/Healing-Hastha-logo-White.png" alt="Healing Hastha" width="200" height="48">
          </a>
          <p style="margin-top: 14px; font-size: 13.5px; color: #cbd5e1; line-height: 1.6;">
            Bringing you 23 years of Ayurvedic wisdom in every bottle. Natural, effective, and trusted by thousands across India.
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
            <li><a href="index.php">Home</a></li>
            <li><a href="our-products.php">Products</a></li>
            <li><a href="our-story.php">Our Story</a></li>
            <li><a href="knowledge-hub.php">Blog & Knowledge Hub</a></li>
            <li><a href="orders.php">Order History</a></li>
            <li><a href="contact-us.php">Contact Us</a></li>
            <li><a href="index.php#faqs">FAQs</a></li>
          </ul>
        </div>

        <!-- Column 3: Our Products -->
        <div class="footer-col-exact">
          <h4>Our Products</h4>
          <ul class="footer-products-list">
            <li><a href="product-dr-maya.php">Dr. MAYA Pain Relief Oil</a></li>
            <li><a href="product-relx-oil.php">Relx Oil (Roll-On)</a></li>
            <li><a href="product-sleep-8.php">Sleep 8 Pain Relief Balm</a></li>
            <li><a href="product-tytus-slim-powder.php">Tytus Slim Powder</a></li>
            <li><a href="product-u-clean.php">U Clean Sanitizer</a></li>
            <li><a href="product-six-e.php">SIX E Immunity Capsules</a></li>
            <li><a href="product-kaidarya-hair-oil.php">Kaidarya Hair Oil</a></li>
            <li><a href="product-ekhamukhi-oil.php">Ekhamukhi Oil</a></li>
          </ul>
        </div>

        <!-- Column 4: Get in Touch -->
        <div class="footer-col-exact">
          <h4>Get in Touch</h4>
          <div class="footer-contact-item">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <div>
              <a href="tel:+919000990005">+91 9000990005</a>
              <div style="font-size: 11.5px; color: #94a3b8;">Mon - Sat, 10:00 AM - 7:00 PM</div>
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
              <div>10/C/1, 1st Floor, Plot No.17, Movva Nest, Nizampet X-Road, Kukatpally, Hyderabad – 500090, TS</div>
            </div>
          </div>
        </div>

      </div>

      <div class="footer-bottom-bar">
        <div>© <?php echo date("Y"); ?> Healing Hastha Herbals Pvt Ltd. All Rights Reserved.</div>
        <div>AYUSH License No: T-2044/Ayur • GMP Certified Unit</div>
      </div>
    </div>
  </footer>

  <script>
    // Initialize Lucide icons
    if (typeof lucide !== 'undefined') {
      lucide.createIcons();
    }
  </script>

  <script>
    // Cart Data
    let cart = [];
    try {
      const savedCart = localStorage.getItem('hh_cart');
      if (savedCart) {
        cart = JSON.parse(savedCart);
      }
    } catch(e) {
      console.log('localStorage unavailable', e);
    }

    function saveCart() {
      try {
        localStorage.setItem('hh_cart', JSON.stringify(cart));
      } catch(e) {}
    }

    function updateCartUI() {
      const totalCount = cart.reduce((sum, item) => sum + (item.qty || item.quantity || 1), 0);
      const countBadges = document.querySelectorAll('[data-cart-badge]');
      countBadges.forEach(b => { b.textContent = totalCount; });

      // Update card button states
      const cards = document.querySelectorAll('.catalog-product-card');
      cards.forEach(card => {
        const idAttr = card.getAttribute('data-id');
        if (!idAttr) return;
        const cardId = parseInt(idAttr, 10);
        const inCart = cart.some(item => item.id === cardId);
        const btn = card.querySelector('.btn-card-add');
        if (!btn) return;
        if (inCart) {
          btn.classList.add('in-cart');
          btn.innerHTML = `
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            <span>In Cart</span>
          `;
        } else {
          btn.classList.remove('in-cart');
          btn.innerHTML = `
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            <span>Add to Cart</span>
          `;
        }
      });

      const itemsContainer = document.getElementById('cartDrawerItems');
      const subtotalEl = document.getElementById('cartSubtotal');
      const fillBar = document.getElementById('freeShippingFill');
      const shippingText = document.getElementById('freeShippingText');
      if (!itemsContainer || !subtotalEl) return;

      if (cart.length === 0) {
        itemsContainer.innerHTML = `
          <div style="text-align: center; color: #94a3b8; padding: 50px 0;">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin: 0 auto 12px; display:block; opacity: 0.5;"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
            <p style="font-size: 15px; font-weight: 600; color: #475569;">Your basket is empty</p>
            <p style="font-size: 13px; margin-top: 4px;">Explore our 100% natural Ayurvedic remedies above.</p>
          </div>
        `;
        subtotalEl.textContent = '₹0';
        if (fillBar) fillBar.style.width = '0%';
        if (shippingText) shippingText.innerHTML = '<span>🚚 Orders above <strong>₹500</strong> get <strong>FREE Delivery</strong></span>';
        return;
      }

      let subtotal = 0;
      let html = '';
      cart.forEach(item => {
        const itemTotal = item.price * (item.qty || item.quantity || 1);
        subtotal += itemTotal;
        html += `
          <div class="cart-item-row">
            <img src="${item.img}" alt="${item.name}" class="cart-item-img">
            <div class="cart-item-info">
              <div class="cart-item-title">${item.name}</div>
              <div class="cart-item-price">₹${item.price} × ${item.qty || item.quantity || 1}</div>
            </div>
            <button type="button" class="cart-item-remove" onclick="removeFromCart(${item.id})" aria-label="Remove item">&times;</button>
          </div>
        `;
      });
      itemsContainer.innerHTML = html;
      subtotalEl.textContent = '₹' + subtotal.toLocaleString('en-IN');

      if (fillBar && shippingText) {
        if (subtotal >= 500) {
          fillBar.style.width = '100%';
          fillBar.style.background = '#16a34a';
          shippingText.innerHTML = '<span>🎉 <strong>You unlocked FREE Delivery!</strong></span>';
        } else {
          const pct = Math.min(100, Math.round((subtotal / 500) * 100));
          fillBar.style.width = pct + '%';
          fillBar.style.background = '#e27d60';
          const needed = 500 - subtotal;
          shippingText.innerHTML = `<span>Add <strong>₹${needed}</strong> more for <strong>FREE Delivery</strong></span>`;
        }
      }
    }

    function addToCart(id, name, price, img) {
      const existing = cart.find(item => item.id === id);
      if (existing) {
        existing.qty += 1;
      } else {
        cart.push({ id, name, price, img, qty: 1 });
      }
      saveCart();
      updateCartUI();
      openCart();
    }

    function removeFromCart(id) {
      cart = cart.filter(item => item.id !== id);
      saveCart();
      updateCartUI();
    }

    function openCart() {
      const drawer = document.getElementById('cartDrawer');
      const overlay = document.getElementById('cartDrawerOverlay');
      if (drawer && overlay) {
        drawer.classList.add('active');
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
      }
    }

    function closeCart() {
      const drawer = document.getElementById('cartDrawer');
      const overlay = document.getElementById('cartDrawerOverlay');
      if (drawer && overlay) {
        drawer.classList.remove('active');
        overlay.classList.remove('active');
        document.body.style.overflow = '';
      }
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

    
    document.addEventListener('DOMContentLoaded', updateCartUI);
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
