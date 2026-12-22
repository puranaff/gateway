<?php
/**
 * footer.php — Global Footer for all public facing pages
 */
if (!isset($seo_brand))    $seo_brand    = 'UPI Gateway';
if (!isset($seo_logo))     $seo_logo     = 'myassets/images/favicon.png';
if (!isset($seo_whatsapp)) $seo_whatsapp = '';
if (!isset($is_crawler))   $is_crawler   = false;

if (!isset($rel_path)) {
    $project_root = str_replace('\\', '/', realpath(__DIR__));
    $script_dir = str_replace('\\', '/', realpath(dirname($_SERVER['SCRIPT_FILENAME'] ?? __FILE__)));
    $rel_path = '';
    if ($script_dir && strpos($script_dir, $project_root) === 0) {
        $sub = trim(substr($script_dir, strlen($project_root)), '/\\');
        if ($sub !== '') {
            $depth = count(array_filter(explode('/', str_replace('\\', '/', $sub))));
            $rel_path = str_repeat('../', $depth);
        }
    }
}
$seo_logo_src = (preg_match('~^(https?://|/)~i', $seo_logo)) ? $seo_logo : $rel_path . $seo_logo;
?>
<footer class="p-footer" id="contact">
  <div class="container">
    <div class="p-footer-grid">
      <div class="p-footer-about">
        <div class="p-footer-logo">
          <a href="<?php echo $rel_path; ?>./" class="p-logo-wrapper">
            <img loading="lazy" src="<?php echo htmlspecialchars($seo_logo_src); ?>" alt="<?php echo htmlspecialchars($seo_brand); ?> Logo">
          </a>
        </div>
        <p class="p-footer-desc">Free <?php echo htmlspecialchars($seo_brand); ?> Payment API in India with 0% transaction charges. Accept payments online via UPI QR — fast, secure, and completely free.</p>
        <?php if (!empty($seo_whatsapp)): ?>
        <div class="p-footer-social">
          <a href="https://wa.me/91<?php echo htmlspecialchars($seo_whatsapp); ?>" target="_blank" rel="noopener noreferrer" class="p-social-link" aria-label="WhatsApp">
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
            <a href="https://wa.me/91<?php echo htmlspecialchars($seo_whatsapp); ?>" target="_blank" rel="noopener noreferrer" class="p-footer-link p-whatsapp-btn">
              <i class="fa-brands fa-whatsapp"></i>
              <span>+91 <?php echo htmlspecialchars($seo_whatsapp); ?></span>
            </a>
          </li>
          <?php endif; ?>
          <li>
            <a href="<?php echo $rel_path; ?>docs" class="p-footer-link">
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
            <a href="<?php echo $rel_path; ?>auth/index" class="p-cta-btn p-cta-login">
              <i class="fa-solid fa-user"></i>
              <div class="p-cta-text">
                <span class="p-cta-label">Existing user?</span>
                <span class="p-cta-action">Login to Dashboard</span>
              </div>
            </a>
            <a href="<?php echo $rel_path; ?>register" class="p-cta-btn p-cta-register">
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

<script src="<?php echo $rel_path; ?>myassets/js/bootstrap.min.js"></script>
<script src="<?php echo $rel_path; ?>myassets/js/jquery.js"></script>
<script src="<?php echo $rel_path; ?>myassets/js/aos.js"></script>

<?php if (!$is_crawler): ?>
<script disable-devtool-auto="" src="<?php echo $rel_path; ?>common/disable-devtool.js" data-url="https://www.google.com/"></script>
<?php endif; ?>

<script>
  // ---- AOS Init ----
  if (typeof AOS !== 'undefined') {
    AOS.init({ duration: 700, once: true, easing: 'ease-out-cubic' });
  }

  // ---- Navbar scroll ----
  const navbar = document.getElementById('pNavbar');
  const scrollTopBtn = document.getElementById('scrollTop');
  if (navbar || scrollTopBtn) {
    window.addEventListener('scroll', () => {
      if (navbar) navbar.classList.toggle('scrolled', window.scrollY > 40);
      if (scrollTopBtn) scrollTopBtn.classList.toggle('visible', window.scrollY > 400);
    });
  }

  // ---- Aside ----
  function openAside() { 
    const pAside = document.getElementById('pAside');
    if (pAside) pAside.classList.add('open'); 
    document.body.style.overflow = 'hidden';
  }
  function closeAside() { 
    const pAside = document.getElementById('pAside');
    if (pAside) pAside.classList.remove('open'); 
    document.body.style.overflow = '';
  }

  // ---- Search Modal ----
  function openSearch() {
    const searchModal = document.getElementById('searchModal');
    if (searchModal) searchModal.classList.add('open');
    document.body.style.overflow = 'hidden';
    const input = document.getElementById('searchInput');
    if (input) setTimeout(() => input.focus(), 100);
  }
  function closeSearch(e) {
    const searchModal = document.getElementById('searchModal');
    if (!e || (searchModal && e.target === searchModal) || (e.target && e.target.classList.contains('p-search-close'))) {
      if (searchModal) searchModal.classList.remove('open');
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

  // ---- Accordion ----
  function toggleAcc(btn) {
    const item = btn.closest('.p-acc-item');
    if (!item) return;
    const body = item.querySelector('.p-acc-body');
    const inner = item.querySelector('.p-acc-body-inner');
    const isOpen = item.classList.contains('open');
    
    if (isOpen) {
      item.classList.remove('open');
      if (body) body.style.maxHeight = '0';
    } else {
      document.querySelectorAll('.p-acc-item.open').forEach(i => {
        i.classList.remove('open');
        const b = i.querySelector('.p-acc-body');
        if (b) b.style.maxHeight = '0';
      });
      item.classList.add('open');
      if (body && inner) body.style.maxHeight = inner.scrollHeight + 'px';
    }
  }

  // ---- Number counter ----
  function animateNumber(el) {
    const target = parseFloat(el.dataset.finalValue);
    if (isNaN(target)) return;
    const isDecimal = target % 1 !== 0;
    const duration = 1800; 
    let startTimestamp = null;

    const step = (timestamp) => {
      if (!startTimestamp) startTimestamp = timestamp;
      const progress = Math.min((timestamp - startTimestamp) / duration, 1);
      const easedProgress = Math.pow(progress, 2); 
      let currentValue = easedProgress * target;

      el.textContent = isDecimal ? currentValue.toFixed(1) : Math.floor(currentValue).toLocaleString('en-IN'); 

      if (progress < 1) {
        window.requestAnimationFrame(step);
      } else {
        el.textContent = isDecimal ? target.toFixed(1) : target.toLocaleString('en-IN');
      }
    };

    window.requestAnimationFrame(step);
  }

  if (typeof IntersectionObserver !== 'undefined') {
    const numberObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          animateNumber(entry.target);
          observer.unobserve(entry.target); 
        }
      });
    }, { threshold: 0.5 }); 

    document.querySelectorAll('.number').forEach(el => numberObserver.observe(el));
  }
</script>

</body>
</html>
