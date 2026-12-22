<?php
// Include the database connection
include "config.php";

// ===== 1. Fetch Site Settings =====
$query = "SELECT * FROM site_settings LIMIT 1";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $site_settings = mysqli_fetch_assoc($result);
} else {
    // Variable uninitialized a nih loh nan array ruak kan pe hmasa ber ang
    $site_settings = [
        'brand_name' => 'UPI Gateway',
        'logo_url' => 'myassets/images/favicon.png',
        'whatsapp_number' => ''
    ];
    // Error tlar lêt tawp lovin html comment-ah kan thup rih dawn nia
    echo "";
}

// ===== 2. Fetch API Settings (I code lo chhiatna lai sakhaw thuruk kha) =====
// I table hming a zirin 'api_settings' emaw 'settings' tih kha thlak mai rawh
$api_query = "SELECT * FROM api_settings LIMIT 1"; 
$api_result = mysqli_query($conn, $api_query);

if ($api_result && mysqli_num_rows($api_result) > 0) {
    $api_settings = mysqli_fetch_assoc($api_result);
} else {
    $api_settings = [];
}
?>