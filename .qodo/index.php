<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agri Marketplace & eCommerce</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="navbar">
    <div class="logo">Agri Marketplace & eCommerce</div>
    <ul class="navbar-links">
      <li><a href="index.html" class="nav-link">Home</a></li>
      <li><a href="login.html" class="nav-link">Login</a></li>
      <li><a href="register.html" class="nav-link nav-register">Register</a></li>
    </ul>
  </header>
  <div class="index-all">
    <section class="left-box">
    <div class="left-column">
      <div class="info-panel">
        <h2>Why Join?</h2>
        <ul>
          <li>Increase income by selling directly to buyers</li>
          <li>Access local and specialized eCommerce markets</li>
          <li>Training and support for digital inclusion</li>
        </ul>
      </div>
      <div class="info-panel">
        <h2>Community Impact</h2>
        <ul>
          <li>“It helps me connect with more buyers.” – Farmer</li>
          <li>“I get fresher products at better prices.” – Consumer</li>
        </ul>
      </div>
      <div class="info-panel">
        <h2>Future Growth</h2>
        <p>Upcoming features: logistics support, mobile payments, and access to micro financing.</p>
      </div>
    </div>
    <div class="right-box">
      <div class="right-column">
        <h1>Agri Marketplace & eCommerce</h1>
        <p class="lead">
          Direct marketplace connecting opportunities for farmers, producers, and communities.
        </p>
        <ul class="keypoints">
          <li>Direct farmer-to-buyer connections</li>
          <li>Fair and transparent pricing</li>
          <li>Tools and digital support for growth</li>
        </ul>

        <div class="login-button">
          <a href="login.php" class="btn">Click here to Login</a>
          
        </div>
                <img src="../indexManBg.png" alt="Marketplace Banner" class="marketplace-banner">
      </div>
    </div>
     <div class="index-wave-container">
     <svg class="login-wave" viewBox="66 0 100 40" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,0 C0,50 20000,0 60,70 C0,0 1,1 300,0 L1000,0 L0,40 Z" fill="#2e432c"/>
        </svg>
  </div>
  <div>
  </div>
  </section>
  <footer class="footer">
    <p>© <span id="year"></span> Agri Marketplace & eCommerce.</p>
  </footer>
  </div>
 
  <script>
    document.getElementById("year").textContent = new Date().getFullYear();
  </script>
</body>
</html>