<?php
/**
 * blog.php — Blog page (Index Design System)
 * Dynamically fetches real blog posts from database
 */
$page_title       = 'Blog — UPI Gateway | Latest News & Insights on UPI & Payments';
$page_description = 'Stay updated with the latest trends, news, and insights on UPI, digital payments, and the fintech landscape in India.';
$page_keywords    = 'blog, upi gateway, UPI news, payment trends, Indian fintech, digital payments';

require_once __DIR__ . '/header.php';

// Auto-create blog_posts table if missing
if (isset($conn) && $conn) {
    $conn->query("CREATE TABLE IF NOT EXISTS `blog_posts` (
      `id` INT(11) NOT NULL AUTO_INCREMENT,
      `slug` VARCHAR(255) NOT NULL,
      `title` VARCHAR(255) NOT NULL,
      `category` VARCHAR(100) NOT NULL DEFAULT 'Fintech',
      `excerpt` TEXT NOT NULL,
      `content` LONGTEXT NULL,
      `color` VARCHAR(50) NOT NULL DEFAULT '#4f35f3',
      `icon` VARCHAR(50) NOT NULL DEFAULT 'fa-newspaper',
      `created_at` DATE NOT NULL,
      PRIMARY KEY (`id`),
      UNIQUE KEY `slug` (`slug`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // Check if table is empty and seed real blog posts
    $chk = $conn->query("SELECT COUNT(*) AS total FROM `blog_posts`");
    $total = 0;
    if ($chk) {
        $r = $chk->fetch_assoc();
        $total = intval($r['total']);
    }

    if ($total == 0) {
        $seed_posts = [
            ['upi-revolutionizing-indian-payments', 'UPI: Revolutionizing Indian Digital Payments', 'UPI Trends', 'Discover how UPI has transformed India\'s payment landscape, making instant digital payments accessible to millions.', '#4f35f3', 'fa-bolt', '2024-02-15'],
            ['choosing-the-right-payment-gateway', 'Choosing the Right Payment Gateway for Your Business', 'Payments', 'Selecting a payment gateway is crucial. Learn key factors for smooth 0% fee transactions and business growth.', '#00d4aa', 'fa-credit-card', '2024-02-10'],
            ['indian-upi-gateway-advantages', 'The Advantages of a Dedicated UPI Gateway for Merchants', 'UPI Gateway', 'Explore the specific cost and operational benefits Indian businesses gain from dedicated UPI payment gateways.', '#f59e0b', 'fa-building-columns', '2024-02-05'],
            ['secure-transactions-with-upi-gateway', 'Ensuring Secure & Instant Transactions with UPI Gateway', 'Security', 'Security is paramount. Learn how our platform protects your payment callbacks, webhooks, and customer data.', '#10b981', 'fa-shield-halved', '2024-01-28'],
            ['api-integration-made-easy', 'API Integration Made Easy: A Developer\'s Complete Guide', 'Developers', 'Unlock instant payment callbacks with our simple, well-documented REST API. A complete guide for developers.', '#ef4444', 'fa-code', '2024-01-20'],
        ];

        $stmt = $conn->prepare("INSERT INTO `blog_posts` (`slug`, `title`, `category`, `excerpt`, `color`, `icon`, `created_at`) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            foreach ($seed_posts as $sp) {
                $stmt->bind_param("sssssss", $sp[0], $sp[1], $sp[2], $sp[3], $sp[4], $sp[5], $sp[6]);
                $stmt->execute();
            }
            $stmt->close();
        }
    }
}

// Fetch posts from database
$posts = [];
if (isset($conn) && $conn) {
    $res = $conn->query("SELECT * FROM `blog_posts` ORDER BY `id` DESC");
    if ($res) {
        while ($p = $res->fetch_assoc()) {
            $posts[] = $p;
        }
    }
}
?>

<style>
  .blog-banner-card {
    height: 180px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
    color: #ffffff;
    padding: 24px;
    text-align: center;
  }
  .blog-banner-card i {
    font-size: 4rem;
    opacity: 0.18;
    position: absolute;
    right: 16px;
    bottom: 10px;
    transform: rotate(-10deg);
  }
  .blog-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    overflow: hidden;
    height: 100%;
    display: flex;
    flex-direction: column;
    transition: all 0.3s var(--transition);
  }
  .blog-card:hover {
    transform: translateY(-4px);
    border-color: var(--accent);
    box-shadow: 0 12px 32px rgba(79,53,243,0.12);
  }
