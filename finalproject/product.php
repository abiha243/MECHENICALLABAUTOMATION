<?php
if (session_status() === PHP_SESSION_NONE) session_start();

// DB Connection
$conn = new mysqli("localhost", "root", "", "final");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$successMessage = '';
$errorMessage = '';

// Add Product
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product_name'])) {
    $name = $conn->real_escape_string($_POST['product_name']);
    $type = $conn->real_escape_string($_POST['product_type']);
    $model = $conn->real_escape_string($_POST['model']);
    $manufacturer = $conn->real_escape_string($_POST['manufacturer']);
    $imageName = 'default.jpg';

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $allowed = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($_FILES['image']['type'], $allowed)) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imageName = uniqid() . "." . $ext;
            $path = "uploads/" . $imageName;
            if (!file_exists("uploads")) mkdir("uploads", 0755, true);
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $path)) {
                $errorMessage = "Failed to upload image.";
                $imageName = 'default.jpg';
            }
        } else {
            $errorMessage = "Invalid image type. Only JPG, PNG, GIF allowed.";
        }
    }

    if (empty($errorMessage)) {
        $stmt = $conn->prepare("INSERT INTO products (name, type, model, manufacturer, image) VALUES (?, ?, ?, ?, ?)");
        if ($stmt === false) {
            $errorMessage = "Database error: " . $conn->error;
        } else {
            $stmt->bind_param("sssss", $name, $type, $model, $manufacturer, $imageName);
            if ($stmt->execute()) {
                $successMessage = "Product added successfully!";
            } else {
                $errorMessage = "Error saving product: " . $stmt->error;
                if ($imageName !== 'default.jpg' && file_exists("uploads/" . $imageName)) {
                    unlink("uploads/" . $imageName);
                }
            }
            $stmt->close();
        }
    }
}

$products = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Products - SRC Lab</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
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
      margin-left: 280px;
      padding: 2rem;
      width: calc(100% - 280px);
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
      <a href="product.php" class="active"><i class="fas fa-box-open"></i> Products</a>
      <a href="department.php"><i class="fas fa-building"></i> Departments</a>
      <a href="aboutus.php"><i class="fas fa-info-circle"></i> About Us</a>
      <a href="contact.php"><i class="fas fa-envelope"></i> Contact Us</a>
      <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
  </div>

  <!-- Main Content -->
  <div class="main">
    <button class="menu-toggle" id="menuToggle">
      <i class="fas fa-bars"></i>
    </button>
    
    <div class="page-header">
      <h1><i class="fas fa-boxes"></i> Product Management</h1>
    </div>
    
    <!-- Success/Error Messages -->
    <?php if (!empty($successMessage)): ?>
      <div class="alert alert-success fade-in">
        <?php echo $successMessage; ?>
      </div>
    <?php endif; ?>
    
    <?php if (!empty($errorMessage)): ?>
      <div class="alert alert-danger fade-in">
        <?php echo $errorMessage; ?>
      </div>
    <?php endif; ?>
    
    <!-- Add New Product Card -->
    <div class="card fade-in">
      <div class="card-header">
        <h2><i class="fas fa-plus-circle"></i> Add New Product</h2>
      </div>
      <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
          <div class="form-group">
            <label for="product_name">Product Name</label>
            <input type="text" class="form-control" id="product_name" name="product_name" required>
          </div>
          
          <div class="form-group">
            <label for="product_type">Product Type</label>
            <input type="text" class="form-control" id="product_type" name="product_type" required>
          </div>
          
          <div class="form-group">
            <label for="model">Model</label>
            <input type="text" class="form-control" id="model" name="model" required>
          </div>
          
          <div class="form-group">
            <label for="manufacturer">Manufacturer</label>
            <input type="text" class="form-control" id="manufacturer" name="manufacturer" required>
          </div>
          
          <div class="form-group">
            <label>Upload Product Image</label>
            <div class="file-upload">
              <label class="file-upload-btn">
                <i class="fas fa-cloud-upload-alt"></i> Choose Image File
                <input type="file" class="file-upload-input" name="image" accept="image/*">
              </label>
              <div class="file-upload-name" id="fileName">No file chosen</div>
            </div>
          </div>
          
          <button type="submit" class="btn btn-block">
            <i class="fas fa-save"></i> Save Product
          </button>
        </form>
      </div>
    </div>
    
    <!-- Products Table Card -->
    <div class="card fade-in">
      <div class="card-header">
        <h2><i class="fas fa-table"></i> Product List</h2>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Type</th>
                <th>Model</th>
                <th>Manufacturer</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($products && $products->num_rows > 0): ?>
                <?php while ($row = $products->fetch_assoc()): ?>
                <tr>
                  <td>
                    <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" 
                         class="thumbnail" 
                         onerror="this.src='uploads/default.jpg';" 
                         alt="<?php echo htmlspecialchars($row['name']); ?>">
                  </td>
                  <td><?php echo htmlspecialchars($row['name']); ?></td>
                  <td><?php echo htmlspecialchars($row['type']); ?></td>
                  <td><?php echo htmlspecialchars($row['model']); ?></td>
                  <td><?php echo htmlspecialchars($row['manufacturer']); ?></td>
                  <td>
                    <button class="btn btn-sm btn-outline-primary" title="Edit">
                      <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" title="Delete">
                      <i class="fas fa-trash"></i>
                    </button>
                  </td>
                </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr>
                  <td colspan="6" style="text-align: center;">No products found</td>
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
</script>
</body>
</html>