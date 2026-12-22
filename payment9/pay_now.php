<?php
date_default_timezone_set("Asia/Kolkata");

// Define the base directory constant
define('ROOT_DIR', realpath(dirname(__FILE__)) . '/../');

// Securely include files using the ROOT_DIR constant
include ROOT_DIR . 'pages/dbFunctions.php';
include ROOT_DIR . 'pages/dbInfo.php';
include ROOT_DIR . 'auth/config.php';

$link_token = sanitizeInput($_GET["token"]);

// Fetch order_id based on the token from the payment_links table
$sql_fetch_order_id = "SELECT order_id, created_at FROM payment_links WHERE link_token = '$link_token' ORDER BY `id` DESC LIMIT 1";
$result = getXbyY($sql_fetch_order_id);

if (count($result) === 0) {
  // Token not found or expired
  echo "Oops! Token not found or expired, Please go back and try again.";
  exit;
}

$order_id = $result[0]['order_id'];
$created_at = strtotime($result[0]['created_at']);
$current_time = time();

// Check if the token has expired (more than 30 minutes)
if (($current_time - $created_at) > (30 * 60)) {
  echo "Sorry! Token has expired.";
  exit;
}

$slq_p = "SELECT * FROM orders where order_id='$order_id' ORDER BY `id` DESC LIMIT 1";
$res_p = getXbyY($slq_p);
$amount = $res_p[0]['amount'];
$user_token = $res_p[0]['user_token'];
$redirect_url = $res_p[0]['redirect_url'];
$dsahnewremark = $res_p[0]['byteTransactionId'];
$dsahdigisctxnref = $res_p[0]['paytm_txn_ref'];
$client_order_id = $res_p[0]['order_id'];
$cxruser_id= $res_p[0]['user_id'];

if ($redirect_url == '') {
  $redirect_url = 'https://' . $_SERVER["SERVER_NAME"] . '/';
}

// Generate a unique transaction remark
$txn_id = "TXN" . rand(111, 999) . time() . rand(1, 100);

// Fetch UPI ID
$slq_p = "SELECT * FROM googlepay_tokens where user_token='$user_token' LIMIT 1";
$res_p = getXbyY($slq_p);
$upi_id = $res_p[0]['Upiid']; // UPI ID from Paytm tokens
$uL = $res_p[0]['phoneNumber'];

    $sql = "UPDATE orders SET description='$txn_id', upiLink='$uL' WHERE byteTransactionId=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $dsahnewremark);
    $stmt->execute();
    $stmt->close();

// Fetch user information
$slq_p = "SELECT * FROM users where user_token='$user_token' LIMIT 1";
$res_p = getXbyY($slq_p);
// $unitId = $res_p[0]['name'];
$cUnitId  = $res_p[0]['name'];
$unitId = $cUnitId;

$orders = "upi://pay?pa=$upi_id&am=$amount&pn=$unitId&tn=$txn_id&tr=$dsahdigisctxnref";

$paytmintent = "paytmmp://cash_wallet?pa=$upi_id&am=$amount&pn=$unitId&tn=$txn_id&tr=$dsahdigisctxnref&amp;mc=5641&amp;cu=INR&amp;url=&amp;mode=02&amp;purpose=00&amp;orgid=159002&amp;sign=MEUCIHldtBS8sv53BbdI9jtTN4vRokbPT91Fm6wlPQCN/sVkAiEAs4p9TPwTvLvPsceQLjSOBL1lAKhrsHdHMnfiDFyu1Aw=&amp;featuretype=money_transfer";


// URL-encode the UPI URL
$encoded_orders = urlencode($orders);

// Your custom QR code API URL
$url = 'https://imbx.in/secret/create_qr.php';

// Data to be sent in the POST request
$data = [
    'data' => $orders, // The data to encode
    'ecc' => 'M', // Error correction level ('L', 'M', 'Q', 'H')
    'size' => 8  // Size of the QR code
];

