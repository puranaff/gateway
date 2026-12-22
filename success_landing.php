<?php
include "config.php";
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require __DIR__ . '/vendor/autoload.php'; 

$order_id = mysqli_real_escape_string($conn, $_GET['order_id']);
$page_id = intval($_GET['page_id']);

$order_query = mysqli_query($conn, "SELECT * FROM `orders` WHERE `order_id` = '$order_id'");
$order = mysqli_fetch_assoc($order_query);

$page_query = mysqli_query($conn, "SELECT p.*, u.email as merchant_email FROM `payment_pages` p JOIN `users` u ON p.user_id = u.id WHERE p.id = '$page_id'");
$page = mysqli_fetch_assoc($page_query);

if (!$order || !$page) {
    die("Verification mapping sync failure.");
}

// SMTP Trigger to Merchant Mail
if (!isset($_SESSION['mail_fired_'.$order_id])) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = getenv('SMTP_HOST') ?: 'smtp.hostinger.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = getenv('SMTP_USERNAME') ?: '';
        $mail->Password   = getenv('SMTP_PASSWORD') ?: '';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom(getenv('SMTP_USERNAME') ?: 'admin@free.upigateway.dev', getenv('SMTP_FROM_NAME') ?: 'UPI Gateway System');
        $mail->addAddress($page['merchant_email']);

        $mail->isHTML(true);
        $mail->Subject = "Payment Alert: " . $page['title'];
        $mail->Body    = "<h3>₹" . number_format($order['amount'], 2) . " Received!</h3>
                          <p><strong>Order ID:</strong> {$order_id}</p>
                          <p><strong>Customer Mobile:</strong> {$order['customer_mobile']}</p>
                          <p><strong>Payload Info:</strong> {$order['remark1']}</p>";
        $mail->send();
        $_SESSION['mail_fired_'.$order_id] = true;
    } catch (Exception $e) {}
}

if ($page['product_type'] === 'DIGITAL' && !empty($page['redirect_url'])) {
    // Validate redirect URL is same-origin before redirecting
    $redirect_host = parse_url($page['redirect_url'], PHP_URL_HOST);
    $our_host = $_SERVER['HTTP_HOST'] ?? 'free.upigateway.dev';
    if ($redirect_host === $our_host || $redirect_host === null) {
        header("Location: " . $page['redirect_url']);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Verified — UPI Gateway</title>
    <meta name="description" content="Your payment has been verified and confirmed. Thank you for using UPI Gateway for your transaction.">
    <meta name="robots" content="noindex, nofollow">
    <meta property="og:title" content="Payment Verified — UPI Gateway">
    <meta property="og:description" content="Your payment has been verified and confirmed.">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="UPI Gateway">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="Payment Verified — UPI Gateway">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen p-4">
    <div class="bg-white p-8 rounded-2xl shadow-xl max-w-sm w-full text-center border border-slate-100">
        <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">✓</div>
        <h1 class="text-xl font-bold text-slate-800">Payment Confirmed!</h1>
        <div class="my-4 p-4 bg-slate-50 rounded-xl text-left text-xs text-slate-600 space-y-2">
            <div><strong>Product:</strong> <?php echo htmlspecialchars($page['title']); ?></div>
            <div><strong>Amount:</strong> ₹<?php echo number_format($order['amount'], 2); ?></div>
        </div>
        <button onclick="window.close();" class="w-full bg-slate-900 text-white font-medium py-2.5 rounded-xl text-sm shadow">Close Window</button>
    </div>
</body>
</html>