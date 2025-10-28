<?php
session_start();
require_once '../includes/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = trim($_POST['student_id']);
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course']);
    $intake = trim($_POST['intake']);
    $admission_date = trim($_POST['admission_date']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("SELECT * FROM students WHERE student_id = ? OR email = ?");
    $stmt->execute([$student_id, $email]);
    
    if ($stmt->rowCount() > 0) {
        $error = "Student ID or Email already exists!";
    } else {
        $stmt = $conn->prepare("INSERT INTO students (student_id, full_name, email, course, intake, admission_date, password) 
                                VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$student_id, $full_name, $email, $course, $intake, $admission_date, $password])) {
            $success = "Student successfully added!";
        } else {
            $error = "Failed to add student.";
        }
    }
}

// Fetch all students
$allStudents = $conn->query("SELECT * FROM students ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$totalStudents = count($allStudents);

// Pagination
$studentsPerPage = 10;
$totalPages = ceil($totalStudents / $studentsPerPage);
$currentPage = isset($_GET['page']) ? max(1, min((int)$_GET['page'], $totalPages)) : 1;
$offset = ($currentPage - 1) * $studentsPerPage;
$students = array_slice($allStudents, $offset, $studentsPerPage);

// Fetch analytics data
$intakeDistribution = $conn->query("SELECT intake, COUNT(*) as count FROM students GROUP BY intake")->fetchAll(PDO::FETCH_ASSOC);
$courseDistribution = $conn->query("SELECT course, COUNT(*) as count FROM students GROUP BY course")->fetchAll(PDO::FETCH_ASSOC);

$intakeLabels = [];
$intakeData = [];
foreach ($intakeDistribution as $item) {
    $intakeLabels[] = $item['intake'];
    $intakeData[] = $item['count'];
}

$courseLabels = [];
$courseData = [];
foreach ($courseDistribution as $item) {
    $courseLabels[] = $item['course'];
    $courseData[] = $item['count'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .modal-hidden { display: none !important; }
        .modal-visible { display: flex !important; }
    </style>
</head>
<body class="bg-gray-50">

<?php include 'navbar.php'; ?>

<div class="flex min-h-screen">
    <!-- Sidebar -->
    <?php include 'admin-sidebar.php'; ?>

    <!-- Main Content -->
    <main class="flex-1">
        <!-- Header -->
        <div class="bg-gradient-to-r from-green-600 to-green-700 text-white p-6">
            <div class="max-w-7xl mx-auto">
                <h1 class="text-3xl font-bold">Student Management</h1>
                <p class="text-green-100 mt-1">Manage and monitor all students in the system</p>
            </div>
        </div>

        <div class="max-w-7xl mx-auto p-6">
        <!-- Analytics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Total Students</p>
                        <p class="text-3xl font-bold text-green-600 mt-2"><?php echo $totalStudents; ?></p>
                    </div>
                    <i class="fas fa-users text-4xl text-green-200"></i>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Total Courses</p>
                        <p class="text-3xl font-bold text-blue-600 mt-2"><?php echo count($courseDistribution); ?></p>
                    </div>
                    <i class="fas fa-book text-4xl text-blue-200"></i>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Intakes</p>
                        <p class="text-3xl font-bold text-purple-600 mt-2"><?php echo count($intakeDistribution); ?></p>
                    </div>
                    <i class="fas fa-calendar text-4xl text-purple-200"></i>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Pages</p>
                        <p class="text-3xl font-bold text-orange-600 mt-2"><?php echo $totalPages; ?></p>
                    </div>
                    <i class="fas fa-list text-4xl text-orange-200"></i>
                </div>
            </div>
        </div>

        <!-- Add Student Button -->
        <div class="mb-8">
            <button onclick="openModal()" class="bg-gradient-to-r from-green-600 to-green-700 text-white px-6 py-3 rounded-lg font-semibold hover:shadow-lg transition flex items-center gap-2">
                <i class="fas fa-plus"></i> Add New Student
            </button>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Students by Intake</h3>
                <div class="h-64">
                    <canvas id="intakeChart"></canvas>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Students by Course</h3>
                <div class="h-64">
                    <canvas id="courseChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Students Table -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-2xl font-bold text-gray-800">Registered Students</h2>
                <p class="text-gray-600 text-sm mt-1">Showing <?php echo count($students); ?> of <?php echo $totalStudents; ?> students</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Student ID</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Full Name</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Email</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Course</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Intake</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Admission Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($students as $student): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm text-gray-900 font-medium"><?php echo htmlspecialchars($student['student_id']); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-900"><?php echo htmlspecialchars($student['full_name']); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-600"><?php echo htmlspecialchars($student['email']); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-900"><?php echo htmlspecialchars($student['course']); ?></td>
                            <td class="px-6 py-4 text-sm"><span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-semibold"><?php echo htmlspecialchars($student['intake']); ?></span></td>
                            <td class="px-6 py-4 text-sm text-gray-600"><?php echo date('M d, Y', strtotime($student['admission_date'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-between">
                <div class="text-sm text-gray-600">
                    Page <span class="font-semibold"><?php echo $currentPage; ?></span> of <span class="font-semibold"><?php echo $totalPages; ?></span>
                </div>
                <div class="flex gap-2">
                    <?php if ($currentPage > 1): ?>
                        <a href="?page=<?php echo $currentPage - 1; ?>" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 transition">Previous</a>
                    <?php endif; ?>
                    
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="?page=<?php echo $i; ?>" class="px-3 py-2 rounded transition <?php echo $i === $currentPage ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                    
                    <?php if ($currentPage < $totalPages): ?>
                        <a href="?page=<?php echo $currentPage + 1; ?>" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 transition">Next</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Add Student Modal -->
<div id="addStudentModal" class="modal-hidden fixed inset-0 bg-black bg-opacity-50 z-50 items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-gradient-to-r from-green-600 to-green-700 text-white p-6 flex items-center justify-between">
            <h3 class="text-xl font-bold">Add New Student</h3>
            <button onclick="closeModal()" class="text-white hover:text-gray-200 text-2xl">&times;</button>
        </div>

        <div class="p-6">
            <?php if (!empty($error)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <i class="fas fa-exclamation-circle mr-2"></i><?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($success)): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    <i class="fas fa-check-circle mr-2"></i><?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Student ID</label>
                    <input type="text" name="student_id" placeholder="e.g., STU001" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name</label>
                    <input type="text" name="full_name" placeholder="John Doe" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" placeholder="john@example.com" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Course</label>
                    <select name="course" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
                        <option value="">Select Course</option>
                        <option value="Diploma in Nursing">Diploma in Nursing</option>
                        <option value="Diploma in Clinical Medicine">Diploma in Clinical Medicine</option>
                        <option value="Diploma in Pharmacy">Diploma in Pharmacy</option>
                        <option value="Diploma in Medical Laboratory Sciences">Diploma in Medical Laboratory Sciences</option>
                        <option value="Diploma in Public Health">Diploma in Public Health</option>
                        <option value="Diploma in Radiography & Imaging">Diploma in Radiography & Imaging</option>
                        <option value="Diploma in Health Records & Information">Diploma in Health Records & Information</option>
                        <option value="Diploma in Orthopedic Technology">Diploma in Orthopedic Technology</option>
                        <option value="Diploma in Dental Technology">Diploma in Dental Technology</option>
                        <option value="Diploma in Community Health Nursing">Diploma in Community Health Nursing</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Intake</label>
                    <select name="intake" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
                        <option value="">Select Intake</option>
                        <option value="January">January</option>
                        <option value="May">May</option>
                        <option value="December">December</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Admission Date</label>
                    <input type="text" id="admission_date" name="admission_date" placeholder="YYYY-MM-DD" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                    <input type="password" name="password" placeholder="Enter password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-green-600 to-green-700 text-white py-2 rounded-lg font-semibold hover:shadow-lg transition mt-6">
                    <i class="fas fa-plus mr-2"></i>Add Student
                </button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    // Modal Functions
    function openModal() {
        const modal = document.getElementById('addStudentModal');
        if (modal) {
            modal.style.display = 'flex';
            modal.classList.remove('modal-hidden');
            modal.classList.add('modal-visible');
        }
    }

    function closeModal() {
        const modal = document.getElementById('addStudentModal');
        if (modal) {
            modal.style.display = 'none';
            modal.classList.add('modal-hidden');
            modal.classList.remove('modal-visible');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Initialize date picker
        flatpickr("#admission_date", {
            dateFormat: "Y-m-d",
            minDate: "today"
        });
        
        // Close modal when clicking outside
        const modal = document.getElementById('addStudentModal');
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === this) closeModal();
            });
        }
        // Intake Chart
        const intakeCtx = document.getElementById('intakeChart').getContext('2d');
        new Chart(intakeCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($intakeLabels); ?>,
                datasets: [{
                    label: 'Number of Students',
                    data: <?php echo json_encode($intakeData); ?>,
                    backgroundColor: ['rgba(34, 197, 94, 0.6)', 'rgba(59, 130, 246, 0.6)', 'rgba(249, 115, 22, 0.6)'],
                    borderColor: ['rgba(34, 197, 94, 1)', 'rgba(59, 130, 246, 1)', 'rgba(249, 115, 22, 1)'],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                }
            }
        });

        // Course Chart
        const courseCtx = document.getElementById('courseChart').getContext('2d');
        new Chart(courseCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($courseLabels); ?>,
                datasets: [{
                    data: <?php echo json_encode($courseData); ?>,
                    backgroundColor: [
                        'rgba(34, 197, 94, 0.6)', 'rgba(59, 130, 246, 0.6)', 'rgba(249, 115, 22, 0.6)',
                        'rgba(168, 85, 247, 0.6)', 'rgba(236, 72, 153, 0.6)', 'rgba(14, 165, 233, 0.6)',
                        'rgba(34, 197, 94, 0.4)', 'rgba(59, 130, 246, 0.4)', 'rgba(249, 115, 22, 0.4)',
                        'rgba(168, 85, 247, 0.4)'
                    ],
                    borderColor: 'white',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: { boxWidth: 12, font: { size: 11 } }
                    }
                }
            }
        });
    });
</script>

</body>
</html>
