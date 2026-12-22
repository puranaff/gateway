<?php
/**
 * auth/profile.php — Manage user profile settings
 */
$page_title = 'My Profile';
require_once __DIR__ . '/csrf.php';
include "header.php";

$is_otp = ''; $whatsapp_alert = ''; $email_alert = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    csrf_verify();

    $is_otp         = $_POST['is_otp'];
    $whatsapp_alert = $_POST['whatsapp_alert'];
    $email_alert    = $_POST['email_alert'];
    $name = trim($_POST['name'] ?? '');
    $company = trim($_POST['company'] ?? '');

    $stmt = $conn->prepare("UPDATE users SET name=?, company=?, is_otp=?, whatsapp_alert=?, email_alert=? WHERE mobile=?");
    $stmt->bind_param("ssssss", $name, $company, $is_otp, $whatsapp_alert, $email_alert, $mobile);
    $icon  = $stmt->execute() ? 'success' : 'error';
    // XSS fix: escape $icon/$title before echoing into JS string
    $title_txt = $icon === 'success' ? 'Profile updated successfully!' : addslashes('Error: ' . htmlspecialchars($stmt->error, ENT_QUOTES));
    echo "<script>Swal.fire({icon:'" . $icon . "',title:'" . $title_txt . "',confirmButtonText:'OK'});</script>";
    $stmt->close();
}

/* Fetch user data */
$stmt = $conn->prepare("SELECT * FROM users WHERE mobile=?");
$stmt->bind_param("s", $mobile); $stmt->execute();
$result = $stmt->get_result(); $userdata = $result->fetch_assoc(); $stmt->close();
?>

<div class="dash-page-heading">
  <h1><i class="fa-solid fa-user-gear"></i> My Profile</h1>
  <p class="text-muted">View and manage your account settings</p>
</div>

<div class="dash-card">
  <div class="dash-card-body">
    <form method="POST" class="dash-form">
      <?= csrf_field() ?>
      <div class="row g-3">
        <div class="col-md-4"><div class="dash-form-group"><label>Instance ID</label><input type="text" value="<?= htmlspecialchars($userdata['instance_id']) ?>" class="dash-input" readonly></div></div>
        <div class="col-md-4"><div class="dash-form-group"><label>Mobile Number</label><input type="text" value="<?= htmlspecialchars($userdata['mobile']) ?>" class="dash-input" readonly></div></div>
        <div class="col-md-4"><div class="dash-form-group"><label>Email Address</label><input type="email" value="<?= htmlspecialchars($userdata['email']) ?>" class="dash-input" readonly></div></div>
        <div class="col-md-4"><div class="dash-form-group"><label>Name</label><input type="text" name="name" value="<?= htmlspecialchars($userdata['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" class="dash-input" maxlength="255" required></div></div>
        <div class="col-md-4"><div class="dash-form-group"><label>Company</label><input type="text" name="company" value="<?= htmlspecialchars($userdata['company'] ?? '', ENT_QUOTES, 'UTF-8') ?>" class="dash-input" maxlength="255"></div></div>
        <div class="col-md-4"><div class="dash-form-group"><label>PAN</label><input type="text" value="<?= htmlspecialchars($userdata['pan']) ?>" class="dash-input" readonly></div></div>
        <div class="col-md-4"><div class="dash-form-group"><label>Aadhaar</label><input type="text" value="<?= htmlspecialchars($userdata['aadhaar']) ?>" class="dash-input" readonly></div></div>
        <div class="col-md-8"><div class="dash-form-group"><label>Location</label><input type="text" value="<?= htmlspecialchars($userdata['location']) ?>" class="dash-input" readonly></div></div>

        <div class="col-md-4"><div class="dash-form-group"><label>OTP Required?</label><select name="is_otp" class="dash-input"><option value="YES" <?= ($userdata['is_otp']==='YES')?'selected':'' ?>>YES</option><option value="NO" <?= ($userdata['is_otp']==='NO')?'selected':'' ?>>NO</option></select></div></div>
        <div class="col-md-4"><div class="dash-form-group"><label>WhatsApp Alert?</label><select name="whatsapp_alert" class="dash-input"><option value="YES" <?= ($userdata['whatsapp_alert']==='YES')?'selected':'' ?>>YES</option><option value="NO" <?= ($userdata['whatsapp_alert']==='NO')?'selected':'' ?>>NO</option></select></div></div>
        <div class="col-md-4"><div class="dash-form-group"><label>Email Alert?</label><select name="email_alert" class="dash-input"><option value="YES" <?= ($userdata['email_alert']==='YES')?'selected':'' ?>>YES</option><option value="NO" <?= ($userdata['email_alert']==='NO')?'selected':'' ?>>NO</option></select></div></div>
      </div>
      <button type="submit" name="update" class="btn-primary-p mt-3"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
    </form>
  </div>
</div>

<?php layout_bottom(); ?>
