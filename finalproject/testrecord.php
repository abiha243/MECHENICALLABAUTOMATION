<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection with improved error handling
$conn = new mysqli("localhost", "root", "", "final");
if ($conn->connect_error) {
    die("<div class='alert alert-danger'>Database connection failed: " . $conn->connect_error . "</div>");
}

// Initialize variables
$successMessage = '';
$errorMessage = '';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product'])) {
    // Validate required fields
    if (empty($_POST['product']) || empty($_POST['result']) || empty($_POST['date'])) {
        $errorMessage = "All fields are required!";
    } else {
        // Sanitize inputs
        $product = $conn->real_escape_string($_POST['product']);
        $result = $conn->real_escape_string($_POST['result']);
        $date = $conn->real_escape_string($_POST['date']);
        $imageName = 'default.jpg'; // Default image
        
        // File upload handling
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $targetDir = "uploads/";
            
            // Create uploads directory if it doesn't exist
            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            
            // Validate image
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            $fileType = $_FILES['image']['type'];
            
            if (in_array($fileType, $allowedTypes)) {
                // Generate unique filename
                $fileExt = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $imageName = uniqid() . '.' . $fileExt;
                $targetPath = $targetDir . $imageName;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                    // File uploaded successfully
                } else {
                    $errorMessage = "Failed to upload image file.";
                }
            } else {
                $errorMessage = "Only JPG, PNG, and GIF files are allowed.";
            }
        }
        
        // Only proceed if no errors
        if (empty($errorMessage)) {
            // Prepared statement for security
            $stmt = $conn->prepare("INSERT INTO tests (product_name, test_result, test_date, image) VALUES (?, ?, ?, ?)");
            if ($stmt === false) {
                $errorMessage = "Prepare failed: " . $conn->error;
            } else {
                $stmt->bind_param("ssss", $product, $result, $date, $imageName);
                
                if ($stmt->execute()) {
                    $successMessage = "Test record added successfully!";
                    // Reset form values
                    $_POST = array();
                } else {
                    $errorMessage = "Error saving record: " . $stmt->error;
                    // Remove uploaded file if DB insert failed
                    if ($imageName !== 'default.jpg' && file_exists($targetPath)) {
                        unlink($targetPath);
                    }
                }
                $stmt->close();
            }
        }
    }
}

