<?php
// Core database connection ($conn) lo call hmasa ber rawh
include "config.php";

$page_id = 0;

// URL bar-a tlan mek REQUEST_URI atangin ID Number awm chauh kha va thur chhuak rawh se
$request_uri = $_SERVER['REQUEST_URI'];
preg_match('/page\.php\/([0-9]+)/', $request_uri, $matches);

if (isset($matches[1])) {
    $page_id = intval($matches[1]);
} else {
    // Fallback: If clean URL format fails, check normal ?id= parameter
    if (isset($_GET['id'])) {
        $page_id = intval($_GET['id']);
    } else {
        // Final fallback split catch
        $parts = explode('/', rtrim($request_uri, '/'));
        $last_part = end($parts);
        if (is_numeric($last_part)) {
            $page_id = intval($last_part);
        }
    }
}

if ($page_id <= 0) {
    die("<div style='text-align:center; margin-top:50px; font-family:sans-serif;'><h3>Invalid Access Link!</h3><p>Merchant product identity payload reference is missing or stripped by the server rule.</p></div>");
}

// Fetch blueprint checking details along with Merchant user_token connection
$query = mysqli_query($conn, "SELECT p.*, u.user_token FROM `payment_pages` p JOIN `users` u ON p.user_id = u.id WHERE p.id = '$page_id' AND p.status='ACTIVE'");
$page = mysqli_fetch_assoc($query);

if (!$page) {
    die("<div style='text-align:center; margin-top:50px; font-family:sans-serif;'><h3>Payment Page Not Found or Inactive!</h3><p>Could not find active product link in database for ID reference: <b>" . $page_id . "</b></p></div>");
}

