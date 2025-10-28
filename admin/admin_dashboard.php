<?php
session_start();
require_once '../includes/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch admin details
$admin_id = $_SESSION['admin_id'];
$stmt = $conn->prepare("SELECT * FROM admin_details WHERE id = ?");
$stmt->execute([$admin_id]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

// Get current date and time
$current_date = date('l, F j, Y');
$current_time = date('H:i:s');

// Fetch total registered students
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM students");
$stmt->execute();
$student_count = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Fetch total active courses
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM on_offer_units WHERE is_published = 1");
$stmt->execute();
$course_count = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Fetch total upcoming exams
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM exams WHERE exam_date >= CURDATE()");
$stmt->execute();
$exam_count = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Fetch total upcoming assignments (by due date)
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM assignments WHERE due_date >= CURDATE()");
$stmt->execute();
$assignment_count = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Fetch recent activities
$stmt = $conn->prepare("SELECT 'New student registered' as activity, full_name as user, admission_date as date FROM students ORDER BY admission_date DESC LIMIT 5");
$stmt->execute();
$activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard - Mawego TTC College</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.05); }
    }
    
    .card-hover:hover {
      animation: pulse 1s infinite;
      box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }
    
    .sidebar-item {
      transition: all 0.3s ease;
    }
    
    .sidebar-item:hover {
      background-color: #e2e8f0;
      transform: translateX(5px);
    }
    
    .logout-btn:hover {
      background-color: #f56565;
    }
    
    .chart-container {
      transition: all 0.3s ease;
    }
    
    .chart-container:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 30px -10px rgba(0, 0, 0, 0.1);
    }
    
    .table-row {
      transition: all 0.2s ease;
    }
    
    .table-row:hover {
      background-color: #f7fafc;
    }
  </style>
