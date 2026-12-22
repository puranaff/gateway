<?php
// admin_notifier.php — Central Admin Notification Utility for UPI Gateway

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (!function_exists('send_admin_notification')) {
    /**
     * Send central email and WhatsApp notifications to the admin.
     * 
     * @param string $subject Subject of the notification
     * @param string $body_text Content of the notification
     */
    function send_admin_notification($subject, $body_text) {
        global $conn, $site_settings;

        $admin_email    = '';
        $admin_whatsapp = '';

        if (isset($conn) && $conn) {
            $site_res = mysqli_query($conn, "SELECT admin_notification_email, admin_notification_number, smtp_username, whatsapp_number FROM site_settings LIMIT 1");
            if ($site_res && mysqli_num_rows($site_res) > 0) {
                $sdata          = mysqli_fetch_assoc($site_res);
                $admin_email    = !empty($sdata['admin_notification_email'])  ? $sdata['admin_notification_email']  : $sdata['smtp_username'];
                $admin_whatsapp = !empty($sdata['admin_notification_number']) ? $sdata['admin_notification_number'] : $sdata['whatsapp_number'];
            }
            if (empty($admin_email)) {
                $admin_res = mysqli_query($conn, "SELECT email FROM users WHERE role = 'Admin' LIMIT 1");
                if ($admin_res && mysqli_num_rows($admin_res) > 0) {
                    $admin_data  = mysqli_fetch_assoc($admin_res);
                    $admin_email = $admin_data['email'];
                }
            }
        }

        // 1. Send Admin SMTP Email Notification
        if (!empty($admin_email)) {
            send_admin_email($admin_email, $subject, $body_text);
        }

        // 2. Send Admin WhatsApp Notification (via WAPI)
        send_admin_whatsapp($admin_whatsapp, $subject . "\n\n" . $body_text);
    }
}

if (!function_exists('send_admin_email')) {
    /**
     * Helper to send SMTP Email to Admin via PHPMailer.
     */
    function send_admin_email($to_email, $subject, $body_text) {
        $mail_path_root = __DIR__ . '/';
        
        // Re-use mailer files safely
        if (file_exists($mail_path_root . 'PHPMailer-master/src/PHPMailer.php') && 
            file_exists($mail_path_root . 'PHPMailer-master/src/SMTP.php') && 
            file_exists($mail_path_root . 'PHPMailer-master/src/Exception.php')) {
            
            require_once($mail_path_root . 'PHPMailer-master/src/PHPMailer.php');
            require_once($mail_path_root . 'PHPMailer-master/src/SMTP.php');
            require_once($mail_path_root . 'PHPMailer-master/src/Exception.php');
            
            // Fetch SMTP settings from database
            $smtp_config = get_admin_smtp_settings();
            
            $em = $smtp_config['smtp_username'];
            $pww = $smtp_config['smtp_password'];
            $server = $smtp_config['smtp_host'];
            $port = $smtp_config['smtp_port'];
            $encryption = $smtp_config['smtp_encryption'];
            $sender_name = $smtp_config['smtp_sender_name'];

            $mail = new PHPMailer(true);

            try {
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

                $mail->setFrom($em, $sender_name . ' - Admin Alert');
                $mail->addAddress($to_email, "Admin");

                $mail->isHTML(true);
                $mail->Subject = $subject;
                $mail->Body    = nl2br(htmlspecialchars($body_text));

                $mail->send();
                return true;
            } catch (Exception $e) {
                // Silently log or ignore to avoid disrupting main execution
                return false;
            }
        }
        return false;
    }
}

if (!function_exists('get_admin_smtp_settings')) {
    /**
     * Fetch SMTP settings from database for admin notifications
     */
    function get_admin_smtp_settings() {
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
        if (!defined('ENV_LOADED')) { require_once __DIR__ . '/config/env.php'; }
        return [
            'smtp_host' => getenv('SMTP_HOST') ?: 'smtp.hostinger.com',
            'smtp_port' => getenv('SMTP_PORT') ?: 465,
            'smtp_username' => getenv('SMTP_USERNAME') ?: '',
            'smtp_password' => getenv('SMTP_PASSWORD') ?: '',
            'smtp_encryption' => getenv('SMTP_ENCRYPTION') ?: 'ssl',
            'smtp_sender_name' => getenv('SMTP_FROM_NAME') ?: 'UPI Gateway'
        ];
    }
}

if (!function_exists('send_admin_whatsapp')) {
    /**
     * Helper to dispatch non-blocking WhatsApp alerts to Admin via WAPI (wapi.lushai.dev).
     */
    function send_admin_whatsapp($whatsapp_number, $message_text) {
        global $conn, $site_settings;

        $wapi_url    = 'https://wapi.lushai.dev/api/send-message';
        $wapi_key    = '';
        $wapi_sender = '';

        if (isset($conn) && $conn) {
            $res = mysqli_query($conn, "SELECT wapi_url, wapi_api_key, wapi_sender_number, admin_notification_number, whatsapp_number FROM site_settings LIMIT 1");
            if ($res && mysqli_num_rows($res) > 0) {
                $row = mysqli_fetch_assoc($res);
                if (!empty($row['wapi_url']))                  $wapi_url        = $row['wapi_url'];
                if (!empty($row['wapi_api_key']))              $wapi_key        = $row['wapi_api_key'];
                if (!empty($row['wapi_sender_number']))        $wapi_sender     = $row['wapi_sender_number'];
                if (empty($whatsapp_number)) {
                    $whatsapp_number = !empty($row['admin_notification_number']) ? $row['admin_notification_number'] : $row['whatsapp_number'];
                }
            }
        }

        if (empty($whatsapp_number) || empty($wapi_key)) {
            return false;
        }

        // Clean phone number (remove +, spaces, non-digits)
        $clean_number = preg_replace('/\D/', '', $whatsapp_number);
        if (strlen($clean_number) === 10) {
            $clean_number = '91' . $clean_number; // Default to India 91 prefix if 10 digits
        }

        $payload = [
            'number'  => $clean_number,
            'message' => $message_text,
            'type'    => 'text'
        ];
        if (!empty($wapi_sender)) {
            $payload['device'] = $wapi_sender;
            $payload['sender'] = $wapi_sender;
        }

        $ch = curl_init($wapi_url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer " . $wapi_key,
            "Content-Type: application/json"
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $response = curl_exec($ch);
        curl_close($ch);

        return $response;
    }
}
