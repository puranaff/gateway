<?php

$url = 'https://qr.pay0.shop/secret/create_qr.php';

// Data to be sent in the POST request
$data = [
    'data' => 'https://qr.pay0.shop',
    'ecc' => 'M',
    'size' => 8
];

$jsonData = json_encode($data);

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    echo 'Error: ' . curl_error($ch);
} elseif ($http_code == 403) {
    print_r($response);
    echo 'Your IP is not active, kindly contact us to activate your IP address.';
} else {
    
    header('Location: install.php');
    echo 'Your IP seems OK!';
    exit;
}

curl_close($ch);

?>