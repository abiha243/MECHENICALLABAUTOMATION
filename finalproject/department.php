<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Departments - SRC Mechanical Lab Automation</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary: #1a2a6c;
      --secondary: #2a5298;
      --accent: #4a6baf;
      --light: #f8f9fa;
      --dark: #212529;
      --gray: #6c757d;
      --light-gray: #e9ecef;
      --border-radius: 12px;
      --box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      --transition: all 0.3s ease;
      --gradient: linear-gradient(135deg, var(--primary), var(--secondary));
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
      box-shadow: 4px 0 20px rgba(0, 0, 0, 0.15);
      transition: var(--transition);
    }
    
    .sidebar-header {
      text-align: center;
      padding: 0 2rem 2rem;
      border-bottom: 1px solid rgba(255, 255, 255, 0.15);
    }
    
    .sidebar-header h2 {
      font-size: 1.5rem;
      margin-bottom: 0.5rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      font-weight: 600;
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
      padding: 0.85rem 2rem;
      margin: 0.25rem 1rem;
      transition: var(--transition);
      font-weight: 500;
      border-radius: var(--border-radius);
      border-left: 3px solid transparent;
      position: relative;
      overflow: hidden;
    }
    
    .sidebar-nav a::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: rgba(255, 255, 255, 0.1);
      transition: var(--transition);
    }
    
    .sidebar-nav a:hover::before, 
    .sidebar-nav a.active::before {
      left: 0;
    }
    
    .sidebar-nav a:hover, 
    .sidebar-nav a.active {
      color: white;
      border-left-color: white;
      transform: translateX(5px);
    }
    
    .sidebar-nav i {
      width: 24px;
      text-align: center;
      font-size: 1.1rem;
      transition: var(--transition);
    }
    
    /* Main Content Styles */
    .main-content {
      margin-left: 280px;
      padding: 2.5rem;
      width: calc(100% - 280px);
      transition: var(--transition);
    }
    
    /* Department Hero Section */
    .dept-hero {
      background: linear-gradient(135deg, rgba(26,42,108,0.95), rgba(42,82,152,0.95)), 
                  url('images/lab-bg.jpg') center/cover;
      border-radius: var(--border-radius);
      padding: 5rem 3rem;
      color: white;
      text-align: center;
      margin-bottom: 3rem;
      box-shadow: var(--box-shadow);
      position: relative;
      overflow: hidden;
    }
    
    .dept-hero::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: radial-gradient(circle at center, transparent 0%, rgba(0,0,0,0.4) 100%);
      z-index: 1;
    }
    
    .dept-hero-content {
      position: relative;
      z-index: 2;
      max-width: 900px;
      margin: 0 auto;
    }
    
    .dept-hero h1 {
      font-size: 2.75rem;
      margin-bottom: 1.5rem;
      font-weight: 700;
      letter-spacing: 0.5px;
    }
    
    .dept-hero p {
      font-size: 1.25rem;
      line-height: 1.8;
      opacity: 0.9;
      margin-bottom: 1.5rem;
    }
    
    /* Department Cards Grid */
    .dept-cards {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
      gap: 2.5rem;
      margin-bottom: 3rem;
    }
    
    .dept-card {
      background: white;
      border-radius: var(--border-radius);
      overflow: hidden;
      box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
      transition: var(--transition);
      position: relative;
      border-top: 5px solid var(--accent);
      display: flex;
      flex-direction: column;
    }
    
    .dept-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }
    
    .dept-card-image {
      height: 220px;
      background-size: cover;
      background-position: center;
      position: relative;
      transition: var(--transition);
    }
    
    .dept-card:hover .dept-card-image {
      transform: scale(1.03);
    }
    
    .dept-card-overlay {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
      padding: 2rem 1.5rem 1.5rem;
      color: white;
    }
    
    .dept-card-overlay h3 {
      font-size: 1.6rem;
      margin-bottom: 0.5rem;
      display: flex;
      align-items: center;
      gap: 0.75rem;
      font-weight: 600;
    }
    
    .dept-card-overlay p {
      font-size: 0.95rem;
      opacity: 0.9;
    }
    
    .dept-card-content {
      padding: 2rem;
      flex: 1;
    }
    
    .dept-card-content p {
      color: var(--gray);
      margin-bottom: 1.5rem;
      line-height: 1.7;
    }
    
    .dept-features {
      margin-top: 1.5rem;
    }
    
    .dept-feature {
      display: flex;
      align-items: flex-start;
      gap: 1rem;
      margin-bottom: 1.25rem;
      padding-bottom: 1.25rem;
      border-bottom: 1px solid rgba(0,0,0,0.05);
    }
    
    .dept-feature:last-child {
      margin-bottom: 0;
      padding-bottom: 0;
      border-bottom: none;
    }
    
    .feature-icon {
      width: 40px;
      height: 40px;
      background: rgba(74, 107, 175, 0.1);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--accent);
      font-size: 1.1rem;
      flex-shrink: 0;
      transition: var(--transition);
    }
    
    .dept-feature:hover .feature-icon {
      background: rgba(74, 107, 175, 0.2);
      transform: rotate(10deg);
    }
    
    .feature-text h4 {
      color: var(--primary);
      font-size: 1.05rem;
      margin-bottom: 0.35rem;
      font-weight: 600;
    }
    
    .feature-text p {
      color: var(--gray);
      font-size: 0.9rem;
      margin-bottom: 0;
      line-height: 1.6;
    }
    
    .dept-card-footer {
      padding: 1.25rem;
      background: rgba(74, 107, 175, 0.05);
      border-top: 1px solid rgba(0,0,0,0.05);
      display: flex;
      justify-content: space-between;
    }
    
    .dept-stat {
      text-align: center;
      padding: 0.5rem;
      flex: 1;
      position: relative;
    }
    
    .dept-stat:not(:last-child)::after {
      content: '';
      position: absolute;
      right: 0;
      top: 50%;
      transform: translateY(-50%);
      height: 60%;
      width: 1px;
      background: rgba(0,0,0,0.1);
    }
    
    .stat-value {
      font-size: 1.6rem;
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 0.25rem;
      font-family: 'Arial', sans-serif;
    }
    
    .stat-label {
      font-size: 0.8rem;
      color: var(--gray);
      text-transform: uppercase;
      letter-spacing: 0.5px;
      font-weight: 500;
    }
    
    /* Department Stats Section */
    .dept-stats {
      background: white;
      border-radius: var(--border-radius);
      padding: 3.5rem 2.5rem;
      box-shadow: var(--box-shadow);
      margin-bottom: 3rem;
      text-align: center;
      background: linear-gradient(135deg, rgba(255,255,255,0.95), rgba(245,247,250,0.95)), 
                  url('images/pattern-bg.png') center/cover;
    }
    
    .dept-stats h2 {
      color: var(--primary);
      font-size: 2.25rem;
      margin-bottom: 2.5rem;
      font-weight: 700;
      position: relative;
      display: inline-block;
    }
    
    .dept-stats h2::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 3px;
      background: var(--accent);
      border-radius: 3px;
    }
    
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 2.5rem;
      margin-top: 2rem;
    }
    
    .stat-item {
      padding: 2rem 1.5rem;
      border-radius: var(--border-radius);
      background: rgba(255, 255, 255, 0.9);
      transition: var(--transition);
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
      border: 1px solid rgba(0,0,0,0.03);
    }
    
    .stat-item:hover {
      background: white;
      transform: translateY(-8px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    
    .stat-item .stat-value {
      font-size: 2.75rem;
      color: var(--primary);
      margin-bottom: 0.5rem;
      font-weight: 800;
    }
    
    .stat-item .stat-label {
      font-size: 0.95rem;
      color: var(--gray);
      font-weight: 500;
    }
    
    /* Responsive Styles */
    @media (max-width: 1200px) {
      .sidebar {
        width: 250px;
      }
      
      .main-content {
        margin-left: 250px;
        width: calc(100% - 250px);
      }
    }
    
    @media (max-width: 992px) {
      .container {
        flex-direction: column;
      }
      
      .sidebar {
        width: 100%;
        position: relative;
        height: auto;
        padding: 1.5rem 0;
      }
      
      .sidebar-nav {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        padding: 1rem;
      }
      
      .sidebar-nav a {
        margin: 0.25rem;
        padding: 0.75rem 1.5rem;
      }
      
      .main-content {
        margin-left: 0;
        width: 100%;
        padding: 2rem;
      }
      
      .dept-hero {
        padding: 3rem 1.5rem;
      }
    }
    
    @media (max-width: 768px) {
      .dept-hero h1 {
        font-size: 2.25rem;
      }
      
      .dept-hero p {
        font-size: 1.1rem;
      }
      
      .dept-cards {
        grid-template-columns: 1fr;
      }
      
      .stats-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }
    
    @media (max-width: 576px) {
      .main-content {
        padding: 1.5rem;
      }
      
      .dept-hero {
        padding: 2.5rem 1.25rem;
      }
      
      .dept-hero h1 {
        font-size: 2rem;
      }
      
      .stats-grid {
        grid-template-columns: 1fr;
      }
      
      .dept-card-footer {
        flex-direction: column;
        gap: 1rem;
      }
      
      .dept-stat:not(:last-child)::after {
        display: none;
      }
    }
    
    /* Animation */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    .fade-in {
      animation: fadeIn 0.8s ease-out forwards;
    }
    
    /* Delay animations for cards */
    .dept-card:nth-child(1) { animation-delay: 0.1s; }
    .dept-card:nth-child(2) { animation-delay: 0.2s; }
    .dept-card:nth-child(3) { animation-delay: 0.3s; }
    .dept-card:nth-child(4) { animation-delay: 0.4s; }
    
    /* Hover effects */
    .dept-card:hover .dept-card-overlay h3 {
      transform: translateX(5px);
    }
    
    .dept-card-overlay h3 {
      transition: var(--transition);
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
      <a href="departments.php" class="active"><i class="fas fa-building"></i> Departments</a>
      <a href="aboutus.php"><i class="fas fa-info-circle"></i> About Us</a>
      <a href="contact.php"><i class="fas fa-envelope"></i> Contact Us</a>
      <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <!-- Department Hero Section -->
    <section class="dept-hero fade-in">
      <div class="dept-hero-content">
        <h1><i class="fas fa-building"></i> Our Specialized Departments</h1>
        <p>
          SRC Mechanical Lab Automation is organized into specialized departments, each focusing on different aspects 
          of mechanical and electrical component testing. Our departmental structure ensures expert-level testing 
          and analysis across all product categories.
        </p>
      </div>
    </section>

    <!-- Department Cards -->
    <div class="dept-cards">
      <!-- Motor Testing Department -->
      <div class="dept-card fade-in">
        <div class="dept-card-image" style="background-image: url('images/motor-dept.jpg');">
          <div class="dept-card-overlay">
            <h3><i class="fas fa-motorcycle"></i> Motor Testing</h3>
            <p>Performance and durability evaluation</p>
          </div>
        </div>
        <div class="dept-card-content">
          <p>
            Specialized in testing various motor types including AC, DC, and servo motors.
            Our comprehensive tests evaluate performance, efficiency, and durability under
            different operational conditions.
          </p>
          <div class="dept-features">
            <div class="dept-feature">
              <div class="feature-icon">
                <i class="fas fa-tachometer-alt"></i>
              </div>
              <div class="feature-text">
                <h4>Performance Benchmarking</h4>
                <p>Measure torque, speed, and power characteristics under various loads</p>
              </div>
            </div>
            <div class="dept-feature">
              <div class="feature-icon">
                <i class="fas fa-thermometer-half"></i>
              </div>
              <div class="feature-text">
                <h4>Thermal Analysis</h4>
                <p>Monitor temperature rise and heat dissipation capabilities</p>
              </div>
            </div>
            <div class="dept-feature">
              <div class="feature-icon">
                <i class="fas fa-vibration"></i>
              </div>
              <div class="feature-text">
                <h4>Vibration Testing</h4>
                <p>Evaluate mechanical stability and vibration patterns</p>
              </div>
            </div>
          </div>
        </div>
        <div class="dept-card-footer">
          <div class="dept-stat">
            <div class="stat-value">1,250+</div>
            <div class="stat-label">Tests/Month</div>
          </div>
          <div class="dept-stat">
            <div class="stat-value">92%</div>
            <div class="stat-label">Pass Rate</div>
          </div>
          <div class="dept-stat">
            <div class="stat-value">8</div>
            <div class="stat-label">Technicians</div>
          </div>
        </div>
      </div>
      
      <!-- Electrical Components Department -->
      <div class="dept-card fade-in">
        <div class="dept-card-image" style="background-image: url('images/electrical-dept.jpg');">
          <div class="dept-card-overlay">
            <h3><i class="fas fa-bolt"></i> Electrical Components</h3>
            <p>Reliability and safety testing</p>
          </div>
        </div>
        <div class="dept-card-content">
          <p>
            Focused on testing capacitors, relays, and wiring systems. We verify electrical
            characteristics, insulation resistance, and thermal performance under various
            environmental conditions.
          </p>
          <div class="dept-features">
            <div class="dept-feature">
              <div class="feature-icon">
                <i class="fas fa-bolt"></i>
              </div>
              <div class="feature-text">
                <h4>Dielectric Testing</h4>
                <p>Evaluate insulation breakdown voltage and leakage current</p>
              </div>
            </div>
            <div class="dept-feature">
              <div class="feature-icon">
                <i class="fas fa-sync-alt"></i>
              </div>
              <div class="feature-text">
                <h4>Load Cycling</h4>
                <p>Test durability through repeated load applications</p>
              </div>
            </div>
            <div class="dept-feature">
              <div class="feature-icon">
                <i class="fas fa-wind"></i>
              </div>
              <div class="feature-text">
                <h4>Environmental Stress</h4>
                <p>Expose components to temperature and humidity variations</p>
              </div>
            </div>
          </div>
        </div>
        <div class="dept-card-footer">
          <div class="dept-stat">
            <div class="stat-value">980+</div>
            <div class="stat-label">Tests/Month</div>
          </div>
          <div class="dept-stat">
            <div class="stat-value">88%</div>
            <div class="stat-label">Pass Rate</div>
          </div>
          <div class="dept-stat">
            <div class="stat-value">6</div>
            <div class="stat-label">Technicians</div>
          </div>
        </div>
      </div>
      
      <!-- Mechanical Systems Department -->
      <div class="dept-card fade-in">
        <div class="dept-card-image" style="background-image: url('images/mechanical-dept.jpg');">
          <div class="dept-card-overlay">
            <h3><i class="fas fa-cog"></i> Mechanical Systems</h3>
            <p>Structural integrity evaluation</p>
          </div>
        </div>
        <div class="dept-card-content">
          <p>
            Conducts rigorous testing of fan blades, bearings, and mechanical assemblies.
            Our vibration analysis, fatigue testing, and material strength evaluations
            ensure long-term reliability.
          </p>
          <div class="dept-features">
            <div class="dept-feature">
              <div class="feature-icon">
                <i class="fas fa-redo"></i>
              </div>
              <div class="feature-text">
                <h4>Fatigue Testing</h4>
                <p>Determine lifespan under repeated stress conditions</p>
              </div>
            </div>
            <div class="dept-feature">
              <div class="feature-icon">
                <i class="fas fa-atom"></i>
              </div>
              <div class="feature-text">
                <h4>Material Analysis</h4>
                <p>Examine composition and structural properties</p>
              </div>
            </div>
            <div class="dept-feature">
              <div class="feature-icon">
                <i class="fas fa-balance-scale"></i>
              </div>
              <div class="feature-text">
                <h4>Dynamic Balancing</h4>
                <p>Ensure proper weight distribution and rotation</p>
              </div>
            </div>
          </div>
        </div>
        <div class="dept-card-footer">
          <div class="dept-stat">
            <div class="stat-value">750+</div>
            <div class="stat-label">Tests/Month</div>
          </div>
          <div class="dept-stat">
            <div class="stat-value">85%</div>
            <div class="stat-label">Pass Rate</div>
          </div>
          <div class="dept-stat">
            <div class="stat-value">5</div>
            <div class="stat-label">Technicians</div>
          </div>
        </div>
      </div>
      
      <!-- Quality Assurance Department -->
      <div class="dept-card fade-in">
        <div class="dept-card-image" style="background-image: url('images/qa-dept.jpg');">
          <div class="dept-card-overlay">
            <h3><i class="fas fa-check-circle"></i> Quality Assurance</h3>
            <p>Standards compliance verification</p>
          </div>
        </div>
        <div class="dept-card-content">
          <p>
            Ensures all tested components meet industry standards and specifications.
            Our team conducts final inspections, documentation review, and certification
            processes.
          </p>
          <div class="dept-features">
            <div class="dept-feature">
              <div class="feature-icon">
                <i class="fas fa-clipboard-check"></i>
              </div>
              <div class="feature-text">
                <h4>Standards Compliance</h4>
                <p>Verify adherence to ISO and industry specifications</p>
              </div>
            </div>
            <div class="dept-feature">
              <div class="feature-icon">
                <i class="fas fa-file-alt"></i>
              </div>
              <div class="feature-text">
                <h4>Documentation</h4>
                <p>Prepare comprehensive test reports and certificates</p>
              </div>
            </div>
            <div class="dept-feature">
              <div class="feature-icon">
                <i class="fas fa-search"></i>
              </div>
              <div class="feature-text">
                <h4>Final Inspection</h4>
                <p>Conduct thorough visual and dimensional checks</p>
              </div>
            </div>
          </div>
        </div>
        <div class="dept-card-footer">
          <div class="dept-stat">
            <div class="stat-value">100%</div>
            <div class="stat-label">Audit Ready</div>
          </div>
          <div class="dept-stat">
            <div class="stat-value">4</div>
            <div class="stat-label">QA Engineers</div>
          </div>
          <div class="dept-stat">
            <div class="stat-value">15+</div>
            <div class="stat-label">Standards</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Department Stats Section -->
    <section class="dept-stats fade-in">
      <h2><i class="fas fa-chart-line"></i> Laboratory Performance Metrics</h2>
      <div class="stats-grid">
        <div class="stat-item">
          <div class="stat-value">3,750+</div>
          <div class="stat-label">Total Monthly Tests</div>
        </div>
        <div class="stat-item">
          <div class="stat-value">89%</div>
          <div class="stat-label">Average Pass Rate</div>
        </div>
        <div class="stat-item">
          <div class="stat-value">23</div>
          <div class="stat-label">Certified Technicians</div>
        </div>
        <div class="stat-item">
          <div class="stat-value">98%</div>
          <div class="stat-label">On-Time Delivery</div>
        </div>
      </div>
    </section>
  </div>
</div>

</body>
</html>