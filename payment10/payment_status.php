<?php
error_reporting(0);
date_default_timezone_set("Asia/Kolkata");

// --- Configuration Includes ---
// Define the base directory constant
define('ROOT_DIR', realpath(dirname(__FILE__)) . '/../');

// Securely include files using the ROOT_DIR constant
include ROOT_DIR . 'pages/dbFunctions.php';
include ROOT_DIR . 'auth/config.php'; // Contains $conn database connection
include ROOT_DIR . 'pages/dbInfo.php';

// --- Input Handling ---
$byteTransactionId = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['byte_order_status'])) {
    $byteTransactionId = filter_input(INPUT_POST, 'byte_order_status', FILTER_SANITIZE_STRING);
} elseif (isset($_GET['byte_order_status'])) {
    $byteTransactionId = filter_input(INPUT_GET, 'byte_order_status', FILTER_SANITIZE_STRING);
}

if (!$byteTransactionId) {
    // If neither POST nor GET has the required parameter
    // Changed error message to reflect the missing data
    die("MISSING_MERCHANT_REQUEST_ID"); 
}

// 1. Fetch order details using byteTransactionId (which is paytm_txn_ref in orders table)
$sqlSelectOrderscxr = "SELECT order_id, user_token, amount, remark1 FROM orders WHERE paytm_txn_ref = ?";
$stmtSelectOrderscxr = $conn->prepare($sqlSelectOrderscxr);
$stmtSelectOrderscxr->bind_param("s", $byteTransactionId);
$stmtSelectOrderscxr->execute();
$resultSelectOrders = $stmtSelectOrderscxr->get_result();
$cxrrrowOrders = $resultSelectOrders->fetch_assoc();
$stmtSelectOrderscxr->close();

if (!$cxrrrowOrders) {
    die("ORDER_NOT_FOUND_FOR_ID");
}

$order_id = $cxrrrowOrders['order_id'];
$user_token = $cxrrrowOrders['user_token'];
$db_amount = $cxrrrowOrders['amount'];
$cxrremark1 = $cxrrrowOrders['remark1'];

// 2. Check if the order has already been processed (STATUS = SUCCESS)
$sqlCheckStatus = "SELECT status FROM orders WHERE order_id=?";
$stmtCheckStatus = $conn->prepare($sqlCheckStatus);
$stmtCheckStatus->bind_param("s", $order_id);
$stmtCheckStatus->execute();
$resultCheckStatus = $stmtCheckStatus->get_result();
if ($resultCheckStatus->num_rows > 0) {
    $rowCheckStatus = $resultCheckStatus->fetch_assoc();
    if ($rowCheckStatus['status'] === 'SUCCESS') {
        echo 'success'; // Already successful
        $stmtCheckStatus->close();
        $conn->close();
        exit;
    }
}
$stmtCheckStatus->close();

// --- QUINTUSPAY STATUS CHECK LOGIC STARTS HERE ---

// 3. Fetch Quintuspay AUTH TOKEN (column name: authToken)
$sql_fetch_token = "SELECT authToken FROM quintuspay_token WHERE user_token = ? AND status='Active'";
$stmt = $conn->prepare($sql_fetch_token);
$stmt->bind_param('s', $user_token);
$stmt->execute();
$res_q = $stmt->get_result();
$token_row = $res_q->fetch_assoc();
$stmt->close();

if (!$token_row || !isset($token_row['authToken'])) {
    // If token is missing, we cannot check the status, so treat as PENDING/ERROR.
    // die("QUINTUSPAY_AUTH_TOKEN_NOT_FOUND");
    echo "PENDING";
    $conn->close();
    exit;
}

$authToken = $token_row['authToken'];

// --- Quintuspay API Call ---
$api_url = "https://qr.pay0.shop/api/quintus/status.php";

$data = [
    'authorization_token' => $authToken, 
    'merchant_request_id' => $byteTransactionId,
    'expected_amount' => $db_amount
];


$ch = curl_init($api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);


$response = curl_exec($ch);

$curl_error = curl_error($ch);
curl_close($ch);

if ($curl_error) {
    echo 'PENDING';
    $conn->close();
    exit;
}

// Decode JSON response
$response_data = json_decode($response, true);

// --- Process API Response ---
$api_status = isset($response_data['status']) ? strtoupper($response_data['status']) : 'ERROR';
$utr = isset($response_data['utr']) ? $response_data['utr'] : '';
$final_status = 'PENDING';

if ($api_status === 'SUCCESS') {
    // Extract necessary details from new API response format
    $received_amount = isset($response_data['received_amount']) ? $response_data['received_amount'] : $db_amount;
    $payerName = isset($response_data['payer_name']) ? $response_data['payer_name'] : 'NA';
    $payerVPA = isset($response_data['payer_vpa']) ? $response_data['payer_vpa'] : 'NA';
    
    // Update order status in the database
    $update_query = "UPDATE orders SET status = 'SUCCESS', utr=?, amount=?, customer_name=?, description=? WHERE order_id = ?";
    $stmt = $conn->prepare($update_query);
    // Bind: s (utr), s (amount), s (payerName), s (payerVPA), s (order_id)
    $stmt->bind_param('sssss', $utr, $received_amount, $payerName, $payerVPA, $order_id);
    
    if ($stmt->execute()) {
        $final_status = 'SUCCESS';
        
        // 4. Fetch User Callback URL for final callback
        $sqlSelectUser = "SELECT callback_url FROM users WHERE user_token=?";
        $stmtSelectUser = $conn->prepare($sqlSelectUser);
        $stmtSelectUser->bind_param("s", $user_token);
        $stmtSelectUser->execute();
        $resultSelectUser = $stmtSelectUser->get_result();
        $rowUser = $resultSelectUser->fetch_assoc();
        $stmtSelectUser->close();
        
        $callback_url = $rowUser['callback_url'] ?? '';

        // --- Send Callback ---
        if ($callback_url) {
            $postData = array(
                'order_id' => htmlspecialchars_decode($order_id),
                'status' => 'SUCCESS',
                'remark1' => urlencode($cxrremark1),
                'utr' => $utr // Send UTR in callback
            );

            $ch_callback = curl_init($callback_url);
            curl_setopt($ch_callback, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch_callback, CURLOPT_POST, true);
            curl_setopt($ch_callback, CURLOPT_POSTFIELDS, http_build_query($postData));
            curl_exec($ch_callback);
            curl_close($ch_callback);
        }
        
        echo 'success';
    } else {
        // Database update failed
        $final_status = 'PENDING';
        echo 'PENDING';
    }
    $stmt->close();

} elseif ($api_status === 'PENDING' || $api_status === 'PROCESSING') {
    $final_status = 'PENDING';
    echo 'PENDING';
} elseif ($api_status === 'FAILURE' || $api_status === 'FAILED') {
    // If API explicitly returns FAILURE
    $final_status = 'FAILURE';
    echo 'FAILURE';
} else {
    // Default to PENDING for unexpected API response
    $final_status = 'PENDING';
    echo 'PENDING';
}
// --- QUINTUSPAY STATUS CHECK LOGIC ENDS HERE ---

$conn->close();
?>