// Fetch records with error handling
$records = $conn->query("SELECT * FROM tests ORDER BY test_date DESC");
if (!$records) {
    $errorMessage = "Error fetching records: " . $conn->error;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mechanical Lab - Test Records</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary: #1e3c72;
      --secondary: #2a5298;
      --accent: #4a6baf;
      --light: #f8f9fa;
      --dark: #212529;
      --success: #28a745;
      --danger: #dc3545;
      --warning: #ffc107;
      --info: #17a2b8;
      --border-radius: 8px;
      --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      --transition: all 0.3s ease;
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Segoe UI', 'Roboto', sans-serif;
      background-color: #f5f7fa;
      color: var(--dark);
      line-height: 1.6;
    }
    
    .container {
      display: flex;
      min-height: 100vh;
    }
    
    /* Sidebar Styles */
   .sidebar {
      width: 280px;
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      color: white;
      padding: 2rem 0;
      position: fixed;
      top: 0;
      left: 0;
      bottom: 0;
      display: flex;
      flex-direction: column;
      z-index: 1000;
      box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
      transition: var(--transition);
    }
    
    .sidebar-header {
      text-align: center;
      padding: 0 2rem 2rem;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .sidebar-header h2 {
      font-size: 1.5rem;
      margin-bottom: 0.5rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
    }
    
    .sidebar-nav {
      flex: 1;
      overflow-y: auto;
      padding: 1.5rem 0;
    }
    
    .sidebar-nav a {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      color: rgba(255, 255, 255, 0.9);
      text-decoration: none;
      padding: 0.75rem 2rem;
      margin: 0.25rem 1rem;
      transition: var(--transition);
      font-weight: 500;
      border-radius: var(--border-radius);
      border-left: 3px solid transparent;
    }
    
    .sidebar-nav a:hover, 
    .sidebar-nav a.active {
      background: rgba(255, 255, 255, 0.1);
      color: white;
      border-left-color: var(--accent);
      transform: translateX(5px);
    }
    
    .sidebar-nav i {
      width: 24px;
      text-align: center;
      font-size: 1.1rem;
    }
    
    /* Main Content Styles */
    .main {
      margin-left: 260px;
      padding: 2rem;
      width: calc(100% - 260px);
      transition: var(--transition);
    }
    
    .page-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 2rem;
      padding-bottom: 1rem;
      border-bottom: 1px solid #e0e0e0;
    }
    
    .page-header h1 {
      color: var(--primary);
      font-size: 1.75rem;
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }
    
    /* Card Styles */
    .card {
      background: white;
      border-radius: var(--border-radius);
      box-shadow: var(--box-shadow);
      padding: 1.5rem;
      margin-bottom: 2rem;
    }
    
    .card-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
      padding-bottom: 0.75rem;
      border-bottom: 1px solid #eee;
    }
    
    .card-header h2 {
      font-size: 1.25rem;
      color: var(--primary);
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    /* Form Styles */
    .form-group {
      margin-bottom: 1.25rem;
    }
    
    .form-group label {
      display: block;
      margin-bottom: 0.5rem;
      font-weight: 500;
      color: var(--dark);
    }
    
    .form-control {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 1px solid #ddd;
      border-radius: var(--border-radius);
      font-size: 1rem;
      transition: var(--transition);
    }
    
    .form-control:focus {
      outline: none;
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(74, 107, 175, 0.2);
    }
    
    select.form-control {
      appearance: none;
      background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
      background-repeat: no-repeat;
      background-position: right 1rem center;
      background-size: 1em;
    }
    
    .file-upload {
      position: relative;
      overflow: hidden;
      display: inline-block;
      width: 100%;
    }
    
    .file-upload-btn {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 1px dashed #ccc;
      border-radius: var(--border-radius);
      background-color: #f8f9fa;
      text-align: center;
      cursor: pointer;
      transition: var(--transition);
    }
    
    .file-upload-btn:hover {
      border-color: var(--accent);
      background-color: #f0f4ff;
    }
    
    .file-upload-input {
      position: absolute;
      left: 0;
      top: 0;
      opacity: 0;
      width: 100%;
      height: 100%;
      cursor: pointer;
    }
    
    .file-upload-name {
      margin-top: 0.5rem;
      font-size: 0.875rem;
      color: #666;
    }
    
    .btn {
      display: inline-block;
      padding: 0.75rem 1.5rem;
      border: none;
      border-radius: var(--border-radius);
      background-color: var(--primary);
      color: white;
      font-size: 1rem;
      font-weight: 500;
      cursor: pointer;
      transition: var(--transition);
      text-align: center;
    }
    
    .btn:hover {
      background-color: var(--secondary);
      transform: translateY(-2px);
    }
    
    .btn-block {
      display: block;
      width: 100%;
    }
    
    /* Table Styles */
    .table-responsive {
      overflow-x: auto;
    }
    
    .table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: var(--border-radius);
      overflow: hidden;
      box-shadow: var(--box-shadow);
    }
    
    .table th {
      background-color: var(--primary);
      color: white;
      padding: 1rem;
      text-align: left;
      font-weight: 500;
    }
    
    .table td {
      padding: 1rem;
      border-bottom: 1px solid #eee;
      vertical-align: middle;
    }
    
    .table tr:last-child td {
      border-bottom: none;
    }
    
    .table tr:hover td {
      background-color: #f8f9fa;
    }
    
    .thumbnail {
      width: 60px;
      height: 60px;
      object-fit: cover;
      border-radius: 4px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    
    .badge {
      display: inline-block;
      padding: 0.35em 0.65em;
      font-size: 0.75em;
      font-weight: 700;
      line-height: 1;
      text-align: center;
      white-space: nowrap;
      vertical-align: baseline;
      border-radius: 0.25rem;
    }
    
    .badge-success {
      background-color: var(--success);
      color: white;
    }
    
    .badge-danger {
      background-color: var(--danger);
      color: white;
    }
    
    .badge-warning {
      background-color: var(--warning);
      color: var(--dark);
    }
    
    /* Alert Messages */
    .alert {
      padding: 1rem;
      margin-bottom: 1.5rem;
      border-radius: var(--border-radius);
      position: relative;
    }
    
    .alert-success {
      background-color: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
    }
    
    .alert-danger {
      background-color: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
    }
    
    /* Responsive Styles */
    @media (max-width: 992px) {
      .sidebar {
        transform: translateX(-100%);
      }
      
      .sidebar.active {
        transform: translateX(0);
      }
      
      .main {
        margin-left: 0;
        width: 100%;
      }
      
      .menu-toggle {
        display: block !important;
      }
    }
    
    @media (max-width: 768px) {
      .main {
        padding: 1rem;
      }
      
      .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
      }
    }
    
    /* Menu Toggle Button */
    .menu-toggle {
      display: none;
      background: none;
      border: none;
      font-size: 1.5rem;
      color: var(--primary);
      cursor: pointer;
      padding: 0.5rem;
    }
    
    /* Animation */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    .fade-in {
      animation: fadeIn 0.3s ease-out forwards;
    }
  </style>
</head>
<body>

