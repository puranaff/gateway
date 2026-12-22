<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay.NoobVellen.in - Secure Payment Checkout</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>

    <style>
        :root {
            --saffron: #FF671F;
            --saffron-light: #FF8C42;
            --green: #046A38;
            --green-light: #138750;
            --white: #FFFFFF;
            --cream: #FFF8F0;
            --ashoka: #1B1464;
            --lotus: #FF4D6D;
            --gold: #FFD700;
            --orange-grad: linear-gradient(135deg, #FF671F, #FF8C42);
            --green-grad: linear-gradient(135deg, #046A38, #138750);
            --tricolor-grad: linear-gradient(180deg, #FF671F 0%, #FFFFFF 50%, #046A38 100%);
            --shadow-saffron: 0 10px 40px rgba(255, 103, 31, 0.2);
            --shadow-green: 0 10px 40px rgba(4, 106, 56, 0.2);
            --card-bg: #FFFFFF;
            --border-color: #E8E2D9;
            --text-primary: #1B1464;
            --text-secondary: #6B7280;
            --success: #059669;
            --warning: #F59E0B;
            --danger: #DC2626;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #FFF5EC 0%, #FFFFFF 30%, #F0F9F4 100%);
            color: var(--text-primary);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
            padding: 16px;
        }

        /* Background Patterns */
        body::before {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: 
                radial-gradient(circle at 30% 20%, rgba(255, 103, 31, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 70% 80%, rgba(4, 106, 56, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(27, 20, 100, 0.02) 0%, transparent 70%);
            animation: bgFloat 20s ease-in-out infinite;
            z-index: 0;
            pointer-events: none;
        }

        @keyframes bgFloat {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(1deg); }
            66% { transform: translate(-20px, 20px) rotate(-1deg); }
        }

        /* Mandala Pattern Background */
        .mandala-bg {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 600px;
            height: 600px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Ccircle cx='100' cy='100' r='90' fill='none' stroke='%23FF671F' stroke-width='0.5' opacity='0.05'/%3E%3Ccircle cx='100' cy='100' r='70' fill='none' stroke='%23046A38' stroke-width='0.5' opacity='0.05'/%3E%3Ccircle cx='100' cy='100' r='50' fill='none' stroke='%231B1464' stroke-width='0.5' opacity='0.05'/%3E%3Ccircle cx='100' cy='100' r='30' fill='none' stroke='%23FF671F' stroke-width='0.5' opacity='0.05'/%3E%3C/svg%3E") center/contain no-repeat;
            opacity: 0.5;
            pointer-events: none;
            z-index: 0;
            animation: mandalaRotate 30s linear infinite;
        }

        @keyframes mandalaRotate {
            to { transform: translate(-50%, -50%) rotate(360deg); }
        }

        .container-wrapper {
            position: relative;
            width: 100%;
            max-width: 440px;
            z-index: 10;
        }

        /* Main Card */
        .container {
            width: 100%;
            background: var(--card-bg);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 
                0 1px 3px rgba(0,0,0,0.05),
                0 20px 60px rgba(0,0,0,0.08),
                0 0 0 1px rgba(255, 103, 31, 0.08);
            transform: translateY(20px);
            opacity: 0;
            animation: cardRise 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }

        @keyframes cardRise {
            to { transform: translateY(0); opacity: 1; }
        }

        /* Tricolor Top Bar */
        .tricolor-bar {
            height: 3px;
            background: linear-gradient(90deg, #FF671F 33.33%, #FFFFFF 33.33%, #FFFFFF 66.66%, #046A38 66.66%);
            position: relative;
        }

        .tricolor-bar::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 24px;
            height: 24px;
            background: #1B1464;
            border-radius: 50%;
            border: 2px solid #FFFFFF;
            box-shadow: 0 0 0 2px rgba(27, 20, 100, 0.2);
        }

        /* Header */
        .header {
            padding: 24px 24px 20px;
            text-align: center;
            position: relative;
            background: linear-gradient(180deg, #FFFFFF 0%, #FFF8F0 100%);
        }

        .merchant-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--orange-grad);
            color: white;
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 16px;
            box-shadow: 0 4px 15px rgba(255, 103, 31, 0.2);
        }

        .merchant-badge i {
            font-size: 10px;
            animation: shieldPulse 2s ease-in-out infinite;
        }

        @keyframes shieldPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }

        .merchant-logo-wrap {
            width: 72px;
            height: 72px;
            margin: 0 auto 12px;
            border-radius: 20px;
            background: white;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #F0EDE6;
            position: relative;
            overflow: hidden;
        }

        .merchant-logo-wrap::before {
            content: '';
            position: absolute;
            inset: -2px;
            border-radius: 22px;
            background: linear-gradient(135deg, #FF671F, #046A38);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 0;
        }

        .merchant-logo {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            object-fit: cover;
            position: relative;
            z-index: 1;
        }

        .merchant-name {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 20px;
            color: var(--ashoka);
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .merchant-id {
            font-size: 12px;
            color: var(--text-secondary);
            font-weight: 500;
        }

        /* Amount Card */
        .amount-card {
            margin: 0 24px;
            padding: 20px;
            background: white;
            border: 2px solid #F0EDE6;
            border-radius: 16px;
            position: relative;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
            transition: all 0.3s ease;
        }

        .amount-card:hover {
            border-color: #FF671F;
            box-shadow: var(--shadow-saffron);
            transform: translateY(-2px);
        }

        .amount-label {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--text-secondary);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .amount-label::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, #F0EDE6, transparent);
        }

        .amount-value {
            font-family: 'Outfit', sans-serif;
            font-size: 42px;
            font-weight: 800;
            background: linear-gradient(135deg, #1B1464, #2D1B8E);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -1.5px;
            line-height: 1;
        }

        .amount-value .currency-symbol {
            font-size: 28px;
            font-weight: 700;
            -webkit-text-fill-color: #FF671F;
        }

        .amount-footer {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 8px;
            font-size: 11px;
            color: var(--success);
            font-weight: 600;
        }

        .amount-footer i {
            font-size: 10px;
        }

        /* Timer Section */
        .timer-section {
            margin: 12px 24px;
            padding: 14px 18px;
            background: #FFFBEB;
            border: 1px solid #FDE68A;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .timer-section::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 3px;
            background: var(--warning);
            border-radius: 0 2px 2px 0;
            animation: timerPulse 2s ease-in-out infinite;
        }

        @keyframes timerPulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        .timer-info {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #92400E;
        }

        .timer-info i {
            color: var(--warning);
            animation: hourglassSpin 2s ease-in-out infinite;
        }

        @keyframes hourglassSpin {
            0%, 100% { transform: rotate(0deg); }
            50% { transform: rotate(180deg); }
        }

        .timer-countdown {
            font-family: 'Inter', monospace;
            font-size: 18px;
            font-weight: 700;
            color: #DC2626;
            background: rgba(220, 38, 38, 0.08);
            padding: 4px 12px;
            border-radius: 8px;
            letter-spacing: 1px;
        }

        .timer-bar-wrap {
            margin: 0 24px;
            height: 3px;
            background: #F0EDE6;
            border-radius: 3px;
            overflow: hidden;
        }

        .timer-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #F59E0B, #DC2626);
            border-radius: 3px;
            width: 100%;
            animation: timerShrink 300s linear forwards;
            transform-origin: left;
        }

        @keyframes timerShrink {
            to { transform: scaleX(0); }
        }

        /* QR Section */
        .qr-section {
            padding: 24px;
            text-align: center;
            background: linear-gradient(180deg, #FFF8F0 0%, #FFFFFF 100%);
        }

        .qr-instruction {
            font-size: 13px;
            color: var(--text-secondary);
            margin-bottom: 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .qr-instruction i {
            color: #FF671F;
            font-size: 16px;
        }

        .qr-wrapper {
            position: relative;
            display: inline-block;
            padding: 16px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.06);
            border: 2px solid #F0EDE6;
            transition: all 0.3s ease;
        }

        .qr-wrapper:hover {
            border-color: #FF671F;
            box-shadow: var(--shadow-saffron);
            transform: translateY(-2px);
        }

        /* Corner Accents */
        .qr-accent {
            position: absolute;
            width: 24px;
            height: 24px;
            border-color: #FF671F;
            border-style: solid;
            z-index: 2;
        }

        .qr-accent.tl { top: -1px; left: -1px; border-width: 3px 0 0 3px; border-radius: 8px 0 0 0; }
        .qr-accent.tr { top: -1px; right: -1px; border-width: 3px 3px 0 0; border-radius: 0 8px 0 0; }
        .qr-accent.bl { bottom: -1px; left: -1px; border-width: 0 0 3px 3px; border-radius: 0 0 0 8px; }
        .qr-accent.br { bottom: -1px; right: -1px; border-width: 0 3px 3px 0; border-radius: 0 0 8px 0; }

        #qr-image {
            width: 200px;
            height: 200px;
            display: block;
            border-radius: 12px;
            position: relative;
            z-index: 1;
        }

        .scan-animation {
            position: absolute;
            left: 18px;
            right: 18px;
            height: 2px;
            background: linear-gradient(90deg, transparent, #FF671F, transparent);
            animation: scanQR 2s ease-in-out infinite;
            z-index: 2;
            top: 18px;
            border-radius: 1px;
            box-shadow: 0 0 10px rgba(255, 103, 31, 0.3);
        }

        @keyframes scanQR {
            0% { top: 18px; opacity: 0; }
            15% { opacity: 1; }
            85% { opacity: 1; }
            100% { top: calc(100% - 18px); opacity: 0; }
        }

        .qr-footer-text {
            margin-top: 16px;
            font-size: 12px;
            color: var(--text-secondary);
            font-weight: 500;
        }

        /* UPI Apps Section */
        .upi-apps-section {
            padding: 0 24px 20px;
        }

        .section-title {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--text-secondary);
            text-align: center;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title::before,
        .section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, #E8E2D9);
        }

        .section-title::after {
            background: linear-gradient(90deg, #E8E2D9, transparent);
        }

        .upi-apps-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }

        .upi-app-btn {
            background: white;
            border: 2px solid #F0EDE6;
            border-radius: 14px;
            padding: 12px 8px;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            transition: all 0.3s ease;
            text-decoration: none;
            color: var(--text-primary);
            font-size: 11px;
            font-weight: 600;
            position: relative;
            overflow: hidden;
        }

        .upi-app-btn:hover {
            border-color: #FF671F;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255, 103, 31, 0.15);
        }

        .upi-app-btn:active {
            transform: translateY(-1px);
        }

        .upi-app-btn img {
            width: 36px;
            height: 36px;
            object-fit: contain;
            border-radius: 8px;
        }

        .upi-app-btn .app-badge {
            position: absolute;
            top: 6px;
            right: 6px;
            width: 8px;
            height: 8px;
            background: #10B981;
            border-radius: 50%;
            box-shadow: 0 0 8px rgba(16, 185, 129, 0.4);
        }

        /* Action Buttons */
        .action-section {
            padding: 0 24px 24px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .btn-primary {
            width: 100%;
            padding: 16px;
            background: var(--orange-grad);
            color: white;
            border: none;
            border-radius: 14px;
            font-family: 'Poppins', sans-serif;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 103, 31, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 103, 31, 0.4);
        }

        .btn-primary:active::before {
            width: 300px;
            height: 300px;
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-secondary {
            width: 100%;
            padding: 14px;
            background: white;
            color: #FF671F;
            border: 2px solid #FF671F;
            border-radius: 14px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: #FFF5EC;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(255, 103, 31, 0.1);
        }

        /* Steps Indicator */
        .steps-container {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px 24px;
            background: #FFF8F0;
            gap: 0;
        }

        .step-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            flex: 1;
            position: relative;
        }

        .step-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
            transition: all 0.3s ease;
        }

        .step-circle.completed {
            background: var(--success);
            color: white;
            box-shadow: 0 4px 15px rgba(5, 150, 105, 0.3);
        }

        .step-circle.active {
            background: var(--orange-grad);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 103, 31, 0.3);
            animation: stepPulse 2s ease-in-out infinite;
        }

        @keyframes stepPulse {
            0%, 100% { box-shadow: 0 4px 15px rgba(255, 103, 31, 0.3); }
            50% { box-shadow: 0 4px 25px rgba(255, 103, 31, 0.5); }
        }

        .step-circle.pending {
            background: #F0EDE6;
            color: #9CA3AF;
        }

        .step-label {
            font-size: 10px;
            font-weight: 600;
            color: var(--text-secondary);
            text-align: center;
            letter-spacing: 0.3px;
        }

        .step-label.active {
            color: #FF671F;
            font-weight: 700;
        }

        .step-connector {
            flex: 0.5;
            height: 2px;
            background: #F0EDE6;
            margin-bottom: 20px;
            position: relative;
        }

        .step-connector.completed {
            background: var(--success);
        }

        /* Footer */
        .footer-section {
            padding: 16px 24px;
            background: linear-gradient(180deg, #FFFFFF 0%, #FFF8F0 100%);
            border-top: 1px solid #F0EDE6;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .footer-security {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .security-badge {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 600;
            color: var(--success);
        }

        .security-badge i {
            font-size: 12px;
        }

        .footer-info {
            font-size: 10px;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .footer-brand {
            text-align: right;
        }

        .brand-name {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 16px;
            background: linear-gradient(135deg, #FF671F, #046A38);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.3px;
        }

        .brand-tagline {
            font-size: 9px;
            font-weight: 600;
            color: var(--text-secondary);
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* Download Overlay */
        .download-overlay {
            position: fixed;
            inset: 0;
            background: rgba(27, 20, 100, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
            backdrop-filter: blur(8px);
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
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
            transform: scale(0.9);
            transition: transform 0.3s ease;
            max-width: 320px;
        }

        .download-overlay.active .overlay-card {
            transform: scale(1);
        }

        .overlay-spinner {
            width: 56px;
            height: 56px;
            border: 3px solid #F0EDE6;
            border-top-color: #FF671F;
            border-radius: 50%;
            margin: 0 auto 16px;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .overlay-title {
            font-weight: 700;
            font-size: 16px;
            color: var(--ashoka);
            margin-bottom: 6px;
        }

        .overlay-subtitle {
            font-size: 13px;
            color: var(--text-secondary);
        }

        /* Toast Notification */
        .toast-custom {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--ashoka);
            color: white;
            padding: 12px 24px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 13px;
            z-index: 9999;
            box-shadow: 0 10px 30px rgba(27, 20, 100, 0.3);
            animation: toastIn 0.3s ease, toastOut 0.3s ease 2s forwards;
        }

        @keyframes toastIn {
            from { transform: translate(-50%, -100%); opacity: 0; }
            to { transform: translate(-50%, 0); opacity: 1; }
        }

        @keyframes toastOut {
            from { transform: translate(-50%, 0); opacity: 1; }
            to { transform: translate(-50%, -100%); opacity: 0; }
        }

        /* Responsive */
        @media (max-width: 480px) {
            .container { border-radius: 16px; }
            .amount-value { font-size: 36px; }
            #qr-image { width: 180px; height: 180px; }
            .upi-apps-grid { grid-template-columns: repeat(3, 1fr); }
        }

        @media (min-width: 768px) {
            .mobile-only { display: none; }
        }

        .no-select { -webkit-user-select: none; user-select: none; }
        .no-drag { -webkit-user-drag: none; user-drag: none; }
    </style>
</head>
<body class="no-select" oncontextmenu="return false;">
    <div class="mandala-bg"></div>

    <div class="container-wrapper">
        <div class="container no-drag">

            <!-- Tricolor Bar -->
            <div class="tricolor-bar"></div>

            <!-- Header -->
            <div class="header">
                <div class="merchant-badge">
                    <i class="fas fa-shield-alt"></i>
                    RBI Registered Merchant
                </div>

                <div class="merchant-logo-wrap">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRSouM4icV33KEDtJakZiySZN3HH2LPfv3-BA&s" class="merchant-logo no-drag" alt="Merchant Logo">
                </div>

                <div class="merchant-name"><?php echo $unitId ?? 'MerchantStore' ?></div>
                <div class="merchant-id">MID: MP<?php echo rand(100000, 999999) ?></div>
            </div>

            <!-- Amount Card -->
            <div class="amount-card">
                <div class="amount-label">
                    <i class="fas fa-receipt" style="color: #FF671F; font-size: 12px;"></i>
                    Payable Amount
                </div>
                <div class="amount-value">
                    <span class="currency-symbol">₹</span><?php echo $amount ?? '1,499.00' ?>
                </div>
                <div class="amount-footer">
                    <i class="fas fa-check-circle"></i>
                    Inclusive of all taxes
                </div>
            </div>

            <!-- Timer -->
            <div class="timer-section" style="margin-top: 12px;">
                <div class="timer-info">
                    <i class="fas fa-hourglass-half"></i>
                    Session expires in
                </div>
                <div class="timer-countdown" id="timeout">05:00</div>
            </div>
            <div class="timer-bar-wrap">
                <div class="timer-bar-fill" id="timerFill"></div>
            </div>

            <!-- QR Section -->
            <div class="qr-section">
                <div class="qr-instruction">
                    <i class="fas fa-qrcode"></i>
                    Scan QR code with any UPI app
                </div>

                <div class="qr-wrapper">
                    <div class="qr-accent tl"></div>
                    <div class="qr-accent tr"></div>
                    <div class="qr-accent bl"></div>
                    <div class="qr-accent br"></div>
                    <div class="scan-animation"></div>
                    <img id="qr-image" src="<?php echo $qrCodeBase64 ?? 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=upi://pay?pa=merchant@upi'; ?>" class="no-drag" alt="UPI QR Code">
                </div>

                <div class="qr-footer-text">
                    <i class="fas fa-lock" style="color: #059669; font-size: 10px;"></i>
                    Payment secured by 256-bit encryption
                </div>
            </div>

            <!-- Steps -->
            <div class="steps-container">
                <div class="step-item">
                    <div class="step-circle active">
                        <i class="fas fa-qrcode"></i>
                    </div>
                    <div class="step-label active">Scan QR</div>
                </div>
                <div class="step-connector completed"></div>
                <div class="step-item">
                    <div class="step-circle pending">
                        <i class="fas fa-fingerprint"></i>
                    </div>
                    <div class="step-label">Authenticate</div>
                </div>
                <div class="step-connector"></div>
                <div class="step-item">
                    <div class="step-circle pending">
                        <i class="fas fa-check"></i>
                    </div>
                    <div class="step-label">Complete</div>
                </div>
            </div>

            <!-- UPI Apps Section -->
            <div class="upi-apps-section">
                <div class="section-title">Pay Directly via</div>
                <div class="upi-apps-grid">
                    <button class="upi-app-btn" onclick="window.location.href='<?=$paytmintent ?? '#'?>';">
                        <span class="app-badge"></span>
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSUEjY90pS-UfgHJU4glc8Aiupp1xCn_jcvRQ&s" alt="Paytm">
                        Paytm
                    </button>

                    <button class="upi-app-btn" id="gpayBtn">
                        <img src="https://i.pinimg.com/originals/60/5a/bd/605abdb7af3405c6b20a426b1e128322.png" alt="GPay">
                        Google Pay
                    </button>

                    <button class="upi-app-btn" onclick="window.location.href='<?=$orders ?? '#'?>';">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQTzGqJPk_2a4kCB8v0RrYpmPYpLrC7GHr5dg&s" alt="PhonePe">
                        PhonePe
                    </button>

                    <button class="upi-app-btn" onclick="window.location.href='<?=$orders ?? '#'?>';">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/e1/UPI-Logo-vector.svg/1200px-UPI-Logo-vector.svg.png" alt="UPI">
                        BHIM
                    </button>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-section mobile-only">
                <button class="btn-primary" onclick="saveQR()">
                    <i class="fas fa-download"></i>
                    Download QR Code