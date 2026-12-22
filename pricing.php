<?php
/**
 * pricing.php — Pricing Plans (Index Design System)
 * Supports Monthly, Quarterly, and Yearly subscription options
 */
$page_title       = 'Pricing & Plans | UPI Gateway';
$page_description = 'Flexible subscription plans with 0% transaction fees. Choose Monthly, Quarterly, or Yearly billing to process instant UPI payments.';
$page_keywords    = 'pricing, plans, subscription, monthly upi gateway, quarterly upi gateway, yearly upi gateway, zero transaction fee';

require_once __DIR__ . '/header.php';

// Fetch active subscription plans from database if available
$db_plans = [];
if (isset($conn) && $conn) {
    @$conn->query("CREATE TABLE IF NOT EXISTS `subscription_plan` (
      `id` INT(11) NOT NULL AUTO_INCREMENT,
      `plan_name` VARCHAR(255) NOT NULL,
      `amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
      `billing_cycle` VARCHAR(50) NOT NULL DEFAULT 'Monthly',
      `expiry` INT(11) NOT NULL DEFAULT 1,
      `badge` VARCHAR(100) NOT NULL DEFAULT '',
      `features` TEXT NULL,
      `status` TINYINT(1) NOT NULL DEFAULT 1,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    $cols = ['billing_cycle' => "VARCHAR(50) NOT NULL DEFAULT 'Monthly'", 'badge' => "VARCHAR(100) NOT NULL DEFAULT ''", 'features' => "TEXT NULL", 'status' => "TINYINT(1) NOT NULL DEFAULT 1"];
    foreach ($cols as $colName => $colDef) {
        $chk = $conn->query("SHOW COLUMNS FROM `subscription_plan` LIKE '$colName'");
        if ($chk && $chk->num_rows == 0) {
            @$conn->query("ALTER TABLE `subscription_plan` ADD `$colName` $colDef");
        }
    }

    $res = $conn->query("SELECT * FROM `subscription_plan` WHERE `status` = 1 ORDER BY expiry ASC, amount ASC");
    if ($res) {
        while ($r = $res->fetch_assoc()) {
            $db_plans[] = $r;
        }
    }
}

// Fallback plans if database is empty
if (empty($db_plans)) {
    $db_plans = [
        ['plan_name'=>'Starter Monthly','amount'=>999,'billing_cycle'=>'Monthly','expiry'=>1,'badge'=>'','features'=>"1 UPI Merchant Account\nUnlimited 0% Fee Transactions\nEmail & Chat Support\nRealtime Webhook Callbacks"],
        ['plan_name'=>'Pro Quarterly','amount'=>2499,'billing_cycle'=>'Quarterly','expiry'=>3,'badge'=>'Save 20%','features'=>"5 UPI Merchant Accounts\nUnlimited 0% Fee Transactions\nPriority 24x7 Support\nRealtime Webhook Callbacks\nAdvanced Merchant Analytics"],
        ['plan_name'=>'Business Yearly','amount'=>7999,'billing_cycle'=>'Yearly','expiry'=>12,'badge'=>'Best Value - Save 35%','features'=>"Unlimited UPI Accounts\nUnlimited 0% Fee Transactions\nDedicated Account Manager\nPriority 24x7 Support\nCustom Webhook & API Access\nSLA 99.9% Uptime Guarantee"],
    ];
}
?>

<style>
  .p-pricing-toggle {
    display: inline-flex;
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: 100px;
    padding: 6px;
    margin-top: 24px;
    gap: 4px;
  }
  .p-pricing-btn {
    border: none;
    background: transparent;
    color: var(--text-muted);
    font-weight: 700;
    font-size: 0.88rem;
    padding: 8px 22px;
    border-radius: 100px;
    cursor: pointer;
    transition: all 0.25s ease;
  }
  .p-pricing-btn.active {
    background: var(--accent);
    color: #ffffff;
    box-shadow: 0 4px 16px var(--accent-glow);
  }
  .p-pricing-card {
    background: var(--surface);
    border: 2px solid var(--border);
    border-radius: var(--radius-lg);
    padding: 32px 24px;
    height: 100%;
    display: flex;
    flex-direction: column;
    position: relative;
    transition: all 0.3s var(--transition);
  }
  .p-pricing-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 32px rgba(79,53,243,0.12);
  }
  .p-pricing-card.popular {
    border-color: var(--accent);
    box-shadow: 0 8px 32px var(--accent-glow);
  }
  .p-pricing-badge {
    position: absolute;
    top: -14px;
    left: 50%;
    transform: translateX(-50%);
    background: linear-gradient(135deg, var(--accent), var(--accent-dark));
    color: #fff;
    padding: 4px 18px;
    border-radius: 100px;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    box-shadow: 0 4px 12px var(--accent-glow);
  }
  .p-pricing-mo-eq {
    font-size: 0.8rem;
    color: var(--accent-2);
    font-weight: 700;
    background: rgba(0,212,170,0.1);
    padding: 3px 10px;
    border-radius: 100px;
    display: inline-block;
    margin-top: 4px;
  }
</style>

<main>
  <section class="p-page-hero text-center">
    <div class="container" data-aos="fade-up">
      <div class="p-section-tag">Pricing Plans</div>
      <h1>Flexible & Transparent <span class="hi">Pricing</span></h1>
      <p style="max-width:560px; font-size:1.1rem; margin:16px auto 0;">
        Choose Monthly, Quarterly, or Yearly billing. All plans feature 0% transaction fees on every UPI payment.
      </p>

      <!-- Toggle Cycle Selector -->
      <div class="p-pricing-toggle">
        <button class="p-pricing-btn active" onclick="switchPublicPricing('all', this)">All Plans</button>
        <button class="p-pricing-btn" onclick="switchPublicPricing('Monthly', this)">Monthly</button>
        <button class="p-pricing-btn" onclick="switchPublicPricing('Quarterly', this)">Quarterly (3 Mo)</button>
        <button class="p-pricing-btn" onclick="switchPublicPricing('Yearly', this)">Yearly (1 Year)</button>
      </div>
    </div>
  </section>

  <section class="p-section">
    <div class="container">
      <div class="row g-4 justify-content-center">
        <?php foreach ($db_plans as $idx => $plan): 
          $cycle = $plan['billing_cycle'] ?? 'Monthly';
          $badge = $plan['badge'] ?? '';
          $expiry = intval($plan['expiry'] ?? 1);
          $amount = floatval($plan['amount']);
          $isPopular = !empty($badge) || $idx === 1 || $cycle === 'Yearly';

          $raw_feats = !empty($plan['features']) ? explode("\n", str_replace("\r", "", $plan['features'])) : [];
          if (empty($raw_feats)) {
            $feats = ['0% Transaction Fee', 'Instant Realtime Settlements', 'No Volume Amount Limit', 'Accept All UPI Apps', '24x7 Priority Support'];
          } else {
            $feats = array_filter(array_map('trim', $raw_feats));
          }
        ?>
        <div class="col-lg-4 col-md-6 public-plan-item" data-cycle="<?= htmlspecialchars($cycle) ?>" data-aos="fade-up">
          <div class="p-pricing-card <?= $isPopular ? 'popular' : '' ?>">
            <?php if ($isPopular): ?>
              <span class="p-pricing-badge"><?= !empty($badge) ? htmlspecialchars($badge) : 'MOST POPULAR' ?></span>
            <?php endif; ?>

            <h3 style="font-family:var(--font-display); font-size:1.4rem; font-weight:800; margin-bottom:4px;">
              <?= htmlspecialchars($plan['plan_name']) ?>
            </h3>
            <div style="font-size:0.82rem; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;" class="fw-bold">
              <?= htmlspecialchars($cycle) ?> Plan (<?= $expiry ?> Mo)
            </div>

            <div style="margin:20px 0 12px;">
              <span style="font-family:var(--font-display); font-size:2.8rem; font-weight:800; color:var(--ink);">
                ₹<?= number_format($amount) ?>
              </span>
              <span style="color:var(--text-muted); font-size:0.9rem;">/ <?= $expiry ?> mo</span>
            </div>

            <?php if ($expiry > 1): ?>
              <div>
                <span class="p-pricing-mo-eq">₹<?= number_format($amount / $expiry, 2) ?> / month equivalent</span>
              </div>
            <?php endif; ?>

            <hr style="border-color:var(--border); margin:20px 0;">

            <ul style="list-style:none; padding:0; margin:0 0 28px; flex:1; display:flex; flex-direction:column; gap:12px;">
              <?php foreach ($feats as $f): ?>
                <li style="display:flex; align-items:center; gap:10px; font-size:0.9rem; color:var(--ink);">
                  <i class="fa-solid fa-circle-check" style="color:var(--accent-2); font-size:0.9rem;"></i>
                  <span><?= htmlspecialchars($f) ?></span>
                </li>
              <?php endforeach; ?>
            </ul>

            <a href="register" class="btn-primary-p" style="width:100%; justify-content:center; <?= $isPopular ? '' : 'background:var(--surface-2); color:var(--ink); box-shadow:none;' ?>">
              Get Started <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="p-section" style="background:var(--ink); color:#fff; text-align:center;">
    <div class="container" data-aos="fade-up">
      <div class="p-section-tag" style="color:var(--accent-2); background:rgba(0,212,170,0.1); border-color:rgba(0,212,170,0.2);">Enterprise Ready</div>
      <h2 style="color:#fff;">Need a <span style="color:var(--accent-2);">Custom Plan</span>?</h2>
      <p style="color:rgba(255,255,255,0.6); max-width:500px; margin:16px auto 32px;">Contact us for custom volume pricing, dedicated server setup, or enterprise white-label solutions.</p>
      <a href="contact" class="btn-primary-p" style="background:var(--accent-2); color:var(--ink); box-shadow:0 4px 24px rgba(0,212,170,0.3);">Contact Sales <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </section>
</main>

<script>
function switchPublicPricing(cycle, btn) {
  document.querySelectorAll('.p-pricing-btn').forEach(function(b) {
    b.classList.remove('active');
  });
  btn.classList.add('active');

  document.querySelectorAll('.public-plan-item').forEach(function(item) {
    if (cycle === 'all' || item.getAttribute('data-cycle') === cycle) {
      item.style.display = 'block';
    } else {
      item.style.display = 'none';
    }
  });
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
