<?php
// Define the base directory constant
define('PROJECT_ROOT', realpath(dirname(__FILE__)) . '/../');

// Securely include files using the PROJECT_ROOT constant
include PROJECT_ROOT . 'pages/dbFunctions.php';
include PROJECT_ROOT . 'pages/dbInfo.php';
include PROJECT_ROOT . 'auth/config.php';

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

function isInteger($value)
{
    return filter_var($value, FILTER_VALIDATE_INT) !== false;
}

function isCustomerNumberValid($value)
{
    return isInteger($value) && strlen($value) <= 10;
}

function RandomNumber($length)
{
    $str = "";
    for ($i = 0; $i < $length; $i++) {
        $str .= mt_rand(0, 9);
    }
    return $str;
}

function GenRandomString($length = 10)
{
    $characters =
        "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
    $charactersLength = strlen($characters);
    $randomString = "";
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

function generateUniqueToken()
{
    $token = time() . bin2hex(random_bytes(16)) . rand(1, 50);
    return hash("sha256", $token);
}

// Function to process HDFC order
function processHdfcOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date)
{
    $link_token = generateUniqueToken();
    $payzerotoday = date("Y-m-d H:i:s");

    // Insert the link_token into the payment_links table with the current date and time
    $sql_insert_link = "INSERT INTO payment_links (link_token, order_id, created_at) VALUES ('$link_token', '$order_id', '$payzerotoday')";
    setXbyY($sql_insert_link);

    // Construct the payment link
    $payment_link = "https://" . $_SERVER["SERVER_NAME"] . "/payment/instant-pay/" . $link_token;
    $gateway_txn1 = rand(1000000000, 9999999999);

    $method = "HDFC";
    $currentTimestamp = date("Y-m-d H:i:s");
    $mTxnid = "";
    $diss = "";
    $sql = "INSERT INTO orders (gateway_txn, amount, order_id, status, user_token, utr, customer_mobile, redirect_url, method, upiLink, description, create_date, remark1, remark2, user_id, byteTransactionId, HDFC_TXNID)
VALUES ('$gateway_txn1', '$amount', '$order_id', 'PENDING', '$user_token', '', '$customer_mobile', '$redirect_url', '$method', '', '$diss', '$currentTimestamp', '$remark1', '$remark2', '$bydb_unq_user_id', '$byteorderid', '$mTxnid')";

    setXbyY($sql);
    http_response_code(201); // Created
    echo json_encode([
        "status" => true,
        "message" => "Order Created Successfully",
        "result" => [
            "orderId" => $order_id,
            "payment_url" => $payment_link,
        ],
    ]);
    exit();
}

// Function to process PhonePe order
function processPhonePeOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date)
{
    $link_token = generateUniqueToken();
    $payzerotoday = date("Y-m-d H:i:s");

    // Insert the link_token into the payment_links table with the current date and time
    $sql_insert_link = "INSERT INTO payment_links (link_token, order_id, created_at) VALUES ('$link_token', '$order_id', '$payzerotoday')";
    setXbyY($sql_insert_link);

    // Construct the payment link
    $payment_link = "https://" . $_SERVER["SERVER_NAME"] . "/payment2/instant-pay/" . $link_token;

    $gateway_txn = uniqid();
    $currentTimestamp = date("Y-m-d H:i:s");

    $sql = "INSERT INTO orders (gateway_txn, amount, order_id, status, user_token, utr, customer_mobile, redirect_url, Method, byteTransactionId, create_date, remark1, remark2, user_id)
VALUES ('$gateway_txn', '$amount', '$order_id', 'PENDING', '$user_token', '', '$customer_mobile', '$redirect_url', 'PhonePe', '$byteorderid', '$currentTimestamp', '$remark1', '$remark2', '$bydb_unq_user_id')";

    setXbyY($sql);
    http_response_code(201); // Created
    echo json_encode([
        "status" => true,
        "message" => "Order Created Successfully",
        "result" => [
            "orderId" => $order_id,
            "payment_url" => $payment_link,
        ],
    ]);
    exit();
}

