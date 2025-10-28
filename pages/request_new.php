<?php
session_start();
require_once "../includes/db.php";

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$message = '';
$message_type = '';

// Fetch student details
$query = "SELECT student_id, full_name, email, intake, course FROM students WHERE student_id = ?";
$stmt = $conn->prepare($query);
$stmt->execute([$student_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    echo "Student not found.";
    exit();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $request_type = trim($_POST['request_type']);
    $department = trim($_POST['department']);
    $request_details = trim($_POST['request_details']);

    if (empty($request_type) || empty($department) || empty($request_details)) {
        $message = "All fields are required.";
        $message_type = "error";
    } else {
        $insert_query = "INSERT INTO requests (student_id, full_name, email, intake, course, request_type, department, request_details, status) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending')";
        $insert_stmt = $conn->prepare($insert_query);
        
        if ($insert_stmt->execute([
            $student['student_id'],
            $student['full_name'],
            $student['email'],
            $student['intake'],
            $student['course'],
            $request_type,
            $department,
            $request_details
        ])) {
            $message = "Request submitted successfully! We will review it soon.";
            $message_type = "success";
            // Clear form
            $_POST = [];
        } else {
            $message = "Error submitting request. Please try again.";
            $message_type = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Request Form | Mawego TTC</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-green-50 via-white to-blue-50">
    <!-- Header -->
    <div class="bg-white shadow-lg border-b-4 border-green-600">
        <div class="container mx-auto p-4 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <img src="../assets/images/mawego1.jpg" alt="School Logo" class="h-16 w-auto rounded-lg shadow-md">
                <div>
                    <h1 class="font-bold text-green-700 text-2xl">Mawego TTC</h1>
                    <p class="text-sm text-blue-600 font-semibold">Student Request Form</p>
                </div>
            </div>
            <div class="hidden md:flex items-center space-x-4">
                <a href="students_dashboard.php" class="text-gray-700 hover:text-green-700 font-semibold">
                    <i class="fas fa-home mr-2"></i>Dashboard
                </a>
                <a href="logout.php" class="text-white bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg font-semibold">
                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto p-6 max-w-2xl">
        <!-- Page Title -->
        <div class="mb-8">
            <h2 class="text-4xl font-bold text-gray-800 mb-2">Submit a Request</h2>
            <p class="text-gray-600">Please fill out the form below to submit your request. Your information will be automatically filled.</p>
        </div>

        <!-- Message Alert -->
        <?php if (!empty($message)): ?>
            <div class="mb-6 p-4 rounded-lg <?php echo $message_type === 'success' ? 'bg-green-100 text-green-700 border border-green-400' : 'bg-red-100 text-red-700 border border-red-400'; ?>">
                <i class="fas <?php echo $message_type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?> mr-2"></i>
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <!-- Request Form -->
        <form method="POST" action="" class="bg-white shadow-xl rounded-2xl p-8 border border-green-100">
            
            <!-- Auto-filled Student Information Section -->
            <div class="mb-8 pb-8 border-b-2 border-gray-200">
                <h3 class="text-xl font-bold text-green-700 mb-6 flex items-center">
                    <i class="fas fa-user-circle mr-3 text-2xl"></i> Your Information
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Full Name -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-user text-green-600 mr-2"></i>Full Name
                        </label>
                        <input type="text" value="<?php echo htmlspecialchars($student['full_name']); ?>" 
                               class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg bg-gray-50 text-gray-800 font-semibold cursor-not-allowed" 
                               disabled>
                        <p class="text-xs text-gray-500 mt-1">Auto-filled from your profile</p>
                    </div>

                    <!-- Student ID -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-id-card text-green-600 mr-2"></i>Student ID
                        </label>
                        <input type="text" value="<?php echo htmlspecialchars($student['student_id']); ?>" 
                               class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg bg-gray-50 text-gray-800 font-semibold cursor-not-allowed" 
                               disabled>
                        <p class="text-xs text-gray-500 mt-1">Auto-filled from your profile</p>
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-envelope text-green-600 mr-2"></i>Email Address
                        </label>
                        <input type="email" value="<?php echo htmlspecialchars($student['email']); ?>" 
                               class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg bg-gray-50 text-gray-800 font-semibold cursor-not-allowed" 
                               disabled>
                        <p class="text-xs text-gray-500 mt-1">Auto-filled from your profile</p>
                    </div>

                    <!-- Intake -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-calendar text-green-600 mr-2"></i>Intake
                        </label>
                        <input type="text" value="<?php echo htmlspecialchars($student['intake']); ?>" 
                               class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg bg-gray-50 text-gray-800 font-semibold cursor-not-allowed" 
                               disabled>
                        <p class="text-xs text-gray-500 mt-1">Auto-filled from your profile</p>
                    </div>

                    <!-- Course -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-graduation-cap text-green-600 mr-2"></i>Course
                        </label>
                        <input type="text" value="<?php echo htmlspecialchars($student['course']); ?>" 
                               class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg bg-gray-50 text-gray-800 font-semibold cursor-not-allowed" 
                               disabled>
                        <p class="text-xs text-gray-500 mt-1">Auto-filled from your profile</p>
                    </div>
                </div>
            </div>

            <!-- Request Details Section -->
            <div>
                <h3 class="text-xl font-bold text-blue-700 mb-6 flex items-center">
                    <i class="fas fa-clipboard-list mr-3 text-2xl"></i> Request Details
                </h3>

                <!-- Request Type -->
                <div class="mb-6">
                    <label for="request_type" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-list text-blue-600 mr-2"></i>Request Type <span class="text-red-600">*</span>
                    </label>
                    <select name="request_type" id="request_type" required 
                            class="w-full px-4 py-3 border-2 border-blue-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white text-gray-800 font-semibold">
                        <option value="">-- Select Request Type --</option>
                        <option value="Academic">📚 Academic</option>
                        <option value="Finance">💰 Finance</option>
                        <option value="Accommodation">🏠 Accommodation</option>
                        <option value="IT Support">💻 IT Support</option>
                        <option value="Library">📖 Library</option>
                        <option value="Sports">⚽ Sports</option>
                        <option value="Health Services">🏥 Health Services</option>
                        <option value="Administration">📋 Administration</option>
                        <option value="Examinations">📝 Examinations</option>
                        <option value="Student Affairs">👥 Student Affairs</option>
                        <option value="Other">❓ Other</option>
                    </select>
                </div>

                <!-- Department -->
                <div class="mb-6">
                    <label for="department" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-building text-blue-600 mr-2"></i>Department <span class="text-red-600">*</span>
                    </label>
                    <input type="text" name="department" id="department" placeholder="e.g., Computer Science, Engineering, etc." required
                           class="w-full px-4 py-3 border-2 border-blue-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white text-gray-800">
                </div>

                <!-- Request Details -->
                <div class="mb-8">
                    <label for="request_details" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-pen-fancy text-blue-600 mr-2"></i>Request Details <span class="text-red-600">*</span>
                    </label>
                    <textarea name="request_details" id="request_details" rows="6" placeholder="Please describe your request in detail..." required
                              class="w-full px-4 py-3 border-2 border-blue-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white text-gray-800 resize-none"></textarea>
                    <p class="text-xs text-gray-500 mt-1">Minimum 10 characters required</p>
                </div>

                <!-- Submit Button -->
                <div class="flex gap-4">
                    <button type="submit" class="flex-1 bg-gradient-to-r from-green-600 to-green-500 text-white font-bold py-3 px-6 rounded-lg hover:from-green-700 hover:to-green-600 transition shadow-lg flex items-center justify-center">
                        <i class="fas fa-paper-plane mr-2"></i> Submit Request
                    </button>
                    <a href="students_dashboard.php" class="flex-1 bg-gray-300 text-gray-800 font-bold py-3 px-6 rounded-lg hover:bg-gray-400 transition shadow-lg flex items-center justify-center">
                        <i class="fas fa-times mr-2"></i> Cancel
                    </a>
                </div>
            </div>
        </form>

        <!-- Info Box -->
        <div class="mt-8 bg-blue-50 border-l-4 border-blue-600 p-6 rounded-lg">
            <h4 class="font-bold text-blue-700 mb-2 flex items-center">
                <i class="fas fa-info-circle mr-2"></i> Important Information
            </h4>
            <ul class="text-sm text-gray-700 space-y-2">
                <li>✓ Your personal information is automatically filled from your profile</li>
                <li>✓ All requests are reviewed by the administration team</li>
                <li>✓ You will receive updates about your request via email</li>
                <li>✓ Please provide detailed information for faster resolution</li>
                <li>✓ Requests are typically reviewed within 2-3 business days</li>
            </ul>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-gray-800 to-gray-900 text-gray-300 mt-12 py-8">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; <?php echo date("Y"); ?> Mawego Technical Training College. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
