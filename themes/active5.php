<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay.NoobVellen.in // Neural Payment Interface</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&family=Orbitron:wght@400;500;600;700;800;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        :root {
            --metal-dark: #0a0a0f;
            --metal-mid: #1a1a24;
            --metal-light: #2a2a36;
            --neon-cyan: #00f0ff;
            --neon-blue: #0066ff;
            --neon-purple: #b44dff;
            --neon-pink: #ff2d95;
            --neon-green: #00ff88;
            --neon-orange: #ff6b2b;
            --circuit: rgba(0, 240, 255, 0.15);
            --hud-text: #c0d0e0;
            --scanline: rgba(0, 240, 255, 0.06);
            --glow-cyan: 0 0 20px rgba(0, 240, 255, 0.4), 0 0 60px rgba(0, 240, 255, 0.1);
            --glow-purple: 0 0 20px rgba(180, 77, 255, 0.4), 0 0 60px rgba(180, 77, 255, 0.1);
            --glow-green: 0 0 20px rgba(0, 255, 136, 0.4), 0 0 60px rgba(0, 255, 136, 0.1);
        }

        * {
            margin: 0; padding: 0; box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }

        body {
            font-family: 'Rajdhani', sans-serif;
            background: var(--metal-dark);
            color: var(--hud-text);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow-x: hidden;
            position: relative;
            padding: 16px;
        }

        /* Grid Background */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: 
                linear-gradient(rgba(0, 240, 255, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 240, 255, 0.04) 1px, transparent 1px);
            background-size: 40px 40px;
            z-index: 0;
            animation: gridPulse 4s ease-in-out infinite;
        }

        @keyframes gridPulse {
            0%, 100% { opacity: 0.6; }
            50% { opacity: 1; }
        }

        /* Scanlines */
        body::after {
            content: '';
            position: fixed;
            inset: 0;
            background: repeating-linear-gradient(
                0deg,
                transparent,
                transparent 2px,
                var(--scanline) 2px,
                var(--scanline) 4px
            );
            pointer-events: none;
            z-index: 1;
            opacity: 0.3;
        }

        .container-wrapper {
            position: relative;
            width: 100%;
            max-width: 440px;
            z-index: 10;
        }

        /* Main Container */
        .container {
            width: 100%;
            background: linear-gradient(180deg, var(--metal-mid) 0%, var(--metal-dark) 100%);
            border: 1px solid var(--circuit);
            position: relative;
            overflow: hidden;
            clip-path: polygon(
                0 12px, 12px 0, calc(100% - 12px) 0, 100% 12px,
                100% calc(100% - 12px), calc(100% - 12px) 100%,
                12px 100%, 0 calc(100% - 12px)
            );
            animation: containerPower 0.8s ease-out forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        @keyframes containerPower {
            to { opacity: 1; transform: translateY(0); }
        }

        /* Corner accents */
        .container::before {
            content: '';
            position: absolute;
            top: 6px; left: 6px; right: 6px; bottom: 6px;
            border: 1px solid rgba(0, 240, 255, 0.1);
            clip-path: polygon(
                0 8px, 8px 0, calc(100% - 8px) 0, 100% 8px,
                100% calc(100% - 8px), calc(100% - 8px) 100%,
                8px 100%, 0 calc(100% - 8px)
            );
            pointer-events: none;
        }

        /* Status Header */
        .status-header {
            background: rgba(0, 0, 0, 0.6);
            border-bottom: 1px solid var(--circuit);
            padding: 10px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-family: 'Share Tech Mono', monospace;
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--neon-cyan);
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background: var(--neon-green);
            border-radius: 50%;
            box-shadow: 0 0 10px var(--neon-green), 0 0 20px rgba(0, 255, 136, 0.4);
            animation: statusBlink 2s ease-in-out infinite;
        }

        @keyframes statusBlink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }

        .status-left, .status-right {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Header */
        .header {
            padding: 24px 24px 20px;
            text-align: center;
            position: relative;
            background: linear-gradient(180deg, rgba(0, 102, 255, 0.05) 0%, transparent 100%);
        }

        .bot-icon-wrap {
            position: relative;
            width: 80px;
            height: 80px;
            margin: 0 auto 16px;
        }

        .bot-icon-ring {
            position: absolute;
            inset: -4px;
            border-radius: 50%;
            border: 2px solid transparent;
            border-top-color: var(--neon-cyan);
            border-right-color: var(--neon-purple);
            animation: ringSpin 3s linear infinite;
        }

        @keyframes ringSpin {
            to { transform: rotate(360deg); }
        }

        .bot-icon-inner {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: var(--metal-light);
            border: 1px solid var(--circuit);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            position: relative;
            z-index: 1;
            box-shadow: var(--glow-cyan);
        }

        .bot-icon-inner .eye {
            animation: botBlink 3s ease-in-out infinite;
        }

        @keyframes botBlink {
            0%, 48%, 52%, 100% { transform: scaleY(1); }
            50% { transform: scaleY(0.1); }
        }

        .merchant-name {
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            font-size: 16px;
            letter-spacing: 3px;
            color: #fff;
            text-transform: uppercase;
            text-shadow: 0 0 20px rgba(0, 240, 255, 0.3);
        }

        .merchant-id-tag {
            font-family: 'Share Tech Mono', monospace;
            font-size: 10px;
            letter-spacing: 2px;
            color: var(--neon-cyan);
            opacity: 0.6;
            margin-top: 4px;
        }

        /* Amount Module */
        .amount-module {
            margin: 0 24px;
            background: rgba(0, 0, 0, 0.5);
            border: 1px solid var(--circuit);
            padding: 20px;
            position: relative;
            clip-path: polygon(0 0, calc(100% - 20px) 0, 100% 20px, 100% 100%, 20px 100%, 0 calc(100% - 20px));
        }

        .amount-module::before {
            content: '';
            position: absolute;
            inset: 1px;
            border: 1px solid rgba(0, 240, 255, 0.05);
            clip-path: polygon(0 0, calc(100% - 18px) 0, 100% 18px, 100% 100%, 18px 100%, 0 calc(100% - 18px));
            pointer-events: none;
        }

        .amount-label-hud {
            font-family: 'Share Tech Mono', monospace;
            font-size: 9px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: rgba(0, 240, 255, 0.5);
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
        }

        .amount-label-hud::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, var(--circuit), transparent);
        }

        .amount-display-robot {
            font-family: 'Orbitron', sans-serif;
            font-size: 44px;
            font-weight: 900;
            letter-spacing: -2px;
            background: linear-gradient(180deg, #ffffff 0%, var(--neon-cyan) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            filter: drop-shadow(0 0 20px rgba(0, 240, 255, 0.3));
            line-height: 1;
        }

        .amount-display-robot .symbol {
            font-size: 28px;
            -webkit-text-fill-color: var(--neon-purple);
        }

        .amount-sub-hud {
            font-family: 'Share Tech Mono', monospace;
            font-size: 10px;
            letter-spacing: 1px;
            color: rgba(0, 255, 136, 0.6);
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .amount-sub-hud .dot {
            width: 4px;
            height: 4px;
            background: var(--neon-green);
            border-radius: 50%;
            box-shadow: 0 0 8px var(--neon-green);
        }

        /* Timer Threat Level */
        .threat-level {
            margin: 12px 24px;
            background: rgba(255, 43, 43, 0.05);
            border: 1px solid rgba(255, 43, 43, 0.2);
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            overflow: hidden;
        }

        .threat-level::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 3px;
            background: var(--neon-pink);
            box-shadow: 0 0 15px var(--neon-pink);
            animation: threatPulse 1s ease-in-out infinite;
        }

        @keyframes threatPulse {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 1; }
        }

        .threat-icon {
            font-size: 24px;
            animation: warningGlitch 2s ease-in-out infinite;
        }

        @keyframes warningGlitch {
            0%, 90%, 100% { transform: translate(0); opacity: 1; }
            92% { transform: translate(-3px, 2px); opacity: 0.8; }
            94% { transform: translate(3px, -2px); opacity: 0.6; }
            96% { transform: translate(0); opacity: 1; }
        }

        .threat-info {
            flex: 1;
        }

        .threat-label {
            font-family: 'Share Tech Mono', monospace;
            font-size: 9px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(255, 45, 149, 0.6);
        }

        .threat-value {
            font-family: 'Orbitron', sans-serif;
            font-size: 13px;
            font-weight: 700;
            color: var(--neon-pink);
            letter-spacing: 1px;
        }

        .timer-hud {
            font-family: 'Orbitron', sans-serif;
            font-size: 22px;
            font-weight: 900;
            color: var(--neon-pink);
            background: rgba(255, 45, 149, 0.1);
            padding: 6px 14px;
            border: 1px solid rgba(255, 45, 149, 0.3);
            letter-spacing: 2px;
            text-shadow: 0 0 15px rgba(255, 45, 149, 0.5);
            animation: timerGlitch 3s ease-in-out infinite;
        }

        @keyframes timerGlitch {
            0%, 100% { text-shadow: 0 0 15px rgba(255, 45, 149, 0.5); }
            50% { text-shadow: 0 0 25px rgba(255, 45, 149, 0.8), 2px 0 var(--neon-cyan); }
        }

        /* Energy Bar */
        .energy-bar-wrap {
            margin: 0 24px;
            height: 4px;
            background: rgba(255, 255, 255, 0.05);
            position: relative;
            overflow: hidden;
        }

        .energy-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--neon-green), var(--neon-cyan), var(--neon-pink));
            width: 100%;
            animation: depleteEnergy 300s linear forwards;
            box-shadow: 0 0 15px rgba(0, 255, 136, 0.5);
        }

        @keyframes depleteEnergy {
            to { width: 0%; }
        }

        /* QR Section */
        .qr-section-hud {
            padding: 28px 24px 20px;
            text-align: center;
            position: relative;
        }

        .qr-header-hud {
            font-family: 'Share Tech Mono', monospace;
            font-size: 9px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: rgba(0, 240, 255, 0.5);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .qr-header-hud::before,
        .qr-header-hud::after {
            content: '//';
            color: var(--neon-cyan);
            opacity: 0.3;
        }

        .qr-container {
            position: relative;
            display: inline-block;
            padding: 20px;
            background: rgba(0, 0, 0, 0.6);
            border: 2px solid var(--circuit);
            box-shadow: var(--glow-cyan);
            transition: all 0.3s ease;
        }

        .qr-container:hover {
            border-color: var(--neon-cyan);
            box-shadow: var(--glow-purple);
            transform: translateY(-2px);
        }

        .qr-target-corners {
            position: absolute;
            inset: 6px;
            pointer-events: none;
        }

        .qr-target-corners::before,
        .qr-target-corners::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            border-color: var(--neon-cyan);
            border-style: solid;
        }

        .qr-target-corners::before {
            top: 0; left: 0;
            border-width: 2px 0 0 2px;
        }

        .qr-target-corners::after {
            bottom: 0; right: 0;
            border-width: 0 2px 2px 0;
        }

        .qr-corner-tr, .qr-corner-bl {
            position: absolute;
            width: 20px;
            height: 20px;
            border-color: var(--neon-cyan);
            border-style: solid;
        }

        .qr-corner-tr {
            top: 6px; right: 6px;
            border-width: 2px 2px 0 0;
        }

        .qr-corner-bl {
            bottom: 6px; left: 6px;
            border-width: 0 0 2px 2px;
        }

        .scanner-beam {
            position: absolute;
            left: 22px;
            right: 22px;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--neon-cyan), transparent);
            box-shadow: 0 0 20px var(--neon-cyan), 0 0 40px rgba(0, 240, 255, 0.5);
            animation: scanBeam 2s ease-in-out infinite;
            z-index: 2;
            top: 22px;
        }

        @keyframes scanBeam {
            0% { top: 22px; opacity: 0; }
            15% { opacity: 1; }
            85% { opacity: 1; }
            100% { top: calc(100% - 22px); opacity: 0; }
        }

        #qr-image {
            width: 190px;
            height: 190px;
            display: block;
            position: relative;
            z-index: 1;
        }

        .qr-data-stream {
            font-family: 'Share Tech Mono', monospace;
            font-size: 8px;
            letter-spacing: 1px;
            color: rgba(0, 240, 255, 0.3);
            margin-top: 12px;
            word-break: break-all;
            line-height: 1.4;
        }

        /* Protocol Steps */
        .protocol-steps {
            display: flex;
            align-items: center;
            padding: 16px 24px;
            background: rgba(0, 0, 0, 0.4);
            border-top: 1px solid var(--circuit);
            border-bottom: 1px solid var(--circuit);
            gap: 0;
        }

        .protocol-step {
            flex: 1;
            text-align: center;
        }

        .step-indicator {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 2px solid var(--circuit);
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 6px;
            font-family: 'Share Tech Mono', monospace;
            font-size: 12px;
            font-weight: 700;
            color: rgba(0, 240, 255, 0.5);
            transition: all 0.3s ease;
        }

        .step-indicator.active {
            border-color: var(--neon-cyan);
            color: var(--neon-cyan);
            box-shadow: var(--glow-cyan);
            animation: stepActive 2s ease-in-out infinite;
        }

        @keyframes stepActive {
            0%, 100% { box-shadow: 0 0 15px rgba(0, 240, 255, 0.3); }
            50% { box-shadow: 0 0 30px rgba(0, 240, 255, 0.6); }
        }

        .step-indicator.done {
            border-color: var(--neon-green);
            background: rgba(0, 255, 136, 0.1);
            color: var(--neon-green);
            box-shadow: var(--glow-green);
        }

        .step-name-hud {
            font-family: 'Share Tech Mono', monospace;
            font-size: 8px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: rgba(0, 240, 255, 0.4);
        }

        .step-name-hud.active {
            color: var(--neon-cyan);
        }

        .step-connector-hud {
            flex: 0.3;
            height: 1px;
            background: var(--circuit);
            margin-bottom: 18px;
        }

        .step-connector-hud.done {
            background: var(--neon-green);
            box-shadow: 0 0 10px rgba(0, 255, 136, 0.3);
        }

        /* Payment Nodes */
        .payment-nodes {
            padding: 20px 24px;
        }

        .nodes-header {
            font-family: 'Share Tech Mono', monospace;
            font-size: 9px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: rgba(0, 240, 255, 0.5);
            text-align: center;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nodes-header::before,
        .nodes-header::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--circuit), transparent);
        }

        .nodes-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
        }

        .node-btn {
            background: rgba(0, 0, 0, 0.5);
            border: 1px solid var(--circuit);
            padding: 12px 6px;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            text-decoration: none;
            color: var(--hud-text);
            font-family: 'Share Tech Mono', monospace;
            font-size: 10px;
            letter-spacing: 1px;
            position: relative;
            overflow: hidden;
        }

        .node-btn:hover {
            border-color: var(--neon-cyan);
            box-shadow: var(--glow-cyan);
            transform: translateY(-2px);
        }

        .node-btn:active {
            transform: translateY(0);
        }

        .node-btn .node-icon {
            width: 36px;
            height: 36px;
            object-fit: contain;
            filter: grayscale(0.3);
            transition: filter 0.3s ease;
        }

        .node-btn:hover .node-icon {
            filter: grayscale(0);
        }

        .node-btn .node-status {
            position: absolute;
            top: 6px;
            right: 6px;
            width: 6px;
            height: 6px;
            background: var(--neon-green);
            border-radius: 50%;
            box-shadow: 0 0 8px var(--neon-green);
        }

        /* Action Panel */
        .action-panel {
            padding: 0 24px 24px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .btn-cyber {
            width: 100%;
            padding: 16px;
            border: 1px solid var(--neon-cyan);
            background: rgba(0, 240, 255, 0.05);
            color: var(--neon-cyan);
            font-family: 'Orbitron', sans-serif;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            clip-path: polygon(10px 0, 100% 0, 100% calc(100% - 10px), calc(100% - 10px) 100%, 0 100%, 0 10px);
        }

        .btn-cyber::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(0, 240, 255, 0.1), transparent);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .btn-cyber:hover {
            background: rgba(0, 240, 255, 0.1);
            box-shadow: var(--glow-cyan);
            transform: translateY(-2px);
            text-shadow: 0 0 20px rgba(0, 240, 255, 0.5);
        }

        .btn-cyber:hover::before {
            opacity: 1;
        }

        .btn-cyber:active {
            transform: translateY(0);
        }

        .btn-cyber.secondary {
            border-color: var(--neon-purple);
            color: var(--neon-purple);
            background: rgba(180, 77, 255, 0.05);
        }

        .btn-cyber.secondary:hover {
            background: rgba(180, 77, 255, 0.1);
            box-shadow: var(--glow-purple);
            text-shadow: 0 0 20px rgba(180, 77, 255, 0.5);
        }

        /* Footer Terminal */
        .footer-terminal {
            padding: 14px 24px;
            background: rgba(0, 0, 0, 0.6);
            border-top: 1px solid var(--circuit);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-family: 'Share Tech Mono', monospace;
            font-size: 9px;
            letter-spacing: 1.5px;
        }

        .footer-terminal .encryption {
            display: flex;
            align-items: center;
            gap: 6px;
            color: var(--neon-green);
        }

        .footer-terminal .encryption .lock-dot {
            width: 4px;
            height: 4px;
            background: var(--neon-green);
            border-radius: 50%;
            animation: statusBlink 1.5s ease-in-out infinite;
        }

        .footer-terminal .sys-id {
            color: rgba(0, 240, 255, 0.4);
        }

        /* Download Overlay */
        .overlay-cyber {
            position: fixed;
            inset: 0;
            background: rgba(10, 10, 15, 0.95);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .overlay-cyber.active {
            opacity: 1;
            pointer-events: all;
        }

        .overlay-module {
            background: var(--metal-mid);
            border: 1px solid var(--circuit);
            padding: 32px;
            text-align: center;
            box-shadow: var(--glow-cyan);
            clip-path: polygon(0 15px, 15px 0, calc(100% - 15px) 0, 100% 15px, 100% calc(100% - 15px), calc(100% - 15px) 100%, 15px 100%, 0 calc(100% - 15px));
            transform: scale(0.8);
            transition: transform 0.4s ease;
        }

        .overlay-cyber.active .overlay-module {
            transform: scale(1);
        }

        .hex-spinner {
            width: 50px;
            height: 50px;
            margin: 0 auto 16px;
            position: relative;
        }

        .hex-spinner::before {
            content: '⬡';
            font-size: 40px;
            color: var(--neon-cyan);
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation: hexSpin 1s linear infinite;
            filter: drop-shadow(0 0 15px var(--neon-cyan));
        }

        @keyframes hexSpin {
            to { transform: translate(-50%, -50%) rotate(360deg); }
        }

        .overlay-title-cyber {
            font-family: 'Orbitron', sans-serif;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 2px;
            color: var(--neon-cyan);
            margin-bottom: 6px;
        }

        .overlay-sub-cyber {
            font-family: 'Share Tech Mono', monospace;
            font-size: 10px;
            letter-spacing: 1px;
            color: rgba(0, 240, 255, 0.5);
        }

        /* Toast HUD */
        .toast-hud {
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--metal-mid);
            border: 1px solid var(--neon-green);
            padding: 12px 18px;
            box-shadow: var(--glow-green);
            z-index: 9999;
            font-family: 'Share Tech Mono', monospace;
            font-size: 11px;
            letter-spacing: 1px;
            color: var(--neon-green);
            display: flex;
            align-items: center;
            gap: 8px;
            animation: hudToastIn 0.3s ease, hudToastOut 0.3s ease 2s forwards;
        }

        @keyframes hudToastIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes hudToastOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }

        /* Responsive */
        @media (max-width: 480px) {
            .amount-display-robot { font-size: 36px; }
            #qr-image { width: 160px; height: 160px; }
            .nodes-grid { grid-template-columns: repeat(3, 1fr); }
            .merchant-name { font-size: 14px; letter-spacing: 2px; }
        }
    </style>
