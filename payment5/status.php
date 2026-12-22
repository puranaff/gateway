<?php

// 0) Setup
date_default_timezone_set('Asia/Kolkata');
header('Content-Type: application/json');

date_default_timezone_set("Asia/Kolkata");
include "../pages/dbFunctions.php";
include "../pages/dbInfo.php";

include "../auth/config.php";

// 2) Parse incoming JSON for order_id
$input    = json_decode(file_get_contents('php://input'), true);
$order_id = $input['order_id'] ?? '';
if (!$order_id) {
    echo json_encode(['status'=>'ERROR','message'=>'Missing order_id']);
    exit;
}

// 3) Fetch the payment session
$stmt = $conn->prepare("
    SELECT pay_token,
           status,
           upi_id,
           session_amount,
           create_timestamp,
           expire_timestamp
      FROM amazonpay_session_information
     WHERE order_id = ?
     LIMIT 1
");
$stmt->bind_param("s", $order_id);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows === 0) {
    echo json_encode(['status'=>'ERROR','message'=>'Session not found']);
    exit;
}
$stmt->bind_result($pay_token, $status, $upi_id, $session_amount, $create_ts, $expire_ts);
$stmt->fetch();
$stmt->close();

// 4) If already finalized, return immediately
if ($status !== 'PENDING') {
    echo json_encode(['status' => $status]);
    exit;
}

// 5) Check expiration
$now = date('Y-m-d H:i:s');
if ($expire_ts < $now) {
    $upd = $conn->prepare("
        UPDATE amazonpay_session_information
           SET status = 'FAILURE'
         WHERE pay_token = ?
    ");
    $upd->bind_param("s", $pay_token);
    $upd->execute();
    $upd->close();

    echo json_encode(['status' => 'FAILURE']);
    exit;
}

// 6) Fetch order metadata (to update orders table later)
$stmt = $conn->prepare("
    SELECT user_token, user_id
      FROM orders
     WHERE order_id = ?
     LIMIT 1
");
$stmt->bind_param("s", $order_id);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows === 0) {
    echo json_encode(['status'=>'ERROR','message'=>'Order meta not found']);
    exit;
}
$stmt->bind_result($user_token, $user_id);
$stmt->fetch();
$stmt->close();

// 7) Fetch Amazonpay credentials for this user
$stmt = $conn->prepare("
    SELECT cookie
      FROM amazon_pay
     WHERE user_token = ?
       AND user_id    = ?
     LIMIT 1
");
$stmt->bind_param("si", $user_token, $user_id);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows === 0) {
    echo json_encode(['status'=>'ERROR','message'=>'Merchant credentials not found']);
    exit;
}
$stmt->bind_result($apiCookie);
$stmt->fetch();
$stmt->close();

$reqdata = json_encode(["mrt_token" => $apiCookie ,"txnid" => $order_id, "amount" => $session_amount, "create" => strtotime($create_ts), "expire" => strtotime($expire_ts)]);
$url = 'http://qr.pay0.shop/api/amazonpay/payment_verify.php';
  

// Initialize cURL session
$ch = curl_init($url);

// Set cURL options
curl_setopt($ch, CURLOPT_POST, true);  // Set method to POST
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);  // Follow redirects
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTREDIR, CURL_REDIR_POST_ALL);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);  // Set content type to JSON
curl_setopt($ch, CURLOPT_POSTFIELDS, $reqdata);  // Send data as JSON

// Execute the cURL request
$response = curl_exec($ch);

// echo $response;
// exit;

$result = json_decode($response,true);

curl_close($curl);
            
            if($result["status"] == 'SUCCESS'){
                
            $bankReferenceId = $result["utr"];    
            $paymentMethod = $result["payment_method"];    
            $sender = $result["sender"];
    
    
                    $upd = $conn->prepare("
                        UPDATE amazonpay_session_information
                           SET status = 'SUCCESS',
                               utr    = ?
                         WHERE pay_token = ?
                    ");
                    $upd->bind_param("ss", $bankReferenceId, $pay_token);
                    $upd->execute();
                    $upd->close();

                    // 9c) Update orders table to SUCCESS
                    $updOrd = $conn->prepare("
                        UPDATE orders
                           SET status = 'SUCCESS'
                         WHERE order_id = ?
                    ");
                    $updOrd->bind_param("s", $order_id);
                    $updOrd->execute();
                    $updOrd->close();


            
            echo 'success';
            
            }else if($result["status"] == 'FAILED'){
            echo 'FAILED';
                
            } else {
            echo 'PENDING';
        }

// 10) Return final status
echo json_encode(['status' => $status]);
$conn->close();
