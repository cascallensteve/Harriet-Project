<?php
require_once '../includes/db.php'; // Database connection file

// Start session to check if user is logged in
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: ../index.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$message = '';
$registered_courses = [];
$total_units = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['unit_code'])) {
        $unit_code = strtoupper(trim($_POST['unit_code']));

        try {
            // Fetch course details based on unit code
            $course_stmt = $conn->prepare("SELECT * FROM courses WHERE unit_code = ?");
            $course_stmt->execute([$unit_code]);
            $course = $course_stmt->fetch(PDO::FETCH_ASSOC);

            if ($course) {
                // Check if the student has already registered for the course
                $check_stmt = $conn->prepare("SELECT * FROM course_registrations WHERE student_id = ? AND course_id = ?");
                $check_stmt->execute([$student_id, $course['id']]);

                if ($check_stmt->rowCount() > 0) {
                    $message = "You have already registered for this course.";
                } else {
                    // Calculate total units including the new course
                    $total_units_stmt = $conn->prepare("SELECT SUM(c.unit_value) as total_units FROM course_registrations cr JOIN courses c ON cr.course_id = c.id WHERE cr.student_id = ?");
                    $total_units_stmt->execute([$student_id]);
                    $total_units = $total_units_stmt->fetchColumn() + $course['unit_value'];

                    if ($total_units > 8) {
                        $message = "Registering for this course exceeds the maximum allowed 8 units.";
                    } else {
                        // Register the student for the selected course
                        $stmt = $conn->prepare("INSERT INTO course_registrations (student_id, course_id, registration_date) VALUES (?, ?, NOW())");
                        $stmt->execute([$student_id, $course['id']]);
                        $message = "Course registered successfully!";
                    }
                }
            } else {
                $message = "Invalid unit code. Please try again.";
            }
        } catch (Exception $e) {
            $message = "Error registering course: " . $e->getMessage();
        }
        
    } else {
        $message = "Please enter a unit code.";
    }
}


// Fetch registered courses and total units
$registered_stmt = $conn->prepare("SELECT c.unit_code, c.title, c.unit_value FROM course_registrations cr JOIN courses c ON cr.course_id = c.id WHERE cr.student_id = ?");
$registered_stmt->execute([$student_id]);
$registered_courses = $registered_stmt->fetchAll(PDO::FETCH_ASSOC);

$total_units = array_sum(array_column($registered_courses, 'unit_value'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Registration</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">
    <div class="container mx-auto p-4">
        <!-- Navigation -->
        <nav class="bg-blue-900 w-full p-3 rounded-md shadow-lg text-center">
            <a href="../index.php" class="text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-300">Home</a>
            <a href="course-registration.php" class="text-white px-4 py-2 rounded-md bg-blue-700">Course Registration</a>
            <a href="../logout.php" class="text-white px-4 py-2 rounded-md bg-red-600 hove
::contentReference[oaicite:0]{index=0}
