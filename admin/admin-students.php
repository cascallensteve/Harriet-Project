<?php
require_once '../includes/db.php'; // Database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = trim($_POST['student_id']);
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course']);
    $intake = trim($_POST['intake']); // Selected intake (Jan, May, Dec)
    $admission_date = trim($_POST['admission_date']); // Selected admission date
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Secure password hashing

    // Check if student ID or email already exists
    $stmt = $conn->prepare("SELECT * FROM students WHERE student_id = ? OR email = ?");
    $stmt->execute([$student_id, $email]);
    
    if ($stmt->rowCount() > 0) {
        $error = "Student ID or Email already exists!";
    } else {
        // Insert new student
        $stmt = $conn->prepare("INSERT INTO students (student_id, full_name, email, course, intake, admission_date, password) 
                                VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$student_id, $full_name, $email, $course, $intake, $admission_date, $password])) {
            $success = "Student successfully added!";
        } else {
            $error = "Failed to add student.";
        }
    }
}

// Fetch registered students
$students = $conn->query("SELECT * FROM students ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

// Fetch data for graphs
$intakeDistribution = $conn->query("SELECT intake, COUNT(*) as count FROM students GROUP BY intake")->fetchAll(PDO::FETCH_ASSOC);
$courseDistribution = $conn->query("SELECT course, COUNT(*) as count FROM students GROUP BY course")->fetchAll(PDO::FETCH_ASSOC);
$intakeCourseDistribution = $conn->query("SELECT intake, course, COUNT(*) as count FROM students GROUP BY intake, course")->fetchAll(PDO::FETCH_ASSOC);

// Prepare data for charts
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

// Generate CSV data for download
function generateCSV($data, $filename) {
    $output = fopen('php://output', 'w');
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename='.$filename);
    
    // Output header row
    fputcsv($output, array_keys($data[0]));
    
    // Output data rows
    foreach ($data as $row) {
        fputcsv($output, $row);
    }
    fclose($output);
    exit;
}

// Handle report downloads
if (isset($_GET['download'])) {
    $reportType = $_GET['download'];
    
    if ($reportType === 'students') {
        generateCSV($students, 'students_report.csv');
    } elseif ($reportType === 'intake') {
        generateCSV($intakeDistribution, 'intake_distribution_report.csv');
    } elseif ($reportType === 'course') {
        generateCSV($courseDistribution, 'course_distribution_report.csv');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Student Management</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100 text-gray-900">

    <div class="container mx-auto p-6">
        <h1 class="text-3xl font-bold text-center mb-6 text-blue-900">Student Management</h1>

        <!-- Add Student Form -->
        <div class="bg-white shadow-md rounded-lg p-6 mb-6">
            <h2 class="text-2xl font-semibold mb-4">Add New Student</h2>
            <?php if (isset($error)) echo "<p class='text-red-600'>$error</p>"; ?>
            <?php if (isset($success)) echo "<p class='text-green-600'>$success</p>"; ?>
            <form action="" method="POST" class="space-y-4">
                <input type="text" name="student_id" placeholder="Student ID" required class="w-full p-2 border rounded-md">
                <input type="text" name="full_name" placeholder="Full Name" required class="w-full p-2 border rounded-md">
                <input type="email" name="email" placeholder="Email" required class="w-full p-2 border rounded-md">
                
                <!-- Course Dropdown -->
                <select name="course" required class="w-full p-2 border rounded-md">
                    <option value="" disabled selected>Select Course</option>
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

                <!-- Intake Dropdown (Jan, May, Dec) -->
                <select name="intake" required class="w-full p-2 border rounded-md">
                    <option value="" disabled selected>Select Intake</option>
                    <option value="January">January</option>
                    <option value="May">May</option>
                    <option value="December">December</option>
                </select>

                <!-- Flatpickr Admission Date Picker -->
                <input type="text" id="admission_date" name="admission_date" placeholder="Select Admission Date" required class="w-full p-2 border rounded-md">

                <input type="password" name="password" placeholder="Password" required class="w-full p-2 border rounded-md">
                <button type="submit" class="w-full bg-blue-700 text-white py-2 rounded-md hover:bg-blue-600">Add Student</button>
            </form>
        </div>

        <!-- Data Visualization Section -->
        <div class="bg-white shadow-md rounded-lg p-6 mb-6">
            <h2 class="text-2xl font-semibold mb-4">Student Distribution Analytics</h2>
            
            <div class="flex flex-col md:flex-row gap-6 mb-6">
                <!-- Intake Distribution Chart -->
                <div class="w-full md:w-1/2 p-4 bg-gray-50 rounded-lg shadow">
                    <h3 class="text-xl font-semibold mb-2">Students by Intake</h3>
                    <div class="h-64">
                        <canvas id="intakeChart"></canvas>
                    </div>
                    <div class="mt-4 text-right">
                        <a href="?download=intake" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Download Report</a>
                    </div>
                </div>
                
                <!-- Course Distribution Chart -->
                <div class="w-full md:w-1/2 p-4 bg-gray-50 rounded-lg shadow">
                    <h3 class="text-xl font-semibold mb-2">Students by Course</h3>
                    <div class="h-64">
                        <canvas id="courseChart"></canvas>
                    </div>
                    <div class="mt-4 text-right">
                        <a href="?download=course" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Download Report</a>
                    </div>
                </div>
            </div>
            
            <!-- Combined Chart -->
            <div class="w-full p-4 bg-gray-50 rounded-lg shadow">
                <h3 class="text-xl font-semibold mb-2">Intake vs Course Distribution</h3>
                <div class="h-96">
                    <canvas id="combinedChart"></canvas>
                </div>
                <div class="mt-4 text-right">
                    <a href="?download=students" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Download Complete Student Data</a>
                </div>
            </div>
        </div>

        <!-- Student List -->
        <div class="bg-white shadow-md rounded-lg p-6">
            <h2 class="text-2xl font-semibold mb-4">Registered Students</h2>
            <table class="w-full border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-blue-800 text-white">
                        <th class="p-3 border">ID</th>
                        <th class="p-3 border">Student ID</th>
                        <th class="p-3 border">Full Name</th>
                        <th class="p-3 border">Email</th>
                        <th class="p-3 border">Course</th>
                        <th class="p-3 border">Intake</th>
                        <th class="p-3 border">Admission Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                        <tr class="border">
                            <td class="p-3 border"><?php echo $student['id']; ?></td>
                            <td class="p-3 border"><?php echo $student['student_id']; ?></td>
                            <td class="p-3 border"><?php echo $student['full_name']; ?></td>
                            <td class="p-3 border"><?php echo $student['email']; ?></td>
                            <td class="p-3 border"><?php echo $student['course']; ?></td>
                            <td class="p-3 border"><?php echo $student['intake']; ?></td>
                            <td class="p-3 border"><?php echo $student['admission_date']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        // Initialize Flatpickr for Admission Date
        flatpickr("#admission_date", {
            dateFormat: "Y-m-d",
            minDate: "today"
        });
        
        // Charts
        document.addEventListener('DOMContentLoaded', function() {
            // Intake Chart
            const intakeCtx = document.getElementById('intakeChart').getContext('2d');
            const intakeChart = new Chart(intakeCtx, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode($intakeLabels); ?>,
                    datasets: [{
                        label: 'Number of Students',
                        data: <?php echo json_encode($intakeData); ?>,
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.6)',
                            'rgba(255, 99, 132, 0.6)',
                            'rgba(255, 206, 86, 0.6)',
                        ],
                        borderColor: [
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 99, 132, 1)',
                            'rgba(255, 206, 86, 1)',
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
            
            // Course Chart
            const courseCtx = document.getElementById('courseChart').getContext('2d');
            const courseChart = new Chart(courseCtx, {
                type: 'pie',
                data: {
                    labels: <?php echo json_encode($courseLabels); ?>,
                    datasets: [{
                        data: <?php echo json_encode($courseData); ?>,
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.6)',
                            'rgba(255, 99, 132, 0.6)',
                            'rgba(255, 206, 86, 0.6)',
                            'rgba(75, 192, 192, 0.6)',
                            'rgba(153, 102, 255, 0.6)',
                            'rgba(255, 159, 64, 0.6)',
                            'rgba(199, 199, 199, 0.6)',
                            'rgba(83, 102, 255, 0.6)',
                            'rgba(40, 159, 64, 0.6)',
                            'rgba(210, 199, 199, 0.6)',
                        ],
                        borderColor: [
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 99, 132, 1)',
                            'rgba(255, 206, 86, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(153, 102, 255, 1)',
                            'rgba(255, 159, 64, 1)',
                            'rgba(199, 199, 199, 1)',
                            'rgba(83, 102, 255, 1)',
                            'rgba(40, 159, 64, 1)',
                            'rgba(210, 199, 199, 1)',
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: {
                                boxWidth: 15
                            }
                        }
                    }
                }
            });
            
            // Combined Chart (Stacked Bar Chart)
            const combinedData = <?php echo json_encode($intakeCourseDistribution); ?>;
            const intakes = [...new Set(combinedData.map(item => item.intake))];
            const courses = [...new Set(combinedData.map(item => item.course))];
            
            const datasets = courses.map((course, index) => {
                return {
                    label: course,
                    data: intakes.map(intake => {
                        const match = combinedData.find(item => item.intake === intake && item.course === course);
                        return match ? match.count : 0;
                    }),
                    backgroundColor: [
                        'rgba(54, 162, 235, 0.6)',
                        'rgba(255, 99, 132, 0.6)',
                        'rgba(255, 206, 86, 0.6)',
                        'rgba(75, 192, 192, 0.6)',
                        'rgba(153, 102, 255, 0.6)',
                        'rgba(255, 159, 64, 0.6)',
                        'rgba(199, 199, 199, 0.6)',
                        'rgba(83, 102, 255, 0.6)',
                        'rgba(40, 159, 64, 0.6)',
                        'rgba(210, 199, 199, 0.6)',
                    ][index % 10]
                };
            });
            
            const combinedCtx = document.getElementById('combinedChart').getContext('2d');
            const combinedChart = new Chart(combinedCtx, {
                type: 'bar',
                data: {
                    labels: intakes,
                    datasets: datasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            stacked: true,
                        },
                        y: {
                            stacked: true,
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        });
    </script>

</body>
</html>