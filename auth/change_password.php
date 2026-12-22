<?php
/**
 * auth/change_password.php — Change password
 * Security: CSRF protection + prepared statements (no raw SQL)
 */
require_once __DIR__ . '/csrf.php';
$page_title = 'Change Password';
include "header.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    // CSRF check
    csrf_verify();

    $current_password = $_POST['current_password'] ?? '';
    $new_password     = $_POST['new_password']     ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Fetch current hash via prepared statement
    $stmt = $conn->prepare("SELECT `password` FROM `users` WHERE `mobile` = ? LIMIT 1");
    $stmt->bind_param("s", $mobile);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();

    if ($result && $row = $result->fetch_assoc()) {
        if (password_verify($current_password, $row['password'])) {
            if ($new_password === $confirm_password) {
                $newpass  = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt_up  = $conn->prepare("UPDATE `users` SET `password` = ? WHERE `mobile` = ?");
                $stmt_up->bind_param("ss", $newpass, $mobile);
                $up = $stmt_up->execute();
                $stmt_up->close();
                echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
                echo '<script>Swal.fire({icon:"'.($up?'success':'error').'",title:"'.($up?'Password Changed!':'Update Failed').'",confirmButtonText:"Ok"}).then(r=>{if(r.isConfirmed)window.location.href="dashboard";});</script>';
                exit;
            } else {
                echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
                echo '<script>Swal.fire({icon:"error",title:"Passwords Do Not Match",confirmButtonText:"Try Again"}).then(r=>{if(r.isConfirmed)window.location.href="change_password";});</script>';
                exit;
            }
        } else {
            echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
            echo '<script>Swal.fire({icon:"error",title:"Current Password Incorrect",confirmButtonText:"Try Again"}).then(r=>{if(r.isConfirmed)window.location.href="change_password";});</script>';
            exit;
        }
    }
}
?>

<div class="dash-page-heading">
  <h1><i class="fa-solid fa-lock"></i> Change Password</h1>
</div>

<div class="row justify-content-center">
  <div class="col-lg-5">
    <div class="dash-card">
      <div class="dash-card-body p-4">
        <form method="POST" class="dash-form">
          <?= csrf_field() ?>
          <div class="dash-form-group">
            <label>Current Password</label>
            <div class="dash-input-wrap"><i class="fa-solid fa-lock dash-input-icon"></i><input type="password" name="current_password" class="dash-input" placeholder="Enter current password" required></div>
          </div>
          <div class="dash-form-group">
            <label>New Password</label>
            <div class="dash-input-wrap"><i class="fa-solid fa-key dash-input-icon"></i><input type="password" name="new_password" class="dash-input" placeholder="Enter new password" required></div>
          </div>
          <div class="dash-form-group">
            <label>Confirm New Password</label>
            <div class="dash-input-wrap"><i class="fa-solid fa-key dash-input-icon"></i><input type="password" name="confirm_password" class="dash-input" placeholder="Re-enter new password" required></div>
          </div>
          <button type="submit" name="update" class="btn-primary-p mt-3" style="width:100%"><i class="fa-solid fa-check"></i> Update Password</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php layout_bottom(); ?>
