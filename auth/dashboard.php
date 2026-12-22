<?php
/**
 * auth/dashboard.php — Merchant Dashboard
 * Stats cards + account status overview
 */
$page_title = 'Dashboard';
include "header.php";

/* PHP logic preserved from original — Security: prepared statement */
$stmt_rpt = $conn->prepare("SELECT COUNT(*) AS count FROM reports WHERE mobile = ?");
$stmt_rpt->bind_param("s", $mobile);
$stmt_rpt->execute();
$res_rpt  = $stmt_rpt->get_result();
$stmt_rpt->close();
if ($res_rpt === false) { $rowCount = 0; }
else { $row = $res_rpt->fetch_assoc(); $rowCount = $row['count']; }

$expiryDate = $userdata['expiry'];
$today = date('Y-m-d');
$status = (strtotime($expiryDate) >= strtotime($today)) ? "Active" : "Expired";
?>

<div class="dash-page-heading">
  <div class="dash-header-card">
    <div class="dash-header-left">
      <img src="<?= htmlspecialchars($site_settings['logo_url'] ?? '../common/img/favicon.png') ?>" alt="Logo" class="dash-header-logo">
      <div>
        <h1>Welcome, <span class="hi"><?= htmlspecialchars($userdata['company']) ?></span></h1>
        <div class="dash-header-meta">
          <span><?= date('Y-m-d') ?></span>
          <span class="sep">•</span>
          <span>Plan Expiry: <strong><?= htmlspecialchars($userdata['expiry']) ?></strong></span>
          <span class="dash-badge <?= strtolower($status) === 'active' ? 'dash-badge-success' : 'dash-badge-danger' ?>"><?= $status ?></span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Stats Grid -->
<div class="dash-stats-grid">
  <div class="dash-stat-card" style="--stat-color: #10b981">
    <div class="dash-stat-icon"><i class="fa-solid fa-arrow-right-arrow-left"></i></div>
    <div class="dash-stat-body">
      <div class="dash-stat-label">Received Today</div>
      <div class="dash-stat-value">₹<?= number_format($todaysuccesspayment["amt"] ?? 0, 2) ?></div>
    </div>
  </div>
  <div class="dash-stat-card" style="--stat-color: #6366f1">
    <div class="dash-stat-icon"><i class="fa-solid fa-check-to-slot"></i></div>
    <div class="dash-stat-body">
      <div class="dash-stat-label">Success Today (Count)</div>
      <div class="dash-stat-value"><?= number_format($todayallpayment["amt"] ?? 0) ?></div>
    </div>
  </div>
  <div class="dash-stat-card" style="--stat-color: #ec4899">
    <div class="dash-stat-icon"><i class="fa-solid fa-clock"></i></div>
    <div class="dash-stat-body">
      <div class="dash-stat-label">Pending Today</div>
      <div class="dash-stat-value">₹<?= number_format($todaypendingpayment["amt"] ?? 0, 2) ?></div>
    </div>
  </div>
  <div class="dash-stat-card" style="--stat-color: #ef4444">
    <div class="dash-stat-icon"><i class="fa-solid fa-circle-exclamation"></i></div>
    <div class="dash-stat-body">
      <div class="dash-stat-label">Failed Today</div>
      <div class="dash-stat-value">₹<?= number_format($todayfail["amt"] ?? 0, 2) ?></div>
    </div>
  </div>
  <div class="dash-stat-card" style="--stat-color: #f59e0b">
    <div class="dash-stat-icon"><i class="fa-solid fa-calendar-check"></i></div>
    <div class="dash-stat-body">
      <div class="dash-stat-label">Plan Expiry</div>
      <div class="dash-stat-value"><?= htmlspecialchars($userdata['expiry']) ?></div>
    </div>
  </div>
  <div class="dash-stat-card" style="--stat-color: #8b5cf6">
    <div class="dash-stat-icon"><i class="fa-solid fa-hourglass-half"></i></div>
    <div class="dash-stat-body">
      <div class="dash-stat-label">Reported Txns</div>
      <div class="dash-stat-value"><?= $rowCount ?></div>
    </div>
  </div>
  <div class="dash-stat-card" style="--stat-color: #06b6d4">
    <div class="dash-stat-icon"><i class="fa-solid fa-shield-check"></i></div>
    <div class="dash-stat-body">
      <div class="dash-stat-label">Account Status</div>
      <div class="dash-stat-value"><?= $status ?></div>
    </div>
  </div>
  <div class="dash-stat-card" style="--stat-color: #4f35f3">
    <div class="dash-stat-icon"><i class="fa-solid fa-building-columns"></i></div>
    <div class="dash-stat-body">
      <div class="dash-stat-label">Today Settlement</div>
      <div class="dash-stat-value">₹<?= number_format($todaysuccesspayment["amt"] ?? 0, 2) ?></div>
    </div>
  </div>
</div>

<!-- API Info Banner -->
<div class="dash-card" style="margin-top: 8px;">
  <div class="dash-card-body" style="display:flex;align-items:center;gap:16px;background:var(--accent);color:#fff;border-radius:var(--radius);">
    <i class="fa-solid fa-cloud" style="font-size:1.8rem;opacity:0.55"></i>
    <div>
      <h3 style="margin:0;font-family:var(--font-display);font-size:1.2rem;font-weight:700"><?= htmlspecialchars($seo_brand) ?> API</h3>
      <p style="margin:0;opacity:0.8;font-size:.85rem">All UPI payment methods integrated — HDFC, PhonePe, Paytm, GooglePay, BharatPe & more</p>
    </div>
  </div>
</div>

<?php layout_bottom(); ?>
