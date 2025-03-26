<?php
session_start();
require_once '../includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = trim($_POST['student_id']);
    $password = trim($_POST['password']);

    try {
        $stmt = $conn->prepare("SELECT student_id, full_name FROM students WHERE student_id = :student_id");
        $stmt->execute(['student_id' => $student_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Check if user exists and entered password matches full name
        if ($user && isset($user['full_name']) && $password === $user['full_name']) {
            $_SESSION['student_id'] = $user['student_id'];
            $_SESSION['full_name'] = $user['full_name'];
            header("Location: students_dashboard.php");
            exit();
        } else {
            $error = "Invalid Student ID or Password.";
        }
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Student Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* General page styling */
        body {
            background: linear-gradient(135deg, #1a1a2e, #16213e, #0f3460);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 20px;
            color: #e0e0e0;
        }

        /* Login container */
        .login-container {
            background: rgba(30, 41, 59, 0.9);
            padding: 2.5rem;
            border-radius: 12px;
            box-shadow: 0px 10px 40px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 420px;
            text-align: center;
            margin-bottom: 24px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }

        /* Title */
        h2 {
            font-size: 28px;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 1.5rem;
            letter-spacing: 0.5px;
        }

        /* Input fields */
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 14px;
            margin-top: 8px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            font-size: 16px;
            transition: 0.3s;
            background-color: rgba(15, 23, 42, 0.7);
            color: #ffffff;
        }

        /* Input focus effect */
        input:focus {
            border-color: #60a5fa;
            box-shadow: 0px 0px 12px rgba(96, 165, 250, 0.4);
            outline: none;
        }

        /* Labels */
        label {
            display: block;
            text-align: left;
            margin-bottom: 5px;
            color: #d1d5db;
            font-weight: 500;
        }

        /* Submit button */
        button {
            width: 100%;
            background: linear-gradient(to right, #3b82f6, #60a5fa);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 20px;
            letter-spacing: 0.5px;
        }

        /* Hover effect */
        button:hover {
            background: linear-gradient(to right, #2563eb, #3b82f6);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        /* Error message */
        .error {
            color: #f87171;
            font-size: 14px;
            margin-bottom: 15px;
            font-weight: 500;
        }

        /* Enrollment section */
        .enrollment-section {
            background: rgba(30, 41, 59, 0.8);
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0px 10px 40px rgba(0, 0, 0, 0.25);
            width: 100%;
            max-width: 420px;
            text-align: center;
            margin-top: 20px;
            animation: slideUp 1s ease-in-out;
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }

        .enrollment-section h3 {
            font-size: 22px;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 0.8rem;
        }

        .enrollment-section p {
            color: #d1d5db;
            margin-bottom: 1.2rem;
            line-height: 1.6;
        }

        .enrollment-section a {
            display: inline-block;
            background: linear-gradient(to right, #2dd4bf, #22d3ee);
            color: #0f172a;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
            letter-spacing: 0.5px;
        }

        .enrollment-section a:hover {
            background: linear-gradient(to right, #14b8a6, #06b6d4);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(20, 184, 166, 0.3);
        }

        /* Animation for the arrow */
        @keyframes bounce {
            0%, 100% {
                transform: translateX(0);
            }
            50% {
                transform: translateX(10px);
            }
        }

        .bounce-arrow {
            animation: bounce 1.2s infinite;
            color: #f472b6;
            font-size: 24px;
        }

        /* Slide-up animation for enrollment section */
        @keyframes slideUp {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Logo animation */
        .logo {
            margin-bottom: 20px;
            position: relative;
            display: inline-block;
        }

        .logo::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 25%;
            width: 50%;
            height: 4px;
            background: linear-gradient(to right, #3b82f6, #60a5fa);
            border-radius: 2px;
        }

        /* Form field spacing */
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        /* Forgot password link */
        .forgot-password {
            display: block;
            text-align: right;
            color: #93c5fd;
            font-size: 14px;
            margin-top: 8px;
            text-decoration: none;
        }

        .forgot-password:hover {
            color: #bfdbfe;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="flex flex-col items-center">
        <!-- Login Container -->
        <div class="login-container">
            <div class="logo">
                <h2 class="text-2xl font-semibold text-center mb-6">Student Portal</h2>
            </div>
            
            <?php if (isset($error)): ?>
                <p class="error"><?php echo $error; ?></p>
            <?php endif; ?>
            
            <form action="" method="POST">
                <div class="form-group">
                    <label for="student_id">Student ID</label>
                    <input type="text" id="student_id" name="student_id" required 
                           placeholder="Enter your student ID">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required 
                           placeholder="Enter your password">
                    <a href="#" class="forgot-password">Forgot password?</a>
                </div>
                
                <button type="submit">
                    Sign In
                </button>
            </form>
        </div>

        <!-- Enrollment Section -->
        <div class="enrollment-section">
            <h3>Not Enrolled Yet?</h3>
            <p>Join our E-Learning platform today and gain access to quality education anytime, anywhere.</p>
            <div class="flex items-center justify-center mt-5">
                <span class="bounce-arrow">➡</span>
                <a href="../mawego Elearning/index.html" class="ml-4">
                    Enroll Now
                </a>
            </div>
        </div>
    </div>
</body>
</html>