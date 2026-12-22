<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

// Define constants
define('ROOT_DIR', realpath(dirname(__FILE__)) . '/../');

// Include required files
include ROOT_DIR . 'pages/dbFunctions.php';
include ROOT_DIR . 'auth/config.php';
include ROOT_DIR . 'pages/dbInfo.php';

/**
 * Send response and exit
 */
function sendResponse($status, $message, $additionalData = []) {
    if ($status === 'success') {
        $callback_url = $additionalData['cb'];
        $order_id = $additionalData['oid'];
        $cxrremark1 = $additionalData['rem'];
        $UTR = $additionalData['utr'];
        $conn = $additionalData['con'];
    
        // Send callback
        $postData = array(
            'order_id' => htmlspecialchars_decode($order_id),
            'status' => 'SUCCESS',
            'remark1' => urlencode($cxrremark1)
        );

        $ch = curl_init($callback_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
        curl_exec($ch);
        curl_close($ch);

        // Update database
        $sql = "UPDATE orders SET status='SUCCESS' WHERE order_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $order_id);
        $stmt->execute();
        $stmt->close();

        // $sql = "UPDATE reports SET status='TXN_SUCCESS' WHERE order_id=?";
        // $stmt = $conn->prepare($sql);
        // $stmt->bind_param("s", $order_id);
        // $stmt->execute();
        // $stmt->close();

        $sql = "UPDATE orders SET utr=? WHERE order_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $UTR, $order_id);
        $stmt->execute();
        $stmt->close();
        
        echo $status;
    } else {
        echo $status;
    }
    exit;
}

/**
 * Get order data from database
 */
function getOrderData($conn, $order_id, $user_token) {
    $sql = "SELECT description AS db_description, remark1, amount, upiLink AS merchentMobile, user_id, user_token
            FROM orders WHERE order_id = ? AND user_token = ? LIMIT 1";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $order_id, $user_token);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    $stmt->close();

    if (!$data) {
        sendResponse('FAILURE', 'Order not found');
    }

    return $data;
}

/**
 * Get Google Pay tokens from database
 */
function getGooglePayData($conn, $user_token, $merchantMobile) {
    $sql = "SELECT phoneNumber, AT, FREQ_RAW, COOKIE 
            FROM googlepay_tokens 
            WHERE user_token = ? AND phoneNumber = ? LIMIT 1";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $user_token, $merchantMobile);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    $stmt->close();
    
    return $data;
}

/**
 * Get user data from database
 */
function getUserData($conn, $user_token) {
    $sql = "SELECT callback_url FROM users WHERE user_token = ? LIMIT 1";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user_token);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    $stmt->close();
    
    return $data;
}

/**
 * Call the status API
 */
function callStatusAPI($txnId, $amount, $googlepayData) {
    $postData = [
        'txn_id' => $txnId,
        'amount' => $amount,
        'googlepay_at' => $googlepayData['AT'],
        'googlepay_freq_raw' => $googlepayData['FREQ_RAW'],
        'googlepay_cookie' => $googlepayData['COOKIE']
    ];
    
    $ch = curl_init('https://qr.pay0.shop/api/googlepay/status.php');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($postData),
        CURLOPT_TIMEOUT => 30
    ]);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    return $response;
}

// ===== MAIN EXECUTION =====

try {
    // Get input parameters
    $order_id = $_POST['order_id'] ?? '';
    $user_token = $_POST['user_token'] ?? '';
    
    if (empty($order_id) || empty($user_token)) {
        sendResponse('FAILURE', 'Missing parameters');
    }
    
    // Get data from database
    $orderData = getOrderData($conn, $order_id, $user_token);
    $txnId = $orderData['db_description'] ?? '';
    $amount = $orderData['amount'] ?? '';
    
    $googlepayData = getGooglePayData($conn, $orderData['user_token'], $orderData['merchentMobile']);
    $userData = getUserData($conn, $orderData['user_token']);
    
    if (!$googlepayData || !$googlepayData['AT'] || !$googlepayData['FREQ_RAW'] || !$googlepayData['COOKIE']) {
        sendResponse('pending', 'Google Pay config missing');
    }
    
    // Call API to check status
    $apiResponse = callStatusAPI($txnId, $amount, $googlepayData);
    
    // Process API response
    if (strpos($apiResponse, 'success:') === 0) {
        // Extract UTR and payer UPI from response
        list($status, $utr, $payerupi) = explode(':', $apiResponse);
        
        // Update orders with UTR and payer UPI
        // $update_queries[] = "UPDATE `orders` SET status='SUCCESS', utr='$utr', payerUpi='$payerupi' WHERE order_id='$order_id' AND user_token='$user_token'";
        
        // foreach ($update_queries as $query) {
        //     setXbyY($query);
        // }
        
        sendResponse('success', 'Transaction completed', [
            'cb' => $userData['callback_url'],
            'oid' => $order_id,
            'rem' => $orderData['remark1'],
            'utr' => $utr,
            'con' => $conn
        ]);
        
    } else if ($apiResponse === 'pending') {
        echo 'pending';
    } else {
        echo 'FAILURE';
    }
    
} catch (Exception $e) {
    echo 'FAILURE';
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>