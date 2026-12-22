<?php
/**
 * auth/send_hdfcotp.php — HDFC OTP Verification Page
 */
require_once __DIR__ . '/../myassets/components/shared_dashboard_layout.php';

$page_title = 'HDFC Vyapar Verification';

function curlGet2($url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url); 
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
    $response = curl_exec($ch);
    curl_close($ch);
    return $response;
}

$mobile_no = $_POST['hdfc_mobile'] ?? $_GET['hdfc_mobile'] ?? '';
$mobile_no = filter_var($mobile_no, FILTER_VALIDATE_INT);

$error_msg = '';
$otp_sent = false;
$sessionId = '';
$deviceid = '';

if (!empty($mobile_no)) {
    if (isset($userdata['hdfc_connected']) && $userdata['hdfc_connected'] === "Yes") {
        $error_msg = "HDFC Merchant account is already connected!";
    } else {
        $server = $_SERVER["SERVER_NAME"] ?? 'localhost';
        $url = 'https://' . $server . '/HDFCSoft/login.php?no=' . $mobile_no;
        $response = curlGet2($url);
        $json = is_string($response) ? json_decode($response, true) : null;
        $status      = is_array($json) && isset($json["status"]) ? $json["status"] : '';
        $respMessage = is_array($json) && isset($json["respMessage"]) ? $json["respMessage"] : 'Failed to connect to HDFC server.';
        $sessionId   = is_array($json) && isset($json["sessionId"]) ? $json["sessionId"] : '';
        $deviceid    = is_array($json) && isset($json["deviceid"]) ? $json["deviceid"] : '';

        if ($status === 'Success') {
            $otp_sent = true;
        } else {
            $error_msg = $respMessage;
        }
    }
} else {
    $error_msg = "No mobile number provided. Please select a merchant from Connect Merchant settings.";
}

include "header.php";
?>

<div class="dash-page-heading mb-4">
  <h1><i class="fa-building-columns fa-solid" style="color:#1d4ed8"></i> HDFC Vyapar Verification</h1>
  <p class="text-muted">Verify OTP sent to your registered HDFC Vyapar mobile number</p>
</div>

<?php if ($otp_sent): ?>
<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="dash-card">
      <div class="dash-card-header" style="border-left: 4px solid #1d4ed8">
        <h3><i class="fa-solid fa-key text-primary me-2"></i> Enter HDFC Verification Details</h3>
      </div>
      <div class="dash-card-body">
        <div class="alert alert-success mb-4" style="border-radius:10px">
          <i class="fa-solid fa-circle-check me-2"></i> OTP has been sent successfully to <strong><?= htmlspecialchars($mobile_no) ?></strong>.
        </div>

        <form method="POST" action="hdfc_verify" class="dash-form">
          <input type="hidden" name="number" value="<?= htmlspecialchars($mobile_no) ?>">
          <input type="hidden" name="UPI" value="">
          <input type="hidden" name="user_token" value="<?= htmlspecialchars($userdata['user_token'] ?? '') ?>">
          <input type="hidden" name="seassion" value="<?= htmlspecialchars($sessionId) ?>">
          <input type="hidden" name="deviceid" value="<?= htmlspecialchars($deviceid) ?>">

          <div class="dash-form-group mb-3">
            <label class="fw-bold mb-1">OTP Code</label>
            <input type="text" name="OTP" class="dash-input" placeholder="Enter OTP code" required autofocus oninput="this.value=this.value.replace(/[^0-9]/g,'')">
          </div>

          <div class="dash-form-group mb-3">
            <label class="fw-bold mb-1">PIN</label>
            <input type="password" name="PIN" class="dash-input" placeholder="Enter HDFC Vyapar PIN" required>
          </div>

          <div class="dash-form-group mb-4">
            <label class="fw-bold mb-1">UPI ID <small class="text-muted">(Example: ABC.123@HDFCBANK)</small></label>
            <input type="text" name="upi1" class="dash-input" placeholder="Enter UPI ID (___@HDFCBANK)" required>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" name="verifyotp" class="btn-primary-p w-100" style="height:44px">
              <i class="fa-solid fa-circle-check me-1"></i> Verify OTP
            </button>
            <a href="connect_merchant" class="btn btn-outline-secondary px-3" style="display:inline-flex;align-items:center">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php else: ?>
<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="dash-card" style="border-left: 4px solid #ef4444">
      <div class="dash-card-body text-center py-4">
        <i class="fa-solid fa-triangle-exclamation mb-3" style="font-size:3rem;color:#ef4444"></i>
        <h4 class="mb-2">HDFC OTP Request Failed</h4>
        <p class="text-muted mb-4"><?= htmlspecialchars($error_msg) ?></p>
        <a href="connect_merchant" class="btn-primary-p px-4" style="text-decoration:none"><i class="fa-solid fa-arrow-left me-2"></i> Back to Connect Merchant</a>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<?php layout_bottom(); ?>
