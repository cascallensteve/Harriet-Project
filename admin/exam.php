<?php
session_start();
require_once '../includes/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Handle editing an exam
if (isset($_POST['edit_exam'])) {
    $id = $_POST['id'];
    $exam_name = $_POST['exam_name'];
    $course = $_POST['course'];
    $exam_date = $_POST['exam_date'];
    $duration = $_POST['duration'];

    $sql = "UPDATE exams SET exam_name=?, course=?, exam_date=?, duration=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$exam_name, $course, $exam_date, $duration, $id]);
}

// Handle adding a new exam
if (isset($_POST['add_exam'])) {
    $exam_name = $_POST['exam_name'];
    $course = $_POST['course'];
    $exam_date = $_POST['exam_date'];
    $duration = $_POST['duration'];

    $sql = "INSERT INTO exams (exam_name, course, exam_date, duration) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$exam_name, $course, $exam_date, $duration]);
}

// Handle deleting an exam
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM exams WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
}

// Fetch all exams
$sql = "SELECT * FROM exams ORDER BY exam_date ASC";
$exams = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Exam Management - Mawego TTC College</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

  <styles> 
  
  </styles>
</head>

<body class="bg-gray-100">
  <?php include 'navbar.php'; ?>
  <div class="flex min-h-screen">
    <!-- Sidebar -->
    <?php include 'admin-sidebar.php'; ?>
    
    <!-- Main Content -->
    <main class="flex-1 bg-blue-50 min-h-screen flex flex-col items-center p-6">
  <div class="w-full max-w-6xl bg-white shadow-lg rounded-xl p-8">
    
    <!-- Header Section -->
    <section class="bg-gradient-to-r from-blue-500 to-blue-700 text-white rounded-lg p-6 mb-6">
      <div class="flex items-center justify-between">
        <h1 class="text-3xl font-bold">Exam Management - Mawego TTC College</h1>
        <a href="logout.php" class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded text-white">
          <i class="fas fa-sign-out-alt mr-2"></i> Logout
        </a>
      </div>
    </section>

    <!-- Exam Form -->
    <section class="bg-white shadow-md rounded-lg p-6 mb-6">
      <h2 class="text-2xl font-bold mb-4 text-blue-600">Add / Edit Exam</h2>
      <form method="POST" action="" class="space-y-4">
        <input type="hidden" name="id" id="exam_id">
        
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label for="exam_name" class="block text-gray-700">Exam Name:</label>
            <input type="text" name="exam_name" id="exam_name" 
                   class="w-full p-3 border border-blue-400 rounded focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
          </div>
          
          <div>
            <label for="course" class="block text-gray-700">Course:</label>
            <input type="text" name="course" id="course" 
                   class="w-full p-3 border border-blue-400 rounded focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
          </div>

          <div>
            <label for="exam_date" class="block text-gray-700">Exam Date:</label>
            <input type="date" name="exam_date" id="exam_date" 
                   class="w-full p-3 border border-blue-400 rounded focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
          </div>

          <div>
            <label for="duration" class="block text-gray-700">Duration (minutes):</label>
            <input type="number" name="duration" id="duration"
                   class="w-full p-3 border border-blue-400 rounded focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
          </div>
        </div>

        <div class="flex space-x-4 mt-4">
          <button type="submit" name="add_exam" id="add_button"
                  class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded shadow">
            <i class="fas fa-plus mr-2"></i> Add Exam
          </button>
          
          <button type="submit" name="edit_exam" id="edit_button"
                  class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded shadow hidden">
            <i class="fas fa-edit mr-2"></i> Update Exam
          </button>
          
          <button type="button" onclick="resetForm()" 
                  class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded shadow">
            <i class="fas fa-undo mr-2"></i> Reset
          </button>
        </div>
      </form>
    </section>

    <!-- Exam List Section -->
    <section class="bg-white shadow-md rounded-lg p-6">
      <h2 class="text-2xl font-bold mb-4 text-blue-600">Exam List</h2>
      <?php if (empty($exams)): ?>
        <p class="text-gray-500 italic">No exams have been added yet.</p>
      <?php else: ?>
        <div class="overflow-x-auto">
          <table class="w-full text-left border border-gray-200 rounded-lg">
            <thead class="bg-blue-500 text-white">
              <tr>
                <th class="p-3">ID</th>
                <th class="p-3">Exam Name</th>
                <th class="p-3">Course</th>
                <th class="p-3">Exam Date</th>
                <th class="p-3">Duration (minutes)</th>
                <th class="p-3">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($exams as $exam): ?>
                <tr class="border-b border-gray-200 hover:bg-blue-50">
                  <td class="p-3"><?php echo $exam['id']; ?></td>
                  <td class="p-3"><?php echo htmlspecialchars($exam['exam_name']); ?></td>
                  <td class="p-3"><?php echo htmlspecialchars($exam['course']); ?></td>
                  <td class="p-3"><?php echo $exam['exam_date']; ?></td>
                  <td class="p-3"><?php echo $exam['duration']; ?></td>
                  <td class="p-3 flex space-x-2">
                    <button onclick="editExam(<?php echo $exam['id']; ?>, '<?php echo addslashes(htmlspecialchars($exam['exam_name'])); ?>', '<?php echo addslashes(htmlspecialchars($exam['course'])); ?>', '<?php echo $exam['exam_date']; ?>', <?php echo $exam['duration']; ?>)"
                            class="text-blue-500 hover:text-blue-700">
                      <i class="fas fa-edit"></i> Edit
                    </button>
                    <a href="?delete=<?php echo $exam['id']; ?>" 
                       class="text-red-500 hover:text-red-700" 
                       onclick="return confirm('Are you sure you want to delete this exam?');">
                      <i class="fas fa-trash-alt"></i> Delete
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>
  </div>

  <script>
    function editExam(id, exam_name, course, exam_date, duration) {
      document.getElementById('exam_id').value = id;
      document.getElementById('exam_name').value = exam_name;
      document.getElementById('course').value = course;
      document.getElementById('exam_date').value = exam_date;
      document.getElementById('duration').value = duration;

      document.getElementById('edit_button').classList.remove('hidden');
      document.getElementById('add_button').classList.add('hidden');
      
      document.querySelector('section').scrollIntoView({ behavior: 'smooth' });
    }

    function resetForm() {
      document.getElementById('exam_id').value = '';
      document.getElementById('exam_name').value = '';
      document.getElementById('course').value = '';
      document.getElementById('exam_date').value = '';  
      document.getElementById('duration').value = '';
      document.getElementById('add_button').classList.remove('hidden');
      document.getElementById('edit_button').classList.add('hidden');
    }
  </script>
</main>
</div>
</body>
