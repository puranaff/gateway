<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay.NoobVellen.in - Checkout Page</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&family=Inter:wght@300;400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>

    <style>
        :root {
            --ink: #0a0a12;
            --paper: #f8f7f3;
            --gold: #c9a84c;
            --gold-light: #e8c97d;
            --gold-dim: rgba(201,168,76,0.15);
            --emerald: #00c896;
            --crimson: #ff3b5c;
            --surface: rgba(255,255,255,0.04);
            --border: rgba(201,168,76,0.2);
            --shadow-gold: 0 0 40px rgba(201,168,76,0.15);
            --t: all 0.3s cubic-bezier(0.4,0,0.2,1);
        }

        * {
            margin: 0; padding: 0; box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--ink);
            color: #e8e6e0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
            padding: 20px;
        }

        /* Animated background */
        #particles-js {
            position: fixed;
            inset: 0;
            z-index: 0;
        }

        /* Noise texture overlay */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 1;
            opacity: 0.5;
        }

        /* Radial glow top center */
        body::after {
            content: '';
            position: fixed;
            top: -150px;
            left: 50%;
            transform: translateX(-50%);
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(201,168,76,0.08) 0%, transparent 70%);
            pointer-events: none;
            z-index: 1;
        }

        .container-wrapper {
            position: relative;
            width: 100%;
            max-width: 420px;
            z-index: 10;
        }

        /* The card itself */
        .container {
            width: 100%;
            background: linear-gradient(160deg, #111118 0%, #0d0d14 50%, #0a0a10 100%);
            border: 1px solid var(--border);
            border-radius: 24px;
            overflow: hidden;
            box-shadow:
                0 0 0 1px rgba(201,168,76,0.05),
                0 40px 80px rgba(0,0,0,0.6),
                var(--shadow-gold);
            transform: translateY(30px);
            opacity: 0;
            animation: rise 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards 0.2s;
        }

        @keyframes rise {
            to { transform: translateY(0); opacity: 1; }
        }

        /* Gold line top accent */
        .container::before {
            content: '';
            display: block;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--gold), var(--gold-light), var(--gold), transparent);
        }

        /* ── HEADER ── */
        .header {
            padding: 28px 24px 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            text-align: center;
            gap: 10px;
        }

        /* Subtle grid pattern behind header */
        .header::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(201,168,76,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(201,168,76,0.04) 1px, transparent 1px);
            background-size: 30px 30px;
            mask-image: radial-gradient(ellipse 80% 60% at 50% 0%, black 40%, transparent 100%);
        }

        .logo-ring {
            position: relative;
            width: 76px;
            height: 76px;
            margin-bottom: 4px;
        }

        .logo-ring::before {
            content: '';
            position: absolute;
            inset: -3px;
            border-radius: 50%;
            background: conic-gradient(var(--gold), var(--gold-light), var(--gold), transparent 60%);
            animation: spinRing 4s linear infinite;
        }

        @keyframes spinRing {
            to { transform: rotate(360deg); }
        }

        .logo-ring::after {
            content: '';
            position: absolute;
            inset: -3px;
            border-radius: 50%;
            background: conic-gradient(transparent 0%, transparent 40%, var(--gold-light) 50%, transparent 60%);
            animation: spinRing 4s linear infinite reverse;
            opacity: 0.5;
        }

        .logo-inner {
            position: relative;
            z-index: 2;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: #111118;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 2px solid #1a1a24;
        }

        .logo {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
        }

        .merchant-name {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 18px;
            letter-spacing: 0.5px;
            color: #f0ede6;
            line-height: 1.2;
        }

        .verified-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: var(--emerald);
            background: rgba(0,200,150,0.1);
            border: 1px solid rgba(0,200,150,0.2);
            padding: 4px 12px;
            border-radius: 20px;
        }

        .verified-badge i { font-size: 10px; }

        /* Amount display */
        .amount-block {
            margin-top: 6px;
            background: linear-gradient(135deg, rgba(201,168,76,0.08), rgba(201,168,76,0.03));
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 16px 32px;
            width: 100%;
            position: relative;
            overflow: hidden;
        }

        .amount-block::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
        }

        .amount-label {
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: rgba(232,198,125,0.6);
            margin-bottom: 4px;
        }

        .amount-display {
            font-family: 'Space Mono', monospace;
            font-size: 32px;
            font-weight: 700;
            color: var(--gold-light);
            letter-spacing: -1px;
            text-shadow: 0 0 20px rgba(201,168,76,0.3);
        }

        .amount-display .currency {
            font-size: 18px;
            vertical-align: super;
            opacity: 0.7;
            margin-right: 2px;
        }

        /* ── TIMER ── */
        .timer-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 20px;
            background: rgba(255,59,92,0.06);
            border-top: 1px solid rgba(255,59,92,0.1);
            border-bottom: 1px solid rgba(255,59,92,0.1);
        }

        .timer-left {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            letter-spacing: 0.5px;
            color: rgba(255,59,92,0.7);
        }

        .timer-left i { font-size: 12px; }

        .timer-countdown {
            font-family: 'Space Mono', monospace;
            font-size: 15px;
            font-weight: 700;
            color: var(--crimson);
            letter-spacing: 1px;
            animation: timerFlicker 2s ease-in-out infinite;
        }

        @keyframes timerFlicker {
            0%, 90%, 100% { opacity: 1; }
            95% { opacity: 0.7; }
        }

        .timer-progress-wrap {
            position: relative;
            height: 2px;
            background: rgba(255,59,92,0.1);
        }

        .timer-progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--crimson), #ff6b81);
            width: 100%;
            transform-origin: left;
            animation: depleteTimer 300s linear forwards;
            transition: none;
        }

        @keyframes depleteTimer {
            to { transform: scaleX(0); }
        }

        /* ── QR SECTION ── */
        .qr-section {
            padding: 28px 24px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
        }

        .qr-frame {
            position: relative;
            padding: 14px;
            background: #fff;
            border-radius: 18px;
            box-shadow:
                0 0 0 1px rgba(201,168,76,0.2),
                0 20px 50px rgba(0,0,0,0.5),
                0 0 30px rgba(201,168,76,0.1);
            animation: qrFloat 4s ease-in-out infinite;
        }

        @keyframes qrFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        /* Corner brackets */
        .qr-frame::before,
        .qr-frame::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            border-color: var(--gold);
            border-style: solid;
        }

        .qr-frame::before {
            top: -2px; left: -2px;
            border-width: 3px 0 0 3px;
            border-radius: 4px 0 0 0;
        }

        .qr-frame::after {
            bottom: -2px; right: -2px;
            border-width: 0 3px 3px 0;
            border-radius: 0 0 4px 0;
        }

        .qr-corner-tr,
        .qr-corner-bl {
            position: absolute;
            width: 20px;
            height: 20px;
            border-color: var(--gold);
            border-style: solid;
        }

        .qr-corner-tr {
            top: -2px; right: -2px;
            border-width: 3px 3px 0 0;
            border-radius: 0 4px 0 0;
        }

        .qr-corner-bl {
            bottom: -2px; left: -2px;
            border-width: 0 0 3px 3px;
            border-radius: 0 0 0 4px;
        }

        /* Scan pulse animation */
        .scan-line {
            position: absolute;
            left: 14px; right: 14px;
            height: 2px;
            background: linear-gradient(90deg, transparent, rgba(201,168,76,0.8), transparent);
            top: 14px;
            animation: scanMove 2.5s ease-in-out infinite;
            border-radius: 2px;
        }

        @keyframes scanMove {
            0% { top: 14px; opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { top: calc(100% - 14px); opacity: 0; }
        }

        #qr-image {
            width: 210px;
            height: 210px;
            display: block;
            border-radius: 8px;
        }

        .scan-hint {
            font-size: 13px;
            color: rgba(232,226,214,0.5);
            text-align: center;
            letter-spacing: 0.3px;
        }

        /* ── PAYMENT METHODS SECTION ── */
        .pay-methods {
            padding: 0 20px 20px;
        }

        .section-label {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(201,168,76,0.5);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-label::before,
        .section-label::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(201,168,76,0.2));
        }

        .section-label::after {
            background: linear-gradient(90deg, rgba(201,168,76,0.2), transparent);
        }

        /* Action buttons area - mobile only */
        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .btn-download {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--gold), #b8922a);
            color: #0a0a10;
            border: none;
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.3px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: var(--t);
            position: relative;
            overflow: hidden;
        }

        .btn-download::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.2), transparent);
            opacity: 0;
            transition: var(--t);
        }

        .btn-download:hover { transform: translateY(-2px); box-shadow: 0 12px 30px rgba(201,168,76,0.3); }
        .btn-download:hover::before { opacity: 1; }
        .btn-download:active { transform: translateY(0); }
        .btn-download i { font-size: 14px; }

        /* UPI App buttons row */
        .upi-row {
            display: flex;
            gap: 8px;
        }

        .upi-btn {
            flex: 1;
            padding: 11px 8px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 12px;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            transition: var(--t);
            text-decoration: none;
            color: rgba(232,226,214,0.8);
            font-size: 11px;
            font-weight: 500;
        }

        .upi-btn:hover {
            background: rgba(201,168,76,0.08);
            border-color: rgba(201,168,76,0.25);
            transform: translateY(-2px);
        }

        .upi-btn img {
            width: 36px;
            height: 36px;
            object-fit: contain;
            border-radius: 8px;
        }

        /* ── STEPS BAR ── */
        .steps-bar {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0;
            padding: 14px 20px;
            background: rgba(255,255,255,0.02);
            border-top: 1px solid rgba(255,255,255,0.04);
            border-bottom: 1px solid rgba(255,255,255,0.04);
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            flex: 1;
        }

        .step-dot {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: rgba(201,168,76,0.12);
            border: 1.5px solid rgba(201,168,76,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold);
            font-size: 11px;
        }

        .step-dot.active {
            background: var(--gold-dim);
            border-color: var(--gold);
            box-shadow: 0 0 12px rgba(201,168,76,0.3);
        }

        .step-name {
            font-size: 9px;
            letter-spacing: 0.3px;
            color: rgba(201,168,76,0.5);
            text-align: center;
        }

        .step-name.active { color: rgba(201,168,76,0.9); }

        .step-line {
            flex: 0.8;
            height: 1px;
            background: rgba(201,168,76,0.15);
            margin-bottom: 14px;
        }

        /* ── FOOTER ── */
        .footer {
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(0,0,0,0.2);
        }

        .footer-left {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .footer-secure {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 600;
            color: var(--emerald);
            letter-spacing: 0.5px;
        }

        .footer-secure i { font-size: 10px; }

        .footer-contact {
            font-size: 10px;
            color: rgba(232,226,214,0.3);
            letter-spacing: 0.3px;
        }

        .footer-contact i { margin-right: 4px; }

        .footer-brand {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 2px;
        }

        .footer-brand-name {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 14px;
            color: rgba(201,168,76,0.5);
            letter-spacing: 1px;
        }

        .footer-brand-sub {
            font-size: 9px;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: rgba(201,168,76,0.25);
        }

        /* Bottom accent line */
        .bottom-line {
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
            opacity: 0.3;
        }

        /* ── DOWNLOAD OVERLAY ── */
        .download-progress {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.85);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            pointer-events: none;
            transition: var(--t);
            backdrop-filter: blur(8px);
        }

        .download-progress.active {
            opacity: 1;
            pointer-events: all;
        }

        .progress-box {
            background: linear-gradient(160deg, #111118, #0d0d14);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 32px 28px;
            text-align: center;
            box-shadow: 0 40px 80px rgba(0,0,0,0.5), var(--shadow-gold);
            transform: scale(0.92);
            transition: var(--t);
        }

        .download-progress.active .progress-box { transform: scale(1); }

        .spin-ring {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            border: 3px solid rgba(201,168,76,0.1);
            border-top-color: var(--gold);
            margin: 0 auto 16px;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        /* Responsive */
        @media (max-width: 480px) {
            .container { border-radius: 18px; }
            #qr-image { width: 190px; height: 190px; }
            .amount-display { font-size: 26px; }
        }

        @media (min-width: 768px) {
            .mobile-only { display: none; }
        }

        /* Utility */
        .no-select { -webkit-user-select: none; user-select: none; }
        .no-drag { -webkit-user-drag: none; user-drag: none; }
    </style>
</head>
<body class="no-select" oncontextmenu="return false;">
    <div id="particles-js"></div>

    <div class="container-wrapper">
        <div class="container no-drag">

            <!-- Gold top line added by ::before -->

            <!-- HEADER -->
            <div class="header">
                <div class="logo-ring">
                    <div class="logo-inner">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRSouM4icV33KEDtJakZiySZN3HH2LPfv3-BA&s" class="logo no-drag" alt="Merchant Logo">
                    </div>
                </div>

                <div class="merchant-name"><?php echo $unitId ?? 'MerchantStore' ?></div>

                <div class="verified-badge">
                    <i class="fas fa-shield-alt"></i>
                    Verified Merchant
                </div>

                <div class="amount-block">
                    <div class="amount-label">Total Amount Due</div>
                    <div class="amount-display">
                        <span class="currency">₹</span><?php echo $amount ?? '1,499.00' ?>
                    </div>
                </div>
            </div>

            <!-- TIMER -->
            <div class="timer-bar">
                <div class="timer-left">
                    <i class="fas fa-hourglass-half"></i>
                    Session expires in
                </div>
                <div class="timer-countdown" id="timeout">05:00</div>
            </div>
            <div class="timer-progress-wrap">
                <div class="timer-progress-fill" id="timerFill"></div>
            </div>

            <!-- QR SECTION -->
            <div class="qr-section">
                <div class="qr-frame">
                    <div class="qr-corner-tr"></div>
                    <div class="qr-corner-bl"></div>
                    <div class="scan-line"></div>
                    <img id="qr-image" src="<?php echo $qrCodeBase64 ?? 'https://api.qrserver.com/v1/create-qr-code/?size=210x210&data=upi://pay?pa=merchant@upi'; ?>" class="no-drag" alt="UPI QR Code">
                </div>
                <div class="scan-hint">
                    <i class="fas fa-qrcode" style="color:var(--gold);opacity:0.6;margin-right:6px;"></i>
                    Scan with any UPI app to complete payment
                </div>
            </div>

            <!-- STEPS -->
            <div class="steps-bar">
                <div class="step">
                    <div class="step-dot active"><i class="fas fa-qrcode"></i></div>
                    <div class="step-name active">Scan</div>
                </div>
                <div class="step-line"></div>
                <div class="step">
                    <div class="step-dot"><i class="fas fa-lock"></i></div>
                    <div class="step-name">Authenticate</div>
                </div>
                <div class="step-line"></div>
                <div class="step">
                    <div class="step-dot"><i class="fas fa-check"></i></div>
                    <div class="step-name">Complete</div>
                </div>
            </div>

            <!-- PAY METHODS (mobile-only) -->
            <div class="pay-methods mobile-only">
                <div style="height:16px;"></div>
                <div class="section-label">Pay via App</div>

                <div class="action-buttons">
                    <button class="btn-download" onclick="saveQR()">
                        <i class="fas fa-download"></i> Download QR Code
                    </button>

                    <div class="upi-row">
                        <?php if ($paytmintent != null): ?>
                        <button class="upi-btn" onclick="window.location.href='<?=$paytmintent?>';">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSUEjY90pS-UfgHJU4glc8Aiupp1xCn_jcvRQ&s" alt="Paytm">
                            Paytm
                        </button>
                        <?php endif; ?>

                        <button class="upi-btn" id="shareQrButton" onclick="shareImage();">
                            <img src="https://i.pinimg.com/originals/60/5a/bd/605abdb7af3405c6b20a426b1e128322.png" alt="Google Pay">
                            Google Pay
                        </button>
                    </div>

                    <?php if ($orders != null): ?>
                    <div class="upi-row">
                        <button class="upi-btn" onclick="window.location.href='<?=$orders?>';" style="flex:1;">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcROhknVR_0wMU1TEgiJRQ_db2ej3WADPYtF8nj9xZhTNbUD7aBYCNstoXYrE5kSMttYnbc&usqp=CAU" alt="UPI" style="width:52px;height:36px;border-radius:6px;">
                            Any UPI App
                        </button>
                    </div>
                    <?php endif; ?>
                </div>
                <div style="height:4px;"></div>
            </div>

            <!-- FOOTER -->
            <div class="footer">
                <div class="footer-left">
                    <div class="footer-secure">
                        <i class="fas fa-lock"></i>
                        256-bit SSL Encrypted
                    </div>
                    <div class="footer-contact">
                        <i class="fas fa-envelope"></i>support@noobvellen.in
                    </div>
                </div>
                <div class="footer-brand">
                    <div class="footer-brand-name">Pay.NoobVellen.in</div>
                    <div class="footer-brand-sub">Secured Payment</div>
                </div>
            </div>

            <div class="bottom-line"></div>

        </div><!-- /container -->
    </div>

    <!-- Download overlay -->
    <div class="download-progress" id="downloadOverlay">
        <div class="progress-box">
            <div class="spin-ring"></div>
            <div style="font-weight:700;font-size:15px;color:#f0ede6;margin-bottom:6px;">Preparing QR Code</div>
            <div style="font-size:12px;color:rgba(232,226,214,0.4);">Please wait a moment…</div>
        </div>
    </div>

    <script>
        // ── SAVE QR ──
        function saveQR() {
            const overlay = document.getElementById('downloadOverlay');
            overlay.classList.add('active');
            setTimeout(() => {
                const qrImage = document.getElementById('qr-image');
                const a = document.createElement('a');
                a.download = 'Pay0-QR-Code.png';
                a.href = qrImage.src;
                a.click();
                setTimeout(() => {
                    overlay.classList.remove('active');
                    a.remove();
                }, 600);
            }, 1200);
        }

        // ── TIMER ──
        (function() {
            let total = 300; // 5 minutes
            const el = document.getElementById('timeout');
            const fill = document.getElementById('timerFill');
            if (fill) fill.style.animationDuration = total + 's';

            const tick = setInterval(() => {
                total--;
                if (total <= 0) {
                    clearInterval(tick);
                    el.textContent = '00:00';
                    return;
                }
                const m = String(Math.floor(total / 60)).padStart(2, '0');
                const s = String(total % 60).padStart(2, '0');
                el.textContent = m + ':' + s;
            }, 1000);
        })();

        // ── PARTICLES ──
        particlesJS("particles-js", {
            particles: {
                number: { value: 55, density: { enable: true, value_area: 900 } },
                color: { value: "#c9a84c" },
                shape: { type: "circle" },
                opacity: { value: 0.25, random: true, anim: { enable: true, speed: 0.8, opacity_min: 0.05, sync: false } },
                size: { value: 2.5, random: true, anim: { enable: true, speed: 1.5, size_min: 0.3, sync: false } },
                line_linked: { enable: true, distance: 130, color: "#c9a84c", opacity: 0.1, width: 1 },
                move: { enable: true, speed: 1.2, direction: "none", random: true, straight: false, out_mode: "out", bounce: false }
            },
            interactivity: {
                detect_on: "canvas",
                events: {
                    onhover: { enable: true, mode: "grab" },
                    onclick: { enable: true, mode: "push" },
                    resize: true
                },
                modes: {
                    grab: { distance: 120, line_linked: { opacity: 0.5 } },
                    push: { particles_nb: 2 }
                }
            },
            retina_detect: true
        });
    </script>
</body>
</html>