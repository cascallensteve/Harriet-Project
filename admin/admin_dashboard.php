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
    
    .course-card {
      transition: all 0.3s ease;
      background-size: 200% auto;
    }
    
    .course-card:hover {
      background-position: right center;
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
  <div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-lg h-screen sticky top-0">
      <div class="p-5">
        <div class="flex items-center justify-center mb-8">
          <h2 class="text-2xl font-bold text-blue-700">Mawego TTC</h2>
        </div>
        
        <nav>
          <ul class="space-y-2">
            <li class="sidebar-item rounded-lg bg-blue-100 text-blue-700">
              <a href="dashboard.html" class="flex items-center p-3">
                <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
              </a>
            </li>
            <li class="sidebar-item rounded-lg">
              <a href="admins.html" class="flex items-center p-3 text-gray-700">
                <i class="fas fa-user-shield mr-3"></i> Manage Admins
              </a>
            </li>
            <li class="sidebar-item rounded-lg">
              <a href="admin-students.php" class="flex items-center p-3 text-gray-700">
                <i class="fas fa-users mr-3"></i> Students
              </a>
            </li>
            <li class="sidebar-item rounded-lg">
              <a href="assignment.php" class="flex items-center p-3 text-gray-700">
                <i class="fas fa-tasks mr-3"></i> Assignments
              </a>
            </li>
            <li class="sidebar-item rounded-lg">
              <a href="exam.php" class="flex items-center p-3 text-gray-700">
                <i class="fas fa-clipboard-check mr-3"></i> Exams
              </a>
            </li>
            <li class="sidebar-item rounded-lg">
              <a href="timetable.php" class="flex items-center p-3 text-gray-700">
                <i class="fas fa-calendar-alt mr-3"></i> Timetable
              </a>
            </li>
            <li class="sidebar-item rounded-lg">
              <a href="reports.php" class="flex items-center p-3 text-gray-700">
                <i class="fas fa-chart-line mr-3"></i> Reports
              </a>
            </li>
            <li class="sidebar-item rounded-lg">
              <a href="settings.php" class="flex items-center p-3 text-gray-700">
                <i class="fas fa-cog mr-3"></i> Settings
              </a>
            </li>
          </ul>
        </nav>
      </div>
      <div class="px-5 mt-6">
        <a href="logout.php" class="logout-btn flex items-center justify-center p-3 rounded-lg bg-red-500 text-white">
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
            <h1 class="text-2xl font-bold text-gray-800">Welcome, Admin User!</h1>
            <p class="text-gray-600">Email: admin@mawegottc.edu</p>
            <p class="text-gray-500 text-sm">Logged in at: 08:45:22, 13 Mar 2025</p>
          </div>
          <div class="text-right">
            <p class="text-gray-700 font-medium" id="timeSpent">Time spent: 0s</p>
            <p class="text-gray-500 text-sm">Thursday, March 13, 2025</p>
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
              <p class="text-3xl font-bold mt-2">352</p>
            </div>
            <div class="rounded-full bg-white bg-opacity-20 p-3">
              <i class="fas fa-user-graduate text-2xl"></i>
            </div>
          </div>
          <div class="mt-4">
            <a href="admin-students.html" class="text-sm font-medium hover:underline flex items-center">
              View details <i class="fas fa-arrow-right ml-1"></i>
            </a>
          </div>
        </div>

        <!-- Courses Box -->
        <div class="bg-gradient-to-r from-green-500 to-green-600 p-5 text-white rounded-lg shadow-md card-hover">
          <div class="flex justify-between items-center">
            <div>
              <h3 class="text-sm font-semibold uppercase">Active Courses</h3>
              <p class="text-3xl font-bold mt-2">8</p>
            </div>
            <div class="rounded-full bg-white bg-opacity-20 p-3">
              <i class="fas fa-book text-2xl"></i>
            </div>
          </div>
          <div class="mt-4">
            <a href="courses.html" class="text-sm font-medium hover:underline flex items-center">
              View details <i class="fas fa-arrow-right ml-1"></i>
            </a>
          </div>
        </div>

        <!-- Exams Box -->
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 p-5 text-white rounded-lg shadow-md card-hover">
          <div class="flex justify-between items-center">
            <div>
              <h3 class="text-sm font-semibold uppercase">Upcoming Exams</h3>
              <p class="text-3xl font-bold mt-2">5</p>
            </div>
            <div class="rounded-full bg-white bg-opacity-20 p-3">
              <i class="fas fa-clipboard-check text-2xl"></i>
            </div>
          </div>
          <div class="mt-4">
            <a href="exam.html" class="text-sm font-medium hover:underline flex items-center">
              View details <i class="fas fa-arrow-right ml-1"></i>
            </a>
          </div>
        </div>

        <!-- Assignments Box -->
        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 p-5 text-white rounded-lg shadow-md card-hover">
          <div class="flex justify-between items-center">
            <div>
              <h3 class="text-sm font-semibold uppercase">Pending Assignments</h3>
              <p class="text-3xl font-bold mt-2">12</p>
            </div>
            <div class="rounded-full bg-white bg-opacity-20 p-3">
              <i class="fas fa-tasks text-2xl"></i>
            </div>
          </div>
          <div class="mt-4">
            <a href="assignment.html" class="text-sm font-medium hover:underline flex items-center">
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

      <!-- Courses Section -->
      <h3 class="text-2xl font-bold text-gray-800 mb-4">Courses Overview</h3>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <a href="students_list.html?course=ComputerScience" class="block">
          <div class="course-card bg-gradient-to-r from-blue-50 to-blue-100 p-5 rounded-lg shadow-md hover:shadow-xl">
            <h3 class="text-gray-700 font-semibold">Computer Science</h3>
            <div class="flex justify-between items-center mt-2">
              <p class="text-2xl font-bold text-blue-600">78</p>
              <span class="bg-blue-200 text-blue-800 px-2 py-1 rounded text-sm">Students</span>
            </div>
          </div>
        </a>
        <a href="students_list.html?course=BusinessManagement" class="block">
          <div class="course-card bg-gradient-to-r from-blue-50 to-blue-100 p-5 rounded-lg shadow-md hover:shadow-xl">
            <h3 class="text-gray-700 font-semibold">Business Management</h3>
            <div class="flex justify-between items-center mt-2">
              <p class="text-2xl font-bold text-blue-600">64</p>
              <span class="bg-blue-200 text-blue-800 px-2 py-1 rounded text-sm">Students</span>
            </div>
          </div>
        </a>
        <a href="students_list.html?course=ElectricalEngineering" class="block">
          <div class="course-card bg-gradient-to-r from-blue-50 to-blue-100 p-5 rounded-lg shadow-md hover:shadow-xl">
            <h3 class="text-gray-700 font-semibold">Electrical Engineering</h3>
            <div class="flex justify-between items-center mt-2">
              <p class="text-2xl font-bold text-blue-600">52</p>
              <span class="bg-blue-200 text-blue-800 px-2 py-1 rounded text-sm">Students</span>
            </div>
          </div>
        </a>
        <a href="students_list.html?course=MechanicalEngineering" class="block">
          <div class="course-card bg-gradient-to-r from-blue-50 to-blue-100 p-5 rounded-lg shadow-md hover:shadow-xl">
            <h3 class="text-gray-700 font-semibold">Mechanical Engineering</h3>
            <div class="flex justify-between items-center mt-2">
              <p class="text-2xl font-bold text-blue-600">45</p>
              <span class="bg-blue-200 text-blue-800 px-2 py-1 rounded text-sm">Students</span>
            </div>
          </div>
        </a>
        <a href="students_list.html?course=Hospitality" class="block">
          <div class="course-card bg-gradient-to-r from-blue-50 to-blue-100 p-5 rounded-lg shadow-md hover:shadow-xl">
            <h3 class="text-gray-700 font-semibold">Hospitality Management</h3>
            <div class="flex justify-between items-center mt-2">
              <p class="text-2xl font-bold text-blue-600">56</p>
              <span class="bg-blue-200 text-blue-800 px-2 py-1 rounded text-sm">Students</span>
            </div>
          </div>
        </a>
        <a href="students_list.html?course=Agriculture" class="block">
          <div class="course-card bg-gradient-to-r from-blue-50 to-blue-100 p-5 rounded-lg shadow-md hover:shadow-xl">
            <h3 class="text-gray-700 font-semibold">Agriculture</h3>
            <div class="flex justify-between items-center mt-2">
              <p class="text-2xl font-bold text-blue-600">32</p>
              <span class="bg-blue-200 text-blue-800 px-2 py-1 rounded text-sm">Students</span>
            </div>
          </div>
        </a>
      </div>

      <!-- Recent Activities Table -->
      <div class="bg-white p-5 rounded-lg shadow-md mb-8">
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-xl font-bold text-gray-800">Recent Activities</h3>

          <a href="activities.html" class="text-blue-600 hover:underline">View all</a>
        </div>
        <div class="overflow-x-auto">
          <table class="min-w-full bg-white">
            <thead>
              <tr class="bg-gray-100">
                <th class="py-3 px-4 text-left text-sm font-medium text-gray-600 uppercase tracking-wider">Activity</th>
                <th class="py-3 px-4 text-left text-sm font-medium text-gray-600 uppercase tracking-wider">User</th>
                <th class="py-3 px-4 text-left text-sm font-medium text-gray-600 uppercase tracking-wider">Date</th>
                <th class="py-3 px-4 text-left text-sm font-medium text-gray-600 uppercase tracking-wider">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              <tr class="table-row">
                <td class="py-3 px-4 text-sm">New student registered</td>
                <td class="py-3 px-4 text-sm">John Doe</td>
                <td class="py-3 px-4 text-sm">13 Mar, 2025</td>
                <td class="py-3 px-4 text-sm"><span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Completed</span></td>
              </tr>
              <tr class="table-row">
                <td class="py-3 px-4 text-sm">Assignment submitted</td>
                <td class="py-3 px-4 text-sm">Jane Smith</td>
                <td class="py-3 px-4 text-sm">12 Mar, 2025</td>
                <td class="py-3 px-4 text-sm"><span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">Pending</span></td>
              </tr>
              <tr class="table-row">
                <td class="py-3 px-4 text-sm">Course material updated</td>
                <td class="py-3 px-4 text-sm">Prof. Johnson</td>
                <td class="py-3 px-4 text-sm">11 Mar, 2025</td>
                <td class="py-3 px-4 text-sm"><span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Completed</span></td>
              </tr>
              <tr class="table-row">
                <td class="py-3 px-4 text-sm">Exam scheduled</td>
                <td class="py-3 px-4 text-sm">Admin</td>
                <td class="py-3 px-4 text-sm">10 Mar, 2025</td>
                <td class="py-3 px-4 text-sm"><span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs">Upcoming</span></td>
              </tr>
              <tr class="table-row">
                <td class="py-3 px-4 text-sm">Payment received</td>
                <td class="py-3 px-4 text-sm">Mary Johnson</td>
                <td class="py-3 px-4 text-sm">09 Mar, 2025</td>
                <td class="py-3 px-4 text-sm"><span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Completed</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Calendar & Upcoming Events -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white p-5 rounded-lg shadow-md">
          <h3 class="text-xl font-bold text-gray-800 mb-4">Quick Actions</h3>
          <div class="grid grid-cols-2 gap-4">
            <a href="admin-students.php" class="bg-blue-50 hover:bg-blue-100 p-4 rounded-lg flex items-center">
              <i class="fas fa-user-plus text-blue-600 mr-3 text-xl"></i>
              <span class="text-gray-800">Add Student</span>
            </a>
            <a href="exam.php" class="bg-purple-50 hover:bg-purple-100 p-4 rounded-lg flex items-center">
              <i class="fas fa-file-alt text-purple-600 mr-3 text-xl"></i>
              <span class="text-gray-800">Create Exam</span>
            </a>
            <a href="assignment.php" class="bg-yellow-50 hover:bg-yellow-100 p-4 rounded-lg flex items-center">
              <i class="fas fa-tasks text-yellow-600 mr-3 text-xl"></i>
              <span class="text-gray-800">New Assignment</span>
            </a>
            <a href="report.php" class="bg-green-50 hover:bg-green-100 p-4 rounded-lg flex items-center">
              <i class="fas fa-chart-bar text-green-600 mr-3 text-xl"></i>
              <span class="text-gray-800">Generate Report</span>
            </a>
          </div>
        </div>
        
        <div class="bg-white p-5 rounded-lg shadow-md">
          <h3 class="text-xl font-bold text-gray-800 mb-4">Upcoming Events</h3>
          <ul class="space-y-4">
            <li class="flex items-start">
              <div class="bg-blue-100 rounded-full p-2 mr-3">
                <i class="fas fa-calendar-day text-blue-600"></i>
              </div>
              <div>
                <h4 class="text-gray-800 font-medium">End of Term Exams</h4>
                <p class="text-gray-600 text-sm">March 25, 2025 - April 5, 2025</p>
              </div>
            </li>
            <li class="flex items-start">
              <div class="bg-green-100 rounded-full p-2 mr-3">
                <i class="fas fa-award text-green-600"></i>
              </div>
              <div>
                <h4 class="text-gray-800 font-medium">Graduation Ceremony</h4>
                <p class="text-gray-600 text-sm">April 15, 2025</p>
              </div>
            </li>
            <li class="flex items-start">
              <div class="bg-yellow-100 rounded-full p-2 mr-3">
                <i class="fas fa-users text-yellow-600"></i>
              </div>
              <div>
                <h4 class="text-gray-800 font-medium">New Student Orientation</h4>
                <p class="text-gray-600 text-sm">May 3, 2025</p>
              </div>
            </li>
          </ul>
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