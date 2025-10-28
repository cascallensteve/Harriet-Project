<?php
session_start();
require_once '../includes/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$message = '';
$message_type = '';

// Handle adding a new result
if (isset($_POST['add_result'])) {
    $student_id = trim($_POST['student_id']);
    $exam_id = trim($_POST['exam_id']);
    $marks_obtained = trim($_POST['marks_obtained']);
    $total_marks = trim($_POST['total_marks']);
    $grade = trim($_POST['grade']);
    $remarks = trim($_POST['remarks']);

    if (empty($student_id) || empty($exam_id) || empty($marks_obtained) || empty($total_marks) || empty($grade)) {
        $message = "All fields are required.";
        $message_type = "error";
    } else {
        // Check if result already exists
        $checkQuery = "SELECT COUNT(*) AS count FROM results WHERE student_id = ? AND exam_id = ?";
        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->execute([$student_id, $exam_id]);
        $exists = $checkStmt->fetch(PDO::FETCH_ASSOC);

        if ($exists['count'] > 0) {
            $message = "Result for this student and exam already exists. Use edit to update.";
            $message_type = "error";
        } else {
            $sql = "INSERT INTO results (student_id, exam_id, marks_obtained, total_marks, grade, remarks) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            if ($stmt->execute([$student_id, $exam_id, $marks_obtained, $total_marks, $grade, $remarks])) {
                $message = "Result added successfully!";
                $message_type = "success";
            } else {
                $message = "Error adding result.";
                $message_type = "error";
            }
        }
    }
}

// Handle updating a result
if (isset($_POST['update_result'])) {
    $result_id = $_POST['result_id'];
    $marks_obtained = trim($_POST['marks_obtained']);
    $total_marks = trim($_POST['total_marks']);
    $grade = trim($_POST['grade']);
    $remarks = trim($_POST['remarks']);

    if (empty($marks_obtained) || empty($total_marks) || empty($grade)) {
        $message = "All fields are required.";
        $message_type = "error";
    } else {
        $sql = "UPDATE results SET marks_obtained = ?, total_marks = ?, grade = ?, remarks = ? WHERE result_id = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute([$marks_obtained, $total_marks, $grade, $remarks, $result_id])) {
            $message = "Result updated successfully!";
            $message_type = "success";
        } else {
            $message = "Error updating result.";
            $message_type = "error";
        }
    }
}

// Handle deleting a result
if (isset($_GET['delete'])) {
    $result_id = $_GET['delete'];
    $sql = "DELETE FROM results WHERE result_id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute([$result_id])) {
        $message = "Result deleted successfully!";
        $message_type = "success";
    } else {
        $message = "Error deleting result.";
        $message_type = "error";
    }
}

// Fetch all results with student and exam info
$sql = "SELECT r.*, s.full_name, s.admission_number, e.exam_name, e.course 
        FROM results r 
        JOIN students s ON r.student_id = s.id 
        JOIN exams e ON r.exam_id = e.id 
        ORDER BY r.result_id DESC";
$results = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);

// Fetch students for dropdown
$students_sql = "SELECT id, full_name, admission_number FROM students ORDER BY full_name ASC";
$students = $conn->query($students_sql)->fetchAll(PDO::FETCH_ASSOC);

