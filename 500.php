<?php
/**
 * 500.php — Internal Server Error (Index Design System)
 */
$page_title       = '500 - Server Error | UPI Gateway';
$page_description = 'Something went wrong on our end. Our technical team has been notified.';
$page_keywords    = '500, server error, upi gateway 500, error page';

$extra_head = '<style>
  .p-error-hero {
    padding: 130px 0 80px;
    min-height: 80vh;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
  }
  .p-error-number {
    font-family: var(--font-display);
    font-size: clamp(5rem, 15vw, 10rem);
    font-weight: 900;
    line-height: 1;
    background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #d946ef 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 8px;
    letter-spacing: -0.04em;
    filter: drop-shadow(0 12px 24px rgba(99,102,241,0.25));
    animation: floatGlow 4s ease-in-out infinite alternate;
  }
  @keyframes floatGlow {
    0% { transform: translateY(0) scale(1); }
    100% { transform: translateY(-10px) scale(1.02); }
  }
  .p-error-card-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 16px;
    margin-top: 40px;
    width: 100%;
    max-width: 900px;
  }
  .p-error-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 20px;
    text-align: left;
    transition: all 0.3s var(--transition);
    display: flex;
    align-items: center;
    gap: 16px;
    text-decoration: none;
    color: var(--ink);
  }
  .p-error-card:hover {
    transform: translateY(-4px);
    border-color: #8b5cf6;
    box-shadow: 0 12px 32px rgba(139,92,246,0.12);
  }
  .p-error-card-icon {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    background: var(--surface-2);
    border: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    color: #8b5cf6;
    flex-shrink: 0;
    transition: background 0.3s, color 0.3s;
  }
  .p-error-card:hover .p-error-card-icon {
    background: #8b5cf6;
    color: #ffffff;
  }
  .p-error-card h6 {
    font-family: var(--font-display);
    font-weight: 700;
    font-size: 0.95rem;
    margin-bottom: 2px;
  }
  .p-error-card p {
    font-size: 0.8rem;
    margin: 0;
    color: var(--text-muted);
  }
</style>';

require_once __DIR__ . '/header.php';
?>

<main class="p-error-hero">
  <div class="container text-center" data-aos="fade-up">
    <div class="p-section-tag" style="background: rgba(139,92,246,0.08); color:#8b5cf6; border-color: rgba(139,92,246,0.2);">
      <i class="fa-solid fa-server me-1"></i> Error 500
    </div>
    
    <h1 class="p-error-number">500</h1>
    <h2 style="font-size: clamp(1.6rem, 3.5vw, 2.4rem); font-weight:800; margin-bottom: 12px;">
      Internal <span style="color:#8b5cf6;">Server Error</span>
    </h2>
    <p style="max-width: 540px; margin: 0 auto; font-size: 1.05rem;">
      Something unexpected happened on our server. Please try refreshing the page or check back in a few moments.
    </p>

    <!-- Quick Action Buttons -->
    <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap mt-4">
      <button onclick="window.location.reload()" class="btn-primary-p" style="background:#8b5cf6; box-shadow:0 4px 24px rgba(139,92,246,0.3);">
        <i class="fa-solid fa-rotate-right"></i> Refresh Page
      </button>
      <a href="./" class="btn-outline-p">
        <i class="fa-solid fa-house"></i> Return Home
      </a>
    </div>

    <!-- Alternative Destination Cards -->
    <div class="d-flex justify-content-center">
      <div class="p-error-card-grid">
        <a href="./" class="p-error-card">
          <div class="p-error-card-icon">
            <i class="fa-solid fa-house"></i>
          </div>
          <div>
            <h6>Homepage</h6>
            <p>Back to starting page</p>
          </div>
        </a>

        <a href="faq" class="p-error-card">
          <div class="p-error-card-icon">
            <i class="fa-solid fa-circle-question"></i>
          </div>
          <div>
            <h6>System FAQ</h6>
            <p>Check common solutions</p>
          </div>
        </a>

        <a href="contact" class="p-error-card">
          <div class="p-error-card-icon">
            <i class="fa-solid fa-headset"></i>
          </div>
          <div>
            <h6>Contact Support</h6>
            <p>Report this issue to us</p>
          </div>
        </a>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
