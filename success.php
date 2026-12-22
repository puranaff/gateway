<?php
/**
 * success.php — Payment Status Page (Index Design System)
 */

session_start();
require_once('pages/dbInfo.php');
require_once('auth/config.php');

$orderid   = $_GET['oid'] ?? 'N/A';
$isSuccess = false;
$orderData = null;

try {
    $sqlSelectOrders = "SELECT amount, utr FROM orders WHERE order_id = ? AND status = 'SUCCESS'";
    $stmt = $conn->prepare($sqlSelectOrders);
    $stmt->bind_param("s", $orderid);
    $stmt->execute();
    $result = $stmt->get_result();
    $orderData = $result->fetch_assoc();
    $stmt->close();
    if ($orderData) { $isSuccess = true; }
} catch (Exception $e) {
    error_log("Error: " . $e->getMessage());
}

$seo_brand = isset($site_settings['brand_name']) ? htmlspecialchars($site_settings['brand_name'], ENT_QUOTES, 'UTF-8') : 'UPI Gateway';
$amount    = $orderData['amount'] ?? '0.00';
$utr       = $orderData['utr'] ?? 'N/A';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="<?= $isSuccess ? '#10b981' : '#ef4444' ?>">
<title>Payment <?= $isSuccess ? 'Successful' : 'Status' ?> | <?= $seo_brand ?></title>
<meta name="description" content="Your payment has been <?= $isSuccess ? 'processed successfully' : 'received' ?>. View your transaction details including amount and UTR reference number on <?= $seo_brand ?>.">
<meta name="robots" content="noindex, nofollow">
<meta property="og:title" content="Payment <?= $isSuccess ? 'Successful' : 'Status' ?> | <?= $seo_brand ?>">
<meta property="og:description" content="Your payment has been <?= $isSuccess ? 'processed successfully' : 'received' ?> on <?= $seo_brand ?>.">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= $seo_brand ?>">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="Payment <?= $isSuccess ? 'Successful' : 'Status' ?> | <?= $seo_brand ?>">
<meta name="twitter:description" content="Your payment on <?= $seo_brand ?>.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
  :root {
    --accent: #4f35f3;
    --accent-2: #00d4aa;
    --ink: #0f172a;
    --surface: #ffffff;
    --surface-2: #f8fafc;
    --text-muted: #475569;
    --border: rgba(79,53,243,.14);
    --radius: 14px;
    --radius-lg: 20px;
    --font-display: 'Plus Jakarta Sans', sans-serif;
    --font-body: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: var(--font-body);
    background: var(--surface-2);
    color: var(--ink);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
  }

  .status-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    padding: 40px 32px;
    max-width: 440px;
    width: 100%;
    text-align: center;
    box-shadow: 0 8px 40px rgba(79,53,243,.08);
  }

  .status-icon {
    width: 80px; height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 24px;
    font-size: 2.2rem;
  }
  .status-icon.success { background: rgba(16,185,129,.12); color: #10b981; }
  .status-icon.failed  { background: rgba(239,68,68,.12); color: #ef4444; }

  h1 {
    font-family: var(--font-display);
    font-size: 1.6rem;
    font-weight: 800;
    margin-bottom: 8px;
  }
  .subtitle { color: var(--text-muted); font-size: 0.95rem; margin-bottom: 24px; }

  .detail-row {
    display: flex;
    justify-content: space-between;
    padding: 12px 0;
    border-bottom: 1px solid var(--border);
    font-size: 0.9rem;
  }
  .detail-label { color: var(--text-muted); }
  .detail-value { font-weight: 600; }

  .btn-group { display: flex; gap: 10px; margin-top: 28px; }
  .btn-primary-p {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 12px 20px;
    background: linear-gradient(135deg, var(--accent), #3d28d4);
    color: #fff;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.9rem;
    text-decoration: none;
    transition: all .2s;
  }
  .btn-primary-p:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(79,53,243,.25); text-decoration: none; color: #fff; }
  .btn-outline {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 12px 20px;
    background: var(--surface-2);
    color: var(--ink);
    border: 1px solid var(--border);
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.9rem;
    text-decoration: none;
    transition: all .2s;
  }
  .btn-outline:hover { border-color: var(--accent); text-decoration: none; }

  @media (max-width: 576px) {
    .status-card { padding: 32px 24px; }
    .status-icon { width: 68px; height: 68px; font-size: 2rem; }
    h1 { font-size: 1.3rem; }
    .subtitle { font-size: 0.88rem; }
  }
  @media (max-width: 480px) {
    .status-card { padding: 28px 20px; }
    .btn-group { flex-direction: column; }
    .btn-group .btn-primary-p,
    .btn-group .btn-outline { width: 100%; justify-content: center; text-align: center; }
    .status-icon { width: 60px; height: 60px; font-size: 1.7rem; }
    h1 { font-size: 1.2rem; }
    .detail-row { font-size: 0.84rem; }
  }
  @media (max-width: 360px) {
    .status-card { padding: 22px 14px; border-radius: 16px; }
    .status-icon { width: 50px; height: 50px; font-size: 1.4rem; }
    h1 { font-size: 1.05rem; }
    .subtitle { font-size: 0.82rem; }
    .detail-row { font-size: 0.78rem; flex-direction: column; gap: 2px; }
    .btn-group .btn-primary-p,
    .btn-group .btn-outline { padding: 10px 14px; font-size: 0.82rem; }
  }
</style>
</head>
<body>

<div class="status-card">
  <?php if ($isSuccess): ?>
    <div class="status-icon success"><i class="fa-solid fa-circle-check"></i></div>
    <h1>Payment Successful!</h1>
    <p class="subtitle">Your payment has been received and verified.</p>
  <?php else: ?>
    <div class="status-icon failed"><i class="fa-solid fa-circle-xmark"></i></div>
    <h1>Payment Status</h1>
    <p class="subtitle">We couldn't verify your payment. Please contact support if the amount was deducted.</p>
  <?php endif; ?>

  <div class="detail-row">
    <span class="detail-label">Order ID</span>
    <span class="detail-value"><?= htmlspecialchars($orderid) ?></span>
  </div>
  <div class="detail-row">
    <span class="detail-label">Amount</span>
    <span class="detail-value">₹<?= htmlspecialchars($amount) ?></span>
  </div>
  <?php if ($isSuccess): ?>
  <div class="detail-row">
    <span class="detail-label">UTR</span>
    <span class="detail-value"><?= htmlspecialchars($utr) ?></span>
  </div>
  <?php endif; ?>

  <div class="btn-group">
    <a href="./" class="btn-outline"><i class="fa-solid fa-house"></i> Home</a>
    <a href="contact" class="btn-primary-p">Need Help? <i class="fa-solid fa-arrow-right"></i></a>
  </div>
</div>

</body>
</html>
