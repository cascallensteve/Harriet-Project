<?php
// Ensure the admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<aside class="w-72 bg-gradient-to-b from-green-700 to-green-800 shadow-2xl sticky top-20 flex flex-col h-[calc(100vh-80px)] overflow-hidden">
  <div class="p-6 flex-shrink-0">
    <!-- Logo Section -->
    <div class="flex items-center justify-center mb-6">
      <div class="text-center">
        <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center mx-auto mb-2 shadow-lg">
          <i class="fas fa-graduation-cap text-xl text-green-700"></i>
        </div>
        <h2 class="text-lg font-bold text-white">Mawego TTC</h2>
        <p class="text-green-100 text-xs mt-1">Admin Portal</p>
      </div>
    </div>
  </div>
    
    <!-- Navigation Menu -->
    <nav class="space-y-1 px-3 flex-1 overflow-y-auto">
      <div class="text-green-100 text-xs font-semibold uppercase tracking-wider mb-4 px-3">Main Menu</div>
      
      <a href="admin_dashboard.php" class="sidebar-item flex items-center p-4 rounded-lg text-green-100 hover:bg-green-600 transition duration-300">
        <i class="fas fa-tachometer-alt mr-3 text-lg w-6"></i>
        <span class="font-medium">Dashboard</span>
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

      <a href="results.php" class="sidebar-item flex items-center p-4 rounded-lg text-green-100 hover:bg-green-600 transition duration-300">
        <i class="fas fa-chart-line mr-3 text-lg w-6"></i>
        <span class="font-medium">Results</span>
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

      <a href="admin_requests.php" class="sidebar-item flex items-center p-4 rounded-lg text-green-100 hover:bg-green-600 transition duration-300">
        <i class="fas fa-envelope-open-text mr-3 text-lg w-6"></i>
        <span class="font-medium">Student Requests</span>
      </a>

      <a href="reports.php" class="sidebar-item flex items-center p-4 rounded-lg text-green-100 hover:bg-green-600 transition duration-300">
        <i class="fas fa-file-alt mr-3 text-lg w-6"></i>
        <span class="font-medium">Reports</span>
      </a>

      <a href="settings.php" class="sidebar-item flex items-center p-4 rounded-lg text-green-100 hover:bg-green-600 transition duration-300">
        <i class="fas fa-cog mr-3 text-lg w-6"></i>
        <span class="font-medium">Settings</span>
      </a>
    </nav>

  <!-- Logout Section -->
  <div class="px-3 py-4 border-t border-green-600 flex-shrink-0">
    <a href="logout.php" class="logout-btn flex items-center justify-center p-3 rounded-lg bg-red-600 hover:bg-red-700 text-white transition duration-300 font-semibold shadow-lg w-full text-sm">
      <i class="fas fa-sign-out-alt mr-2"></i> Logout
    </a>
  </div>
</aside>

<style>
  .sidebar-item {
    transition: all 0.3s ease;
  }
  
  .sidebar-item:hover {
    background-color: rgba(34, 197, 94, 0.5);
    transform: translateX(5px);
  }
  
  .logout-btn:hover {
    background-color: #dc2626;
  }
</style>
