<?php
// Production: disable error display (errors logged server-side only)
if (!defined('ERROR_REPORTING_SET')) {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
    define('ERROR_REPORTING_SET', true);
}

// Configuration file paths
$dbInfoFile = __DIR__ . '/pages/dbInfo.php';
$configFile = __DIR__ . '/auth/config.php';

// Check if setup is needed
if (!file_exists($dbInfoFile) || !file_exists($configFile)) {
    if (basename($_SERVER['SCRIPT_NAME'] ?? '') !== 'install.php') {
        header('Location: install.php');
        exit;
    }
}

if (file_exists($dbInfoFile)) {
    include_once __DIR__ . '/pages/dbInfo.php';
}

if (function_exists('connect_database')) {
    if (!isset($con) || !$con) {
        $con = connect_database();
    }
    if (!isset($conn) || !$conn) {
        $conn = $con;
    }
}

if (file_exists(__DIR__ . '/auth/function.php')) {
    include_once __DIR__ . '/auth/function.php';
}

// ===== 1. FETCH SITE SETTINGS =====
if (!isset($site_settings) || empty($site_settings)) {
    $site_settings = [];
    if (isset($con) && $con) {
        $query = "SELECT * FROM site_settings LIMIT 1";
        $result = mysqli_query($con, $query);
        if ($result && mysqli_num_rows($result) > 0) {
            $site_settings = mysqli_fetch_assoc($result);
        }
    }
    if (empty($site_settings)) {
        $site_settings = [
            'brand_name' => 'ProPay UPI',
            'logo_url' => 'myassets/images/favicon.png',
            'whatsapp_number' => ''
        ];
    }
}

// ===== 2. FETCH API SETTINGS =====
if (!isset($api_settings) || empty($api_settings)) {
    $api_settings = [];
    if (isset($con) && $con) {
        $api_query = "SELECT * FROM api_settings LIMIT 1";
        $api_result = mysqli_query($con, $api_query);
        if ($api_result && mysqli_num_rows($api_result) > 0) {
            $api_settings = mysqli_fetch_assoc($api_result);
        }
    }
    if (empty($api_settings)) {
        $api_settings = [
            'api_key' => 'default_key',
            'secret_key' => 'default_secret'
        ];
    }
}

// ===== 3. SEO HELPER VARIABLES =====
$seo_brand    = isset($site_settings['brand_name']) ? htmlspecialchars($site_settings['brand_name'], ENT_QUOTES, 'UTF-8') : 'UPI Gateway';
$seo_logo     = isset($site_settings['logo_url']) ? $site_settings['logo_url'] : 'myassets/images/favicon.png';
$seo_whatsapp = isset($site_settings['whatsapp_number']) ? htmlspecialchars($site_settings['whatsapp_number'], ENT_QUOTES, 'UTF-8') : '';

// Calculate relative path to project root for assets and links
$project_root = str_replace('\\', '/', realpath(__DIR__));
$script_dir = str_replace('\\', '/', realpath(dirname($_SERVER['SCRIPT_FILENAME'] ?? __FILE__)));
$rel_path = '';
if ($script_dir && strpos($script_dir, $project_root) === 0) {
    $sub = trim(substr($script_dir, strlen($project_root)), '/\\');
    if ($sub !== '') {
        $depth = count(array_filter(explode('/', str_replace('\\', '/', $sub))));
        $rel_path = str_repeat('../', $depth);
    }
}
$seo_logo_src = (preg_match('~^(https?://|/)~i', $seo_logo)) ? $seo_logo : $rel_path . $seo_logo;

$seo_protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$seo_host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
$seo_base_url = $seo_protocol . $seo_host;
$seo_current_url = $seo_base_url . strtok($_SERVER['REQUEST_URI'] ?? '', '?');

// Allow page specific overrides
$page_title_val       = $page_title ?? $seo_title ?? ($seo_brand . ' - Free UPI Gateway | Fast & Safe UPI Payment API');
$page_description_val = $page_description ?? $seo_description ?? ('Accept UPI payments at 0% transaction fee with ' . $seo_brand . '. Fast, secure payment gateway API with instant bank settlement. Easy integration for WordPress, Android apps & websites.');
$page_keywords_val    = $page_keywords ?? $seo_keywords ?? ('Upigateway, UPI payment gateway, 0% fee payment gateway, UPI API India, payment gateway integration, instant settlement UPI, ' . strtolower($seo_brand));

// Googlebot/Crawler-safe Check for DevTool Blocker Script
if (!isset($is_crawler)) {
    $is_crawler = false;
    if (isset($_SERVER['HTTP_USER_AGENT'])) {
        $userAgent = strtolower($_SERVER['HTTP_USER_AGENT']);
        if (strpos($userAgent, 'googlebot') !== false || strpos($userAgent, 'bingbot') !== false || strpos($userAgent, 'lighthouse') !== false) {
            $is_crawler = true;
        }
    }
}

