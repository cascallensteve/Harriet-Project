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
  <title>Student Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
      <h2 class="text-center mb-4">Student Login</h2>
      <?php if (!empty($error)) : ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <form method="POST" action="login.php" class="w-50 mx-auto">
          <div class="mb-3">
              <label for="student_id" class="form-label">Student ID</label>
              <input type="text" class="form-control" id="student_id" name="student_id" required>
          </div>
          <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" class="form-control" id="password" name="password" required>
          </div>
          <button type="submit" class="btn btn-primary w-100">Log In</button>
      </form>
  </div>
</body>
</html>