<div class="container">
  <!-- Sidebar -->
  <div class="sidebar">
    <div class="sidebar-header">
      <h2><i class="fas fa-cogs"></i> SRC Lab</h2>
    </div>
    <nav class="sidebar-nav">
      <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
      <a href="testrecord.php"><i class="fas fa-flask"></i> Test Records</a>
      <a href="product.php"><i class="fas fa-box-open"></i> Products</a>
      <a href="department.php" class="active"><i class="fas fa-building"></i> Departments</a>
      <a href="aboutus.php"><i class="fas fa-info-circle"></i> About Us</a>
      <a href="contact.php" class="active"><i class="fas fa-info-circle"></i> contact Us</a>
      <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
  </div>

  <!-- Main Content -->
  <div class="main">
    <button class="menu-toggle" id="menuToggle">
      <i class="fas fa-bars"></i>
    </button>
    
    <div class="page-header">
      <h1><i class="fas fa-clipboard-list"></i> Test Records Management</h1>
    </div>
    
   
    
    <!-- Add New Test Record Card -->
    <div class="card fade-in">
      <div class="card-header">
        <h2><i class="fas fa-plus-circle"></i> Add New Test Record</h2>
      </div>
      <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
          <div class="form-group">
            <label for="product">Product Name</label>
            <select class="form-control" id="product" name="product" required>
              <option value="">-- Select Product --</option>
              <option value="Motor">Motor</option>
              <option value="Fan Blade">Fan Blade</option>
              <option value="Inverter">Inverter</option>
              <option value="Capacitor">Capacitor</option>
              <option value="Generator">Generator</option>
            </select>
          </div>
          
          <div class="form-group">
            <label for="result">Test Result</label>
            <input type="text" class="form-control" id="result" name="result" 
                   placeholder="Enter result (e.g., Pass, Fail, 85%)" required>
          </div>
          
          <div class="form-group">
            <label for="date">Test Date</label>
            <input type="date" class="form-control" id="date" name="date" required>
          </div>
          
          <div class="form-group">
            <label>Upload Product Image</label>
            <div class="file-upload">
              <label class="file-upload-btn">
                <i class="fas fa-cloud-upload-alt"></i> Choose Image File
                <input type="file" class="file-upload-input" name="image" accept="image/*" required>
              </label>
              <div class="file-upload-name" id="fileName">No file chosen</div>
            </div>
          </div>
          
          <button type="submit" class="btn btn-block">
            <i class="fas fa-save"></i> Save Record
          </button>
        </form>
      </div>
    </div>
    
    <!-- Test Records Table Card -->
    <div class="card fade-in">
      <div class="card-header">
        <h2><i class="fas fa-table"></i> Test Records</h2>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th>Image</th>
                <th>Product</th>
                <th>Result</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($records && $records->num_rows > 0): ?>
                <?php while ($row = $records->fetch_assoc()): ?>
                <tr>
                  <td>
                    <img src="uploads/<?php echo htmlspecialchars($row['image'] ?? 'default.jpg'); ?>" 
                         class="thumbnail" 
                         onerror="this.src='uploads/default.jpg';" 
                         alt="<?php echo htmlspecialchars($row['product_name']); ?>">
                  </td>
                  <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                  <td>
                    <?php 
                    $result = htmlspecialchars($row['test_result']);
                    if (strtolower($result) === 'pass') {
                        echo '<span class="badge badge-success">'.$result.'</span>';
                    } elseif (strtolower($result) === 'fail') {
                        echo '<span class="badge badge-danger">'.$result.'</span>';
                    } elseif (is_numeric(str_replace('%', '', $result))) {
                        $percentage = (float)str_replace('%', '', $result);
                        if ($percentage >= 80) {
                            echo '<span class="badge badge-success">'.$result.'</span>';
                        } elseif ($percentage >= 50) {
                            echo '<span class="badge badge-warning">'.$result.'</span>';
                        } else {
                            echo '<span class="badge badge-danger">'.$result.'</span>';
                        }
                    } else {
                        echo $result;
                    }
                    ?>
                  </td>
                  <td><?php echo htmlspecialchars($row['test_date']); ?></td>
                </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr>
                  <td colspan="4" style="text-align: center;">No test records found</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  // Menu toggle for mobile
  document.getElementById('menuToggle').addEventListener('click', function() {
    document.querySelector('.sidebar').classList.toggle('active');
  });
  
  // Show selected file name
  document.querySelector('.file-upload-input').addEventListener('change', function(e) {
    const fileName = e.target.files[0] ? e.target.files[0].name : 'No file chosen';
    document.getElementById('fileName').textContent = fileName;
  });
  
  // Set today's date as default
  document.getElementById('date').valueAsDate = new Date();
</script>

</body>
</html>