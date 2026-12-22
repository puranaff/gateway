<?php
/**
 * auth/subscription.php — View and buy subscription plans (Monthly, Quarterly, Yearly)
 * Dynamically synced with Admin Subscription Management
 */
$page_title = 'Subscription Plans';
include "header.php";

// Auto-create table and migrate columns for 100% compatibility across all MySQL versions
if ($conn) {
    $conn->query("CREATE TABLE IF NOT EXISTS `subscription_plan` (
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
}

// Fetch active subscription plans from database
$query = $conn->query("SELECT * FROM `subscription_plan` WHERE `status` = 1 ORDER BY expiry ASC, amount ASC");
$plans = [];
if ($query) {
    while ($row = $query->fetch_assoc()) { 
        $plans[] = $row; 
    }
}
?>

<style>
  .plan-tab-btn {
    border: 1px solid var(--border);
    background: var(--surface-2);
    color: var(--text-muted);
    font-weight: 600;
    padding: 8px 20px;
    border-radius: 100px;
    transition: all 0.25s ease;
    cursor: pointer;
  }
  .plan-tab-btn.active, .plan-tab-btn:hover {
    background: var(--accent);
    color: #ffffff;
    border-color: var(--accent);
    box-shadow: 0 4px 16px var(--accent-glow);
  }
  .dash-card-popular {
    border: 2px solid var(--accent) !important;
    position: relative;
    box-shadow: 0 8px 32px var(--accent-glow) !important;
  }
  .dash-card-badge {
    position: absolute;
    top: -12px;
    left: 50%;
    transform: translateX(-50%);
    background: linear-gradient(135deg, var(--accent), var(--accent-dark));
    color: #fff;
    font-size: 0.72rem;
    font-weight: 800;
    padding: 4px 14px;
    border-radius: 100px;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    box-shadow: 0 4px 12px var(--accent-glow);
  }
  .monthly-eq {
    background: rgba(0, 212, 170, 0.12);
    color: #059669;
    padding: 4px 10px;
    border-radius: 100px;
    font-size: 0.78rem;
    font-weight: 700;
    display: inline-block;
    margin-top: 4px;
  }
</style>

<div class="dash-page-heading text-center mb-4">
  <h1><i class="fa-solid fa-crown me-2" style="color:var(--accent);"></i> Subscription Plans</h1>
  <p class="text-muted">Select from Monthly, Quarterly, or Yearly packages to accept instant 0% fee payments</p>

  <!-- Interactive Billing Cycle Tabs -->
  <div class="d-flex justify-content-center gap-2 flex-wrap mt-3">
    <button class="plan-tab-btn active" onclick="filterPlans('all', this)">All Plans</button>
    <button class="plan-tab-btn" onclick="filterPlans('Monthly', this)">Monthly</button>
    <button class="plan-tab-btn" onclick="filterPlans('Quarterly', this)">Quarterly (3 Mo)</button>
    <button class="plan-tab-btn" onclick="filterPlans('Half-Yearly', this)">Half-Yearly (6 Mo)</button>
    <button class="plan-tab-btn" onclick="filterPlans('Yearly', this)">Yearly (1 Year)</button>
  </div>
</div>

<div class="row g-4 justify-content-center">
  <?php if (empty($plans)): ?>
    <div class="col-12 text-center py-5">
      <i class="fa-solid fa-box-open fa-3x text-muted mb-3 d-block"></i>
      <h4 class="text-muted">No subscription plans available right now.</h4>
      <p class="text-muted small">Please check back later or contact administrator.</p>
    </div>
  <?php else: ?>
    <?php foreach ($plans as $i => $row):
      $cycle    = $row['billing_cycle'] ?? 'Monthly';
      $badge    = $row['badge'] ?? '';
      $expiry   = intval($row['expiry']);
      $amount   = floatval($row['amount']);
      $isPopular = !empty($badge) || $i === 1 || $cycle === 'Yearly';

      // Parse custom features or use default fallback list
      $raw_features = !empty($row['features']) ? explode("\n", str_replace("\r", "", $row['features'])) : [];
      if (empty($raw_features)) {
        $features = [
          ['icon'=>'fa-solid fa-check','color'=>'var(--accent)','text'=>'0% Transaction Fee'],
          ['icon'=>'fa-solid fa-check','color'=>'var(--accent)','text'=>'Realtime Instant Settlements'],
          ['icon'=>'fa-solid fa-check','color'=>'var(--accent)','text'=>'No Volume Amount Limit'],
          ['icon'=>'fa-solid fa-check','color'=>'var(--accent)','text'=>'Accept All UPI Apps'],
          ['icon'=>'fa-solid fa-check','color'=>'var(--accent)','text'=>'24×7 Priority Support'],
        ];
      } else {
        $features = [];
        foreach ($raw_features as $rf) {
          $rf = trim($rf);
          if ($rf !== '') {
            $features[] = ['icon'=>'fa-solid fa-check','color'=>'var(--accent)','text'=>$rf];
          }
        }
      }
    ?>
    <div class="col-lg-3 col-md-6 plan-card-item" data-cycle="<?= htmlspecialchars($cycle) ?>">
      <div class="dash-card text-center h-100 d-flex flex-column <?= $isPopular ? 'dash-card-popular' : '' ?>">
        <?php if ($isPopular): ?>
          <div class="dash-card-badge"><?= !empty($badge) ? htmlspecialchars($badge) : 'Best Value' ?></div>
        <?php endif; ?>

        <div class="dash-card-body d-flex flex-column justify-content-between p-4 h-100">
          <div>
            <h3 style="font-family:var(--font-display); font-size:1.35rem; font-weight:700; margin-bottom:4px;">
              <?= htmlspecialchars($row['plan_name']) ?>
            </h3>
            <span class="badge bg-light text-primary border" style="font-size:0.75rem;"><?= htmlspecialchars($cycle) ?> Plan</span>

            <div class="dash-stat-value" style="font-size:2.2rem; font-weight:800; margin:14px 0 4px; color:var(--ink);">
              ₹<?= number_format($amount) ?>
            </div>
            
            <p class="text-muted mb-1" style="font-size:0.88rem;">
              Valid for <strong><?= $expiry ?> Month<?= $expiry > 1 ? 's' : '' ?></strong>
            </p>

            <?php if ($expiry > 1): ?>
              <div class="monthly-eq mb-3">
                <i class="fa-solid fa-tag me-1"></i> ₹<?= number_format($amount / $expiry, 2) ?> / month
              </div>
            <?php endif; ?>

            <hr class="my-3 opacity-25">

            <ul class="text-start ps-0 mb-4" style="list-style:none;">
              <?php foreach ($features as $f): ?>
                <li style="padding:6px 0; font-size:0.86rem; color:var(--ink);" class="d-flex align-items-center gap-2">
                  <i class="<?= $f['icon'] ?>" style="color:<?= $f['color'] ?>;"></i>
                  <span><?= htmlspecialchars($f['text']) ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>

          <form method="POST" action="lib/pay" class="mt-auto pt-2">
            <input type="hidden" name="amount" value="<?= $amount ?>">
            <input type="hidden" name="planid" value="<?= $row['id'] ?>">
            <button name="upigate" class="btn-primary-p w-100">
              Buy Now <i class="fa-solid fa-arrow-right ms-1"></i>
            </button>
          </form>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<script>
function filterPlans(cycle, btn) {
  // Update active tab button
  document.querySelectorAll('.plan-tab-btn').forEach(function(b) {
    b.classList.remove('active');
  });
  btn.classList.add('active');

  // Filter cards
  var cards = document.querySelectorAll('.plan-card-item');
  cards.forEach(function(card) {
    if (cycle === 'all' || card.getAttribute('data-cycle') === cycle) {
      card.style.display = 'block';
    } else {
      card.style.display = 'none';
    }
  });
}
</script>

<?php layout_bottom(); ?>
