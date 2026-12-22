<?php
/**
 * shared_dashboard_layout.php — Dashboard wrapper (replaces auth/header.php)
 * Uses index design system tokens.
 *
 * USAGE: Each auth page includes this AFTER its own PHP logic.
 * The page content goes between layout_top() and layout_bottom() calls.
 *
 * Preserves original session/auth logic from auth/header.php.
 */

/* ============================================================
   SESSION + AUTH (preserved from original header.php)
   ============================================================ */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($conn) && file_exists(__DIR__ . '/../../auth/config.php')) {
    include __DIR__ . '/../../auth/config.php';
}
date_default_timezone_set('Asia/Kolkata');

if (isset($_SESSION['username'])) {
    $mobile = $_SESSION['username'];
    // Security fix: prepared statement — no raw $mobile interpolation
    $stmt_u = $conn->prepare("SELECT * FROM users WHERE mobile = ? LIMIT 1");
    $stmt_u->bind_param("s", $mobile);
    $stmt_u->execute();
    $uu = $stmt_u->get_result();
    $userdata = $uu->fetch_assoc();
    $stmt_u->close();
    if ($userdata && isset($userdata['id'])) {
        $_SESSION['user_id'] = $userdata['id'];
    }

    // Generate user initials for avatar (e.g., "C Zodinsanga" → "CZ")
    $user_initials = '';
    if (!empty($userdata['name'])) {
        $words = explode(' ', trim($userdata['name']));
        $user_initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
    }

    $tdate   = date("Y-m-d");
    $uid     = (int)($userdata['id'] ?? 0);
    // Use prepared statements for order stats — prevent user_id injection
    $s1 = $conn->prepare("SELECT COUNT(`id`) as amt FROM `orders` WHERE `user_id`=? AND `status`='SUCCESS' AND DATE(`create_date`)=?");
    $s1->bind_param("is", $uid, $tdate); $s1->execute();
    $todayallpayment = $s1->get_result()->fetch_assoc(); $s1->close();

    $s2 = $conn->prepare("SELECT SUM(`amount`) as amt FROM `orders` WHERE `user_id`=? AND `status`='SUCCESS' AND DATE(`create_date`)=?");
    $s2->bind_param("is", $uid, $tdate); $s2->execute();
    $todaysuccesspayment = $s2->get_result()->fetch_assoc(); $s2->close();

    $s3 = $conn->prepare("SELECT SUM(`amount`) as amt FROM `orders` WHERE `user_id`=? AND `status`='PENDING' AND DATE(`create_date`)=?");
    $s3->bind_param("is", $uid, $tdate); $s3->execute();
    $todaypendingpayment = $s3->get_result()->fetch_assoc(); $s3->close();

    $s4 = $conn->prepare("SELECT SUM(`amount`) as amt FROM `orders` WHERE `user_id`=? AND `status`='FAILURE' AND DATE(`create_date`)=?");
    $s4->bind_param("is", $uid, $tdate); $s4->execute();
    $todayfail = $s4->get_result()->fetch_assoc(); $s4->close();

    $server = $_SERVER["SERVER_NAME"] ?? 'localhost';
} else {
    header("Location: index");
    exit;
}

/* Brand helpers */
$seo_brand  = isset($site_settings['brand_name']) ? htmlspecialchars($site_settings['brand_name'], ENT_QUOTES, 'UTF-8') : 'UPI Gateway';
$seo_logo   = isset($site_settings['logo_url']) ? $site_settings['logo_url'] : '../common/img/favicon.png';

/* Determine active page from script filename */
$current_page = basename($_SERVER['SCRIPT_NAME'], '.php');
$current_page_with_ext = basename($_SERVER['SCRIPT_NAME']);

