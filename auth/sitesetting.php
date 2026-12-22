<?php
/**
 * auth/sitesetting.php — Admin: Site settings (brand, SMTP, etc.)
 */
require_once __DIR__ . '/../myassets/components/shared_dashboard_layout.php';
require_once __DIR__ . '/csrf.php';

if ($userdata["role"] != 'Admin') { echo '<script>window.location.href="dashboard";</script>'; exit; }

/* Auto-migrate SMTP and WAPI columns */
$columns = [
    'smtp_host'                 => "VARCHAR(255) DEFAULT 'smtp.hostinger.com'",
    'smtp_port'                 => "INT DEFAULT 465",
    'smtp_username'             => "VARCHAR(255) DEFAULT ''",
    'smtp_password'             => "VARCHAR(255) DEFAULT ''",
    'smtp_encryption'           => "VARCHAR(10) DEFAULT 'ssl'",
    'smtp_sender_name'          => "VARCHAR(255) DEFAULT 'UPI Gateway'",
    'wapi_url'                  => "VARCHAR(255) DEFAULT 'https://wapi.lushai.dev/api/send-message'",
    'wapi_api_key'              => "VARCHAR(255) DEFAULT ''",
    'wapi_sender_number'        => "VARCHAR(50) DEFAULT ''",
    'admin_notification_number' => "VARCHAR(50) DEFAULT ''",
    'admin_notification_email'  => "VARCHAR(255) DEFAULT ''"
];
foreach ($columns as $col => $def) {
    $chk = mysqli_query($conn, "SHOW COLUMNS FROM site_settings LIKE '$col'");
    if (mysqli_num_rows($chk) == 0) mysqli_query($conn, "ALTER TABLE site_settings ADD COLUMN $col $def");
}

/* Fetch settings */
$query = "SELECT * FROM site_settings LIMIT 1";
$result = mysqli_query($conn, $query);
$settings = mysqli_fetch_assoc($result);

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $brand_name                 = mysqli_real_escape_string($conn, $_POST['brand_name']);
    $logo_url                   = mysqli_real_escape_string($conn, $_POST['logo_url']);
    $site_link                  = mysqli_real_escape_string($conn, $_POST['site_link']);
    $whatsapp_number            = mysqli_real_escape_string($conn, $_POST['whatsapp_number']);
    $copyright_text             = mysqli_real_escape_string($conn, $_POST['copyright_text']);
    $smtp_host                  = mysqli_real_escape_string($conn, $_POST['smtp_host']);
    $smtp_port                  = intval($_POST['smtp_port']);
    $smtp_username              = mysqli_real_escape_string($conn, $_POST['smtp_username']);
    $smtp_password              = mysqli_real_escape_string($conn, $_POST['smtp_password']);
    $smtp_encryption            = mysqli_real_escape_string($conn, $_POST['smtp_encryption']);
    $smtp_sender_name             = mysqli_real_escape_string($conn, $_POST['smtp_sender_name']);
    $wapi_url                   = mysqli_real_escape_string($conn, $_POST['wapi_url']);
    $wapi_api_key               = mysqli_real_escape_string($conn, $_POST['wapi_api_key']);
    $wapi_sender_number         = mysqli_real_escape_string($conn, $_POST['wapi_sender_number']);
    $admin_notification_number  = mysqli_real_escape_string($conn, $_POST['admin_notification_number']);
    $admin_notification_email   = mysqli_real_escape_string($conn, $_POST['admin_notification_email']);

    if ($settings) {
        $q = "UPDATE site_settings SET brand_name='$brand_name',logo_url='$logo_url',site_link='$site_link',whatsapp_number='$whatsapp_number',copyright_text='$copyright_text',smtp_host='$smtp_host',smtp_port=$smtp_port,smtp_username='$smtp_username',smtp_password='$smtp_password',smtp_encryption='$smtp_encryption',smtp_sender_name='$smtp_sender_name',wapi_url='$wapi_url',wapi_api_key='$wapi_api_key',wapi_sender_number='$wapi_sender_number',admin_notification_number='$admin_notification_number',admin_notification_email='$admin_notification_email' WHERE id={$settings['id']}";
    } else {
        $q = "INSERT INTO site_settings (brand_name,logo_url,site_link,whatsapp_number,copyright_text,smtp_host,smtp_port,smtp_username,smtp_password,smtp_encryption,smtp_sender_name,wapi_url,wapi_api_key,wapi_sender_number,admin_notification_number,admin_notification_email) VALUES ('$brand_name','$logo_url','$site_link','$whatsapp_number','$copyright_text','$smtp_host',$smtp_port,'$smtp_username','$smtp_password','$smtp_encryption','$smtp_sender_name','$wapi_url','$wapi_api_key','$wapi_sender_number','$admin_notification_number','$admin_notification_email')";
    }
    $message = mysqli_query($conn, $q) ? 'Settings saved successfully.' : 'Error: ' . mysqli_error($conn);
    header("Location: sitesetting.php?message=" . urlencode($message));
    exit;
}

if (isset($_GET['message'])) { $message = $_GET['message']; }

$page_title = 'Site Settings';
include "header.php";
?>

<div class="dash-page-heading">
  <h1><i class="fa-solid fa-gear"></i> Site Settings</h1>
</div>

<?php if ($message): ?>
<div class="dash-card" style="border-left:3px solid var(--accent-2);margin-bottom:16px"><div class="dash-card-body"><?= htmlspecialchars($message) ?></div></div>
<?php endif; ?>

