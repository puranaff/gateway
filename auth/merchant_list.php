<?php
/**
 * auth/merchant_list.php — Admin: Manage registered merchants
 */
$page_title = 'Merchant List';
include "header.php";

if (!isset($userdata['role']) || $userdata["role"] != 'Admin') {
    echo '<script>window.location.href = "dashboard";</script>';
    exit;
}

/* Delete handler (preserved from original) */
if (isset($_POST['delete'])) {
    $mb = mysqli_real_escape_string($conn, $_POST['mobileno']);
    $del = "DELETE FROM `users` WHERE mobile='$mb'";
    $rpt = mysqli_query($conn, $del);
    $icon = $rpt ? 'success' : 'error';
    $title = $rpt ? 'User Deleted Successfully!!' : 'User Delete Failure!!';
    echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
    echo "<script>Swal.fire({icon:'$icon',title:'$title',confirmButtonText:'Ok!',allowOutsideClick:false,allowEscapeKey:false}).then(r=>{if(r.isConfirmed)window.location.href='merchant_list';});</script>";
    exit;
}
?>

<div class="dash-page-heading">
  <h1><i class="fa-solid fa-users"></i> Merchant List</h1>
  <a href="add_merchant" class="btn-primary-p"><i class="fa-solid fa-plus"></i> Add Merchant</a>
</div>

<div class="dash-card">
  <div class="dash-card-body">
    <div class="dash-table-wrap">
      <table class="dash-table" id="merchantTable">
        <thead>
          <tr>
            <th>#</th><th>Name</th><th>Role</th><th>Shop</th><th>Mobile</th>
            <th>PAN</th><th>Aadhaar</th><th>Address</th><th>Expiry</th><th>Actions</th>
          </tr>
        </thead>
        <tbody>
<?php
$query = "SELECT `id`,`name`,`mobile`,`role`,`company`,`pan`,`aadhaar`,`location`,`expiry` FROM `users` WHERE role='User'";
$query_run = mysqli_query($conn, $query);
if ($query_run) {
    while ($row = mysqli_fetch_assoc($query_run)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
        echo "<td><span class='dash-badge dash-badge-info'>" . htmlspecialchars($row['role']) . "</span></td>";
        echo "<td>" . htmlspecialchars($row['company']) . "</td>";
        echo "<td>" . htmlspecialchars($row['mobile']) . "</td>";
        echo "<td>" . htmlspecialchars($row['pan']) . "</td>";
        echo "<td>" . htmlspecialchars($row['aadhaar']) . "</td>";
        echo "<td>" . htmlspecialchars($row['location']) . "</td>";
        echo "<td>" . htmlspecialchars($row['expiry']) . "</td>";
        echo "<td><div class='dash-actions'>";
        echo "<form action='edituser.php' method='post'><input type='hidden' name='mobileno' value='" . htmlspecialchars($row['mobile']) . "'><button class='btn-sm btn-outline-p' name='edituser'><i class='fa-solid fa-pen'></i></button></form>";
        echo "<form action='" . htmlspecialchars($_SERVER["PHP_SELF"]) . "' method='POST' onsubmit=\"return confirm('Delete this user?')\"><input type='hidden' name='mobileno' value='" . htmlspecialchars($row['mobile']) . "'><button class='btn-sm' style='color:#ef4444;border-color:#ef4444' name='delete'><i class='fa-solid fa-trash'></i></button></form>";
        echo "</div></td>";
        echo "</tr>";
    }
}
?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded',function(){
  if(typeof jQuery!=='undefined'){jQuery('#merchantTable').DataTable({pageLength:10,order:[],responsive:true});}
});
</script>

<?php layout_bottom(); ?>
