<?php
/**
 * 404.php — Page Not Found (Index Design System)
 */
$page_title       = '404 - Page Not Found | UPI Gateway';
$page_description = 'The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.';
$page_keywords    = '404, page not found, upi gateway 404, error page';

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
    background: linear-gradient(135deg, var(--accent) 0%, #a855f7 50%, var(--accent-2) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 8px;
    letter-spacing: -0.04em;
    filter: drop-shadow(0 12px 24px rgba(79,53,243,0.25));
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
    border-color: var(--accent);
    box-shadow: 0 12px 32px rgba(79,53,243,0.12);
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
    color: var(--accent);
    flex-shrink: 0;
    transition: background 0.3s, color 0.3s;
  }
  .p-error-card:hover .p-error-card-icon {
    background: var(--accent);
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
  .p-error-search {
    max-width: 520px;
    margin: 28px auto 0;
  }
  .p-error-search .input-group {
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: 100px;
    padding: 6px 8px 6px 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.03);
    transition: border-color 0.2s, box-shadow 0.2s;
  }
  .p-error-search .input-group:focus-within {
    border-color: var(--accent);
    box-shadow: 0 0 0 4px var(--accent-glow);
  }
  .p-error-search input {
    border: none;
    background: transparent;
    font-family: var(--font-body);
    font-size: 0.95rem;
    outline: none;
    color: var(--ink);
    width: 100%;
  }
</style>';

require_once __DIR__ . '/header.php';
?>

<main class="p-error-hero">
  <div class="container text-center" data-aos="fade-up">
    <div class="p-section-tag" style="background: rgba(239,68,68,0.08); color:#ef4444; border-color: rgba(239,68,68,0.2);">
      <i class="fa-solid fa-circle-exclamation me-1"></i> Error 404
    </div>
    
    <h1 class="p-error-number">404</h1>
    <h2 style="font-size: clamp(1.6rem, 3.5vw, 2.4rem); font-weight:800; margin-bottom: 12px;">
      Oops! Page <span class="hi">Lost in Space</span>
    </h2>
    <p style="max-width: 540px; margin: 0 auto; font-size: 1.05rem;">
      We couldn't find the page you were looking for. It might have been moved, deleted, or never existed in the first place.
    </p>

    <!-- Search box -->
    <div class="p-error-search">
      <form action="docs" method="GET" onsubmit="event.preventDefault(); openSearch();">
        <div class="input-group align-items-center">
          <i class="fa-solid fa-magnifying-glass me-2" style="color:var(--text-muted);"></i>
          <input type="text" placeholder="Search documentation, guides, or features..." onclick="openSearch()">
          <button type="button" class="btn-primary-p" style="padding: 10px 22px; font-size:0.88rem;" onclick="openSearch()">
            Search
          </button>
        </div>
      </form>
    </div>

    <!-- Quick Action Buttons -->
    <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap mt-4">
      <a href="./" class="btn-primary-p">
        <i class="fa-solid fa-house"></i> Return Home
      </a>
      <button onclick="window.history.back()" class="btn-outline-p">
        <i class="fa-solid fa-arrow-left"></i> Go Back
      </button>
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

        <a href="docs" class="p-error-card">
          <div class="p-error-card-icon">
            <i class="fa-solid fa-code"></i>
          </div>
          <div>
            <h6>API Documentation</h6>
            <p>Developer integration guide</p>
          </div>
        </a>

        <a href="pricing" class="p-error-card">
          <div class="p-error-card-icon">
            <i class="fa-solid fa-tags"></i>
          </div>
          <div>
            <h6>Pricing & Plans</h6>
            <p>Explore 0% fee plans</p>
          </div>
        </a>

        <a href="faq" class="p-error-card">
          <div class="p-error-card-icon">
            <i class="fa-solid fa-circle-question"></i>
          </div>
          <div>
            <h6>Help & FAQ</h6>
            <p>Common questions & guide</p>
          </div>
        </a>

        <a href="contact" class="p-error-card">
          <div class="p-error-card-icon">
            <i class="fa-solid fa-headset"></i>
          </div>
          <div>
            <h6>Contact Support</h6>
            <p>Reach out to our team</p>
          </div>
        </a>

        <a href="auth/index" class="p-error-card">
          <div class="p-error-card-icon">
            <i class="fa-solid fa-right-to-bracket"></i>
          </div>
          <div>
            <h6>Merchant Login</h6>
            <p>Access your dashboard</p>
          </div>
        </a>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
