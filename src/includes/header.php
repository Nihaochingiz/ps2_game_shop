<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PS2 Game Shop | Relive the Golden Era</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
    <style>
        /* PS2-style loading animation */
        .loading-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #000033, #0038a8);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.5s;
        }
        
        .ps2-logo {
            font-family: 'Orbitron', sans-serif;
            font-size: 3rem;
            background: linear-gradient(to right, #4d79ff, #ff6600);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 2rem;
            text-transform: uppercase;
            letter-spacing: 5px;
            text-shadow: 0 0 15px rgba(77, 121, 255, 0.5);
        }
        
        .progress-bar {
            width: 300px;
            height: 10px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 5px;
            overflow: hidden;
            position: relative;
        }
        
        .progress-fill {
            height: 100%;
            width: 0;
            background: linear-gradient(to right, #4d79ff, #ff6600);
            transition: width 0.3s;
        }
        
        .loading-text {
            margin-top: 1rem;
            color: #aaaaaa;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <!-- PS2-style loading screen -->
    <div class="loading-screen" id="loadingScreen">
        <div class="ps2-logo">PS2 LEGACY</div>
        <div class="progress-bar">
            <div class="progress-fill" id="progressFill"></div>
        </div>
        <div class="loading-text" id="loadingText">Loading game data...</div>
    </div>

    <header>
        <nav>
            <div class="logo">PS2 LEGACY</div>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="#">Top Games</a></li>
                <li><a href="#">Genres</a></li>
                <li><a href="#">Deals</a></li>
            </ul>
            <div class="cart">
                <svg class="cart-icon" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M17,18A2,2 0 0,1 19,20A2,2 0 0,1 17,22C15.89,22 15,21.1 15,20C15,18.89 15.89,18 17,18M1,2H4.27L5.21,4H20A1,1 0 0,1 21,5C21,5.17 20.95,5.34 20.88,5.5L17.3,11.97C16.96,12.58 16.3,13 15.55,13H8.1L7.2,14.63L7.17,14.75A0.25,0.25 0 0,0 7.42,15H19V17H7A2,2 0 0,1 5,15C5,14.65 5.09,14.32 5.24,14.04L6.6,11.59L3,4H1V2M7,18A2,2 0 0,1 9,20A2,2 0 0,1 7,22C5.89,22 5,21.1 5,20C5,18.89 5.89,18 7,18M16,11L18.78,6H6.14L8.5,11H16Z" />
                </svg>
                <span id="cart-count">0</span>
            </div>
        </nav>
    </header>
    <main>