// Function to process Paytm order
function processPaytmOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date)
{
    $link_token = generateUniqueToken();
    $payzerotoday = date("Y-m-d H:i:s");

    // Insert the link_token into the payment_links table with the current date and time
    $sql_insert_link = "INSERT INTO payment_links (link_token, order_id, created_at) VALUES ('$link_token', '$order_id', '$payzerotoday')";
    setXbyY($sql_insert_link);

    // Construct the payment link
    $payment_link = "https://" . $_SERVER["SERVER_NAME"] . "/payment3/instant-pay/" . $link_token;

    $gateway_txn = uniqid();
    $currentTimestamp = date("Y-m-d H:i:s");
    $bytetxn_ref_id = GenRandomString() . time();

    $sql = "INSERT INTO orders (paytm_txn_ref, gateway_txn, amount, order_id, status, user_token, utr, customer_mobile, redirect_url, Method, byteTransactionId, create_date, remark1, remark2, user_id)
VALUES ('$bytetxn_ref_id', '$gateway_txn', '$amount', '$order_id', 'PENDING', '$user_token', '', '$customer_mobile', '$redirect_url', 'Paytm', '$byteorderid', '$currentTimestamp', '$remark1', '$remark2', '$bydb_unq_user_id')";

    setXbyY($sql);
    http_response_code(201); // Created
    echo json_encode([
        "status" => true,
        "message" => "Order Created Successfully",
        "result" => [
            "orderId" => $order_id,
            "payment_url" => $payment_link,
        ],
    ]);
    exit();
}

// Function to process Bharatpe order
function processBharatpeOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date)
{
    $link_token = generateUniqueToken();
    $payzerotoday = date("Y-m-d H:i:s");

    // Insert the link_token into the payment_links table with the current date and time
    $sql_insert_link = "INSERT INTO payment_links (link_token, order_id, created_at) VALUES ('$link_token', '$order_id', '$payzerotoday')";
    setXbyY($sql_insert_link);

    // Construct the payment link
    $payment_link = "https://" . $_SERVER["SERVER_NAME"] . "/payment4/instant-pay/" . $link_token;

    $gateway_txn = uniqid();
    $currentTimestamp = date("Y-m-d H:i:s");
    $sql = "INSERT INTO orders (gateway_txn, amount, order_id, status, user_token, utr, customer_mobile, redirect_url, Method, byteTransactionId, create_date, remark1, remark2, user_id)
VALUES ('$gateway_txn', '$amount', '$order_id', 'PENDING', '$user_token', '', '$customer_mobile', '$redirect_url', 'Bharatpe', '$byteorderid', '$currentTimestamp', '$remark1', '$remark2', '$bydb_unq_user_id')";

    setXbyY($sql);
    http_response_code(201); // Created
    echo json_encode([
        "status" => true,
        "message" => "Order Created Successfully",
        "result" => [
            "orderId" => $order_id,
            "payment_url" => $payment_link,
        ],
    ]);
    exit();
}

// Function to process Googlepay order
function processGooglepayOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date)
{
    $link_token = generateUniqueToken();
    $payzerotoday = date("Y-m-d H:i:s");

    // Insert the link_token into the payment_links table with the current date and time
    $sql_insert_link = "INSERT INTO payment_links (link_token, order_id, created_at) VALUES ('$link_token', '$order_id', '$payzerotoday')";
    setXbyY($sql_insert_link);

    // Construct the payment link
    $payment_link = "https://" . $_SERVER["SERVER_NAME"] . "/payment9/instant-pay/" . $link_token;

    $gateway_txn = uniqid();
    $currentTimestamp = date("Y-m-d H:i:s");
    $sql = "INSERT INTO orders (gateway_txn, amount, order_id, status, user_token, utr, customer_mobile, redirect_url, Method, byteTransactionId, create_date, remark1, remark2, user_id)
VALUES ('$gateway_txn', '$amount', '$order_id', 'PENDING', '$user_token', '', '$customer_mobile', '$redirect_url', 'Googlepay', '$byteorderid', '$currentTimestamp', '$remark1', '$remark2', '$bydb_unq_user_id')";

    setXbyY($sql);
    http_response_code(201); // Created
    echo json_encode([
        "status" => true,
        "message" => "Order Created Successfully",
        "result" => [
            "orderId" => $order_id,
            "payment_url" => $payment_link,
        ],
    ]);
    exit();
}

