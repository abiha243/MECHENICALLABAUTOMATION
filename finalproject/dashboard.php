<?php
$product_names = ["Motor", "Capacitor", "Generator", "Inverter", "Wiring Kit", "Relay Switch", "Fan Blade", "Voltage Stabilizer"];
$test_counts = [25, 40, 18, 30, 12, 20, 16, 28];
$pass_rates = [90, 75, 85, 60, 88, 70, 65, 78];
$recent_tests = [
    ["Motor", "Pass", "2023-06-15", "90%"],
    ["Capacitor", "Fail", "2023-06-14", "75%"],
    ["Generator", "Pass", "2023-06-14", "85%"],
    ["Inverter", "Pass", "2023-06-13", "60%"],
    ["Wiring Kit", "Pass", "2023-06-12", "88%"]
];

// Calculate statistics
$total_products = count($product_names);
$total_tests = array_sum($test_counts);
$avg_pass_rate = round(array_sum($pass_rates)/count($pass_rates));
$pending_tests = 14;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard - SRC Mechanical Lab</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
  <style>
    :root {
      --primary: #1e3c72;
      --primary-light: #4a6baf;
      --secondary: #2a5298;
      --accent: #4a6baf;
      --success: #28a745;
      --danger: #dc3545;
      --warning: #ffc107;
      --info: #17a2b8;
      --light: #f8f9fa;
      --dark: #212529;
      --gray: #6c757d;
      --light-gray: #e9ecef;
      --border-radius: 12px;
      --box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
      --box-shadow-hover: 0 15px 35px rgba(0, 0, 0, 0.15);
      --transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
      --gradient: linear-gradient(135deg, var(--primary), var(--secondary));
      --gradient-hover: linear-gradient(135deg, var(--primary-light), var(--secondary));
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
      overflow-x: hidden;
    }
    
    .container {
      display: flex;
      min-height: 100vh;
    }
    
    /* Sidebar Styles */
    .sidebar {
      width: 280px;
      background: var(--gradient);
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
      transform: translateX(0);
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
      color: white;
      border-left-color: white;
      background: rgba(255, 255, 255, 0.1);
      transform: translateX(5px);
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
      border-bottom: 1px solid rgba(0, 0, 0, 0.1);
    }
    
    .page-header h1 {
      color: var(--primary);
      font-size: 1.75rem;
      display: flex;
      align-items: center;
      gap: 0.75rem;
      font-weight: 700;
    }
    
    .page-header .date {
      color: var(--gray);
      font-weight: 500;
      background: var(--light-gray);
      padding: 0.5rem 1rem;
      border-radius: 50px;
      font-size: 0.9rem;
    }
    
    /* Card Styles */
    .card-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2rem;
    }
    
    .card {
      background: white;
      border-radius: var(--border-radius);
      box-shadow: var(--box-shadow);
      padding: 1.5rem;
      transition: var(--transition);
      position: relative;
      overflow: hidden;
      border: none;
    }
    
    .card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 5px;
      background: var(--primary);
    }
    
    .card:hover {
      transform: translateY(-5px);
      box-shadow: var(--box-shadow-hover);
    }
    
    .card:hover::before {
      height: 8px;
      background: var(--primary-light);
    }
    
    .card-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1rem;
    }
    
    .card-header h3 {
      color: var(--primary);
      font-size: 1rem;
      font-weight: 600;
      text-transform: uppercase;
    }
    
    .card-header .icon {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: rgba(74, 107, 175, 0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--accent);
    }
    
    .card-body {
      margin-top: 1rem;
    }
    
    .card-value {
      font-size: 2.2rem;
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 0.5rem;
    }
    
    .card-change {
      display: flex;
      align-items: center;
      font-size: 0.875rem;
      color: var(--gray);
      gap: 0.5rem;
    }
    
    .card-change.positive {
      color: var(--success);
    }
    
    .card-change.negative {
      color: var(--danger);
    }
    
    /* Chart Containers */
    .chart-container {
      background: white;
      border-radius: var(--border-radius);
      box-shadow: var(--box-shadow);
      padding: 1.5rem;
      margin-bottom: 2rem;
    }
    
    .chart-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
    }
    
    .chart-header h2 {
      font-size: 1.25rem;
      color: var(--primary);
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    /* Recent Tests Table */
    .recent-tests {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: var(--border-radius);
      overflow: hidden;
      box-shadow: var(--box-shadow);
    }
    
    .recent-tests th {
      background-color: var(--primary);
      color: white;
      padding: 1rem;
      text-align: left;
      font-weight: 500;
    }
    
    .recent-tests td {
      padding: 1rem;
      border-bottom: 1px solid #eee;
    }
    
    .recent-tests tr:last-child td {
      border-bottom: none;
    }
    
    .recent-tests tr:hover td {
      background-color: #f8f9fa;
    }
    
    .status-badge {
      display: inline-block;
      padding: 0.35em 0.65em;
      font-size: 0.75em;
      font-weight: 700;
      line-height: 1;
      text-align: center;
      white-space: nowrap;
      vertical-align: baseline;
      border-radius: 50px;
    }
    
    .status-pass {
      background-color: #d4edda;
      color: #155724;
    }
    
    .status-fail {
      background-color: #f8d7da;
      color: #721c24;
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
      
      .card-grid {
        grid-template-columns: 1fr;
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
      position: fixed;
      top: 1rem;
      left: 1rem;
      z-index: 999;
      background: white;
      border-radius: 50%;
      width: 40px;
      height: 40px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    /* Animations */
    .animate-delay-1 { animation-delay: 0.1s !important; }
    .animate-delay-2 { animation-delay: 0.2s !important; }
    .animate-delay-3 { animation-delay: 0.3s !important; }
    .animate-delay-4 { animation-delay: 0.4s !important; }
    
    /* Tooltip */
    .tooltip {
      position: relative;
      display: inline-block;
    }
    
    .tooltip .tooltiptext {
      visibility: hidden;
      width: 120px;
      background-color: var(--dark);
      color: #fff;
      text-align: center;
      border-radius: 6px;
      padding: 5px;
      position: absolute;
      z-index: 1;
      bottom: 125%;
      left: 50%;
      transform: translateX(-50%);
      opacity: 0;
      transition: opacity 0.3s;
    }
    
    .tooltip:hover .tooltiptext {
      visibility: visible;
      opacity: 1;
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
      <a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
      <a href="testrecord.php"><i class="fas fa-flask"></i> Test Records</a>
      <a href="product.php"><i class="fas fa-box-open"></i> Products</a>
      <a href="departments.php"><i class="fas fa-building"></i> Departments</a>
      <!-- <a href="aboutus.php"><i class="fas fa-info-circle"></i> About Us</a>
      <a href="contact.php"><i class="fas fa-envelope"></i> Contact Us</a> -->
      <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
  </div>

  <!-- Main Content -->
  <div class="main">
    <button class="menu-toggle" id="menuToggle">
      <i class="fas fa-bars"></i>
    </button>
    
    <div class="page-header animate__animated animate__fadeInDown">
      <h1><i class="fas fa-tachometer-alt"></i> Lab Performance Dashboard</h1>
      <div class="date"><?php echo date('F j, Y'); ?></div>
    </div>
    
    <!-- Summary Cards -->
    <div class="card-grid">
      <div class="card animate__animated animate__fadeInLeft animate-delay-1">
        <div class="card-header">
          <h3>Total Products</h3>
          <div class="icon tooltip" title="Total products in testing">
            <i class="fas fa-boxes"></i>
          </div>
        </div>
        <div class="card-body">
          <div class="card-value"><?php echo $total_products; ?></div>
          <div class="card-change positive">
            <i class="fas fa-arrow-up"></i> 12% from last month
          </div>
        </div>
      </div>
      
      <div class="card animate__animated animate__fadeInLeft animate-delay-2">
        <div class="card-header">
          <h3>Total Tests</h3>
          <div class="icon tooltip" title="Tests conducted this month">
            <i class="fas fa-vial"></i>
          </div>
        </div>
        <div class="card-body">
          <div class="card-value"><?php echo $total_tests; ?></div>
          <div class="card-change positive">
            <i class="fas fa-arrow-up"></i> 8% from last month
          </div>
        </div>
      </div>
      
      <div class="card animate__animated animate__fadeInLeft animate-delay-3">
        <div class="card-header">
          <h3>Avg. Pass Rate</h3>
          <div class="icon tooltip" title="Average pass rate across all products">
            <i class="fas fa-check-circle"></i>
          </div>
        </div>
        <div class="card-body">
          <div class="card-value"><?php echo $avg_pass_rate; ?>%</div>
          <div class="card-change negative">
            <i class="fas fa-arrow-down"></i> 2% from last month
          </div>
        </div>
      </div>
      
      <div class="card animate__animated animate__fadeInLeft animate-delay-4">
        <div class="card-header">
          <h3>Pending Tests</h3>
          <div class="icon tooltip" title="Tests awaiting completion">
            <i class="fas fa-clock"></i>
          </div>
        </div>
        <div class="card-body">
          <div class="card-value"><?php echo $pending_tests; ?></div>
          <div class="card-change positive">
            <i class="fas fa-arrow-down"></i> 3 from yesterday
          </div>
        </div>
      </div>
    </div>
    
    <!-- Charts Section -->
    <div class="chart-container animate__animated animate__fadeInUp">
      <div class="chart-header">
        <h2><i class="fas fa-chart-bar"></i> Test Frequency Analysis</h2>
        <div class="tooltip" title="Number of tests conducted per product">
          <i class="fas fa-info-circle"></i>
        </div>
      </div>
      <canvas id="productChart" height="300"></canvas>
    </div>
    
    <div class="chart-container animate__animated animate__fadeInUp">
      <div class="chart-header">
        <h2><i class="fas fa-chart-line"></i> Quality Performance</h2>
        <div class="tooltip" title="Pass rates for each product type">
          <i class="fas fa-info-circle"></i>
        </div>
      </div>
      <canvas id="lineChart" height="300"></canvas>
    </div>
    
    <!-- Recent Tests Table -->
    <div class="chart-container animate__animated animate__fadeInUp">
      <div class="chart-header">
        <h2><i class="fas fa-list"></i> Recent Test Results</h2>
        <div class="tooltip" title="Most recent test outcomes">
          <i class="fas fa-info-circle"></i>
        </div>
      </div>
      <table class="recent-tests">
        <thead>
          <tr>
            <th>Product</th>
            <th>Status</th>
            <th>Date</th>
            <th>Score</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($recent_tests as $index => $test): ?>
          <tr class="animate__animated animate__fadeInUp" style="animation-delay: <?php echo $index * 0.1; ?>s">
            <td><?php echo $test[0]; ?></td>
            <td>
              <span class="status-badge status-<?php echo strtolower($test[1]); ?>">
                <?php echo $test[1]; ?>
              </span>
            </td>
            <td><?php echo $test[2]; ?></td>
            <td><?php echo $test[3]; ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Charts Script -->
<!-- Replace the existing chart scripts with this simplified version -->
<script>
// Bar Chart - Test Frequency (without arrows)
const barCtx = document.getElementById('productChart').getContext('2d');
new Chart(barCtx, {
  type: 'bar',
  data: {
    labels: <?php echo json_encode($product_names); ?>,
    datasets: [{
      label: 'Tests Conducted',
      data: <?php echo json_encode($test_counts); ?>,
      backgroundColor: 'rgba(30, 60, 114, 0.7)',
      borderColor: 'rgba(30, 60, 114, 1)',
      borderWidth: 1,
      borderRadius: 6
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { display: false },
      tooltip: {
        callbacks: {
          label: function(context) {
            return context.parsed.y + ' tests conducted';
          }
        }
      }
    },
    scales: {
      y: {
        beginAtZero: true,
        title: {
          display: true,
          text: 'Number of Tests',
          font: { weight: 'bold' }
        },
        grid: { color: 'rgba(0, 0, 0, 0.05)' }
      },
      x: { grid: { display: false } }
    }
  }
});

// Line Chart - Pass Rates (without arrows)
const lineCtx = document.getElementById('lineChart').getContext('2d');
new Chart(lineCtx, {
  type: 'line',
  data: {
    labels: <?php echo json_encode($product_names); ?>,
    datasets: [{
      label: 'Pass Rate (%)',
      data: <?php echo json_encode($pass_rates); ?>,
      borderColor: 'rgba(30, 60, 114, 1)',
      backgroundColor: 'rgba(30, 60, 114, 0.1)',
      fill: true,
      tension: 0.4,
      pointBackgroundColor: 'rgba(30, 60, 114, 1)',
      pointRadius: 5,
      pointHoverRadius: 7,
      borderWidth: 2
    }]
  },
  options: {
    responsive: true,
    plugins: {
      tooltip: {
        callbacks: {
          label: function(context) {
            return context.parsed.y + '% pass rate';
          }
        }
      }
    },
    scales: {
      y: {
        beginAtZero: true,
        max: 100,
        title: {
          display: true,
          text: 'Pass Rate (%)',
          font: { weight: 'bold' }
        },
        grid: { color: 'rgba(0, 0, 0, 0.05)' }
      },
      x: { grid: { display: false } }
    }
  }
});

// Menu toggle for mobile
document.getElementById('menuToggle').addEventListener('click', function() {
  document.querySelector('.sidebar').classList.toggle('active');
});

// Add tooltips to all elements with title attribute
document.querySelectorAll('[title]').forEach(el => {
  el.addEventListener('mouseover', function() {
    const tooltip = document.createElement('div');
    tooltip.className = 'tooltiptext';
    tooltip.textContent = this.getAttribute('title');
    this.appendChild(tooltip);
    
    setTimeout(() => {
      tooltip.style.opacity = '1';
    }, 10);
    
    this.addEventListener('mouseout', function() {
      tooltip.style.opacity = '0';
      setTimeout(() => {
        tooltip.remove();
      }, 300);
    }, { once: true });
  });
});
</script>

</body>
</html>