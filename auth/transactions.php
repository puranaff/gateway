<?php
/**
 * auth/transactions.php — Transaction history with DataTables
 */
$page_title = 'Transactions';
include "header.php";

$extra_head = '<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">';
$GLOBALS['layout_extra_head'] = $extra_head;
?>

<div class="dash-page-heading">
  <h1><i class="fa-solid fa-arrows-rotate"></i> Transactions</h1>
  <p class="text-muted">View all your payment transactions</p>
</div>

<div class="dash-card">
  <div class="dash-card-body">
    <div class="dash-table-wrap">
      <table class="dash-table" id="txnTable">
        <thead>
          <tr>
            <th>#</th><th>Mobile</th><th>Date Time</th><th>Merchant</th>
            <th>Gateway Txn</th><th>Bank RRN</th><th>Order ID</th><th>Amount</th><th>Status</th>
          </tr>
        </thead>
        <tbody>
<?php
if ($userdata['role'] == 'User') {
    $token = $userdata['user_token'];
    $query = "SELECT `id`,`create_date`,`gateway_txn`,`customer_mobile`,`method`,`utr`,`byteTransactionId`,`order_id`,`amount`,`status` FROM `orders` WHERE user_token='$token' ORDER BY `create_date` DESC";
    $query_run = mysqli_query($conn, $query);
    if ($query_run) {
        while ($row = mysqli_fetch_assoc($query_run)) {
            $st = $row['status'] == 'SUCCESS' ? '<span class="dash-badge dash-badge-success">Success</span>' : '<span class="dash-badge dash-badge-warning">Pending</span>';
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['customer_mobile']) . "</td>";
            echo "<td>" . htmlspecialchars($row['create_date']) . "</td>";
            echo "<td>" . htmlspecialchars($row['method']) . "</td>";
            echo "<td>" . htmlspecialchars($row['gateway_txn']) . "</td>";
            echo "<td>" . htmlspecialchars($row['utr']) . "</td>";
            echo "<td>" . htmlspecialchars($row['order_id']) . "</td>";
            echo "<td>₹" . htmlspecialchars($row['amount']) . "</td>";
            echo "<td>$st</td>";
            echo "</tr>";
        }
    }
} else {
    $query = "SELECT * FROM `orders` ORDER BY id DESC";
    $query_run = mysqli_query($conn, $query);
    if ($query_run) {
        while ($row = mysqli_fetch_assoc($query_run)) {
            $st = $row['status'] == 'SUCCESS' ? '<span class="dash-badge dash-badge-success">Success</span>' : ($row['status'] == 'FAILURE' ? '<span class="dash-badge dash-badge-danger">Failed</span>' : '<span class="dash-badge dash-badge-warning">Pending</span>');
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['customer_mobile']) . "</td>";
            echo "<td>" . htmlspecialchars($row['create_date']) . "</td>";
            echo "<td>" . htmlspecialchars($row['method']) . "</td>";
            echo "<td>" . htmlspecialchars($row['gateway_txn']) . "</td>";
            echo "<td>" . htmlspecialchars($row['utr']) . "</td>";
            echo "<td>" . htmlspecialchars($row['order_id']) . "</td>";
            echo "<td>₹" . htmlspecialchars($row['amount']) . "</td>";
            echo "<td>$st</td>";
            echo "</tr>";
        }
    }
}
?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded',function(){
  if(typeof jQuery!=='undefined'){jQuery('#txnTable').DataTable({pageLength:10,order:[]});}
  else{new simpleDatatables.DataTable('#txnTable',{perPage:10});}
});
</script>

<?php layout_bottom(); ?>
