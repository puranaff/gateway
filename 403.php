<?php
/**
 * 403.php — Access Denied (Index Design System)
 */
$page_title       = '403 - Access Denied | UPI Gateway';
$page_description = 'You do not have permission to access this resource or page.';
$page_keywords    = '403, forbidden, access denied, upi gateway 403';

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
    background: linear-gradient(135deg, #f59e0b 0%, #ef4444 50%, #dc2626 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 8px;
    letter-spacing: -0.04em;
    filter: drop-shadow(0 12px 24px rgba(239,68,68,0.25));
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
    border-color: #ef4444;
    box-shadow: 0 12px 32px rgba(239,68,68,0.12);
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
    color: #ef4444;
    flex-shrink: 0;
    transition: background 0.3s, color 0.3s;
  }
  .p-error-card:hover .p-error-card-icon {
    background: #ef4444;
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
    <div class="p-section-tag" style="background: rgba(239,68,68,0.08); color:#ef4444; border-color: rgba(239,68,68,0.2);">
      <i class="fa-solid fa-lock me-1"></i> Error 403
    </div>
    
    <h1 class="p-error-number">403</h1>
    <h2 style="font-size: clamp(1.6rem, 3.5vw, 2.4rem); font-weight:800; margin-bottom: 12px;">
      Access <span style="color:#ef4444;">Restricted</span>
    </h2>
    <p style="max-width: 540px; margin: 0 auto; font-size: 1.05rem;">
      You don't have the necessary permissions to access this area. If you believe this is an error, please log in with an authorized account or contact support.
    </p>

    <!-- Quick Action Buttons -->
    <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap mt-4">
      <a href="auth/index" class="btn-primary-p" style="background:#ef4444; box-shadow:0 4px 24px rgba(239,68,68,0.3);">
        <i class="fa-solid fa-right-to-bracket"></i> Login to Dashboard
      </a>
      <a href="./" class="btn-outline-p">
        <i class="fa-solid fa-house"></i> Return Home
      </a>
    </div>

    <!-- Alternative Destination Cards -->
    <div class="d-flex justify-content-center">
      <div class="p-error-card-grid">
        <a href="auth/index" class="p-error-card">
          <div class="p-error-card-icon">
            <i class="fa-solid fa-user-shield"></i>
          </div>
          <div>
            <h6>Account Login</h6>
            <p>Sign in with proper credentials</p>
          </div>
        </a>

        <a href="register" class="p-error-card">
          <div class="p-error-card-icon">
            <i class="fa-solid fa-user-plus"></i>
          </div>
          <div>
            <h6>Create Account</h6>
            <p>Register a merchant account</p>
          </div>
        </a>

        <a href="contact" class="p-error-card">
          <div class="p-error-card-icon">
            <i class="fa-solid fa-headset"></i>
          </div>
          <div>
            <h6>Contact Support</h6>
            <p>Request permissions or help</p>
          </div>
        </a>

        <a href="./" class="p-error-card">
          <div class="p-error-card-icon">
            <i class="fa-solid fa-house"></i>
          </div>
          <div>
            <h6>Homepage</h6>
            <p>Back to starting page</p>
          </div>
        </a>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