// Function to process Freecharge order
function processFreechargeOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date)
{
    $link_token = generateUniqueToken();
    $payzerotoday = date("Y-m-d H:i:s");

    // Insert the link_token into the payment_links table with the current date and time
    $sql_insert_link = "INSERT INTO payment_links (link_token, order_id, created_at) VALUES ('$link_token', '$order_id', '$payzerotoday')";
    setXbyY($sql_insert_link);

    // Construct the payment link
    $payment_link = "https://" . $_SERVER["SERVER_NAME"] . "/payment6/instant-pay/" . $link_token;

    $gateway_txn = uniqid();
    $googletxnnote = "ATC" . substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789"), 0, 5) . time();
    $currentTimestamp = date("Y-m-d H:i:s");
    $sql = "INSERT INTO orders (gateway_txn,paytm_txn_ref, amount, order_id, status, user_token, utr, customer_mobile, redirect_url, Method, byteTransactionId, create_date, remark1, remark2, user_id)
VALUES ('$gateway_txn', '$googletxnnote' ,'$amount', '$order_id', 'PENDING', '$user_token', '', '$customer_mobile', '$redirect_url', 'FreeCharge', '$byteorderid', '$currentTimestamp', '$remark1', '$remark2', '$bydb_unq_user_id')";

    setXbyY($sql);
    http_response_code(201); // Created
    echo json_encode([
        "status" => true,
        "message" => "Order Created Successfully",
        "result" => [
            "orderId" => $order_id,
            "payment_url" => $payment_link,
        ],
    ]);
    exit();
}

// Function to process Amazonpay order
function processAmazonOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date)
{
    $link_token = generateUniqueToken();
    $payzerotoday = date("Y-m-d H:i:s");

    // Insert the link_token into the payment_links table with the current date and time
    $sql_insert_link = "INSERT INTO payment_links (link_token, order_id, created_at) VALUES ('$link_token', '$order_id', '$payzerotoday')";
    setXbyY($sql_insert_link);

    // Construct the payment link
    $payment_link = "https://" . $_SERVER["SERVER_NAME"] . "/payment5/instant-pay/" . $link_token;

    $gateway_txn = uniqid();
    $googletxnnote = "ATC" . substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789"), 0, 5) . time();
    $currentTimestamp = date("Y-m-d H:i:s");
    $sql = "INSERT INTO orders (gateway_txn,paytm_txn_ref, amount, order_id, status, user_token, utr, customer_mobile, redirect_url, Method, byteTransactionId, create_date, remark1, remark2, user_id)
VALUES ('$gateway_txn', '$googletxnnote' ,'$amount', '$order_id', 'PENDING', '$user_token', '', '$customer_mobile', '$redirect_url', 'Amazonpay', '$byteorderid', '$currentTimestamp', '$remark1', '$remark2', '$bydb_unq_user_id')";

    setXbyY($sql);
    http_response_code(201); // Created
    echo json_encode([
        "status" => true,
        "message" => "Order Created Successfully",
        "result" => [
            "orderId" => $order_id,
            "payment_url" => $payment_link,
        ],
    ]);
    exit();
}

// Function to process SBI order
function processSbiOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date)
{
    $link_token = generateUniqueToken();
    $payzerotoday = date("Y-m-d H:i:s");

    // Insert the link_token into the payment_links table with the current date and time
    $sql_insert_link = "INSERT INTO payment_links (link_token, order_id, created_at) VALUES ('$link_token', '$order_id', '$payzerotoday')";
    setXbyY($sql_insert_link);

    // Construct the payment link
    $payment_link = "https://" . $_SERVER["SERVER_NAME"] . "/payment7/instant-pay/" . $link_token;

    $gateway_txn = uniqid();
    $googletxnnote = "ATC" . substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789"), 0, 5) . time();
    $currentTimestamp = date("Y-m-d H:i:s");
    $sql = "INSERT INTO orders (gateway_txn,paytm_txn_ref, amount, order_id, status, user_token, utr, customer_mobile, redirect_url, Method, byteTransactionId, create_date, remark1, remark2, user_id)
VALUES ('$gateway_txn', '$googletxnnote' ,'$amount', '$order_id', 'PENDING', '$user_token', '', '$customer_mobile', '$redirect_url', 'SBI', '$byteorderid', '$currentTimestamp', '$remark1', '$remark2', '$bydb_unq_user_id')";

    setXbyY($sql);
    http_response_code(201); // Created
    echo json_encode([
        "status" => true,
        "message" => "Order Created Successfully",
        "result" => [
            "orderId" => $order_id,
            "payment_url" => $payment_link,
        ],
    ]);
    exit();
}

