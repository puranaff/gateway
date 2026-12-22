<?php
/**
 * contact.php — Contact Us page (Index Design System)
 * With form handler — submits to DB + admin notification
 */

if (!isset($conn) && file_exists(__DIR__ . '/config.php')) {
    require_once __DIR__ . '/config.php';
}

$form_submitted = false;
$form_success   = false;
$form_error     = '';
$reference_id   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    session_start();
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        $form_error = 'Invalid security token. Please refresh and try again.';
    } elseif (!empty($_POST['website'])) {
        $form_error = 'Spam detected.';
    } else {
        $name    = trim(htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8'));
        $email   = trim(htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8'));
        $subject = trim(htmlspecialchars($_POST['subject'] ?? '', ENT_QUOTES, 'UTF-8'));
        $message = trim(htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES, 'UTF-8'));

        if (empty($name) || empty($email) || empty($subject) || empty($message)) {
            $form_error = 'All fields are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $form_error = 'Invalid email address.';
        } elseif (strlen($message) < 10) {
            $form_error = 'Message must be at least 10 characters long.';
        } else {
            $reference_id = 'CNT-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));

            $create_table = "CREATE TABLE IF NOT EXISTS `contact_messages` (
              `id` int(11) NOT NULL AUTO_INCREMENT,
              `reference_id` varchar(50) NOT NULL,
              `name` varchar(150) NOT NULL,
              `email` varchar(150) NOT NULL,
              `subject` varchar(255) NOT NULL,
              `message` text NOT NULL,
              `ip_address` varchar(50) NOT NULL,
              `user_agent` varchar(255) NOT NULL,
              `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

            if (isset($conn) && $conn instanceof mysqli) {
                $conn->query($create_table);
                $stmt = $conn->prepare("INSERT INTO `contact_messages` (`reference_id`, `name`, `email`, `subject`, `message`, `ip_address`, `user_agent`) VALUES (?, ?, ?, ?, ?, ?, ?)");
                if ($stmt) {
                    $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
                    $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
                    $stmt->bind_param("sssssss", $reference_id, $name, $email, $subject, $message, $ip, $ua);
                    if ($stmt->execute()) {
                        $form_success   = true;
                        $form_submitted = true;
                        if (file_exists(__DIR__ . '/admin_notifier.php')) {
                            require_once __DIR__ . '/admin_notifier.php';
                            send_admin_notification(
                                "New Contact Message [" . $reference_id . "] - " . $subject,
                                "Reference ID: " . $reference_id . "\nName: " . $name . "\nEmail: " . $email . "\n\nMessage:\n" . $message
                            );
                        }
                    } else {
                        $form_error = 'Failed to save message. Please try again.';
                    }
                    $stmt->close();
                }
            } else {
                $form_error = 'Database connection not available.';
            }
        }
    }
}

if (!isset($_SESSION)) { session_start(); }
if (!isset($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }

$seo_brand   = isset($site_settings['brand_name']) ? htmlspecialchars($site_settings['brand_name'], ENT_QUOTES, 'UTF-8') : 'UPI Gateway';
$seo_logo    = isset($site_settings['logo_url']) ? $site_settings['logo_url'] : 'myassets/images/favicon.png';
$seo_support = isset($site_settings['support_email']) ? htmlspecialchars($site_settings['support_email'], ENT_QUOTES, 'UTF-8') : 'support@noobvellen.in';

$page_title       = 'Contact Us — UPI Gateway';
$page_description = "Get in touch with UPI Gateway. We're here to help with any questions about our UPI payment gateway.";
$page_keywords    = 'contact, support, upi gateway, UPI payment help';

require_once __DIR__ . '/header.php';
?>


<main>
  <section class="p-page-hero">
    <div class="container" data-aos="fade-up">
      <div class="p-section-tag">Get In Touch</div>
      <h1>Contact <span class="hi">Us</span></h1>
      <p style="max-width:560px; font-size:1.1rem; margin-top:16px;">Have questions or need help? We're here to assist you. Reach out and we'll get back within 24 hours.</p>
    </div>
  </section>

  <section class="p-section">
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-5" data-aos="fade-up">
          <div class="p-section-tag">Contact Info</div>
          <h2>Let's <span class="hi">Talk</span></h2>
          <p style="margin-top:16px; color:var(--text-muted);">Our team is ready to answer your questions about our UPI payment gateway, API integration, pricing, and more.</p>

          <div style="display:flex; flex-direction:column; gap:16px; margin-top:32px;">
            <div style="display:flex; align-items:center; gap:14px; padding:16px; background:var(--surface-2); border-radius:var(--radius); border:1px solid var(--border);">
              <div style="width:44px;height:44px; border-radius:10px; background:var(--accent-glow); display:flex; align-items:center; justify-content:center; color:var(--accent); flex-shrink:0;">
                <i class="fa-solid fa-envelope"></i>
              </div>
              <div><strong style="color:var(--ink);">Email</strong><br><span style="color:var(--text-muted); font-size:0.9rem;"><?= $seo_support ?></span></div>
            </div>
            <div style="display:flex; align-items:center; gap:14px; padding:16px; background:var(--surface-2); border-radius:var(--radius); border:1px solid var(--border);">
              <div style="width:44px;height:44px; border-radius:10px; background:rgba(0,212,170,0.15); display:flex; align-items:center; justify-content:center; color:var(--accent-2); flex-shrink:0;">
                <i class="fa-solid fa-headset"></i>
              </div>
              <div><strong style="color:var(--ink);">Support Hours</strong><br><span style="color:var(--text-muted); font-size:0.9rem;">Mon - Sat, 9 AM - 9 PM IST</span></div>
            </div>
            <div style="display:flex; align-items:center; gap:14px; padding:16px; background:var(--surface-2); border-radius:var(--radius); border:1px solid var(--border);">
              <div style="width:44px;height:44px; border-radius:10px; background:rgba(245,158,11,0.15); display:flex; align-items:center; justify-content:center; color:#f59e0b; flex-shrink:0;">
                <i class="fa-solid fa-bolt"></i>
              </div>
              <div><strong style="color:var(--ink);">Response Time</strong><br><span style="color:var(--text-muted); font-size:0.9rem;">Within 24 hours</span></div>
            </div>
          </div>
        </div>

        <div class="col-lg-7" data-aos="fade-up" data-aos-delay="100">
          <?php if ($form_success): ?>
          <div style="background:var(--surface-2); border:1px solid var(--accent-2); border-radius:var(--radius-lg); padding:40px; text-align:center;">
            <i class="fa-solid fa-circle-check" style="font-size:3rem; color:var(--accent-2);"></i>
            <h3 style="font-family:var(--font-display); margin-top:16px;">Message Sent!</h3>
            <p style="color:var(--text-muted);">Thank you for contacting us. Your reference ID is <strong><?= $reference_id ?></strong>. We'll get back to you soon.</p>
          </div>
          <?php else: ?>
          <?php if ($form_error): ?>
          <div style="background:rgba(239,68,68,0.08); border:1px solid #ef4444; border-radius:var(--radius); padding:14px 18px; margin-bottom:20px; color:#ef4444; font-weight:500;">
            <i class="fa-solid fa-circle-exclamation"></i> <?= $form_error ?>
          </div>
          <?php endif; ?>

          <form method="POST" style="background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:32px;">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            <input type="text" name="website" style="display:none;" tabindex="-1" autocomplete="off">
            <div class="row g-3">
              <div class="col-md-6">
                <label style="font-weight:600; font-size:0.85rem; color:var(--ink); margin-bottom:6px; display:block;">Full Name *</label>
                <input type="text" name="name" required class="form-control" style="padding:12px 16px; border-radius:var(--radius-sm); border:1px solid var(--border); background:var(--surface-2); color:var(--ink); width:100%;" placeholder="John Doe">
              </div>
              <div class="col-md-6">
                <label style="font-weight:600; font-size:0.85rem; color:var(--ink); margin-bottom:6px; display:block;">Email Address *</label>
                <input type="email" name="email" required class="form-control" style="padding:12px 16px; border-radius:var(--radius-sm); border:1px solid var(--border); background:var(--surface-2); color:var(--ink); width:100%;" placeholder="john@example.com">
              </div>
              <div class="col-12">
                <label style="font-weight:600; font-size:0.85rem; color:var(--ink); margin-bottom:6px; display:block;">Subject *</label>
                <input type="text" name="subject" required class="form-control" style="padding:12px 16px; border-radius:var(--radius-sm); border:1px solid var(--border); background:var(--surface-2); color:var(--ink); width:100%;" placeholder="How can we help?">
              </div>
              <div class="col-12">
                <label style="font-weight:600; font-size:0.85rem; color:var(--ink); margin-bottom:6px; display:block;">Message *</label>
                <textarea name="message" required rows="5" class="form-control" style="padding:12px 16px; border-radius:var(--radius-sm); border:1px solid var(--border); background:var(--surface-2); color:var(--ink); width:100%; resize:vertical;" placeholder="Tell us more about your query..."></textarea>
              </div>
              <div class="col-12">
                <button type="submit" name="contact_submit" class="btn-primary-p" style="padding:14px 32px;">
                  Send Message <i class="fa-solid fa-paper-plane"></i>
                </button>
              </div>
            </div>
          </form>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
