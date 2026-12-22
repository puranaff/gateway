<?php
include "header.php";




if(isset($_POST['verifyotp'])) {

    
    $bbbyteuserid=$_SESSION['user_id'];
    
    
    $postupiid=($_POST["UPI"]);
    $postcooki=($_POST["COOKIE"]);
    // $postfreq=($_POST["FREQ_RAW"]);
    $pofreq = $_POST["FREQ_RAW"]; // Raw input
$postfreq = mysqli_real_escape_string($conn, $pofreq); // escape for SQL
    $postat=($_POST["AT"]);

    $payzeroabbidverify=$userdata['user_token'];

       
       $sqlUpdateUser = "UPDATE users SET googlepay_connected='Yes' WHERE user_token='$payzeroabbidverify'";
    $resultUpdateUser = mysqli_query($conn, $sqlUpdateUser);
    
    
       $sqlw = "UPDATE googlepay_tokens SET AT='$postat', Upiid='$postupiid', COOKIE='$postcooki', FREQ_RAW='$postfreq', status='Active', user_id=$bbbyteuserid WHERE user_token='$payzeroabbidverify'";
$result = mysqli_query($conn, $sqlw);

if ($result) {
       
  
    
     
    // Show SweetAlert2 success message
                           
echo '<script src="js/jquery-3.2.1.min.js"></script>';echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18"></script>';echo '<script>$("#loading_ajax").hide();
    Swal.fire({
        icon: "success",
        title: "Congratulations! Your Google Pay Hasbeen Connected Successfully!",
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

    //exit;
    
    
} else {
    // Query failed
  //  echo "Error: " . mysqli_error($conn);
  
   // Show SweetAlert2 error message
                           
echo '<script src="js/jquery-3.2.1.min.js"></script>';echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18"></script>';echo '<script>$("#loading_ajax").hide();
    Swal.fire({
        icon: "error",
        title: "Please Try Again Later!!",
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
    
    
   

    
}
//form


if(isset($_POST['Verify'])) {
    


if ($userdata['googlepay_connected']=="Yes"){
        
         
                              // Show SweetAlert2 error message
                           
echo '<script src="js/jquery-3.2.1.min.js"></script>';echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18"></script>';echo '<script>$("#loading_ajax").hide();
    Swal.fire({
        icon: "error",
        title: "Merchant Already Connected !!",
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
    
    $bbgooglepaymobile=($_POST['googlepay_mobile']); 
    $constructedUpi = $bbgooglepaymobile . '@okbizaxis';

    

    // Now, you can use the $paytm_mobile variable as needed
?>
    <div class="main-panel">
        <div class="content">
            <div class="container-fluid">
                <h4 class="page-title">Google Pay UPI Settings</h4>
                <div class="row row-card-no-pd">
                    <div class="col-md-12">
                        <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="mb-2">
                            <div class="row" id="merchant">
                                <div class="col-md-4 mb-2"> 
                                    <label>Enter AT</label> 
                                    <input type="text" name="AT" placeholder="Enter AT"  class="form-control" required=""> 
                                </div>
                                
                               <div class="col-md-4 mb-2"> 
                               <label>FREQ_RAW</label> 
<textarea name="FREQ_RAW" rows="5" class="form-control" required><?php echo htmlspecialchars($postfreq ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                               </div>
                                
                               <div class="col-md-4 mb-2"> 
                               <label>COOKIE</label> 
                               <input type="text" name="COOKIE" placeholder="COOKIE" value="" class="form-control" required> 
                               </div>

                                <div class="col-md-4 mb-2"> 
                                    <label>Upi ID</label>
                                <input type="text" class="form-control" id="number" name="UPI" value="<?php echo $constructedUpi; ?>">
                                
                                </div>
                                    <label>&nbsp;</label> 
                                    <button type="submit" name="verifyotp" class="btn btn-primary btn-block">Verify Google Pay</button> 
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php
} // End of if(isset($_POST['Verify']))

?>
