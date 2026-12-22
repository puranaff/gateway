<?php
/**
 * auth/apidetails.php — API key management
 */
$page_title = 'API Details';
include "header.php";

/* Regenerate API key */
if (isset($_POST['get_api_token'])) {
    $bbbyteuserid = $_SESSION['user_id'];
    $sanitizedMobile = mysqli_real_escape_string($conn, $mobile);
    $uniqueNumber = str_pad(mt_rand(1000000000, 9999999999), 10, '0', STR_PAD_LEFT);
    $key = bin2hex(random_bytes(16));

    mysqli_query($conn, "UPDATE `users` SET user_token='$key' WHERE mobile='$sanitizedMobile'");
    mysqli_query($conn, "UPDATE `orders` SET user_token='$key' WHERE user_id=$bbbyteuserid");
    mysqli_query($conn, "UPDATE `reports` SET user_token='$key' WHERE user_id=$bbbyteuserid");
    mysqli_query($conn, "UPDATE `hdfc` SET user_token='$key' WHERE user_id=$bbbyteuserid");
    mysqli_query($conn, "UPDATE `bharatpe_tokens` SET user_token='$key' WHERE user_id='$bbbyteuserid'");
    mysqli_query($conn, "UPDATE `phonepe_tokens` SET user_token='$key' WHERE user_id='$bbbyteuserid'");
    mysqli_query($conn, "UPDATE `store_id` SET user_token='$key' WHERE user_id='$bbbyteuserid'");
    mysqli_query($conn, "UPDATE `paytm_tokens` SET user_token='$key' WHERE user_id='$bbbyteuserid'");
    mysqli_query($conn, "UPDATE `googlepay_transactions` SET user_token='$key' WHERE user_id='$bbbyteuserid'");
    mysqli_query($conn, "UPDATE `googlepay_tokens` SET user_token='$key' WHERE user_id='$bbbyteuserid'");

    echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
    echo '<script>Swal.fire({icon:"success",title:"New API Key Generated!",confirmButtonText:"Ok!",allowOutsideClick:false,allowEscapeKey:false}).then(r=>{if(r.isConfirmed)window.location.href="apidetails";});</script>';
    exit;
}

/* Update webhook */
function isValidUrl($url) { $p = parse_url($url); return isset($p['host']) && preg_match("/\.\w+$/", $p['host']); }

if (isset($_POST['update_webhook'])) {
    $bytecallbackurl = mysqli_real_escape_string($conn, $_POST['webhook_url']);
    if (!isValidUrl($bytecallbackurl)) {
        echo '<script>Swal.fire({icon:"error",title:"Invalid Webhook URL!",confirmButtonText:"Ok!"}).then(r=>{if(r.isConfirmed)window.location.href="apidetails";});</script>';
        exit;
    }
    $val = mysqli_real_escape_string($conn, $_POST['value']);
    $bbname = mysqli_real_escape_string($conn, $_POST['bbname']);
    $data = "UPDATE `users` SET callback_url='$bytecallbackurl' WHERE user_token='{$userdata['user_token']}'";
    if (mysqli_query($conn, $data)) {
        echo '<script>Swal.fire({icon:"success",title:"Webhook URL Saved!",confirmButtonText:"Ok!"}).then(r=>{if(r.isConfirmed)window.location.href="apidetails";});</script>';
    } else {
        echo '<script>Swal.fire({icon:"error",title:"Webhook Save Failed!",confirmButtonText:"Ok!"}).then(r=>{if(r.isConfirmed)window.location.href="apidetails";});</script>';
    }
    exit;
}

/* Fetch existing webhooks / gateways */
$g_result = mysqli_query($conn, "SELECT callback_url AS upiurl FROM `users` WHERE id='{$userdata['id']}' AND callback_url IS NOT NULL AND callback_url != ''");
$gateways = [];
if ($g_result) { while ($r = mysqli_fetch_assoc($g_result)) { $gateways[] = $r; } }
?>

<div class="dash-page-heading">
  <h1><i class="fa-solid fa-code"></i> API Details</h1>
  <p class="text-muted">Manage your API key, webhooks & secrets</p>
</div>

<div class="row g-4">
  <div class="col-lg-6">
    <div class="dash-card">
      <div class="dash-card-header"><h3><i class="fa-solid fa-key"></i> Your API Key</h3></div>
      <div class="dash-card-body">
        <div class="dash-form-group"><label>API Token</label>
          <div style="display:flex;gap:4px"><input type="text" class="dash-input" value="<?= htmlspecialchars($userdata['user_token']) ?>" readonly style="flex:1;font-family:monospace"><button class="btn-primary-p" onclick="navigator.clipboard.writeText('<?= htmlspecialchars($userdata['user_token']) ?>');Swal.fire({toast:true,position:'top-end',icon:'success',title:'Copied!',showConfirmButton:false,timer:1500})"><i class="fa-solid fa-copy"></i></button></div>
        </div>
        <form method="POST">
          <button type="submit" name="get_api_token" class="btn-outline-p mt-3"><i class="fa-solid fa-arrows-rotate"></i> Regenerate API Key</button>
        </form>
        <small class="text-muted">Regenerating will invalidate the old key immediately.</small>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="dash-card">
      <div class="dash-card-header"><h3><i class="fa-solid fa-webhook"></i> Webhook Configuration</h3></div>
      <div class="dash-card-body">
        <form method="POST" class="dash-form">
          <div class="dash-form-group"><label>Gateway Name</label><input type="text" name="bbname" placeholder="e.g., HDFC, Paytm" class="dash-input" required></div>
          <div class="dash-form-group"><label>Webhook / Callback URL</label><input type="url" name="webhook_url" placeholder="https://yoursite.com/callback.php" class="dash-input" required></div>
          <input type="hidden" name="value" value="ok">
          <button type="submit" name="update_webhook" class="btn-primary-p mt-2" style="width:100%"><i class="fa-solid fa-save"></i> Save Webhook</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Existing Webhooks -->
<?php if (count($gateways) > 0): ?>
<div class="dash-card mt-4">
  <div class="dash-card-header"><h3><i class="fa-solid fa-list"></i> Configured Webhooks</h3></div>
  <div class="dash-card-body">
    <div class="dash-table-wrap">
      <table class="dash-table"><thead><tr><th>#</th><th>Gateway</th><th>Webhook URL</th></tr></thead><tbody>
        <?php $gid = 1; foreach ($gateways as $g): ?>
        <tr><td><?= $gid++ ?></td><td><span class="dash-badge dash-badge-info"><?= htmlspecialchars($g['upiname'] ?? 'Webhook') ?></span></td><td style="font-family:monospace;font-size:.82rem"><?= htmlspecialchars($g['upiurl'] ?? '') ?></td></tr>
        <?php endforeach; ?>
      </tbody></table>
    </div>
  </div>
</div>
<?php endif; ?>

<?php layout_bottom(); ?>
