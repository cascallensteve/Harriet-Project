<?php
session_start();
require_once "../includes/db.php"; // This file should create a PDO connection in $conn

// Create the admins table if it doesn't exist
$tableSql = "CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_username VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;";
$conn->exec($tableSql);


$error = "";

// Process the registration form when submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $admin_username = trim($_POST["admin_username"] ?? "");
    $password = trim($_POST["password"] ?? "");
    $confirm_password = trim($_POST["confirm_password"] ?? "");

    if (empty($admin_username) || empty($password) || empty($confirm_password)) {
        $error = "Please fill in all fields.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if the username already exists (case-insensitive)
        $query = "SELECT * FROM admins WHERE LOWER(admin_username) = LOWER(?)";
        $stmt = $conn->prepare($query);
        $stmt->execute([$admin_username]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing) {
            $error = "Username already exists.";
        } else {
            // Hash the password and insert the new admin record
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO admins (admin_username, password) VALUES (?, ?)";
            $stmt = $conn->prepare($query);
            $result = $stmt->execute([$admin_username, $hashedPassword]);

            if ($result) {
                $newAdminId = $conn->lastInsertId();
                $_SESSION["admin_id"] = $newAdminId;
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

      <!-- Display error message as an alert if needed -->
      <?php if (!empty($error)): ?>
          <script>
            alert("<?= htmlspecialchars($error) ?>");
          </script>
      <?php endif; ?>

      <!-- Form action now points to register_admin.php (or is left empty) -->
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
          <p>Already have an account? <a href="login.php">Login here</a></p>
      </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Toggle password visibility for both password fields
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
