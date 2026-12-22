<?php
/**
 * auth/edituser.php — Admin: Edit merchant/user
 */
$page_title = 'Edit Merchant';
require_once __DIR__ . '/csrf.php';
include "header.php";

if ($userdata["role"] != 'Admin') { echo '<script>window.location.href="dashboard";</script>'; exit; }

/* Resolve mobile from session or POST */
if (isset($_REQUEST['mobileno'])) {
    $_SESSION['editing_mobile'] = $_REQUEST['mobileno'];
} elseif (isset($_POST['mobile'])) {
    $_SESSION['editing_mobile'] = $_POST['mobile'];
}
$mobileno = isset($_SESSION['editing_mobile']) ? mysqli_real_escape_string($conn, $_SESSION['editing_mobile']) : '';

/* Update handler */
if (isset($_REQUEST['update'])) {
    csrf_verify();
    $mobilex  = mysqli_real_escape_string($conn, $_REQUEST['mobile']);
    $email    = mysqli_real_escape_string($conn, $_REQUEST['email']);
    $name     = mysqli_real_escape_string($conn, $_REQUEST['name']);
    $company  = mysqli_real_escape_string($conn, $_REQUEST['company']);
    $pin      = mysqli_real_escape_string($conn, $_REQUEST['pin']);
    $pan      = mysqli_real_escape_string($conn, $_REQUEST['pan']);
    $aadhaar  = mysqli_real_escape_string($conn, $_REQUEST['aadhaar']);
    $location = mysqli_real_escape_string($conn, $_REQUEST['location']);
    $exp      = mysqli_real_escape_string($conn, $_REQUEST['date']);

    $upgc = "UPDATE users SET name='$name', email='$email', company='$company', pin='$pin', pan='$pan', aadhaar='$aadhaar', location='$location', expiry='$exp' WHERE mobile='$mobilex'";
    $resvp = mysqli_query($conn, $upgc);
    if ($resvp) {
        unset($_SESSION['editing_mobile']);
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
        echo '<script>Swal.fire({icon:"success",title:"User Updated!",confirmButtonText:"Ok!"}).then(r=>{if(r.isConfirmed)window.location.href="merchant_list";});</script>';
        exit;
    } else {
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
        echo '<script>Swal.fire({icon:"error",title:"Update Failed!",confirmButtonText:"Ok!"}).then(r=>{if(r.isConfirmed)window.location.href="merchant_list";});</script>';
        exit;
    }
}

/* Fetch user data */
$day = ['mobile'=>'','email'=>'','name'=>'','company'=>'','pin'=>'','pan'=>'','aadhaar'=>'','expiry'=>'','location'=>''];
if (!empty($mobileno)) {
    $qyt = "SELECT * FROM users WHERE mobile='$mobileno'";
    $act = mysqli_query($conn, $qyt);
    if ($act && mysqli_num_rows($act) > 0) { $day = mysqli_fetch_array($act); }
}
?>

<div class="dash-page-heading">
  <h1><i class="fa-solid fa-user-pen"></i> Edit Merchant</h1>
  <a href="merchant_list" class="btn-outline-p"><i class="fa-solid fa-arrow-left"></i> Back</a>
</div>

<div class="dash-card">
  <div class="dash-card-header"><h3>Edit: <?= htmlspecialchars($day['name']) ?></h3></div>
  <div class="dash-card-body">
    <form method="POST" class="dash-form">
      <?= csrf_field() ?>
      <div class="row g-3">
        <div class="col-md-6"><div class="dash-form-group"><label>Mobile Number</label><input type="text" name="mobile" value="<?= htmlspecialchars($day['mobile']) ?>" class="dash-input" required></div></div>
        <div class="col-md-6"><div class="dash-form-group"><label>Email</label><input type="email" name="email" value="<?= htmlspecialchars($day['email']) ?>" class="dash-input" required></div></div>
        <div class="col-md-6"><div class="dash-form-group"><label>Full Name</label><input type="text" name="name" value="<?= htmlspecialchars($day['name']) ?>" class="dash-input" required></div></div>
        <div class="col-md-6"><div class="dash-form-group"><label>Company</label><input type="text" name="company" value="<?= htmlspecialchars($day['company']) ?>" class="dash-input" required></div></div>
        <div class="col-md-6"><div class="dash-form-group"><label>Area PIN</label><input type="text" name="pin" value="<?= htmlspecialchars($day['pin']) ?>" class="dash-input"></div></div>
        <div class="col-md-6"><div class="dash-form-group"><label>PAN Number</label><input type="text" name="pan" value="<?= htmlspecialchars($day['pan']) ?>" class="dash-input"></div></div>
        <div class="col-md-6"><div class="dash-form-group"><label>Aadhaar Number</label><input type="text" name="aadhaar" value="<?= htmlspecialchars($day['aadhaar']) ?>" class="dash-input"></div></div>
        <div class="col-md-6"><div class="dash-form-group"><label>Expiry Date</label><input type="date" name="date" value="<?= htmlspecialchars($day['expiry']) ?>" class="dash-input" required></div></div>
        <div class="col-12"><div class="dash-form-group"><label>Location</label><input type="text" name="location" value="<?= htmlspecialchars($day['location']) ?>" class="dash-input" required></div></div>
      </div>
      <button type="submit" name="update" class="btn-primary-p mt-3"><i class="fa-solid fa-floppy-disk"></i> Update Merchant</button>
    </form>
  </div>
</div>

<?php layout_bottom(); ?>
