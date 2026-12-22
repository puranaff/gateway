<?php
/**
 * Register.php — Registration Page (Index Design System)
 * Preserves existing auth/function.php integration
 */

session_start();
include 'auth/function.php';

$seo_brand = isset($site_settings['brand_name']) ? htmlspecialchars($site_settings['brand_name'], ENT_QUOTES, 'UTF-8') : 'UPI Gateway';
$seo_logo  = isset($site_settings['logo_url']) ? $site_settings['logo_url'] : 'myassets/images/favicon.png';

$register_error = '';
$register_success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $mobile   = trim($_POST['mobile'] ?? '');
    $pan      = strtoupper(trim($_POST['pan'] ?? ''));
    $aadhaar  = trim($_POST['aadhaar'] ?? '');
    $company  = trim($_POST['company'] ?? '');
    $pin      = trim($_POST['pin'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (empty($name) || empty($email) || empty($mobile) || empty($pan) || empty($aadhaar) || empty($company) || empty($pin) || empty($location) || empty($password)) {
        $register_error = 'Please fill in all required fields.';
    } elseif ($password !== $confirm) {
        $register_error = 'Passwords do not match.';
    } elseif (strlen($pan) !== 10) {
        $register_error = 'PAN Card Number must be exactly 10 characters.';
    } elseif (strlen($aadhaar) !== 12) {
        $register_error = 'Aadhaar Number must be exactly 12 digits.';
    } else {
        $stmt_check = ($conn && $conn instanceof mysqli) ? $conn->prepare("SELECT id FROM users WHERE mobile = ? OR email = ? LIMIT 1") : false;
        if ($stmt_check) {
            $stmt_check->bind_param("ss", $mobile, $email);
            $stmt_check->execute();
            $res_check = $stmt_check->get_result();

            if ($res_check && $res_check->num_rows > 0) {
                $register_error = 'Mobile number or Email address is already registered!';
            } else {
                $key   = bin2hex(random_bytes(16));
                $pass  = password_hash($password, PASSWORD_BCRYPT);
                $today = date("Y-m-d", strtotime("+3 days"));

                $stmt_ins = $conn->prepare("INSERT INTO users (name, mobile, role, password, email, company, pin, pan, aadhaar, location, user_token, expiry) VALUES (?, ?, 'User', ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                if ($stmt_ins) {
                    $stmt_ins->bind_param("sssssssssss", $name, $mobile, $pass, $email, $company, $pin, $pan, $aadhaar, $location, $key, $today);
                    if ($stmt_ins->execute()) {
                        $register_success = 'Account created successfully! Redirecting to login...';

                        // Dispatch Admin WhatsApp & Email Notification for New Signup
                        if (file_exists(__DIR__ . '/admin_notifier.php')) {
                            require_once __DIR__ . '/admin_notifier.php';
                            send_admin_notification(
                                "🎉 New Merchant Registered: " . $name,
                                "A new merchant registered on " . ($seo_brand ?? 'UPI Gateway') . "!\n\nName: " . $name . "\nMobile: " . $mobile . "\nEmail: " . $email . "\nCompany: " . $company . "\nLocation: " . $location . "\nDate: " . date('Y-m-d H:i:s')
                            );
                        }
                    } else {
                        $register_error = 'Failed to create account. Please try again.';
                    }
                    $stmt_ins->close();
                } else {
                    $register_error = 'System database error during registration. Please try again later.';
                }
            }
            $stmt_check->close();
        } else {
            $register_error = 'Database connection error. Please try again later.';
        }
    }
}
$page_title       = 'Register | UPI Gateway';
$page_description = 'Create your free UPI Gateway merchant account. Accept UPI payments with 0% transaction fees.';
$page_keywords    = 'register, sign up, create account, upi merchant account, payment gateway registration';

$extra_head = '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
  .register-wrapper { width: 100%; max-width: 640px; margin: 0 auto; }
  .register-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 36px 32px; box-shadow: 0 8px 40px rgba(79,53,243,.08); }
  .register-logo { display: flex; align-items: center; gap: 10px; justify-content: center; margin-bottom: 20px; font-family: var(--font-display); font-weight: 800; font-size: 1.3rem; }
  .register-logo img { width: 36px; height: 36px; border-radius: 8px; }
  .register-logo span { color: var(--accent); }
  .register-card h2 { font-family: var(--font-display); font-size: 1.6rem; font-weight: 800; text-align: center; margin-bottom: 6px; }
  .register-card .subtitle { text-align: center; color: var(--text-muted); font-size: 0.9rem; margin-bottom: 28px; }
  .form-group { margin-bottom: 18px; }
  .form-group label { display: block; font-weight: 600; font-size: 0.84rem; margin-bottom: 6px; color: var(--ink); }
  .form-group label span.req { color: #ef4444; margin-left: 2px; }
  .form-group input, .form-group select { width: 100%; padding: 11px 15px; border: 1px solid var(--border); border-radius: var(--radius-sm); background: var(--surface-2); font-family: var(--font-body); font-size: 0.92rem; color: var(--ink); transition: border-color .2s, box-shadow .2s; }
  .form-group input:focus, .form-group select:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-glow); }
  .btn-submit { width: 100%; padding: 14px; background: linear-gradient(135deg, var(--accent), var(--accent-dark)); color: #fff; border: none; border-radius: var(--radius-sm); font-family: var(--font-display); font-weight: 700; font-size: 1rem; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: all .2s; margin-top: 12px; }
  .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 8px 24px var(--accent-glow); }
  .register-footer { text-align: center; margin-top: 24px; font-size: 0.85rem; color: var(--text-muted); }
  .register-footer a { color: var(--accent); font-weight: 600; text-decoration: none; }
  .register-footer a:hover { text-decoration: underline; }
  @media (max-width: 576px) {
    .register-card { padding: 24px 20px; }
    .register-card h2 { font-size: 1.3rem; }
    .form-group input { padding: 10px 13px; font-size: 0.88rem; }
    .btn-submit { padding: 12px; font-size: 0.92rem; }
  }
