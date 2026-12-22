<?php
/**
 * auth/connect_merchant.php — Connect & Manage Merchant Accounts
 */
require_once __DIR__ . '/../myassets/components/shared_dashboard_layout.php';
require_once __DIR__ . '/csrf.php';

/* ============================================================
   1. POST HANDLER: ADD MERCHANT
   ============================================================ */
if (isset($_POST['addmerchant'])) {
    csrf_verify();
    $merchant   = mysqli_real_escape_string($conn, $_POST['merchant_name']);
    $no         = mysqli_real_escape_string($conn, $_POST['c_mobile']);
    $user_token = $userdata['user_token'];
    $user_id    = $_SESSION['user_id'] ?? $userdata['id'] ?? '';
    $mobile     = $userdata['mobile'] ?? '';

    $insert_queries = [
        'hdfc'       => "INSERT INTO hdfc (id, number, seassion, device_id, user_token, pin, upi_hdfc, UPI, tidlist, status, mobile) VALUES ('','$no','','','$user_token','','','','', 'Deactive','$mobile')",
        'phonepe'    => "INSERT INTO phonepe_tokens (user_token, phoneNumber, userId, token, refreshToken, name, device_data) VALUES ('$user_token', '$no', '', '', '', '', '')",
        'paytm'      => "INSERT INTO paytm_tokens (user_token, phoneNumber, MID, Upiid) VALUES ('$user_token', '$no', '','')",
        'bharatpe'   => "INSERT INTO bharatpe_tokens (user_token, phoneNumber, token, cookie, merchantId) VALUES ('$user_token', '$no', '', '', '')",
        'amazonpay'  => "INSERT INTO amazon_pay (user_token, phoneNumber, upi_id, cookie, status) VALUES ('$user_token', '$no', '', '', 'Deactive')",
        'sbi'        => "INSERT INTO sbi_token (user_token, phoneNumber, user_id) VALUES ('$user_token', '$no', '$user_id')",
        'googlepay'  => "INSERT INTO googlepay_tokens (user_token, phoneNumber, Upiid, COOKIE, status) VALUES ('$user_token', '$no', '', '', 'Deactive')",
        'freecharge' => "INSERT INTO freecharge_token (user_token, phoneNumber, user_id) VALUES ('$user_token', '$no', '$user_id')",
        'mobikwik'   => "INSERT INTO mobikwik_token (user_token, phoneNumber, user_id) VALUES ('$user_token', '$no', '$user_id')",
        'quintuspay' => "INSERT INTO quintuspay_token (user_token, phoneNumber, user_id) VALUES ('$user_token', '$no', '$user_id')",
        'tataneu'    => "INSERT INTO tataneu_tokens (user_token, phoneNumber, authToken, upi_id) VALUES ('$user_token', '$no', '','')",
    ];

    if (isset($insert_queries[$merchant])) {
        $insert = mysqli_query($conn, $insert_queries[$merchant]);
        $status = $insert ? 'success' : 'error';
        $title  = $insert ? 'Congratulations! Your Merchant Has Been Added Successfully!' : 'Opps Sorry Merchant Adding Failure!';
        $redirect = $insert ? 'connect_merchant' : 'dashboard';

        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: '$status',
                    title: '$title',
                    showConfirmButton: true,
                    confirmButtonText: 'Ok!',
                    allowOutsideClick: false,
                    allowEscapeKey: false
                }).then((r) => { if(r.isConfirmed) window.location.href = '$redirect'; });
            });
        </script>";
        exit;
    }
}

/* ============================================================
   2. POST HANDLER: DELETE MERCHANT
   ============================================================ */
