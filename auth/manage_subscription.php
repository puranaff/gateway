<?php
/**
 * auth/manage_subscription.php — Admin: Create/update subscription plans
 * Supports Monthly, Quarterly, Half-Yearly, Yearly, and Custom billing cycles
 */
$page_title = 'Manage Subscription Plans';
include "header.php";

if ($userdata["role"] != 'Admin') {
    echo '<script>window.location.href="dashboard";</script>';
    exit;
}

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

/* Update handler */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["updatesub"])) {
    $srno          = intval($_POST['srno']);
    $planname      = trim($_POST['plan_name']);
    $amount        = floatval($_POST['amount']);
    $billing_cycle = trim($_POST['billing_cycle'] ?? 'Monthly');
    $expiry        = intval($_POST['expiry'] ?? 1);
    $badge         = trim($_POST['badge'] ?? '');
    $features      = trim($_POST['features'] ?? '');
    $status        = isset($_POST['status']) ? intval($_POST['status']) : 1;

    $stmt = $conn->prepare("UPDATE subscription_plan SET plan_name=?, amount=?, billing_cycle=?, expiry=?, badge=?, features=?, status=? WHERE id=?");
    if ($stmt) {
        $stmt->bind_param("sdsissii", $planname, $amount, $billing_cycle, $expiry, $badge, $features, $status, $srno);
        $ok = $stmt->execute();
        $stmt->close();
    } else {
        $ok = false;
    }
    echo "<script>Swal.fire({icon:'".($ok?'success':'error')."',title:'".($ok?'Plan updated successfully!':'Error updating plan')."',confirmButtonText:'OK'}).then(r=>{if(r.isConfirmed)window.location.href='manage_subscription';});</script>";
    exit;
}

/* Create handler */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['createsub'])) {
    $planname      = trim($_POST['plan_name']);
    $amount        = floatval($_POST['amount']);
    $billing_cycle = trim($_POST['billing_cycle'] ?? 'Monthly');
    $expiry        = intval($_POST['expiry'] ?? 1);
    $badge         = trim($_POST['badge'] ?? '');
    $features      = trim($_POST['features'] ?? '');
    $status        = isset($_POST['status']) ? intval($_POST['status']) : 1;

    $stmt = $conn->prepare("INSERT INTO subscription_plan (plan_name, amount, billing_cycle, expiry, badge, features, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("sdsissi", $planname, $amount, $billing_cycle, $expiry, $badge, $features, $status);
        $ok = $stmt->execute();
        $stmt->close();
    } else {
        $ok = false;
    }
    echo "<script>Swal.fire({icon:'".($ok?'success':'error')."',title:'".($ok?'Plan created successfully!':'Error creating plan')."',confirmButtonText:'OK'}).then(r=>{if(r.isConfirmed)window.location.href='manage_subscription';});</script>";
    exit;
}

/* Status toggle handler */
if (isset($_GET['togglestatus'])) {
    $id = intval($_GET['togglestatus']);
    $st = intval($_GET['st'] ?? 1);
    $new_st = $st === 1 ? 0 : 1;
    $conn->query("UPDATE subscription_plan SET status=$new_st WHERE id=$id");
    header("Location: manage_subscription");
    exit;
}

/* Delete handler */
if (isset($_GET['delsub'])) {
    $id = intval($_GET['delsub']);
    $ok = mysqli_query($conn, "DELETE FROM subscription_plan WHERE id=$id");
    echo "<script>Swal.fire({icon:'".($ok?'success':'error')."',title:'".($ok?'Plan deleted!':'Error deleting plan')."',confirmButtonText:'OK'}).then(r=>{if(r.isConfirmed)window.location.href='manage_subscription';});</script>";
    exit;
}

$query = $conn->query("SELECT * FROM `subscription_plan` ORDER BY expiry ASC, amount ASC");
$plans = [];
if ($query) {
    while ($row = $query->fetch_assoc()) { $plans[] = $row; }
}

/* Edit mode */
$edit_plan = null;
if (isset($_GET["srno"]) && $_GET["srno"] != '') {
    $edit_id = intval($_GET["srno"]);
    $res = $conn->query("SELECT * FROM `subscription_plan` WHERE id='$edit_id'");
    if ($res) {
        $edit_plan = $res->fetch_assoc();
    }
}
?>

