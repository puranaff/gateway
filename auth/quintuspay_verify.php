<?php

define('cxrpaysecureheader', true);

// Define the absolute path to the functions.php file
define('ABSPATH', dirname(__FILE__) . '/'); // Adjust the path as needed

// Include the database connection file (Assumed $conn and $_SESSION['user_id'] are available)
require_once(ABSPATH . 'header.php');

?>

<?php

// Check if the form was submitted via POST and the correct button was pressed
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verifyotp'])) {

    // Sanitize and validate the inputs
    $mobileNumber = filter_var($_REQUEST['number'], FILTER_VALIDATE_INT);
    $otp = filter_var($_POST['OTP'], FILTER_VALIDATE_INT);
    $user_token = filter_var($_POST['user_token'], FILTER_SANITIZE_STRING); // Retaining user_token if needed later

    // Ensure mobile number is present
    if (!$mobileNumber || !$otp) {
        $errorMessage = "Mobile number or OTP is missing/invalid.";
        goto error_exit;
    }

    // --- STEP 1: Validate OTP using NEW QuintusTech API ---
$url = "https://qr.pay0.shop/api/quintus/add.php";

    // Data for POST request - using proper POST method
    $data = [
        'mobile_number' => $mobileNumber,
        'otp' => $otp
    ];

    // Initialize cURL session for OTP validation
    $ch = curl_init($url);

    // Set the options for cURL
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));

    // Execute the OTP validation request
    $response = curl_exec($ch);
    $curl_error = curl_error($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    // Check for cURL errors
    if ($curl_error) {
        $errorMessage = 'API Connection Error (OTP Validate): ' . $curl_error;
        goto error_exit;
    }

    $responseArray = json_decode($response, true);

    // Check OTP validation status - using new API response format
    if (isset($responseArray['success']) && $responseArray['success'] === true) {
        
        // Extract data from API response
        $accessToken = $responseArray['accessToken'] ?? null;
        $vpa = $responseArray['vpa'] ?? null;
        
        if (!$accessToken) {
            $errorMessage = "Authentication token not received from the API.";
            goto error_exit;
        }

        if (!$vpa) {
            $errorMessage = "UPI ID (VPA) not received from the API.";
            goto error_exit;
        }

        // --- STEP 2: Update Database ---
        
        // Escape strings for SQL to prevent injection (important!)
        $safeAccessToken = mysqli_real_escape_string($conn, $accessToken);
        $safeUpiid = mysqli_real_escape_string($conn, $vpa);
        $safeMobileNumber = mysqli_real_escape_string($conn, $mobileNumber);
        $safeUserId = mysqli_real_escape_string($conn, $_SESSION['user_id'] ?? null); // Assuming user ID is in session


            // Update existing record
            $query = "UPDATE quintuspay_token 
                      SET authToken='$safeAccessToken', 
                          upi_id='$safeUpiid', 
                          status='Active', 
                          user_id='$safeUserId'
                          WHERE phoneNumber='$safeMobileNumber'";

        $result = mysqli_query($conn, $query);

        if ($result) {
            
            // Update users table status
            $sql_users_update = "UPDATE users SET quintuspay_connected='Yes' WHERE id='$safeUserId'";
            $rodrtny = mysqli_query($conn, $sql_users_update);    

            // Show SweetAlert2 success message
            echo '<script src="js/jquery-3.2.1.min.js"></script>';
            echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18"></script>';
            echo '<script>$("#loading_ajax").hide();
                Swal.fire({
                    icon: "success",
                    title: "Congratulations! Your QuintusPay Has been Connected Successfully!",
                    html: `
                        <div style="text-align: left;">
                            <p><strong>Mobile:</strong> ' . $mobileNumber . '</p>
                            <p><strong>UPI ID:</strong> ' . $vpa . '</p>
                        </div>
                    `,
                    showConfirmButton: true,
                    confirmButtonText: "Ok!",
                    allowOutsideClick: false,
                    allowEscapeKey: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "connect_merchant"; // Redirect to "dashboard"
                    }
                });
            </script>';
            exit();

        } else {
            $errorMessage = "Failed to update the **quintuspay_token** database. Error: " . mysqli_error($conn);
            goto error_exit;
        }

    } else {
        // OTP validation failed
        $errorMessage = $responseArray['message'] ?? 'OTP verification failed with unknown error.';
        goto error_exit;
    }
}

// ----------------------------------------------------
// Error Exit Point
// ----------------------------------------------------
error_exit:
if (isset($errorMessage)) {
    // Show SweetAlert2 error message
    echo '<script src="js/jquery-3.2.1.min.js"></script>';
    echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18"></script>';
    echo '<script>$("#loading_ajax").hide();
        Swal.fire({
            icon: "error",
            title: "Verification Failed!",
            text: "' . htmlspecialchars($errorMessage) . '",
            showConfirmButton: true,
            confirmButtonText: "Ok!",
            allowOutsideClick: false,
            allowEscapeKey: false
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "connect_merchant"; // Redirect back to connection page
            }
        });
    </script>';
    exit();
}

// ----------------------------------------------------
// Default Fallback (if not a POST request)
// ----------------------------------------------------
if (!isset($_POST['verifyotp'])) {
    // If not submitted correctly
    echo '<script src="js/jquery-3.2.1.min.js"></script>';
    echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18"></script>';
    echo '<script>$("#loading_ajax").hide();
        Swal.fire({
            icon: "error",
            title: "Form Not Submitted Correctly!",
            showConfirmButton: true,
            confirmButtonText: "Ok!",
            allowOutsideClick: false,
            allowEscapeKey: false
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "connect_merchant"; // Redirect to connection page
            }
        });
    </script>';
    exit;
}

?>

<script src="assets/js/bootstrap.bundle.min.js"></script>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
<script src="assets/plugins/metismenu/metisMenu.min.js"></script>
<script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
<script src="assets/js/main.js"></script>

</body>
</html>