<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <!-- Responsive meta tag -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mawego TTC E-Learning</title>
  <!-- Link to your global CSS -->
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    /* Header container styling */
    header {
      background: #3f51b5;
      padding: 20px 0;
      color: #fff;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    header .container {
      width: 90%;
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    /* Logo container styling */
    .logo-container {
      display: flex;
      align-items: center;
      margin-right: 20px;
    }
    .logo-container img {
      height: 50px;
      transition: transform 0.3s ease;
    }
    .logo-container img:hover {
      transform: scale(1.1);
    }
    /* Heading styling with hover effect */
    header h1 {
      font-size: 2em;
      margin: 0;
      transition: transform 0.3s ease;
    }
    header h1:hover {
      transform: scale(1.05);
    }
    /* Navigation styling */
    nav ul {
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
    }
    nav ul li {
      margin-left: 20px;
      transition: transform 0.3s ease;
    }
    nav ul li a {
      color: #fff;
      text-decoration: none;
      font-size: 1.1em;
      transition: color 0.3s ease, transform 0.3s ease;
    }
    nav ul li a:hover {
      color: #ffeb3b;
      transform: translateY(-3px);
    }
  </style>
</head>
<body>
  <header>
    <div class="container">
    <h1>E-Learning Platform</h1>
      <!-- Logo Section -->
      <div class="logo-container">
        <img src="../assets/images/mawego1.jpg" alt="Mawego TTC Logo">
      </div>
      <!-- Site Title -->
     
      <!-- Navigation Menu -->
      <nav>
        <ul>
          <li><a href="../index.php">Home</a></li>
          <li><a href="../pages/courses.php">Courses</a></li>
          <li><a href="../pages/dashboard.php">Dashboard</a></li>
          <?php if (isset($_SESSION['user_id'])): ?>
              <li><a href="../logout.php">Logout</a></li>
          <?php else: ?>
              <li><a href="../pages/login.php">Login</a></li>
          <?php endif; ?>
        </ul>
      </nav>
    </div>
  </header>
  <main>
