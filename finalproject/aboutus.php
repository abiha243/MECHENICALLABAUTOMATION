<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us - SRC Mechanical Lab Automation</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary: #1e3c72;
      --secondary: #2a5298;
      --accent: #4a6baf;
      --light: #f8f9fa;
      --dark: #212529;
      --gray: #6c757d;
      --border-radius: 12px;
      --box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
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
    .main-content {
      margin-left: 280px;
      padding: 2rem;
      width: calc(100% - 280px);
      transition: var(--transition);
    }
    
    /* Hero Slider */
    .hero-slider {
      position: relative;
      height: 500px;
      border-radius: var(--border-radius);
      overflow: hidden;
      box-shadow: var(--box-shadow);
      margin-bottom: 3rem;
    }
    
    .slide {
      position: absolute;
      width: 100%;
      height: 100%;
      opacity: 0;
      transition: opacity 1s ease-in-out;
      background-size: cover;
      background-position: center;
    }
    
    .slide.active {
      opacity: 1;
    }
    
    .slide-content {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
      color: white;
      padding: 2rem;
    }
    
    .slide-content h2 {
      font-size: 2rem;
      margin-bottom: 1rem;
    }
    
    /* About Section */
    .about-section {
      display: flex;
      align-items: center;
      gap: 3rem;
      margin-bottom: 4rem;
    }
    
    .about-text {
      flex: 1;
    }
    
    .about-text h1 {
      color: var(--primary);
      font-size: 2.5rem;
      margin-bottom: 1.5rem;
      position: relative;
    }
    
    .about-text h1::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 0;
      width: 80px;
      height: 4px;
      background: linear-gradient(to right, var(--primary), var(--accent));
      border-radius: 2px;
    }
    
    .about-text p {
      font-size: 1.1rem;
      color: var(--dark);
      line-height: 1.8;
      margin-bottom: 1.5rem;
    }
    
    .about-image {
      flex: 1;
      position: relative;
    }
    
    .about-image img {
      width: 100%;
      border-radius: var(--border-radius);
      box-shadow: var(--box-shadow);
      transition: var(--transition);
    }
    
    .about-image:hover img {
      transform: translateY(-10px);
    }
    
    .about-image::before {
      content: '';
      position: absolute;
      width: 100%;
      height: 100%;
      top: 20px;
      left: 20px;
      z-index: -1;
      transition: var(--transition);
    }
    
    .about-image:hover::before {
      top: 15px;
      left: 15px;
    }
    
    /* Mission Section */
    .mission-section {
      background: white;
      padding: 4rem 2rem;
      border-radius: var(--border-radius);
      box-shadow: var(--box-shadow);
      margin-bottom: 4rem;
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    
    .mission-section::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 5px;
      background: linear-gradient(to right, var(--primary), var(--accent));
    }
    
    .mission-section h2 {
      color: var(--primary);
      font-size: 2rem;
      margin-bottom: 1.5rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 1rem;
    }
    
    .mission-section p {
      font-size: 1.1rem;
      color: var(--dark);
      max-width: 800px;
      margin: 0 auto;
      line-height: 1.8;
    }
    
    /* Team Section */
    .team-section {
      background: linear-gradient(135deg, rgba(30,60,114,0.05), rgba(42,82,152,0.05));
      padding: 4rem 2rem;
      border-radius: var(--border-radius);
      margin-bottom: 4rem;
      text-align: center;
    }
    
    .team-section h2 {
      color: var(--primary);
      font-size: 2rem;
      margin-bottom: 2rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 1rem;
    }
    
    .team-card {
      background: white;
      border-radius: var(--border-radius);
      padding: 2rem;
      box-shadow: var(--box-shadow);
      max-width: 400px;
      margin: 0 auto;
      transition: var(--transition);
    }
    
    .team-card:hover {
      transform: translateY(-10px);
    }
    
    .team-image {
      width: 200px;
      height: 200px;
      border-radius: 50%;
      object-fit: cover;
      border: 5px solid white;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      margin: 0 auto 1.5rem;
      display: block;
    }
    
    .team-card h3 {
      color: var(--primary);
      font-size: 1.5rem;
      margin-bottom: 0.5rem;
    }
    
    .team-card p {
      color: var(--gray);
      font-size: 1rem;
      margin-bottom: 1.5rem;
    }
    
    /* Footer */
    .footer {
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      color: white;
      text-align: center;
      padding: 2rem;
      border-radius: var(--border-radius);
      margin-top: 4rem;
    }
    
    .footer p {
      margin-bottom: 0;
    }
    
    /* Responsive Styles */
    @media (max-width: 992px) {
      .container {
        flex-direction: column;
      }
      
      .sidebar {
        width: 100%;
        position: relative;
        height: auto;
      }
      
      .main-content {
        margin-left: 0;
        width: 100%;
      }
      
      .about-section {
        flex-direction: column;
      }
    }
    
    @media (max-width: 768px) {
      .hero-slider {
        height: 400px;
      }
      
      .slide-content h2 {
        font-size: 1.5rem;
      }
      
      .about-text h1 {
        font-size: 2rem;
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
      <a href="department.php"><i class="fas fa-building"></i> Departments</a>
      <a href="aboutus.php" class="active"><i class="fas fa-info-circle"></i> About Us</a>
      <a href="contact.php" class="active"><i class="fas fa-info-circle"></i> contact Us</a>
      <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <!-- Hero Slider -->
    <div class="hero-slider">
      <div class="slide active" style="background-image: url('uploads/lab1.jpg');">
        <div class="slide-content">
          <h2>Advanced Mechanical Testing Facility</h2>
          <p>State-of-the-art equipment for precise component analysis</p>
        </div>
      </div>
      <div class="slide" style="background-image: url('uploads/lab2.jpg');">
        <div class="slide-content">
          <h2>Quality Assurance Excellence</h2>
          <p>Rigorous testing protocols for manufacturing standards</p>
        </div>
      </div>
      <div class="slide" style="background-image: url('uploads/lab3.jpg');">
        <div class="slide-content">
          <h2>Innovative Automation Solutions</h2>
          <p>Streamlined processes for efficient testing workflows</p>
        </div>
      </div>
    </div>

    <!-- About Section -->
    <section class="about-section fade-in">
      <div class="about-text">
        <h1>About SRC Mechanical Lab</h1>
        <p>
          Welcome to the SRC Mechanical Lab Automation System, where precision meets innovation. 
          As a premier testing facility, we specialize in comprehensive evaluation of electrical 
          and mechanical components including motors, capacitors, inverters, and more.
        </p>
        <p>
          Our cutting-edge automation platform revolutionizes the testing process by integrating 
          advanced data collection, analysis, and reporting tools. This enables engineers to 
          maintain rigorous quality standards while significantly reducing manual processes and 
          human error.
        </p>
        <p>
          With over a decade of industry experience, our lab serves as a trusted partner for 
          manufacturers seeking reliable component validation and certification services.
        </p>
      </div>
      <div class="about-image">
        <img src="uploads/lab-equipment.jpg" alt="Lab Equipment" onerror="this.src='images/default.png';">
      </div>
    </section>

    <!-- Mission Section -->
    <section class="mission-section fade-in">
      <h2><i class="fas fa-bullseye"></i> Our Mission</h2>
      <p>
        To redefine mechanical testing standards through innovative automation solutions that 
        deliver unparalleled accuracy, efficiency, and reliability in quality assurance 
        processes for manufacturing industries worldwide.
      </p>
    </section>

    <!-- Team Section -->
    <section class="team-section fade-in">
      <h2><i class="fas fa-users"></i> Leadership Team</h2>
      <div class="team-card">
        <img src="uploads/team.jpg" alt="Engr. Ali Zafar" class="team-image" onerror="this.src='images/default.png';">
        <h3>ABIHA ARSHAD ALI</h3>
        <p>Lead Engineer & Project Head</p>
        <p>SRC Mechanical Lab</p>
      </div>
    </section>

    <!-- Footer -->
    <footer class="footer fade-in">
      <p>&copy; <?php echo date('Y'); ?> SRC Mechanical Lab Automation. All rights reserved.</p>
    </footer>
  </div>
</div>

<script>
  // Hero Slider Animation
  let currentSlide = 0;
  const slides = document.querySelectorAll('.slide');
  
  function showSlide(n) {
    slides.forEach(slide => slide.classList.remove('active'));
    currentSlide = (n + slides.length) % slides.length;
    slides[currentSlide].classList.add('active');
  }
  
  function nextSlide() {
    showSlide(currentSlide + 1);
  }
  
  // Change slide every 5 seconds
  setInterval(nextSlide, 5000);
  
  // Initialize first slide
  showSlide(0);
</script>

</body>
</html>