</style>

<main>
  <section class="p-page-hero">
    <div class="container text-center" data-aos="fade-up">
      <div class="p-section-tag">Insights & Updates</div>
      <h1>Our <span class="hi">Blog</span></h1>
      <p style="max-width:640px; margin:16px auto 0; font-size:1.1rem;">
        Stay updated with the latest trends, developer guides, and fintech insights on UPI & instant digital payments.
      </p>
    </div>
  </section>

  <section class="p-section">
    <div class="container">
      <div class="row g-4">
        <?php if (empty($posts)): ?>
          <div class="col-12 text-center py-5 text-muted">
            <i class="fa-regular fa-newspaper fa-3x mb-3 d-block"></i>
            <h4>No blog posts published yet.</h4>
          </div>
        <?php else: ?>
          <?php foreach ($posts as $post): 
            $color = $post['color'] ?? '#4f35f3';
            $icon  = $post['icon'] ?? 'fa-newspaper';
            $date  = date("M d, Y", strtotime($post['created_at']));
          ?>
          <div class="col-lg-4 col-md-6" data-aos="fade-up">
            <div class="blog-card">
              <div class="blog-banner-card" style="background: linear-gradient(135deg, <?= htmlspecialchars($color) ?>, #0f172a);">
                <i class="fa-solid <?= htmlspecialchars($icon) ?>"></i>
                <h4 style="font-family:var(--font-display); font-size:1.25rem; font-weight:800; text-shadow:0 2px 8px rgba(0,0,0,0.3); margin:0;">
                  <?= htmlspecialchars($post['title']) ?>
                </h4>
              </div>

              <div style="padding:24px; flex:1; display:flex; flex-direction:column;">
                <div style="display:flex; gap:8px; margin-bottom:12px; align-items:center;">
                  <span style="background:rgba(79,53,243,0.1); color:var(--accent); font-size:0.72rem; font-weight:700; padding:3px 12px; border-radius:100px;">
                    <?= htmlspecialchars($post['category']) ?>
                  </span>
                  <span style="font-size:0.8rem; color:var(--text-muted); ms-auto;">
                    <i class="fa-regular fa-calendar me-1"></i><?= $date ?>
                  </span>
                </div>

                <p style="color:var(--text-muted); font-size:0.9rem; line-height:1.6; margin-bottom:20px; flex:1;">
                  <?= htmlspecialchars($post['excerpt']) ?>
                </p>

                <div style="margin-top:auto;">
                  <a href="#" class="fw-bold" style="color:var(--accent); text-decoration:none; font-size:0.9rem;">
                    Read Article <i class="fa-solid fa-arrow-right ms-1"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <section class="p-section" style="background:var(--ink); color:#fff; text-align:center;">
    <div class="container" data-aos="fade-up">
      <div class="p-section-tag" style="color:var(--accent-2); background:rgba(0,212,170,0.1); border-color:rgba(0,212,170,0.2);">Stay Connected</div>
      <h2 style="color:#fff;">Never Miss an <span style="color:var(--accent-2);">Update</span></h2>
      <p style="color:rgba(255,255,255,0.6); max-width:500px; margin:16px auto 32px;">Follow our blog for the latest payment trends, API updates, and fintech insights.</p>
      <a href="register" class="btn-primary-p" style="background:var(--accent-2); color:var(--ink); box-shadow:0 4px 24px rgba(0,212,170,0.3);">Get Started Free <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