// Fetch exams for dropdown
$exams_sql = "SELECT id, exam_name, course FROM exams ORDER BY exam_name ASC";
$exams = $conn->query($exams_sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Results Management - Mawego TTC College</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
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
        <section class="bg-gradient-to-r from-purple-500 to-purple-700 text-white rounded-lg p-6 mb-6">
          <div class="flex items-center justify-between">
            <h1 class="text-3xl font-bold">Results Management</h1>
            <a href="logout.php" class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded text-white">
              <i class="fas fa-sign-out-alt mr-2"></i> Logout
            </a>
          </div>
        </section>

        <!-- Messages -->
        <?php if (!empty($message)): ?>
          <div class="mb-4 p-4 rounded-lg <?php echo $message_type === 'success' ? 'bg-green-100 text-green-700 border border-green-400' : 'bg-red-100 text-red-700 border border-red-400'; ?>">
            <i class="fas <?php echo $message_type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?> mr-2"></i>
            <?php echo htmlspecialchars($message); ?>
          </div>
        <?php endif; ?>

        <!-- Result Form -->
        <section class="bg-white shadow-md rounded-lg p-6 mb-6">
          <h2 class="text-2xl font-bold mb-4 text-purple-600">Add / Edit Result</h2>
          <form method="POST" action="" class="space-y-4">
            <input type="hidden" name="result_id" id="result_id">
            
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label for="student_id" class="block text-gray-700 font-semibold">Student:</label>
                <select name="student_id" id="student_id" 
                        class="w-full p-3 border border-purple-400 rounded focus:ring-2 focus:ring-purple-500 focus:outline-none" required>
                  <option value="">-- Select Student --</option>
                  <?php foreach ($students as $student): ?>
                    <option value="<?php echo $student['id']; ?>">
                      <?php echo htmlspecialchars($student['full_name'] . ' (' . $student['admission_number'] . ')'); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              
              <div>
                <label for="exam_id" class="block text-gray-700 font-semibold">Exam:</label>
                <select name="exam_id" id="exam_id" 
                        class="w-full p-3 border border-purple-400 rounded focus:ring-2 focus:ring-purple-500 focus:outline-none" required>
                  <option value="">-- Select Exam --</option>
                  <?php foreach ($exams as $exam): ?>
                    <option value="<?php echo $exam['id']; ?>">
                      <?php echo htmlspecialchars($exam['exam_name'] . ' - ' . $exam['course']); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div>
                <label for="marks_obtained" class="block text-gray-700 font-semibold">Marks Obtained:</label>
                <input type="number" name="marks_obtained" id="marks_obtained" step="0.01"
                       class="w-full p-3 border border-purple-400 rounded focus:ring-2 focus:ring-purple-500 focus:outline-none" required>
              </div>

              <div>
                <label for="total_marks" class="block text-gray-700 font-semibold">Total Marks:</label>
                <input type="number" name="total_marks" id="total_marks" step="0.01"
                       class="w-full p-3 border border-purple-400 rounded focus:ring-2 focus:ring-purple-500 focus:outline-none" required>
              </div>

              <div>
                <label for="grade" class="block text-gray-700 font-semibold">Grade:</label>
                <select name="grade" id="grade" 
                        class="w-full p-3 border border-purple-400 rounded focus:ring-2 focus:ring-purple-500 focus:outline-none" required>
                  <option value="">-- Select Grade --</option>
                  <option value="A">A (Excellent)</option>
                  <option value="B">B (Good)</option>
                  <option value="C">C (Average)</option>
                  <option value="D">D (Below Average)</option>
                  <option value="E">E (Poor)</option>
                  <option value="F">F (Fail)</option>
                </select>
              </div>

              <div>
                <label for="remarks" class="block text-gray-700 font-semibold">Remarks:</label>
                <input type="text" name="remarks" id="remarks" placeholder="Optional remarks"
                       class="w-full p-3 border border-purple-400 rounded focus:ring-2 focus:ring-purple-500 focus:outline-none">
              </div>
            </div>

            <div class="flex space-x-4 mt-6">
              <button type="submit" name="add_result" id="add_button"
                      class="bg-purple-500 hover:bg-purple-600 text-white px-6 py-2 rounded shadow font-semibold">
                <i class="fas fa-plus mr-2"></i> Add Result
              </button>
              
              <button type="submit" name="update_result" id="update_button"
                      class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded shadow font-semibold hidden">
                <i class="fas fa-edit mr-2"></i> Update Result
              </button>
              
              <button type="button" onclick="resetForm()" 
                      class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded shadow font-semibold">
                <i class="fas fa-undo mr-2"></i> Reset
              </button>
            </div>
          </form>
        </section>

        <!-- Results List Section -->
        <section class="bg-white shadow-md rounded-lg p-6">
          <h2 class="text-2xl font-bold mb-4 text-purple-600">All Results</h2>
          <?php if (empty($results)): ?>
            <p class="text-gray-500 italic">No results have been added yet.</p>
          <?php else: ?>
            <div class="overflow-x-auto">
              <table class="w-full text-left border border-gray-200 rounded-lg">
                <thead class="bg-purple-500 text-white">
                  <tr>
                    <th class="p-3">Student Name</th>
                    <th class="p-3">Admission #</th>
                    <th class="p-3">Exam</th>
                    <th class="p-3">Course</th>
                    <th class="p-3">Marks</th>
                    <th class="p-3">Grade</th>
                    <th class="p-3">Remarks</th>
                    <th class="p-3">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($results as $result): ?>
                    <tr class="border-b border-gray-200 hover:bg-purple-50">
                      <td class="p-3 font-semibold"><?php echo htmlspecialchars($result['full_name']); ?></td>
                      <td class="p-3"><?php echo htmlspecialchars($result['admission_number']); ?></td>
                      <td class="p-3"><?php echo htmlspecialchars($result['exam_name']); ?></td>
                      <td class="p-3"><?php echo htmlspecialchars($result['course']); ?></td>
                      <td class="p-3">
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">
                          <?php echo $result['marks_obtained'] . ' / ' . $result['total_marks']; ?>
                        </span>
                      </td>
                      <td class="p-3">
                        <span class="px-3 py-1 rounded-full text-sm font-semibold 
                          <?php 
                            $grade = $result['grade'];
                            if ($grade === 'A') echo 'bg-green-100 text-green-800';
                            elseif ($grade === 'B') echo 'bg-blue-100 text-blue-800';
                            elseif ($grade === 'C') echo 'bg-yellow-100 text-yellow-800';
                            elseif ($grade === 'D') echo 'bg-orange-100 text-orange-800';
                            else echo 'bg-red-100 text-red-800';
                          ?>">
                          <?php echo $grade; ?>
                        </span>
                      </td>
                      <td class="p-3 text-sm"><?php echo htmlspecialchars($result['remarks'] ?? '-'); ?></td>
                      <td class="p-3 flex space-x-2">
                        <button onclick="editResult(<?php echo $result['result_id']; ?>, <?php echo $result['student_id']; ?>, <?php echo $result['exam_id']; ?>, <?php echo $result['marks_obtained']; ?>, <?php echo $result['total_marks']; ?>, '<?php echo $result['grade']; ?>', '<?php echo addslashes($result['remarks']); ?>')"
                                class="text-blue-500 hover:text-blue-700 font-semibold">
                          <i class="fas fa-edit"></i> Edit
                        </button>
                        <a href="?delete=<?php echo $result['result_id']; ?>" 
                           class="text-red-500 hover:text-red-700 font-semibold" 
                           onclick="return confirm('Are you sure you want to delete this result?');">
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
    </main>
  </div>

  <script>
    function editResult(resultId, studentId, examId, marksObtained, totalMarks, grade, remarks) {
      document.getElementById('result_id').value = resultId;
      document.getElementById('student_id').value = studentId;
      document.getElementById('exam_id').value = examId;
      document.getElementById('marks_obtained').value = marksObtained;
      document.getElementById('total_marks').value = totalMarks;
      document.getElementById('grade').value = grade;
      document.getElementById('remarks').value = remarks;

      document.getElementById('update_button').classList.remove('hidden');
      document.getElementById('add_button').classList.add('hidden');
      
      document.querySelector('section').scrollIntoView({ behavior: 'smooth' });
    }

    function resetForm() {
      document.getElementById('result_id').value = '';
      document.getElementById('student_id').value = '';
      document.getElementById('exam_id').value = '';
      document.getElementById('marks_obtained').value = '';  
      document.getElementById('total_marks').value = '';
      document.getElementById('grade').value = '';
      document.getElementById('remarks').value = '';
      document.getElementById('add_button').classList.remove('hidden');
      document.getElementById('update_button').classList.add('hidden');
    }
  </script>
</body>
</html>
