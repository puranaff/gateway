<?php

// Define the absolute path to the functions.php file
define('ABSPATH', dirname(__FILE__) . '/'); // Adjust the path as needed
// Include the database connection file
require_once(ABSPATH . 'header.php');

// Check if $conn (database connection) is available
if (!isset($conn)) {
    // Safety check for database connection failure
    die('<script>alert("FATAL ERROR: Database connection failed. Check header.php!");</script>');
}

// Check if $userdata is available
// Assuming $userdata is fetched in header.php and contains user_token
if (!isset($userdata) || !isset($userdata['user_token'])) {
    // Safety check for user session data
    die('<script>alert("FATAL ERROR: User session data missing. Check header.php!");</script>');
}

?>


<?php


/**
 * Function to sanitize user input using mysqli_real_escape_string for SQL safety.
 * Requires the global $conn variable to be available.
 */
function sanitizeInput($input) {
    if (is_string($input)) {
        global $conn;
        // Escape characters for SQL safety and then trim/clean
        return mysqli_real_escape_string($conn, trim($input));
    } else {
        return $input;
    }
}

// ----------------------------------------------------
// LOGIC FOR FORM SUBMISSION (After user enters details in the SweetAlert popup)
// ----------------------------------------------------
if(isset($_POST['verifyotp'])) {
    
    // Fetch user details
    $bbbyteuserid = $_SESSION['user_id']; 
    $bbyte_user_token = $userdata['user_token']; 

    // Tataneu specific data fields (Sanitized and ready for use in SQL)
    $bbyte_tataneu_mobile = sanitizeInput($_POST["mobile_no"]); 
    $bbyte_tataneu_authToken = sanitizeInput($_POST["authToken"]);
    $bbyte_tataneu_upiid = sanitizeInput($_POST["upi_id"]);
    
    // --- 1. Update the main 'users' table (Mark as connected) ---
    $sqlUpdateUser = "UPDATE users SET tataneu_connected='Yes' WHERE user_token='$bbyte_user_token'";
    $resultUpdateUser = mysqli_query($conn, $sqlUpdateUser);

    // --- 2. Update the 'tataneu_tokens' table (The CRITICAL update) ---
    // NOTE: This query now includes user_id. Ensure the column exists in the DB!
    $sqlw = "UPDATE tataneu_tokens 
             SET phoneNumber='$bbyte_tataneu_mobile', 
                 authToken='$bbyte_tataneu_authToken', 
                 upi_id='$bbyte_tataneu_upiid', 
                 status='Active', 
                 user_id='$bbbyteuserid' 
             WHERE user_token='$bbyte_user_token'";
             
    $result = mysqli_query($conn, $sqlw);

    // Check if both updates were successful
    if ($result && $resultUpdateUser) {
        // SUCCESS
        echo '<script src="js/jquery-3.2.1.min.js"></script>';
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18"></script>';
        echo '<script>$("#loading_ajax").hide();
            Swal.fire({
                icon: "success",
                title: "Congratulations! Your TataNeu Has been Connected Successfully!",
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
    } else {
        // FAILURE (SQL Error occurred or user table update failed)
        
        // Display the actual SQL error for debugging
        $error_msg = mysqli_error($conn);

        echo '<script src="js/jquery-3.2.1.min.js"></script>';
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18"></script>';
        echo '<script>$("#loading_ajax").hide();
            Swal.fire({
                icon: "error",
                title: "Opps! TataNeu Connecting Failure. Please Try Again Later!!",
                text: "DB Error: ' . $error_msg . '", 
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
}

// ----------------------------------------------------
// LOGIC FOR PAGE LOAD (When "Verify" is clicked on connect_merchant page)
// ----------------------------------------------------
if(isset($_POST['Verify'])) { 
    
    // Check if TataNeu is already connected in the 'users' table
    if ($userdata['tataneu_connected'] == "Yes") {
        // Show SweetAlert2 error message for already connected status
        
        echo '<script src="js/jquery-3.2.1.min.js"></script>';
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18"></script>';
        echo '<script>$("#loading_ajax").hide();
            Swal.fire({
                icon: "error",
                title: "Merchant Already Connected !!",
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

    // Get the mobile number passed from the previous page
    $tataneu_mobile = sanitizeInput($_POST["tataneu_mobile"]); 
    ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18"></script>
    <script>
        // Display the configuration popup
        Swal.fire({
            title: 'TataNeu Settings',
            html: `
                <form id="tataneuForm" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="mb-2">
                    <div class="row" id="merchant">
                        <div class="col-md-12 mb-2">
                            <label for="mobile_no">Enter Mobile Number</label>
                            <input type="number" name="mobile_no" id="mobile_no" placeholder="Enter Mobile Number" value="<?php echo $tataneu_mobile; ?>" class="form-control" minlength="10" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
                        </div>
                        <div class="col-md-12 mb-2">
                            <label for="authToken">Enter Auth Token</label>
                            <input type="text" name="authToken" id="authToken" placeholder="Enter Auth Token" class="form-control" required>
                        </div>
                        <div class="col-md-12 mb-2">
                            <label for="upi_id">Enter UPI ID</label>
                            <input type="text" name="upi_id" id="upi_id" placeholder="Enter UPI ID" class="form-control" required>
                        </div>
                        <div class="col-md-12 mb-2">
                            <button type="submit" name="verifyotp" class="btn btn-primary btn-block mt-2">Verify TataNeu</button>
                        </div>
                    </div>
                </form>
            `,
            showCancelButton: false,
            showConfirmButton: false,
            customClass: {
                popup: 'swal2-custom-popup',
                title: 'swal2-title',
                content: 'swal2-content'
            },
            allowOutsideClick: false,
            allowEscapeKey: false
        });
    </script>
    <style>
        .swal2-custom-popup { max-width: 600px; padding: 2em; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
        .swal2-title { font-size: 24px; margin-bottom: 1em; color: #333; font-weight: bold; }
        .swal2-content { text-align: left; }
        .swal2-content form { display: flex; flex-direction: column; }
        .swal2-content .row { display: flex; flex-wrap: wrap; }
        .swal2-content .col-md-12 { flex: 0 0 100%; max-width: 100%; padding: 0 15px; box-sizing: border-box; }
        .swal2-content label { font-weight: bold; color: #555; margin-bottom: 5px; }
        .swal2-content input { margin-top: 0.5em; padding: 0.5em; font-size: 16px; border: 1px solid #ccc; border-radius: 5px; }
        .swal2-content .btn-block { width: 100%; margin-top: 1em; padding: 0.75em; font-size: 16px; background-color: #007bff; border: none; border-radius: 5px; color: white; cursor: pointer; }
        .swal2-content .btn-block:hover { background-color: #0056b3; }
    </style>
    <?php
}

// ----------------------------------------------------
// LOGIC FOR DIRECT ACCESS OR MISSING POST DATA
// ----------------------------------------------------
else{
    
echo '<script>
    Swal.fire({
        icon: "error",
        title: "Form Not Submitted!!",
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