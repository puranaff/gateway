<?php
// Production: disable error display (errors logged server-side only)
error_reporting(0);
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);

// Configuration file paths
$dbInfoFile = __DIR__ . '/pages/dbInfo.php';
$configFile = __DIR__ . '/auth/config.php';
 
// Check if the setup has been done
if (!file_exists($dbInfoFile) || !file_exists($configFile)) {
    header('Location: install.php');
    exit;
}
 
// Include the database connection file
include __DIR__ . '/pages/dbInfo.php';
 
// Database connection
$con = connect_database();
 
// Include functions code
include __DIR__ . '/auth/function.php';


// ===== 1. FETCH SITE SETTINGS =====
$site_settings = [];
$query = "SELECT * FROM site_settings LIMIT 1";
$result = mysqli_query($con, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $site_settings = mysqli_fetch_assoc($result);
} else {
    $site_settings = [
        'brand_name' => 'ProPay UPI',
        'logo_url' => 'myassets/images/favicon.png',
        'whatsapp_number' => ''
    ];
}


// ===== 2. FETCH API SETTINGS =====
$api_settings = [];
$api_query = "SELECT * FROM api_settings LIMIT 1";
$api_result = mysqli_query($con, $api_query);

if ($api_result && mysqli_num_rows($api_result) > 0) {
    $api_settings = mysqli_fetch_assoc($api_result);
} else {
    $api_settings = [
        'api_key' => 'default_key',
        'secret_key' => 'default_secret'
    ];
}

// ===== 3. SEO HELPER VARIABLES =====
$seo_brand   = isset($site_settings['brand_name']) ? htmlspecialchars($site_settings['brand_name'], ENT_QUOTES, 'UTF-8') : 'UPI Gateway';
$seo_logo    = isset($site_settings['logo_url']) ? htmlspecialchars($site_settings['logo_url'], ENT_QUOTES, 'UTF-8') : 'myassets/images/favicon.png';
$seo_whatsapp= isset($site_settings['whatsapp_number']) ? htmlspecialchars($site_settings['whatsapp_number'], ENT_QUOTES, 'UTF-8') : '';

// Detect current absolute URL (for canonical / OG tags)
$seo_protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || $_SERVER['SERVER_PORT'] == 443 ? "https://" : "http://";
$seo_host     = $_SERVER['HTTP_HOST'];
$seo_base_url = $seo_protocol . $seo_host;
$seo_current_url = "https://free.upigateway.dev" . strtok($_SERVER['REQUEST_URI'], '?');

// SEO content
$seo_title       = $seo_brand . ' -  Free UPI Gateway | Fast & Safe UPI Payment API';
$seo_description = 'Accept UPI payments at 0% transaction fee with ' . $seo_brand . '. Fast, secure payment gateway API with instant bank settlement. Easy integration for WordPress, Android apps & websites. Trusted by 93,000+ merchants in India.';
$seo_keywords    = 'Upigateway, UPI payment gateway, 0% fee payment gateway, UPI API India, payment gateway integration, instant settlement UPI, UPI QR payment, WordPress payment plugin, payment gateway for developers, ' . strtolower($seo_brand) . ', UPI collect API, free payment gateway India';

// Googlebot/Crawler-safe Check for DevTool Blocker Script
$is_crawler = false;
if (isset($_SERVER['HTTP_USER_AGENT'])) {
    $userAgent = strtolower($_SERVER['HTTP_USER_AGENT']);
    if (strpos($userAgent, 'googlebot') !== false || strpos($userAgent, 'bingbot') !== false || strpos($userAgent, 'lighthouse') !== false) {
        $is_crawler = true;
    }
}
?>
<?php
/**
 * index.php — Home Page (Index Design System)
 */
