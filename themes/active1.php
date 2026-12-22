
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay0 Payment Page</title>
    <link rel="stylesheet" href="/../common/css.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
         <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>
<style>
    .box-container {
        width: 350px;
        margin: 20px auto;
        padding: 20px;
        border: 1px solid #dcdcdc;
        border-radius: 8px;
        background-color: #fff;
        text-align: center;
        box-sizing: border-box;

    }

    .box-title {
        font-size: 20px;
        color: #333;
        margin-bottom: 15px;
        font-weight: bold;
    }

    .logo1 {
        max-width: 100%;
        height: auto;
        margin-bottom: 15px;
    }

    .box-message {
        color: red;
        font-size: 16px;
        font-weight: normal;
        margin-top: 15px;
    }
        
         @media (min-width: 768px) {
            .mobile-only {
                display: none;
            }
        }
</style>

<body style="
    background-color: #272727;
    display: flex;
    align-items: center;
    min-height: 100dvh;">

    <div style="
    background-color: #ffffff;
    width: 100%;
    position: relative;
    max-width: 360px;
    height: auto;
    min-height: auto;
    align-items: center;
    box-shadow: 0 5px 10px rgba(0, 0, 0, 0.3);
    margin: 24px auto;
    box-sizing: border-box;
    border-radius: 12px">


        <!-- Header -->
        <header style="
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;">
            <h1><?php echo $unitId?></h1>
            <span class="timer" id="timeout"></span>
        </header>

        <!-- Main Content -->
        <main>
            <!-- Amount Payable -->
            <div class="amount-payable">
                <p>Amount Payable</p>
                <h2 class="amount">₹<?php echo $amount?></h2>
                <p class="qr-instruction">Use Mobile Scan QR to Pay</p>

            </div>

            <div class="qr-code">
                <img id="qr-image"
                    src="<?php echo $qrCodeBase64; ?>"
                    alt="QR Code">

                <p class="qr-instruction-HDFC">Do Not Refresh The Page.</p>
            </div>



            <div class="payment-method mobile-only">
                <p>Choose a Payment Method To Pay</p>
                <div class="buttons">
<?php if ($paytmintent != null) { ?>
                    <button class="payment-btn"
                        onclick="window.location.href='<?=$paytmintent?>';">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSUEjY90pS-UfgHJU4glc8Aiupp1xCn_jcvRQ&s"
                            alt="Paytm">
                        Paytm
                    </button>
<?php } ?>

                    <button class="payment-btn" id="shareQrButton" onclick="shareImage();">
                        <img src="https://i.pinimg.com/originals/60/5a/bd/605abdb7af3405c6b20a426b1e128322.png"
                            alt="PhonePe">
                        Google Pay
                    </button>

<?php if ($orders != null) { ?>
                    <button class="payment-btn"
                        onclick="window.location.href='<?=$orders?>';">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcROhknVR_0wMU1TEgiJRQ_db2ej3WADPYtF8nj9xZhTNbUD7aBYCNstoXYrE5kSMttYnbc&usqp=CAU"
                            alt="UPI">
                        Any UPI Apps
                    </button>
<?php } ?>
                </div>
            </div>




        </main>




        <!-- Footer -->
        <footer>
            <div class="footer-content">
                <img src="https://cdn-icons-png.flaticon.com/512/10703/10703030.png" alt="Secure Payment">
                <p>This Payment is Secured by Pay0.</p>
            </div>
        </footer>

    </div>