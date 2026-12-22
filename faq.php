<?php
/**
 * faq.php — FAQ page (Index Design System)
 */
$page_title       = 'FAQ — UPI Gateway | Frequently Asked Questions';
$page_description = 'Find answers to common questions about UPI Gateway: UPI merchant linking, OTP verification, pricing, API integration, and troubleshooting.';
$page_keywords    = 'FAQ, frequently asked questions, upi gateway, UPI payment gateway help';

$faqs = [
    ['q'=>'What is this UPI Gateway platform?', 'a'=>'It is a self-hosted UPI payment gateway enabling merchants to link real bank/app UPI accounts via secure OTP-based automation, create custom payment pages, auto-verify transactions, and process payouts.'],
    ['q'=>'How does auto-verification work without bank webhooks?', 'a'=>'The system generates unique base amounts. When a user pays, the gateway scans micro-increments, assigns one to the transaction, and matches the exact amount, UPI ID, and timestamp back to the order.'],
    ['q'=>'Which UPI apps are supported?', 'a'=>'We support HDFC, PhonePe, Paytm, BharatPe, GooglePay, AmazonPay, MobiKwik, Freecharge, TataNeu, and SBI UPI.'],
    ['q'=>'Is there any transaction fee?', 'a'=>'No. Our platform offers 0% transaction fees. You only pay for your chosen subscription plan.'],
    ['q'=>'How do I link my UPI account?', 'a'=>'After registration, go to Dashboard → Add Merchant, select your UPI provider, enter your UPI ID/mobile, and complete OTP verification.'],
    ['q'=>'Can I create custom payment pages?', 'a'=>'Yes. Use the Payment Link feature to create branded payment pages with custom amounts, expiry, and redirect URLs.'],
    ['q'=>'How fast are settlements?', 'a'=>'Payments are instant via UPI. Settlement timing depends on your bank, but funds typically reflect within minutes.'],
    ['q'=>'Is my data secure?', 'a'=>'Absolutely. We use bank-grade encryption, PCI DSS compliant infrastructure, and never store sensitive UPI credentials.'],
];

require_once __DIR__ . '/header.php';
?>


<main>
  <section class="p-page-hero">
    <div class="container" data-aos="fade-up">
      <div class="p-section-tag">Help Center</div>
      <h1>Frequently Asked <span class="hi">Questions</span></h1>
      <p style="max-width:560px; font-size:1.1rem; margin-top:16px;">Quick answers to common questions about our UPI payment gateway platform.</p>
    </div>
  </section>

  <section class="p-section">
    <div class="container" style="max-width:860px;">
      <div class="accordion" id="faqAccordion">
        <?php foreach ($faqs as $i=>$faq): ?>
        <div class="accordion-item" style="background:var(--surface); border:1px solid var(--border); border-radius:var(--radius)!important; margin-bottom:12px; overflow:hidden;" data-aos="fade-up" data-aos-delay="<?= $i*50 ?>">
          <h2 class="accordion-header">
            <button class="accordion-button <?= $i===0?'':'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?= $i ?>" aria-expanded="<?= $i===0?'true':'false' ?>" style="background:var(--surface); color:var(--ink); font-weight:600; font-size:1rem; padding:18px 24px; box-shadow:none;">
              <?= htmlspecialchars($faq['q']) ?>
            </button>
          </h2>
          <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i===0?'show':'' ?>" data-bs-parent="#faqAccordion">
            <div class="accordion-body" style="color:var(--text-muted); padding:0 24px 20px; line-height:1.7;">
              <?= htmlspecialchars($faq['a']) ?>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="p-section" style="background:var(--surface-2); text-align:center;">
    <div class="container" data-aos="fade-up">
      <div class="p-section-tag">Still Need Help?</div>
      <h2>Can't Find Your <span class="hi">Answer</span>?</h2>
      <p style="color:var(--text-muted); max-width:500px; margin:16px auto 24px;">Our support team is ready to help with any questions you may have.</p>
      <a href="contact" class="btn-primary-p">Contact Support <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