require_once __DIR__ . '/header.php';
?>

  <style>
    /* ====== DESIGN TOKENS ====== */
    :root {
      --ink: #0f172a;
      --ink-light: #1e293b;
      --surface: #ffffff;
      --surface-2: #f8fafc;
      --accent: #4f35f3;
      --accent-2: #00d4aa;
      --accent-glow: rgba(79,53,243,0.18);
      --text-muted: #475569;
      --border: rgba(79,53,243,0.14);
      --radius: 16px;
      --radius-lg: 28px;
      --font-display: 'Plus Jakarta Sans', sans-serif;
      --font-body: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      --transition: cubic-bezier(0.4,0,0.2,1);
    }

    /* ====== RESET & BASE ====== */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body {
      font-family: var(--font-body);
      background: var(--surface);
      color: var(--ink);
      overflow-x: hidden;
      line-height: 1.65;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }
    a { text-decoration: none; color: inherit; }
    img { max-width: 100%; display: block; }
    figure { margin: 0; }

    /* ====== NOISE TEXTURE OVERLAY ====== */
    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");
      pointer-events: none;
      z-index: 9999;
      opacity: 0.4;
    }

    /* ====== TYPOGRAPHY ====== */
    h1, h2, h3, h4, h5, h6 { font-family: var(--font-display); line-height: 1.2; color: #0f172a; }
    h1 { font-size: clamp(2.4rem, 5vw, 4rem); font-weight: 800; letter-spacing: -0.03em; }
    h2 { font-size: clamp(1.8rem, 3.5vw, 2.8rem); font-weight: 700; letter-spacing: -0.02em; }
    h5 { font-size: 1rem; font-weight: 600; }
    p { color: var(--text-muted); font-size: 1rem; line-height: 1.7; font-weight: 450; }

    /* ====== ACCENT SPANS ====== */
    span.hi { color: var(--accent); }

    /* ====== BUTTONS ====== */
    .btn-primary-p {
      display: inline-flex; align-items: center; gap: 8px;
      background: var(--accent);
      color: #fff;
      font-family: var(--font-display);
      font-weight: 600;
      font-size: 0.95rem;
      padding: 14px 28px;
      border-radius: 100px;
      border: none;
      cursor: pointer;
      transition: transform 0.2s var(--transition), box-shadow 0.2s var(--transition), background 0.2s;
      box-shadow: 0 4px 24px var(--accent-glow);
      white-space: nowrap;
    }
    .btn-primary-p:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 36px rgba(79,53,243,0.32);
      background: #3d28d4;
      color: #fff;
    }
    .btn-outline-p {
      display: inline-flex; align-items: center; gap: 8px;
      background: transparent;
      color: var(--accent);
      font-family: var(--font-display);
      font-weight: 600;
      font-size: 0.95rem;
      padding: 13px 26px;
      border-radius: 100px;
      border: 2px solid var(--accent);
      cursor: pointer;
      transition: all 0.2s var(--transition);
      white-space: nowrap;
    }
    .btn-outline-p:hover {
      background: var(--accent);
      color: #fff;
      transform: translateY(-2px);
    }

    /* ====== NAVBAR ====== */
    .p-navbar {
      position: fixed;
      top: 0; left: 0; right: 0;
      z-index: 1000;
      padding: 0;
      transition: background 0.3s, box-shadow 0.3s;
    }
    .p-navbar.scrolled {
      background: rgba(255,255,255,0.92);
      backdrop-filter: blur(16px);
      box-shadow: 0 2px 24px rgba(0,0,0,0.07);
    }
    .p-navbar-inner {
      max-width: 1200px;
      margin: 0 auto;
      padding: 20px 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 24px;
    }
    .p-navbar .nav-logo img { height: 36px; width: auto; }
    .p-navbar-links {
      display: flex; align-items: center; gap: 32px;
      list-style: none;
    }
    .p-navbar-links a {
      font-family: var(--font-display);
      font-weight: 600;
      font-size: 0.92rem;
      color: #334155;
      opacity: 0.95;
      transition: opacity 0.2s, color 0.2s;
      position: relative;
    }
    .p-navbar-links a.active { 
      opacity: 1;
      color: var(--accent);
    }
    .p-navbar-links a.active::after {
      width: 100% !important;
    }
    .p-navbar-links a::after {
      content: '';
      position: absolute;
      bottom: -4px; left: 0;
      width: 0; height: 2px;
      background: var(--accent);
      transition: width 0.2s var(--transition);
      border-radius: 2px;
    }
    .p-navbar-links a:hover { opacity: 1; color: var(--accent); }
    .p-navbar-links a:hover::after { width: 100%; }

    /* Dropdown */
    .p-dropdown { position: relative; }
    .p-dropdown > a { cursor: pointer; display: flex; align-items: center; gap: 4px; }
    .p-dropdown-menu {
      position: absolute;
      top: calc(100% + 12px);
      left: 50%; transform: translateX(-50%) translateY(-6px);
      background: #fff;
      border: 1px solid var(--border);
      border-radius: var(--radius);
      box-shadow: 0 16px 48px rgba(0,0,0,0.12);
      min-width: 200px;
      padding: 8px;
      opacity: 0; visibility: hidden;
      transition: all 0.2s var(--transition);
      list-style: none;
    }
    .p-dropdown:hover .p-dropdown-menu { opacity: 1; visibility: visible; transform: translateX(-50%) translateY(0); }
    .p-dropdown-menu li a {
      display: block;
      padding: 10px 14px;
      border-radius: 10px;
      font-size: 0.88rem;
      opacity: 1;
      color: var(--ink);
      transition: background 0.15s;
    }
    .p-dropdown-menu li a:hover { background: var(--surface-2); color: var(--accent); }
    .p-dropdown-menu li a::after { display: none; }

    .p-navbar-actions { display: flex; align-items: center; gap: 12px; }
    .p-hamburger {
      display: none;
      flex-direction: column; gap: 5px;
      cursor: pointer; padding: 6px;
      background: none; border: none;
    }
    .p-hamburger span {
      display: block; width: 22px; height: 2px;
      background: var(--ink); border-radius: 2px;
      transition: all 0.3s;
    }

    /* Mobile aside */
    .p-aside {
      position: fixed;
      inset: 0;
      z-index: 2000;
      pointer-events: none;
    }
    .p-aside-backdrop {
      position: absolute; inset: 0;
      background: rgba(10,10,15,0.5);
      opacity: 0;
      transition: opacity 0.3s;
      backdrop-filter: blur(4px);
    }
    .p-aside-panel {
      position: absolute;
      top: 0; right: 0; bottom: 0;
      width: min(320px, 85vw);
      background: #fff;
      padding: 24px;
      transform: translateX(100%);
      transition: transform 0.35s var(--transition);
      display: flex; flex-direction: column; gap: 8px;
      overflow-y: auto;
    }
    .p-aside.open { pointer-events: all; }
    .p-aside.open .p-aside-backdrop { opacity: 1; }
    .p-aside.open .p-aside-panel { transform: translateX(0); }
    .p-aside-close {
      align-self: flex-end;
      background: none; border: 1px solid var(--border);
      width: 36px; height: 36px;
      border-radius: 50%; cursor: pointer;
      font-size: 1.2rem; color: var(--ink);
      display: flex; align-items: center; justify-content: center;
      margin-bottom: 16px;
    }
    .p-aside-logo { margin-bottom: 16px; }
    .p-aside-logo img { height: 32px; }
    .p-aside-links { list-style: none; display: flex; flex-direction: column; gap: 4px; }
    .p-aside-links li a {
      display: block;
      padding: 12px 16px;
      border-radius: 12px;
      font-family: var(--font-display);
      font-weight: 600;
      font-size: 1rem;
      color: var(--ink);
      transition: background 0.15s, color 0.15s;
    }
    .p-aside-links li a:hover { background: var(--surface-2); color: var(--accent); }
    .p-aside-cta { margin-top: auto; display: flex; flex-direction: column; gap: 10px; }

    /* ====== HERO ====== */
    .p-hero {
      min-height: 100svh;
      display: flex; align-items: center;
      padding: 120px 0 80px;
      position: relative;
      overflow: hidden;
    }
    .p-hero::before {
      content: '';
      position: absolute;
      top: -20%; right: -10%;
      width: 70vw; height: 70vw;
      background: radial-gradient(ellipse, rgba(79,53,243,0.1) 0%, transparent 70%);
      border-radius: 50%;
      pointer-events: none;
    }
    .p-hero::after {
      content: '';
      position: absolute;
      bottom: 0; left: -5%;
      width: 40vw; height: 40vw;
      background: radial-gradient(ellipse, rgba(0,212,170,0.08) 0%, transparent 70%);
      border-radius: 50%;
      pointer-events: none;
    }
    .p-hero-badge {
      display: inline-flex; align-items: center; gap: 8px;
      background: var(--surface-2);
      border: 1px solid var(--border);
      border-radius: 100px;
      padding: 6px 16px;
      font-size: 0.82rem;
      font-weight: 600;
      color: var(--accent);
      margin-bottom: 24px;
    }
    .p-hero-badge .dot {
      width: 8px; height: 8px;
      background: var(--accent-2);
      border-radius: 50%;
      animation: pulse 2s infinite;
    }
    @keyframes pulse {
      0%, 100% { opacity: 1; transform: scale(1); }
      50% { opacity: 0.6; transform: scale(0.85); }
    }
    .p-hero h1 { margin-bottom: 20px; }
    .p-hero > .container > .row > div:first-child p { margin-bottom: 32px; font-size: 1.1rem; }
    .p-hero-cta { display: flex; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 48px; }
    .p-hero-social-proof {
      display: flex; align-items: center; gap: 16px;
    }
    .p-hero-avatars { display: flex; }
    .p-hero-avatars img {
      width: 40px; height: 40px;
      border-radius: 50%;
      border: 2px solid #fff;
      margin-left: -10px;
      object-fit: cover;
    }
    .p-hero-avatars img:first-child { margin-left: 0; }
    .p-hero-social-text { font-size: 0.88rem; }
    .p-hero-social-text strong { color: var(--ink); display: block; font-family: var(--font-display); }

    /* Hero stats cards */
    .p-hero-stats {
      display: flex; flex-direction: column; gap: 16px;
      align-items: flex-end;
    }
    .p-stat-card {
      background: rgba(255,255,255,0.85);
      backdrop-filter: blur(12px);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 20px 28px;
      text-align: center;
      box-shadow: 0 8px 32px rgba(79,53,243,0.07);
      min-width: 140px;
      transition: transform 0.3s var(--transition);
    }
    .p-stat-card:hover { transform: translateY(-4px); }
    .p-stat-card h2 {
      font-size: 2rem; font-weight: 800;
      color: var(--accent);
      margin-bottom: 4px;
    }
    .p-stat-card p { font-size: 0.82rem; margin: 0; color: var(--text-muted); }

    /* UPI float image */
    .p-hero-image-wrap {
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100%;
      min-height: 420px;
    }
    .p-hero-upi {
      position: absolute;
      width: min(340px, 60%);
      left: 50%; top: 50%;
      transform: translate(-60%, -50%);
      filter: drop-shadow(0 32px 64px rgba(79,53,243,0.2));
      animation: float 4s ease-in-out infinite;
    }
    @keyframes float {
      0%, 100% { transform: translate(-60%, -50%) translateY(0); }
      50% { transform: translate(-60%, -50%) translateY(-16px); }
    }

    /* ====== PARTNERS ====== */
    .p-partners {
      padding: 48px 0;
      border-top: 1px solid var(--border);
      border-bottom: 1px solid var(--border);
      overflow: hidden;
    }
    .p-partners-label {
      text-align: center;
      font-size: 0.82rem;
      font-weight: 600;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--text-muted);
      margin-bottom: 28px;
    }
    .p-partners-track {
      display: flex;
      gap: 60px;
      animation: scrollTrack 28s linear infinite;
      width: max-content;
    }
    .p-partners-track img {
      height: 28px;
      width: auto;
      object-fit: contain;
      opacity: 0.45;
      filter: grayscale(1);
      transition: opacity 0.3s, filter 0.3s;
    }
    .p-partners-track img:hover { opacity: 0.9; filter: grayscale(0); }
    @keyframes scrollTrack {
      0% { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }
    .p-partners-overflow { overflow: hidden; }

    /* ====== SECTION BASE ====== */
    .p-section { padding: 100px 0; }
    .p-section-tag {
      display: inline-block;
      font-family: var(--font-display);
      font-size: 0.78rem;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--accent);
      background: var(--surface-2);
      border: 1px solid var(--border);
      border-radius: 100px;
      padding: 4px 14px;
      margin-bottom: 16px;
    }

    /* ====== SERVICES / FEATURES ====== */
    .p-features-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
    }
    .p-feature-card {
      background: var(--surface-2);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 28px;
      transition: transform 0.3s var(--transition), box-shadow 0.3s;
    }
    .p-feature-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 40px rgba(79,53,243,0.1);
    }
    .p-feature-icon {
      width: 52px; height: 52px;
      background: rgba(79,53,243,0.1);
      border-radius: 14px;
      display: flex; align-items: center; justify-content: center;
      margin-bottom: 16px;
    }
    .p-feature-icon img { width: 28px; height: 28px; object-fit: contain; filter: brightness(0) saturate(100%) invert(26%) sepia(85%) saturate(5426%) hue-rotate(244deg) brightness(98%) contrast(96%); }
    .p-feature-card h5 { margin-bottom: 8px; font-size: 1rem; }
    .p-feature-card p { font-size: 0.9rem; margin: 0; }

    .p-services-right h2 { margin-bottom: 20px; }
    .p-services-right p { margin-bottom: 32px; }

    /* ====== REGISTRATION STEPS ====== */
    .p-steps { padding: 100px 0; background: var(--ink); color: #fff; }
    .p-steps .p-section-tag { color: var(--accent-2); background: rgba(0,212,170,0.1); border-color: rgba(0,212,170,0.2); }
    .p-steps h2 { color: #fff; margin-bottom: 16px; }
    .p-steps p { color: rgba(255,255,255,0.6); }
    .p-checklist {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
      margin: 28px 0 36px;
      list-style: none;
    }
    .p-checklist li {
      display: flex; align-items: center; gap: 10px;
      font-family: var(--font-display);
      font-weight: 600;
      font-size: 0.9rem;
      color: rgba(255,255,255,0.85);
    }
    .p-checklist li::before {
      content: '';
      width: 20px; height: 20px; flex-shrink: 0;
      border-radius: 50%;
      background: var(--accent-2);
      background-image: url("data:image/svg+xml,%3Csvg width='12' height='9' viewBox='0 0 12 9' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 4L4.5 7.5L11 1' stroke='%230a0a0f' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: center;
    }
    .p-steps-cta { display: flex; gap: 12px; flex-wrap: wrap; }
    .p-steps .btn-primary-p { background: var(--accent-2); color: var(--ink); box-shadow: 0 4px 24px rgba(0,212,170,0.3); }
    .p-steps .btn-primary-p:hover { background: #00bfa0; box-shadow: 0 8px 36px rgba(0,212,170,0.4); }
    .p-steps .btn-outline-p { border-color: rgba(255,255,255,0.25); color: rgba(255,255,255,0.8); }
    .p-steps .btn-outline-p:hover { background: rgba(255,255,255,0.1); color: #fff; }

    .p-steps-visual {
      background: rgba(255,255,255,0.05);
      border: 1px solid rgba(255,255,255,0.1);
      border-radius: var(--radius-lg);
      padding: 32px;
      position: relative;
      overflow: hidden;
    }
    .p-steps-visual::before {
      content: '';
      position: absolute;
      top: 0; right: 0;
      width: 200px; height: 200px;
      background: radial-gradient(ellipse, rgba(79,53,243,0.25) 0%, transparent 70%);
      border-radius: 50%;
    }
    .p-steps-visual img { width: 100%; border-radius: var(--radius); }
    .p-mini-stats {
      display: flex; gap: 16px; margin-top: 20px;
    }
    .p-mini-stat {
      flex: 1;
      background: rgba(255,255,255,0.07);
      border: 1px solid rgba(255,255,255,0.1);
      border-radius: var(--radius);
      padding: 16px;
      text-align: center;
    }
    .p-mini-stat h4 { color: var(--accent-2); font-size: 1.4rem; margin-bottom: 4px; }
    .p-mini-stat p { font-size: 0.78rem; color: rgba(255,255,255,0.5); margin: 0; }

    /* ====== TESTIMONIALS ====== */
    .p-testimonials { padding: 100px 0; }
    .p-testimonials-header { text-align: center; max-width: 600px; margin: 0 auto 60px; }
    .p-testimonials-header h2 { margin-bottom: 16px; }
    .p-testimonials-stats {
      display: flex; justify-content: center; gap: 48px;
      margin-top: 28px;
    }
    .p-t-stat { text-align: center; }
    .p-t-stat h3 { font-size: 1.8rem; color: var(--accent); margin-bottom: 4px; }
    .p-t-stat p { font-size: 0.85rem; margin: 0; }
    .p-testimonials-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
      margin-top: 48px;
    }
    .p-tcard {
      background: var(--surface-2);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 28px;
      position: relative;
      transition: transform 0.3s var(--transition), box-shadow 0.3s;
    }
    .p-tcard:hover { transform: translateY(-4px); box-shadow: 0 16px 48px rgba(79,53,243,0.1); }
    .p-tcard-quote {
      font-size: 2.5rem;
      line-height: 1;
      color: var(--accent);
      font-family: Georgia, serif;
      margin-bottom: 12px;
    }
    .p-tcard p { font-size: 0.92rem; margin-bottom: 24px; }
    .p-tcard-person { display: flex; align-items: center; gap: 12px; }
    .p-tcard-person img { width: 44px; height: 44px; border-radius: 50%; object-fit: cover; }
    .p-tcard-person h6 { font-size: 0.92rem; margin-bottom: 2px; }
    .p-tcard-person span { font-size: 0.8rem; color: var(--text-muted); }
    .p-stars { color: #f59e0b; font-size: 0.85rem; margin-bottom: 16px; letter-spacing: 2px; }

    /* ====== BENEFITS ====== */
    .p-benefits { padding: 100px 0; background: var(--surface-2); }
    .p-benefits-visual {
      border-radius: var(--radius-lg);
      overflow: hidden;
    }
    .p-benefits-visual img { width: 100%; border-radius: var(--radius-lg); }
    .p-transfer-ui {
      background: #fff;
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 24px;
      margin-top: 20px;
    }
    .p-transfer-row {
      display: flex; align-items: center; justify-content: space-between;
      padding: 12px 0;
    }
    .p-transfer-row + .p-transfer-row { border-top: 1px solid var(--border); }
    .p-transfer-person { display: flex; align-items: center; gap: 12px; }
    .p-transfer-person img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }
    .p-transfer-person span { font-weight: 600; font-size: 0.9rem; color: var(--ink); }
    .p-transfer-person small { display: block; font-size: 0.78rem; color: var(--text-muted); }
    .p-transfer-amount { font-family: var(--font-display); font-weight: 800; font-size: 1.1rem; color: var(--accent); }
    .p-success-pill {
      display: inline-flex; align-items: center; gap: 8px;
      background: rgba(0,212,170,0.1);
      border: 1px solid rgba(0,212,170,0.25);
      border-radius: 100px;
      padding: 8px 18px;
      font-size: 0.85rem;
      font-weight: 600;
      color: #00a88a;
      margin-top: 16px;
    }
    .p-success-pill::before { content: '✓'; font-weight: 800; }

    .p-benefits-content h2 { margin-bottom: 20px; }
    .p-benefits-content p { margin-bottom: 32px; }
    .p-benefits-list { list-style: none; display: flex; flex-direction: column; gap: 16px; margin-bottom: 36px; }
    .p-benefits-list li {
      display: flex; align-items: flex-start; gap: 14px;
      font-size: 0.95rem; color: var(--text-muted);
    }
    .p-benefits-list li .icon {
      width: 32px; height: 32px; flex-shrink: 0;
      background: rgba(79,53,243,0.1);
      border-radius: 8px;
      display: flex; align-items: center; justify-content: center;
      color: var(--accent); font-size: 0.9rem;
      margin-top: 1px;
    }

    /* ====== FAQ ====== */
    .p-faq { padding: 100px 0; }
    .p-faq h2 { margin-bottom: 12px; }
    .p-faq > .container > .row > div:first-child p { margin-bottom: 36px; }
    .p-accordion { display: flex; flex-direction: column; gap: 12px; }
    .p-acc-item {
      border: 1px solid var(--border);
      border-radius: var(--radius);
      overflow: hidden;
      background: #fff;
      transition: box-shadow 0.2s;
    }
    .p-acc-item.open { box-shadow: 0 8px 32px rgba(79,53,243,0.08); border-color: rgba(79,53,243,0.25); }
    .p-acc-btn {
      width: 100%;
      display: flex; align-items: center; justify-content: space-between; gap: 16px;
      padding: 20px 24px;
      background: none; border: none; cursor: pointer;
      text-align: left;
      font-family: var(--font-display); font-weight: 600; font-size: 0.95rem;
      color: var(--ink);
    }
    .p-acc-arrow {
      width: 28px; height: 28px; flex-shrink: 0;
      background: var(--surface-2);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      transition: transform 0.3s, background 0.2s;
      font-size: 0.8rem; color: var(--accent);
    }
    .p-acc-item.open .p-acc-arrow { transform: rotate(180deg); background: var(--accent); color: #fff; }
    .p-acc-body {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.35s var(--transition);
    }
    .p-acc-body-inner {
      padding: 0 24px 20px;
    }
    .p-acc-body-inner p { font-size: 0.92rem; margin: 0; }
    .p-faq-visual { display: flex; align-items: center; justify-content: center; padding-left: 32px; }
    .p-faq-visual img { width: 100%; max-width: 380px; border-radius: var(--radius-lg); }

    /* Enhanced Footer Styles */
    .p-footer {
      background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
      color: #ffffff;
      padding: 60px 0 20px;
      position: relative;
      overflow: hidden;
    }

    .p-footer::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
      pointer-events: none;
    }

    .p-footer-grid {
      display: grid;
      grid-template-columns: 1fr 280px 320px;
      gap: 40px;
      margin-bottom: 40px;
      position: relative;
      z-index: 1;
    }

    /* Logo Enhancement */
    .p-footer-logo {
      margin-bottom: 20px;
    }

    .p-logo-wrapper {
      display: inline-block;
      padding: 12px 20px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 12px;
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.1);
      transition: all 0.3s ease;
    }

    .p-logo-wrapper:hover {
      background: rgba(255, 255, 255, 0.15);
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }

    .p-logo-wrapper img {
      height: 40px;
      width: auto;
      filter: brightness(1.2) contrast(1.1);
    }

    /* Footer Description */
    .p-footer-desc {
      color: rgba(255, 255, 255, 0.8);
      line-height: 1.6;
      margin-bottom: 25px;
      font-size: 15px;
    }

    /* Social Links */
    .p-footer-social {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
    }

    .p-social-link {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 44px;
      height: 44px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 10px;
      color: #ffffff;
      text-decoration: none;
      transition: all 0.3s ease;
      border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .p-social-link:hover {
      background: #25d366;
      color: #ffffff;
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(37, 211, 102, 0.3);
    }

    .p-social-link i {
      font-size: 18px;
    }

    /* Footer Titles */
    .p-footer-title {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 18px;
      font-weight: 600;
      margin-bottom: 25px;
      color: #ffffff;
    }

    .p-footer-title i {
      color: #007bff;
      font-size: 16px;
    }

    /* Footer Links */
    .p-footer-links {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .p-footer-links li {
      margin-bottom: 12px;
    }

    .p-footer-link {
      display: flex;
      align-items: center;
      gap: 12px;
      color: rgba(255, 255, 255, 0.8);
      text-decoration: none;
      padding: 10px 15px;
      border-radius: 8px;
      transition: all 0.3s ease;
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid transparent;
    }

    .p-footer-link:hover {
      color: #ffffff;
      background: rgba(0, 123, 255, 0.2);
      border-color: rgba(0, 123, 255, 0.3);
      transform: translateX(5px);
    }

    .p-footer-link i {
      font-size: 16px;
      width: 20px;
      text-align: center;
      color: #007bff;
    }

    .p-whatsapp-btn:hover {
      background: rgba(37, 211, 102, 0.2) !important;
      border-color: rgba(37, 211, 102, 0.3) !important;
    }

    .p-whatsapp-btn i {
      color: #25d366 !important;
    }

    /* CTA Card Enhancement */
    .p-footer-cta-card {
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
      border-radius: 16px;
      padding: 25px;
      border: 1px solid rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
    }

    .p-cta-content {
      margin-bottom: 20px;
    }

    .p-cta-content h6 {
      font-size: 18px;
      font-weight: 600;
      margin-bottom: 8px;
      color: #ffffff;
    }

    .p-cta-content p {
      color: rgba(255, 255, 255, 0.8);
      font-size: 14px;
      line-height: 1.5;
      margin: 0;
    }

    .p-footer-cta-btns {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .p-cta-btn {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 15px 20px;
      border-radius: 12px;
      text-decoration: none;
      transition: all 0.3s ease;
      border: 1px solid rgba(255, 255, 255, 0.2);
      background: rgba(255, 255, 255, 0.08);
    }

    .p-cta-login {
      background: linear-gradient(135deg, rgba(0, 123, 255, 0.2) 0%, rgba(0, 123, 255, 0.1) 100%);
      border-color: rgba(0, 123, 255, 0.3);
    }

    .p-cta-register {
      background: linear-gradient(135deg, rgba(40, 167, 69, 0.2) 0%, rgba(40, 167, 69, 0.1) 100%);
      border-color: rgba(40, 167, 69, 0.3);
    }

    .p-cta-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }

    .p-cta-login:hover {
      background: linear-gradient(135deg, rgba(0, 123, 255, 0.3) 0%, rgba(0, 123, 255, 0.2) 100%);
    }

    .p-cta-register:hover {
      background: linear-gradient(135deg, rgba(40, 167, 69, 0.3) 0%, rgba(40, 167, 69, 0.2) 100%);
    }

    .p-cta-btn i {
      font-size: 20px;
      color: #ffffff;
    }

    .p-cta-text {
      display: flex;
      flex-direction: column;
      gap: 2px;
    }

    .p-cta-label {
      font-size: 12px;
      color: rgba(255, 255, 255, 0.7);
    }

    .p-cta-action {
      font-size: 16px;
      font-weight: 600;
      color: #ffffff;
    }

    /* Footer Divider */
    .p-footer-divider {
      height: 1px;
      background: linear-gradient(90deg, transparent 0%, rgba(255, 255, 255, 0.2) 50%, transparent 100%);
      margin: 40px 0 25px;
    }

    /* Footer Bottom */
    .p-footer-bottom {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 15px;
      padding-top: 20px;
      position: relative;
      z-index: 1;
    }

    .p-copyright {
      display: flex;
      align-items: center;
      gap: 8px;
      color: rgba(255, 255, 255, 0.6);
      font-size: 14px;
      margin: 0;
    }

    .p-made-in-india {
      display: flex;
      align-items: center;
      gap: 8px;
      color: rgba(255, 255, 255, 0.6);
      font-size: 14px;
      margin: 0;
    }

    .p-india-flag {
      width: 20px;
      height: auto;
      border-radius: 2px;
    }

    /* ============================================================
       RESPONSIVE — Mobile-First Optimizations
       ============================================================ */

    /* ----- 1199px: Small Desktop ----- */
    @media (max-width: 1199px) {
      .p-section { padding: 80px 0; }
    }

    /* ----- 991px: Tablet / Mobile Nav ----- */
    @media (max-width: 991px) {
      .p-navbar-links, .p-navbar-actions .btn-outline-p { display: none; }
      .p-navbar-actions .btn-primary-p { font-size: 0.82rem; padding: 10px 18px; }
      .p-hamburger { display: flex; }
      .p-navbar-inner { padding: 14px 20px; }

      .p-hero { padding: 120px 0 60px; text-align: center; }
      .p-hero .row { flex-direction: column-reverse; }
      .p-hero-image-wrap { margin: 0 auto 32px; max-width: 340px; min-height: auto; }
      .p-hero-upi { max-width: 280px; margin: 0 auto; }
      .p-hero-stats { justify-content: center; flex-wrap: wrap; gap: 12px; margin-top: 32px; }
      .p-stat-card { min-width: 120px; }
      .p-hero-cta { justify-content: center; flex-wrap: wrap; }
      .p-hero-social-proof { justify-content: center; }
      .p-hero-badge { margin: 0 auto 12px; }

      .p-features-grid { grid-template-columns: 1fr 1fr; gap: 14px; }
      .p-testimonials-grid { grid-template-columns: 1fr 1fr; gap: 14px; }
      .p-checklist { grid-template-columns: 1fr; gap: 10px; }
      .p-faq-visual { display: none; }
      .p-testimonials-stats { gap: 24px; }

      .p-footer-grid { grid-template-columns: 1fr 1fr; gap: 28px; }
      .p-footer-col:first-child { grid-column: 1 / -1; }
      .p-footer-cta-btns { flex-direction: row; }
      .p-cta-btn { flex: 1; }
    }

    /* ----- 767px: Phone Landscape ----- */
    @media (max-width: 767px) {
      h1 { font-size: clamp(1.8rem, 6vw, 2.8rem); }
      h2 { font-size: clamp(1.5rem, 5vw, 2rem); }

      .p-section { padding: 52px 0; }
      .p-hero { padding: 100px 0 48px; }
      .p-hero-stats { flex-direction: row; flex-wrap: wrap; gap: 8px; }
      .p-stat-card { min-width: 100px; flex: 1; padding: 12px 14px; }
      .p-hero-image-wrap { max-width: 280px; }

      .p-features-grid { grid-template-columns: 1fr; gap: 12px; }
      .p-testimonials-grid { grid-template-columns: 1fr; gap: 12px; }
      .p-testimonials-stats { flex-direction: column; align-items: center; gap: 16px; }
      .p-benefits .row { flex-direction: column; }

      .p-footer { padding: 36px 0 16px; }
      .p-footer-grid { grid-template-columns: 1fr; gap: 24px; }
      .p-footer-bottom { flex-direction: column; text-align: center; gap: 10px; }
      .p-footer-cta-btns { flex-direction: column; }
      .p-footer-social { justify-content: center; }
      .p-copyright, .p-made-in-india { justify-content: center; font-size: 0.8rem; }

      .btn-primary-p, .btn-outline-p { padding: 12px 22px; font-size: 0.88rem; width: 100%; justify-content: center; }
      .p-hero-cta { flex-direction: column; width: 100%; }
      .p-hero-cta .btn-primary-p,
      .p-hero-cta .btn-outline-p { width: 100%; }

      .p-scroll-top { width: 40px; height: 40px; bottom: 20px; right: 20px; font-size: 0.85rem; }
      .p-search-modal { padding-top: 80px; }
    }

    /* ----- 576px: Phone Portrait ----- */
    @media (max-width: 576px) {
      .p-section { padding: 44px 0; }
      .p-hero { padding: 88px 0 40px; }
      .p-navbar-inner { padding: 12px 16px; }
      .nav-logo img { height: 28px; }

      .p-hero-stats { flex-direction: column; align-items: stretch; gap: 8px; }
      .p-stat-card { min-width: unset; width: 100%; flex: unset; }
    }

    /* ----- 480px: Small Phones ----- */
    @media (max-width: 480px) {
      h1 { font-size: 1.6rem; }
      h2 { font-size: 1.35rem; }
      p { font-size: 0.9rem; line-height: 1.6; }

      .p-section { padding: 36px 0; }
      .p-hero { padding: 80px 0 36px; }
      .p-hero-image-wrap { max-width: 260px; }
      .p-hero-upi { max-width: 220px; }

      .p-footer-cta-card { padding: 16px; }
      .p-footer-cta-btns { flex-direction: column; }
      .p-cta-text { text-align: center; }

      .btn-primary-p, .btn-outline-p { padding: 11px 18px; font-size: 0.84rem; border-radius: 50px; }
    }

    /* ----- 360px: Very Small ----- */
    @media (max-width: 360px) {
      .p-navbar-inner { padding: 10px 12px; }
      .nav-logo img { height: 24px; }
      .p-footer { padding: 28px 0 12px; }
      h1 { font-size: 1.4rem; }
      h2 { font-size: 1.2rem; }
    }

    /* ===== SCROLL TO TOP ===== */
    .p-scroll-top {
      position: fixed;
      bottom: 28px; right: 28px;
      width: 48px; height: 48px;
      background: var(--accent);
      border-radius: 50%;
      display: flex;
      align-items: center; justify-content: center;
      color: #fff; font-size: 1rem;
      cursor: pointer;
      box-shadow: 0 4px 20px rgba(79,53,243,0.4);
      opacity: 0; transform: translateY(16px);
      transition: opacity 0.3s, transform 0.3s;
      z-index: 999;
      border: none;
    }
    .p-scroll-top.visible { opacity: 1; transform: translateY(0); }
    .p-scroll-top:hover { transform: translateY(-3px); box-shadow: 0 8px 32px rgba(79,53,243,0.5); }

    /* ===== SEARCH MODAL ===== */
    .p-search-modal {
      position: fixed; inset: 0;
      background: rgba(10,10,15,0.7); backdrop-filter: blur(8px);
      z-index: 3000;
      display: flex; align-items: flex-start; justify-content: center;
      padding-top: 120px;
      opacity: 0; visibility: hidden;
      transition: all 0.3s;
    }
    .p-search-modal.open { opacity: 1; visibility: visible; }
    .p-search-box {
      background: #fff;
      border-radius: var(--radius-lg);
      padding: 8px;
      display: flex; align-items: center; gap: 8px;
      width: min(560px, 90vw);
      box-shadow: 0 24px 80px rgba(0,0,0,0.25);
    }
    .p-search-box input {
      flex: 1;
      border: none; outline: none;
      font-family: var(--font-body);
      font-size: 1rem;
      padding: 12px 16px;
      background: transparent;
      color: var(--ink);
    }
    .p-search-close {
      background: var(--surface-2); border: none; cursor: pointer;
      width: 40px; height: 40px; border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.1rem; color: var(--text-muted);
      transition: background 0.2s;
    }
    .p-search-close:hover { background: var(--border); }

    /* ===== Reduced Motion ===== */
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
        scroll-behavior: auto !important;
      }
      .p-hero-upi { animation: none !important; }
      .p-partners-track { animation: none !important; }
    }
  </style>

<section class="p-hero">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6" data-aos="fade-up">
        <div class="p-hero-badge">
          <span class="dot"></span>
          0% Transaction Fee — Live Now
        </div>
        <h1>Accept <span class="hi">UPI Payments.</span> Pay Zero Fees</h1>
        <p style="font-size:1.1rem; margin: 20px 0 32px; max-width:480px;">Collect payments instantly with a secure UPI system that deposits directly into your bank account. Designed for speed, scalability, and seamless integration across all platforms.</p>
        <div class="p-hero-cta">
          <a href="register" class="btn-primary-p">
            Get Started Free <i class="fa-solid fa-arrow-right"></i>
          </a>
          <a href="docs" class="btn-outline-p">API Documentation</a>
        </div>
        <div class="p-hero-social-proof">
          <div class="p-hero-avatars">
            <img loading="lazy" src="myassets/images/reviewImg_1.webp" alt="User review">
            <img loading="lazy" src="myassets/images/reviewImg_2.webp" alt="User review">
            <img loading="lazy" src="myassets/images/reviewImg_3.webp" alt="User review">
          </div>
          <div class="p-hero-social-text">
            <strong>5,000+ Reviews</strong>
            <span style="color: #f59e0b;">★★★★★</span> Trusted by 93k+ users
          </div>
        </div>
      </div>
      <div class="col-lg-6 mt-5 mt-lg-0" data-aos="fade-down">
        <div class="p-hero-image-wrap">
          <figure class="p-hero-upi">
            <img loading="lazy" src="myassets/images/upi.svg" alt="UPI Payment Gateway">
          </figure>
          <div class="p-hero-stats" style="position:relative;z-index:2;">
            <div class="p-stat-card" data-aos="zoom-in" data-aos-delay="100">
              <h2><span class="number" data-final-value="93">0</span>k+</h2>
              <p>Satisfied Users</p>
            </div>
            <div class="p-stat-card" data-aos="zoom-in" data-aos-delay="200">
              <h2><span class="number" data-final-value="4.9">0</span>/5</h2>
              <p>Client Rating</p>
            </div>
            <div class="p-stat-card" data-aos="zoom-in" data-aos-delay="300">
              <h2><span class="number" data-final-value="99">0</span>%</h2>
              <p>Secure Payments</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="p-partners" id="about">
  <div class="container">
    <p class="p-partners-label">Trusted by leading payment networks</p>
  </div>
  <div class="p-partners-overflow">
    <div class="p-partners-track" id="partnersTrack">
      <img loading="lazy" src="myassets/images/icons/logo-smarthub.svg" alt="SmartHub">
      <img loading="lazy" src="myassets/images/icons/sbi.png" alt="SBI">
      <img loading="lazy" src="myassets/images/icons/Amazon_Pay_logo.svg.png" alt="Amazon Pay">
      <img loading="lazy" src="myassets/images/icons/freecharge.png" alt="Freecharge">
      <img loading="lazy" src="myassets/images/icons/phonepe.png" alt="PhonePe">
      <img loading="lazy" src="myassets/images/icons/paytm.png" alt="Paytm">
      <img loading="lazy" src="myassets/images/icons/bharatpay.png" alt="BharatPay">
      <img loading="lazy" src="myassets/images/icons/mobikwik.png" alt="Mobikwik">
      <img loading="lazy" src="myassets/images/icons/logo-smarthub.svg" alt="SmartHub">
      <img loading="lazy" src="myassets/images/icons/sbi.png" alt="SBI">
      <img loading="lazy" src="myassets/images/icons/Amazon_Pay_logo.svg.png" alt="Amazon Pay">
      <img loading="lazy" src="myassets/images/icons/freecharge.png" alt="Freecharge">
      <img loading="lazy" src="myassets/images/icons/phonepe.png" alt="PhonePe">
      <img loading="lazy" src="myassets/images/icons/paytm.png" alt="Paytm">
      <img loading="lazy" src="myassets/images/icons/bharatpay.png" alt="BharatPay">
      <img loading="lazy" src="myassets/images/icons/mobikwik.png" alt="Mobikwik">
    </div>
  </div>
</section>

<section class="p-section" id="features">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6" data-aos="fade-up">
        <div class="p-section-tag">Why Choose Us</div>
        <div class="p-features-grid">
          <div class="p-feature-card" data-aos="flip-left">
            <div class="p-feature-icon">
              <img loading="lazy" src="myassets/images/icons/investment.svg" alt="Zero fee icon">
            </div>
            <h5>0% Transaction Charge</h5>
            <p>No charges of any kind will be deducted for <?php echo $seo_brand; ?> Payments.</p>
          </div>
          <div class="p-feature-card" data-aos="flip-left" data-aos-delay="80">
            <div class="p-feature-icon">
              <img loading="lazy" src="myassets/images/icons/card.svg" alt="Fast transactions icon">
            </div>
            <h5>Fast Transactions</h5>
            <p><?php echo $seo_brand; ?> processes payments like a rocket.</p>
          </div>
          <div class="p-feature-card" data-aos="flip-left" data-aos-delay="160">
            <div class="p-feature-icon">
              <img loading="lazy" src="myassets/images/icons/person.svg" alt="Developer friendly icon">
            </div>
            <h5>Developer Friendly</h5>
            <p>Easily integrate <?php echo $seo_brand; ?> Payment API in any stack.</p>
          </div>
          <div class="p-feature-card" data-aos="flip-left" data-aos-delay="240">
            <div class="p-feature-icon">
              <img loading="lazy" src="myassets/images/icons/transaction.svg" alt="Support icon">
            </div>
            <h5>Dedicated Support</h5>
            <p><?php echo $seo_brand; ?> offers real-time WhatsApp support.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-6 p-services-right" data-aos="fade-up" data-aos-delay="100">
        <div class="p-section-tag">Your Money, Your Way</div>
        <h2>Our <span class="hi">Guarantee</span> — Instant Settlements</h2>
        <p><?php echo $seo_brand; ?> Payment API does not hold your money for even a second. It provides instant settlement so your money stays safe. Register now and experience our most advanced features.</p>
        <a href="register" class="btn-primary-p">Get Started Free <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </div>
</section>

<section class="p-steps">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6" data-aos="fade-up">
        <div class="p-section-tag">Easy Onboarding</div>
        <h2>Easy Steps For <span style="color:var(--accent-2)">Registration</span></h2>
        <p><?php echo $seo_brand; ?> is a secure, fast, and user-friendly platform that simplifies digital transactions. Whether you're a business or individual, we offer an all-in-one solution.</p>
        <ul class="p-checklist">
          <li>Instant Payment Processing</li>
          <li>High-Level Data Encryption</li>
          <li>Real-time Transaction Tracking</li>
          <li>Easy Integration for Businesses</li>
          <li>Enjoy Full Access</li>
          <li>Your Own Branding</li>
        </ul>
        <div class="p-steps-cta">
          <a href="register" class="btn-primary-p">Register Now</a>
          <a href="auth/index" class="btn-outline-p">Login</a>
        </div>
      </div>
      <div class="col-lg-6" data-aos="zoom-in-up">
        <div class="p-steps-visual">
          <img loading="lazy" src="myassets/images/card2.png" alt="App Preview" style="border-radius: 12px;">
          <div class="p-mini-stats">
            <div class="p-mini-stat">
              <h4>₹<span class="number" data-final-value="2750">0</span></h4>
              <p>Income this month</p>
            </div>
            <div class="p-mini-stat">
              <h4>₹<span class="number" data-final-value="1240">0</span></h4>
              <p>Total expenses</p>
            </div>
            <div class="p-mini-stat">
              <h4><span class="number" data-final-value="100">0</span>%</h4>
              <p>Uptime SLA</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="p-testimonials">
  <div class="container">
    <div class="p-testimonials-header" data-aos="fade-up">
      <div class="p-section-tag">Testimonials</div>
      <h2>What Our Clients Say About <span class="hi"><?php echo $seo_brand; ?></span></h2>
      <p><?php echo $seo_brand; ?> has earned the trust of thousands of businesses across India.</p>
      <div class="p-testimonials-stats">
        <div class="p-t-stat">
          <h3><span class="number" data-final-value="93">0</span>k+</h3>
          <p>Trusted Businesses</p>
        </div>
        <div class="p-t-stat">
          <h3><span class="number" data-final-value="4.9">0</span>/5</h3>
          <p>User Rating</p>
        </div>
        <div class="p-t-stat">
          <h3><span class="number" data-final-value="100">0</span>k+</h3>
          <p>Successful Integrations</p>
        </div>
      </div>
    </div>
    <div class="p-testimonials-grid">
      <div class="p-tcard" data-aos="fade-up">
        <div class="p-tcard-quote">"</div>
        <div class="p-stars">★★★★★</div>
        <p><?php echo $seo_brand; ?>'s seamless integration and real-time dashboard helped us scale our business effortlessly. Transactions are fast and secure!</p>
        <div class="p-tcard-person">
          <img loading="lazy" src="myassets/images/testimonial_1.webp" alt="Ravi Mehta">
          <div>
            <h6>Ravi Mehta</h6>
            <span>Founder, QuickKart</span>
          </div>
        </div>
      </div>
      <div class="p-tcard" data-aos="fade-up" data-aos-delay="100">
        <div class="p-tcard-quote">"</div>
        <div class="p-stars">★★★★★</div>
        <p>The developer-friendly API and excellent documentation made integration smooth. <?php echo $seo_brand; ?>'s support team is always responsive!</p>
        <div class="p-tcard-person">
          <img loading="lazy" src="myassets/images/reciever.webp" alt="Shweta Kapoor">
          <div>
            <h6>Shweta Kapoor</h6>
            <span>Developer, FinBox</span>
          </div>
        </div>
      </div>
      <div class="p-tcard" data-aos="fade-up" data-aos-delay="200">
        <div class="p-tcard-quote">"</div>
        <div class="p-stars">★★★★★</div>
        <p>With <?php echo $seo_brand; ?>, I can easily accept payments from clients. The transparent pricing and instant settlements are a big plus!</p>
        <div class="p-tcard-person">
          <img loading="lazy" src="myassets/images/testimonial_3.webp" alt="Aman Jain">
          <div>
            <h6>Aman Jain</h6>
            <span>Freelancer</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="p-benefits">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-5" data-aos="zoom-in-up">
        <div class="p-benefits-visual">
          <img loading="lazy" src="myassets/images/card2.png" alt="Mobile App">
        </div>
        <div class="p-transfer-ui" data-aos="fade-up" data-aos-delay="150">
          <div class="p-transfer-row">
            <div class="p-transfer-person">
              <img loading="lazy" src="myassets/images/sender.webp" alt="Sender">
              <div>
                <span>John Smith</span>
                <small>Sending</small>
              </div>
            </div>
            <div class="p-transfer-amount">₹ <span class="number" data-final-value="466">0</span></div>
          </div>
          <div class="p-transfer-row">
            <div class="p-transfer-person">
              <img loading="lazy" src="myassets/images/reciever.webp" alt="Receiver">
              <div>
                <span>William</span>
                <small>Receiving</small>
              </div>
            </div>
            <div class="p-transfer-amount">₹ <span class="number" data-final-value="466">0</span></div>
          </div>
          <div class="p-success-pill">Payment has been successful</div>
        </div>
      </div>
      <div class="col-lg-7 p-benefits-content" data-aos="fade-up">
        <div class="p-section-tag">Instant Access</div>
        <h2>Receive Money Right On Your <span class="hi">Fingertips</span></h2>
        <p>Experience the future of payments with instant transfers, zero charges, and complete transparency. Your money moves at the speed you need.</p>
        <ul class="p-benefits-list">
          <li>
            <span class="icon"><i class="fa-solid fa-bolt"></i></span>
            <span>Lightning fast UPI transfers with instant bank settlements — no waiting periods.</span>
          </li>
          <li>
            <span class="icon"><i class="fa-solid fa-shield-halved"></i></span>
            <span>Bank-grade 256-bit encryption on every transaction. PCI-DSS compliant infrastructure.</span>
          </li>
          <li>
            <span class="icon"><i class="fa-solid fa-chart-line"></i></span>
            <span>Real-time dashboard with complete transaction history and analytics.</span>
          </li>
          <li>
            <span class="icon"><i class="fa-solid fa-code"></i></span>
            <span>Simple REST API integration — get live in under 30 minutes with full documentation.</span>
          </li>
        </ul>
        <a href="register" class="btn-primary-p">Start Accepting Payments <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </div>
</section>

<section class="p-faq" id="faq">
  <div class="container">
    <div class="row">
      <div class="col-lg-7" data-aos="fade-up">
        <div class="p-section-tag">FAQ</div>
        <h2>Frequently Asked <span class="hi">Questions</span></h2>
        <p style="margin-bottom:36px;">Got questions about <?php echo $seo_brand; ?>? We've got clear, honest answers to everything you need to know before getting started.</p>
        <div class="p-accordion" id="pAccordion">

          <!-- Q1 -->
          <div class="p-acc-item open">
            <button class="p-acc-btn" onclick="toggleAcc(this)">
              <span style="display:flex;align-items:center;gap:10px;"><i class="fa-solid fa-circle-question" style="color:var(--accent);font-size:1rem;"></i> What is <?php echo $seo_brand; ?> and how does it work?</span>
              <span class="p-acc-arrow"><i class="fa-solid fa-chevron-down"></i></span>
            </button>
            <div class="p-acc-body" style="max-height:300px">
              <div class="p-acc-body-inner">
                <p><?php echo $seo_brand; ?> is a <strong>zero-fee UPI payment gateway API</strong> built for Indian businesses, developers, and freelancers. It lets you collect payments via UPI QR codes and UPI Collect requests — and the money lands directly in your registered bank account with <strong>0% transaction charges</strong>. Simply register, add your UPI ID, generate an API key, and start accepting payments within minutes.</p>
              </div>
            </div>
          </div>

          <!-- Q2 -->
          <div class="p-acc-item">
            <button class="p-acc-btn" onclick="toggleAcc(this)">
              <span style="display:flex;align-items:center;gap:10px;"><i class="fa-solid fa-indian-rupee-sign" style="color:var(--accent);font-size:1rem;"></i> Is <?php echo $seo_brand; ?> really free? Are there any hidden charges?</span>
              <span class="p-acc-arrow"><i class="fa-solid fa-chevron-down"></i></span>
            </button>
            <div class="p-acc-body">
              <div class="p-acc-body-inner">
                <p>Yes — <strong>absolutely free</strong>. <?php echo $seo_brand; ?> charges <strong>0% on every transaction</strong>. There are no setup fees, no monthly fees, no per-transaction fees, and no hidden charges of any kind. You keep 100% of every payment you receive. We believe payment infrastructure should be accessible to everyone.</p>
              </div>
            </div>
          </div>

          <!-- Q3 -->
          <div class="p-acc-item">
            <button class="p-acc-btn" onclick="toggleAcc(this)">
              <span style="display:flex;align-items:center;gap:10px;"><i class="fa-solid fa-shield-halved" style="color:var(--accent);font-size:1rem;"></i> Is <?php echo $seo_brand; ?> safe and secure?</span>
              <span class="p-acc-arrow"><i class="fa-solid fa-chevron-down"></i></span>
            </button>
            <div class="p-acc-body">
              <div class="p-acc-body-inner">
                <p><?php echo $seo_brand; ?> uses <strong>256-bit SSL/TLS encryption</strong> on all API communications and is <strong>PCI-DSS compliant</strong>. Your UPI credentials and bank details are never stored on our servers — payments go directly from the payer to your bank account via the NPCI UPI network. Every API request is authenticated with a unique secret key tied to your account.</p>
              </div>
            </div>
          </div>

          <!-- Q4 -->
          <div class="p-acc-item">
            <button class="p-acc-btn" onclick="toggleAcc(this)">
              <span style="display:flex;align-items:center;gap:10px;"><i class="fa-solid fa-bolt" style="color:var(--accent);font-size:1rem;"></i> How fast is the payment settlement?</span>
              <span class="p-acc-arrow"><i class="fa-solid fa-chevron-down"></i></span>
            </button>
            <div class="p-acc-body">
              <div class="p-acc-body-inner">
                <p><?php echo $seo_brand; ?> provides <strong>instant settlement</strong> — the moment a customer completes a UPI payment, the amount is credited directly to your linked bank account in real time. There is <strong>no holding period</strong>, no T+1 or T+2 delay. Your money is yours the second the transaction is confirmed by the UPI network.</p>
              </div>
            </div>
          </div>

          <!-- Q5 -->
          <div class="p-acc-item">
            <button class="p-acc-btn" onclick="toggleAcc(this)">
              <span style="display:flex;align-items:center;gap:10px;"><i class="fa-solid fa-code" style="color:var(--accent);font-size:1rem;"></i> How do I integrate <?php echo $seo_brand; ?> into my website or app?</span>
              <span class="p-acc-arrow"><i class="fa-solid fa-chevron-down"></i></span>
            </button>
            <div class="p-acc-body">
              <div class="p-acc-body-inner">
                <p>Integration is simple and takes under 30 minutes. After registering and getting your API key, you can use our <strong>REST API</strong> to create payment orders and verify payment status. We provide ready-made code samples for <strong>PHP, JavaScript, Python, and Android</strong>. A WordPress plugin and Shopify app are also available. Visit our <a href="docs" style="color:var(--accent);font-weight:600;">API Documentation</a> for full guides.</p>
              </div>
            </div>
          </div>

          <!-- Q6 -->
          <div class="p-acc-item">
            <button class="p-acc-btn" onclick="toggleAcc(this)">
              <span style="display:flex;align-items:center;gap:10px;"><i class="fa-solid fa-mobile-screen" style="color:var(--accent);font-size:1rem;"></i> Which UPI apps are supported for payments?</span>
              <span class="p-acc-arrow"><i class="fa-solid fa-chevron-down"></i></span>
            </button>
            <div class="p-acc-body">
              <div class="p-acc-body-inner">
                <p><?php echo $seo_brand; ?> supports <strong>all NPCI-registered UPI apps</strong> in India. This includes <strong>Google Pay, PhonePe, Paytm, BHIM, Amazon Pay, WhatsApp Pay, Mobikwik, FreeCharge, SBI YONO, HDFC PayZapp</strong>, and every other bank's UPI app. Any customer with a UPI-enabled bank account can pay you instantly.</p>
              </div>
            </div>
          </div>

          <!-- Q7 -->
          <div class="p-acc-item">
            <button class="p-acc-btn" onclick="toggleAcc(this)">
              <span style="display:flex;align-items:center;gap:10px;"><i class="fa-solid fa-user-plus" style="color:var(--accent);font-size:1rem;"></i> Who can register and use <?php echo $seo_brand; ?>?</span>
              <span class="p-acc-arrow"><i class="fa-solid fa-chevron-down"></i></span>
            </button>
            <div class="p-acc-body">
              <div class="p-acc-body-inner">
                <p><?php echo $seo_brand; ?> is open to <strong>individuals, freelancers, startups, and businesses</strong> across India. Whether you run an e-commerce store, a SaaS product, a mobile app, or offer freelance services — if you have a valid UPI ID linked to an Indian bank account, you can register and start accepting payments immediately. No GST registration or business documents required to get started.</p>
              </div>
            </div>
          </div>

          <!-- Q8 -->
          <div class="p-acc-item">
            <button class="p-acc-btn" onclick="toggleAcc(this)">
              <span style="display:flex;align-items:center;gap:10px;"><i class="fa-solid fa-rotate" style="color:var(--accent);font-size:1rem;"></i> What happens if a payment fails or is pending?</span>
              <span class="p-acc-arrow"><i class="fa-solid fa-chevron-down"></i></span>
            </button>
            <div class="p-acc-body">
              <div class="p-acc-body-inner">
                <p>If a payment fails, the amount is <strong>automatically refunded</strong> to the customer's bank account within 2–5 business days by the UPI network — no action needed from your side. For pending transactions, you can use our <strong>payment status API</strong> to poll the status in real time. Your dashboard also shows live transaction states: <em>Pending, Success, Failed, or Expired</em>.</p>
              </div>
            </div>
          </div>

          <!-- Q9 -->
          <div class="p-acc-item">
            <button class="p-acc-btn" onclick="toggleAcc(this)">
              <span style="display:flex;align-items:center;gap:10px;"><i class="fa-solid fa-headset" style="color:var(--accent);font-size:1rem;"></i> What kind of support does <?php echo $seo_brand; ?> offer?</span>
              <span class="p-acc-arrow"><i class="fa-solid fa-chevron-down"></i></span>
            </button>
            <div class="p-acc-body">
              <div class="p-acc-body-inner">
                <p><?php echo $seo_brand; ?> provides <strong>24/7 WhatsApp support</strong> for all registered users. Our team typically responds within minutes. We also maintain a comprehensive <a href="docs" style="color:var(--accent);font-weight:600;">developer documentation portal</a>, integration guides, and code samples. For critical issues, priority support is available for high-volume merchants.</p>
              </div>
            </div>
          </div>

          <!-- Q10 -->
          <div class="p-acc-item">
            <button class="p-acc-btn" onclick="toggleAcc(this)">
              <span style="display:flex;align-items:center;gap:10px;"><i class="fa-solid fa-chart-bar" style="color:var(--accent);font-size:1rem;"></i> Is there a transaction limit or volume cap?</span>
              <span class="p-acc-arrow"><i class="fa-solid fa-chevron-down"></i></span>
            </button>
            <div class="p-acc-body">
              <div class="p-acc-body-inner">
                <p>Individual UPI transactions are capped at <strong>₹1,00,000 per transaction</strong> as per NPCI guidelines. There is <strong>no daily or monthly volume cap</strong> imposed by <?php echo $seo_brand; ?> — you can process as many transactions as your business needs. For very high-volume use cases (above ₹10 lakh/day), please contact our team for a dedicated merchant setup.</p>
              </div>
            </div>
          </div>

          <!-- Q11 -->
          <div class="p-acc-item">
            <button class="p-acc-btn" onclick="toggleAcc(this)">
              <span style="display:flex;align-items:center;gap:10px;"><i class="fa-solid fa-qrcode" style="color:var(--accent);font-size:1rem;"></i> Can I generate a static UPI QR code for my store?</span>
              <span class="p-acc-arrow"><i class="fa-solid fa-chevron-down"></i></span>
            </button>
            <div class="p-acc-body">
              <div class="p-acc-body-inner">
                <p>Yes! <?php echo $seo_brand; ?> supports both <strong>dynamic QR codes</strong> (generated per transaction with a specific amount) and <strong>static UPI QR codes</strong> (for open-amount payments). Dynamic QR codes are ideal for e-commerce checkouts where you need to verify exact payment amounts. Static QR codes work great for physical stores, invoices, and donation pages.</p>
              </div>
            </div>
          </div>

          <!-- Q12 -->
          <div class="p-acc-item">
            <button class="p-acc-btn" onclick="toggleAcc(this)">
              <span style="display:flex;align-items:center;gap:10px;"><i class="fa-solid fa-link" style="color:var(--accent);font-size:1rem;"></i> Can I create payment links to share with customers?</span>
              <span class="p-acc-arrow"><i class="fa-solid fa-chevron-down"></i></span>
            </button>
            <div class="p-acc-body">
              <div class="p-acc-body-inner">
                <p>Absolutely. <?php echo $seo_brand; ?> lets you create <strong>shareable payment links</strong> directly from your dashboard — no coding required. Just enter the amount, add a description, and share the link via WhatsApp, email, or SMS. Customers click the link, scan the QR or pay via UPI, and you get notified instantly. Perfect for freelancers, coaches, and service businesses.</p>
              </div>
            </div>
          </div>

        </div>
      </div>
      <div class="col-lg-5 p-faq-visual" data-aos="zoom-in">
        <img loading="lazy" src="myassets/images/faqsGirl.webp" alt="FAQs">
      </div>
    </div>
  </div>
</section>

<?php
require_once __DIR__ . '/footer.php';
?>

