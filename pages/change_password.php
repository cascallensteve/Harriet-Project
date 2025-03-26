<?php
session_start();
require_once "../includes/db.php"; // This file contains your PDO connection as $conn

$message = "";

function generateToken() {
    // Generate a random 6-digit token
    return str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Step 1: Verify old password and send token
    if (isset($_POST['student_id']) && isset($_POST['old_password']) && !isset($_POST['token'])) {
        $student_id = $_POST['student_id'];
        $old_password = $_POST['old_password'];
        
        // Verify student credentials
        $stmt = $conn->prepare("SELECT id, email, password FROM students WHERE student_id = ?");
        $stmt->execute([$student_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($old_password, $user['password'])) {
            // Generate and store token
            $token = generateToken();
            $expiry = date('Y-m-d H:i:s', strtotime('+15 minutes'));
            
            // Store token in database with expiry time
            $token_stmt = $conn->prepare("INSERT INTO password_reset_tokens (user_id, token, expiry) VALUES (?, ?, ?)");
            $token_stmt->execute([$user['id'], $token, $expiry]);
            
            // Store user id in session
            $_SESSION['reset_user_id'] = $user['id'];
            $_SESSION['reset_email'] = $user['email'];
            
            // Send token by email
            $to = $user['email'];
            $subject = "Your Password Reset Token";
            $body = "Hello,\n\n";
            $body .= "Your password reset token is: $token\n\n";
            $body .= "This token will expire in 15 minutes.\n\n";
            $body .= "Best regards,\nYour Website Team";
            $headers = "From: noreply@yourwebsite.com";
            mail($to, $subject, $body, $headers);
            
            $message = "A 6-digit token has been sent to your email. Please check and enter the token below.";
            $show_token_form = true;
        } else {
            $message = "Invalid student ID or password. Please try again.";
            $show_token_form = false;
        }
    }
    // Step 2: Verify token
    elseif (isset($_POST['token']) && isset($_SESSION['reset_user_id'])) {
        $token = $_POST['token'];
        $user_id = $_SESSION['reset_user_id'];
        
        // Verify token
        $stmt = $conn->prepare("SELECT * FROM password_reset_tokens 
                               WHERE user_id = ? AND token = ? AND expiry > NOW() 
                               ORDER BY created_at DESC LIMIT 1");
        $stmt->execute([$user_id, $token]);
        $token_data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($token_data) {
            // Token is valid, allow password change
            $_SESSION['token_verified'] = true;
            $message = "Token verified successfully. Please set your new password.";
            $show_password_form = true;
            $show_token_form = false;
        } else {
            $message = "Invalid or expired token. Please try again.";
            $show_token_form = true;
            $show_password_form = false;
        }
    }
    // Step 3: Change password
    elseif (isset($_SESSION['token_verified']) && $_SESSION['token_verified'] === true &&
           isset($_POST['new_password']) && isset($_POST['confirm_password'])) {
        
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        $user_id = $_SESSION['reset_user_id'];
        
        // Validate password
        if (strlen($new_password) < 8) {
            $message = "Password must be at least 8 characters long.";
            $show_password_form = true;
        } elseif ($new_password !== $confirm_password) {
            $message = "Passwords do not match.";
            $show_password_form = true;
        } else {
            // Hash the new password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            
            // Update the password
            $update_stmt = $conn->prepare("UPDATE students SET password = ? WHERE id = ?");
            if ($update_stmt->execute([$hashed_password, $user_id])) {
                // Send confirmation email
                $to = $_SESSION['reset_email'];
                $subject = "Your Password Has Been Changed";
                $body = "Hello,\n\n";
                $body .= "Your account password was successfully changed. If you did not perform this change, please contact support immediately.\n\n";
                $body .= "Best regards,\nYour Website Team";
                $headers = "From: noreply@yourwebsite.com";
                mail($to, $subject, $body, $headers);
                
                // Clear session variables
                unset($_SESSION['reset_user_id']);
                unset($_SESSION['reset_email']);
                unset($_SESSION['token_verified']);
                
                // Delete used tokens
                $delete_token = $conn->prepare("DELETE FROM password_reset_tokens WHERE user_id = ?");
                $delete_token->execute([$user_id]);
                
                $message = "Password has been changed successfully. You can now <a href='login.php'>login</a> with your new password.";
                $show_password_form = false;
                $show_token_form = false;
            } else {
                $message = "Error updating password. Please try again.";
                $show_password_form = true;
            }
        }
    }
}

// Determine which form to show by default
$show_token_form = isset($_SESSION['reset_user_id']) && !isset($_SESSION['token_verified']);
$show_password_form = isset($_SESSION['token_verified']) && $_SESSION['token_verified'] === true;
$show_initial_form = !$show_token_form && !$show_password_form;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h2 class="text-center">Reset Password</h2>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($message)) : ?>
                            <div class="alert alert-info"><?= $message ?></div>
                        <?php endif; ?>
                        
                        <?php if ($show_initial_form || (!$show_token_form && !$show_password_form)) : ?>
                            <!-- Initial verification form -->
                            <form method="POST" action="reset_password.php">
                                <div class="mb-3">
                                    <label for="student_id" class="form-label">Student ID:</label>
                                    <input type="text" class="form-control" id="student_id" name="student_id" required>
                                </div>
                                <div class="mb-3">
                                    <label for="old_password" class="form-label">Current Password:</label>
                                    <input type="password" class="form-control" id="old_password" name="old_password" required>
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">Send Reset Token</button>
                                </div>
                            </form>
                        <?php elseif ($show_token_form) : ?>
                            <!-- Token verification form -->
                            <form method="POST" action="reset_password.php">
                                <div class="mb-3">
                                    <label for="token" class="form-label">Enter 6-Digit Token:</label>
                                    <input type="text" class="form-control" id="token" name="token" required pattern="[0-9]{6}" maxlength="6">
                                    <div class="form-text">Please enter the 6-digit code sent to your email.</div>
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">Verify Token</button>
                                </div>
                            </form>
                        <?php elseif ($show_password_form) : ?>
                            <!-- Password Change Form -->
                            <form method="POST" action="reset_password.php">
                                <div class="mb-3">
                                    <label for="new_password" class="form-label">New Password:</label>
                                    <input type="password" class="form-control" id="new_password" name="new_password" required>
                                    <div class="form-text">Password must be at least 8 characters long.</div>
                                </div>
                                <div class="mb-3">
                                    <label for="confirm_password" class="form-label">Confirm New Password:</label>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">Change Password</button>
                                </div>
                            </form>
                        <?php endif; ?>
                        
                        <div class="mt-3 text-center">
                            <a href="login.php">Back to Login</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>