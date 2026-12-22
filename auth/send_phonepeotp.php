<?php
/**
 * auth/send_phonepeotp.php — PhonePe OTP Verification Page
 */
require_once __DIR__ . '/../myassets/components/shared_dashboard_layout.php';

$page_title = 'PhonePe Verification';

$mobile_no = $_POST['phonepe_mobile'] ?? $_GET['phonepe_mobile'] ?? '';
$mobile_no = htmlspecialchars(trim($mobile_no), ENT_QUOTES, 'UTF-8');

$error_msg = '';
$otp_sent = false;
$token = '';
$device = '';
$phoneNumber = '';

if (!empty($mobile_no)) {
    if (isset($userdata['phonepe_connected']) && $userdata['phonepe_connected'] === "Yes") {
        $error_msg = "PhonePe Merchant account is already connected!";
    } else {
        include_once __DIR__ . "/../phnpe/index.php";

        $sendotpresult = sentotp(1, $mobile_no, 0, 0, 0);
        $json0 = is_string($sendotpresult) ? json_decode($sendotpresult, 1) : null;
        $otpSended   = is_array($json0) && isset($json0["otpSended"]) ? $json0["otpSended"] : 'false';
        $phoneNumber = is_array($json0) && isset($json0["phoneNumber"]) ? $json0["phoneNumber"] : $mobile_no;
        $token       = is_array($json0) && isset($json0["token"]) ? $json0["token"] : '';
        $device      = is_array($json0) && isset($json0["device"]) ? $json0["device"] : '';

        if ($otpSended === 'true') {
            $otp_sent = true;
        } else {
            $error_msg = "Failed to send OTP to $mobile_no. Please check whether the mobile number is registered on PhonePe Business.";
        }
    }
} else {
    $error_msg = "No mobile number provided. Please select a merchant from Connect Merchant settings.";
}

include "header.php";
?>

<div class="dash-page-heading mb-4">
  <h1><i class="fa-mobile-screen-button fa-solid" style="color:#7c3aed"></i> PhonePe Merchant Verification</h1>
  <p class="text-muted">Verify OTP sent to your registered PhonePe Business mobile number</p>
</div>

<?php if ($otp_sent): ?>
<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="dash-card">
      <div class="dash-card-header" style="border-left: 4px solid #7c3aed">
        <h3><i class="fa-solid fa-key text-primary me-2"></i> Enter Verification OTP</h3>
      </div>
      <div class="dash-card-body">
        <div class="alert alert-success mb-4" style="border-radius:10px">
          <i class="fa-solid fa-circle-check me-2"></i> OTP has been sent successfully to <strong><?= htmlspecialchars($phoneNumber) ?></strong>.
        </div>

        <form method="POST" action="phonepe_verify" class="dash-form">
          <input type="hidden" name="no" value="<?= htmlspecialchars($phoneNumber) ?>">
          <input type="hidden" name="otp_toekn" value="<?= htmlspecialchars($token) ?>">
          <input type="hidden" name="device_data" value="<?= htmlspecialchars($device) ?>">
          <input type="hidden" name="user_token" value="<?= htmlspecialchars($userdata['user_token'] ?? '') ?>">

          <div class="dash-form-group mb-3">
            <label class="fw-bold mb-1">OTP Code</label>
            <input type="text" name="otp" class="dash-input" placeholder="Enter 6-digit OTP code" required autofocus oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,6)">
          </div>

          <div class="dash-form-group mb-3">
            <label class="fw-bold mb-1">UPI ID <small class="text-muted">(Example: Q11009900@ybl)</small></label>
            <input type="text" name="upi" class="dash-input" placeholder="Your PhonePe UPI ID (e.g. ___@ybl)" required>
          </div>

          <div class="dash-form-group mb-4">
            <label class="fw-bold mb-1">Merchant ID (MID) <small class="text-muted">(Example: MXXXXXXXXX)</small></label>
            <input type="text" name="mid" class="dash-input" placeholder="Enter MID" required>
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
        <h4 class="mb-2">OTP Request Failed</h4>
        <p class="text-muted mb-4"><?= htmlspecialchars($error_msg) ?></p>
        <a href="connect_merchant" class="btn-primary-p px-4" style="text-decoration:none"><i class="fa-solid fa-arrow-left me-2"></i> Back to Connect Merchant</a>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<?php layout_bottom(); ?>
