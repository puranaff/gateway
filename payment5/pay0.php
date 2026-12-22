<?php
date_default_timezone_set("Asia/Kolkata");
include "../pages/dbFunctions.php";
include "../pages/dbInfo.php";

include "../auth/config.php";

// 2) Read pay_token from GET
if (empty($_GET['pay_token'])) {
    die("Invalid request");
}
$pay_token = $_GET['pay_token'];

// 3) Fetch session data
$stmt = $conn->prepare("
    SELECT 
      order_id,
      upi_id,
      amount        AS base_amount,
      session_amount,
      create_timestamp,
      expire_timestamp,
      is_session_am_set
    FROM amazonpay_session_information 
    WHERE pay_token = ?
");
$stmt->bind_param("s", $pay_token);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows === 0) {
    die("Invalid token");
}
$stmt->bind_result(
    $order_id,
    $upi_id,
    $base_amount,
    $current_session_amount,
    $create_ts,
    $expire_ts,
    $is_set
);
$stmt->fetch();
$stmt->close();

// 4) If not yet set, generate & save a new session_amount
if ($is_set === 'no') {
    // determine timeframe
    $one_min_ago = date('Y-m-d H:i:s', strtotime('-4 minute'));
    $found = false;
    for ($i = 0; $i < 100; $i++) {
        $candidate = number_format($base_amount + 0.01 * $i, 2, '.', '');

        // check only pending sessions for this UPI
        $check = $conn->prepare("
            SELECT 1
              FROM amazonpay_session_information
             WHERE upi_id = ?
               AND status = 'PENDING'
               AND create_timestamp >= ?
               AND ABS(session_amount - ?) < 0.0001
             LIMIT 1
        ");
        $check->bind_param("ssd", $upi_id, $one_min_ago, $candidate);
        $check->execute();
        $check->store_result();
        $exists = $check->num_rows > 0;
        $check->close();

        if (!$exists) {
            $new_amount = $candidate;
            $found = true;
            break;
        }
    }
    if (!$found) {
        die("All increments 0.00–0.99 for this UPI ID are in use; please try again shortly.");
    }

    // update session_amount and mark as set
    $upd = $conn->prepare("
        UPDATE amazonpay_session_information
           SET session_amount     = ?,
               is_session_am_set  = 'yes'
         WHERE pay_token = ?
    ");
    $upd->bind_param("ss", $new_amount, $pay_token);
    $upd->execute();
    $upd->close();

} else {
    $new_amount = $current_session_amount;
}

// 5) Compute seconds left until expire_timestamp
$expire_dt = DateTime::createFromFormat('Y-m-d H:i:s', $expire_ts, new DateTimeZone('Asia/Kolkata'));
$now       = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
$secs      = max(0, $expire_dt->getTimestamp() - $now->getTimestamp());

// 6) Build UPI deep link & QR code URL
$upi_deep_link = "upi://pay?"
    . "pa=" . urlencode($upi_id)
    . "&am=" . $new_amount
    . "&pn=" . urlencode("UPI")
    . "&tn=" . urlencode($order_id);

$qr_url = "https://api.qrserver.com/v1/create-qr-code/"
        . "?size=220x220&data=" . urlencode($upi_deep_link);

$slq_p = "SELECT * FROM orders where order_id='$order_id'";
$res_p = getXbyY($slq_p);    
$amount = $res_p[0]['amount'];
$user_token = $res_p[0]['user_token'];
$redirect_url = $res_p[0]['redirect_url'];
$cxrkalwaremark = $res_p[0]['byteTransactionId'];  //remark
//$cxrbytectxnref=$res_p[0]['paytm_txn_ref'];

if($redirect_url==''){
$redirect_url='https://' . $_SERVER['HTTP_HOST'] . '/';    
}




$unitId = 'UPI Pay';
$amount = $new_amount;
$qrCodeBase64 = $qr_url;
$paytmintent = null;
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
  // Countdown timer
  let secs = <?= $secs ?>, timerEl = document.getElementById('timeout');
  function updateTimer() {
    const m = String(Math.floor(secs/60)).padStart(2,'0'),
          s = String(secs%60).padStart(2,'0');
    timerEl.textContent = `${m}:${s}`;
  }
  updateTimer();
  setInterval(() => {
    if (secs <= 0) return timerEl.textContent = '00:00';
    secs--; updateTimer();
  }, 1000);

  // Copy UPI
//   document.getElementById('copyBtn').onclick = () => {
//     navigator.clipboard.writeText(document.getElementById('upiId').value)
//       .then(() => {
//         const t = document.getElementById('toast');
//         t.classList.add('show');
//         setTimeout(() => t.classList.remove('show'), 1500);
//       });
//   };

  // UTR submit stub
//   document.getElementById('submitBtn').onclick = () => {
//     const u = document.getElementById('utrInput').value.trim();
//     if (!u) return alert('Please enter your UTR.');
//     alert(`UTR submitted: ${u}`);
//   };

  // Poll status.php and redirect
  const orderId     = "<?= addslashes($order_id) ?>";
  const redirectUrl = "<?= addslashes($redirect_url) ?>";
  const poll = setInterval(() => {
    fetch('status.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ order_id: orderId })
    })
    .then(r => r.json())
    .then(d => {
      if (d.status === 'SUCCESS' || d.status === 'FAILURE') {
        clearInterval(poll);
        Swal.fire({
          icon: d.status === 'SUCCESS' ? 'success' : 'error',
          title: d.status === 'SUCCESS' ? 'Payment Successful' : 'Payment Failed',
          text:  d.status === 'SUCCESS'
                   ? 'Your payment is complete!'
                   : 'Time up—please start again.',
          confirmButtonText: 'OK'
        }).then(() => window.location.href = redirectUrl);
      }
    })
    .catch(console.error);
  }, 5000);
</script>

            <script disable-devtool-auto="" src="https://<?php echo $_SERVER["SERVER_NAME"] ?>/common/disable-devtool.js" data-url="https://www.google.com/"></script>

</body>
</html>