// Function to process Mobikwik order
function processMobikwikOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date)
{
    $link_token = generateUniqueToken();
    $payzerotoday = date("Y-m-d H:i:s");

    // Insert the link_token into the payment_links table with the current date and time
    $sql_insert_link = "INSERT INTO payment_links (link_token, order_id, created_at) VALUES ('$link_token', '$order_id', '$payzerotoday')";
    setXbyY($sql_insert_link);

    // Construct the payment link
    $payment_link = "https://" . $_SERVER["SERVER_NAME"] . "/payment8/instant-pay/" . $link_token;

    $gateway_txn = uniqid();
    $googletxnnote = "ATC" . substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789"), 0, 5) . time();
    $currentTimestamp = date("Y-m-d H:i:s");
    $sql = "INSERT INTO orders (gateway_txn,paytm_txn_ref, amount, order_id, status, user_token, utr, customer_mobile, redirect_url, Method, byteTransactionId, create_date, remark1, remark2, user_id)
VALUES ('$gateway_txn', '$googletxnnote' ,'$amount', '$order_id', 'PENDING', '$user_token', '', '$customer_mobile', '$redirect_url', 'MOBIKWIK', '$byteorderid', '$currentTimestamp', '$remark1', '$remark2', '$bydb_unq_user_id')";

    setXbyY($sql);
    http_response_code(201); // Created
    echo json_encode([
        "status" => true,
        "message" => "Order Created Successfully",
        "result" => [
            "orderId" => $order_id,
            "payment_url" => $payment_link,
        ],
    ]);
    exit();
}

// Function to process Quintuspay order
function processQuintuspayOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date)
{
    $link_token = generateUniqueToken();
    $payzerotoday = date("Y-m-d H:i:s");

    // Insert the link_token into the payment_links table with the current date and time
    $sql_insert_link = "INSERT INTO payment_links (link_token, order_id, created_at) VALUES ('$link_token', '$order_id', '$payzerotoday')";
    setXbyY($sql_insert_link);

    // Construct the payment link
    $payment_link = "https://" . $_SERVER["SERVER_NAME"] . "/payment10/instant-pay/" . $link_token;

    $gateway_txn = uniqid();
    $quintus_txn_ref = "QTS" . substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789"), 0, 5) . time();
    $currentTimestamp = date("Y-m-d H:i:s");
    $sql = "INSERT INTO orders (gateway_txn, paytm_txn_ref, amount, order_id, status, user_token, utr, customer_mobile, redirect_url, Method, byteTransactionId, create_date, remark1, remark2, user_id)
VALUES ('$gateway_txn', '$quintus_txn_ref' ,'$amount', '$order_id', 'PENDING', '$user_token', '', '$customer_mobile', '$redirect_url', 'Quintuspay', '$byteorderid', '$currentTimestamp', '$remark1', '$remark2', '$bydb_unq_user_id')";

    setXbyY($sql);
    http_response_code(201); // Created
    echo json_encode([
        "status" => true,
        "message" => "Order Created Successfully",
        "result" => [
            "orderId" => $order_id,
            "payment_url" => $payment_link,
        ],
    ]);
    exit();
}

