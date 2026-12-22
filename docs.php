<?php
/**
 * docs.php — API Documentation (Index Design System)
 */
$page_title       = 'API Documentation | UPI Gateway - Developer Integration Guide';
$page_description = 'Complete developer documentation for UPI Gateway REST API. Create orders, check payment status, and configure webhooks with 0% transaction fee.';
$page_keywords    = 'UPI API documentation, payment gateway integration, developer guide, upi gateway api, create order api';
$server           = $_SERVER["SERVER_NAME"] ?? 'free.upigateway.dev';
$protocol         = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$base_domain      = $protocol . $server;

$extra_head = '<style>
  .docs-section { margin-bottom: 48px; }
  .code-block {
    background: #0d0a1e;
    color: #e2e8f0;
    border-radius: 16px;
    padding: 20px 24px;
    font-family: "Fira Code", monospace, SFMono-Regular, Consolas, monospace;
    font-size: 0.88rem;
    overflow-x: auto;
    border: 1px solid rgba(255,255,255,0.08);
    position: relative;
    margin-top: 12px;
    margin-bottom: 20px;
    line-height: 1.6;
  }
  .code-block .key { color: #7dd3fc; }
  .code-block .str { color: #a7f3d0; }
  .code-block .url { color: #a5b4fc; }
  .code-block .cmt { color: #6b7280; }
  .method-badge {
    display: inline-flex;
    align-items: center;
    padding: 4px 12px;
    border-radius: 100px;
    font-size: 0.75rem;
    font-weight: 800;
    letter-spacing: 0.05em;
    text-transform: uppercase;
  }
  .method-post { background: rgba(16,185,129,0.15); color: #10b981; border: 1px solid rgba(16,185,129,0.3); }
  .method-get  { background: rgba(6,182,212,0.15); color: #06b6d4; border: 1px solid rgba(6,182,212,0.3); }
  .param-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    border: 1px solid var(--border);
    border-radius: 16px;
    overflow: hidden;
    margin-top: 14px;
    margin-bottom: 24px;
    font-size: 0.88rem;
  }
  .param-table th { background: var(--surface-2); padding: 12px 18px; font-weight: 700; color: var(--ink); text-align: left; border-bottom: 1px solid var(--border); }
  .param-table td { padding: 12px 18px; border-bottom: 1px solid var(--border); color: var(--text-muted); vertical-align: top; }
  .param-table tr:last-child td { border-bottom: none; }
  .param-name { font-family: monospace; font-weight: 700; color: var(--accent); }
  .param-req { color: #ef4444; font-weight: 700; font-size: 0.75rem; background: rgba(239,68,68,0.1); padding: 2px 8px; border-radius: 100px; }
  .param-opt { color: var(--text-muted); font-size: 0.75rem; background: var(--surface-2); padding: 2px 8px; border-radius: 100px; }
</style>';

require_once __DIR__ . '/header.php';
?>

<main>
  <section class="p-page-hero">
    <div class="container" data-aos="fade-up">
      <div class="p-section-tag">Developer Portal</div>
      <h1>API <span class="hi">Documentation</span></h1>
      <p style="max-width:680px; font-size:1.1rem; margin-top:16px;">
        Integrate <?php echo $seo_brand; ?> UPI Payment Gateway into your app or website. Accept 0% fee UPI payments with real-time callbacks.
      </p>
    </div>
  </section>

  <section class="p-section">
    <div class="container" style="max-width:1040px;">

      <!-- QUICK OVERVIEW CARDS -->
      <div class="row g-4 mb-5">
        <div class="col-md-4" data-aos="fade-up">
          <div style="background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:24px; height:100%;">
            <div style="width:40px;height:40px; border-radius:10px; background:var(--accent-glow); display:flex; align-items:center; justify-content:center; color:var(--accent); margin-bottom:14px;">
              <i class="fa-solid fa-key"></i>
            </div>
            <h4 style="font-family:var(--font-display); font-size:1.1rem; margin-bottom:6px;">1. Copy API Token</h4>
            <p style="color:var(--text-muted); font-size:0.88rem; margin:0;">Login to merchant dashboard and copy your unique <code>API Token</code> from <a href="auth/apidetails" style="color:var(--accent);font-weight:600;">API Details</a>.</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
          <div style="background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:24px; height:100%;">
            <div style="width:40px;height:40px; border-radius:10px; background:rgba(0,212,170,0.15); display:flex; align-items:center; justify-content:center; color:var(--accent-2); margin-bottom:14px;">
              <i class="fa-solid fa-paper-plane"></i>
            </div>
            <h4 style="font-family:var(--font-display); font-size:1.1rem; margin-bottom:6px;">2. Create Order</h4>
            <p style="color:var(--text-muted); font-size:0.88rem; margin:0;">Send a POST request to <code>/api/create-order.php</code> to generate customer payment URL.</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
          <div style="background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:24px; height:100%;">
            <div style="width:40px;height:40px; border-radius:10px; background:rgba(6,182,212,0.15); display:flex; align-items:center; justify-content:center; color:#06b6d4; margin-bottom:14px;">
              <i class="fa-solid fa-bell"></i>
            </div>
            <h4 style="font-family:var(--font-display); font-size:1.1rem; margin-bottom:6px;">3. Real-Time Webhook</h4>
            <p style="color:var(--text-muted); font-size:0.88rem; margin:0;">Set your webhook URL under API Details to receive instant payment callbacks.</p>
          </div>
        </div>
      </div>

      <!-- 1. CREATE ORDER API -->
      <div class="docs-section" data-aos="fade-up">
        <h2 style="font-family:var(--font-display);">1. Create <span class="hi">Order API</span></h2>
        <p style="color:var(--text-muted); margin-bottom:16px;">Initialize a UPI payment order session and generate instant payment URL.</p>
        <div style="display:flex; align-items:center; gap:12px; margin-bottom:16px;">
          <span class="method-badge method-post">POST</span>
          <code style="color:var(--accent); font-family:monospace; font-size:1rem; font-weight:700;"><?= $base_domain ?>/api/create-order.php</code>
        </div>

        <h4 style="font-size:0.9rem; font-weight:700; margin-top:24px;">Request Body Parameters (POST / Form Data)</h4>
        <div class="table-responsive">
          <table class="param-table">
            <thead>
              <tr>
                <th>Parameter</th>
                <th>Type</th>
                <th>Required</th>
                <th>Description</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><span class="param-name">user_token</span></td>
                <td>String</td>
                <td><span class="param-req">Required</span></td>
                <td>Your Merchant API Token from <a href="auth/apidetails" style="color:var(--accent);">API Details</a>.</td>
              </tr>
              <tr>
                <td><span class="param-name">amount</span></td>
                <td>Decimal / String</td>
                <td><span class="param-req">Required</span></td>
                <td>Order amount in INR (e.g. <code>"100.00"</code>).</td>
              </tr>
              <tr>
                <td><span class="param-name">order_id</span></td>
                <td>String</td>
                <td><span class="param-req">Required</span></td>
                <td>Your unique merchant transaction/order ID (e.g. <code>"ORD123456"</code>).</td>
              </tr>
              <tr>
                <td><span class="param-name">customer_mobile</span></td>
                <td>String</td>
                <td><span class="param-req">Required</span></td>
                <td>Customer 10-digit mobile number.</td>
              </tr>
              <tr>
                <td><span class="param-name">redirect_url</span></td>
                <td>URL</td>
                <td><span class="param-req">Required</span></td>
                <td>Redirect URL after customer completes payment.</td>
              </tr>
              <tr>
                <td><span class="param-name">remark1</span></td>
                <td>String</td>
                <td><span class="param-opt">Optional</span></td>
                <td>Optional note, customer name, or product label.</td>
              </tr>
              <tr>
                <td><span class="param-name">remark2</span></td>
                <td>String</td>
                <td><span class="param-opt">Optional</span></td>
                <td>Optional secondary remark or reference.</td>
              </tr>
            </tbody>
          </table>
        </div>

        <h4 style="font-size:0.9rem; font-weight:700;">Response (201 Created)</h4>
        <div class="code-block"><pre>{
  <span class="key">"status"</span>: <span class="str">true</span>,
  <span class="key">"message"</span>: <span class="str">"Order Created Successfully"</span>,
  <span class="key">"result"</span>: {
    <span class="key">"orderId"</span>: <span class="str">"ORD123456"</span>,
    <span class="key">"payment_url"</span>: <span class="url">"<?= $base_domain ?>/payment/instant-pay/329f10a842b109c847"</span>
  }
}</pre></div>
      </div>

      <hr class="my-5" style="border-color:var(--border);">

      <!-- 2. CHECK STATUS API -->
      <div class="docs-section" data-aos="fade-up">
        <h2 style="font-family:var(--font-display);">2. Check <span class="hi">Order Status API</span></h2>
        <p style="color:var(--text-muted); margin-bottom:16px;">Query the payment status of an existing order ID.</p>
        <div style="display:flex; align-items:center; gap:12px; margin-bottom:16px;">
          <span class="method-badge method-post">POST</span>
          <code style="color:var(--accent); font-family:monospace; font-size:1rem; font-weight:700;"><?= $base_domain ?>/api/check-order-status.php</code>
        </div>

        <h4 style="font-size:0.9rem; font-weight:700; margin-top:24px;">Request Body Parameters (POST / Form Data)</h4>
        <div class="table-responsive">
          <table class="param-table">
            <thead>
              <tr>
                <th>Parameter</th>
                <th>Type</th>
                <th>Required</th>
                <th>Description</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><span class="param-name">user_token</span></td>
                <td>String</td>
                <td><span class="param-req">Required</span></td>
                <td>Your Merchant API Token.</td>
              </tr>
              <tr>
                <td><span class="param-name">order_id</span></td>
                <td>String</td>
                <td><span class="param-req">Required</span></td>
                <td>Merchant order ID to query.</td>
              </tr>
            </tbody>
          </table>
        </div>

        <h4 style="font-size:0.9rem; font-weight:700;">Response (200 OK)</h4>
        <div class="code-block"><pre>{
  <span class="key">"status"</span>: <span class="str">"COMPLETED"</span>,
  <span class="key">"message"</span>: <span class="str">"Transaction Successfully"</span>,
  <span class="key">"result"</span>: {
    <span class="key">"txnStatus"</span>: <span class="str">"COMPLETED"</span>,
    <span class="key">"resultInfo"</span>: <span class="str">"Transaction Success"</span>,
    <span class="key">"orderId"</span>: <span class="str">"ORD123456"</span>,
    <span class="key">"status"</span>: <span class="str">"SUCCESS"</span>, <span class="cmt">// SUCCESS, PENDING, or FAILURE</span>
    <span class="key">"amount"</span>: <span class="str">"100.00"</span>,
    <span class="key">"date"</span>: <span class="str">"<?= date('Y-m-d H:i:s') ?>"</span>,
    <span class="key">"utr"</span>: <span class="str">"329481029384"</span>
  }
}</pre></div>
      </div>

      <hr class="my-5" style="border-color:var(--border);">

      <!-- 3. WEBHOOK NOTIFICATION -->
      <div class="docs-section" data-aos="fade-up">
        <h2 style="font-family:var(--font-display);">3. Webhook <span class="hi">Configuration & Callbacks</span></h2>
        <p style="color:var(--text-muted); margin-bottom:16px;">Configure your Webhook / Callback URL under <a href="auth/apidetails" style="color:var(--accent);font-weight:600;">API Details</a> in merchant dashboard. When a payment completes, our gateway dispatches instant HTTP POST notification.</p>

        <h4 style="font-size:0.9rem; font-weight:700;">Sample Webhook Callback Payload (HTTP POST)</h4>
        <div class="code-block"><pre>{
  <span class="key">"status"</span>: <span class="str">"SUCCESS"</span>,
  <span class="key">"order_id"</span>: <span class="str">"ORD123456"</span>,
  <span class="key">"amount"</span>: <span class="str">"100.00"</span>,
  <span class="key">"utr"</span>: <span class="str">"329481029384"</span>,
  <span class="key">"customer_mobile"</span>: <span class="str">"9876543210"</span>,
  <span class="key">"create_date"</span>: <span class="str">"<?= date('Y-m-d H:i:s') ?>"</span>
}</pre></div>
      </div>

      <hr class="my-5" style="border-color:var(--border);">

      <!-- 4. CODE EXAMPLES -->
      <div class="docs-section" data-aos="fade-up">
        <h2 style="font-family:var(--font-display);">4. Code <span class="hi">Examples</span></h2>
        <p style="color:var(--text-muted); margin-bottom:20px;">Ready-to-use integration code snippets in PHP and cURL.</p>

        <!-- PHP EXAMPLE -->
        <h4 style="font-size:0.95rem; font-weight:700;"><i class="fa-brands fa-php text-primary me-2"></i>PHP cURL Example</h4>
        <div class="code-block"><pre>&lt;?php
$post_data = [
    <span class="key">"user_token"</span>      => <span class="str">"YOUR_MERCHANT_API_TOKEN"</span>,
    <span class="key">"amount"</span>          => <span class="str">"100.00"</span>,
    <span class="key">"order_id"</span>        => <span class="str">"ORD_"</span> . time(),
    <span class="key">"customer_mobile"</span> => <span class="str">"9876543210"</span>,
    <span class="key">"redirect_url"</span>    => <span class="str">"https://yoursite.com/success.php"</span>,
    <span class="key">"remark1"</span>         => <span class="str">"Order Payment"</span>
];

$ch = curl_init("<span class="url"><?= $base_domain ?>/api/create-order.php</span>");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);
if (isset($result[<span class="str">'result'</span>][<span class="str">'payment_url'</span>])) {
    header(<span class="str">"Location: "</span> . $result[<span class="str">'result'</span>][<span class="str">'payment_url'</span>]);
    exit;
} else {
    echo <span class="str">"Error: "</span> . ($result[<span class="str">'message'</span>] ?? <span class="str">'Order creation failed'</span>);
}
?&gt;</pre></div>

        <!-- CURL COMMAND -->
        <h4 style="font-size:0.95rem; font-weight:700; margin-top:28px;"><i class="fa-solid fa-terminal text-warning me-2"></i>cURL Command</h4>
        <div class="code-block"><pre>curl -X POST <span class="url"><?= $base_domain ?>/api/create-order.php</span> \
  -F <span class="str">"user_token=YOUR_MERCHANT_API_TOKEN"</span> \
  -F <span class="str">"amount=100.00"</span> \
  -F <span class="str">"order_id=ORD123456"</span> \
  -F <span class="str">"customer_mobile=9876543210"</span> \
  -F <span class="str">"redirect_url=https://yoursite.com/success.php"</span></pre></div>
      </div>

    </div>
  </section>

  <section class="p-section" style="background:var(--ink); color:#fff; text-align:center;">
    <div class="container" data-aos="fade-up">
      <div class="p-section-tag" style="color:var(--accent-2); background:rgba(0,212,170,0.1); border-color:rgba(0,212,170,0.2);">Get Started</div>
      <h2 style="color:#fff;">Ready to <span style="color:var(--accent-2);">Accept Payments</span>?</h2>
      <p style="color:rgba(255,255,255,0.6); max-width:500px; margin:16px auto 32px;">Create your merchant account now and get instant API key access.</p>
      <a href="register" class="btn-primary-p" style="background:var(--accent-2); color:var(--ink); box-shadow:0 4px 24px rgba(0,212,170,0.3);">Register Account Free <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
