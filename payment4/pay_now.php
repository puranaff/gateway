<?php
date_default_timezone_set("Asia/Kolkata");
include "../pages/dbFunctions.php";
include "../pages/dbInfo.php";

include "../auth/config.php";

// 1) Read the token from the link
$link_token = $_GET["token"] ?? '';
if (!$link_token) {
    die("Invalid request");
}

// 2) Fetch order_id & created_at from payment_links
$sql_fetch_order = "
    SELECT order_id, created_at
      FROM payment_links
     WHERE link_token = '$link_token'
";
$result = getXbyY($sql_fetch_order);
if (count($result) === 0) {
    die("Token not found or expired");
}

$order_id   = $result[0]['order_id'];
$created_at = strtotime($result[0]['created_at']);
$current    = time();

// 3) Expire after 5 minutes
if (($current - $created_at) > 5 * 60) {
    die("Token has expired");
}

// 4) Load order details
$res_p = getXbyY("SELECT * FROM orders WHERE order_id = '$order_id'");
$amount        = $res_p[0]['amount'];
$user_token    = $res_p[0]['user_token'];
$redirect_url  = $res_p[0]['redirect_url'] ?: 'https://' . $_SERVER['HTTP_HOST'] . '/';
$cxrkalwaremark = $res_p[0]['byteTransactionId'];

// 5) Load UPI ID and customer name
$res_upi = getXbyY("SELECT Upiid FROM bharatpe_tokens WHERE user_token = '$user_token'");
$upi_id  = $res_upi[0]['Upiid'];

$res_usr = getXbyY("SELECT name FROM users WHERE user_token = '$user_token'");
$unitId  = $res_usr[0]['name'];

// 6) Build unique txn ref & QR payload
$asdasd23       = "ARC" . rand(111,999) . time() . rand(1,100);
$cxrbytectxnref = time() . rand(11111,99999);

$upi_uri = "upi://pay?"
         . "pa=" . urlencode($upi_id)
         . "&am=" . urlencode($amount)
         . "&pn=" . urlencode($unitId)
         . "&tn=" . urlencode($asdasd23)
         . "&tr=" . urlencode($cxrbytectxnref);

$qr_code_url = "https://api.qrserver.com/v1/create-qr-code/"
             . "?size=300x300&data=" . urlencode($upi_uri);

// 7) Insert a session record
$session_amount   = $amount;
$pay_token        = bin2hex(random_bytes(4));
$create_timestamp = date('Y-m-d H:i:s', strtotime('-1 minute'));
$expire_timestamp = date('Y-m-d H:i:s', strtotime('+2 minute'));
$status           = 'PENDING';


$stmt = $conn->prepare("
    INSERT INTO bharatpe_session_information
      (order_id, upi_id, amount, session_amount, pay_token, create_timestamp, expire_timestamp, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param(
    "ssddssss",
    $order_id,
    $upi_id,
    $amount,
    $session_amount,
    $pay_token,
    $create_timestamp,
    $expire_timestamp,
    $status
);
$stmt->execute();
$stmt->close();
$conn->close();

// 8) Build payment redirect URL
$payment_url = "https://" . $_SERVER['HTTP_HOST'] . "/payment4/pay0.php?pay_token=" . urlencode($pay_token);

// 9) Redirect the user immediately
header("Location: $payment_url");
exit;
?>
