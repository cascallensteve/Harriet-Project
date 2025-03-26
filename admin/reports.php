<?php
session_start();
require_once '../includes/db.php';

// Dummy Lecturer Report Data (replace with actual queries as needed)
$coursesTaught      = 5;        // Number of courses taught by the lecturer
$avgEvaluation      = 4.2;      // Average evaluation score (out of 5)
$publicationCount   = 8;        // Number of publications
$researchGrantAmount = 25000;   // Total research grants (in dollars)

// For chart data (dummy data)
$evaluationTrend = [3.8, 4.0, 4.2, 4.1, 4.3, 4.2];
$months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];

// For student distribution by course (this query might be filtered for the lecturer's courses)
$coursesCount = $conn->query("SELECT course, COUNT(*) AS total FROM students GROUP BY course")->fetchAll(PDO::FETCH_ASSOC);

// Retrieve login time (if stored in session)
if (!isset($_SESSION['login_time'])) {
    $_SESSION['login_time'] = time();
}
$login_time = $_SESSION['login_time'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Lecturer Reports - University Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://kit.fontawesome.com/e090b137c1.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    @keyframes shake {
      0% { transform: translateX(0); }
      25% { transform: translateX(-5px); }
      50% { transform: translateX(5px); }
      75% { transform: translateX(-5px); }
      100% { transform: translateX(0); }
    }
    li:hover {
      animation: shake 0.5s ease-in-out;
      background-color: #48bb78;
    }
  </style>
