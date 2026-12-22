<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay.NoobVellen.in - Complete Your Payment!</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Fredoka+One&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        :root {
            --duo-green: #58CC02;
            --duo-green-dark: #46A302;
            --duo-green-light: #89E219;
            --duo-blue: #1CB0F6;
            --duo-blue-dark: #1899D6;
            --duo-purple: #CE82FF;
            --duo-pink: #FF4B4B;
            --duo-orange: #FF9600;
            --duo-yellow: #FFC800;
            --duo-white: #FFFFFF;
            --duo-bg: #F7F7F7;
            --duo-text: #4B4B4B;
            --duo-dark: #3C3C3C;
            --duo-border: #E5E5E5;
            --duo-shadow: 0 4px 0 #46A302;
            --duo-shadow-blue: 0 4px 0 #1899D6;
            --duo-bounce: cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        * {
            margin: 0; padding: 0; box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: var(--duo-bg);
            color: var(--duo-text);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            position: relative;
            overflow-x: hidden;
            padding: 0;
        }

        /* Background Pattern */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(88, 204, 2, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(28, 176, 246, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 50% 80%, rgba(206, 130, 255, 0.05) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        /* Floating Duolingo Characters */
        .floating-char {
            position: fixed;
            font-size: 40px;
            pointer-events: none;
            z-index: 1;
            animation: floatAround 15s ease-in-out infinite;
            opacity: 0.15;
        }

        .floating-char.owl { top: 10%; left: 5%; animation-delay: 0s; }
        .floating-char.star { top: 20%; right: 8%; animation-delay: -5s; font-size: 30px; }
        .floating-char.gem { bottom: 15%; left: 10%; animation-delay: -10s; font-size: 35px; }
        .floating-char.fire { bottom: 25%; right: 5%; animation-delay: -3s; }

        @keyframes floatAround {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(30px, -40px) rotate(5deg); }
            50% { transform: translate(-20px, -20px) rotate(-5deg); }
            75% { transform: translate(-30px, -50px) rotate(3deg); }
        }

        .container-wrapper {
            position: relative;
            width: 100%;
            max-width: 420px;
            z-index: 10;
            padding: 0;
        }

        /* Main Container */
        .container {
            width: 100%;
            background: var(--duo-white);
            border-radius: 0 0 24px 24px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            animation: slideUp 0.6s var(--duo-bounce) forwards;
        }

        @keyframes slideUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        /* Top Status Bar */
        .status-bar {
            background: var(--duo-green);
            color: white;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-weight: 800;
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        .status-bar .streak {
            display: flex;
            align-items: center;
            gap: 6px;
            background: rgba(255,255,255,0.2);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
        }

        .status-bar .streak i {
            color: var(--duo-yellow);
            animation: fireGlow 1s ease-in-out infinite;
        }

        @keyframes fireGlow {
            0%, 100% { transform: scale(1); filter: drop-shadow(0 0 2px #FFC800); }
            50% { transform: scale(1.2); filter: drop-shadow(0 0 6px #FFC800); }
        }

        /* Header Section */
        .header {
            background: linear-gradient(180deg, var(--duo-green) 0%, var(--duo-green-dark) 100%);
            padding: 20px 24px 32px;
            text-align: center;
            position: relative;
            color: white;
            clip-path: ellipse(120% 100% at 50% 0%);
        }

        .header-char {
            font-size: 60px;
            animation: bounceChar 2s ease-in-out infinite;
            display: inline-block;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.2));
        }

        @keyframes bounceChar {
            0%, 100% { transform: translateY(0); }
            30% { transform: translateY(-15px); }
            50% { transform: translateY(0); }
            70% { transform: translateY(-8px); }
        }

        .header-title {
            font-family: 'Fredoka One', cursive;
            font-size: 26px;
            font-weight: 900;
            margin: 8px 0 4px;
            letter-spacing: -0.5px;
            text-shadow: 2px 2px 0 rgba(0,0,0,0.1);
        }

        .header-subtitle {
            font-size: 14px;
            font-weight: 700;
            opacity: 0.9;
            letter-spacing: 0.5px;
        }

        /* Amount Bubble */
        .amount-bubble {
            margin: -20px 24px 0;
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            position: relative;
            z-index: 2;
            border: 3px solid var(--duo-border);
            text-align: center;
            transition: all 0.3s ease;
        }

        .amount-bubble:hover {
            border-color: var(--duo-green);
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(88, 204, 2, 0.15);
        }

        .amount-emoji {
            font-size: 32px;
            margin-bottom: 8px;
            animation: wiggleEmoji 3s ease-in-out infinite;
        }

        @keyframes wiggleEmoji {
            0%, 100% { transform: rotate(0); }
            25% { transform: rotate(-10deg); }
            75% { transform: rotate(10deg); }
        }

        .amount-label {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #AFAFAF;
            margin-bottom: 6px;
        }

        .amount-value {
            font-family: 'Fredoka One', cursive;
            font-size: 40px;
            font-weight: 900;
            color: var(--duo-dark);
            letter-spacing: -1px;
            line-height: 1;
        }

        .amount-value .currency {
            font-size: 26px;
            color: var(--duo-green);
            vertical-align: super;
        }

        .amount-inr {
            font-size: 13px;
            color: #AFAFAF;
            margin-top: 4px;
            font-weight: 700;
        }

        /* Timer Challenge Bar */
        .challenge-bar {
            margin: 16px 24px;
            background: linear-gradient(135deg, #FFF5F5, #FFEBEB);
            border: 2px solid #FFD4D4;
            border-radius: 16px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            overflow: hidden;
        }

        .challenge-bar::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 5px;
            background: var(--duo-pink);
            border-radius: 0 3px 3px 0;
            animation: challengePulse 1.5s ease-in-out infinite;
        }

        @keyframes challengePulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }

        .challenge-icon {
            font-size: 28px;
            animation: clockTick 1s ease-in-out infinite;
        }

        @keyframes clockTick {
            0%, 100% { transform: rotate(0); }
            25% { transform: rotate(-5deg); }
            75% { transform: rotate(5deg); }
        }

        .challenge-text {
            flex: 1;
        }

        .challenge-title {
            font-weight: 800;
            font-size: 13px;
            color: var(--duo-dark);
        }

        .challenge-subtitle {
            font-size: 11px;
            color: #999;
            font-weight: 600;
        }

        .timer-badge {
            background: var(--duo-pink);
            color: white;
            padding: 8px 14px;
            border-radius: 12px;
            font-family: 'Fredoka One', cursive;
            font-size: 18px;
            font-weight: 900;
            letter-spacing: 1px;
            box-shadow: 0 3px 0 #D63031;
            animation: badgeShake 2s ease-in-out infinite;
        }

        @keyframes badgeShake {
            0%, 100% { transform: rotate(0); }
            10% { transform: rotate(-3deg); }
            20% { transform: rotate(3deg); }
            30% { transform: rotate(-3deg); }
            40% { transform: rotate(0); }
        }

        /* Progress Bar */
        .progress-section {
            margin: 0 24px 16px;
        }

        .progress-bar-wrap {
            height: 14px;
            background: #E8E8E8;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
            border: 2px solid #E0E0E0;
        }

        .progress-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--duo-green), var(--duo-green-light));
            border-radius: 10px;
            width: 100%;
            animation: depleteProgress 300s linear forwards;
            position: relative;
            transition: none;
        }

        .progress-bar-fill::after {
            content: '';
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 20px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4));
        }

        @keyframes depleteProgress {
            to { width: 0%; }
        }

        .progress-labels {
            display: flex;
            justify-content: space-between;
            margin-top: 6px;
            font-size: 10px;
            font-weight: 800;
            color: #AFAFAF;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* QR Section */
        .qr-section {
            padding: 20px 24px;
            text-align: center;
            background: linear-gradient(180deg, #FAFFFA 0%, white 100%);
        }

        .qr-title {
            font-family: 'Fredoka One', cursive;
            font-size: 20px;
            color: var(--duo-dark);
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .qr-title i {
            color: var(--duo-green);
            font-size: 24px;
        }

        .qr-subtitle {
            font-size: 13px;
            color: #AFAFAF;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .qr-frame {
            display: inline-block;
            background: white;
            padding: 16px;
            border-radius: 24px;
            border: 4px solid var(--duo-border);
            box-shadow: var(--duo-shadow);
            position: relative;
            transition: all 0.3s var(--duo-bounce);
            animation: qrFloat 3s ease-in-out infinite;
        }

        .qr-frame:hover {
            border-color: var(--duo-green);
            box-shadow: 0 8px 0 var(--duo-green-dark);
            transform: translateY(-4px) scale(1.02);
        }

        @keyframes qrFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        .qr-frame::before {
            content: '🔍';
            position: absolute;
            top: -20px;
            right: -15px;
            font-size: 30px;
            animation: scanBounce 2s ease-in-out infinite;
            z-index: 3;
        }

        @keyframes scanBounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        #qr-image {
            width: 190px;
            height: 190px;
            display: block;
            border-radius: 12px;
        }

        .scan-line-anim {
            position: absolute;
            left: 18px;
            right: 18px;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--duo-green), transparent);
            border-radius: 2px;
            animation: scanDown 2.5s ease-in-out infinite;
            top: 18px;
            box-shadow: 0 0 15px rgba(88, 204, 2, 0.5);
        }

        @keyframes scanDown {
            0% { top: 18px; opacity: 0; }
            15% { opacity: 1; }
            85% { opacity: 1; }
            100% { top: calc(100% - 18px); opacity: 0; }
        }

        /* XP Reward */
        .xp-reward {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 16px;
            background: linear-gradient(135deg, var(--duo-yellow), #FFE066);
            color: #7C5E00;
            padding: 10px 20px;
            border-radius: 20px;
            font-weight: 800;
            font-size: 13px;
            box-shadow: 0 3px 0 #E6B800;
            animation: xpPop 2s var(--duo-bounce) infinite;
        }

        @keyframes xpPop {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .xp-reward i {
            font-size: 16px;
            color: #FFD700;
            filter: drop-shadow(0 1px 2px rgba(0,0,0,0.2));
        }

        /* UPI Apps */
        .upi-section {
            padding: 0 24px 20px;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
        }

        .section-header .line {
            flex: 1;
            height: 3px;
            background: #E8E8E8;
            border-radius: 2px;
        }

        .section-header .label {
            font-weight: 800;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #AFAFAF;
        }

        .upi-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        .upi-btn {
            background: white;
            border: 3px solid var(--duo-border);
            border-radius: 16px;
            padding: 14px 8px;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            transition: all 0.3s var(--duo-bounce);
            text-decoration: none;
            color: var(--duo-text);
            font-weight: 700;
            font-size: 12px;
            box-shadow: 0 3px 0 #E0E0E0;
            position: relative;
        }

        .upi-btn:hover {
            border-color: var(--duo-blue);
            transform: translateY(-3px);
            box-shadow: 0 6px 0 var(--duo-blue-dark);
        }

        .upi-btn:active {
            transform: translateY(0);
            box-shadow: 0 1px 0 #E0E0E0;
        }

        .upi-btn .app-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            object-fit: contain;
        }

        .upi-btn .check-badge {
            position: absolute;
            top: 6px;
            right: 6px;
            width: 22px;
            height: 22px;
            background: var(--duo-green);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 10px;
            box-shadow: 0 2px 0 var(--duo-green-dark);
        }

        /* Action Buttons */
        .action-section {
            padding: 0 24px 24px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .btn-duo {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 16px;
            font-family: 'Nunito', sans-serif;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s var(--duo-bounce);
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
            overflow: hidden;
        }

        .btn-primary-duo {
            background: var(--duo-green);
            color: white;
            box-shadow: var(--duo-shadow);
        }

        .btn-primary-duo:hover {
            background: var(--duo-green-dark);
            transform: translateY(-3px);
            box-shadow: 0 8px 0 var(--duo-green-dark);
        }

        .btn-primary-duo:active {
            transform: translateY(0);
            box-shadow: 0 2px 0 var(--duo-green-dark);
        }

        .btn-secondary-duo {
            background: white;
            color: var(--duo-blue);
            border: 3px solid var(--duo-blue);
            box-shadow: 0 3px 0 var(--duo-blue-dark);
        }

        .btn-secondary-duo:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 0 var(--duo-blue-dark);
        }

        .btn-secondary-duo:active {
            transform: translateY(0);
            box-shadow: 0 1px 0 var(--duo-blue-dark);
        }

        /* Achievement Popup */
        .achievement-toast {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: white;
            border: 3px solid var(--duo-yellow);
            border-radius: 20px;
            padding: 14px 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            font-size: 14px;
            color: var(--duo-dark);
            animation: achieveIn 0.5s var(--duo-bounce), achieveOut 0.4s ease 2s forwards;
        }

        @keyframes achieveIn {
            from { transform: translate(-50%, -120%); opacity: 0; }
            to { transform: translate(-50%, 0); opacity: 1; }
        }

        @keyframes achieveOut {
            from { transform: translate(-50%, 0); opacity: 1; }
            to { transform: translate(-50%, -120%); opacity: 0; }
        }

        .achievement-toast .trophy {
            font-size: 30px;
            animation: trophyBounce 0.6s var(--duo-bounce) infinite alternate;
        }

        @keyframes trophyBounce {
            from { transform: scale(1); }
            to { transform: scale(1.2); }
        }

        /* Download Overlay */
        .download-overlay {
            position: fixed;
            inset: 0;
            background: rgba(60, 60, 60, 0.95);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .download-overlay.active {
            opacity: 1;
            pointer-events: all;
        }

        .overlay-card {
            background: white;
            border-radius: 24px;
            padding: 32px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            transform: scale(0.8);
            transition: transform 0.4s var(--duo-bounce);
        }

        .download-overlay.active .overlay-card {
            transform: scale(1);
        }

        .overlay-mascot {
            font-size: 70px;
            animation: mascotDance 1s ease-in-out infinite;
        }

        @keyframes mascotDance {
            0%, 100% { transform: rotate(0) scale(1); }
            25% { transform: rotate(-5deg) scale(1.1); }
            75% { transform: rotate(5deg) scale(1.1); }
        }

        .overlay-spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #E8E8E8;
            border-top-color: var(--duo-green);
            border-radius: 50%;
            margin: 16px auto;
            animation: spin 0.7s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .overlay-text {
            font-family: 'Fredoka One', cursive;
            font-size: 20px;
            color: var(--duo-dark);
        }

        /* Footer */
        .footer-bar {
            padding: 16px 24px;
            background: #FAFAFA;
            border-top: 2px solid var(--duo-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .footer-lock {
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 800;
            font-size: 11px;
            color: var(--duo-green);
        }

        .footer-brand {
            font-family: 'Fredoka One', cursive;
            font-size: 16px;
            color: var(--duo-dark);
            letter-spacing: -0.3px;
        }

        .footer-brand span {
            color: var(--duo-green);
        }

        /* Confetti */
        .confetti-piece {
            position: fixed;
            width: 10px;
            height: 10px;
            border-radius: 3px;
            animation: confettiFall 3s ease-in forwards;
            z-index: 999;
            pointer-events: none;
        }

        @keyframes confettiFall {
            0% { transform: translateY(-100vh) rotate(0deg); opacity: 1; }
            100% { transform: translateY(100vh) rotate(720deg); opacity: 0; }
        }

        /* Responsive */
        @media (max-width: 480px) {
            .header-title { font-size: 22px; }
            .amount-value { font-size: 34px; }
            #qr-image { width: 170px; height: 170px; }
            .upi-grid { grid-template-columns: repeat(3, 1fr); }
        }
    </style>
</head>
<body>
    <!-- Floating Characters -->
    <div class="floating-char owl">🦉</div>
    <div class="floating-char star">⭐</div>
    <div class="floating-char gem">💎</div>
    <div class="floating-char fire">🔥</div>

    <div class="container-wrapper">
        <!-- Status Bar -->
        <div class="status-bar">
            <span>🔒 Secure Checkout</span>
            <div class="streak">
                <i class="fas fa-fire"></i>
                Trusted Merchant
            </div>
        </div>

        <div class="container">
            <!-- Header -->
            <div class="header">
                <div class="header-char">🛡️</div>
                <div class="header-title">Almost There!</div>
                <div class="header-subtitle">Complete your payment to unlock rewards ✨</div>
            </div>

            <!-- Amount Bubble -->
            <div class="amount-bubble">
                <div class="amount-emoji">💳</div>
                <div class="amount-label">Total Amount</div>
                <div class="amount-value">
                    <span class="currency">₹</span><?php echo $amount ?? '1,499.00' ?>
                </div>
                <div class="amount-inr">Indian Rupees • All taxes included</div>
            </div>

            <!-- Challenge Timer -->
            <div class="challenge-bar">
                <div class="challenge-icon">⏰</div>
                <div class="challenge-text">
                    <div class="challenge-title">Quick Challenge!</div>
                    <div class="challenge-subtitle">Complete payment before time runs out</div>
                </div>
                <div class="timer-badge" id="timeout">05:00</div>
            </div>

            <!-- Progress Bar -->
            <div class="progress-section">
                <div class="progress-bar-wrap">
                    <div class="progress-bar-fill" id="timerFill"></div>
                </div>
                <div class="progress-labels">
                    <span>Start</span>
                    <span>Hurry! 🏃</span>
                    <span>Expires</span>
                </div>
            </div>

            <!-- QR Section -->
            <div class="qr-section">
                <div class="qr-title">
                    <i class="fas fa-qrcode"></i>
                    Scan to Pay
                </div>
                <div class="qr-subtitle">Open any UPI app on your phone</div>

                <div class="qr-frame">
                    <div class="scan-line-anim"></div>
                    <img id="qr-image" src="<?php echo $qrCodeBase64 ?? 'https://api.qrserver.com/v1/create-qr-code/?size=190x190&data=upi://pay?pa=merchant@upi'; ?>" alt="UPI QR Code">
                </div>

                <div class="xp-reward">
                    <i class="fas fa-star"></i>
                    +10 XP for fast payment!
                </div>
            </div>

            <!-- UPI Apps Grid -->
            <div class="upi-section">
                <div class="section-header">
                    <div class="line"></div>
                    <div class="label">Or Pay With</div>
                    <div class="line"></div>
                </div>

                <div class="upi-grid">
                    <button class="upi-btn" onclick="window.location.href='<?=$paytmintent ?? '#'?>';">
                        <span class="check-badge"><i class="fas fa-check"></i></span>
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSUEjY90pS-UfgHJU4glc8Aiupp1xCn_jcvRQ&s" class="app-icon" alt="Paytm">
                        Paytm
                    </button>

                    <button class="upi-btn" id="gpayBtn" onclick="window.location.href='<?=$gpayintent ?? '#'?>';">
                        <img src="https://i.pinimg.com/originals/60/5a/bd/605abdb7af3405c6b20a426b1e128322.png" class="app-icon" alt="GPay">
                        GPay
                    </button>

                    <button class="upi-btn" onclick="window.location.href='<?=$phonepeintent ?? '#'?>';">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQTzGqJPk_2a4kCB8v0RrYpmPYpLrC7GHr5dg&s" class="app-icon" alt="PhonePe">
                        PhonePe
                    </button>

                    <button class="upi-btn" onclick="window.location.href='<?=$orders ?? '#'?>';">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/e1/UPI-Logo-vector.svg/1200px-UPI-Logo-vector.svg.png" class="app-icon" alt="BHIM">
                        BHIM
                    </button>

                    <button class="upi-btn" onclick="window.location.href='<?=$orders ?? '#'?>';">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcROhknVR_0wMU1TEgiJRQ_db2ej3WADPYtF8nj9xZhTNbUD7aBYCNstoXYrE5kSMttYnbc&usqp=CAU" class="app-icon" alt="UPI">
                        Any UPI
                    </button>

                    <button class="upi-btn" id="shareBtn">
                        <img src="https://cdn-icons-png.flaticon.com/512/1828/1828945.png" class="app-icon" alt="Share">
                        Share
                    </button>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-section">
                <button class="btn-duo btn-primary-duo" onclick="saveQR()">
                    <i class="fas fa-download"></i>
                    Download QR Code
                </button>
                <button class="btn-duo btn-secondary-duo" onclick="shareImage()">
                    <i class="fas fa-share-alt"></i>
                    Share Payment Link
                </button>
            </div>

            <!-- Footer -->
            <div class="footer-bar">
                <div class="footer-lock">
                    <i class="fas fa-lock"></i>
                    256-bit SSL
                </div>
                <div class="footer-brand">
                    UPI<span>Gateway</span>.dev
                </div>
            </div>
        </div>
    </div>

    <!-- Download Overlay -->
    <div class="download-overlay" id="downloadOverlay">
        <div class="overlay-card">
            <div class="overlay-mascot">🦉</div>
            <div class="overlay-text">Preparing your QR...</div>
            <div class="overlay-spinner"></div>
            <div style="color:#AFAFAF;font-weight:700;margin-top:8px;">Almost done! ✨</div>
        </div>
    </div>

    <script>
        // ── Save QR ──
        function saveQR() {
            const overlay = document.getElementById('downloadOverlay');
            overlay.classList.add('active');
            
            // Confetti burst
            spawnConfetti();
            
            setTimeout(() => {
                const qrImage = document.getElementById('qr-image');
                const a = document.createElement('a');
                a.download = 'UPI-Payment-QR.png';
                a.href = qrImage.src;
                a.click();
                
                setTimeout(() => {
                    overlay.classList.remove('active');
                    a.remove();
                    showAchievement('🎉', 'QR Saved! +5 XP');
                }, 800);
            }, 1500);
        }

        // ── Share Image ──
        function shareImage() {
            if (navigator.share) {
                navigator.share({
                    title: 'Complete Payment',
                    text: 'Scan this QR to complete your payment',
                    url: window.location.href
                }).then(() => {
                    showAchievement('🚀', 'Shared! +3 XP');
                });
            } else {
                showAchievement('📋', 'Link copied!');
                navigator.clipboard.writeText(window.location.href);
            }
        }

        // ── Achievement Toast ──
        function showAchievement(emoji, text) {
            const toast = document.createElement('div');
            toast.className = 'achievement-toast';
            toast.innerHTML = `<span class="trophy">${emoji}</span> ${text}`;
            document.body.appendChild(toast);
            
            setTimeout(() => toast.remove(), 2500);
        }

        // ── Confetti ──
        function spawnConfetti() {
            const colors = ['#58CC02', '#1CB0F6', '#CE82FF', '#FFC800', '#FF4B4B', '#FF9600'];
            for (let i = 0; i < 50; i++) {
                const confetti = document.createElement('div');
                confetti.className = 'conf