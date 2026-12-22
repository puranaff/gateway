<?php

include "config.php";
header('Content-Type: application/json');

if (!isset($_POST['ajax_initiate'])) {
    echo json_encode([
        'status' => false,
        'message' => 'Invalid Request'
    ]);
    exit;
}

$page_id = $_POST['page_id'];
$amount = $_POST['amount'];
$cust_name = $_POST['customer_name'];
$cust_mobile = $_POST['customer_mobile'];

$orderid = mt_rand(10000000000,9999999999999);

$data = [
    'customer_mobile' => $cust_mobile,
    'user_token' => $userdata['user_token'], // IMPORTANT
    'amount' => $amount,
    'order_id' => $orderid,
    'redirect_url' => 'https://' . $_SERVER['SERVER_NAME'] . '/success',
    'remark1' => $cust_name,
    'remark2' => $page_id
];

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => 'https://' . $_SERVER['SERVER_NAME'] . '/api/create-order',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query($data)
]);

$response = curl_exec($curl);
curl_close($curl);

$json = json_decode($response, true);

if(
    isset($json['status']) &&
    $json['status'] == true
){
    echo json_encode([
        'status' => true,
        'payment_url' => $json['result']['payment_url']
    ]);
}else{
    echo json_encode([
        'status' => false,
        'message' => $json['message'] ?? 'Failed'
    ]);
}