</style>';

require_once __DIR__ . '/header.php';
?>

<main class="p-section" style="padding-top:120px; padding-bottom:60px; display:flex; justify-content:center;">

<div class="register-wrapper">
  <div class="register-card">
    <div class="register-logo">
      <img src="myassets/images/favicon.png" alt="Logo">
      <?php echo $seo_brand; ?><span>.</span>
    </div>
    <h2>Create Account</h2>
    <p class="subtitle">Start accepting UPI payments with instant onboarding</p>

    <form id="registerForm" method="POST" action="">
      <div class="row g-3">
        <div class="col-md-6">
          <div class="form-group">
            <label>Full Name <span class="req">*</span></label>
            <input type="text" name="name" id="regName" placeholder="John Doe" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label>Email Address <span class="req">*</span></label>
            <input type="email" name="email" id="regEmail" placeholder="john@example.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label>Mobile Number <span class="req">*</span></label>
            <input type="tel" name="mobile" id="regMobile" placeholder="10-digit mobile" maxlength="10" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)" value="<?php echo htmlspecialchars($_POST['mobile'] ?? ''); ?>" required>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label>Company / Shop Name <span class="req">*</span></label>
            <input type="text" name="company" id="regCompany" placeholder="Shop / Business Name" value="<?php echo htmlspecialchars($_POST['company'] ?? ''); ?>" required>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label>Aadhaar Number <span class="req">*</span></label>
            <input type="text" name="aadhaar" id="regAadhaar" placeholder="12-digit Aadhaar" maxlength="12" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,12)" value="<?php echo htmlspecialchars($_POST['aadhaar'] ?? ''); ?>" required>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label>PAN Card Number <span class="req">*</span></label>
            <input type="text" name="pan" id="regPan" placeholder="ABCDE1234F" maxlength="10" style="text-transform:uppercase;" value="<?php echo htmlspecialchars($_POST['pan'] ?? ''); ?>" required>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label>Area PIN Code <span class="req">*</span></label>
            <input type="text" name="pin" id="regPin" placeholder="6-digit PIN" maxlength="6" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,6)" value="<?php echo htmlspecialchars($_POST['pin'] ?? ''); ?>" required>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label>Location / Address <span class="req">*</span></label>
            <input type="text" name="location" id="regLocation" placeholder="City, State" value="<?php echo htmlspecialchars($_POST['location'] ?? ''); ?>" required>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label>Password <span class="req">*</span></label>
            <input type="password" name="password" id="regPassword" placeholder="Min. 8 characters" minlength="8" required>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label>Confirm Password <span class="req">*</span></label>
            <input type="password" name="confirm_password" id="regConfirm" placeholder="Re-enter password" minlength="8" required>
          </div>
        </div>
      </div>

      <?php if (isset($site_settings['recaptcha_site_key']) && !empty($site_settings['recaptcha_site_key'])): ?>
      <div class="form-group mt-3" style="display:flex; justify-content:center;">
        <div class="g-recaptcha" data-sitekey="<?php echo htmlspecialchars($site_settings['recaptcha_site_key']); ?>"></div>
      </div>
      <?php endif; ?>

      <button type="submit" name="register" class="btn-primary-p" style="width:100%; margin-top:16px;">
        Create Account <i class="fa-solid fa-arrow-right"></i>
      </button>
    </form>

    <div class="register-footer">
      Already have an account? <a href="auth/">Sign In</a>
    </div>
  </div>
</div>

<?php if (isset($site_settings['recaptcha_site_key']) && !empty($site_settings['recaptcha_site_key'])): ?>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<?php endif; ?>

<script>
<?php if (!empty($register_error)): ?>
  Swal.fire({ icon: 'error', title: 'Registration Failed', text: <?php echo json_encode($register_error); ?> });
<?php endif; ?>

<?php if (!empty($register_success)): ?>
  Swal.fire({ icon: 'success', title: 'Success!', text: <?php echo json_encode($register_success); ?>, confirmButtonText: 'Sign In Now' }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = 'auth/';
    }
  });
<?php endif; ?>

  document.getElementById('registerForm').addEventListener('submit', function(e) {
    var pw = document.getElementById('regPassword').value;
    var cp = document.getElementById('regConfirm').value;
    var aadhaar = document.getElementById('regAadhaar').value;
    var pan = document.getElementById('regPan').value;

    if (pw !== cp) {
      e.preventDefault();
      Swal.fire({ icon: 'error', title: 'Password Mismatch', text: 'Passwords do not match.' });
      return;
    }

    if (aadhaar.length !== 12) {
      e.preventDefault();
      Swal.fire({ icon: 'error', title: 'Invalid Aadhaar', text: 'Aadhaar Number must be exactly 12 digits.' });
      return;
    }

    if (pan.length !== 10) {
      e.preventDefault();
      Swal.fire({ icon: 'error', title: 'Invalid PAN', text: 'PAN Card Number must be exactly 10 characters.' });
      return;
    }
  });
</script>

</main>

<?php require_once __DIR__ . '/footer.php'; ?>


