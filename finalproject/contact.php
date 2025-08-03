<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "final";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create contacts table if not exists
$conn->query("CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    institution VARCHAR(100),
    department VARCHAR(100),
    inquiry_type VARCHAR(50) NOT NULL,
    priority VARCHAR(20) NOT NULL,
    message TEXT NOT NULL,
    contact_method VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('new', 'in_progress', 'resolved') DEFAULT 'new'
)");

// Initialize variables
$successMessage = '';
$errorMessage = '';

// Process form when submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $institution = $conn->real_escape_string($_POST['institution']);
    $department = $conn->real_escape_string($_POST['department']);
    $inquiry_type = $conn->real_escape_string($_POST['inquiry_type']);
    $priority = $conn->real_escape_string($_POST['priority']);
    $message = $conn->real_escape_string($_POST['message']);
    $contact_method = $conn->real_escape_string($_POST['contact_method']);
    
    // Validate required fields
    if (empty($name) || empty($email) || empty($inquiry_type) || empty($message)) {
        $errorMessage = "Please fill all required fields";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = "Invalid email format";
    } else {
        // Insert using prepared statement
        $stmt = $conn->prepare("INSERT INTO contacts (name, email, phone, institution, department, inquiry_type, priority, message, contact_method) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssss", $name, $email, $phone, $institution, $department, $inquiry_type, $priority, $message, $contact_method);
        
        if ($stmt->execute()) {
            $successMessage = "Thank you! Your message has been sent successfully.";
            // Clear form
            $_POST = array();
        } else {
            $errorMessage = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advanced Lab Connect | Research Contact Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #3f37c9;
            --accent: #4895ef;
            --dark: #1a1a2e;
            --darker: #16213e;
            --light: #f8f9fa;
            --lighter: #ffffff;
            --success: #4cc9f0;
            --error: #f72585;
            --warning: #f8961e;
            --card-bg: rgba(255, 255, 255, 0.05);
            --card-border: rgba(255, 255, 255, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        body {
            background-color: var(--darker);
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(67, 97, 238, 0.15) 0%, transparent 30%),
                radial-gradient(circle at 90% 80%, rgba(63, 55, 201, 0.15) 0%, transparent 30%);
            color: var(--light);
            min-height: 100vh;
            line-height: 1.6;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        /* Left Panel */
        .info-panel {
            padding: 3rem;
            border-radius: 20px;
            background: linear-gradient(135deg, var(--primary-dark), var(--darker));
            position: relative;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        .info-panel::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: 
                radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%),
                url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><path d="M30,30 L70,30 L70,70 L30,70 Z" fill="none" stroke="white" stroke-width="0.3" opacity="0.1"/></svg>');
            background-size: 100px 100px;
            transform: rotate(15deg);
            z-index: 0;
        }

        .panel-content {
            position: relative;
            z-index: 1;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--card-border);
        }

        .logo-icon i {
            font-size: 1.5rem;
            color: var(--lighter);
        }

        .logo-text {
            font-size: 1.8rem;
            font-weight: 600;
            background: linear-gradient(to right, var(--lighter), #e0e0e0);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .panel-title {
            font-size: 2.8rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            background: linear-gradient(to right, var(--lighter), #d1d1d1);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .panel-description {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 3rem;
            line-height: 1.7;
        }

        .features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        .feature-card {
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border: 1px solid var(--card-border);
            border-radius: 15px;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            background: rgba(67, 97, 238, 0.2);
        }

        .feature-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .feature-icon i {
            color: white;
            font-size: 1.2rem;
        }

        .feature-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .feature-desc {
            font-size: 0.9rem;
            opacity: 0.8;
        }

        /* Right Panel - Form */
        .form-panel {
            background: var(--lighter);
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .form-header {
            margin-bottom: 2.5rem;
        }

        .form-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }

        .form-subtitle {
            color: #6b7280;
            font-size: 1rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--dark);
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 1rem 1.2rem;
            background: #f8f9fa;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
            background: white;
        }

        .form-select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1em;
        }

        .radio-group {
            display: flex;
            gap: 1.5rem;
            margin-top: 0.5rem;
        }

        .radio-option {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .submit-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }

        /* Messages */
        .alert {
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.95rem;
            animation: fadeIn 0.3s ease-out;
        }

        .alert-success {
            background: linear-gradient(to right, var(--success), #3a86ff);
            color: white;
        }

        .alert-error {
            background: linear-gradient(to right, var(--error), #f72585);
            color: white;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .container {
                grid-template-columns: 1fr;
            }
            
            .info-panel {
                padding: 2rem;
            }
            
            .panel-title {
                font-size: 2.2rem;
            }
        }

        @media (max-width: 768px) {
            .features {
                grid-template-columns: 1fr;
            }
            
            .form-panel {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Left Panel - Information -->
        <div class="info-panel">
            <div class="panel-content">
                <div class="logo">
                    <div class="logo-icon">
                        <i class="fas fa-microscope"></i>
                    </div>
                    <div class="logo-text">LabConnect Pro</div>
                </div>
                
                <h1 class="panel-title">Connect With Our Research Experts</h1>
                <p class="panel-description">
                    Reach out to our team of laboratory specialists for technical support, 
                    equipment inquiries, or research collaboration opportunities. We're 
                    committed to advancing scientific discovery together.
                </p>
                
                <div class="features">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h3 class="feature-title">24/7 Technical Support</h3>
                        <p class="feature-desc">Dedicated assistance whenever you need it</p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-flask"></i>
                        </div>
                        <h3 class="feature-title">Expert Consultation</h3>
                        <p class="feature-desc">PhD-level scientists ready to help</p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <h3 class="feature-title">Rapid Response</h3>
                        <p class="feature-desc">Guaranteed reply within 2 hours</p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3 class="feature-title">Secure Communication</h3>
                        <p class="feature-desc">End-to-end encrypted data transfer</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Panel - Form -->
        <div class="form-panel">
            <div class="form-header">
                <h2 class="form-title">Contact Our Lab</h2>
                <p class="form-subtitle">Fill out the form and our team will respond promptly</p>
            </div>
            
            <!-- Display messages -->
            <?php if (!empty($successMessage)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $successMessage; ?>
                </div>
            <?php elseif (!empty($errorMessage)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $errorMessage; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                <div class="form-group">
                    <label for="name" class="form-label">Full Name *</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Dr. Sarah Chen" 
                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="email" class="form-label">Email Address *</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="sarah.chen@research.edu" 
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="tel" id="phone" name="phone" class="form-control" placeholder="+1 (555) 123-4567" 
                           value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="institution" class="form-label">Institution/Organization</label>
                    <input type="text" id="institution" name="institution" class="form-control" placeholder="Stanford University" 
                           value="<?php echo isset($_POST['institution']) ? htmlspecialchars($_POST['institution']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="department" class="form-label">Department</label>
                    <input type="text" id="department" name="department" class="form-control" placeholder="Molecular Biology" 
                           value="<?php echo isset($_POST['department']) ? htmlspecialchars($_POST['department']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="inquiry_type" class="form-label">Inquiry Type *</label>
                    <select id="inquiry_type" name="inquiry_type" class="form-control form-select" required>
                        <option value="" disabled selected>Select inquiry type</option>
                        <option value="Technical Support" <?php echo (isset($_POST['inquiry_type']) && $_POST['inquiry_type'] == 'Technical Support') ? 'selected' : ''; ?>>Technical Support</option>
                        <option value="Equipment Inquiry" <?php echo (isset($_POST['inquiry_type']) && $_POST['inquiry_type'] == 'Equipment Inquiry') ? 'selected' : ''; ?>>Equipment Inquiry</option>
                        <option value="Research Collaboration" <?php echo (isset($_POST['inquiry_type']) && $_POST['inquiry_type'] == 'Research Collaboration') ? 'selected' : ''; ?>>Research Collaboration</option>
                        <option value="Training Request" <?php echo (isset($_POST['inquiry_type']) && $_POST['inquiry_type'] == 'Training Request') ? 'selected' : ''; ?>>Training Request</option>
                        <option value="Other" <?php echo (isset($_POST['inquiry_type']) && $_POST['inquiry_type'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="priority" class="form-label">Priority Level</label>
                    <select id="priority" name="priority" class="form-control form-select">
                        <option value="Low" <?php echo (isset($_POST['priority']) && $_POST['priority'] == 'Low') ? 'selected' : ''; ?>>Low</option>
                        <option value="Medium" <?php echo (isset($_POST['priority']) && $_POST['priority'] == 'Medium') ? 'selected' : 'selected'; ?>>Medium</option>
                        <option value="High" <?php echo (isset($_POST['priority']) && $_POST['priority'] == 'High') ? 'selected' : ''; ?>>High</option>
                        <option value="Critical" <?php echo (isset($_POST['priority']) && $_POST['priority'] == 'Critical') ? 'selected' : ''; ?>>Critical (24hr response)</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="message" class="form-label">Your Message *</label>
                    <textarea id="message" name="message" class="form-control" placeholder="Please describe your inquiry in detail..." required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Preferred Contact Method *</label>
                    <div class="radio-group">
                        <label class="radio-option">
<input type="radio" name="contact_method" value="email" <?php echo (!isset($_POST['contact_method']) || (isset($_POST['contact_method']) && $_POST['contact_method'] == 'email')) ? 'checked' : ''; ?>>
        Email
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="contact_method" value="phone" <?php echo (isset($_POST['contact_method']) && $_POST['contact_method'] == 'phone') ? 'checked' : ''; ?>>
                            Phone
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="contact_method" value="video" <?php echo (isset($_POST['contact_method']) && $_POST['contact_method'] == 'video') ? 'checked' : ''; ?>>
                            Video Call
                        </label>
                    </div>
                </div>
                
                <button type="submit" class="submit-btn">
                    <i class="fas fa-paper-plane"></i> Send Message
                </button>
            </form>
        </div>
    </div>
</body>
</html>