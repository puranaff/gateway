<?php
/**
 * auth/create_payment_page.php — Create and manage payment checkout pages
 */
$page_title = 'Create Payment Page';
include "header.php";

if (isset($_POST['save_page'])) {
    $title       = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $amount      = mysqli_real_escape_string($conn, $_POST['amount']);
    $product_type = mysqli_real_escape_string($conn, $_POST['product_type']);
    $redirect_url = ($product_type == 'DIGITAL') ? mysqli_real_escape_string($conn, $_POST['redirect_url']) : '';
    $merchant_location = ($product_type == 'PHYSICAL') ? mysqli_real_escape_string($conn, $_POST['merchant_location']) : '';
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title))) . '-' . mt_rand(100, 999);
    $merchant_id = $userdata["id"];

    $insert_query = "INSERT INTO `payment_pages` (user_id, page_slug, title, description, amount, product_type, redirect_url, merchant_location, status) VALUES ('$merchant_id','$slug','$title','$description','$amount','$product_type','$redirect_url','$merchant_location','ACTIVE')";
    if (mysqli_query($conn, $insert_query)) {
        $last_id = mysqli_insert_id($conn);
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
        $generated_link = $protocol . $_SERVER["SERVER_NAME"] . '/page/?id=' . $last_id;
        echo '<script>window.location.href="create_payment_page?success_link='.urlencode($generated_link).'";</script>';
        exit;
    }
}

if (isset($_GET['delete_page']) && is_numeric($_GET['delete_page'])) {
    $del_id = intval($_GET['delete_page']);
    $check = mysqli_query($conn, "SELECT id FROM `payment_pages` WHERE id='$del_id' AND user_id='{$userdata["id"]}'");
    if (mysqli_num_rows($check) > 0) {
        mysqli_query($conn, "UPDATE `payment_pages` SET status='INACTIVE' WHERE id='$del_id'");
        echo '<script>window.location.href="create_payment_page?deleted=1";</script>';
        exit;
    }
}

$success_link = $_GET['success_link'] ?? null;
$pages_query = mysqli_query($conn, "SELECT * FROM `payment_pages` WHERE user_id='{$userdata["id"]}' AND status='ACTIVE' ORDER BY id DESC");
$existing_pages = [];
if ($pages_query) { while ($row = mysqli_fetch_assoc($pages_query)) { $existing_pages[] = $row; } }
?>

<div class="dash-page-heading">
  <h1><i class="fa-solid fa-file-invoice"></i> Create Payment Page</h1>
  <p class="text-muted">Design single checkout templates for digital products or physical items</p>
</div>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="dash-card">
      <div class="dash-card-header"><h3><i class="fa-solid fa-pen-to-square"></i> Page Configuration</h3></div>
      <div class="dash-card-body">
        <form method="POST" class="dash-form">
          <div class="dash-form-group"><label>Product / Page Title</label><input type="text" name="title" placeholder="e.g., Premium Beat Drumkit" class="dash-input" required></div>
          <div class="dash-form-group"><label>Description</label><textarea name="description" rows="4" placeholder="Describe product details..." class="dash-input" required></textarea></div>
          <div class="row g-3">
            <div class="col-md-6"><div class="dash-form-group"><label>Price (₹)</label><input type="number" step="0.01" name="amount" placeholder="0.00" class="dash-input" required></div></div>
            <div class="col-md-6"><div class="dash-form-group"><label>Product Type</label><select name="product_type" id="productType" class="dash-input"><option value="DIGITAL">✨ Digital (Redirect)</option><option value="PHYSICAL">📦 Physical (Shipping)</option></select></div></div>
          </div>
          <div id="digitalBlock" class="dash-form-group"><label>Redirect URL</label><input type="url" name="redirect_url" placeholder="https://yourdrive.com/file.zip" class="dash-input"><small>After payment, customer is redirected here</small></div>
          <div id="physicalBlock" class="dash-form-group" style="display:none"><label>Shipping Address</label><textarea name="merchant_location" rows="2" placeholder="Shop/warehouse location" class="dash-input"></textarea></div>
          <button type="submit" name="save_page" class="btn-primary-p" style="width:100%"><i class="fa-solid fa-rocket"></i> Publish Checkout Page</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <?php if ($success_link): ?>
    <div class="dash-card" style="border-left:3px solid var(--accent-2)">
      <div class="dash-card-body text-center">
        <span class="dash-badge dash-badge-success" style="font-size:.9rem">Page Live & Active</span>
        <h5 class="mt-3">Created Successfully!</h5>
        <p class="text-muted">Copy and share this link with customers</p>
        <div style="display:flex;gap:4px;margin:12px 0"><input type="text" class="dash-input" id="liveUrl" value="<?= htmlspecialchars($success_link) ?>" readonly style="flex:1"><button class="btn-primary-p" onclick="(function(){var e=document.getElementById('liveUrl');e.select();navigator.clipboard.writeText(e.value);Swal.fire({toast:true,position:'top-end',icon:'success',title:'Copied!',showConfirmButton:false,timer:1500})})()"><i class="fa-solid fa-copy"></i></button></div>
        <a href="<?= htmlspecialchars($success_link) ?>" target="_blank" class="btn-outline-p" style="width:100%"><i class="fa-solid fa-arrow-up-right-from-square"></i> View Page</a>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>

<!-- Existing Pages -->
<?php if (count($existing_pages) > 0): ?>
<div class="dash-card mt-4">
  <div class="dash-card-header"><h3><i class="fa-solid fa-list-check"></i> Your Payment Pages</h3></div>
  <div class="dash-card-body">
    <div class="dash-table-wrap">
      <table class="dash-table">
        <thead><tr><th>Title</th><th>Amount</th><th>Type</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($existing_pages as $pg):
            $pg_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https://' : 'http://') . $_SERVER['SERVER_NAME'] . '/page/?id=' . $pg['id'];
          ?>
          <tr>
            <td><strong><?= htmlspecialchars($pg['title']) ?></strong></td>
            <td>₹<?= htmlspecialchars($pg['amount']) ?></td>
            <td><span class="dash-badge dash-badge-info"><?= htmlspecialchars($pg['product_type']) ?></span></td>
            <td><span class="dash-badge dash-badge-success"><?= htmlspecialchars($pg['status']) ?></span></td>
            <td><div class="dash-actions"><a href="<?= htmlspecialchars($pg_url) ?>" target="_blank" class="btn-sm btn-outline-p"><i class="fa-solid fa-eye"></i></a><a href="?delete_page=<?= $pg['id'] ?>" class="btn-sm" style="color:#ef4444;border-color:#ef4444" onclick="return confirm('Deactivate?')"><i class="fa-solid fa-ban"></i></a></div></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php endif; ?>

<script>
document.getElementById('productType').addEventListener('change',function(){
  var isDigital=this.value==='DIGITAL';
  document.getElementById('digitalBlock').style.display=isDigital?'block':'none';
  document.getElementById('physicalBlock').style.display=isDigital?'none':'block';
});
</script>

<?php layout_bottom(); ?>