/* Output the top half of HTML */
function layout_top($title = 'Dashboard', $extra_head = '') {
    global $seo_brand, $seo_logo, $userdata, $user_initials, $current_page;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($title) ?> | <?= $seo_brand ?></title>
<link rel="shortcut icon" href="../common/img/favicon.png" type="image/x-icon">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<?php include __DIR__ . '/shared_dashboard_head.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>if(window.history.replaceState){window.history.replaceState(null,null,window.location.href);}</script>
<?= $extra_head ?>
</head>
<body class="dash-body dark-mode">

<!-- Mobile overlay -->
<div class="dash-sidebar-overlay" id="sidebarOverlay"></div>

<!-- SIDEBAR -->
<aside class="dash-sidebar" id="dashSidebar">
  <div class="dash-sidebar-brand">
    <img src="<?= htmlspecialchars($seo_logo) ?>" alt="Logo">
    <span><?= $seo_brand ?></span>
  </div>
  <ul class="dash-nav">
    <li class="dash-nav-section">Main</li>
    <li><a href="dashboard" class="<?= $current_page==='dashboard'?'active':'' ?>"><i class="fa-solid fa-grid-2"></i><span class="nav-label">Dashboard</span></a></li>
    <li><a href="transactions" class="<?= $current_page==='transactions'?'active':'' ?>"><i class="fa-solid fa-arrows-rotate"></i><span class="nav-label">Transactions</span></a></li>

    <li class="dash-nav-section">Merchant</li>
    <li><a href="connect_merchant" class="<?= $current_page==='connect_merchant'?'active':'' ?>"><i class="fa-solid fa-plug"></i><span class="nav-label">Connect Merchant</span></a></li>
    <li><a href="create_payment_page" class="<?= $current_page==='create_payment_page'?'active':'' ?>"><i class="fa-solid fa-file-invoice"></i><span class="nav-label">Create Page</span></a></li>
    <li><a href="payment_link" class="<?= $current_page==='payment_link'?'active':'' ?>"><i class="fa-solid fa-link"></i><span class="nav-label">Payment Link</span></a></li>
    <li><a href="subscription" class="<?= $current_page==='subscription'?'active':'' ?>"><i class="fa-solid fa-crown"></i><span class="nav-label">Subscription</span></a></li>

    <li class="dash-nav-section">Developer</li>
    <li><a href="apidetails" class="<?= $current_page==='apidetails'?'active':'' ?>"><i class="fa-solid fa-code"></i><span class="nav-label">API Details</span></a></li>
    <li><a href="sample_code" class="<?= $current_page==='sample_code'?'active':'' ?>"><i class="fa-solid fa-download"></i><span class="nav-label">SDK Downloads</span></a></li>

    <?php if (($userdata['role'] ?? '') === 'Admin'): ?>
    <li class="dash-nav-section">Admin</li>
    <li><a href="sitesetting" class="<?= $current_page==='sitesetting'?'active':'' ?>"><i class="fa-solid fa-gear"></i><span class="nav-label">Site Settings</span></a></li>
    <li><a href="add_api" class="<?= $current_page==='add_api'?'active':'' ?>"><i class="fa-solid fa-key"></i><span class="nav-label">API Settings</span></a></li>
    <li><a href="manage_subscription" class="<?= $current_page==='manage_subscription'?'active':'' ?>"><i class="fa-solid fa-tags"></i><span class="nav-label">Manage Plans</span></a></li>
    <li><a href="add_merchant" class="<?= $current_page==='add_merchant'?'active':'' ?>"><i class="fa-solid fa-user-plus"></i><span class="nav-label">Add User</span></a></li>
    <li><a href="merchant_list" class="<?= $current_page==='merchant_list'?'active':'' ?>"><i class="fa-solid fa-users"></i><span class="nav-label">User List</span></a></li>
    <?php endif; ?>

    <li class="dash-nav-section">Account</li>
    <li><a href="profile" class="<?= $current_page==='profile'?'active':'' ?>"><i class="fa-solid fa-user"></i><span class="nav-label">My Profile</span></a></li>
    <li><a href="change_password" class="<?= $current_page==='change_password'?'active':'' ?>"><i class="fa-solid fa-lock"></i><span class="nav-label">Change Password</span></a></li>
    <li><a href="logout" style="color:#ef4444;"><i class="fa-solid fa-right-from-bracket"></i><span class="nav-label">Logout</span></a></li>
  </ul>
</aside>

<!-- TOP BAR -->
<header class="dash-topbar" id="dashTopbar">
  <div class="dash-topbar-left">
    <button class="dash-hamburger" id="sidebarToggle" aria-label="Toggle sidebar">
      <i class="fa-solid fa-bars"></i>
    </button>
    <div class="dash-breadcrumb">
      <a href="../">Home</a><span>/</span><span>Dashboard</span>
    </div>
  </div>
  <div class="dash-topbar-right">
    <div class="dash-user-btn" id="userMenuBtn">
      <div class="dash-user-avatar"><?= $user_initials ?></div>
      <span class="dash-user-name"><?= htmlspecialchars($userdata['name'] ?? 'User') ?></span>
      <i class="fa-solid fa-chevron-down" style="font-size:0.7rem; margin-left:4px; color:var(--text-muted);"></i>
      <ul class="dash-user-dropdown" id="userDropdown">
        <li><a href="profile"><i class="fa-solid fa-user"></i> My Profile</a></li>
        <li><a href="change_password"><i class="fa-solid fa-lock"></i> Change Password</a></li>
        <li><a href="logout" style="color:#ef4444;"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
      </ul>
    </div>
  </div>
</header>

<!-- MAIN CONTENT -->
<main class="dash-main" id="dashMain">
<?php
}

