<?php
session_start();

// Database connection details
$host    = 'localhost';
$dbname  = 'elearning';
// $user    = 'your_db_username';  // Replace with your database username
$pass    = '';  // Replace with your database password


$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $conn = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit;
}

$error = "";

// Process the registration form when submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $admin_username   = trim($_POST["admin_username"] ?? "");
    $password         = trim($_POST["password"] ?? "");
    $confirm_password = trim($_POST["confirm_password"] ?? "");

    if (empty($admin_username) || empty($password) || empty($confirm_password)) {
        $error = "Please fill in all fields.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if the username already exists (case-insensitive)
        $query = "SELECT * FROM admins WHERE LOWER(admin_username) = LOWER(?)";
        $stmt  = $conn->prepare($query);
        $stmt->execute([$admin_username]);
        $existing = $stmt->fetch();

        if ($existing) {
            $error = "Username already exists.";
        } else {
            // Hash the password and insert the new admin record
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO admins (admin_username, password) VALUES (?, ?)";
            $stmt  = $conn->prepare($query);
            $result = $stmt->execute([$admin_username, $hashedPassword]);

            if ($result) {
                // Store the newly created admin's primary key (admin_id) in session
                $_SESSION["admin_id"]       = $conn->lastInsertId();
                $_SESSION["admin_username"] = $admin_username;
                echo "<script>
                        alert('Registration successful! Redirecting to admin dashboard...');
                        window.location.href = 'admin_dashboard.php';
                      </script>";
                exit();
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Registration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
      <h2 class="text-center mb-4">Admin Registration</h2>

      <!-- Display error message if needed -->
      <?php if (!empty($error)): ?>
          <script>
            alert("<?= htmlspecialchars($error) ?>");
          </script>
      <?php endif; ?>

      <form method="POST" action="register_admin.php" class="w-50 mx-auto">
          <div class="mb-3">
              <label for="admin_username" class="form-label">Username</label>
              <input type="text" class="form-control" id="admin_username" name="admin_username" required>
          </div>
          <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" class="form-control" id="password" name="password" required>
          </div>
          <div class="mb-3">
              <label for="confirm_password" class="form-label">Confirm Password</label>
              <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
          </div>
          <div class="mb-3 form-check">
              <input type="checkbox" class="form-check-input" id="showPassword">
              <label class="form-check-label" for="showPassword">Show Password</label>
          </div>
          <button type="submit" class="btn btn-success w-100">Register</button>
      </form>
      <div class="text-center mt-3">
          <p>Already have an account? <a href="admin_login.php">Login here</a></p>
      </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.getElementById('showPassword').addEventListener('change', function() {
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('confirm_password');
        const type = this.checked ? 'text' : 'password';
        passwordInput.type = type;
        confirmInput.type = type;
    });
  </script>
</body>
</html>
