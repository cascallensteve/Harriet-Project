<?php
session_start();

// Database Configuration
$servername = "localhost";
$username = "root";
$password = "";
$database = "elearning";

$conn = new mysqli($servername, $username, $password, $database);

// Check database connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Signup Logic
if (isset($_POST['signup'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check_user = "SELECT * FROM admin_details WHERE email='$email' OR username='$username'";
    $result = $conn->query($check_user);

    if ($result->num_rows > 0) {
        echo "Email or Username already exists!";
    } else {
        $sql = "INSERT INTO admin_details (username, email, password) 
                VALUES ('$username', '$email', '$password')";
        if ($conn->query($sql) === TRUE) {
            echo "Admin registered successfully!";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}

// Login Logic
if (isset($_POST['login'])) {
    $identifier = mysqli_real_escape_string($conn, $_POST['identifier']); // Accepts both email and username
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin_details WHERE email='$identifier' OR username='$identifier'";
    $result = $conn->query($sql);

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_name'] = $row['username'];
            header("Location: admin_dashboard.php?dashboard");
            exit();
        } else {
            echo "Invalid password!";
        }
    } else {
        echo "No admin found with that email or username!";
    }
}

// Logout Logic
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin_portal.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Admin Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4c6ef5;
            --secondary-color: #7048e8;
            --accent-color: #00c9ff;
            --glow-color: #7048e8;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
            --success-color: #00d68f;
            --warning-color: #f39c12;
            --error-color: #ff3d71;
        }
        
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(76, 110, 245, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(76, 110, 245, 0); }
            100% { box-shadow: 0 0 0 0 rgba(76, 110, 245, 0); }
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
            100% { transform: translateY(0px); }
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(-45deg, #2b5876, #4e4376, #2c3e50, #4834d4);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            width: 100%;
            max-width: 450px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 
                0 15px 35px rgba(0, 0, 0, 0.2),
                0 0 25px rgba(112, 72, 232, 0.4),
                inset 0 0 10px rgba(255, 255, 255, 0.6);
            overflow: hidden;
            position: relative;
            transition: all 0.5s ease;
        }
        
        .container:hover {
            transform: translateY(-5px);
            box-shadow: 
                0 20px 40px rgba(0, 0, 0, 0.3),
                0 0 30px rgba(112, 72, 232, 0.6),
                inset 0 0 15px rgba(255, 255, 255, 0.8);
        }
        
        .header {
            background: linear-gradient(120deg, var(--primary-color), var(--secondary-color));
            padding: 30px 20px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.3) 0%, rgba(255,255,255,0) 60%);
            transform: rotate(30deg);
            pointer-events: none;
        }
        
        .school-logo {
            font-size: 50px;
            margin-bottom: 15px;
            animation: float 3s ease-in-out infinite;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.7);
            position: relative;
        }
        
        .school-logo::after {
            content: '';
            position: absolute;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,255,255,0.8) 0%, rgba(255,255,255,0) 70%);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: -1;
        }
        
        h2 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 5px;
            text-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            letter-spacing: 1px;
        }
        
        .subheading {
            font-size: 16px;
            opacity: 0.9;
            font-weight: 500;
            letter-spacing: 0.5px;
        }
        
        .form-container {
            padding: 35px 30px;
            position: relative;
            z-index: 1;
        }
        
        .form-group {
            margin-bottom: 24px;
            position: relative;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: var(--dark-color);
            font-size: 14px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        
        .form-group input {
            width: 100%;
            padding: 16px 16px 16px 50px;
            border: 2px solid rgba(76, 110, 245, 0.3);
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
            color: #2c3e50;
        }
        
        .form-group input:focus {
            border-color: var(--primary-color);
            box-shadow: 
                0 0 0 4px rgba(76, 110, 245, 0.2),
                0 0 15px rgba(76, 110, 245, 0.3);
            outline: none;
            background: #fff;
        }
        
        .form-group i {
            position: absolute;
            left: 18px;
            top: 47px;
            color: var(--primary-color);
            font-size: 18px;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus + i {
            color: var(--secondary-color);
            transform: scale(1.1);
        }
        
        .btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 15px;
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 
                0 4px 15px rgba(76, 110, 245, 0.4),
                0 0 0 0 rgba(76, 110, 245, 0.8);
            animation: pulse 2s infinite;
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 
                0 8px 25px rgba(76, 110, 245, 0.5),
                0 0 0 0 rgba(76, 110, 245, 0);
            animation: none;
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.3) 0%, rgba(255,255,255,0) 70%);
            transform: rotate(30deg);
            transition: all 0.8s ease;
            opacity: 0;
        }
        
        .btn:hover::before {
            opacity: 1;
            transform: rotate(0deg);
        }
        
        .toggle-container {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid rgba(76, 110, 245, 0.2);
        }
        
        .toggle-text {
            color: var(--dark-color);
            font-size: 14px;
        }
        
        .toggle-btn {
            color: var(--primary-color);
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-block;
            margin-left: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            position: relative;
        }
        
        .toggle-btn::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 2px;
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            left: 0;
            bottom: -2px;
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.4s ease;
        }
        
        .toggle-btn:hover {
            color: var(--secondary-color);
            text-shadow: 0 0 5px rgba(76, 110, 245, 0.5);
        }
        
        .toggle-btn:hover::after {
            transform: scaleX(1);
            transform-origin: left;
        }
        
        .alert {
            padding: 15px;
            margin-bottom: 25px;
            border-radius: 10px;
            font-weight: 500;
            position: relative;
            overflow: hidden;
        }
        
        .alert-success {
            background-color: rgba(0, 214, 143, 0.15);
            color: var(--success-color);
            border-left: 4px solid var(--success-color);
            box-shadow: 0 4px 15px rgba(0, 214, 143, 0.2);
        }
        
        .alert-error {
            background-color: rgba(255, 61, 113, 0.15);
            color: var(--error-color);
            border-left: 4px solid var(--error-color);
            box-shadow: 0 4px 15px rgba(255, 61, 113, 0.2);
        }
        
        /* Glowing effects */
        .glow-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }
        
        .glow {
            position: absolute;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(76, 110, 245, 0.4) 0%, rgba(76, 110, 245, 0) 70%);
            filter: blur(15px);
        }
        
        .glow:nth-child(1) {
            top: -50px;
            left: -50px;
            background: radial-gradient(circle, rgba(112, 72, 232, 0.4) 0%, rgba(112, 72, 232, 0) 70%);
            animation: float 4s ease-in-out infinite;
        }
        
        .glow:nth-child(2) {
            top: 50%;
            right: -50px;
            background: radial-gradient(circle, rgba(0, 201, 255, 0.4) 0%, rgba(0, 201, 255, 0) 70%);
            animation: float 6s ease-in-out infinite reverse;
        }
        
        .glow:nth-child(3) {
            bottom: -50px;
            left: 50%;
            background: radial-gradient(circle, rgba(76, 110, 245, 0.4) 0%, rgba(76, 110, 245, 0) 70%);
            animation: float 5s ease-in-out infinite 1s;
        }
        
        @media (max-width: 500px) {
            .container {
                border-radius: 15px;
            }
            
            .header {
                padding: 25px 20px;
            }
            
            .form-container {
                padding: 25px;
            }
            
            .school-logo {
                font-size: 40px;
            }
            
            h2 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="glow-container">
        <div class="glow"></div>
        <div class="glow"></div>
        <div class="glow"></div>
    </div>
    
    <div class="header">
        <div class="school-logo">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <h2 id="form-title">Admin Portal</h2>
        <div class="subheading">E-Learning Management System</div>
    </div>
    
    <div class="form-container">
        <!-- Alert for messages -->
        <?php if (isset($error_message)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
            </div>
        <?php endif; ?>
        
        <!-- Login Form -->
        <form method="POST" action="admin_dashboard.php" id="login-form">
            <div class="form-group">
                <label for="identifier">Username or Email</label>
                <input type="text" id="identifier" name="identifier" placeholder="Enter your username or email" required>
                <i class="fas fa-user"></i>
            </div>
            
            <div class="form-group">
                <label for="login-password">Password</label>
                <input type="password" id="login-password" name="password" placeholder="Enter your password" required>
                <i class="fas fa-lock"></i>
            </div>
            
            <button type="submit" name="login" class="btn">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
        </form>
        
        <!-- Signup Form -->
        <form method="POST" action="admin_dashboard.php" id="signup-form" style="display: none;">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Choose a username" required>
                <i class="fas fa-user"></i>
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email address" required>
                <i class="fas fa-envelope"></i>
            </div>
            
            <div class="form-group">
                <label for="signup-password">Password</label>
                <input type="password" id="signup-password" name="password" placeholder="Create a password" required>
                <i class="fas fa-lock"></i>
            </div>
            
            <button type="submit" name="signup" class="btn">
                <i class="fas fa-user-plus"></i> Create Account
            </button>
        </form>
        
        <div class="toggle-container">
            <span class="toggle-text">Don't have an account?</span>
            <span class="toggle-btn" onclick="toggleForms()">Sign Up</span>
        </div>
    </div>
</div>

<script>
    function toggleForms() {
        const loginForm = document.getElementById("login-form");
        const signupForm = document.getElementById("signup-form");
        const toggleText = document.querySelector(".toggle-text");
        const toggleBtn = document.querySelector(".toggle-btn");

        if (loginForm.style.display === "none") {
            loginForm.style.display = "block";
            signupForm.style.display = "none";
            toggleText.innerText = "Don't have an account?";
            toggleBtn.innerText = "Sign Up";
        } else {
            loginForm.style.display = "none";
            signupForm.style.display = "block";
            toggleText.innerText = "Already have an account?";
            toggleBtn.innerText = "Login";
        }
    }
</script>

</body>
</html>