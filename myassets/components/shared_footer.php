<?php
/**
 * COMPONENT: shared_footer.php
 * Reusable footer + scroll-to-top button + JS scripts for all public pages.
 * Usage: include 'myassets/components/shared_footer.php';
 * Requires: $seo_brand, $seo_logo, $seo_whatsapp, $is_crawler to be set before inclusion.
 */
if (!isset($seo_brand))    $seo_brand    = 'UPI Gateway';
if (!isset($seo_logo))     $seo_logo     = 'myassets/images/favicon.png';
if (!isset($seo_whatsapp)) $seo_whatsapp = '';
if (!isset($is_crawler))   $is_crawler   = false;
?>
<footer class="p-footer" id="contact">
  <div class="container">
    <div class="p-footer-grid">
      <div class="p-footer-about">
        <div class="p-footer-logo">
          <a href="./" class="p-logo-wrapper">
            <img loading="lazy" src="<?php echo htmlspecialchars($seo_logo); ?>" alt="<?php echo htmlspecialchars($seo_brand); ?> Logo">
          </a>
        </div>
        <p class="p-footer-desc">Free <?php echo htmlspecialchars($seo_brand); ?> Payment API in India with 0% transaction charges. Accept payments online via UPI QR — fast, secure, and completely free.</p>
        <?php if (!empty($seo_whatsapp)): ?>
        <div class="p-footer-social">
          <a href="https://wa.me/91<?php echo $seo_whatsapp; ?>" target="_blank" rel="noopener noreferrer" class="p-social-link" aria-label="WhatsApp">
            <i class="fa-brands fa-whatsapp"></i>
          </a>
        </div>
        <?php endif; ?>
      </div>
      <div class="p-footer-col">
        <h5 class="p-footer-title"><i class="fa-solid fa-phone"></i> Contact Us</h5>
        <ul class="p-footer-links">
          <?php if (!empty($seo_whatsapp)): ?>
          <li>
            <a href="https://wa.me/91<?php echo $seo_whatsapp; ?>" target="_blank" rel="noopener noreferrer" class="p-footer-link p-whatsapp-btn">
              <i class="fa-brands fa-whatsapp"></i>
              <span>+91 <?php echo $seo_whatsapp; ?></span>
            </a>
          </li>
          <?php endif; ?>
          <li>
            <a href="docs" class="p-footer-link">
              <i class="fa-solid fa-book"></i>
              <span>API Documentation</span>
            </a>
          </li>
          <li>
            <a href="#" class="p-footer-link">
              <i class="fa-solid fa-lock"></i>
              <span>Privacy Policy</span>
            </a>
          </li>
          <li>
            <a href="#" class="p-footer-link">
              <i class="fa-solid fa-file-contract"></i>
              <span>Terms &amp; Conditions</span>
            </a>
          </li>
        </ul>
      </div>
      <div class="p-footer-col">
        <h5 class="p-footer-title"><i class="fa-solid fa-right-to-bracket"></i> Get Started</h5>
        <div class="p-footer-cta-card">
          <div class="p-cta-content">
            <h6>Ready to supercharge your business?</h6>
            <p>Start using <?php echo htmlspecialchars($seo_brand); ?> today and leverage powerful payment solutions.</p>
          </div>
          <div class="p-footer-cta-btns">
            <a href="auth/index" class="p-cta-btn p-cta-login">
              <i class="fa-solid fa-user"></i>
              <div class="p-cta-text">
                <span class="p-cta-label">Existing user?</span>
                <span class="p-cta-action">Login to Dashboard</span>
              </div>
            </a>
            <a href="register" class="p-cta-btn p-cta-register">
              <i class="fa-solid fa-user-plus"></i>
              <div class="p-cta-text">
                <span class="p-cta-label">New here?</span>
                <span class="p-cta-action">Register for Free</span>
              </div>
            </a>
          </div>
        </div>
      </div>
    </div>
    <div class="p-footer-divider"></div>
    <div class="p-footer-bottom">
      <p class="p-copyright">Copyright &copy; <script>document.write(new Date().getFullYear())</script> <?php echo htmlspecialchars($seo_brand); ?> Payment. All Rights Reserved.</p>
      <p class="p-made-in-india">
        Made with ❤️ in India
        <img loading="lazy" src="https://upload.wikimedia.org/wikipedia/commons/4/41/Flag_of_India.svg" alt="India Flag" class="p-india-flag">
      </p>
    </div>
  </div>
</footer>

<button class="p-scroll-top" id="scrollTop" onclick="window.scrollTo({top:0,behavior:'smooth'})" aria-label="Scroll to top">
  <i class="fa-solid fa-arrow-up"></i>
</button>

<script src="myassets/js/bootstrap.min.js"></script>
<script src="myassets/js/jquery.js"></script>
<script src="myassets/js/aos.js"></script>

<?php if (!$is_crawler): ?>
<script disable-devtool-auto="" src="common/disable-devtool.js" data-url="https://www.google.com/"></script>
<?php endif; ?>

<script>
  // ---- AOS Init ----
  AOS.init({ duration: 700, once: true, easing: 'ease-out-cubic' });

  // ---- Navbar scroll ----
  const navbar = document.getElementById('pNavbar');
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 40);
    document.getElementById('scrollTop').classList.toggle('visible', window.scrollY > 400);
  });

  // ---- Aside ----
  function openAside() { 
    document.getElementById('pAside').classList.add('open'); 
    document.body.style.overflow = 'hidden';
  }
  function closeAside() { 
    document.getElementById('pAside').classList.remove('open'); 
    document.body.style.overflow = '';
  }

  // ---- Search Modal ----
  function openSearch() {
    document.getElementById('searchModal').classList.add('open');
    document.body.style.overflow = 'hidden';
    setTimeout(() => document.getElementById('searchInput').focus(), 100);
  }
  function closeSearch(e) {
    if (!e || e.target === document.getElementById('searchModal') || e.target.classList.contains('p-search-close')) {
      document.getElementById('searchModal').classList.remove('open');
      document.body.style.overflow = '';
    }
  }

  // Close modals on Escape key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeAside();
      closeSearch();
    }
  });
</script>