</head>
<body class="bg-gray-100 font-sans">
  <?php include 'navbar.php'; ?>
  <div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-72 bg-gradient-to-b from-green-700 to-green-800 shadow-2xl h-screen sticky top-20 overflow-y-auto">
      <div class="p-6">
        <!-- Logo Section -->
        <div class="flex items-center justify-center mb-10">
          <div class="text-center">
            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
              <i class="fas fa-graduation-cap text-3xl text-green-700"></i>
            </div>
            <h2 class="text-2xl font-bold text-white">Mawego TTC</h2>
            <p class="text-green-100 text-xs mt-1">Admin Portal</p>
          </div>
        </div>
        
        <!-- Navigation Menu -->
        <nav class="space-y-1">
          <div class="text-green-100 text-xs font-semibold uppercase tracking-wider mb-4 px-3">Main Menu</div>
          
          <a href="admin_dashboard.php" class="sidebar-item flex items-center p-4 rounded-lg bg-green-600 text-white transition duration-300 hover:bg-green-500 shadow-md">
            <i class="fas fa-tachometer-alt mr-3 text-lg w-6"></i>
            <span class="font-semibold">Dashboard</span>
          </a>
          
          <a href="admin-students.php" class="sidebar-item flex items-center p-4 rounded-lg text-green-100 hover:bg-green-600 transition duration-300">
            <i class="fas fa-users mr-3 text-lg w-6"></i>
            <span class="font-medium">Students</span>
          </a>
          
          <a href="assignment.php" class="sidebar-item flex items-center p-4 rounded-lg text-green-100 hover:bg-green-600 transition duration-300">
            <i class="fas fa-tasks mr-3 text-lg w-6"></i>
            <span class="font-medium">Assignments</span>
          </a>
          
          <a href="exam.php" class="sidebar-item flex items-center p-4 rounded-lg text-green-100 hover:bg-green-600 transition duration-300">
            <i class="fas fa-clipboard-check mr-3 text-lg w-6"></i>
            <span class="font-medium">Exams</span>
          </a>
          
          <a href="admin_add_units.php" class="sidebar-item flex items-center p-4 rounded-lg text-green-100 hover:bg-green-600 transition duration-300">
            <i class="fas fa-book mr-3 text-lg w-6"></i>
            <span class="font-medium">Courses</span>
          </a>

          <a href="admin_fees.php" class="sidebar-item flex items-center p-4 rounded-lg text-green-100 hover:bg-green-600 transition duration-300">
            <i class="fas fa-money-bill-wave mr-3 text-lg w-6"></i>
            <span class="font-medium">💰 Fees</span>
          </a>

          <div class="text-green-100 text-xs font-semibold uppercase tracking-wider mt-8 mb-4 px-3">Management</div>

          <a href="admin-students.php" class="sidebar-item flex items-center p-4 rounded-lg text-green-100 hover:bg-green-600 transition duration-300">
            <i class="fas fa-user-tie mr-3 text-lg w-6"></i>
            <span class="font-medium">Manage Users</span>
          </a>

          <a href="admin_profile.php" class="sidebar-item flex items-center p-4 rounded-lg text-green-100 hover:bg-green-600 transition duration-300">
            <i class="fas fa-user-circle mr-3 text-lg w-6"></i>
            <span class="font-medium">My Profile</span>
          </a>

          <a href="admin_studentslogs.php" class="sidebar-item flex items-center p-4 rounded-lg text-green-100 hover:bg-green-600 transition duration-300">
            <i class="fas fa-history mr-3 text-lg w-6"></i>
            <span class="font-medium">Activity Logs</span>
          </a>
        </nav>
      </div>

      <!-- Logout Section -->
      <div class="px-6 py-4 border-t border-green-600 mt-auto">
        <a href="logout.php" class="logout-btn flex items-center justify-center p-4 rounded-lg bg-red-600 hover:bg-red-700 text-white transition duration-300 font-semibold shadow-lg w-full">
          <i class="fas fa-sign-out-alt mr-2"></i> Logout
        </a>
      </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6">
      <!-- Admin Session Details Header -->
      <section class="bg-white shadow-md rounded-lg p-6 mb-6">
        <div class="flex items-center justify-between">
          <div>
            <h1 class="text-2xl font-bold text-gray-800">Welcome, <?php echo htmlspecialchars($admin['admin_username'] ?? 'Admin'); ?>!</h1>
            <p class="text-gray-600">Email: <?php echo htmlspecialchars($admin['email'] ?? 'admin@mawegottc.edu'); ?></p>
            <p class="text-gray-500 text-sm">Logged in at: <?php echo $current_time; ?></p>
          </div>
          <div class="text-right">
            <p class="text-gray-700 font-medium" id="timeSpent">Time spent: 0s</p>
            <p class="text-gray-500 text-sm"><?php echo $current_date; ?></p>
          </div>
        </div>
      </section>

      <!-- Analytics Cards -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Registered Students Box -->
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-5 text-white rounded-lg shadow-md card-hover">
          <div class="flex justify-between items-center">
            <div>
              <h3 class="text-sm font-semibold uppercase">Registered Students</h3>
              <p class="text-3xl font-bold mt-2"><?php echo $student_count; ?></p>
            </div>
            <div class="rounded-full bg-white bg-opacity-20 p-3">
              <i class="fas fa-user-graduate text-2xl"></i>
            </div>
          </div>
          <div class="mt-4">
            <a href="admin-students.php" class="text-sm font-medium hover:underline flex items-center">
              View details <i class="fas fa-arrow-right ml-1"></i>
            </a>
          </div>
        </div>

        <!-- Courses Box -->
        <div class="bg-gradient-to-r from-green-500 to-green-600 p-5 text-white rounded-lg shadow-md card-hover">
          <div class="flex justify-between items-center">
            <div>
              <h3 class="text-sm font-semibold uppercase">Active Courses</h3>
              <p class="text-3xl font-bold mt-2"><?php echo $course_count; ?></p>
            </div>
            <div class="rounded-full bg-white bg-opacity-20 p-3">
              <i class="fas fa-book text-2xl"></i>
            </div>
          </div>
          <div class="mt-4">
            <a href="admin_add_units.php" class="text-sm font-medium hover:underline flex items-center">
              View details <i class="fas fa-arrow-right ml-1"></i>
            </a>
          </div>
        </div>

        <!-- Exams Box -->
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 p-5 text-white rounded-lg shadow-md card-hover">
          <div class="flex justify-between items-center">
            <div>
              <h3 class="text-sm font-semibold uppercase">Upcoming Exams</h3>
              <p class="text-3xl font-bold mt-2"><?php echo $exam_count; ?></p>
            </div>
            <div class="rounded-full bg-white bg-opacity-20 p-3">
              <i class="fas fa-clipboard-check text-2xl"></i>
            </div>
          </div>
          <div class="mt-4">
            <a href="exam.php" class="text-sm font-medium hover:underline flex items-center">
              View details <i class="fas fa-arrow-right ml-1"></i>
            </a>
          </div>
        </div>

        <!-- Assignments Box -->
        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 p-5 text-white rounded-lg shadow-md card-hover">
          <div class="flex justify-between items-center">
            <div>
              <h3 class="text-sm font-semibold uppercase">Pending Assignments</h3>
              <p class="text-3xl font-bold mt-2"><?php echo $assignment_count; ?></p>
            </div>
            <div class="rounded-full bg-white bg-opacity-20 p-3">
              <i class="fas fa-tasks text-2xl"></i>
            </div>
          </div>
          <div class="mt-4">
            <a href="assignment.php" class="text-sm font-medium hover:underline flex items-center">
              View details <i class="fas fa-arrow-right ml-1"></i>
            </a>
          </div>
        </div>
      </div>

      <!-- Charts Section -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white p-5 rounded-lg shadow-md chart-container">
          <h3 class="text-gray-700 font-semibold mb-4">Student Enrollment Trends</h3>
          <canvas id="enrollmentChart" height="200"></canvas>
        </div>
        <div class="bg-white p-5 rounded-lg shadow-md chart-container">
          <h3 class="text-gray-700 font-semibold mb-4">Performance Distribution</h3>
          <canvas id="performanceChart" height="200"></canvas>
        </div>
      </div>

      <!-- Recent Activities Table -->
      <div class="bg-white p-5 rounded-lg shadow-md mb-8">
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-xl font-bold text-gray-800">Recent Activities</h3>
        </div>
        <div class="overflow-x-auto">
          <table class="min-w-full bg-white">
            <thead>
              <tr class="bg-gray-100">
                <th class="py-3 px-4 text-left text-sm font-medium text-gray-600 uppercase tracking-wider">Activity</th>
                <th class="py-3 px-4 text-left text-sm font-medium text-gray-600 uppercase tracking-wider">User</th>
                <th class="py-3 px-4 text-left text-sm font-medium text-gray-600 uppercase tracking-wider">Date</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              <?php foreach($activities as $activity): ?>
              <tr class="table-row">
                <td class="py-3 px-4 text-sm"><?php echo htmlspecialchars($activity['activity']); ?></td>
                <td class="py-3 px-4 text-sm"><?php echo htmlspecialchars($activity['user']); ?></td>
                <td class="py-3 px-4 text-sm"><?php echo date('d M, Y', strtotime($activity['date'])); ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>

  <!-- Scripts -->
  <script>
    // Timer for admin session
    let seconds = 0;
    const timeSpentElement = document.getElementById('timeSpent');
    
    setInterval(() => {
      seconds++;
      const mins = Math.floor(seconds / 60);
      const secs = seconds % 60;
      timeSpentElement.textContent = `Time spent: ${mins}m ${secs}s`;
    }, 1000);

    // Enrollment Chart
    const enrollmentCtx = document.getElementById('enrollmentChart').getContext('2d');
    const enrollmentChart = new Chart(enrollmentCtx, {
      type: 'line',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
          label: 'Student Enrollment',
          data: [320, 328, 335, 340, 348, 352],
          borderColor: 'rgb(59, 130, 246)',
          backgroundColor: 'rgba(59, 130, 246, 0.1)',
          tension: 0.4,
          fill: true
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: 'top',
          }
        },
        scales: {
          y: {
            beginAtZero: false,
            min: 300
          }
        }
      }
    });

    // Performance Chart
    const performanceCtx = document.getElementById('performanceChart').getContext('2d');
    const performanceChart = new Chart(performanceCtx, {
      type: 'doughnut',
      data: {
        labels: ['Excellent', 'Good', 'Average', 'Below Average'],
        datasets: [{
          data: [30, 40, 20, 10],
          backgroundColor: [
            'rgba(34, 197, 94, 0.8)',
            'rgba(59, 130, 246, 0.8)',
            'rgba(250, 204, 21, 0.8)',
            'rgba(239, 68, 68, 0.8)'
          ],
          borderColor: 'white',
          borderWidth: 2
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: 'right',
          }
        }
      }
    });
  </script>
</body>
</html>
