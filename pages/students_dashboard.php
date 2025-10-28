<?php
session_start();
require_once "../includes/db.php"; // Ensure your database connection file is included

// Check if the student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: ../pages/login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Fetch student details from the database
$query = "SELECT * FROM students WHERE student_id = ?";
$stmt = $conn->prepare($query);
$stmt->execute([$student_id]); // ✅ Correct PDO syntax
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    echo "Student not found.";
    exit();
}

// Fetch enrolled courses
$courses = [];
$course_query = "SELECT c.id, c.title, c.description, c.instructor, c.image 
                 FROM courses c 
                 JOIN enrollments e ON c.id = e.course_id 
                 WHERE e.student_id = ?";
$course_stmt = $conn->prepare($course_query);
$course_stmt->execute([$student_id]); // ✅ Correct PDO syntax
$courses = $course_stmt->fetchAll(PDO::FETCH_ASSOC); // Fetch all courses

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | Mawego TTC</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            scroll-behavior: smooth;
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 30, 0.2);
        }
        
        .nav-link {
            position: relative;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 50%;
            background-color: #3B82F6;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover::after {
            width: 100%;
            left: 0;
        }
        
        /* Scrollbar styling */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #1e293b;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #3B82F6;
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #2563eb;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-green-50 via-white to-blue-50 text-gray-800">
    <div class="min-h-screen flex flex-col">
        <!-- Logo and Header -->
        <div class="bg-white shadow-lg border-b-4 border-green-600">
            <div class="container mx-auto p-4 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <img src="../assets/images/mawego1.jpg" alt="School Logo" class="h-16 w-auto rounded-lg shadow-md">
                    <div>
                        <h1 class="font-bold text-green-700 text-2xl">Mawego TTC</h1>
                        <p class="text-sm text-gray-300">E-Learning Platform</p>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-2">
                    <span class="text-gray-300"><?php echo date("l, F j, Y"); ?></span>
                    <div class="h-4 w-4 bg-green-500 rounded-full animate-pulse"></div>
                </div>
            </div>
        </div>

        <!-- Welcome Banner -->
        <div class="bg-gradient-to-r from-green-600 via-green-500 to-blue-600 text-white shadow-xl">
            <div class="container mx-auto px-4 py-14 text-center md:text-left md:flex md:items-center md:justify-between">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold">Welcome, <?php echo htmlspecialchars($student['full_name']); ?>!</h1>
                    <p class="mt-2 text-blue-200">Your Student Portal Dashboard</p>
                </div>
                <div class="mt-6 md:mt-0">
                    <div class="bg-white bg-opacity-10 p-4 rounded-lg backdrop-blur-sm border border-white border-opacity-20 shadow-lg">
                        <p class="text-sm text-blue-200">Student ID</p>
                        <p class="font-mono text-xl font-bold"><?php echo htmlspecialchars($student['student_id']); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="bg-white sticky top-0 z-50 shadow-lg border-b-2 border-green-500">
            <div class="container mx-auto px-4">
                <div class="flex flex-col md:flex-row justify-between">
                    <div class="flex flex-wrap justify-center p-2">
                        <a href="students_dashboard.php" class="nav-link text-green-700 font-semibold px-4 py-3 hover:text-green-800 rounded-md transition flex items-center">
                            <i class="fas fa-home mr-2"></i> HOME
                        </a>
                        <a href="student_fee.php" class="nav-link text-green-700 font-semibold px-4 py-3 hover:text-green-800 rounded-md transition flex items-center">
                            <i class="fas fa-dollar-sign mr-2"></i> FEES
                        </a>
                        <a href="timetable.php" class="nav-link text-green-700 font-semibold px-4 py-3 hover:text-green-800 rounded-md transition flex items-center">
                            <i class="fas fa-calendar-alt mr-2"></i> TIMETABLES
                        </a>
                        <a href="course-registration.php" class="nav-link text-green-700 font-semibold px-4 py-3 hover:text-green-800 rounded-md transition flex items-center">
                            <i class="fas fa-book-open mr-2"></i> COURSE REGISTRATION
                        </a>
                        <a href="#" class="nav-link text-green-700 font-semibold px-4 py-3 hover:text-green-800 rounded-md transition flex items-center">
                            <i class="fas fa-chart-line mr-2"></i> RESULTS
                        </a>
                        <a href="assignments.php" class="nav-link text-green-700 font-semibold px-4 py-3 hover:text-green-800 rounded-md transition flex items-center">
                            <i class="fas fa-tasks mr-2"></i> ASSIGNMENTS
                        </a>
                        <a href="change_password.php" class="nav-link text-green-700 font-semibold px-4 py-3 hover:text-green-800 rounded-md transition flex items-center">
                            <i class="fas fa-key mr-2"></i> CHANGE PASSWORD
                        </a>
                        <a href="request_new.php" class="nav-link text-green-700 font-semibold px-4 py-3 hover:text-green-800 rounded-md transition flex items-center">
                            <i class="fas fa-envelope mr-2"></i> SEND REQUESTS
                        </a>
                    </div>
                    <div class="flex justify-center p-2">
                        <a href="profile.php" class="text-blue-700 font-medium px-4 py-2 bg-slate-700 hover:bg-slate-600 rounded-md transition flex items-center mx-2">
                            <i class="fas fa-user mr-2"></i> PROFILE
                        </a>
                        <a href="logout.php" class="text-white font-medium px-4 py-2 bg-red-600 hover:bg-red-500 rounded-md transition flex items-center">
                            <i class="fas fa-sign-out-alt mr-2"></i> SIGN OUT
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <main class="container mx-auto p-4 flex-grow">
            <!-- Dashboard Stats -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <div class="bg-slate-800 p-6 rounded-lg shadow-md card-hover border-t-4 border-blue-500">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-300 text-sm">Course</p>
                            <p class="font-semibold text-lg text-blue-700"><?php echo htmlspecialchars($student['course']); ?></p>
                        </div>
                        <div class="bg-blue-900 p-3 rounded-full">
                            <i class="fas fa-graduation-cap text-blue-400"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-slate-800 p-6 rounded-lg shadow-md card-hover border-t-4 border-green-500">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-300 text-sm">Intake</p>
                            <p class="font-semibold text-lg text-green-700"><?php echo htmlspecialchars($student['intake']); ?></p>
                        </div>
                        <div class="bg-green-900 p-3 rounded-full">
                            <i class="fas fa-users text-green-400"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-slate-800 p-6 rounded-lg shadow-md card-hover border-t-4 border-purple-500">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-300 text-sm">Enrolled Courses</p>
                            <p class="font-semibold text-lg text-purple-300"><?php echo count($courses); ?></p>
                        </div>
                        <div class="bg-purple-900 p-3 rounded-full">
                            <i class="fas fa-book text-purple-400"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-slate-800 p-6 rounded-lg shadow-md card-hover border-t-4 border-amber-500">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-300 text-sm">Admission Date</p>
                            <p class="font-semibold text-lg text-amber-300"><?php echo htmlspecialchars(date("M d, Y", strtotime($student['admission_date']))); ?></p>
                        </div>
                        <div class="bg-amber-900 p-3 rounded-full">
                            <i class="fas fa-calendar-check text-amber-400"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Student Information Section -->
            <section class="mb-8 bg-white shadow-xl rounded-2xl overflow-hidden border border-green-100">
                <div class="bg-gradient-to-r from-green-600 via-green-500 to-blue-600 px-6 py-4">
                    <h2 class="text-2xl font-bold text-white flex items-center">
                        <i class="fas fa-user-circle mr-2"></i> Student Information
                    </h2>
                </div>
                
                <div class="p-6">
                    <!-- Password Input -->
                    <div id="passwordContainer" class="text-center mb-6 bg-slate-700 p-4 rounded-lg border border-slate-600">
                        <p class="text-sm text-blue-700 mb-2"><i class="fas fa-lock mr-1"></i> Your information is protected</p>
                        <div class="flex items-center justify-center space-x-2">
                            <input type="password" id="infoPassword" placeholder="Enter Student ID to Unlock" 
                                   class="p-2 border border-slate-600 bg-slate-800 text-gray-200 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <button id="toggleButton" onclick="toggleLock()" 
                                    class="bg-blue-600 text-white px-4 py-2 rounded flex items-center hover:bg-blue-700 transition">
                                <i class="fas fa-unlock-alt mr-1"></i> Unlock
                            </button>
                        </div>
                    </div>

                    <!-- Hidden Student Information -->
                    <div id="studentInfo" class="hidden">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="bg-slate-700 p-4 rounded-lg">
                                <p class="flex items-center mb-3">
                                    <span class="bg-blue-900 p-2 rounded-full mr-3"><i class="fas fa-user text-blue-400"></i></span>
                                    <span><span class="font-medium text-gray-300">Full Name:</span> <span class="text-blue-700"><?php echo htmlspecialchars($student['full_name']); ?></span></span>
                                </p>
                                <p class="flex items-center mb-3">
                                    <span class="bg-blue-900 p-2 rounded-full mr-3"><i class="fas fa-id-card text-blue-400"></i></span>
                                    <span><span class="font-medium text-gray-300">Student ID:</span> <span class="text-blue-700"><?php echo htmlspecialchars($student['student_id']); ?></span></span>
                                </p>
                                <p class="flex items-center mb-3">
                                    <span class="bg-blue-900 p-2 rounded-full mr-3"><i class="fas fa-envelope text-blue-400"></i></span>
                                    <span><span class="font-medium text-gray-300">Email:</span> <span class="text-blue-700"><?php echo htmlspecialchars($student['email']); ?></span
                                    </p>
                                <p class="flex items-center">
                                    <span class="bg-blue-900 p-2 rounded-full mr-3"><i class="fas fa-phone text-blue-400"></i></span>
                                    <span><span class="font-medium text-gray-300">Phone:</span> <span class="text-blue-700"><?php echo htmlspecialchars($student['phone'] ?? 'Not provided'); ?></span></span>
                                </p>
                            </div>
                            <div class="bg-slate-700 p-4 rounded-lg">
                                <p class="flex items-center mb-3">
                                    <span class="bg-blue-900 p-2 rounded-full mr-3"><i class="fas fa-graduation-cap text-blue-400"></i></span>
                                    <span><span class="font-medium text-gray-300">Course:</span> <span class="text-blue-700"><?php echo htmlspecialchars($student['course']); ?></span></span>
                                </p>
                                <p class="flex items-center mb-3">
                                    <span class="bg-blue-900 p-2 rounded-full mr-3"><i class="fas fa-users text-blue-400"></i></span>
                                    <span><span class="font-medium text-gray-300">Intake:</span> <span class="text-blue-700"><?php echo htmlspecialchars($student['intake']); ?></span></span>
                                </p>
                                <p class="flex items-center mb-3">
                                    <span class="bg-blue-900 p-2 rounded-full mr-3"><i class="fas fa-calendar-alt text-blue-400"></i></span>
                                    <span><span class="font-medium text-gray-300">Admission Date:</span> <span class="text-blue-700"><?php echo htmlspecialchars($student['admission_date']); ?></span></span>
                                </p>
                                <p class="flex items-center">
                                    <span class="bg-blue-900 p-2 rounded-full mr-3"><i class="fas fa-university text-blue-400"></i></span>
                                    <span><span class="font-medium text-gray-300">Department:</span> <span class="text-blue-700"><?php echo htmlspecialchars($student['department'] ?? 'Not specified'); ?></span></span>
                                </p>
                            </div>
                        </div>
                        <div class="bg-slate-700 mt-4 p-3 rounded text-sm text-blue-700 flex items-center">
                            <i class="fas fa-info-circle mr-2"></i>
                            <span>Your details will be automatically hidden after 20 seconds for security.</span>
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- Recent Announcements -->
            <section class="mb-8 bg-white shadow-xl rounded-2xl overflow-hidden border border-green-100">
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                    <h2 class="text-2xl font-bold text-white flex items-center">
                        <i class="fas fa-bullhorn mr-2"></i> Recent Announcements
                    </h2>
                </div>
                
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="bg-gradient-to-r from-yellow-50 to-orange-50 p-5 rounded-xl border-l-4 border-yellow-500">
                            <div class="flex justify-between items-start">
                                <h3 class="font-semibold text-yellow-700">End of Semester Exams</h3>
                                <span class="text-xs text-gray-300">7 days ago</span>
                            </div>
                            <p class="text-gray-700 mt-2">Final exams will begin on March 20th. Please ensure all coursework is submitted before March 15th.</p>
                        </div>
                        
                        <div class="bg-gradient-to-r from-yellow-50 to-orange-50 p-5 rounded-xl border-l-4 border-green-500">
                            <div class="flex justify-between items-start">
                                <h3 class="font-semibold text-green-700">New Course Materials Available</h3>
                                <span class="text-xs text-gray-300">2 days ago</span>
                            </div>
                            <p class="text-gray-700 mt-2">Updated course materials for Programming Fundamentals have been uploaded. Please check your course page.</p>
                        </div>
                        
                        <div class="bg-gradient-to-r from-yellow-50 to-orange-50 p-5 rounded-xl border-l-4 border-blue-500">
                            <div class="flex justify-between items-start">
                                <h3 class="font-semibold text-blue-700">Campus Maintenance Notice</h3>
                                <span class="text-xs text-gray-300">Today</span>
                            </div>
                            <p class="text-gray-700 mt-2">The library will be closed for maintenance on Saturday, March 15th. Online resources will remain available.</p>
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- Upcoming Deadlines -->
            <section class="mb-8 bg-white shadow-xl rounded-2xl overflow-hidden border border-green-100">
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                    <h2 class="text-2xl font-bold text-white flex items-center">
                        <i class="fas fa-clock mr-2"></i> Upcoming Deadlines
                    </h2>
                </div>
                
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="bg-gradient-to-r from-yellow-50 to-orange-50 p-5 rounded-xl border-l-4 border-red-500 flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="bg-red-900 p-2 rounded-full mr-3">
                                    <i class="fas fa-file-alt text-red-400"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-red-300">Database Assignment</h3>
                                    <p class="text-gray-300 text-sm">SQL Project - Part 2</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-gray-300 font-semibold">Mar 14, 2025</p>
                                <p class="text-red-400 text-sm">2 days left</p>
                            </div>
                        </div>
                        
                        <div class="bg-gradient-to-r from-yellow-50 to-orange-50 p-5 rounded-xl border-l-4 border-orange-500 flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="bg-orange-900 p-2 rounded-full mr-3">
                                    <i class="fas fa-book text-orange-400"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-orange-700">Programming Fundamentals</h3>
                                    <p class="text-gray-300 text-sm">Final Project Submission</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-gray-300 font-semibold">Mar 18, 2025</p>
                                <p class="text-orange-400 text-sm">6 days left</p>
                            </div>
                        </div>
                        
                        <div class="bg-gradient-to-r from-yellow-50 to-orange-50 p-5 rounded-xl border-l-4 border-blue-500 flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="bg-blue-900 p-2 rounded-full mr-3">
                                    <i class="fas fa-tasks text-blue-400"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-blue-700">Networking Basics</h3>
                                    <p class="text-gray-300 text-sm">Lab Report</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-gray-300 font-semibold">Mar 25, 2025</p>
                                <p class="text-blue-400 text-sm">13 days left</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
        
        <!-- Footer -->
        <footer class="bg-gradient-to-r from-gray-800 to-gray-900 pt-8 pb-4 text-gray-300">
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div>
                        <h3 class="text-lg font-semibold text-white mb-4">Mawego TTC</h3>
                        <p class="mb-4">Empowering students with knowledge and skills for a better future.</p>
                        <div class="flex space-x-4">
                            <a href="#" class="text-blue-400 hover:text-blue-700"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="text-blue-400 hover:text-blue-700"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="text-blue-400 hover:text-blue-700"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="text-blue-400 hover:text-blue-700"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                    
                    <div>
                        <h3 class="text-lg font-semibold text-white mb-4">Quick Links</h3>
                        <ul class="space-y-2">
                            <li><a href="#" class="hover:text-blue-700 transition flex items-center"><i class="fas fa-chevron-right text-xs mr-2 text-blue-400"></i> Academic Calendar</a></li>
                            <li><a href="#" class="hover:text-blue-700 transition flex items-center"><i class="fas fa-chevron-right text-xs mr-2 text-blue-400"></i> Library Resources</a></li>
                            <li><a href="#" class="hover:text-blue-700 transition flex items-center"><i class="fas fa-chevron-right text-xs mr-2 text-blue-400"></i> Student Resources</a></li>
                            <li><a href="#" class="hover:text-blue-700 transition flex items-center"><i class="fas fa-chevron-right text-xs mr-2 text-blue-400"></i> Campus Services</a></li>
                            <li><a href="#" class="hover:text-blue-700 transition flex items-center"><i class="fas fa-chevron-right text-xs mr-2 text-blue-400"></i> Academic Policies</a></li>
                        </ul>
                    </div>
                    
                    <div>
                        <h3 class="text-lg font-semibold text-white mb-4">Contact Us</h3>
                        <ul class="space-y-2">
                            <li class="flex items-start"><i class="fas fa-map-marker-alt mt-1 mr-3 text-blue-400"></i> Mawego TTC, Homa Bay County, Kenya</li>
                            <li class="flex items-start"><i class="fas fa-phone mt-1 mr-3 text-blue-400"></i> +254 700 000 000</li>
                            <li class="flex items-start"><i class="fas fa-envelope mt-1 mr-3 text-blue-400"></i> info@mawegotech.ac.ke</li>
                            <li class="flex items-start"><i class="fas fa-clock mt-1 mr-3 text-blue-400"></i> Mon-Fri: 8:00 AM - 5:00 PM</li>
                        </ul>
                    </div>
                    
                    <div>
                        <h3 class="text-lg font-semibold text-white mb-4">Newsletter</h3>
                        <p class="mb-4">Subscribe to our newsletter for latest updates and events.</p>
                        <form class="flex flex-col space-y-2">
                            <input type="email" placeholder="Your Email Address" class="p-2 bg-slate-700 border border-slate-600 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-200">
                            <button type="submit" class="bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700 transition">Subscribe</button>
                        </form>
                    </div>
                </div>
                
                <div class="border-t border-slate-700 mt-8 pt-4 text-center">
                    <p>&copy; <?php echo date("Y"); ?> Mawego Technical Training College. All rights reserved.</p>
                    <div class="flex justify-center space-x-4 mt-2 text-sm">
                        <a href="#" class="hover:text-blue-700 transition">Privacy Policy</a>
                        <span class="text-slate-600">|</span>
                        <a href="#" class="hover:text-blue-700 transition">Terms of Service</a>
                        <span class="text-slate-600">|</span>
                        <a href="#" class="hover:text-blue-700 transition">Sitemap</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- JavaScript -->
    <script>
        function toggleLock() {
            const password = document.getElementById('infoPassword').value;
            const studentId = "<?php echo htmlspecialchars($student['student_id']); ?>";
            
            if (password === studentId) {
                document.getElementById('passwordContainer').classList.add('hidden');
                document.getElementById('studentInfo').classList.remove('hidden');
                
                // Auto-hide after 20 seconds
                setTimeout(() => {
                    document.getElementById('passwordContainer').classList.remove('hidden');
                    document.getElementById('studentInfo').classList.add('hidden');
                    document.getElementById('infoPassword').value = '';
                }, 20000);
                
            } else {
                alert('Incorrect Student ID. Please try again.');
            }
        }
        
        // Current date-time display
        function updateClock() {
            const now = new Date();
            const time = now.toLocaleTimeString();
            const clockElement = document.getElementById('clock');
            if (clockElement) {
                clockElement.textContent = time;
            }
        }
        
        setInterval(updateClock, 1000);
        updateClock();
    </script>
</body>
</html>
