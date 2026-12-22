<?php

// Dene the absolute path to the functions.php file
define('ABSPATH', dirname(__FILE__) . '/'); // Adjust the path as needed
// Include the database connection file
require_once(ABSPATH . 'header.php');


?>

<?php
include "../pages/dbFunctions.php";
include "../pages/dbInfo.php";
include "../phnpe/index.php";

if(isset($_POST['verifyotp'])){ // received from last page send_phonepeotp
    
   
    // Use $_POST to retrieve data
    $otp = htmlspecialchars(trim($_POST["otp"] ?? ''), ENT_QUOTES, 'UTF-8');
    $numbero = htmlspecialchars(trim($_POST["no"] ?? ''), ENT_QUOTES, 'UTF-8');
    $upi = htmlspecialchars(trim($_POST["upi"] ?? ''), ENT_QUOTES, 'UTF-8');
    $otp_toekn = htmlspecialchars(trim($_POST["otp_toekn"] ?? ''), ENT_QUOTES, 'UTF-8');
    $device_data = htmlspecialchars(trim($_POST["device_data"] ?? ''), ENT_QUOTES, 'UTF-8');
    $user_token = htmlspecialchars(trim($_POST['user_token'] ?? ''), ENT_QUOTES, 'UTF-8');
    
    // OTP verification logic
    $otpferfyy = sentotp("2", $numbero, $otp, $otp_toekn, $device_data);
    $json0 = is_string($otpferfyy) ? json_decode($otpferfyy, 1) : null;
    $message = is_array($json0) && isset($json0["message"]) ? $json0["message"] : '';
    $phoneNumber = is_array($json0) && isset($json0["number"]) ? $json0["number"] : '';
    $userId = is_array($json0) && isset($json0["userId"]) ? $json0["userId"] : '';
    $token = is_array($json0) && isset($json0["token"]) ? $json0["token"] : '';
    $refreshToken = is_array($json0) && isset($json0["refreshToken"]) ? $json0["refreshToken"] : '';
    $name = is_array($json0) && isset($json0["name"]) ? $json0["name"] : '';
    $device_datar = is_array($json0) && isset($json0["device_data"]) ? $json0["device_data"] : '';
    $b = is_string($otpferfyy) ? json_decode($otpferfyy, true) : null;

    if ($message == "success") {
        $sql = "UPDATE users SET upi_id='$upi' WHERE user_token='$user_token'";
        setXbyY($sql);

        $sql = "DELETE FROM phonepe_tokens WHERE user_token='$user_token'";
        if ($conn->query($sql) === TRUE) {}

        $bbbyteuserid = $_SESSION['user_id'] ?? $userdata['id'] ?? 0;
        $sql = "INSERT INTO phonepe_tokens (user_token, phoneNumber, userId, token, refreshToken, name, device_data, user_id)
                VALUES ('$user_token', '$phoneNumber', '$userId', '$token', '$refreshToken', '$name', '$device_data', '$bbbyteuserid')";
        if ($conn->query($sql) === TRUE) {}

            $unitId = $b['userGroupNamespace']['All']['merchant_data']['displayName'];
            $groupValue = $b['userGroupNamespace']['All']['merchant_data']['merchantId'];
            $groupId = $b['userGroupNamespace']['All']['upi_ids'][0].'@ybl';
            $roleName = 'Admin';

            $storeForms .= "
            <form action='store' method='POST'>
                <input type='hidden' name='unitId' value='$unitId'>
                <input type='hidden' name='roleName' value='$roleName'>
                <input type='hidden' name='groupValue' value='$groupValue'>
                <input type='hidden' name='groupId' value='$groupId'>
                <input type='hidden' name='user_token' value='$user_token'>
                
                <button id='$unitId' name='$unitId' class='btn btn-primary mb-2'>$unitId</button>
            </form><br><br>";
       

        
        echo '<script src="js/jquery-3.2.1.min.js"></script>';echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18"></script>';echo '<script>$("#loading_ajax").hide();
            Swal.fire({
                title: "Select Your Store",
                html: `' . $storeForms . '`,
                showCancelButton: false,
                showConfirmButton: false,
                customClass: {
                    popup: "swal2-custom-popup",
                    title: "swal2-title",
                    content: "swal2-content"
                },
                allowOutsideClick: false,
                allowEscapeKey: false
            });
        </script>';
        exit();
    } else {
        // Show SweetAlert2 error message
        
        echo '<script src="js/jquery-3.2.1.min.js"></script>';echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18"></script>';echo '<script>$("#loading_ajax").hide();
            Swal.fire({
                icon: "error",
                title: "Incorrect OTP, Please try again later",
                showConfirmButton: true,
                confirmButtonText: "Ok!",
                allowOutsideClick: false,
                allowEscapeKey: false
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "connect_merchant";
                }
            });
        </script>';
        exit();
    }
}//verify otp isset from last page



else{
     
echo '<script src="js/jquery-3.2.1.min.js"></script>';echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18"></script>';echo '<script>$("#loading_ajax").hide();
    Swal.fire({
        icon: "error",
        title: "Form Not Submitted!!",
        showConfirmButton: true, // Show the confirm button
        confirmButtonText: "Ok!", // Set text for the confirm button
        allowOutsideClick: false, // Prevent the user from closing the popup by clicking outside
        allowEscapeKey: false // Prevent the user from closing the popup by pressing Escape key
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "connect_merchant"; // Redirect to "connect_merchant" when the user clicks the confirm button
        }
    });
</script>';
exit;
}
?>