// Order ID random puitling i API tlan phung tur chiah chiah siamna
$dynamic_order_id = mt_rand(10000000000, 9999999999999);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | <?php echo htmlspecialchars($page['title']); ?></title>
    <meta name="description" content="Secure checkout for <?php echo htmlspecialchars($page['title']); ?>. Pay instantly via UPI with zero transaction fees.">
    <meta name="robots" content="noindex, nofollow">
    <meta property="og:title" content="Checkout | <?php echo htmlspecialchars($page['title']); ?>">
    <meta property="og:description" content="Pay securely via UPI — zero transaction fees.">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="UPI Gateway">
    <meta name="twitter:card" content="summary">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/line-awesome/1.3.0/line-awesome/css/line-awesome.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .razor-blue { background-color: #1f72ff; }
        .animate-fade { animation: fadeIn 0.4s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-2 md:p-6 font-sans">

    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-2xl overflow-hidden grid md:grid-cols-12 border border-slate-200">
        
        <div class="md:col-span-5 bg-slate-900 text-white p-6 md:p-8 flex flex-col justify-between border-b md:border-b-0 md:border-r border-slate-800">
            <div>
                <div class="flex items-center gap-2 text-blue-400 font-bold tracking-wider uppercase text-[10px] bg-blue-500/10 px-2.5 py-1 rounded-full w-fit">
                    <i class="la la-shield-alt text-xs"></i> Secured Gateway
                </div>
                
                <h1 class="text-2xl font-black mt-4 text-slate-100 leading-tight">
                    <?php echo htmlspecialchars($page['title']); ?>
                </h1>
                
                <p class="text-xs text-slate-400 mt-3 leading-relaxed bg-slate-800/40 p-3 rounded-xl border border-slate-800/60 whitespace-pre-line">
                    <?php echo htmlspecialchars($page['description']); ?>
                </p>

                <?php if($page['product_type'] == 'PHYSICAL'): ?>
                    <div class="mt-5 p-4 bg-amber-500/10 border border-amber-500/20 rounded-xl">
                        <h4 class="text-[10px] font-bold uppercase text-amber-400 tracking-wide flex items-center gap-1.5">
                            <i class="la la-map-marker-alt"></i> Dispatch Location:
                        </h4>
                        <p class="text-xs text-slate-300 mt-1 font-medium">
                            <?php echo nl2br(htmlspecialchars($page['merchant_location'])); ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="mt-8 pt-4 border-t border-slate-800 flex justify-between items-baseline">
                <span class="text-xs text-slate-400 font-medium">Total Payable Amount:</span>
                <div class="text-right">
                    <span class="text-3xl font-black text-blue-400">₹<?php echo number_format($page['amount'], 2); ?></span>
                </div>
            </div>
        </div>

        <div class="md:col-span-7 p-6 md:p-8 flex flex-col justify-between bg-white relative">
            <div class="flex justify-between items-center pb-4 border-b border-slate-100 mb-4">
                <span class="text-xs font-bold text-slate-700 uppercase tracking-wide">
                    <i class="la la-id-card mr-1 text-blue-500 text-sm"></i> Customer Information
                </span>
                <span class="text-[10px] bg-slate-100 text-slate-500 px-2 py-0.5 rounded font-mono font-bold">
                    Ref ID: <?php echo $dynamic_order_id; ?>
                </span>
            </div>

            <div class="my-auto">
                <form id="paymentForm" class="space-y-4 animate-fade">
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Customer Name</label>
                            <div class="relative">
                                <i class="la la-user absolute left-3.5 top-3 text-slate-400"></i>
                                <input type="text" id="cust_name" class="w-full border border-slate-200 bg-slate-50/50 rounded-xl pl-10 pr-4 py-2.5 text-sm font-medium focus:bg-white focus:border-blue-500 focus:outline-none transition" placeholder="Enter full name" required>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Mobile Number</label>
                            <div class="relative">
                                <i class="la la-phone absolute left-3.5 top-3 text-slate-400"></i>
                                <input type="number" id="cust_mobile" class="w-full border border-slate-200 bg-slate-50/50 rounded-xl pl-10 pr-4 py-2.5 text-sm font-medium focus:bg-white focus:border-blue-500 focus:outline-none transition" placeholder="Enter mobile number" required>
                            </div>
                        </div>
                    </div>

                    <?php if($page['product_type'] == 'PHYSICAL'): ?>
                        <div class="animate-fade">
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Shipping Address</label>
                            <div class="relative">
                                <i class="la la-truck absolute left-3.5 top-3 text-slate-400"></i>
                                <textarea id="cust_address" rows="3" class="w-full border border-slate-200 bg-slate-50/50 rounded-xl pl-10 pr-4 py-2 text-sm font-medium focus:bg-white focus:border-blue-500 focus:outline-none transition" placeholder="Shipping Address with Pincode" required></textarea>
                            </div>
                        </div>
                    <?php endif; ?>

                    <button type="submit" class="w-full razor-blue hover:bg-blue-600 text-white font-extrabold py-3.5 px-4 rounded-xl text-sm transition shadow-lg flex items-center justify-center gap-2 mt-2 cursor-pointer">
                        Proceed to Pay ₹<?php echo number_format($page['amount'], 2); ?> <i class="la la-arrow-right"></i>
                    </button>
                </form>

                <div id="qrScreen" class="hidden text-center space-y-5 py-6 animate-fade">
                    <div class="flex justify-center">
                        <div id="qrcode" class="p-3 bg-white rounded-2xl shadow-xl border border-slate-100"></div>
                    </div>
                    <div class="bg-emerald-50 text-emerald-800 text-xs font-semibold px-4 py-3 rounded-xl border border-emerald-100 inline-flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Scan QR using any UPI App to Pay
                    </div>
                    <div class="pt-2 max-w-xs mx-auto">
                        <a id="upiIntentBtn" href="#" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold py-3 px-4 rounded-xl text-xs block shadow transition">
                            Open Installed UPI App
                        </a>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-100 pt-4 mt-6 flex justify-between items-center text-[10px] text-slate-400 font-bold uppercase tracking-wider">
                <div>Powered by free.upigateway.dev</div>
            </div>
        </div>
    </div>

    <script>
        const paymentForm = document.getElementById('paymentForm');
        const qrScreen = document.getElementById('qrScreen');

        paymentForm.addEventListener('submit', function(event) {
            event.preventDefault();
            
            const name = document.getElementById('cust_name').value;
            const mobile = document.getElementById('cust_mobile').value;
            const address = document.getElementById('cust_address') ? document.getElementById('cust_address').value : 'DIGITAL';

            Swal.fire({
                title: 'Allocating Gateway Node...',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            // [DIRECT CORE SYNC]: Kah tlang dawt rawh api/create-order.php hnenah hian
            let payload = new FormData();
            payload.append('customer_mobile', mobile);
            payload.append('user_token', "<?php echo $page['user_token']; ?>"); // In-jected securely from DB
            payload.append('amount', "<?php echo $page['amount']; ?>");
            payload.append('order_id', "<?php echo $dynamic_order_id; ?>");
            payload.append('redirect_url', window.location.origin + '/success_landing.php?page_id=<?php echo $page_id; ?>&order_id=<?php echo $dynamic_order_id; ?>');
            
            let remarkStr = "Page payload: <?php echo htmlspecialchars($page['title'], ENT_QUOTES); ?> | Cust: " + name;
            if(document.getElementById('cust_address')) {
                remarkStr += " | Delivery: " + address;
            }
            payload.append('remark1', remarkStr);
            payload.append('remark2', "<?php echo $page_id; ?>");

            // Post dawt rawh i api/create-order.php khulah khan, process_holder.php hman a ngai tawh lo
            fetch('api/create-order.php', { method: 'POST', body: payload })
            .then(response => response.json())
            .then(resData => {
                Swal.close();
                if(resData.status === true) {
                    paymentForm.classList.add('hidden');
                    qrScreen.classList.remove('hidden');

                    let serverOrderId = "<?php echo $dynamic_order_id; ?>";
                    let upiString = resData.result.payment_url; 
                    
                    new QRCode(document.getElementById("qrcode"), {
                        text: upiString, width: 180, height: 180, colorDark : "#0f172a"
                    });

                    document.getElementById('upiIntentBtn').setAttribute('href', upiString);
                    startRealtimeVerificationLoop(serverOrderId);
                } else {
                    Swal.fire('Error', resData.message || 'API rejected gateway payload configuration.', 'error');
                }
            })
            .catch(error => {
                Swal.close();
                Swal.fire('Error', 'API Network Handshake Protocol Failed.', 'error');
            });
        });

        function startRealtimeVerificationLoop(id) {
            let verifyTimer = setInterval(function() {
                fetch('api/check-order-status.php?order_id=' + id)
                .then(response => response.json())
                .then(data => {
                    if(data.status === 'SUCCESS' || data.success === true) {
                        clearInterval(verifyTimer);
                        window.location.href = 'success_landing.php?order_id=' + id + '&page_id=<?php echo $page['id']; ?>';
                    }
                });
            }, 3000);
        }
    </script>
</body>
</html>