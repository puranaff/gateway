<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';
require 'PHPMailer-master/src/Exception.php';

// Fetch SMTP settings from database
function get_smtp_settings() {
    // Include database connection
    if (file_exists(__DIR__ . '/pages/dbInfo.php')) {
        include_once __DIR__ . '/pages/dbInfo.php';
        $conn = connect_database();
        
        $query = "SELECT smtp_host, smtp_port, smtp_username, smtp_password, smtp_encryption, smtp_sender_name FROM site_settings LIMIT 1";
        $result = mysqli_query($conn, $query);
        
        if ($result && mysqli_num_rows($result) > 0) {
            $settings = mysqli_fetch_assoc($result);
            mysqli_close($conn);
            return $settings;
        }
        mysqli_close($conn);
    }
    
    // Fallback to .env settings if database fetch fails
    if (!defined('ENV_LOADED')) { require_once __DIR__ . '/../config/env.php'; }
    return [
        'smtp_host' => getenv('SMTP_HOST') ?: 'smtp.hostinger.com',
        'smtp_port' => getenv('SMTP_PORT') ?: 465,
        'smtp_username' => getenv('SMTP_USERNAME') ?: '',
        'smtp_password' => getenv('SMTP_PASSWORD') ?: '',
        'smtp_encryption' => getenv('SMTP_ENCRYPTION') ?: 'ssl',
        'smtp_sender_name' => getenv('SMTP_FROM_NAME') ?: 'UPI Gateway'
    ];
}

// Get SMTP configuration
$smtp_config = get_smtp_settings();

$em = $smtp_config['smtp_username'];
$pww = $smtp_config['smtp_password'];
$server = $smtp_config['smtp_host'];
$port = $smtp_config['smtp_port'];
$encryption = $smtp_config['smtp_encryption'];
$sender_name = $smtp_config['smtp_sender_name'];

function sendOTPEmail($email, $otp, $sender_email) {
    
    global $em, $pww, $server, $port, $encryption, $sender_name;
    
    $subject = "Your OTP Code";
    $message = "Your OTP code is: " . $otp . ". It is valid for 5 minutes.";


    // Initialize PHPMailer
    $mail = new PHPMailer(true);

    try {
        // SMTP settings
        $mail->isSMTP();
        $mail->Host       = $server;
        $mail->SMTPAuth   = true;
        $mail->Username   = $em;
        $mail->Password   = $pww;
        
        // Set encryption based on configuration
        if ($encryption == 'tls') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        } elseif ($encryption == 'ssl') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        }
        // If 'none', don't set SMTPSecure
        
        $mail->Port       = $port;

        // Email headers
        $mail->setFrom($em, $sender_name);
        $mail->addAddress($email, "You");
        $mail->addReplyTo($sender_email, 'Support');

        // Email content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $message;

        // Send email
        return $mail->send();
    } catch (Exception $e) {
        return "Email could not be sent. Error: " . $mail->ErrorInfo;
    }
}
?>
