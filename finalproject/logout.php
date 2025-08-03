<?php
// logout.php
session_start();

// Clear all session variables
$_SESSION = array();

// Delete session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), 
        '', 
        time() - 42000,
        $params["path"], 
        $params["domain"],
        $params["secure"], 
        $params["httponly"]
    );
}

// Destroy the session
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logging Out - SRC Lab</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0a192f;
            --secondary: #172a45;
            --accent: #64ffda;
            --text: #ccd6f6;
            --light: rgba(100, 255, 218, 0.8);
        }
        
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            height: 100vh;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--text);
            text-align: center;
            background-color: var(--primary);
            position: relative;
        }
        
        /* DNA Strand Animation */
        .dna-strand {
            position: absolute;
            width: 100%;
            height: 100%;
            z-index: 0;
            opacity: 0.15;
        }
        
        .dna {
            position: absolute;
            width: 4px;
            height: 200%;
            background: linear-gradient(
                to bottom,
                transparent,
                var(--accent),
                transparent
            );
            left: 50%;
            animation: dnaFloat 40s linear infinite;
        }
        
        .dna::before,
        .dna::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 2px solid var(--accent);
        }
        
        .dna::before {
            top: 0;
            left: -10px;
            transform: translateX(-50%);
        }
        
        .dna::after {
            bottom: 0;
            left: -10px;
            transform: translateX(-50%);
        }
        
        @keyframes dnaFloat {
            0% { transform: translate(-50%, -100%) rotate(0deg); }
            100% { transform: translate(-50%, 0) rotate(360deg); }
        }
        
        /* Circuit Board Grid */
        .circuit-grid {
            position: absolute;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(100, 255, 218, 0.1) 1px, transparent 1px),
                linear-gradient(90deg, rgba(100, 255, 218, 0.1) 1px, transparent 1px);
            background-size: 40px 40px;
            z-index: 0;
            opacity: 0.3;
            animation: gridPulse 8s infinite alternate;
        }
        
        @keyframes gridPulse {
            0% { opacity: 0.2; }
            100% { opacity: 0.4; }
        }
        
        /* Floating Lab Equipment Icons */
        .lab-icons {
            position: absolute;
            width: 100%;
            height: 100%;
            z-index: 0;
        }
        
        .lab-icon {
            position: absolute;
            color: rgba(100, 255, 218, 0.3);
            font-size: 24px;
            animation: floatIcon linear infinite;
        }
        
        @keyframes floatIcon {
            0% {
                transform: translateY(0) translateX(0) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 0.3;
            }
            90% {
                opacity: 0.3;
            }
            100% {
                transform: translateY(-100vh) translateX(100px) rotate(360deg);
                opacity: 0;
            }
        }
        
        /* Main Container */
        .logout-container {
            max-width: 500px;
            padding: 3rem;
            background: rgba(10, 25, 47, 0.8);
            border-radius: 10px;
            backdrop-filter: blur(10px);
            box-shadow: 0 0 20px rgba(100, 255, 218, 0.1),
                        inset 0 0 0 1px rgba(100, 255, 218, 0.2);
            z-index: 1;
            transform: translateY(0);
            transition: all 0.3s ease;
            border-top: 1px solid rgba(100, 255, 218, 0.4);
            border-bottom: 1px solid rgba(100, 255, 218, 0.1);
        }
        
        .logout-container:hover {
            box-shadow: 0 0 30px rgba(100, 255, 218, 0.2),
                        inset 0 0 0 1px rgba(100, 255, 218, 0.3);
            transform: translateY(-5px);
        }
        
        /* Loading Animation */
        .loading-spinner {
            margin: 2.5rem auto;
            width: 80px;
            height: 80px;
            position: relative;
        }
        
        .atom {
            position: absolute;
            width: 100%;
            height: 100%;
            animation: rotateAtom 4s linear infinite;
        }
        
        .electron {
            position: absolute;
            width: 12px;
            height: 12px;
            background: var(--accent);
            border-radius: 50%;
            top: 50%;
            left: 50%;
            margin-top: -6px;
            margin-left: -6px;
            box-shadow: 0 0 10px var(--accent);
        }
        
        .orbit {
            position: absolute;
            border: 2px dashed rgba(100, 255, 218, 0.5);
            border-radius: 50%;
            animation: pulseOrbit 3s infinite ease-in-out;
        }
        
        @keyframes rotateAtom {
            100% { transform: rotate(360deg); }
        }
        
        @keyframes pulseOrbit {
            0%, 100% { transform: scale(1); opacity: 0.7; }
            50% { transform: scale(1.1); opacity: 1; }
        }
        
        /* Typography */
        h1 {
            margin-bottom: 1.5rem;
            font-size: 2.2rem;
            font-weight: 600;
            color: var(--light);
            letter-spacing: 1px;
        }
        
        h1 i {
            margin-right: 10px;
            color: var(--accent);
        }
        
        p {
            opacity: 0.9;
            margin-bottom: 2.5rem;
            font-size: 1.1rem;
            line-height: 1.6;
            color: rgba(204, 214, 246, 0.8);
        }
        
        .brand {
            position: absolute;
            bottom: 2rem;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 0.9rem;
            opacity: 0.7;
            color: var(--accent);
            z-index: 1;
            letter-spacing: 1px;
        }
        
        /* Success Animation */
        .success-animation {
            display: none;
            text-align: center;
        }
        
        .checkmark {
            width: 80px;
            height: 80px;
            margin: 0 auto;
            position: relative;
        }
        
        .checkmark__circle {
            stroke-dasharray: 166;
            stroke-dashoffset: 166;
            stroke-width: 2;
            stroke-miterlimit: 10;
            stroke: var(--accent);
            fill: none;
            animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
        }
        
        .checkmark__check {
            transform-origin: 50% 50%;
            stroke-dasharray: 48;
            stroke-dashoffset: 48;
            stroke-width: 2;
            stroke-miterlimit: 10;
            stroke: var(--accent);
            fill: none;
            animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards;
        }
        
        @keyframes stroke {
            100% { stroke-dashoffset: 0; }
        }
        
        /* Data Transfer Animation */
        .data-transfer {
            position: absolute;
            width: 100%;
            height: 100%;
            z-index: 0;
            overflow: hidden;
        }
        
        .data-packet {
            position: absolute;
            width: 8px;
            height: 4px;
            background: var(--accent);
            border-radius: 2px;
            opacity: 0;
            animation: transferData linear infinite;
            box-shadow: 0 0 5px var(--accent);
        }
        
        @keyframes transferData {
            0% {
                transform: translateY(-10px) translateX(0);
                opacity: 0;
            }
            10% {
                opacity: 0.8;
            }
            90% {
                opacity: 0.8;
            }
            100% {
                transform: translateY(100vh) translateX(50px);
                opacity: 0;
            }
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="circuit-grid"></div>
    <div class="dna-strand" id="dnaStrand"></div>
    <div class="lab-icons" id="labIcons"></div>
    <div class="data-transfer" id="dataTransfer"></div>
    
    <div class="logout-container">
        <h1><i class="fas fa-sign-out-alt"></i> Session Termination</h1>
        <p>Securing lab environment... Finalizing data synchronization...</p>
        
        <div class="loading-spinner" id="spinner">
            <div class="atom">
                <div class="orbit" style="width: 100%; height: 100%;"></div>
                <div class="orbit" style="width: 70%; height: 70%; top: 15%; left: 15%; animation-delay: 0.5s;"></div>
                <div class="orbit" style="width: 40%; height: 40%; top: 30%; left: 30%; animation-delay: 1s;"></div>
                <div class="electron" style="transform: rotate(0deg) translate(40px);"></div>
                <div class="electron" style="transform: rotate(120deg) translate(40px);"></div>
                <div class="electron" style="transform: rotate(240deg) translate(40px);"></div>
            </div>
        </div>
        
        <div class="success-animation" id="successAnimation">
            <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
                <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
            </svg>
            <p>Logout sequence complete</p>
        </div>
    </div>
    
    <div class="brand">
        SRC Lab Automation System
    </div>

    <script>
        // Create DNA strands
        function createDNAStrands() {
            const container = document.getElementById('dnaStrand');
            const count = 5;
            const spacing = window.innerWidth / (count + 1);
            
            for (let i = 0; i < count; i++) {
                const dna = document.createElement('div');
                dna.classList.add('dna');
                dna.style.left = `${spacing * (i + 1)}px`;
                dna.style.animationDuration = `${30 + Math.random() * 20}s`;
                dna.style.animationDelay = `${Math.random() * 10}s`;
                
                // Create connections between nodes
                for (let j = 0; j < 10; j++) {
                    const node = document.createElement('div');
                    node.classList.add('dna-node');
                    node.style.position = 'absolute';
                    node.style.width = '10px';
                    node.style.height = '2px';
                    node.style.background = 'rgba(100, 255, 218, 0.5)';
                    node.style.left = '-5px';
                    node.style.top = `${j * 10}%`;
                    dna.appendChild(node);
                }
                
                container.appendChild(dna);
            }
        }
        
        // Create floating lab icons
        function createLabIcons() {
            const container = document.getElementById('labIcons');
            const icons = [
                'fa-flask', 'fa-microscope', 'fa-vial', 'fa-dna', 
                'fa-tablets', 'fa-prescription-bottle', 'fa-temperature-low',
                'fa-weight', 'fa-atom', 'fa-biohazard'
            ];
            const count = 15;
            
            for (let i = 0; i < count; i++) {
                const icon = document.createElement('i');
                icon.classList.add('fas', icons[Math.floor(Math.random() * icons.length)], 'lab-icon');
                
                // Random position
                icon.style.left = `${Math.random() * 100}vw`;
                icon.style.bottom = '-50px';
                
                // Random animation duration between 15s and 30s
                const duration = 15 + Math.random() * 15;
                icon.style.animationDuration = `${duration}s`;
                
                // Random delay
                icon.style.animationDelay = `${Math.random() * 5}s`;
                
                container.appendChild(icon);
            }
        }
        
        // Create data transfer animation
        function createDataTransfer() {
            const container = document.getElementById('dataTransfer');
            const count = 20;
            
            for (let i = 0; i < count; i++) {
                const packet = document.createElement('div');
                packet.classList.add('data-packet');
                
                // Random position
                packet.style.left = `${10 + Math.random() * 80}vw`;
                packet.style.top = '-10px';
                
                // Random animation duration between 3s and 6s
                const duration = 3 + Math.random() * 3;
                packet.style.animationDuration = `${duration}s`;
                
                // Random delay
                packet.style.animationDelay = `${Math.random() * 3}s`;
                
                // Random width
                packet.style.width = `${5 + Math.random() * 10}px`;
                
                container.appendChild(packet);
            }
        }
        
        // Show success animation
        function showSuccess() {
            const spinner = document.getElementById('spinner');
            const success = document.getElementById('successAnimation');
            
            spinner.style.display = 'none';
            success.style.display = 'block';
        }
        
        // Initialize
        document.addEventListener('DOMContentLoaded', () => {
            createDNAStrands();
            createLabIcons();
            createDataTransfer();
            
            // Show success after 2 seconds
            setTimeout(showSuccess, 2000);
            
            // Redirect after 3.5 seconds
            setTimeout(function() {
                window.location.href = "login.php";
            }, 3500);
        });
    </script>
</body>
</html>