</head>
<body class="bg-gray-100">
  <div class="flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-white h-screen p-5">
      <h2 class="text-2xl font-bold text-blue-600">Mawego Technical Dashboard</h2>
      <nav class="mt-5">
        <ul>
          <li class="p-3 mt-2 hover:bg-gray-200 rounded-lg cursor-pointer">
            <a href="dashboard.php">
              <i class="fas fa-tachometer-alt mr-2 text-black"></i> Dashboard
            </a>
          </li>
          <li class="p-3 mt-2 hover:bg-gray-200 rounded-lg cursor-pointer">
            <a href="lecturer_courses.php">
              <i class="fas fa-book mr-2 text-black"></i> Courses Taught
            </a>
          </li>
          <li class="p-3 mt-2 hover:bg-gray-200 rounded-lg cursor-pointer">
            <a href="lecturer_evaluations.php">
              <i class="fas fa-star mr-2 text-black"></i> Evaluations
            </a>
          </li>
          <li class="p-3 mt-2 hover:bg-gray-200 rounded-lg cursor-pointer">
            <a href="publications.php">
              <i class="fas fa-file-alt mr-2 text-black"></i> Publications
            </a>
          </li>
          <li class="p-3 mt-2 hover:bg-gray-200 rounded-lg cursor-pointer">
            <a href="research.php">
              <i class="fas fa-flask mr-2 text-black"></i> Research Grants
            </a>
          </li>
          <li class="p-3 mt-2 hover:bg-gray-200 rounded-lg cursor-pointer">
            <a href="reports.php">
              <i class="fas fa-chart-line mr-2 text-black"></i> Reports
            </a>
          </li>
          <li class="p-3 mt-2 hover:bg-gray-200 rounded-lg cursor-pointer">
            <a href="settings.php">
              <i class="fas fa-cog mr-2 text-black"></i> Settings
            </a>
          </li>
          <li class="p-3 mt-2 bg-red-600 text-white rounded-lg cursor-pointer">
            <a href="logout.php">
              <i class="fas fa-sign-out-alt mr-2 text-white"></i> Logout
            </a>
          </li>
        </ul>
      </nav>
    </aside>
    <!-- Main Content -->
    <main class="flex-1 p-6">
      <h1 class="text-3xl font-bold mb-4">Lecturer Reports</h1>

      <!-- Analytics Cards -->
      <div class="grid grid-cols-4 gap-6 mb-6">
        <!-- Courses Taught -->
        <div class="bg-white p-5 rounded-lg shadow-md hover:shadow-lg transform transition duration-300 relative">
          <h3 class="text-sm font-semibold uppercase">Courses Taught</h3>
          <p class="text-3xl font-bold"><?php echo $coursesTaught; ?></p>
        </div>
        <!-- Avg. Evaluation Score -->
        <div class="bg-white p-5 rounded-lg shadow-md transform transition duration-300 ease-in-out hover:scale-105 hover:bg-green-50 hover:shadow-xl">
          <h3 class="text-gray-500">Avg. Evaluation Score</h3>
          <p class="text-2xl font-bold text-green-500"><?php echo $avgEvaluation; ?>/5</p>
        </div>
        <!-- Publications -->
        <div class="bg-white p-5 rounded-lg shadow-md transform transition duration-300 ease-in-out hover:scale-105 hover:bg-green-50 hover:shadow-xl">
          <h3 class="text-gray-500">Publications</h3>
          <p class="text-2xl font-bold"><?php echo $publicationCount; ?></p>
        </div>
        <!-- Research Grants -->
        <div class="bg-white p-5 rounded-lg shadow-md transform transition duration-300 ease-in-out hover:scale-105 hover:bg-green-50 hover:shadow-xl">
          <h3 class="text-gray-500">Research Grants</h3>
          <p class="text-2xl font-bold">$<?php echo number_format($researchGrantAmount); ?></p>
        </div>
      </div>

      <!-- Charts Section -->
      <div class="grid grid-cols-2 gap-6 mb-6">
        <!-- Evaluation Trend Line Chart -->
        <div class="bg-white p-5 rounded-lg shadow-md">
          <h3 class="text-gray-500">Evaluation Trend (Line Chart)</h3>
          <canvas id="evaluationChart"></canvas>
        </div>
        <!-- Student Distribution by Course Bar Chart -->
        <div class="bg-white p-5 rounded-lg shadow-md">
          <h3 class="text-gray-500">Student Distribution by Course (Bar Chart)</h3>
          <canvas id="courseChart"></canvas>
        </div>
      </div>

      <!-- Detailed Table -->
      <div class="bg-white p-5 rounded-lg shadow-md mb-6">
        <h3 class="text-gray-500 mb-3">Detailed Course Performance</h3>
        <table class="w-full text-left">
          <thead>
            <tr class="border-b">
              <th class="p-2">Course</th>
              <th class="p-2">Students Enrolled</th>
              <th class="p-2">Avg. Evaluation</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($coursesCount as $courseData): ?>
            <tr class="border-b">
              <td class="p-2"><?php echo htmlspecialchars($courseData['course']); ?></td>
              <td class="p-2"><?php echo $courseData['total']; ?></td>
              <td class="p-2">4.0</td> <!-- Dummy evaluation value -->
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </main>
  </div>

  <!-- Footer -->
  <footer class="bg-blue-900 text-white text-center py-4 mt-10">
    <p>&copy; <?php echo date("Y"); ?> University. All Rights Reserved.</p>
    <div class="flex justify-center space-x-4 mt-2">
      <a href="#" class="hover:text-gray-300">Facebook</a>
      <a href="#" class="hover:text-gray-300">Twitter</a>
      <a href="#" class="hover:text-gray-300">Instagram</a>
    </div>
  </footer>

  <!-- JavaScript Section -->
  <script>
    // Evaluation Trend (Line Chart)
    const evalCtx = document.getElementById('evaluationChart').getContext('2d');
    new Chart(evalCtx, {
      type: 'line',
      data: {
        labels: <?php echo json_encode($months); ?>,
        datasets: [{
          label: 'Evaluation Score',
          data: <?php echo json_encode($evaluationTrend); ?>,
          borderColor: 'green',
          backgroundColor: 'rgba(72, 187, 120, 0.2)',
          fill: true,
          tension: 0.4
        }]
      },
      options: {
        responsive: true,
        scales: {
          y: {
            beginAtZero: true,
            max: 5
          }
        }
      }
    });
    
    // Student Distribution by Course (Bar Chart)
    const courseCtx = document.getElementById('courseChart').getContext('2d');
    const courseLabels = <?php echo json_encode(array_column($coursesCount, 'course')); ?>;
    const courseData = <?php echo json_encode(array_column($coursesCount, 'total')); ?>;
    new Chart(courseCtx, {
      type: 'bar',
      data: {
        labels: courseLabels,
        datasets: [{
          label: 'Students',
          data: courseData,
          backgroundColor: 'blue'
        }]
      },
      options: {
        responsive: true,
        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });
  </script>
</body>
</html>