if (isset($_POST['delete'])) {
    csrf_verify();
    $merchant_type = mysqli_real_escape_string($conn, $_POST['merchant_type']);
    $token = $userdata['user_token'];

    $delete_tables = [
        'hdfc'       => ['table' => 'hdfc',            'user_col' => 'hdfc_connected'],
        'phonepe'    => ['table' => 'phonepe_tokens',   'user_col' => 'phonepe_connected'],
        'paytm'      => ['table' => 'paytm_tokens',     'user_col' => 'paytm_connected'],
        'bharatpe'   => ['table' => 'bharatpe_tokens',  'user_col' => 'bharatpe_connected'],
        'googlepay'  => ['table' => 'googlepay_tokens', 'user_col' => 'googlepay_connected'],
        'amazonpay'  => ['table' => 'amazon_pay',       'user_col' => 'amazonpay_connected'],
        'freecharge' => ['table' => 'freecharge_token',  'user_col' => 'freecharge_connected'],
        'sbi'        => ['table' => 'sbi_token',        'user_col' => 'sbi_connected'],
        'mobikwik'   => ['table' => 'mobikwik_token',   'user_col' => 'mobikwik_connected'],
        'quintuspay' => ['table' => 'quintuspay_token',  'user_col' => 'quintuspay_connected'],
        'tataneu'    => ['table' => 'tataneu_tokens',   'user_col' => 'tataneu_connected'],
    ];

    if (isset($delete_tables[$merchant_type])) {
        $info = $delete_tables[$merchant_type];
        $res_del    = mysqli_query($conn, "DELETE FROM `{$info['table']}` WHERE user_token = '$token'");
        $res_update = mysqli_query($conn, "UPDATE users SET `{$info['user_col']}` = 'No' WHERE user_token = '$token'");

        if ($merchant_type === 'phonepe') {
            mysqli_query($conn, "DELETE FROM store_id WHERE user_token = '$token'");
        }

        $success = ($res_del && $res_update);
        $title   = $success ? 'Congratulations! Your Merchant Has Been Deleted Successfully!' : 'Merchant Not Deleted! Contact Admin';

        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: '" . ($success ? 'success' : 'error') . "',
                    title: '$title',
                    showConfirmButton: true,
                    confirmButtonText: 'Ok!',
                    allowOutsideClick: false,
                    allowEscapeKey: false
                }).then((r) => { if(r.isConfirmed) window.location.href = 'connect_merchant'; });
            });
        </script>";
        exit;
    }
}

/* ============================================================
   3. POST HANDLER: SELECT DEFAULT MERCHANT
   ============================================================ */
if (isset($_POST['selectmerchant'])) {
    $merchant = mysqli_real_escape_string($conn, $_POST['merchant_name']);
    $user_token = $userdata['user_token'];

    $conn_col_map = [
        'hdfc'       => 'hdfc_connected',
        'phonepe'    => 'phonepe_connected',
        'paytm'      => 'paytm_connected',
        'bharatpe'   => 'bharatpe_connected',
        'googlepay'  => 'googlepay_connected',
        'sbi'        => 'sbi_connected',
        'freecharge' => 'freecharge_connected',
        'amazonpay'  => 'amazonpay_connected',
        'mobikwik'   => 'mobikwik_connected',
        'quintuspay' => 'quintuspay_connected',
    ];

    $can_update = false;
    if ($merchant === "" || $merchant === "random") {
        $can_update = true;
    } elseif (isset($conn_col_map[$merchant])) {
        $col = $conn_col_map[$merchant];
        if (isset($userdata[$col]) && $userdata[$col] === 'Yes') {
            $can_update = true;
        }
    }

    if ($can_update) {
        $update = mysqli_query($conn, "UPDATE users SET defqr='$merchant' WHERE user_token='$user_token'");
        $status = $update ? 'success' : 'error';
        $title  = $update ? 'Congratulations! Your default Merchant has been updated successfully!' : 'Opps! Your default Merchant update Failed!';

        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: '$status',
                    title: '$title',
                    showConfirmButton: true,
                    confirmButtonText: 'Ok!',
                    allowOutsideClick: false,
                    allowEscapeKey: false
                }).then((r) => { if(r.isConfirmed) window.location.href = 'connect_merchant'; });
            });
        </script>";
        exit;
    } else {
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Opps! Your default Merchant update Failed! Please Verify this Merchant.',
                    showConfirmButton: true,
                    confirmButtonText: 'Return back!',
                    allowOutsideClick: false,
                    allowEscapeKey: false
                }).then((r) => { if(r.isConfirmed) window.location.href = 'connect_merchant'; });
            });
        </script>";
        exit;
    }
}

