<?php
// status.php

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
      FROM bharatpe_session_information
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
        UPDATE bharatpe_session_information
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

// 7) Fetch BharatPe credentials for this user
$stmt = $conn->prepare("
    SELECT merchantId, token, cookie
      FROM bharatpe_tokens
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
$stmt->bind_result($merchantId, $apiToken, $apiCookie);
$stmt->fetch();
$stmt->close();

// 8) Call BharatPe transaction API
$fromDate = date('Y-m-d', strtotime('-2 days'));
$toDate   = date('Y-m-d');
$url = "https://payments-tesseract.bharatpe.in/api/v1/merchant/transactions"
     . "?module=PAYMENT_QR"
     . "&merchantId=" . urlencode($merchantId)
     . "&sDate="       . urlencode($fromDate)
     . "&eDate="       . urlencode($toDate);

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER     => [
        "token: {$apiToken}",
        "Cookie: {$apiCookie}",
        "User-Agent: PHP"
    ],
]);
$response = curl_exec($ch);
curl_close($ch);

// 9) Process API response
if ($response !== false) {
    $apiData = json_decode($response, true);
    if (!empty($apiData['data']['transactions']) && is_array($apiData['data']['transactions'])) {
        foreach ($apiData['data']['transactions'] as $tx) {
            if (
                ($tx['type']   ?? '') === 'PAYMENT_RECV'
                && ($tx['status'] ?? '') === 'SUCCESS'
            ) {
                $amt     = floatval($tx['amount']);
                $ms      = intval($tx['paymentTimestamp']);
                $ts      = date('Y-m-d H:i:s', intval($ms / 1000));
                $bankRef = $tx['bankReferenceNo'] ?? '';

                // 9a) Match on amount & timeframe
                if (
                    abs($amt - $session_amount) < 0.0001
                    && $create_ts <= $ts
                    && $expire_ts >= $ts
                ) {
                    // 9b) Update session: SUCCESS + save UTR
                    $upd = $conn->prepare("
                        UPDATE bharatpe_session_information
                           SET status = 'SUCCESS',
                               utr    = ?
                         WHERE pay_token = ?
                    ");
                    $upd->bind_param("ss", $bankRef, $pay_token);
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

                    $status = 'SUCCESS';
                    break;
                }
            }
        }
    }
}

// 10) Return final status
echo json_encode(['status' => $status]);
$conn->close();
