<?php
define('cxrpaysecureheader', true);
// Define the absolute path to the functions.php file
define('ABSPATH', dirname(__FILE__) . '/'); // Adjust the path as needed
// Include the database connection file
require_once(ABSPATH . 'header.php');

// NOTE: Ensure your header.php provides $userdata array.
// We assume a status field named 'quintuspay_connected' exists in $userdata.

?>


<?php
if(isset($_POST['Verify'])){ // Action from the previous page
    
    // ----------------------------------------------------
    //  Mobile Number Required Check (Using POST/REQUEST data)
    // ----------------------------------------------------
    if (empty($_REQUEST['quintuspay_mobile'])) {
        $errorMessage = "Mobile number is required and must be provided!";
        
        echo '<script src="js/jquery-3.2.1.min.js"></script>';
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18"></script>';
        echo '<script>$("#loading_ajax").hide();
            Swal.fire({
                icon: "error",
                title: "' . htmlspecialchars($errorMessage) . '",
                showConfirmButton: true,
                confirmButtonText: "Ok!",
                allowOutsideClick: false,
                allowEscapeKey: false
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "connect_merchant"; // Redirect to form page
                }
            });
        </script>';
        exit();
    }
    
    // ----------------------------------------------------
    // Check if QuintusPay is already connected (Adjusted from freecharge)
    // ----------------------------------------------------
    if (isset($userdata['quintuspay_connected']) && $userdata['quintuspay_connected'] == "Yes"){
        // Show SweetAlert2 error message
        
        echo '<script src="js/jquery-3.2.1.min.js"></script>';
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18"></script>';
        echo '<script>$("#loading_ajax").hide();
            Swal.fire({
                icon: "error",
                title: "QuintusPay Merchant Already Connected !!",
                showConfirmButton: true,
                confirmButtonText: "Ok!",
                allowOutsideClick: false,
                allowEscapeKey: false
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "connect_merchant"; // Redirect to "connect_merchant"
                }
            });
        </script>';
        exit();
    }
    
// Get and validate mobile number
$mobileNumber = filter_var($_REQUEST['quintuspay_mobile'], FILTER_VALIDATE_INT);

// --- New QuintusTech API Details for QuintusPay ---
$url = "https://qr.pay0.shop/api/quintus/add.php";

// The data to send in the POST request
$data = [
    'mobile_number' => $mobileNumber // API requires this key
];

// Initialize cURL session
$ch = curl_init($url);

// Set the options for cURL (POST)
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));

// Execute the POST request
$response = curl_exec($ch);
$curl_error = curl_error($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Handle cURL error or API response
if ($curl_error) {
    $status1 = 'error';
    $errorMessage = 'API Connection Error: ' . $curl_error;
} else {
    $responseArray = json_decode($response, true);
    $status1 = $responseArray['status'] ?? 'error';
    $errorMessage = $responseArray['message'] ?? 'Unknown Error';
    $authid = $responseArray['authid'] ?? $mobileNumber;
}

if ($status1 == 'success') {
    // Show success message and display the OTP form
    echo '<script src="js/jquery-3.2.1.min.js"></script>';
    echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18"></script>';
    echo '<script>$("#loading_ajax").hide();
        Swal.fire({
            title: "Your OTP Has Been Sent!!",
            text: "Please click Ok button to enter OTP.",
            icon: "success",
            confirmButtonText: "Ok"
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: "QuintusPay UPI Settings",
                    html: `
                        <form id="quintuspayForm" method="POST" action="quintuspay_verify" class="mb-2">
                            <div class="row" id="merchant">
                                <div class="col-md-12 mb-2">
                                    <label for="OTP">Enter OTP</label>
                                    <input type="number" name="OTP" id="OTP" placeholder="Enter OTP" class="form-control" required>
                                </div>
                                <input type="hidden" name="number" value="' . htmlspecialchars($mobileNumber) . '">
                                <input type="hidden" name="user_token" value="' . htmlspecialchars($userdata['user_token'] ?? '') . '">
                                <div class="col-md-12 mb-2">
                                    <button type="submit" name="verifyotp" class="btn btn-primary btn-block mt-2">Verify OTP</button>
                                </div>
                            </div>
                        </form>
                    `,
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
            }
        });
    </script>';
} else {
        // Show SweetAlert2 API error message
        
        echo '<script src="js/jquery-3.2.1.min.js"></script>';
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18"></script>';
        echo '<script>$("#loading_ajax").hide();
            Swal.fire({
                icon: "error",
                title: "' . htmlspecialchars($errorMessage) . '!",
                showConfirmButton: true,
                confirmButtonText: "Ok!",
                allowOutsideClick: false,
                allowEscapeKey: false
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "connect_merchant"; // Redirect to "connect_merchant"
                }
            });
        </script>';
        exit();
    }
} 


else{
    // If form not submitted (no 'Verify' POST variable)
    
echo '<script src="js/jquery-3.2.1.min.js"></script>';
echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18"></script>';
echo '<script>$("#loading_ajax").hide();
    Swal.fire({
        icon: "error",
        title: "Form Not Submitted!!",
        showConfirmButton: true,
        confirmButtonText: "Ok!",
        allowOutsideClick: false,
        allowEscapeKey: false
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "connect_merchant"; // Redirect to "connect_merchant"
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