$page_title = 'Merchant Connect Setting';
include "header.php";

/* Fetch all connected merchants via UNION ALL */
$dsahrrrtoken = $userdata['user_token'];
$fetchData = "
    SELECT 'hdfc' AS merchant_type, id, number, date, status FROM hdfc WHERE user_token = '$dsahrrrtoken' 
    UNION ALL 
    SELECT 'phonepe' AS merchant_type, sl AS id, phoneNumber AS number, date, status FROM phonepe_tokens WHERE user_token = '$dsahrrrtoken'
    UNION ALL
    SELECT 'paytm' AS merchant_type, id, phoneNumber AS number, date, status FROM paytm_tokens WHERE user_token = '$dsahrrrtoken'
    UNION ALL
    SELECT 'bharatpe' AS merchant_type, id, phoneNumber AS number, date, status FROM bharatpe_tokens WHERE user_token = '$dsahrrrtoken'
    UNION ALL
    SELECT 'googlepay' AS merchant_type, id, phoneNumber AS number, date, status FROM googlepay_tokens WHERE user_token = '$dsahrrrtoken'
    UNION ALL
    SELECT 'freecharge' AS merchant_type, id, phoneNumber AS number, date, status FROM freecharge_token WHERE user_token = '$dsahrrrtoken'
    UNION ALL
    SELECT 'sbi' AS merchant_type, id, phoneNumber AS number, date, status FROM sbi_token WHERE user_token = '$dsahrrrtoken'
    UNION ALL
    SELECT 'mobikwik' AS merchant_type, id, phoneNumber AS number, date, status FROM mobikwik_token WHERE user_token = '$dsahrrrtoken'
    UNION ALL
    SELECT 'amazonpay' AS merchant_type, id, phoneNumber AS number, date, status FROM amazon_pay WHERE user_token = '$dsahrrrtoken'
    UNION ALL
    SELECT 'quintuspay' AS merchant_type, id, phoneNumber AS number, date, status FROM quintuspay_token WHERE user_token = '$dsahrrrtoken'
    UNION ALL
    SELECT 'tataneu' AS merchant_type, id, phoneNumber AS number, date, status FROM tataneu_tokens WHERE user_token = '$dsahrrrtoken'
";
$ssData = mysqli_query($conn, $fetchData);
?>

<div class="dash-page-heading mb-4">
  <h1><i class="fa-solid fa-plug"></i> Merchant Connect Setting</h1>
  <p class="text-muted">Connect, verify, and manage your UPI merchant gateway accounts</p>
</div>

<!-- Card 1: Add Merchant -->
<div class="dash-card mb-4">
  <div class="dash-card-header">
    <h3><i class="fa-solid fa-plus-circle"></i> Add Merchant</h3>
  </div>
  <div class="dash-card-body">
    <form method="POST" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="dash-form">
      <?= csrf_field() ?>
      <div class="row g-3 align-items-end">
        <div class="col-md-4">
          <div class="dash-form-group">
            <label>Merchant Name</label>
            <select name="merchant_name" class="dash-input" required>
              <option value="hdfc">HDFC Vyapar</option>
              <option value="sbi">SBI Merchant</option>
              <option value="phonepe">PhonePe</option>
              <option value="paytm">Paytm</option>
              <option value="bharatpe">BharatPe</option>
              <option value="mobikwik">Mobikwik</option>
              <option value="amazonpay">Amazon Pay</option>
              <option value="freecharge">Freecharge UPI</option>
              <option value="googlepay">Google Pay</option>
              <option value="quintuspay">QuintusPay</option>
              <!-- <option value="tataneu">TataNeu</option> -->
            </select>
          </div>
        </div>
        <div class="col-md-5">
          <div class="dash-form-group">
            <label>Cashier Mobile Number</label>
            <input type="text" name="c_mobile" placeholder="Enter 10-digit Mobile Number" class="dash-input" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)" required>
          </div>
        </div>
        <div class="col-md-3">
          <button type="submit" name="addmerchant" class="btn-primary-p w-100" style="height: 44px;"><i class="fa-solid fa-plus"></i> Add Merchant</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Card 2: All Merchants Table -->
