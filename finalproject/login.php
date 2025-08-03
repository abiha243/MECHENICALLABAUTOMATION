<?php
session_start();

// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "final";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['username']) && isset($_POST['password'])) {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $conn->real_escape_string($_POST['password']);

    // Insert into database (Optional - logging purpose)
    $sql = "INSERT INTO logins (username, password, login_time) VALUES ('$username', '$password', NOW())";
    $conn->query($sql);

    // Store in session
    $_SESSION['username'] = $username;

    // Redirect to dashboard
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔬 MECH LAB CONTROL | Secure Access</title>
    <style>
        :root {
            --primary: #00f0ff;
            --secondary: #0066ff;
            --accent: #ff2d75;
            --dark: #050a1a;
            --darker: #020614;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Orbitron', 'Rajdhani', sans-serif;
        }
        
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700&family=Rajdhani:wght@400;500;600;700&display=swap');
        
        body {
            background-color: var(--darker);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            position: relative;
        }
        
        /* **Lab Circuit Board Background** */
        .circuit-board {
            position: absolute;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(0, 240, 255, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 240, 255, 0.05) 1px, transparent 1px),
                radial-gradient(circle at 30% 30%, rgba(0, 102, 255, 0.1) 0%, transparent 25%);
            background-size: 50px 50px;
            z-index: 1;
        }
        
        /* **Animated Data Streams (Like Lab Sensors)** */
        .data-stream {
            position: absolute;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(to right, transparent 45%, rgba(0, 240, 255, 0.2) 50%, transparent 55%);
            background-size: 200% 100%;
            animation: dataFlow 8s linear infinite;
            z-index: 2;
            opacity: 0.7;
        }
        
        @keyframes dataFlow {
            0% { background-position: 150% 0; }
            100% { background-position: -150% 0; }
        }
        
        /* **Mechanical Gears (Lab Machinery)** */
        .gear {
            position: absolute;
            width: 150px;
            height: 150px;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><path d="M50,15L55,25L65,25L60,35L65,45L55,50L55,60L45,60L45,50L35,45L40,35L35,25L45,25Z" fill="%2300f0ff" opacity="0.5"/></svg>');
            background-size: contain;
            animation: rotateGear 25s linear infinite;
            z-index: 3;
            filter: drop-shadow(0 0 10px var(--primary));
        }
        
        .gear-1 { top: 5%; left: 5%; width: 120px; height: 120px; animation-direction: reverse; }
        .gear-2 { bottom: 10%; right: 10%; width: 150px; height: 150px; }
        
        @keyframes rotateGear {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        /* **Floating Lab Particles (Like Chemical Reactions)** */
        .lab-particles {
            position: absolute;
            width: 100%;
            height: 100%;
            z-index: 4;
            overflow: hidden;
        }
        
        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background-color: var(--primary);
            border-radius: 50%;
            animation: float 8s linear infinite;
            filter: drop-shadow(0 0 5px var(--primary));
        }
        
        @keyframes float {
            0% { transform: translateY(0) translateX(0); opacity: 0; }
            10% { opacity: 0.8; }
            90% { opacity: 0.8; }
            100% { transform: translateY(-100vh) translateX(100px); opacity: 0; }
        }
        
        /* **Lab Terminal (Glass-Morphism Panel)** */
        .lab-terminal {
            background: rgba(5, 10, 25, 0.85);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 0 40px rgba(0, 102, 255, 0.3),
                        inset 0 0 15px rgba(0, 240, 255, 0.2);
            width: 450px;
            max-width: 90%;
            position: relative;
            z-index: 10;
            border: 1px solid rgba(0, 240, 255, 0.3);
            backdrop-filter: blur(8px);
            transition: all 0.3s;
        }
        
        .lab-terminal:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 50px rgba(0, 102, 255, 0.5),
                        inset 0 0 20px rgba(0, 240, 255, 0.3);
        }
        
        .terminal-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .terminal-icon {
            font-size: 50px;
            color: var(--primary);
            margin-bottom: 15px;
            text-shadow: 0 0 20px var(--primary);
            animation: pulse 2s infinite alternate;
        }
        
        @keyframes pulse {
            from { transform: scale(1); opacity: 0.8; }
            to { transform: scale(1.1); opacity: 1; }
        }
        
        .terminal-title {
            font-size: 32px;
            font-weight: 700;
            color: var(--primary);
            text-shadow: 0 0 15px var(--primary);
            letter-spacing: 2px;
            margin-bottom: 5px;
        }
        
        .terminal-subtitle {
            color: rgba(0, 240, 255, 0.7);
            font-size: 14px;
            letter-spacing: 1px;
        }
        
        /* **Lab Input Fields (Sci-Fi Style)** */
        .input-field {
            position: relative;
            margin-bottom: 30px;
        }
        
        .input-field input {
            width: 100%;
            padding: 15px 0;
            font-size: 16px;
            color: white;
            border: none;
            border-bottom: 2px solid rgba(0, 240, 255, 0.3);
            outline: none;
            background: transparent;
            transition: all 0.3s;
        }
        
        .input-field input:focus {
            border-bottom-color: var(--primary);
            box-shadow: 0 2px 0 var(--primary);
        }
        
        .input-field label {
            position: absolute;
            top: 15px;
            left: 0;
            font-size: 16px;
            color: rgba(0, 240, 255, 0.7);
            pointer-events: none;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .input-field input:focus ~ label,
        .input-field input:valid ~ label {
            top: -18px;
            left: 0;
            color: var(--primary);
            font-size: 12px;
            font-weight: 600;
            text-shadow: 0 0 10px var(--primary);
        }
        
        /* **Lab Access Button (Biometric Scan Style)** */
        .lab-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--secondary), var(--primary));
            border: none;
            border-radius: 6px;
            color: var(--dark);
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 5px 20px rgba(0, 102, 255, 0.4);
            z-index: 1;
        }
        
        .lab-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
            z-index: -1;
        }
        
        .lab-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(0, 240, 255, 0.6);
            color: white;
        }
        
        .lab-btn:hover::before {
            left: 100%;
        }
        
        /* **Lab Scanner Beam (Security Effect)** */
        .scanner-beam {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(to right, transparent, var(--primary), transparent);
            animation: scan 4s linear infinite;
            opacity: 0.7;
            z-index: 5;
        }
        
        @keyframes scan {
            0% { top: 0; opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { top: 100%; opacity: 0; }
        }
        
        /* **Responsive Design (Mobile & Tablet)** */
        @media (max-width: 768px) {
            .lab-terminal {
                padding: 30px;
            }
            
            .terminal-icon {
                font-size: 40px;
            }
            
            .terminal-title {
                font-size: 28px;
            }
        }
        
        @media (max-width: 480px) {
            .lab-terminal {
                padding: 25px 20px;
            }
            
            .terminal-title {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <!-- **Lab Background Elements** -->
    <div class="circuit-board"></div>
    <div class="data-stream"></div>
    
    <!-- **Mechanical Gears (Lab Machinery)** -->
    <div class="gear gear-1"></div>
    <div class="gear gear-2"></div>
    
    <!-- **Floating Lab Particles** -->
    <div class="lab-particles" id="particles"></div>
    
    <!-- **Scanner Beam (Security Effect)** -->
    <div class="scanner-beam"></div>
    
    <!-- **Lab Terminal (Login Panel)** -->
    <div class="lab-terminal">
        <div class="terminal-header">
            <div class="terminal-icon">
                <i class="fas fa-microscope"></i>
            </div>
            <h1 class="terminal-title">LAB CONTROL</h1>
            <p class="terminal-subtitle">Mechanical Automation System v5.0</p>
        </div>
        
        <form method="POST" action="">
            <div class="input-field">
                <input type="text" name="username" required>
                <label>Technician ID</label>
            </div>
            
            <div class="input-field">
                <input type="password" name="password" required>
                <label>Security Code</label>
            </div>
            
            <button type="submit" class="lab-btn">
                <i class="fas fa-fingerprint"></i> Initiate Access
            </button>
        </form>
    </div>

    <!-- **Font Awesome Icons** -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    
    <!-- **Particle Animation Script** -->
    <script>
        // Create floating lab particles
        function createParticles() {
            const container = document.getElementById('particles');
            const count = 50;
            
            for (let i = 0; i < count; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.top = `${Math.random() * 100}%`;
                particle.style.width = `${Math.random() * 4 + 2}px`;
                particle.style.height = particle.style.width;
                particle.style.animationDuration = `${Math.random() * 8 + 4}s`;
                particle.style.animationDelay = `${Math.random() * 5}s`;
                particle.style.opacity = Math.random() * 0.7 + 0.3;
                
                container.appendChild(particle);
            }
        }
        
        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            createParticles();
        });
    </script>
</body>
</html>
<?php
// Close connection
$conn->close();
?>