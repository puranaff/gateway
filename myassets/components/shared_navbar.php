<?php
/**
 * COMPONENT: shared_navbar.php
 * Reusable navbar for all public pages.
 * Usage: include 'myassets/components/shared_navbar.php';
 * Requires: $seo_brand, $seo_logo to be set before inclusion.
 */
if (!isset($seo_brand)) $seo_brand = 'UPI Gateway';
if (!isset($seo_logo)) $seo_logo = 'myassets/images/favicon.png';
$current_page = basename($_SERVER['SCRIPT_NAME']); // e.g. "about.php"
?>
<nav class="p-navbar" id="pNavbar">
  <div class="p-navbar-inner">
    <a href="./" class="nav-logo">
      <img loading="lazy" src="<?php echo htmlspecialchars($seo_logo); ?>" alt="<?php echo htmlspecialchars($seo_brand); ?> Logo">
    </a>
    <ul class="p-navbar-links">
      <li><a href="./" class="nav-link-item<?php echo ($current_page === 'index.php') ? ' active' : ''; ?>">Home</a></li>
      <li><a href="about" class="nav-link-item<?php echo ($current_page === 'about.php') ? ' active' : ''; ?>">About</a></li>
      <li><a href="pricing" class="nav-link-item<?php echo ($current_page === 'pricing.php') ? ' active' : ''; ?>">Pricing</a></li>
      <li><a href="faq" class="nav-link-item<?php echo ($current_page === 'faq.php') ? ' active' : ''; ?>">FAQ</a></li>
      <li><a href="docs" class="nav-link-item<?php echo ($current_page === 'docs.php' || $current_page === 'documentation.php') ? ' active' : ''; ?>">API Docs</a></li>
      <li><a href="blog" class="nav-link-item<?php echo ($current_page === 'blog.php') ? ' active' : ''; ?>">Blog</a></li>
      <li><a href="contact" class="nav-link-item<?php echo ($current_page === 'contact.php') ? ' active' : ''; ?>">Contact</a></li>
      <li class="p-dropdown">
        <a href="#" class="nav-link-item">Useful Links <i class="fa-solid fa-chevron-down" style="font-size:0.7rem"></i></a>
        <ul class="p-dropdown-menu">
          <li><a href="docs">API Documentation</a></li>
          <li><a href="https://ceethink.com">AI</a></li>
        </ul>
      </li>
    </ul>
    <div class="p-navbar-actions">
      <button class="p-search-toggle btn-outline-p" onclick="openSearch()" style="padding: 10px 16px; font-size:0.85rem;" aria-label="Search">
        <i class="fa-solid fa-magnifying-glass"></i> Search
      </button>
      <a href="auth/index" class="btn-primary-p">Login / Register</a>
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
      <img loading="lazy" src="<?php echo htmlspecialchars($seo_logo); ?>" alt="<?php echo htmlspecialchars($seo_brand); ?> Logo">
    </div>
    <ul class="p-aside-links">
      <li><a href="./">Home</a></li>
      <li><a href="about">About</a></li>
      <li><a href="docs">API Docs</a></li>
      <li><a href="pricing">Pricing</a></li>
      <li><a href="demo">Demo</a></li>
      <li><a href="blog">Blog</a></li>
      <li><a href="faq">FAQ</a></li>
      <li><a href="contact">Contact</a></li>
    </ul>
    <div class="p-aside-cta">
      <a href="auth/index" class="btn-primary-p" style="justify-content: center;">Login</a>
      <a href="register" class="btn-outline-p" style="justify-content: center;">Register</a>
    </div>
  </div>
</div>