// Detect current active page for navigation highlight
$current_script = basename($_SERVER['SCRIPT_NAME'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5">

  <title><?php echo $page_title_val; ?></title>
  <meta name="title" content="<?php echo $page_title_val; ?>">
  <meta name="description" content="<?php echo $page_description_val; ?>">
  <meta name="keywords" content="<?php echo $page_keywords_val; ?>">
  <meta name="author" content="<?php echo $seo_brand; ?>">
  <meta name="publisher" content="<?php echo $seo_brand; ?>">
  <meta name="copyright" content="© <?php echo date('Y'); ?> <?php echo $seo_brand; ?>. All rights reserved.">
  <meta name="application-name" content="<?php echo $seo_brand; ?>">

  <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
  <meta name="googlebot" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
  <meta name="bingbot" content="index, follow">
  <meta name="revisit-after" content="3 days">
  <meta name="rating" content="general">
  <meta name="distribution" content="global">
  <meta name="language" content="English">
  <meta name="HandheldFriendly" content="True">
  <meta name="MobileOptimized" content="320">
  <meta name="referrer" content="no-referrer-when-downgrade">

  <meta name="geo.region" content="IN">
  <meta name="geo.country" content="India">
  <meta name="geo.placename" content="India">
  <meta name="ICBM" content="20.5937, 78.9629">

  <link rel="canonical" href="<?php echo $seo_current_url; ?>">
  <link rel="alternate" hreflang="en-in" href="<?php echo $seo_current_url; ?>">
  <link rel="alternate" hreflang="x-default" href="<?php echo $seo_current_url; ?>">

  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?php echo $seo_brand; ?>">
  <meta property="og:url" content="<?php echo $seo_current_url; ?>">
  <meta property="og:title" content="<?php echo $page_title_val; ?>">
  <meta property="og:description" content="<?php echo $page_description_val; ?>">
  <meta property="og:image" content="<?php echo $seo_base_url . '/' . ltrim($seo_logo, '/'); ?>">
  <meta property="og:image:secure_url" content="<?php echo $seo_base_url . '/' . ltrim($seo_logo, '/'); ?>">
  <meta property="og:image:type" content="image/png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="<?php echo $seo_brand; ?> - 0% Fee UPI Payment Gateway">
  <meta property="og:locale" content="en_IN">
  <meta property="og:locale:alternate" content="en_US">

  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:site" content="@<?php echo strtolower(preg_replace('/\s+/', '', $seo_brand)); ?>">
  <meta name="twitter:creator" content="@<?php echo strtolower(preg_replace('/\s+/', '', $seo_brand)); ?>">
  <meta name="twitter:url" content="<?php echo $seo_current_url; ?>">
  <meta name="twitter:title" content="<?php echo $page_title_val; ?>">
  <meta name="twitter:description" content="<?php echo $page_description_val; ?>">
  <meta name="twitter:image" content="<?php echo $seo_base_url . '/' . ltrim($seo_logo, '/'); ?>">
  <meta name="twitter:image:alt" content="<?php echo $seo_brand; ?> UPI Payment Gateway">

  <meta name="theme-color" content="#4f35f3">
  <meta name="msapplication-TileColor" content="#4f35f3">
  <meta name="msapplication-navbutton-color" content="#4f35f3">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <meta name="apple-mobile-web-app-title" content="<?php echo $seo_brand; ?>">
  <meta name="format-detection" content="telephone=no">

  <link rel="shortcut icon" href="<?php echo htmlspecialchars($seo_logo_src); ?>" type="image/x-icon">
  <link rel="icon" type="image/png" sizes="32x32" href="<?php echo htmlspecialchars($seo_logo_src); ?>">
  <link rel="icon" type="image/png" sizes="16x16" href="<?php echo htmlspecialchars($seo_logo_src); ?>">
  <link rel="apple-touch-icon" sizes="180x180" href="<?php echo htmlspecialchars($seo_logo_src); ?>">
  <link rel="mask-icon" href="<?php echo htmlspecialchars($seo_logo_src); ?>" color="#4f35f3">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="dns-prefetch" href="https://fonts.googleapis.com">
  <link rel="dns-prefetch" href="https://fonts.gstatic.com">
  <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
  <link rel="dns-prefetch" href="https://upload.wikimedia.org">

  <link rel="stylesheet" href="<?php echo $rel_path; ?>myassets/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $rel_path; ?>myassets/css/font-awesome.min.css">
  <link rel="stylesheet" href="<?php echo $rel_path; ?>myassets/css/slick.min.css">
  <link rel="stylesheet" href="<?php echo $rel_path; ?>myassets/css/aos.css">
  <link rel="stylesheet" href="<?php echo $rel_path; ?>myassets/css/main.css">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <?php if (isset($extra_head)) echo $extra_head; ?>
</head>
<body>

<nav class="p-navbar" id="pNavbar">
  <div class="p-navbar-inner">
    <a href="<?php echo $rel_path; ?>./" class="nav-logo">
      <img loading="lazy" src="<?php echo htmlspecialchars($seo_logo_src); ?>" alt="<?php echo htmlspecialchars($seo_brand); ?> Logo">
    </a>
    <ul class="p-navbar-links">
      <li><a href="<?php echo $rel_path; ?>./" class="nav-link-item<?php echo ($current_script === 'index.php' || $current_script === '') ? ' active' : ''; ?>">Home</a></li>
      <li><a href="<?php echo $rel_path; ?>about" class="nav-link-item<?php echo ($current_script === 'about.php') ? ' active' : ''; ?>">About</a></li>
      <li><a href="<?php echo $rel_path; ?>pricing" class="nav-link-item<?php echo ($current_script === 'pricing.php') ? ' active' : ''; ?>">Pricing</a></li>
      <li><a href="<?php echo $rel_path; ?>faq" class="nav-link-item<?php echo ($current_script === 'faq.php') ? ' active' : ''; ?>">FAQ</a></li>
      <li><a href="<?php echo $rel_path; ?>docs" class="nav-link-item<?php echo ($current_script === 'docs.php' || $current_script === 'documentation.php') ? ' active' : ''; ?>">API Docs</a></li>
      <li><a href="<?php echo $rel_path; ?>blog" class="nav-link-item<?php echo ($current_script === 'blog.php') ? ' active' : ''; ?>">Blog</a></li>
      <li><a href="<?php echo $rel_path; ?>contact" class="nav-link-item<?php echo ($current_script === 'contact.php') ? ' active' : ''; ?>">Contact</a></li>
      <li class="p-dropdown">
        <a href="#" class="nav-link-item">Useful Links <i class="fa-solid fa-chevron-down" style="font-size:0.7rem"></i></a>
        <ul class="p-dropdown-menu">
          <li><a href="<?php echo $rel_path; ?>docs">API Documentation</a></li>
          <li><a href="https://ceethink.com">AI</a></li>
        </ul>
      </li>
    </ul>
    <div class="p-navbar-actions">
      <button class="p-search-toggle btn-outline-p" onclick="openSearch()" style="padding: 10px 16px; font-size:0.85rem;" aria-label="Search">
        <i class="fa-solid fa-magnifying-glass"></i> Search
      </button>
      <a href="<?php echo $rel_path; ?>auth/index" class="btn-primary-p">Login / Register</a>
      <button class="p-hamburger" onclick="openAside()" aria-label="Menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</nav>

<div class="p-search-modal" id="searchModal" onclick="closeSearch(event)">
  <div class="p-search-box" onclick="event.stopPropagation()">
    <input type="text" placeholder="Search anything..." id="searchInput">
    <button class="p-search-close" onclick="closeSearch()" aria-label="Close search">&times;</button>
  </div>
</div>

<div class="p-aside" id="pAside">
  <div class="p-aside-backdrop" onclick="closeAside()"></div>
  <div class="p-aside-panel">
    <button class="p-aside-close" onclick="closeAside()" aria-label="Close menu">&times;</button>
    <div class="p-aside-logo">
      <img loading="lazy" src="<?php echo htmlspecialchars($seo_logo_src); ?>" alt="<?php echo htmlspecialchars($seo_brand); ?> Logo">
    </div>
    <ul class="p-aside-links">
      <li><a href="<?php echo $rel_path; ?>./">Home</a></li>
      <li><a href="<?php echo $rel_path; ?>about">About</a></li>
      <li><a href="<?php echo $rel_path; ?>docs">API Docs</a></li>
      <li><a href="<?php echo $rel_path; ?>pricing">Pricing</a></li>
      <li><a href="<?php echo $rel_path; ?>demo">Demo</a></li>
      <li><a href="<?php echo $rel_path; ?>blog">Blog</a></li>
      <li><a href="<?php echo $rel_path; ?>faq">FAQ</a></li>
      <li><a href="<?php echo $rel_path; ?>contact">Contact</a></li>
    </ul>
    <div class="p-aside-cta">
      <a href="<?php echo $rel_path; ?>auth/index" class="btn-primary-p" style="justify-content: center;">Login</a>
      <a href="<?php echo $rel_path; ?>register" class="btn-outline-p" style="justify-content: center;">Register</a>
    </div>
  </div>
</div>