<div class="dash-card mb-4">
  <div class="dash-card-header">
    <h3><i class="fa-solid fa-list-check"></i> All Merchants</h3>
  </div>
  <div class="dash-card-body p-0">
    <div class="table-responsive">
      <table class="dash-table table align-middle mb-0">
        <thead>
          <tr>
            <th>#</th>
            <th>Merchant Type</th>
            <th>Mobile</th>
            <th>Last Sync</th>
            <th>Status</th>
            <th>Action</th>
            <th>Delete</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if ($ssData && mysqli_num_rows($ssData) > 0) {
              $counter = 1;
              while ($merchant = mysqli_fetch_assoc($ssData)) {
                  $mtype = strtolower($merchant['merchant_type']);
                  $is_active = (strtolower($merchant['status']) === 'active');
                  $badge_class = $is_active ? 'dash-badge-success' : 'dash-badge-danger';
                  $status_text = htmlspecialchars($merchant['status'] ?? 'Deactive');
                  ?>
                  <tr>
                    <td><?= $counter++ ?></td>
                    <td><strong><?= strtoupper(htmlspecialchars($mtype)) ?></strong></td>
                    <td><?= htmlspecialchars($merchant['number'] ?? '') ?></td>
                    <td>
                      <span class="btn btn-sm btn-outline-secondary disabled px-2" style="font-size:0.78rem">
                        <?= htmlspecialchars($merchant['date'] ?: 'N/A') ?>
                      </span>
                    </td>
                    <td>
                      <span class="dash-badge <?= $badge_class ?>"><?= $status_text ?></span>
                    </td>
                    <td>
                      <?php if ($mtype === 'hdfc'): ?>
                        <form action="send_hdfcotp" method="post" style="display:inline-block">
                          <input type="hidden" name="hdfc_mobile" value="<?= htmlspecialchars($merchant['number']) ?>">
                          <button class="btn btn-sm btn-primary px-3" name="Verify"><i class="fa-solid fa-shield-check me-1"></i> Verify</button>
                        </form>
                      <?php elseif ($mtype === 'phonepe'): ?>
                        <form action="send_phonepeotp" method="post" style="display:inline-block">
                          <input type="hidden" name="phonepe_mobile" value="<?= htmlspecialchars($merchant['number']) ?>">
                          <button class="btn btn-sm btn-primary px-3" name="Verify"><i class="fa-solid fa-shield-check me-1"></i> Verify</button>
                        </form>
                      <?php elseif ($mtype === 'paytm'): ?>
                        <form action="send_paytmotp" method="post" style="display:inline-block">
                          <input type="hidden" name="paytm_mobile" value="<?= htmlspecialchars($merchant['number']) ?>">
                          <button class="btn btn-sm btn-primary px-3" name="Verify"><i class="fa-solid fa-shield-check me-1"></i> Verify</button>
                        </form>
                      <?php elseif ($mtype === 'bharatpe'): ?>
                        <form action="send_bharatpeotp" method="post" style="display:inline-block">
                          <input type="hidden" name="bharatpe_mobile" value="<?= htmlspecialchars($merchant['number']) ?>">
                          <button class="btn btn-sm btn-primary px-3" name="Verify"><i class="fa-solid fa-shield-check me-1"></i> Verify</button>
                          <a href="https://youtu.be/sd-pb_jb2ag" target="_blank" class="btn btn-sm btn-outline-secondary ms-1"><i class="fa-brands fa-youtube me-1"></i> Tutorial</a>
                        </form>
                      <?php elseif ($mtype === 'amazonpay'): ?>
                        <form action="send_amazonpayotp" method="post" style="display:inline-block">
                          <input type="hidden" name="amazonpay_mobile" value="<?= htmlspecialchars($merchant['number']) ?>">
                          <button class="btn btn-sm btn-primary px-3" name="Verify"><i class="fa-solid fa-shield-check me-1"></i> Verify</button>
                          <a href="https://youtu.be/tVnCEGBme_Q" target="_blank" class="btn btn-sm btn-outline-secondary ms-1"><i class="fa-brands fa-youtube me-1"></i> Tutorial</a>
                        </form>
                      <?php elseif ($mtype === 'freecharge'): ?>
                        <form action="send_freechargeotp" method="post" style="display:inline-block">
                          <input type="hidden" name="freecharge_mobile" value="<?= htmlspecialchars($merchant['number']) ?>">
                          <button class="btn btn-sm btn-primary px-3" name="Verify"><i class="fa-solid fa-shield-check me-1"></i> Verify</button>
                        </form>
                      <?php elseif ($mtype === 'sbi'): ?>
                        <form action="send_sbiotp" method="post" style="display:inline-block">
                          <input type="hidden" name="sbi_mobile" value="<?= htmlspecialchars($merchant['number']) ?>">
                          <button class="btn btn-sm btn-primary px-3" name="Verify"><i class="fa-solid fa-shield-check me-1"></i> Verify</button>
                        </form>
                      <?php elseif ($mtype === 'mobikwik'): ?>
                        <form action="send_mobikwikotp" method="post" style="display:inline-block">
                          <input type="hidden" name="mobikwik_mobile" value="<?= htmlspecialchars($merchant['number']) ?>">
                          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                          <button class="btn btn-sm btn-primary px-3" name="Verify"><i class="fa-solid fa-shield-check me-1"></i> Verify</button>
                        </form>
                      <?php elseif ($mtype === 'googlepay'): ?>
                        <form action="send_googlepayotp" method="post" style="display:inline-block">
                          <input type="hidden" name="googlepay_mobile" value="<?= htmlspecialchars($merchant['number']) ?>">
                          <button class="btn btn-sm btn-primary px-3" name="Verify"><i class="fa-solid fa-shield-check me-1"></i> Verify</button>
                          <a href="https://youtu.be/n8tqVWxMkqI" target="_blank" class="btn btn-sm btn-outline-secondary ms-1"><i class="fa-brands fa-youtube me-1"></i> Tutorial</a>
                        </form>
                      <?php elseif ($mtype === 'quintuspay'): ?>
                        <form action="send_quintuspay.php" method="post" style="display:inline-block">
                          <input type="hidden" name="quintuspay_mobile" value="<?= htmlspecialchars($merchant['number']) ?>">
                          <button class="btn btn-sm btn-primary px-3" name="Verify"><i class="fa-solid fa-shield-check me-1"></i> Verify</button>
                        </form>
                      <?php elseif ($mtype === 'tataneu'): ?>
                        <form action="send_tataneuotp" method="post" style="display:inline-block">
                          <input type="hidden" name="tataneu_mobile" value="<?= htmlspecialchars($merchant['number']) ?>">
                          <button class="btn btn-sm btn-primary px-3" name="Verify"><i class="fa-solid fa-shield-check me-1"></i> Verify</button>
                        </form>
                      <?php endif; ?>
                    </td>
                    <td>
                      <form method="POST" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]); ?>" onsubmit="return confirm('Are you sure you want to delete this merchant?');" style="display:inline-block">
                        <input type="hidden" name="merchant_type" value="<?= htmlspecialchars($mtype) ?>">
                        <button type="submit" name="delete" class="btn btn-sm btn-danger px-3"><i class="fa-solid fa-trash me-1"></i> Delete</button>
                      </form>
                    </td>
                  </tr>
                  <?php
              }
          } else {
              echo '<tr><td colspan="7" class="text-center py-4 text-muted">No merchant accounts connected yet.</td></tr>';
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Card 3: Select Default Merchant -->
<div class="dash-card mb-4">
  <div class="dash-card-header">
    <h3><i class="fa-solid fa-sliders"></i> Select Default Merchant</h3>
  </div>
  <div class="dash-card-body">
    <p class="text-muted mb-3">If you have connected more than 1 merchant, you can select your default merchant. If you have only 1 merchant connected, you may leave this as "Not Selected".</p>
    <form method="POST" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="dash-form">
      <div class="row g-3 align-items-center mb-3">
        <label class="col-sm-3 col-form-label fw-bold">Select Merchant</label>
        <div class="col-sm-9">
          <select class="dash-input" name="merchant_name">
            <option value="" <?= (($userdata["defqr"]??"") == "") ? "selected" : "" ?>>Not Selected</option>
            <option value="freecharge" <?= (($userdata["defqr"]??"") == "freecharge") ? "selected" : "" ?>>Freecharge UPI <?= (($userdata["freecharge_connected"]??"") == "Yes") ? "(Connected)" : "(Not Connected)" ?></option>
            <option value="paytm" <?= (($userdata["defqr"]??"") == "paytm") ? "selected" : "" ?>>Paytm <?= (($userdata["paytm_connected"]??"") == "Yes") ? "(Connected)" : "(Not Connected)" ?></option>
            <option value="sbi" <?= (($userdata["defqr"]??"") == "sbi") ? "selected" : "" ?>>SBI Merchant <?= (($userdata["sbi_connected"]??"") == "Yes") ? "(Connected)" : "(Not Connected)" ?></option>
            <option value="bharatpe" <?= (($userdata["defqr"]??"") == "bharatpe") ? "selected" : "" ?>>BharatPe <?= (($userdata["bharatpe_connected"]??"") == "Yes") ? "(Connected)" : "(Not Connected)" ?></option>
            <option value="phonepe" <?= (($userdata["defqr"]??"") == "phonepe") ? "selected" : "" ?>>Phonepe <?= (($userdata["phonepe_connected"]??"") == "Yes") ? "(Connected)" : "(Not Connected)" ?></option>
            <option value="hdfc" <?= (($userdata["defqr"]??"") == "hdfc") ? "selected" : "" ?>>HDFC Vyapar <?= (($userdata["hdfc_connected"]??"") == "Yes") ? "(Connected)" : "(Not Connected)" ?></option>
            <option value="mobikwik" <?= (($userdata["defqr"]??"") == "mobikwik") ? "selected" : "" ?>>Mobikwik <?= (($userdata["mobikwik_connected"]??"") == "Yes") ? "(Connected)" : "(Not Connected)" ?></option>
            <option value="googlepay" <?= (($userdata["defqr"]??"") == "googlepay") ? "selected" : "" ?>>Google Pay <?= (($userdata["googlepay_connected"]??"") == "Yes") ? "(Connected)" : "(Not Connected)" ?></option>
            <option value="amazonpay" <?= (($userdata["defqr"]??"") == "amazonpay") ? "selected" : "" ?>>Amazon Pay <?= (($userdata["amazonpay_connected"]??"") == "Yes") ? "(Connected)" : "(Not Connected)" ?></option>
            <option value="quintuspay" <?= (($userdata["defqr"]??"") == "quintuspay") ? "selected" : "" ?>>Quintus Pay <?= (($userdata["quintuspay_connected"]??"") == "Yes") ? "(Connected)" : "(Not Connected)" ?></option>
            <option value="random" <?= (($userdata["defqr"]??"") == "random") ? "selected" : "" ?>>Any connected UPI (Randomly)</option>
          </select>
        </div>
      </div>
      <div class="row">
        <div class="col-sm-9 offset-sm-3 d-flex gap-2">
          <button type="submit" name="selectmerchant" class="btn-primary-p px-4"><i class="fa-solid fa-check me-1"></i> Proceed</button>
          <button type="reset" class="btn btn-outline-secondary px-4">Reset</button>
        </div>
      </div>
    </form>
  </div>
</div>

<?php layout_bottom(); ?>
