<?php
/**
 * about.php — About Us page (Index Design System)
 */
$page_title       = 'About Us — UPI Gateway | Our Mission & Vision';
$page_description = 'Learn about UPI Gateway, our mission to simplify UPI payments for businesses, and our vision for a seamless financial ecosystem.';
$page_keywords    = 'about us, UPI gateway, company mission, vision, payment gateway, UPI solutions, fintech';

require_once __DIR__ . '/header.php';
?>


<main>
  <section class="p-page-hero">
    <div class="container" data-aos="fade-up">
      <div class="p-section-tag">About Us</div>
      <h1>About <span class="hi"><?php echo $seo_brand; ?></span></h1>
      <p style="max-width:640px; font-size:1.1rem; margin-top:16px;">
        At <?php echo $seo_brand; ?>, we're empowering businesses across India with seamless, secure, and instant UPI payment solutions. Our mission is to bridge the gap between traditional payment methods and the digital future.
      </p>
    </div>
  </section>

  <section class="p-section">
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-6" data-aos="fade-up">
          <div class="p-section-tag">Our Purpose</div>
          <h2>Our <span class="hi">Mission</span></h2>
          <p style="margin-top:20px;">We believe that accepting digital payments should be effortless for every business, regardless of its size. Our platform is built on the principles of speed, reliability, and security. We strive to:</p>
          <ul style="list-style:none; padding:0; margin:24px 0 0; display:flex; flex-direction:column; gap:14px;">
            <li style="display:flex; align-items:flex-start; gap:12px; color:var(--text-muted);">
              <span style="color:var(--accent-2); font-weight:bold; flex-shrink:0;">✓</span> Enable instant UPI payment processing for merchants.
            </li>
            <li style="display:flex; align-items:flex-start; gap:12px; color:var(--text-muted);">
              <span style="color:var(--accent-2); font-weight:bold; flex-shrink:0;">✓</span> Provide robust APIs for easy integration into existing systems.
            </li>
            <li style="display:flex; align-items:flex-start; gap:12px; color:var(--text-muted);">
              <span style="color:var(--accent-2); font-weight:bold; flex-shrink:0;">✓</span> Ensure bank-grade security for all transactions and user data.
            </li>
            <li style="display:flex; align-items:flex-start; gap:12px; color:var(--text-muted);">
              <span style="color:var(--accent-2); font-weight:bold; flex-shrink:0;">✓</span> Offer transparent pricing and exceptional customer support.
            </li>
          </ul>
        </div>
        <div class="col-lg-6" data-aos="zoom-in-up">
          <div style="background:var(--surface-2); border:1px solid var(--border); border-radius:var(--radius-lg); padding:32px; text-align:center;">
            <img loading="lazy" src="myassets/images/card2.png" alt="Our Mission" style="width:100%; border-radius:12px;">
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="p-section" style="background:var(--surface-2);">
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-6 order-lg-2" data-aos="fade-up">
          <div class="p-section-tag">Looking Forward</div>
          <h2>Our <span class="hi">Vision</span></h2>
          <p style="margin-top:20px;">To be the leading UPI payment gateway in India, known for its innovation, reliability, and customer-centric approach. We envision a future where financial transactions are instantaneous, frictionless, and accessible to everyone, driving economic growth and digital inclusion.</p>
          <a href="register" class="btn-primary-p" style="margin-top:24px;">Join Our Journey <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="col-lg-6 order-lg-1" data-aos="zoom-in-up">
          <div style="background:#fff; border:1px solid var(--border); border-radius:var(--radius-lg); padding:32px; text-align:center;">
            <img loading="lazy" src="myassets/images/upi.svg" alt="Digital Payments Vision" style="width:80%; max-width:300px; margin:0 auto; filter:drop-shadow(0 16px 32px rgba(79,53,243,0.15));">
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="p-section">
    <div class="container">
      <div class="row g-5 align-items-center">
        <div class="col-lg-6" data-aos="fade-up">
          <div class="p-section-tag">Why Us</div>
          <h2>Why Choose <span class="hi"><?php echo $seo_brand; ?></span>?</h2>
          <p style="margin-top:20px;">We stand out from the crowd for several reasons:</p>
          <ul style="list-style:none; padding:0; margin:24px 0 0; display:flex; flex-direction:column; gap:12px;">
            <li style="display:flex; align-items:flex-start; gap:12px; color:var(--text-muted);">
              <span style="color:var(--accent); flex-shrink:0;"><i class="fa-solid fa-bolt"></i></span>
              <strong style="color:var(--ink);">Instant Settlements:</strong>&nbsp; Get your money faster with real-time settlement options.
            </li>
            <li style="display:flex; align-items:flex-start; gap:12px; color:var(--text-muted);">
              <span style="color:var(--accent); flex-shrink:0;"><i class="fa-solid fa-code"></i></span>
              <strong style="color:var(--ink);">Developer-Friendly APIs:</strong>&nbsp; Easy-to-integrate APIs with comprehensive docs.
            </li>
            <li style="display:flex; align-items:flex-start; gap:12px; color:var(--text-muted);">
              <span style="color:var(--accent); flex-shrink:0;"><i class="fa-solid fa-shield-halved"></i></span>
              <strong style="color:var(--ink);">Robust Security:</strong>&nbsp; PCI DSS compliant with advanced fraud detection.
            </li>
            <li style="display:flex; align-items:flex-start; gap:12px; color:var(--text-muted);">
              <span style="color:var(--accent); flex-shrink:0;"><i class="fa-solid fa-headset"></i></span>
              <strong style="color:var(--ink);">Dedicated Support:</strong>&nbsp; Our team is always ready to assist you.
            </li>
            <li style="display:flex; align-items:flex-start; gap:12px; color:var(--text-muted);">
              <span style="color:var(--accent); flex-shrink:0;"><i class="fa-solid fa-chart-line"></i></span>
              <strong style="color:var(--ink);">Scalable Solutions:</strong>&nbsp; Grow without worrying about payment infrastructure.
            </li>
          </ul>
        </div>
        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div style="background:var(--surface-2); border:1px solid var(--border); border-radius:var(--radius); padding:24px; text-align:center;" data-aos="zoom-in" data-aos-delay="0">
              <h2 style="color:var(--accent); margin-bottom:4px;">93k+</h2>
              <p style="font-size:0.85rem; margin:0;">Trusted Users</p>
            </div>
            <div style="background:var(--surface-2); border:1px solid var(--border); border-radius:var(--radius); padding:24px; text-align:center;" data-aos="zoom-in" data-aos-delay="100">
              <h2 style="color:var(--accent); margin-bottom:4px;">4.9/5</h2>
              <p style="font-size:0.85rem; margin:0;">User Rating</p>
            </div>
            <div style="background:var(--surface-2); border:1px solid var(--border); border-radius:var(--radius); padding:24px; text-align:center;" data-aos="zoom-in" data-aos-delay="200">
              <h2 style="color:var(--accent); margin-bottom:4px;">99%</h2>
              <p style="font-size:0.85rem; margin:0;">Uptime SLA</p>
            </div>
            <div style="background:var(--surface-2); border:1px solid var(--border); border-radius:var(--radius); padding:24px; text-align:center;" data-aos="zoom-in" data-aos-delay="300">
              <h2 style="color:var(--accent); margin-bottom:4px;">24/7</h2>
              <p style="font-size:0.85rem; margin:0;">Support</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="p-section" style="background:var(--ink); color:#fff; text-align:center;">
    <div class="container" data-aos="fade-up">
      <div class="p-section-tag" style="color:var(--accent-2); background:rgba(0,212,170,0.1); border-color:rgba(0,212,170,0.2);">Get Started</div>
      <h2 style="color:#fff;">Ready to Accept <span style="color:var(--accent-2);">UPI Payments</span>?</h2>
      <p style="color:rgba(255,255,255,0.6); max-width:500px; margin:16px auto 32px;">Join thousands of Indian businesses already using <?php echo $seo_brand; ?> for their payment needs.</p>
      <a href="register" class="btn-primary-p" style="background:var(--accent-2); color:var(--ink); box-shadow:0 4px 24px rgba(0,212,170,0.3);">Register Free Now <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