</head>
<body>
    <div class="container-wrapper">
        <div class="container">
            <!-- Status Header -->
            <div class="status-header">
                <div class="status-left">
                    <div class="status-dot"></div>
                    <span>SYS::ONLINE</span>
                </div>
                <div class="status-right">
                    <span>ENCRYPTED</span>
                    <span style="color:var(--neon-green);">●</span>
                </div>
            </div>

            <!-- Header -->
            <div class="header">
                <div class="bot-icon-wrap">
                    <div class="bot-icon-ring"></div>
                    <div class="bot-icon-inner">
                        <span class="eye">🤖</span>
                    </div>
                </div>
                <div class="merchant-name"><?php echo $unitId ?? 'MERCHANT_NODE' ?></div>
                <div class="merchant-id-tag">ID:// <?php echo strtoupper(substr(md5($unitId ?? 'merchant'), 0, 8)) ?></div>
            </div>

            <!-- Amount Module -->
            <div class="amount-module">
                <div class="amount-label-hud">
                    <span>◆</span> TRANSACTION VALUE <span>◆</span>
                </div>
                <div class="amount-display-robot">
                    <span class="symbol">₹</span><?php echo $amount ?? '1,499.00' ?>
                </div>
                <div class="amount-sub-hud">
                    <span class="dot"></span>
                    ALL FEES INCLUDED
                    <span class="dot"></span>
                </div>
            </div>

            <!-- Threat Level -->
            <div class="threat-level">
                <div class="threat-icon">⚠️</div>
                <div class="threat-info">
                    <div class="threat-label">Session Integrity</div>
                    <div class="threat-value">EXPIRING // AUTO-TERMINATE</div>
                </div>
                <div class="timer-hud" id="timeout">05:00</div>
            </div>

            <!-- Energy Bar -->
            <div class="energy-bar-wrap">
                <div class="energy-bar" id="timerFill"></div>
            </div>

            <!-- QR Section -->
            <div class="qr-section-hud">
                <div class="qr-header-hud">Quantum Payment Matrix</div>
                <div class="qr-container">
                    <div class="qr-target-corners">
                        <div class="qr-corner-tr"></div>
                        <div class="qr-corner-bl"></div>
                    </div>
                    <div class="scanner-beam"></div>
                    <img id="qr-image" src="<?php echo $qrCodeBase64 ?? 'https://api.qrserver.com/v1/create-qr-code/?size=190x190&data=upi://pay?pa=merchant@upi'; ?>" alt="QR Matrix">
                </div>
                <div class="qr-data-stream">
                    [ENCRYPTED] <?php echo substr(str_shuffle('abcdef0123456789'), 0, 32) ?>... 
                </div>
            </div>

            <!-- Protocol Steps -->
            <div class="protocol-steps">
                <div class="protocol-step">
                    <div class="step-indicator active">01</div>
                    <div class="step-name-hud active">Scan QR</div>
                </div>
                <div class="step-connector-hud"></div>
                <div class="protocol-step">
                    <div class="step-indicator">02</div>
                    <div class="step-name-hud">Authenticate</div>
                </div>
                <div class="step-connector-hud"></div>
                <div class="protocol-step">
                    <div class="step-indicator">03</div>
                    <div class="step-name-hud">Confirm</div>
                </div>
            </div>

            <!-- Payment Nodes -->
            <div class="payment-nodes">
                <div class="nodes-header">
                    <span>Payment Nodes</span>
                </div>
                <div class="nodes-grid">
                    <button class="node-btn" onclick="window.location.href='<?=$paytmintent ?? '#'?>';">
                        <span class="node-status"></span>
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSUEjY90pS-UfgHJU4glc8Aiupp1xCn_jcvRQ&s" class="node-icon" alt="Paytm">
                        PAYTM
                    </button>

                    <button class="node-btn" onclick="window.location.href='<?=$gpayintent ?? '#'?>';">
                        <span class="node-status"></span>
                        <img src="https://i.pinimg.com/originals/60/5a/bd/605abdb7af3405c6b20a426b1e128322.png" class="node-icon" alt="GPay">
                        GPAY
                    </button>

                    <button class="node-btn" onclick="window.location.href='<?=$phonepeintent ?? '#'?>';">
                        <span class="node-status"></span>
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQTzGqJPk_2a4kCB8v0RrYpmPYpLrC7GHr5dg&s" class="node-icon" alt="PhonePe">
                        PHONEPE
                    </button>

                    <button class="node-btn" onclick="window.location.href='<?=$orders ?? '#'?>';">
                        <span class="node-status"></span>
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/e1/UPI-Logo-vector.svg/1200px-UPI-Logo-vector.svg.png" class="node-icon" alt="BHIM">
                        BHIM
                    </button>

                    <button class="node-btn" onclick="window.location.href='<?=$orders ?? '#'?>';">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcROhknVR_0wMU1TEgiJRQ_db2ej3WADPYtF8nj9xZhTNbUD7aBYCNstoXYrE5kSMttYnbc&usqp=CAU" class="node-icon" alt="UPI">
                        UPI
                    </button>

                    <button class="node-btn" onclick="shareImage();">
                        <img src="https://cdn-icons-png.flaticon.com/512/1828/1828945.png" class="node-icon" alt="Share">
                        SHARE
                    </button>
                </div>
            </div>

            <!-- Action Panel -->
            <div class="action-panel">
                <button class="btn-cyber" onclick="saveQR()">
                    <span>⬇</span> Download QR Matrix
                </button>
                <button class="btn-cyber secondary" onclick="shareImage()">
                    <span>↗</span> Transmit Payment Link
                </button>
            </div>

            <!-- Footer Terminal -->
            <div class="footer-terminal">
                <div class="encryption">
                    <span class="lock-dot"></span>
                    AES-256-GCM
                </div>
                <div class="sys-id">
                    NODE::UPI-GTW-<?php echo strtoupper(substr(uniqid(), -4)) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Download Overlay -->
    <div class="overlay-cyber" id="downloadOverlay">
        <div class="overlay-module">
            <div class="hex-spinner"></div>
            <div class="overlay-title-cyber">PROCESSING QR MATRIX</div>
            <div class="overlay-sub-cyber">Initializing download protocol...</div>
        </div>
    </div>

    <script>
        // ── Save QR ──
        function saveQR() {
            const overlay = document.getElementById('downloadOverlay');
            overlay.classList.add('active');
            
            setTimeout(() => {
                const qrImage = document.getElementById('qr-image');
                const a = document.createElement('a');
                a.download = 'QR_MATRIX_' + Date.now() + '.png';
                a.href = qrImage.src;
                a.click();
                
                setTimeout(() => {
                    overlay.classList.remove('active');
                    a.remove();
                    showHudToast('✓', 'QR MATRIX DOWNLOADED');
                }, 600);
            }, 1500);
        }

        // ── Share ──
        function shareImage() {
            if (navigator.share) {
                navigator.share({
                    title: 'Payment Matrix',
                    text: 'Complete your payment',
                    url: window.location.href
                }).then(() => showHudToast('↗', 'LINK TRANSMITTED'));
            } else {
                navigator.clipboard.writeText(window.location.href);
                showHudToast('📋', 'COPIED TO CLIPBOARD');
            }
        }

        // ── HUD Toast ──
        function showHudToast(icon, text) {
            const existing = document.querySelector('.toast-hud');
            if (existing) existing.remove();
            
            const toast = document.createElement('div');
            toast.className = 'toast-hud';
            toast.innerHTML = `<span>${icon}</span> ${text}`;
            document.body.appendChild(toast);
            
            setTimeout(() => toast.remove(), 2500);
        }

        // ── Timer ──
        (function() {
            let total = 300;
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

        // ── Random glitch effect ──
        setInterval(() => {
            const container = document.querySelector('.container');
            container.style.transform = `translate(${Math.random() * 2 - 1}px, ${Math.random() * 2 - 1}px)`;
            setTimeout(() => { container.style.transform = ''; }, 100);
        }, 5000);
    </script>
</body>
</html>