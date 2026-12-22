<?php
include "config.php";
header('Content-Type: application/json');

$order_id = isset($_GET['order_id']) ? mysqli_real_escape_string($conn, $_GET['order_id']) : '';

if (empty($order_id)) {
    echo json_encode(['status' => 'PENDING']);
    exit;
}

$query = mysqli_query($conn, "SELECT `status` FROM `orders` WHERE `order_id` = '$order_id'");
$row = mysqli_fetch_assoc($query);

if ($row && $row['status'] === 'SUCCESS') {
    echo json_encode(['status' => 'SUCCESS']);
} else {
    echo json_encode(['status' => 'PENDING']);
}
?>