<div class="dash-page-heading mb-4">
  <h1><i class="fa-solid fa-tags me-2" style="color:var(--accent);"></i> Manage Subscription Plans</h1>
  <p class="text-muted">Create and manage Monthly, Quarterly, Half-Yearly, and Yearly subscription packages</p>
</div>

<div class="row g-4">
  <!-- Edit/Create Form -->
  <div class="col-lg-5">
    <div class="dash-card shadow-sm">
      <div class="dash-card-header d-flex align-items-center justify-content-between">
        <h3 class="m-0"><i class="<?= $edit_plan ? 'fa-solid fa-pen-to-square' : 'fa-solid fa-circle-plus' ?> me-2"></i><?= $edit_plan ? 'Edit Plan' : 'Create New Plan' ?></h3>
        <?php if ($edit_plan): ?>
          <span class="badge bg-warning text-dark">Editing ID #<?= $edit_plan['id'] ?></span>
        <?php endif; ?>
      </div>
      <div class="dash-card-body p-4">
        <form method="POST" class="dash-form">
          <?php if ($edit_plan): ?>
            <input type="hidden" name="srno" value="<?= htmlspecialchars($edit_plan['id']) ?>">
          <?php endif; ?>
          
          <div class="dash-form-group mb-3">
            <label class="form-label fw-bold">Plan Name <span class="text-danger">*</span></label>
            <input name="plan_name" value="<?= htmlspecialchars($edit_plan['plan_name'] ?? '') ?>" class="dash-input form-control" placeholder="e.g. Pro Merchant - Quarterly" required>
          </div>

          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <div class="dash-form-group">
                <label class="form-label fw-bold">Billing Cycle <span class="text-danger">*</span></label>
                <select name="billing_cycle" id="billingCycleSelect" class="dash-input form-select" required onchange="updateExpiryMonths(this.value)">
                  <option value="Monthly" <?= ($edit_plan['billing_cycle'] ?? 'Monthly') === 'Monthly' ? 'selected' : '' ?>>Monthly (1 Month)</option>
                  <option value="Quarterly" <?= ($edit_plan['billing_cycle'] ?? '') === 'Quarterly' ? 'selected' : '' ?>>Quarterly (3 Months)</option>
                  <option value="Half-Yearly" <?= ($edit_plan['billing_cycle'] ?? '') === 'Half-Yearly' ? 'selected' : '' ?>>Half-Yearly (6 Months)</option>
                  <option value="Yearly" <?= ($edit_plan['billing_cycle'] ?? '') === 'Yearly' ? 'selected' : '' ?>>Yearly (12 Months / 1 Year)</option>
                  <option value="Custom" <?= ($edit_plan['billing_cycle'] ?? '') === 'Custom' ? 'selected' : '' ?>>Custom Duration</option>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="dash-form-group">
                <label class="form-label fw-bold">Duration (Months) <span class="text-danger">*</span></label>
                <input type="number" name="expiry" id="expiryInput" value="<?= htmlspecialchars($edit_plan['expiry'] ?? 1) ?>" min="1" max="120" class="dash-input form-control" required>
              </div>
            </div>
          </div>

          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <div class="dash-form-group">
                <label class="form-label fw-bold">Amount (₹) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" name="amount" value="<?= htmlspecialchars($edit_plan['amount'] ?? '') ?>" class="dash-input form-control" placeholder="e.g. 2999" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="dash-form-group">
                <label class="form-label fw-bold">Badge Tag (Optional)</label>
                <input name="badge" value="<?= htmlspecialchars($edit_plan['badge'] ?? '') ?>" class="dash-input form-control" placeholder="e.g. Save 25% or Most Popular">
              </div>
            </div>
          </div>

          <div class="dash-form-group mb-3">
            <label class="form-label fw-bold">Custom Features List</label>
            <small class="text-muted d-block mb-1">Enter one feature per line (e.g. 0% Fee, Instant Settlement, Priority Support)</small>
            <textarea name="features" rows="4" class="dash-input form-control" placeholder="0% Transaction Fee&#10;Realtime Transaction Callbacks&#10;No Amount Limit&#10;24x7 WhatsApp Support"><?= htmlspecialchars($edit_plan['features'] ?? '') ?></textarea>
          </div>

          <div class="dash-form-group mb-4">
            <label class="form-label fw-bold">Plan Status</label>
            <select name="status" class="dash-input form-select">
              <option value="1" <?= ($edit_plan['status'] ?? 1) == 1 ? 'selected' : '' ?>>Active (Visible to Merchants & Public)</option>
              <option value="0" <?= ($edit_plan['status'] ?? 1) == 0 ? 'selected' : '' ?>>Inactive (Hidden)</option>
            </select>
          </div>

          <?php if ($edit_plan): ?>
            <button type="submit" name="updatesub" class="btn-primary-p w-100 mb-2">
              <i class="fa-solid fa-floppy-disk me-1"></i> Update Subscription Plan
            </button>
            <a href="manage_subscription" class="btn-outline-p w-100 text-center d-block text-decoration-none">
              <i class="fa-solid fa-xmark me-1"></i> Cancel Editing
            </a>
          <?php else: ?>
            <button type="submit" name="createsub" class="btn-primary-p w-100">
              <i class="fa-solid fa-plus me-1"></i> Create Subscription Plan
            </button>
          <?php endif; ?>
        </form>
      </div>
    </div>
  </div>

  <!-- Plans List -->
  <div class="col-lg-7">
    <div class="dash-card shadow-sm">
      <div class="dash-card-header d-flex align-items-center justify-content-between">
        <h3 class="m-0"><i class="fa-solid fa-list-check me-2"></i> All Configured Plans</h3>
        <span class="badge bg-primary"><?= count($plans) ?> Plans Total</span>
      </div>
      <div class="dash-card-body p-0">
        <div class="table-responsive">
          <table class="dash-table table align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>#</th>
                <th>Plan & Cycle</th>
                <th>Price</th>
                <th>Duration</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($plans)): ?>
                <tr>
                  <td colspan="6" class="text-center py-4 text-muted">No subscription plans created yet. Use the form to add your first plan!</td>
                </tr>
              <?php else: ?>
                <?php foreach ($plans as $p): 
                  $cycle = $p['billing_cycle'] ?? 'Monthly';
                  $badge = $p['badge'] ?? '';
                  $st = intval($p['status'] ?? 1);
                ?>
                <tr>
                  <td>#<?= $p['id'] ?></td>
                  <td>
                    <strong><?= htmlspecialchars($p['plan_name']) ?></strong>
                    <?php if ($badge): ?>
                      <span class="badge bg-success ms-1" style="font-size:0.7rem;"><?= htmlspecialchars($badge) ?></span>
                    <?php endif; ?>
                    <div class="small text-muted">Cycle: <span class="fw-semibold text-primary"><?= htmlspecialchars($cycle) ?></span></div>
                  </td>
                  <td>
                    <div class="fw-bold text-dark">₹<?= number_format($p['amount'], 2) ?></div>
                    <?php if ($p['expiry'] > 1): ?>
                      <small class="text-muted">₹<?= number_format($p['amount'] / $p['expiry'], 2) ?>/mo</small>
                    <?php endif; ?>
                  </td>
                  <td>
                    <span class="badge bg-light text-dark border"><?= htmlspecialchars($p['expiry']) ?> Month(s)</span>
                  </td>
                  <td>
                    <a href="?togglestatus=<?= $p['id'] ?>&st=<?= $st ?>" class="badge text-decoration-none <?= $st === 1 ? 'bg-success' : 'bg-secondary' ?>" title="Click to toggle status">
                      <?= $st === 1 ? '<i class="fa-solid fa-circle-check me-1"></i>Active' : '<i class="fa-solid fa-circle-pause me-1"></i>Inactive' ?>
                    </a>
                  </td>
                  <td>
                    <div class="d-flex gap-1">
                      <a href="?srno=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit Plan">
                        <i class="fa-solid fa-pen"></i>
                      </a>
                      <a href="?delsub=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this plan?')" title="Delete Plan">
                        <i class="fa-solid fa-trash"></i>
                      </a>
                    </div>
                  </td>
                </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
function updateExpiryMonths(cycle) {
  var expiryInput = document.getElementById('expiryInput');
  if (cycle === 'Monthly') {
    expiryInput.value = 1;
  } else if (cycle === 'Quarterly') {
    expiryInput.value = 3;
  } else if (cycle === 'Half-Yearly') {
    expiryInput.value = 6;
  } else if (cycle === 'Yearly') {
    expiryInput.value = 12;
  }
}
</script>

<?php layout_bottom(); ?>
