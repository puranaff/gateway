<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <title>Payment Page</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #1b1b33;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .payment-container {
      background-color: #fff;
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
      width: 90%;
      max-width: 400px;
      text-align: center;
      transition: all 0.3s ease;
    }
    .payment-container:hover {
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    }
    .payment-container h2 {
      margin-bottom: 25px;
      font-size: 26px;
      color: #333;
    }
    .qr-code {
      margin: 20px 0;
    }
    .details {
      margin-bottom: 20px;
      text-align: left;
    }
    .details-item {
      margin-bottom: 12px;
      display: flex;
      justify-content: space-between;
      font-size: 16px;
    }
    .details-item label {
      font-weight: bold;
      color: #555;
    }
    .details-item span {
      color: #333;
    }
    .qr-by {
      margin-top: 25px;
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 14px;
      color: #666;
    }
    .qr-by img {
      margin-left: 5px;
      width: 140px;
    }
    /* Countdown Timer */
    .countdown {
      margin-top: 20px;
      font-size: 18px;
      color: #d9534f;
      font-weight: bold;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .countdown span {
      background-color: #f5f5f5;
      padding: 5px 10px;
      border-radius: 10px;
      font-size: 20px;
      color: #d9534f;
      font-weight: bold;
      letter-spacing: 1px;
    }
    /* Responsive */
    @media (max-width: 600px) {
      .payment-container {
        width: 95%;
        padding: 20px;
      }
      .payment-container h2 {
        font-size: 22px;
      }
      .qr-code img {
        width: 130px;
        height: 130px;
      }
      .details-item {
        font-size: 15px;
      }
      .qr-by img {
        width: 120px;
      }
    }
  </style>
</head>
<?php

// Security headers
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'https://cdn.jsdelivr.net' 'https://code.jquery.com'; img-src 'self' https://api.qrserver.com; style-src 'self'; object-src 'none'");
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: SAMEORIGIN");
header("Strict-Transport-Security: max-age=31536000; includeSubDomains");
header("X-XSS-Protection: 1; mode=block");
header("Referrer-Policy: no-referrer-when-downgrade");
header("Permissions-Policy: geolocation='self'; microphone=()");



function RandomNumber($length)
{
    $str = "";
    for ($i = 0; $i < $length; $i++) {
        $str .= mt_rand(0, 9);
    }
    return $str;
}



// Define the base directory constant
define('ROOT_DIR', realpath(dirname(__FILE__)) . '/../');

// Securely include files using the ROOT_DIR constant
include ROOT_DIR . 'pages/dbFunctions.php';
include ROOT_DIR . 'auth/config.php';
include ROOT_DIR . 'pages/dbInfo.php';

$link_token = sanitizeInput($_GET["token"]);

// Fetch order_id based on the token from the payment_links table
$sql_fetch_order_id = "SELECT order_id, created_at FROM payment_links WHERE link_token = '$link_token'";
$result = getXbyY($sql_fetch_order_id);



if (count($result) === 0) {
    // Token not found or expired
   
    echo "Token not found or expired";
    exit;
}

$order_id = $result[0]['order_id'];
$created_at = strtotime($result[0]['created_at']);
$current_time = time();

// Check if the token has expired (more than 5 minutes)
if (($current_time - $created_at) > (5 * 60)) {
  
    echo "Token has expired";
    exit;
}

$sql_p = "SELECT * FROM orders WHERE order_id='$order_id'";
$res_p = getXbyY($sql_p);



$amount = $res_p[0]['amount'];
$user_token = $res_p[0]['user_token'];
$redirect_url = $res_p[0]['redirect_url'];
$cnumber = $res_p[0]['customer_mobile'];
$cxrkalwaremark = $res_p[0]['HDFC_TXNID'];



$apptxnidd = "2560".RandomNumber(7).time();
$description = RandomNumber(18);


// Update the HDFC_TXNID and description in the orders table
$update_sql = "UPDATE orders SET HDFC_TXNID='$apptxnidd', description='$description' WHERE order_id='$order_id'";
if ($conn->query($update_sql) === TRUE) {
    //echo "Record updated successfully";
}



$sql_p = "SELECT * FROM users WHERE user_token='$user_token'";
$res_p = getXbyY($sql_p);



$USERNAME = $res_p[0]['company'];

$sql_p = "SELECT * FROM hdfc WHERE user_token='$user_token'";
$res_p = getXbyY($sql_p);



$hdfc_seassion = $res_p[0]['seassion'];  // Column name is 'seassion' despite the spelling mistake
$tidList = $res_p[0]['tidlist'];


// Define the API endpoint
$url = 'https://imbx.in/secret/Create_hdfc_qr.php';

// Create the payload array
$payloadArray = array(
    "session_id" => $hdfc_seassion,
    "tid_list" => $tidList,
    "amount" => $amount,
    "description" => $description,
    "customer_number" => $cnumber,
    "apptxn_id" => $apptxnidd
);

// Initialize cURL
$ch = curl_init($url);

// Set cURL options
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payloadArray));

// Execute the request
$response = curl_exec($ch);

// Check for cURL errors
if (curl_errno($ch)) {
    echo 'cURL Error: ' . curl_error($ch);
} else {
    // Print the response from the API
}

// Close cURL session
curl_close($ch);

// echo $response;
// exit;

// Decode the JSON response
$jsonResponse = json_decode($response, true);

if (isset($jsonResponse['qr_code'])){

    $base64Image=$jsonResponse['qr_code'];
}



?>

<body>
 <div class="payment-container">
    <h2>Complete Your Payment</h2>

    <div class="qr-code">
      <img src="<?php echo $base64Image; ?>" alt="QR Code" width="150" height="150" />
    </div>

    <div class="details">
      <div class="details-item">
        <label>Order ID:</label>
        <span><?php echo $order_id; ?></span>
      </div>
      <div class="details-item">
        <label>Amount:</label>
        <span>₹ <?php echo $amount; ?>.00</span>
      </div>
    </div>

    <div id="countdown" class="countdown">
      <span></span>
    </div>

    <div class="qr-by">
      <span>QR by</span>
      <img src="https://imbpayment.com/assets/imb_logo/imb_X.png" alt="Logo" />
    </div>
  </div>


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
                type: 'post',
                url: 'https://<?php echo $_SERVER["SERVER_NAME"] ?>/order/payment-status',
                data: { order_id: '<?php echo $order_id ?>' },
                dataType: 'text',
                success: function (data) {
                    if (data === 'success') {
                        paymentProcessed = true;
                        Swal.fire({
                            title: 'Payment Received Successfully ✅',
                            text: 'Please wait...',
                            icon: 'success'
                        });
                            window.location.href = "<?php echo $redirect_url ?>";
                       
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
                display = document.querySelector('#countdown');
            startTimer(fiveMinutes, display);
            check();
            interval = setInterval(check, 5000);
        };
    </script>
    <script disable-devtool-auto="" src="https://pay.imb.org.in/Qrcode/disable-devtool.js" data-url="https://www.google.com/"></script> 
</body>
</html>