// Function to process Tataneu order
function processTataneuOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date)
{
    $link_token = generateUniqueToken();
    $payzerotoday = date("Y-m-d H:i:s");

    // Insert the link_token into the payment_links table with the current date and time
    $sql_insert_link = "INSERT INTO payment_links (link_token, order_id, created_at) VALUES ('$link_token', '$order_id', '$payzerotoday')";
    setXbyY($sql_insert_link);

    // Construct the payment link
    $payment_link = "https://" . $_SERVER["SERVER_NAME"] . "/payment11/instant-pay/" . $link_token;

    $gateway_txn = uniqid();
    $tata_txn_ref = "TATA" . substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789"), 0, 5) . time();
    $currentTimestamp = date("Y-m-d H:i:s");
    $sql = "INSERT INTO orders (gateway_txn, paytm_txn_ref, amount, order_id, status, user_token, utr, customer_mobile, redirect_url, Method, byteTransactionId, create_date, remark1, remark2, user_id)
VALUES ('$gateway_txn', '$tata_txn_ref' ,'$amount', '$order_id', 'PENDING', '$user_token', '', '$customer_mobile', '$redirect_url', 'Tataneu', '$byteorderid', '$currentTimestamp', '$remark1', '$remark2', '$bydb_unq_user_id')";

    setXbyY($sql);
    http_response_code(201); // Created
    echo json_encode([
        "status" => true,
        "message" => "Order Created Successfully",
        "result" => [
            "orderId" => $order_id,
            "payment_url" => $payment_link,
        ],
    ]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    http_response_code(400); // Bad Request
    header("Content-Type: application/json");
    $json = ["status" => false, "message" => "Unauthorized Access"];
    echo json_encode($json);
    exit(); // Stop further script execution if the request is not POST
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    header("Content-Type: application/json");

    $customer_mobile = $_POST["customer_mobile"];
    $user_token = $_POST["user_token"];
    $amount = $_POST["amount"];
    $order_id = $_POST["order_id"];
    $redirect_url = $_POST["redirect_url"];
    $remark1 = $_POST["remark1"];
    $remark2 = $_POST["remark2"];
    $route = $_POST["route"];
    
    $byteorderid = "BYTE" . rand(1111, 9999) . time();

    // Security fix: prepared statement — no raw $user_token interpolation
    $stmt_usr = $conn->prepare("SELECT * FROM users WHERE user_token = ? LIMIT 1");
    $stmt_usr->bind_param("s", $user_token);
    $stmt_usr->execute();
    $res_pslq_pbbyt_row = $stmt_usr->get_result()->fetch_assoc();
    $stmt_usr->close();
    // Wrap as 0-indexed array to keep rest of code unchanged
    $res_pslq_pbbyt = [$res_pslq_pbbyt_row];

    $bydb_unq_user_id = $res_pslq_pbbyt[0]["id"];
    $bydb_order_hdfc_conn = $res_pslq_pbbyt[0]["hdfc_connected"];
    $bydb_order_phonepe_conn = $res_pslq_pbbyt[0]["phonepe_connected"];
    $bydb_order_paytm_conn = $res_pslq_pbbyt[0]["paytm_connected"];
    $bydb_order_bharatpe_conn = $res_pslq_pbbyt[0]["bharatpe_connected"];
    $bydb_order_googlepay_conn = $res_pslq_pbbyt[0]["googlepay_connected"];
    $bydb_order_amazonpay_conn = $res_pslq_pbbyt[0]["amazonpay_connected"];
    $bydb_order_freecharge_conn = $res_pslq_pbbyt[0]["freecharge_connected"];
    $bydb_order_sbi_conn = $res_pslq_pbbyt[0]["sbi_connected"];
    $bydb_order_mobikwik_conn = $res_pslq_pbbyt[0]["mobikwik_connected"];
    $bydb_order_quintuspay_conn = $res_pslq_pbbyt[0]["quintuspay_connected"];
    $bydb_order_tataneu_conn = $res_pslq_pbbyt[0]["tataneu_connected"];

    $isuserbanned = $res_pslq_pbbyt[0]["acc_ban"];
    $isacc_lock = $res_pslq_pbbyt[0]["acc_lock"];
    $defqr = $res_pslq_pbbyt[0]["defqr"];
   
    // Security fix: prepared statement for order dedup check
    $stmt_ord = $conn->prepare("SELECT id FROM orders WHERE order_id = ? AND user_token = ? LIMIT 1");
    $stmt_ord->bind_param("ss", $order_id, $user_token);
    $stmt_ord->execute();
    $stmt_ord->store_result();
    $ord_exists = $stmt_ord->num_rows > 0;
    $stmt_ord->close();

    if ($ord_exists) {
        http_response_code(400); // Bad Request
        echo json_encode([
            "status" => false,
            "message" => "Order ID already exists for this user",
        ]);
        exit();
    }

    // Security fix: reuse already-fetched user row (no duplicate query)
    $today = date("Y-m-d");
    $expire_date = $res_pslq_pbbyt[0]["expiry"] ?? '';

    if ($expire_date < $today) {
        http_response_code(400); // Bad Request
        echo json_encode([
            "status" => false,
            "message" => "Your Plan Expired Please Renew",
        ]);
        exit();
    }

    // Check defqr condition first
    if ($defqr == "random") {
        // Step 1: Build merchant list
        $available_merchants = [];
    
        if ($bydb_order_hdfc_conn == "Yes")        $available_merchants[] = 'hdfc';
        if ($bydb_order_phonepe_conn == "Yes")     $available_merchants[] = 'phonepe';
        if ($bydb_order_paytm_conn == "Yes")       $available_merchants[] = 'paytm';
        if ($bydb_order_bharatpe_conn == "Yes")    $available_merchants[] = 'bharatpe';
        if ($bydb_order_googlepay_conn == "Yes")   $available_merchants[] = 'googlepay';
        if ($bydb_order_freecharge_conn == "Yes")  $available_merchants[] = 'freecharge';
        if ($bydb_order_amazonpay_conn == "Yes")   $available_merchants[] = 'amazonpay';
        if ($bydb_order_sbi_conn == "Yes")         $available_merchants[] = 'sbi';
        if ($bydb_order_mobikwik_conn == "Yes")    $available_merchants[] = 'mobikwik';
        if ($bydb_order_quintuspay_conn == "Yes")  $available_merchants[] = 'quintuspay';
        if ($bydb_order_tataneu_conn == "Yes")     $available_merchants[] = 'tataneu';
    
        // Step 2: Handle if no merchants are available
        if (empty($available_merchants)) {
            http_response_code(400); // Bad Request
            echo json_encode([
                "status" => false,
                "message" => "Merchant Not Linked",
            ]);
            exit();
        }
    
        // Step 3: Pick random merchant
        $random_merchant = $available_merchants[array_rand($available_merchants)];
    
        // Step 4: Process order based on random merchant
        switch ($random_merchant) {
            case 'hdfc':
                processHdfcOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
                break;
            case 'phonepe':
                processPhonePeOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
                break;
            case 'paytm':
                processPaytmOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
                break;
            case 'bharatpe':
                processBharatpeOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
                break;
            case 'googlepay':
                processGooglepayOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
                break;
            case 'freecharge':
                processFreechargeOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
                break;
            case 'amazonpay':
                processAmazonOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
                break;
            case 'sbi':
                processSbiOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
                break;
            case 'mobikwik':
                processMobikwikOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
                break;
            case 'quintuspay':
                processQuintuspayOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
                break;
            case 'tataneu':
                processTataneuOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
                break;
        }
    }
    // Specific defqr conditions
    elseif ($defqr == "hdfc" && $bydb_order_hdfc_conn == "Yes") {
        processHdfcOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
    }
    elseif ($defqr == "phonepe" && $bydb_order_phonepe_conn == "Yes") {
        processPhonePeOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
    }
    elseif ($defqr == "paytm" && $bydb_order_paytm_conn == "Yes") {
        processPaytmOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
    }
    elseif ($defqr == "bharatpe" && $bydb_order_bharatpe_conn == "Yes") {
        processBharatpeOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
    }
    elseif ($defqr == "googlepay" && $bydb_order_googlepay_conn == "Yes") {
        processGooglepayOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
    }
    elseif ($defqr == "freecharge" && $bydb_order_freecharge_conn == "Yes") {
        processFreechargeOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
    }
    elseif ($defqr == "amazonpay" && $bydb_order_amazonpay_conn == "Yes") {
        processAmazonOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
    }
    elseif ($defqr == "sbi" && $bydb_order_sbi_conn == "Yes") {
        processSbiOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
    }
    elseif ($defqr == "mobikwik" && $bydb_order_mobikwik_conn == "Yes") {
        processMobikwikOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
    }
    elseif ($defqr == "quintuspay" && $bydb_order_quintuspay_conn == "Yes") {
        processQuintuspayOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
    }
    elseif ($defqr == "tataneu" && $bydb_order_tataneu_conn == "Yes") {
        processTataneuOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
    }
    // Fallback to individual merchant checks
    elseif ($bydb_order_hdfc_conn == "Yes") {
        processHdfcOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
    }
    elseif ($bydb_order_phonepe_conn == "Yes") {
        processPhonePeOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
    }
    elseif ($bydb_order_paytm_conn == "Yes") {
        processPaytmOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
    }
    elseif ($bydb_order_bharatpe_conn == "Yes") {
        processBharatpeOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
    }
    elseif ($bydb_order_googlepay_conn == "Yes") {
        processGooglepayOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
    }
    elseif ($bydb_order_freecharge_conn == "Yes") {
        processFreechargeOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
    }
    elseif ($bydb_order_amazonpay_conn == "Yes") {
        processAmazonOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
    }
    elseif ($bydb_order_sbi_conn == "Yes") {
        processSbiOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
    }
    elseif ($bydb_order_mobikwik_conn == "Yes") {
        processMobikwikOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
    }
    elseif ($bydb_order_quintuspay_conn == "Yes") {
        processQuintuspayOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
    }
    elseif ($bydb_order_tataneu_conn == "Yes") {
        processTataneuOrder($user_token, $order_id, $amount, $customer_mobile, $redirect_url, $remark1, $remark2, $bydb_unq_user_id, $byteorderid, $expire_date);
    }
    else {
        http_response_code(400); // Bad Request
        echo json_encode([
            "status" => false,
            "message" => "Merchant Not Linked",
        ]);
        exit();
    }
}
?>