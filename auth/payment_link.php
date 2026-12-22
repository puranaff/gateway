<?php
/**
 * auth/payment_link.php — Create and manage payment links
 */
$page_title = 'Payment Links';
include "header.php";

$paymentlink = '';

if (isset($_POST['create'])) {
    $name   = $_POST['name'];
    $mobile = $_POST['mobile'];
    $remark = $_POST['remark'] ?: 'Your Payment Link is Created';
    $amount = $_POST['amount'];
    $orderid = mt_rand(10000000000, 9999999999999);

    $data = array('customer_mobile' => $mobile, 'user_token' => $userdata["user_token"], 'amount' => $amount, 'order_id' => $orderid, 'redirect_url' => 'https://' . $_SERVER["SERVER_NAME"] . '/success', 'remark1' => $remark);
    $curl = curl_init();
    curl_setopt_array($curl, array(CURLOPT_URL => 'https://' . $_SERVER["SERVER_NAME"] . '/api/create-order', CURLOPT_RETURNTRANSFER => true, CURLOPT_POSTFIELDS => http_build_query($data), CURLOPT_HTTPHEADER => array('User-Agent: UPI-Gateway/1.0')));
    $response = curl_exec($curl); curl_close($curl);
    $jsondatares = json_decode($response, true);
    if ($jsondatares["status"] == true) {
        $paymentlink = $jsondatares["result"]["payment_url"];
    } else {
        echo '<script>Swal.fire({icon:"error",title:"Failed!",text:"'.$jsondatares["message"].'",confirmButtonText:"Ok"}).then(r=>{if(r.isConfirmed)window.location.href="payment_link";});</script>';
        exit;
    }
}
?>

<div class="dash-page-heading">
  <h1><i class="fa-solid fa-link"></i> Payment Links</h1>
  <p class="text-muted">Generate one-time payment links for your customers</p>
</div>

<div class="row g-4">
  <!-- Permanent Link Card -->
  <div class="col-lg-6">
    <div class="dash-card">
      <div class="dash-card-header"><h3><i class="fa-solid fa-infinity"></i> Permanent Link</h3></div>
      <div class="dash-card-body">
        <p class="text-muted">A payment link that never expires. Append <code>&amp;amt=</code> for dynamic amounts.</p>
        <div class="dash-form-group"><label>Enter Amount (₹)</label><input type="number" class="dash-input" id="permAmt" placeholder="Enter amount"></div>
        <div style="display:flex;gap:4px;margin-top:12px">
          <input type="text" class="dash-input" id="permLink" value="https://<?= $_SERVER['HTTP_HOST'] ?>/paylink?link=<?= $userdata["id"] ?>&amt=" readonly style="flex:1">
          <button class="btn-primary-p" onclick="(function(){var a=document.getElementById('permAmt').value;var l=document.getElementById('permLink');l.value='https://<?= $_SERVER['HTTP_HOST'] ?>/paylink?link=<?= $userdata["id"] ?>&amt='+a;l.select();navigator.clipboard.writeText(l.value);Swal.fire({toast:true,position:'top-end',icon:'success',title:'Copied!',showConfirmButton:false,timer:1500})})()"><i class="fa-solid fa-copy"></i> Copy</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Create New Link Card -->
  <div class="col-lg-6">
    <div class="dash-card">
      <div class="dash-card-header"><h3><i class="fa-solid fa-plus-circle"></i> Create New Link</h3></div>
      <div class="dash-card-body">
        <form method="POST" class="dash-form">
          <div class="row g-3">
            <div class="col-md-6"><div class="dash-form-group"><label>Customer Name</label><input type="text" name="name" placeholder="Customer name" class="dash-input" required></div></div>
            <div class="col-md-6"><div class="dash-form-group"><label>Mobile Number</label><input type="text" name="mobile" placeholder="10-digit mobile" class="dash-input" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)" required></div></div>
            <div class="col-md-6"><div class="dash-form-group"><label>Amount (₹)</label><input type="number" name="amount" placeholder="0.00" class="dash-input" required></div></div>
            <div class="col-md-6"><div class="dash-form-group"><label>Remark</label><input type="text" name="remark" placeholder="Gift, Deposit etc." class="dash-input"></div></div>
          </div>
          <button type="submit" name="create" class="btn-primary-p mt-3" style="width:100%"><i class="fa-solid fa-paper-plane"></i> Create Payment Link</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- History Table -->
<div class="dash-card mt-4">
  <div class="dash-card-header"><h3><i class="fa-solid fa-clock-rotate-left"></i> Payment Link History</h3></div>
  <div class="dash-card-body">
    <div class="dash-table-wrap">
      <table class="dash-table" id="linkTable">
        <thead><tr><th>#</th><th>Mobile</th><th>Amount</th><th>Order ID</th><th>Status</th><th>Remark</th><th>Date</th></tr></thead>
        <tbody>
<?php
$query = "SELECT * FROM `orders` WHERE user_id='{$userdata["id"]}' ORDER BY `id` DESC LIMIT 25";
$query_run = mysqli_query($conn, $query);
if ($query_run) {
    while ($row = mysqli_fetch_assoc($query_run)) {
        $st = ($row['status'] == 'SUCCESS') ? '<span class="dash-badge dash-badge-success">Success</span>' : (($row['status'] == 'FAILURE') ? '<span class="dash-badge dash-badge-danger">Failed</span>' : '<span class="dash-badge dash-badge-warning">Pending</span>');
        echo "<tr><td>" . htmlspecialchars($row['id']) . "</td><td>" . htmlspecialchars($row['customer_mobile']) . "</td><td>₹" . htmlspecialchars($row['amount']) . "</td><td>" . htmlspecialchars($row['order_id']) . "</td><td>$st</td><td>" . htmlspecialchars($row['remark1']) . "</td><td>" . htmlspecialchars($row['create_date']) . "</td></tr>";
    }
} else {
    echo "<tr><td colspan='7' class='text-center'>No records found</td></tr>";
}
?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php if ($paymentlink != ''): ?>
<!-- Success Modal -->
<div id="successModal" style="display:block;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:9999;display:flex;align-items:center;justify-content:center">
  <div class="dash-card" style="max-width:480px;width:90%">
    <div class="dash-card-header" style="display:flex;justify-content:space-between;align-items:center"><h3><i class="fa-solid fa-circle-check" style="color:var(--accent-2)"></i> Payment Link Created</h3><button onclick="document.getElementById('successModal').style.display='none';window.location='payment_link'" style="background:none;border:none;font-size:1.2rem;cursor:pointer">&times;</button></div>
    <div class="dash-card-body text-center">
      <p class="text-muted">Share this link with your customer</p>
      <div style="display:flex;gap:4px;margin:12px 0"><input type="text" class="dash-input" id="newLink" value="<?= htmlspecialchars($paymentlink) ?>" readonly style="flex:1"><button class="btn-primary-p" onclick="(function(){var e=document.getElementById('newLink');e.select();navigator.clipboard.writeText(e.value);Swal.fire({toast:true,position:'top-end',icon:'success',title:'Copied!',showConfirmButton:false,timer:1500})})()"><i class="fa-solid fa-copy"></i></button></div>
    </div>
  </div>
</div>
<?php endif; ?>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>document.addEventListener('DOMContentLoaded',function(){if(typeof jQuery!=='undefined'){jQuery('#linkTable').DataTable({pageLength:10,order:[]});}});</script>

<?php layout_bottom(); ?>
