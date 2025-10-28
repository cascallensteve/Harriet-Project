<?php
session_start();
require_once "../includes/db.php"; // This file should create a PDO connection in $conn

$error = "";

// Process the login form when submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = trim($_POST["student_id"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if (empty($student_id) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        // Prepare and execute the query to fetch the student record
        $query = "SELECT * FROM students WHERE student_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$student_id]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verify the password if the student exists
        if ($student && password_verify($password, $student["password"])) {
            // Valid login: store session variables and redirect
            $_SESSION["student_id"] = $student["student_id"];
            $_SESSION["full_name"] = $student["full_name"];
            header("Location: dashboard.php"); // Change to your dashboard page
            exit();
        } else {
            $error = "Invalid student ID or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Login | E-Learning Portal</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    @keyframes gradientBG {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    @keyframes float {
      0% { transform: translateY(0px); }
      50% { transform: translateY(-15px); }
      100% { transform: translateY(0px); }
    }

    @keyframes slideInLeft {
      from {
        opacity: 0;
        transform: translateX(-50px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    @keyframes slideInRight {
      from {
        opacity: 0;
        transform: translateX(50px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(-45deg, #4e73df, #2e59d9, #6c5ce7, #0984e3);
      background-size: 400% 400%;
      animation: gradientBG 15s ease infinite;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }

    .login-container {
      width: 100%;
      max-width: 1100px;
      background: white;
      border-radius: 20px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      overflow: hidden;
      display: grid;
      grid-template-columns: 1fr 1fr;
      animation: slideInLeft 0.8s ease;
    }

    /* Image Section */
    .image-section {
      background: linear-gradient(135deg, #4e73df 0%, #2e59d9 100%);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 60px 40px;
      position: relative;
      overflow: hidden;
      color: white;
    }

    .image-section::before {
      content: '';
      position: absolute;
      width: 400px;
      height: 400px;
      background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
      border-radius: 50%;
      top: -100px;
      right: -100px;
      animation: float 8s ease-in-out infinite;
    }

    .image-section::after {
      content: '';
      position: absolute;
      width: 300px;
      height: 300px;
      background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, rgba(255,255,255,0) 70%);
      border-radius: 50%;
      bottom: -80px;
      left: -80px;
      animation: float 10s ease-in-out infinite reverse;
    }

    .image-content {
      position: relative;
      z-index: 2;
      text-align: center;
      animation: slideInRight 1s ease;
    }

    .student-icon {
      font-size: 100px;
      margin-bottom: 30px;
      animation: float 4s ease-in-out infinite;
      text-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .image-content h2 {
      font-size: 32px;
      font-weight: 700;
      margin-bottom: 15px;
      text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .image-content p {
      font-size: 16px;
      opacity: 0.95;
      line-height: 1.8;
      margin-bottom: 30px;
      text-shadow: 0 1px 5px rgba(0, 0, 0, 0.1);
    }

    .features {
      text-align: left;
      margin-top: 40px;
    }

    .feature-item {
      display: flex;
      align-items: center;
      margin-bottom: 15px;
      font-size: 14px;
    }

    .feature-item i {
      width: 30px;
      height: 30px;
      background: rgba(255,255,255,0.2);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 12px;
      font-size: 14px;
    }

    /* Form Section */
    .form-section {
      padding: 50px 45px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      animation: slideInLeft 1s ease;
    }

    .form-header {
      margin-bottom: 30px;
    }

    .form-header h1 {
      font-size: 28px;
      color: #2c3e50;
      margin-bottom: 8px;
      font-weight: 700;
    }

    .form-header p {
      color: #7f8c8d;
      font-size: 14px;
    }

    .alert {
      padding: 12px 16px;
      border-radius: 10px;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 14px;
      animation: slideInLeft 0.5s ease;
    }

    .alert-error {
      background-color: #fee;
      color: #c33;
      border-left: 4px solid #c33;
    }

    .form-group {
      margin-bottom: 16px;
      position: relative;
    }

    .form-group label {
      display: block;
      margin-bottom: 6px;
      color: #2c3e50;
      font-weight: 600;
      font-size: 13px;
    }

    .form-group input {
      width: 100%;
      padding: 12px 14px 12px 40px;
      border: 2px solid #e0e0e0;
      border-radius: 10px;
      font-size: 14px;
      transition: all 0.3s ease;
      background: #f8f9fa;
    }

    .form-group input:focus {
      outline: none;
      border-color: #4e73df;
      background: white;
      box-shadow: 0 0 0 4px rgba(78, 115, 223, 0.1);
    }

    .form-group i {
      position: absolute;
      left: 14px;
      top: 38px;
      color: #4e73df;
      font-size: 16px;
    }

    .form-group .toggle-password {
      cursor: pointer;
      right: 14px;
      left: auto;
    }

    .form-btn {
      width: 100%;
      padding: 12px;
      background: linear-gradient(135deg, #4e73df 0%, #2e59d9 100%);
      color: white;
      border: none;
      border-radius: 10px;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-top: 8px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      box-shadow: 0 4px 15px rgba(78, 115, 223, 0.4);
    }

    .form-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(78, 115, 223, 0.6);
    }

    .form-btn:active {
      transform: translateY(0);
    }

    .forgot-password {
      text-align: center;
      margin-top: 12px;
    }

    .forgot-password a {
      color: #4e73df;
      font-weight: 600;
      text-decoration: none;
      font-size: 13px;
      transition: all 0.3s ease;
    }

    .forgot-password a:hover {
      color: #2e59d9;
      text-decoration: underline;
    }

    .signup-link {
      text-align: center;
      margin-top: 18px;
      padding-top: 16px;
      border-top: 1px solid #e0e0e0;
      color: #7f8c8d;
      font-size: 13px;
    }

    .signup-link a {
      color: #4e73df;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .signup-link a:hover {
      color: #2e59d9;
      text-decoration: underline;
    }

    @media (max-width: 768px) {
      .login-container {
        grid-template-columns: 1fr;
      }

      .image-section {
        display: none;
      }

      .form-section {
        padding: 40px 30px;
      }

      .form-header h1 {
        font-size: 24px;
      }
    }
  </style>
</head>
<body>

<div class="login-container">
  <!-- Image Section -->
  <div class="image-section">
    <div class="image-content">
      <div class="student-icon">
        <i class="fas fa-graduation-cap"></i>
      </div>
      <h2>Student Portal</h2>
      <p>Access your courses, assignments, and grades anytime, anywhere</p>
      
      <div class="features">
        <div class="feature-item">
          <i class="fas fa-check"></i>
          <span>Interactive Learning</span>
        </div>
        <div class="feature-item">
          <i class="fas fa-check"></i>
          <span>Track Your Progress</span>
        </div>
        <div class="feature-item">
          <i class="fas fa-check"></i>
          <span>Submit Assignments</span>
        </div>
        <div class="feature-item">
          <i class="fas fa-check"></i>
          <span>View Grades</span>
        </div>
        <div class="feature-item">
          <i class="fas fa-check"></i>
          <span>24/7 Access</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Form Section -->
  <div class="form-section">
    <div class="form-header">
      <h1>Welcome Back</h1>
      <p>Sign in to your student account</p>
    </div>

    <?php if (!empty($error)) : ?>
      <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="login.php">
      <div class="form-group">
        <label for="student_id">Student ID</label>
        <input type="text" id="student_id" name="student_id" placeholder="Enter your student ID" required>
        <i class="fas fa-id-card"></i>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>
        <i class="fas fa-lock"></i>
        <i class="fas fa-eye toggle-password" onclick="togglePasswordVisibility('password')"></i>
      </div>

      <button type="submit" class="form-btn">
        <i class="fas fa-sign-in-alt"></i> Sign In
      </button>
    </form>

    <div class="forgot-password">
      <a href="#">Forgot password?</a>
    </div>

    <div class="signup-link">
      Not Enrolled Yet? <a href="#">Enroll Now</a>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
<script>
  function togglePasswordVisibility(fieldId) {
    const field = document.getElementById(fieldId);
    const icon = event.target;
    
    if (field.type === 'password') {
      field.type = 'text';
      icon.classList.remove('fa-eye');
      icon.classList.add('fa-eye-slash');
    } else {
      field.type = 'password';
      icon.classList.remove('fa-eye-slash');
      icon.classList.add('fa-eye');
    }
  }
</script>

</body>
</html>
