<?php
/**
 * auth/add_merchant.php — Admin: Add new merchant
 */
$page_title = 'Add Merchant';
include "header.php";

if ($userdata["role"] != 'Admin') {
    echo '<script>window.location.href = "dashboard";</script>';
    exit;
}

/* Create handler (preserved from original) */
if (isset($_POST['create'])) {
    $mobile  = $_POST['mobile'];
    $email   = $_POST['email'];
    $checkM  = mysqli_query($conn, "SELECT * FROM `users` WHERE `mobile`='$mobile'");
    $checkE  = mysqli_query($conn, "SELECT * FROM `users` WHERE `email`='$email'");

    if (mysqli_num_rows($checkM) > 0) {
        echo "<script>Swal.fire({icon:'error',title:'Mobile Already Exists!',confirmButtonText:'Ok'}).then(r=>{if(r.isConfirmed)window.location.href='add_merchant';});</script>";
        exit;
    } elseif (mysqli_num_rows($checkE) > 0) {
        echo "<script>Swal.fire({icon:'error',title:'Email Already Exists!',confirmButtonText:'Ok'}).then(r=>{if(r.isConfirmed)window.location.href='add_merchant';});</script>";
        exit;
    } else {
        $password = $_POST['password'];
        $name     = $_POST['name'];
        $company  = $_POST['company'];
        $pin      = $_POST['pin'];
        $pan      = $_POST['pan'];
        $aadhaar  = $_POST['aadhaar'];
        $location = $_POST['location'];
        $key      = bin2hex(random_bytes(16));
        $pass     = password_hash($password, PASSWORD_BCRYPT);
        $today    = date("Y-m-d", strtotime("+3 days"));

        $register = "INSERT INTO `users`(`name`,`mobile`,`role`,`password`,`email`,`company`,`pin`,`pan`,`aadhaar`,`location`,`user_token`,`expiry`) VALUES ('$name','$mobile','User','$pass','$email','$company','$pin','$pan','$aadhaar','$location','$key','$today')";
        $result = mysqli_query($conn, $register);
        $icon = $result ? 'success' : 'error';
        $title = $result ? 'User Added Successfully!' : 'Something Went Wrong!';
        echo "<script>Swal.fire({icon:'$icon',title:'$title',confirmButtonText:'Ok'}).then(r=>{if(r.isConfirmed)window.location.href='dashboard';});</script>";
        exit;
    }
}
?>

<div class="dash-page-heading">
  <h1><i class="fa-solid fa-user-plus"></i> Add Merchant</h1>
  <a href="merchant_list" class="btn-outline-p"><i class="fa-solid fa-users"></i> View All</a>
</div>

<div class="dash-card">
  <div class="dash-card-header"><h3>New Merchant Details</h3></div>
  <div class="dash-card-body">
    <form method="POST" class="dash-form">
      <div class="row g-3">
        <div class="col-md-6">
          <div class="dash-form-group"><label>Mobile Number</label><input type="text" name="mobile" placeholder="10-digit mobile" class="dash-input" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)" required></div>
        </div>
        <div class="col-md-6">
          <div class="dash-form-group"><label>Password</label><input type="password" name="password" placeholder="Set password" class="dash-input" required></div>
        </div>
        <div class="col-md-6">
          <div class="dash-form-group"><label>Email Address</label><input type="email" name="email" placeholder="merchant@email.com" class="dash-input" required></div>
        </div>
        <div class="col-md-6">
          <div class="dash-form-group"><label>Full Name</label><input type="text" name="name" placeholder="Merchant name" class="dash-input" required></div>
        </div>
        <div class="col-md-6">
          <div class="dash-form-group"><label>Company / Shop</label><input type="text" name="company" placeholder="Shop name" class="dash-input" required></div>
        </div>
        <div class="col-md-6">
          <div class="dash-form-group"><label>Area PIN</label><input type="text" name="pin" placeholder="6-digit PIN" class="dash-input" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,6)" required></div>
        </div>
        <div class="col-md-6">
          <div class="dash-form-group"><label>PAN Number</label><input type="text" name="pan" placeholder="ABCDE1234F" class="dash-input" maxlength="10" required></div>
        </div>
        <div class="col-md-6">
          <div class="dash-form-group"><label>Aadhaar Number</label><input type="text" name="aadhaar" placeholder="12-digit Aadhaar" class="dash-input" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,12)" required></div>
        </div>
        <div class="col-12">
          <div class="dash-form-group"><label>Location / Address</label><input type="text" name="location" placeholder="Full address" class="dash-input" required></div>
        </div>
        <div class="col-12">
          <button type="submit" name="create" class="btn-primary-p"><i class="fa-solid fa-plus"></i> Add Merchant Now</button>
        </div>
      </div>
    </form>
  </div>
</div>

<?php layout_bottom(); ?>
