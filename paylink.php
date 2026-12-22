<?php
// Production: disable error display
error_reporting(0);
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
include "auth/config.php";

$token = '';
$amt = '100.00';
$orderid = 'PLNK'.time().rand(111,999);

// Dynamically get the host and protocol
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST']; // Gets the current domain or IP

// Construct the base URL dynamically
$url = $protocol . $host . '/api/create-order';


if (isset($_GET['link'])) {
    // Retrieve the 'link' parameter value
    $link_value = $_GET['link'];
    if ($_GET['amt'] > 0) {
    $amt = $_GET['amt'];
    }
    
    $user = "SELECT * FROM users WHERE id = '$link_value'";
    $uu = mysqli_query($conn, $user);
    $row = mysqli_fetch_array($uu);

    $token = $row['user_token'] ?? null;
    $cul = $protocol . $host . '/success?oid=' . $orderid;
    
} else {
    echo "Unable to load the URL.";
}


setcookie('order_id_cookie', $orderid, time() + 3600, '/'); // Expires in 1 hour (adjust the expiration time as needed)

// Data to be sent in the POST request
$data = array(
    'customer_mobile' => '1234567890',
    'user_token' => $token,
    'amount' => $amt,
    'order_id' => $orderid,
    'redirect_url' => $cul,
    'remark1' => 'Paylink - '.$orderid,
    'remark2' => 'Demo page txn',
    'plan' => 'link',
);


// Initialize cURL session
$ch = curl_init();

// Set cURL options
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Execute cURL session and store the response
$response = curl_exec($ch);

// Check for cURL errors
if (curl_errno($ch)) {
    echo 'cURL Error: ' . curl_error($ch);
}

// Close cURL session
curl_close($ch);

// Decode the JSON response
$jsonResponse = json_decode($response, true);

if ($jsonResponse && isset($jsonResponse['status'])) {
        if ($jsonResponse['status'] === true) {
            // Order was created successfully
            // echo 'Order Created Successfully<br>';
            // echo 'Order ID: ' . $jsonResponse['result']['orderId'] . '<br>';
            // echo 'Payment URL: ' . $jsonResponse['result']['payment_url'];
            
                // Redirect the user to the payment URL
                $paymentUrl = $jsonResponse['result']['payment_url'];
                header('Location: ' . $paymentUrl);
                exit;
        } else {
            echo 'Message: ' . $jsonResponse['message'];
        }
    } else {
        // Invalid response
        echo 'Invalid API response';
    }


?>
