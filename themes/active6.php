<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay.NoobVellen.in // Autobot Payment Command</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Roboto+Condensed:wght@400;700&family=Bebas+Neue&family=Audiowide&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        :root {
            --prime-red: #CC0000;
            --prime-red-dark: #990000;
            --prime-red-glow: #FF1A1A;
            --prime-blue: #1A3A8A;
            --prime-blue-dark: #0F2356;
            --prime-blue-glow: #2B5CD4;
            --prime-silver: #C0C5CE;
            --prime-chrome: #E8ECF1;
            --prime-gold: #D4A843;
            --prime-gold-glow: #F0C060;
            --prime-dark: #1A1D23;
            --prime-metal: #2A2D35;
            --prime-metal-light: #3A3D47;
            --prime-gray: #6B7280;
            --autobot-gradient: linear-gradient(180deg, #CC0000 0%, #1A3A8A 100%);
            --autobot-horizontal: linear-gradient(90deg, #CC0000, #1A3A8A);
            --metal-gradient: linear-gradient(180deg, #3A3D47 0%, #1A1D23 50%, #2A2D35 100%);
            --chrome-gradient: linear-gradient(180deg, #E8ECF1 0%, #C0C5CE 50%, #8B9098 100%);
            --glow-red: 0 0 20px rgba(204, 0, 0, 0.5), 0 0 40px rgba(204, 0, 0, 0.2);
            --glow-blue: 0 0 20px rgba(26, 58, 138, 0.5), 0 0 40px rgba(26, 58, 138, 0.2);
            --glow-gold: 0 0 15px rgba(212, 168, 67, 0.4);
        }

        * {
            margin: 0; padding: 0; box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }

        body {
            font-family: 'Roboto Condensed', sans-serif;
            background: var(--prime-dark);
            color: var(--prime-chrome);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow-x: hidden;
            padding: 16px;
        }

        /* Mechanical Grid Background */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: 
                linear-gradient(rgba(26, 58, 138, 0.08) 2px, transparent 2px),
                linear-gradient(90deg, rgba(26, 58, 138, 0.08) 2px, transparent 2px);
            background-size: 60px 60px;
            z-index: 0;
            animation: gridShift 10s linear infinite;
        }

        @keyframes gridShift {
            0% { background-position: 0 0; }
            100% { background-position: 60px 60px; }
        }

        /* Diagonal mechanical lines */
        body::after {
            content: '';
            position: fixed;
            inset: 0;
            background: repeating-linear-gradient(
                45deg,
                transparent,
                transparent 100px,
                rgba(204, 0, 0, 0.02) 100px,
                rgba(204, 0, 0, 0.02) 102px
            );
            z-index: 0;
            pointer-events: none;
        }

        /* Floating sparks */
        .spark {
            position: fixed;
            width: 3px;
            height: 3px;
            background: var(--prime-red-glow);
            border-radius: 50%;
            pointer-events: none;
            z-index: 1;
            animation: sparkFloat 4s ease-in infinite;
            box-shadow: 0 0 6px var(--prime-red-glow), 0 0 12px rgba(255, 26, 26, 0.4);
        }

        @keyframes sparkFloat {
            0% { transform: translate(0, 100vh) scale(1); opacity: 1; }
            80% { opacity: 0.8; }
            100% { transform: translate(50px, -100px) scale(0); opacity: 0; }
        }

        .container-wrapper {
            position: relative;
            width: 100%;
            max-width: 440px;
            z-index: 10;
        }

        /* Main Container - Armored Look */
        .container {
            width: 100%;
            background: var(--prime-metal);
            position: relative;
            overflow: visible;
            animation: containerDeploy 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
            opacity: 0;
            transform: translateY(40px) scale(0.95);
            clip-path: polygon(
                0 0, 100% 0, 100% calc(100% - 8px),
                calc(100% - 20px) 100%, 20px 100%,
                0 calc(100% - 8px), 0 30px, 8px 20px, 0 10px
            );
        }

        @keyframes containerDeploy {
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* Heavy armor border */
        .container::before {
            content: '';
            position: absolute;
            inset: 3px;
            border: 2px solid var(--prime-silver);
            pointer-events: none;
            z-index: 1;
            clip-path: polygon(
                0 0, 100% 0, 100% calc(100% - 8px),
                calc(100% - 20px) 100%, 20px 100%,
                0 calc(100% - 8px), 0 30px, 8px 20px, 0 10px
            );
            opacity: 0.3;
        }

        /* Top armor plate */
        .armor-top {
            position: absolute;
            top: -6px;
            left: 50%;
            transform: translateX(-50%);
            width: 60%;
            height: 8px;
            background: linear-gradient(90deg, transparent, var(--prime-silver), var(--prime-chrome), var(--prime-silver), transparent);
            z-index: 2;
            border-radius: 2px 2px 0 0;
            box-shadow: 0 0 10px rgba(192, 197, 206, 0.3);
        }

        /* Autobot Insignia */
        .autobot-insignia {
            text-align: center;
            padding: 16px 0 8px;
            position: relative;
            z-index: 2;
        }

        .insignia-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto;
            background: var(--autobot-gradient);
            clip-path: polygon(50% 0%, 65% 25%, 100% 25%, 75% 50%, 85% 80%, 50% 65%, 15% 80%, 25% 50%, 0% 25%, 35% 25%);
            display: flex;
            align-items: center;
            justify-content: center;
            animation: insigniaPulse 3s ease-in-out infinite;
            box-shadow: var(--glow-red);
        }

        .insignia-icon::after {
            content: 'A';
            font-family: 'Audiowide', cursive;
            font-size: 28px;
            color: white;
            text-shadow: 0 0 10px rgba(255,255,255,0.5);
        }

        @keyframes insigniaPulse {
            0%, 100% { box-shadow: 0 0 20px rgba(204, 0, 0, 0.5), 0 0 40px rgba(204, 0, 0, 0.2); }
            50% { box-shadow: 0 0 35px rgba(204, 0, 0, 0.7), 0 0 60px rgba(204, 0, 0, 0.4); }
        }

        /* Status Strip */
        .status-strip {
            background: var(--prime-dark);
            border-top: 2px solid var(--prime-silver);
            border-bottom: 2px solid var(--prime-silver);
            padding: 8px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-family: 'Oswald', sans-serif;
            font-size: 11px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--prime-silver);
            position: relative;
            z-index: 2;
        }

        .status-strip::before {
            content: '';
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            width: 60px;
            height: 2px;
            background: var(--prime-red);
            box-shadow: 0 0 8px var(--prime-red-glow);
        }

        .status-light {
            width: 8px;
            height: 8px;
            background: var(--prime-red-glow);
            border-radius: 50%;
            animation: lightBlink 2s ease-in-out infinite;
            box-shadow: 0 0 10px var(--prime-red-glow);
        }

        @keyframes lightBlink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        /* Header */
        .header {
            padding: 20px 24px 16px;
            text-align: center;
            position: relative;
            z-index: 2;
            background: linear-gradient(180deg, rgba(204, 0, 0, 0.05) 0%, transparent 100%);
        }

        .commander-title {
            font-family: 'Bebas Neue', cursive;
            font-size: 14px;
            letter-spacing: 6px;
            color: var(--prime-silver);
            text-transform: uppercase;
            margin-bottom: 4px;
            text-shadow: 0 0 10px rgba(192, 197, 206, 0.3);
        }

        .merchant-name {
            font-family: 'Audiowide', cursive;
            font-size: 20px;
            font-weight: 400;
            letter-spacing: 2px;
            color: var(--prime-chrome);
            text-transform: uppercase;
            text-shadow: 0 0 15px rgba(232, 236, 241, 0.3);
            line-height: 1.2;
        }

        .unit-designation {
            font-family: 'Oswald', sans-serif;
            font-size: 10px;
            letter-spacing: 4px;
            color: var(--prime-gray);
            margin-top: 4px;
            text-transform: uppercase;
        }

        .unit-designation span {
            color: var(--prime-gold);
            text-shadow: 0 0 8px rgba(212, 168, 67, 0.4);
        }

        /* Amount Module - Armored */
        .amount-module-armor {
            margin: 0 20px;
            background: var(--prime-dark);
            border: 2px solid var(--prime-metal-light);
            padding: 20px;
            position: relative;
            z-index: 2;
            clip-path: polygon(
                0 12px, 12px 0,
                calc(100% - 12px) 0, 100% 12px,
                100% calc(100% - 12px), calc(100% - 12px) 100%,
                12px 100%, 0 calc(100% - 12px)
            );
            box-shadow: inset 0 2px 10px rgba(0,0,0,0.5);
        }

        .amount-module-armor::before {
            content: '';
            position: absolute;
            inset: 4px;
            border: 1px solid rgba(192, 197, 206, 0.15);
            clip-path: polygon(
                0 10px, 10px 0,
                calc(100% - 10px) 0, 100% 10px,
                100% calc(100% - 10px), calc(100% - 10px) 100%,
                10px 100%, 0 calc(100% - 10px)
            );
            pointer-events: none;
        }

        /* Rivets */
        .rivet {
            position: absolute;
            width: 8px;
            height: 8px;
            background: var(--prime-silver);
            border-radius: 50%;
            z-index: 3;
            box-shadow: inset 0 1px 2px rgba(255,255,255,0.3), 0 1px 3px rgba(0,0,0,0.5);
        }

        .rivet.tl { top: 8px; left: 8px; }
        .rivet.tr { top: 8px; right: 8px; }
        .rivet.bl { bottom: 8px; left: 8px; }
        .rivet.br { bottom: 8px; right: 8px; }

        .amount-label-bot {
            font-family: 'Oswald', sans-serif;
            font-size: 10px;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--prime-gray);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .amount-label-bot::after {
            content: '';
            flex: 1;
            height: 2px;
            background: linear-gradient(90deg, var(--prime-red), transparent);
        }

        .amount-value-bot {
            font-family: 'Audiowide', cursive;
            font-size: 44px;
            font-weight: 400;
            letter-spacing: -1px;
            line-height: 1;
            background: linear-gradient(180deg, #FFFFFF 0%, #E8ECF1 50%, #C0C5CE 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.5));
        }

        .amount-value-bot .rupee-symbol {
            font-size: 30px;
            -webkit-text-fill-color: var(--prime-gold);
            filter: drop-shadow(0 0 8px rgba(212, 168, 67, 0.4));
        }

        .amount-sub-bot {
            font-family: 'Oswald', sans-serif;
            font-size: 10px;
            letter-spacing: 2px;
            color: var(--prime-gray);
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .amount-sub-bot .indicator {
            width: 6px;
            height: 6px;
            background: var(--prime-gold);
            border-radius: 50%;
            box-shadow: 0 0 8px var(--prime-gold-glow);
            animation: lightBlink 2s ease-in-out infinite;
        }

        /* Timer Threat Module */
        .threat-module {
            margin: 12px 20px;
            background: linear-gradient(135deg, rgba(204,0,0,0.08), rgba(26,58,138,0.08));
            border: 2px solid rgba(204, 0, 0, 0.3);
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            z-index: 2;
            overflow: hidden;
        }

        .threat-module::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--prime-red);
            box-shadow: 0 0 15px var(--prime-red-glow);
            animation: threatBarPulse 1s ease-in-out infinite;
        }

        @keyframes threatBarPulse {
            0%, 100% { opacity: 0.6; }
            50% { opacity: 1; }
        }

        .threat-warning-icon {
            font-size: 28px;
            animation: warningShake 0.5s ease-in-out infinite;
            filter: drop-shadow(0 0 10px rgba(204, 0, 0, 0.5));
        }

        @keyframes warningShake {
            0%, 100% { transform: rotate(0); }
            20% { transform: rotate(-8deg); }
            40% { transform: rotate(8deg); }
            60% { transform: rotate(-4deg); }
            80% { transform: rotate(4deg); }
        }

        .threat-details {
            flex: 1;
        }

        .threat-label-bot {
            font-family: 'Oswald', sans-serif;
            font-size: 9px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: rgba(255, 26, 26, 0.6);
        }

        .threat-desc-bot {
            font-family: 'Oswald', sans-serif;
            font-size: 11px;
            letter-spacing: 1px;
            color: var(--prime-silver);
        }

        .timer-display-bot {
            font-family: 'Audiowide', cursive;
            font-size: 24px;
            color: var(--prime-red-glow);
            background: rgba(204, 0, 0, 0.1);
            padding: 6px 14px;
            border: 1px solid rgba(204, 0, 0, 0.3);
            letter-spacing: 2px;
            text-shadow: 0 0 20px rgba(255, 26, 26, 0.5);
            animation: timerGlow 2s ease-in-out infinite;
        }

        @keyframes timerGlow {
            0%, 100% { text-shadow: 0 0 20px rgba(255, 26, 26, 0.5); }
            50% { text-shadow: 0 0 35px rgba(255, 26, 26, 0.8), 0 0 50px rgba(255, 26, 26, 0.3); }
        }

        /* Energy Conduit */
        .energy-conduit {
            margin: 0 20px;
            height: 6px;
            background: var(--prime-dark);
            position: relative;
            z-index: 2;
            overflow: hidden;
            border: 1px solid rgba(192, 197, 206, 0.1);
        }

        .energy-flow {
            height: 100%;
            background: linear-gradient(90deg, var(--prime-gold), var(--prime-red), var(--prime-blue));
            width: 100%;
            animation: flowDeplete 300s linear forwards;
            box-shadow: 0 0 15px rgba(212, 168, 67, 0.3);
            position: relative;
        }

        .energy-flow::after {
            content: '';
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 30px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3));
        }

        @keyframes flowDeplete {
            to { width: 0%; }
        }

        /* QR Command Center */
        .qr-command {
            padding: 24px 20px 20px;
            text-align: center;
            position: relative;
            z-index: 2;
            background: linear-gradient(180deg, rgba(26, 58, 138, 0.05) 0%, transparent 100%);
        }

        .qr-command-header {
            font-family: 'Oswald', sans-serif;
            font-size: 10px;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--prime-silver);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .qr-command-header::before,
        .qr-command-header::after {
            content: '◆';
            color: var(--prime-gold);
            font-size: 8px;
            text-shadow: 0 0 10px rgba(212, 168, 67, 0.5);
        }

        .qr-armor-frame {
            display: inline-block;
            padding: 18px;
            background: var(--prime-dark);
            border: 3px solid var(--prime-metal-light);
            position: relative;
            box-shadow: 
                inset 0 0 20px rgba(0,0,0,0.5),
                0 0 0 1px var(--prime-silver),
                0 0 0 4px var(--prime-dark),
                0 8px 30px rgba(0,0,0,0.6);
            transition: all 0.3s ease;
        }

        .qr-armor-frame:hover {
            border-color: var(--prime-gold);
            box-shadow: 
                inset 0 0 20px rgba(0,0,0,0.5),
                0 0 0 1px var(--prime-gold),
                0 0 0 4px var(--prime-dark),
                0 8px 30px rgba(0,0,0,0.6),
                var(--glow-gold);
            transform: translateY(-3px);
        }

        /* Frame rivets */
        .frame-rivet {
            position: absolute;
            width: 10px;
            height: 10px;
            background: var(--prime-silver);
            border-radius: 50%;
            z-index: 3;
            box-shadow: inset 0 1px 2px rgba(255,255,255,0.3), 0 1px 3px rgba(0,0,0,0.5);
        }

        .frame-rivet.tl { top: 6px; left: 6px; }
        .frame-rivet.tr { top: 6px; right: 6px; }
        .frame-rivet.bl { bottom: 6px; left: 6px; }
        .frame-rivet.br { bottom: 6px; right: 6px; }

        .scanner-laser {
            position: absolute;
            left: 20px;
            right: 20px;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--prime-red-glow), transparent);
            box-shadow: 0 0 20px var(--prime-red-glow), 0 0 40px rgba(255, 26, 26, 0.5);
            animation: laserScan 2.5s ease-in-out infinite;
            z-index: 3;
            top: 20px;
        }

        @keyframes laserScan {
            0% { top: 20px; opacity: 0; }
            20% { opacity: 1; }
            80% { opacity: 1; }
            100% { top: calc(100% - 20px); opacity: 0; }
        }

        #qr-image {
            width: 180px;
            height: 180px;
            display: block;
            position: relative;
            z-index: 2;
            border: 1px solid rgba(192, 197, 206, 0.2);
        }

        .qr-signature {
            font-family: 'Oswald', sans-serif;
            font-size: 9px;
            letter-spacing: 2px;
            color: var(--prime-gray);
            margin-top: 12px;
            text-transform: uppercase;
        }

        /* Mission Steps */
        .mission-steps {
            display: flex;
            align-items: center;
            padding: 16px 20px;
            background: var(--prime-dark);
            border-top: 2px solid var(--prime-metal-light);
            border-bottom: 2px solid var(--prime-metal-light);
            gap: 0;
            position: relative;
            z-index: 2;
        }

        .mission-step {
            flex: 1;
            text-align: center;
        }

        .step-gear {
            width: 40px;
            height: 40px;
            margin: 0 auto 6px;
            background: var(--prime-metal);
            border: 2px solid var(--prime-metal-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Audiowide', cursive;
            font-size: 14px;
            color: var(--prime-gray);
            transition: all 0.3s ease;
            position: relative;
        }

        .step-gear::before {
            content: '';
            position: absolute;
            inset: -4px;
            border: 2px dashed transparent;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .step-gear.active {
            border-color: var(--prime-gold);
            color: var(--prime-gold);
            box-shadow: var(--glow-gold);
            background: rgba(212, 168, 67, 0.1);
        }

        .step-gear.active::before {
            border-color: rgba(212, 168, 67, 0.3);
            animation: gearSpin 4s linear infinite;
        }

        @keyframes gearSpin {
            to { transform: rotate(360deg); }
        }

        .step-gear.done {
            border-color: var(--prime-blue);
            color: var(--prime-blue-glow);
            box-shadow: var(--glow-blue);
            background: rgba(26, 58, 138, 0.2);
        }

        .step-mission-label {
            font-family: 'Oswald', sans-serif;
            font-size: 9px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--prime-gray);
        }

        .step-mission-label.active {
            color: var(--prime-gold);
        }

        .step-mission-label.done {
            color: var(--prime-blue-glow);
        }

        .mission-connector {
            flex: 0.3;
            height: 2px;
            background: var(--prime-metal-light);
            margin-bottom: 18px;
        }

        .mission-connector.done {
            background: var(--prime-blue);
            box-shadow: 0 0 8px rgba(26, 58, 138, 0.4);
        }

        /* Allied Factions */
        .allied-section {
            padding: 20px;
            position: relative;
            z-index: 2;
        }

        .allied-header {
            font-family: 'Oswald', sans-serif;
            font-size: 10px;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--prime-silver);
            text-align: center;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .allied-header::before,
        .allied-header::after {
            content: '';
            flex: 1;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--prime-metal-light), transparent);
        }

        .allied-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
        }

        .allied-btn {
            background: var(--prime-dark);
            border: 2px solid var(--prime-metal-light);
            padding: 14px 6px;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            text-decoration: none;
            color: var(--prime-chrome);
            font-family: 'Oswald', sans-serif;
            font-size: 11px;
            letter-spacing: 2px;
            text-transform: uppercase;
            position: relative;
            overflow: hidden;
        }

        .allied-btn:hover {
            border-color: var(--prime-gold);
            box-shadow: var(--glow-gold);
            transform: translateY(-2px);
            background: rgba(212, 168, 67, 0.05);
        }

        .allied-btn:active {
            transform: translateY(0);
        }

        .allied-btn .allied-icon {
            width: 38px;
            height: 38px;
            object-fit: contain;
            filter: brightness(0.9);
            transition: filter 0.3s ease;
        }

        .allied-btn:hover .allied-icon {
            filter: brightness(1.1);
        }

        .allied-btn .active-indicator {
            position: absolute;
            top: 6px;
            right: 6px;
            width: 7px;
            height: 7px;
            background: var(--prime-gold);
            border-radius: 50%;
            box-shadow: 0 0 8px var(--prime-gold-glow);
        }

        /* Command Buttons */
        .command-section {
            padding: 0 20px 24px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            position: relative;
            z-index: 2;
        }

        .btn-autobot {
            width: 100%;
            padding: 16px;
            background: var(--autobot-gradient);
            color: white;
            border: none;
            font-family: 'Audiowide', cursive;
            font-size: 14px;
            font-weight: 400;
            letter-spacing: 3px;
            text-transform: uppercase;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            clip-path: polygon(
                8px 0, calc(100% - 8px) 0, 100% 8px,
                100% calc(100% - 8px), calc(100% - 8px) 100%,
                8px 100%, 0 calc(100% - 8px), 0 8px
            );
            box-shadow: 0 4px 0 var(--prime-red-dark), 0 6px 20px rgba(204, 0, 0, 0.3);
        }

        .btn-autobot::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
            transition: left 0.5s ease;
        }

        .btn-autobot:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 0 var(--prime-red-dark), 0 10px 30px rgba(204, 0, 0, 0.4);
        }

        .btn-autobot:hover::before {
            left: 100%;
        }

        .btn-autobot:active {
            transform: translateY(1px);
            box-shadow: 0 2px 0 var(--prime-red-dark), 0 4px 10px rgba(204, 0, 0, 0.3);
        }

        .btn-autobot.secondary {
            background: var(--prime-metal);
            box-shadow: 0 4px 0 var(--prime-metal-light);
            border: 2px solid var(--prime-silver);
            color: var(--prime-silver);
        }

        .btn-autobot.secondary:hover {
            background: var(--prime-metal-light);
            box-shadow: 0 6px 0 var(--prime-silver);
            color: var(--prime-chrome);
        }

        /* Footer Command */
        .footer-command {
            padding: 14px 20px;
            background: var(--prime-dark);
            border-top: 2px solid var(--prime-metal-light);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-family: 'Oswald', sans-serif;
            font-size: 9px;
            letter-spacing: 3px;
            text-transform: uppercase;
            position: relative;
            z-index: 2;
        }

        .footer-command .shield-status {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--prime-blue-glow);
        }

        .footer-command .shield-status .shield-dot {
            width: 5px;
            height: 5px;
            background: var(--prime-blue-glow);
            border-radius: 50%;
            box-shadow: 0 0 8px var(--prime-blue-glow);
            animation: lightBlink 2s ease-in-out infinite;
        }

        .footer-command .comm-id {
            color: var(--prime-gray);
        }

        .footer-command .comm-id span {
            color: var(--prime-gold);
        }

        /* HUD Alert */
        .hud-alert {
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--prime-dark);
            border: 2px solid var(--prime-gold);
            padding: 12px 18px;
            box-shadow: var(--glow-gold);
            z-index: 9999;
            font-family: 'Oswald', sans-serif;
            font-size: 11px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--prime-gold);
            display: flex;
            align-items: center;
            gap: 8px;
            animation: hudIn 0.4s ease, hudOut 0.3s ease 2.5s forwards;
        }

        @keyframes hudIn {
            from { transform: translateX(120%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes hudOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(120%); opacity: 0; }
        }

        /* Download Overlay */
        .overlay-armor {
            position: fixed;
            inset: 0;
            background: rgba(26, 29, 35, 0.95);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
            backdrop-filter: blur(5px);
        }

        .overlay-armor.active {
            opacity: 1;
            pointer-events: all;
        }

        .overlay-module-armor {
            background: var(--prime-metal);
            border: 3px solid var(--prime-silver);
            padding: 32px 28px;
            text-align: center;
            box-shadow: 
                0 0 0 2px var(--prime-dark),
                0 20px 60px rgba(0,0,0,0.6);
            transform: scale(0.8);
            transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            clip-path: polygon(
                10px 0, calc(100% - 10px) 0, 100% 10px,
                100% calc(100% - 10px), calc(100% - 10px) 100%,
                10px 100%, 0 calc(100% - 10px), 0 10px
            );
        }

        .overlay-armor.active .overlay-module-armor {
            transform: scale(1);
        }

        .gear-spinner {
            width: 60px;
            height: 60px;
            margin: 0 auto 16px;
            border: 4px solid var(--prime-metal-light);
            border-top-color: var(--prime-gold);
            border-radius: 50%;
            animation: gearRotate 1s linear infinite;
            box-shadow: var(--glow-gold);
        }

        @keyframes gearRotate {
            to { transform: rotate(360deg); }
        }

        .overlay-title-armor {
            font-family: 'Audiowide', cursive;
            font-size: 16px;
            letter-spacing: 3px;
            color: var(--prime-chrome);
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .overlay-sub-armor {
            font-family: 'Oswald', sans-serif;
            font-size: 10px;
            letter-spacing: 3px;
            color: var(--prime-gray);
            text-transform: uppercase;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .amount-value-bot { font-size: 36px; }
            .merchant-name { font-size: 17px; }
            #qr-image { width: 150px; height: 150px; }
            .allied-grid { grid-template-columns: repeat(3, 1fr); }
        }
    </style>
</head>
<body>
    <!-- Floating Sparks -->
    <div class="spark" style="left:10%; animation-delay:0s;"></div>
    <div class="spark" style="left:30%; animation-delay:1.5s;"></div>
    <div class="spark" style="left:50%; animation-delay:3s;"></div>
    <div class="spark" style="left:70%; animation-delay:0.8s;"></div>
    <div class="spark" style="left:90%; animation-delay:2.2s;"></div>

    <div class="container-wrapper">
        <div class="container">
            <!-- Armor Top Plate -->
            <div class="armor-top"></div>

            <!-- Autobot Insignia -->
            <div class="autobot-insignia">
                <div class="insignia-icon"></div>
            </div>

            <!-- Status Strip -->
            <div class="status-strip">
                <span style="display:flex;align-items:center;gap:6px;">
                    <span class="status-light"></span> SYSTEM ACTIVE
                </span>
                <span>PAYMENT PROTOCOL</span>
            </div>

            <!-- Header -->
            <div class="header">
                <div class="commander-title">Commander</div>
                <div class="merchant-name"><?php echo $unitId ?? 'OPTIMUS MERCHANT' ?></div>
                <div class="unit-designation">
                    Unit: <span>AUT-<?php echo strtoupper(substr(md5($unitId ?? 'prime'), 0, 6)) ?></span>
                </div>
            </div>

            <!-- Amount Module -->
            <div class="amount-module-armor">
                <div class="rivet tl"></div>
                <div class="rivet tr"></div>
                <div class="rivet bl"></div>
                <div class="rivet br"></div>
                <div class="amount-label-bot">
                    <span>◆</span> Energon Required <span>◆</span>
                </div>
                <div class="amount-value-bot">
                    <span class="rupee-symbol">₹</span><?php echo $amount ?? '1,499.00' ?>
                </div>
                <div class="amount-sub-bot">
                    <span class="indicator"></span>
                    ALL TAXES ASSIMILATED
                </div>
            </div>

            <!-- Threat Level -->
            <div class="threat-module">
                <div class="threat-warning-icon">⚠</div>
                <div class="threat-details">
                    <div class="threat-label-bot">Threat Level</div>
                    <div class="threat-desc-bot">SESSION SELF-DESTRUCT IMMINENT</div>
                </div>
                <div class="timer-display-bot" id="timeout">05:00</div>
            </div>

            <!-- Energy Conduit -->
            <div class="energy-conduit">
                <div class="energy-flow" id="timerFill"></div>
            </div>

            <!-- QR Command Center -->
            <div class="qr-command">
                <div class="qr-command-header">
                    Teletraan Payment Matrix
                </div>
                <div class="qr-armor-frame">
                    <div class="frame-rivet tl"></div>
                    <div class="frame-rivet tr"></div>
                    <div class="frame-rivet bl"></div>
                    <div class="frame-rivet br"></div>
                    <div class="scanner-laser"></div>
                    <img id="qr-image" src="<?php echo $qrCodeBase64 ?? 'https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=upi://pay?pa=merchant@upi'; ?>" alt="Payment Matrix">
                </div>
                <div class="qr-signature">
                    Scan with any UPI frequency
                </div>
            </div>

            <!-- Mission Steps -->
            <div class="mission-steps">
                <div class="mission-step">
                    <div class="step-gear active">01</div>
                    <div class="step-mission-label active">Scan</div>
                </div>
                <div class="mission-connector"></div>
                <div class="mission-step">
                    <div class="step-gear">02</div>
                    <div class="step-mission-label">Verify</div>
                </div>
                <div class="mission-connector"></div>
                <div class="mission-step">
                    <div class="step-gear">03</div>
                    <div class="step-mission-label">Deploy</div>
                </div>
            </div>

            <!-- Allied Factions -->
            <div class="allied-section">
                <div class="allied-header">Allied Payment Factions</div>
                <div class="allied-grid">
                    <button class="allied-btn" onclick="window.location.href='<?=$paytmintent ?? '#'?>';">
                        <span class="active-indicator"></span>
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSUEjY90pS-UfgHJU4glc8Aiupp1xCn_jcvRQ&s" class="allied-icon" alt="Paytm">
                        Paytm
                    </button>

                    <button class="allied-btn" onclick="window.location.href='<?=$gpayintent ?? '#'?>';">
                        <span class="active-indicator"></span>
                        <img src="https://i.pinimg.com/originals/60/5a/bd/605abdb7af3405c6b20a426b1e128322.png" class="allied-icon" alt="GPay">
                        GPay
                    </button>

                    <button class="allied-btn" onclick="window.location.href='<?=$phonepeintent ?? '#'?>';">
                        <span class="active-indicator"></span>
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQTzGqJPk_2a4kCB8v0RrYpmPYpLrC7GHr5dg&s" class="allied-icon" alt="PhonePe">
                        PhonePe
                    </button>

                    <button class="allied-btn" onclick="window.location.href='<?=$orders ?? '#'?>';">
                        <span class="active-indicator"></span>
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/e1/UPI-Logo-vector.svg/1200px-UPI-Logo-vector.svg.png" class="allied-icon" alt="BHIM">
                        BHIM
                    </button>

                    <button class="allied-btn" onclick="window.location.href='<?=$orders ?? '#'?>';">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcROhknVR_0wMU1TEgiJRQ_db2ej3WADPYtF8nj9xZhTNbUD7aBYCNstoXYrE5kSMttYnbc&usqp=CAU" class="allied-icon" alt="UPI">
                        UPI
                    </button>

                    <button class="allied-btn" onclick="shareImage();">
                        <img src="https://cdn-icons-png.flaticon.com/512/1828/1828945.png" class="allied-icon" alt="Share">
                        Share
                    </button>
                </div>
            </div>

            <!-- Command Buttons -->
            <div class="command-section">
                <button class="btn-autobot" onclick="saveQR()">
                    <span>⬇</span> Download Matrix
                </button>
                <button class="btn-autobot secondary" onclick="shareImage()">
                    <span>↗</span> Transmit Coordinates
                </button>
            </div>

            <!-- Footer Command -->
            <div class="footer-command">
                <div class="shield-status">
                    <span class="shield-dot"></span>
                    IACON PROTOCOL
                </div>
                <div class="comm-id">
                    COMM: <span>UPI-PRIME</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Download Overlay -->
    <div class="overlay-armor" id="downloadOverlay">
        <div class="overlay-module-armor">
            <div class="gear-spinner"></div>
            <div class="overlay-title-armor">Processing Matrix</div>
            <div class="overlay-sub-armor">Autobots, roll out...</div>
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
                a.download = 'AUTOBOT_PAYMENT_MATRIX.png';
                a.href = qrImage.src;
                a.click();
                
                setTimeout(() => {
                    overlay.classList.remove('active');
                    a.remove();
                    showHudAlert('✓', 'MATRIX DOWNLOADED');
                }, 600);
            }, 1500);
        }

        // ── Share ──
        function shareImage() {
            if (navigator.share) {
                navigator.share({
                    title: 'Autobot Payment Command',
                    text: 'Complete your payment mission',
                    url: window.location.href
                }).then(() => showHudAlert('↗', 'COORDINATES TRANSMITTED'));
            } else {
                navigator.clipboard.writeText(window.location.href);
                showHudAlert('📋', 'COPIED TO DATABANKS');
            }
        }

        // ── HUD Alert ──
        function showHudAlert(icon, text) {
            const existing = document.querySelector('.hud-alert');
            if (existing) existing.remove();
            
            const alert = document.createElement('div');
            alert.className = 'hud-alert';
            alert.innerHTML = `<span>${icon}</span> ${text}`;
            document.body.appendChild(alert);
            
            setTimeout(() => alert.remove(), 3000);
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
                    el.style.color = '#FF0000';
                    return;
                }
                const m = String(Math.floor(total / 60)).padStart(2, '0');
                const s = String(total % 60).padStart(2, '0');
                el.textContent = m + ':' + s;
            }, 1000);
        })();

        // ── Armor plate glint effect ──
        setInterval(() => {
            const armor = document.querySelector('.armor-top');
            if (armor) {
                armor.style.opacity = '0.6';
                setTimeout(() => { armor.style.opacity = '1'; }, 200);
            }
        }, 8000);
    </script>
</body>
</html>