<div class="dash-card">
  <div class="dash-card-body">
    <form method="post" class="dash-form">
      <?= csrf_field() ?>
      <h4 class="mb-3">General Settings</h4>
      <div class="row g-3">
        <div class="col-md-6"><div class="dash-form-group"><label>Brand Name</label><input class="dash-input" name="brand_name" value="<?= htmlspecialchars($settings['brand_name'] ?? '') ?>" required></div></div>
        <div class="col-md-6"><div class="dash-form-group"><label>Logo URL</label><input class="dash-input" name="logo_url" value="<?= htmlspecialchars($settings['logo_url'] ?? '') ?>" required></div></div>
        <div class="col-md-6"><div class="dash-form-group"><label>Site Link</label><input class="dash-input" type="url" name="site_link" value="<?= htmlspecialchars($settings['site_link'] ?? '') ?>" required></div></div>
        <div class="col-md-6"><div class="dash-form-group"><label>Public WhatsApp Support Number</label><input class="dash-input" name="whatsapp_number" value="<?= htmlspecialchars($settings['whatsapp_number'] ?? '') ?>" placeholder="e.g. 919876543210"></div></div>
        <div class="col-12"><div class="dash-form-group"><label>Copyright Text</label><input class="dash-input" name="copyright_text" value="<?= htmlspecialchars($settings['copyright_text'] ?? '') ?>"></div></div>
      </div>

      <hr class="my-4">
      <h4 class="mb-3"><i class="fa-brands fa-whatsapp text-success me-1"></i> WAPI WhatsApp Gateway Settings (wapi.lushai.dev)</h4>
      <div class="row g-3">
        <div class="col-md-6">
          <div class="dash-form-group">
            <label>WAPI Endpoint URL</label>
            <input class="dash-input" name="wapi_url" value="<?= htmlspecialchars($settings['wapi_url'] ?? 'https://wapi.lushai.dev/api/send-message') ?>" placeholder="https://wapi.lushai.dev/api/send-message">
          </div>
        </div>
        <div class="col-md-6">
          <div class="dash-form-group">
            <label>WAPI API Key (Bearer Token)</label>
            <input class="dash-input" type="password" name="wapi_api_key" value="<?= htmlspecialchars($settings['wapi_api_key'] ?? '') ?>" placeholder="Enter your WAPI API Key">
          </div>
        </div>
        <div class="col-md-6">
          <div class="dash-form-group">
            <label>Sender / Linked Device Number (Device ID)</label>
            <input class="dash-input" name="wapi_sender_number" value="<?= htmlspecialchars($settings['wapi_sender_number'] ?? '') ?>" placeholder="e.g. 919876543210">
            <small class="text-muted">Connected WhatsApp device number set by Admin as sender</small>
          </div>
        </div>
        <div class="col-md-6">
          <div class="dash-form-group">
            <label>Admin Notification Phone Number</label>
            <input class="dash-input" name="admin_notification_number" value="<?= htmlspecialchars($settings['admin_notification_number'] ?? '') ?>" placeholder="e.g. 919876543210">
            <small class="text-muted">Admin number to receive alerts & notification messages</small>
          </div>
        </div>
      </div>

      <hr class="my-4">
      <h4 class="mb-3"><i class="fa-solid fa-envelope text-primary me-1"></i> SMTP Email Configuration & Admin Alert Email</h4>
      <div class="row g-3">
        <div class="col-md-6">
          <div class="dash-form-group">
            <label>Admin Notification Receive Email</label>
            <input class="dash-input" type="email" name="admin_notification_email" value="<?= htmlspecialchars($settings['admin_notification_email'] ?? '') ?>" placeholder="admin@yoursite.com">
            <small class="text-muted">Email address to receive system alerts (contact msgs, signups, plan upgrades)</small>
          </div>
        </div>
        <div class="col-md-6"><div class="dash-form-group"><label>Sender Name</label><input class="dash-input" name="smtp_sender_name" value="<?= htmlspecialchars($settings['smtp_sender_name'] ?? 'UPI Gateway') ?>"></div></div>
        <div class="col-md-6"><div class="dash-form-group"><label>SMTP Host</label><input class="dash-input" name="smtp_host" value="<?= htmlspecialchars($settings['smtp_host'] ?? 'smtp.hostinger.com') ?>"></div></div>
        <div class="col-md-6"><div class="dash-form-group"><label>SMTP Port</label><input class="dash-input" type="number" name="smtp_port" value="<?= htmlspecialchars($settings['smtp_port'] ?? '465') ?>"><small>465 (SSL), 587 (TLS)</small></div></div>
        <div class="col-md-6"><div class="dash-form-group"><label>SMTP Username</label><input class="dash-input" name="smtp_username" value="<?= htmlspecialchars($settings['smtp_username'] ?? '') ?>"></div></div>
        <div class="col-md-6"><div class="dash-form-group"><label>SMTP Password</label><input class="dash-input" type="password" name="smtp_password" value="<?= htmlspecialchars($settings['smtp_password'] ?? '') ?>"></div></div>
        <div class="col-md-6"><div class="dash-form-group"><label>Encryption</label><select class="dash-input" name="smtp_encryption"><option value="ssl" <?= (($settings['smtp_encryption']??'')=='ssl')?'selected':'' ?>>SSL</option><option value="tls" <?= (($settings['smtp_encryption']??'')=='tls')?'selected':'' ?>>TLS</option><option value="none" <?= (($settings['smtp_encryption']??'')=='none')?'selected':'' ?>>None</option></select></div></div>
      </div>
      <button type="submit" class="btn-primary-p mt-4" style="width:100%"><i class="fa-solid fa-save"></i> Save All Settings</button>
    </form>
  </div>
</div>

<?php layout_bottom(); ?>