// Convert the data array into a JSON string
$jsonData = json_encode($data);

// Initialize cURL session
$ch = curl_init($url);

// Set cURL options
curl_setopt($ch, CURLOPT_POST, true);  // Set method to POST
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);  // Return the response as a string
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);  // Set content type to JSON
curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);  // Send data as JSON

// Execute the cURL request
$response = curl_exec($ch);

// Check for errors
if (curl_errno($ch)) {
    echo 'Error: ' . curl_error($ch);
} else {
    // Decode the JSON response
    $result = json_decode($response, true);

    // Check if there is an error in the response
    if (isset($result['error'])) {
        echo 'Error: ' . $result['error'];
    } else {
        // Success! The QR code is in base64 format.
        $qrCodeBase64 = $result['qr_code'];

        // Display the QR code image in the browser
        // echo '<img src="' . $qrCodeBase64 . '" alt="QR Code" />';
    }
}

// Close the cURL session
curl_close($ch);




$unitId = $unitId;
$amount = $amount;
$qrCodeBase64 = $qrCodeBase64;
$paytmintent = $paytmintent;
$orders = null;

include('../themes/active.php');
?>

    <script>
        async function shareImage() {
            const imgElement = document.getElementById('qr-image');
            const response = await fetch(imgElement.src);
            const blob = await response.blob();
            const file = new File([blob], "pay0_QR.png", { type: blob.type });

            if (navigator.canShare && navigator.canShare({ files: [file] })) {
                await navigator.share({
                    title: "Pay via Google Pay",
                    text: "Scan this QR code to pay via Google Pay.",
                    files: [file],
                });
            } else {
                alert("Sharing not supported, try downloading the QR Code.");
            }
        }
    </script>
        
  <script>
        var paymentProcessed = false;
        var interval;

        function startTimer(duration, display) {
            var timer = duration, minutes, seconds;
            interval = setInterval(function () {
                minutes = parseInt(timer / 60, 10);
                seconds = parseInt(timer % 60, 10);

                minutes = minutes < 10 ? "0" + minutes : minutes;
                seconds = seconds < 10 ? "0" + seconds : seconds;

                display.textContent = minutes + ":" + seconds;

                if (--timer < 0) {
                    clearInterval(interval);
                }
            }, 1000);
        }

        function check() {
            if (paymentProcessed || !interval) {
                clearInterval(interval); 
                return;
            }

            $.ajax({
                type: 'POST',
                url: 'https://<?php echo $_SERVER["SERVER_NAME"] ?>/order9/payment-status',
                data: {'order_id' : '<?php echo $order_id?>',
        'user_token': '<?php echo $user_token ?>'},
                dataType: 'text',
                success: function (data) {
                    if (data === 'success') {
                        paymentProcessed = true;
                        Swal.fire({
                            title: 'Payment Received Successfully ✅',
                            text: 'Please wait...',
                            icon: 'success'
                        }).then(() => {
                            window.location.href = "<?php echo $redirect_url ?>";
                        });
                    } else if (data === 'FAILURE' || data === 'FAILED') {
                        paymentProcessed = true;
                        Swal.fire({
                            title: 'Payment Failed',
                            icon: 'error'
                        }).then(() => {
                            window.location.href = "<?php echo $redirect_url ?>";
                        });
                    }
                },
                error: function (xhr, status, error) {
                    console.log('AJAX Error:', status, error);
                }
            });
        }

        window.onload = function () {
            var fiveMinutes = 60 * 5,
                display = document.querySelector('#timeout');
            startTimer(fiveMinutes, display);
            check();
            interval = setInterval(check, 5000);
        };
    </script>
            <script disable-devtool-auto="" src="https://<?php echo $_SERVER["SERVER_NAME"] ?>/common/disable-devtool.js" data-url="https://www.google.com/"></script>
  
</body>
</html>