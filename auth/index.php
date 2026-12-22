<?php
/**
 * auth/index.php — Login Page (Index Design System)
 * Clean, accessible login with Syne + DM Sans fonts, accent #4f35f3
 */
session_start();
include 'function.php';

$login_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $mobile   = trim($_POST['mobile'] ?? '');
    $password = $_POST['password'] ?? '';
    if (empty($mobile) || empty($password)) {
        $login_error = 'Please enter both mobile number and password.';
    } else {
        $stmt = ($conn && $conn instanceof mysqli) ? $conn->prepare("SELECT * FROM users WHERE mobile = ? LIMIT 1") : false;
        if ($stmt) {
            $stmt->bind_param("s", $mobile);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result && $result->num_rows === 1) {
                $user = $result->fetch_assoc();
                if (password_verify($password, $user['password'])) {
                    $_SESSION['username'] = $user['mobile'];
                    $_SESSION['user_id'] = $user['id'];
                    header("Location: dashboard");
                    exit;
                } else { $login_error = 'Invalid password.'; }
            } else { $login_error = 'Account not found.'; }
            $stmt->close();
        } else {
            $login_error = 'Database connection error. Please try again later.';
        }
    }
}

$page_title       = 'Login | UPI Gateway';
$page_description = 'Sign in to your merchant dashboard to manage UPI payments and settings.';
$page_keywords    = 'login, merchant login, upi gateway sign in, merchant dashboard';

$extra_head = '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
  .login-card {
    width: 100%; max-width: 440px; margin: 0 auto; background: var(--surface);
    border: 1px solid var(--border); border-radius: var(--radius-lg);
    padding: 36px 32px; box-shadow: 0 8px 40px rgba(79,53,243,.08);
  }
  .brand-area { display: flex; align-items: center; gap: 12px; margin-bottom: 28px; justify-content: center; }
  .brand-area img { width: 44px; height: 44px; border-radius: 12px; border: 2px solid var(--accent-glow); }
  .brand-area .bname { font-family: var(--font-display); font-size: 1.3rem; font-weight: 700; }
  .brand-area .bname i { color: var(--accent); font-style: normal; }
  .login-card h2 { font-family: var(--font-display); font-size: 1.5rem; font-weight: 800; text-align: center; margin-bottom: 4px; }
  .subtitle { text-align: center; color: var(--text-muted); font-size: .9rem; margin-bottom: 28px; }
  .fg { margin-bottom: 18px; }
  .fg label { display: block; font-weight: 600; font-size: .84rem; margin-bottom: 6px; }
  .fw { position: relative; }
  .fi { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 1rem; pointer-events: none; transition: color .2s; }
  .fi2 { width: 100%; padding: 12px 16px 12px 42px; border: 1px solid var(--border); border-radius: var(--radius-sm); background: var(--surface-2); font-family: var(--font-body); font-size: .95rem; color: var(--ink); transition: all .2s; outline: none; }
  .fi2:focus { border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-glow); }
  .fi2::placeholder { color: var(--text-muted); }
  .fw:focus-within .fi { color: var(--accent); }
  .pwd-tgl { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: var(--text-muted); font-size: 1rem; padding: 4px; transition: color .2s; }
  .pwd-tgl:hover { color: var(--accent); }
  .err { background: rgba(239,68,68,.08); border: 1px solid #ef4444; border-radius: var(--radius-sm); padding: 12px 16px; color: #ef4444; font-weight: 500; font-size: .88rem; margin-bottom: 18px; display: flex; align-items: center; gap: 8px; }
  .btn-sub { width: 100%; padding: 14px; background: linear-gradient(135deg, var(--accent), var(--accent-dark)); color: #fff; border: none; border-radius: var(--radius-sm); font-family: var(--font-display); font-weight: 700; font-size: 1rem; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: all .2s; margin-top: 6px; box-shadow: 0 4px 20px var(--accent-glow); }
  .btn-sub:hover { transform: translateY(-2px); box-shadow: 0 8px 32px rgba(79,53,243,.32); }
  .login-foot { text-align: center; margin-top: 24px; font-size: .85rem; color: var(--text-muted); }
  .login-foot a { color: var(--accent); font-weight: 600; text-decoration: none; }
  .login-foot a:hover { text-decoration: underline; }
</style>';

require_once __DIR__ . '/../header.php';
?>

<main class="p-section" style="padding-top:120px; padding-bottom:60px; display:flex; justify-content:center;">
  <div class="login-card">

    <div class="brand-area">
      <img src="<?= htmlspecialchars($seo_logo_src) ?>" alt="Logo">
      <div class="bname"><?= $seo_brand ?><i>.</i></div>
    </div>
    <h2>Welcome Back 👋</h2>
    <p class="subtitle">Sign in to your merchant dashboard</p>

    <?php if ($login_error): ?>
    <div class="err"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($login_error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="fg">
        <label>Mobile Number</label>
        <div class="fw">
          <i class="fa-solid fa-mobile-screen fi"></i>
          <input type="text" name="mobile" class="fi2" placeholder="Enter your mobile number" required autofocus>
        </div>
      </div>
      <div class="fg">
        <label>Password</label>
        <div class="fw">
          <i class="fa-solid fa-lock fi"></i>
          <input type="password" name="password" id="lpwd" class="fi2" placeholder="Enter your password" required>
          <button type="button" class="pwd-tgl" onclick="(function(){var p=document.getElementById('lpwd'),i=document.getElementById('picon');if(p.type==='password'){p.type='text';i.className='fa-solid fa-eye-slash'}else{p.type='password';i.className='fa-solid fa-eye'}})()" aria-label="Toggle password">
            <i class="fa-solid fa-eye" id="picon"></i>
          </button>
        </div>
      </div>
      <button type="submit" name="login" class="btn-primary-p" style="width:100%; margin-top:10px;">Sign In <i class="fa-solid fa-arrow-right"></i></button>
    </form>

    <div class="login-foot">
      <a href="../forgot-password">Forgot Password?</a> &nbsp;|&nbsp;
      <a href="../register">Create Account</a>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/../footer.php'; ?>

