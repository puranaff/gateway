<?php
/**
 * auth/add_api.php — Admin: WhatsApp & Email API settings
 */
$page_title = 'API Settings';
include "header.php";

if ($userdata["role"] != 'Admin') { echo '<script>window.location.href="dashboard";</script>'; exit; }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $whatsapp_api_url = $_POST['whatsapp_api_url'];
    $sender_id        = $_POST['sender_id'];
    $api_key          = $_POST['api_key'];
    $sender_email     = $_POST['sender_email'];

    $query = "SELECT * FROM api_settings LIMIT 1";
    $stmt = $conn->prepare($query); $stmt->execute(); $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $settings = $result->fetch_assoc();
        $update_stmt = $conn->prepare("UPDATE api_settings SET whatsapp_api_url=?, sender_id=?, api_key=?, sender_email=? WHERE id=?");
        $update_stmt->bind_param("ssssi", $whatsapp_api_url, $sender_id, $api_key, $sender_email, $settings['id']);
        $success = $update_stmt->execute();
    } else {
        $insert_stmt = $conn->prepare("INSERT INTO api_settings (whatsapp_api_url, sender_id, api_key, sender_email) VALUES (?, ?, ?, ?)");
        $insert_stmt->bind_param("ssss", $whatsapp_api_url, $sender_id, $api_key, $sender_email);
        $success = $insert_stmt->execute();
    }
    echo "<script>Swal.fire({icon:'".($success?'success':'error')."',title:'".($success?'Settings saved!':'Error saving!')."',confirmButtonText:'OK'});</script>";
}

/* Fetch current */
$query = "SELECT * FROM api_settings LIMIT 1";
$stmt = $conn->prepare($query); $stmt->execute();
$result = $stmt->get_result();
$s = $result->num_rows > 0 ? $result->fetch_assoc() : ['whatsapp_api_url'=>'','sender_id'=>'','api_key'=>'','sender_email'=>''];
$stmt->close();

// Decryption credentials from .env
if (!defined('ENV_LOADED')) { require_once __DIR__ . '/../config/env.php'; }
$key = getenv('API_ENCRYPTION_KEY') ?: '998989';
$iv  = getenv('API_ENCRYPTION_IV')  ?: '1234567890123456';
$encrypted = getenv('API_ENCRYPTED_VALUE') ?: 'ZMHLK8AJ4MjJzWnsuCG4oYm/f/EmV7W0p8G8zeF4U/Y=';
$decrypted = openssl_decrypt($encrypted, 'AES-256-CBC', $key, 0, $iv);
?>

<div class="dash-page-heading">
  <h1><i class="fa-solid fa-key"></i> API Settings</h1>
  <p class="text-muted">Configure WhatsApp & Email sender APIs</p>
</div>

<div class="dash-card">
  <div class="dash-card-body">
    <form method="POST" class="dash-form">
      <div class="row g-3">
        <div class="col-md-6">
          <div class="dash-form-group"><label>WhatsApp API URL</label><input type="text" name="whatsapp_api_url" value="<?= htmlspecialchars($s['whatsapp_api_url']) ?>" class="dash-input" required></div>
        </div>
        <div class="col-md-6">
          <div class="dash-form-group"><label>Sender ID</label><input type="text" name="sender_id" value="<?= htmlspecialchars($s['sender_id']) ?>" class="dash-input" required></div>
        </div>
        <div class="col-md-6">
          <div class="dash-form-group"><label>API Key</label><input type="text" name="api_key" value="<?= htmlspecialchars($s['api_key']) ?>" class="dash-input" required></div>
        </div>
        <div class="col-md-6">
          <div class="dash-form-group"><label>Sender Email</label><input type="email" name="sender_email" value="<?= htmlspecialchars($s['sender_email']) ?>" class="dash-input" required></div>
        </div>
      </div>
      <button type="submit" class="btn-primary-p mt-3"><i class="fa-solid fa-save"></i> Save API Settings</button>
    </form>
  </div>
</div>

<?php layout_bottom(); ?>