/* Output the bottom half */
function layout_bottom() {
?>
</main>

<script>
/* Sidebar toggle */
(function(){
  var sidebar = document.getElementById('dashSidebar');
  var topbar  = document.getElementById('dashTopbar');
  var main    = document.getElementById('dashMain');
  var overlay = document.getElementById('sidebarOverlay');
  var btn     = document.getElementById('sidebarToggle');
  var isCollapsed = false;

  btn.addEventListener('click', function(){
    if (window.innerWidth <= 991) {
      sidebar.classList.toggle('mobile-open');
      overlay.classList.toggle('show');
    } else {
      isCollapsed = !isCollapsed;
      sidebar.classList.toggle('collapsed', isCollapsed);
      topbar.classList.toggle('sidebar-collapsed', isCollapsed);
      main.classList.toggle('sidebar-collapsed', isCollapsed);
      localStorage.setItem('dashSidebarCollapsed', isCollapsed ? '1' : '0');
    }
  });

  overlay.addEventListener('click', function(){
    sidebar.classList.remove('mobile-open');
    overlay.classList.remove('show');
  });

  /* Restore desktop state */
  if (localStorage.getItem('dashSidebarCollapsed') === '1' && window.innerWidth > 991) {
    isCollapsed = true;
    sidebar.classList.add('collapsed');
    topbar.classList.add('sidebar-collapsed');
    main.classList.add('sidebar-collapsed');
  }

  /* User dropdown */
  var userBtn = document.getElementById('userMenuBtn');
  var dropdown = document.getElementById('userDropdown');
  if (userBtn && dropdown) {
    userBtn.addEventListener('click', function(e){
      e.stopPropagation();
      dropdown.classList.toggle('show');
      userBtn.classList.toggle('active');
    });
    document.addEventListener('click', function(){
      dropdown.classList.remove('show');
      userBtn.classList.remove('active');
    });
  }

  /* Active nav based on URL */
  var currentPath = window.location.pathname.replace(/\/$/,'').split('/').pop().replace('.php','');
  document.querySelectorAll('.dash-nav a').forEach(function(a){
    var href = a.getAttribute('href');
    if (href && href.replace('.php','') === currentPath) {
      a.classList.add('active');
    }
  });
})();
</script>
</body>
</html>
<?php
}
