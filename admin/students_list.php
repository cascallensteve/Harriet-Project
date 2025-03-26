<?php
session_start();
require_once '../includes/db.php';

// Ensure admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Check if a course is specified
if (!isset($_GET['course'])) {
    echo "No course specified.";
    exit();
}

$course = $_GET['course'];

// Determine intake filter (if any)
$intake = isset($_GET['intake']) ? $_GET['intake'] : 'All';

if ($intake !== '' && $intake !== 'All') {
    $stmt = $conn->prepare("SELECT * FROM students WHERE course = ? AND intake = ?");
    $stmt->execute([$course, $intake]);
} else {
    $stmt = $conn->prepare("SELECT * FROM students WHERE course = ?");
    $stmt->execute([$course]);
    $intake = 'All';
}
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
$totalStudents = count($students);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Students in <?php echo htmlspecialchars($course); ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Print-specific styling */
    @media print {
      .no-print { display: none; }
    }
    /* Watermark styling */
    .watermark {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%) rotate(-30deg);
      font-size: 10rem;
      color: rgba(0, 0, 0, 0.05);
      z-index: -1;
      white-space: nowrap;
      pointer-events: none;
    }
  </style>
</head>
<body class="bg-gray-100 relative">
  <!-- Watermark -->
  <div class="watermark">mawego</div>
  
  <!-- Content to be printed/exported -->
  <div id="printArea" class="p-6">
    <!-- Top Logo/Header -->
    <header class="bg-white shadow p-4 flex flex-col items-center justify-center mb-6">
      <div class="flex items-center space-x-4">
        <img src="../assets/images/mawego1.jpg" alt="Logo" class="h-16">
        <div class="text-center">
          <h2 class="text-2xl font-bold text-blue-800">Mawego Technical Training College</h2>
          <p class="text-gray-600">PO Box 0000, Migori</p>
          <p class="text-gray-600">Tel: 079999999</p>
        </div>
      </div>
    </header>
    
    <!-- Filter Section -->
    <section class="flex flex-col md:flex-row items-center justify-between mb-6">
      <h1 class="text-3xl font-bold mb-4 md:mb-0">Students in <?php echo htmlspecialchars($course); ?></h1>
      <div class="flex items-center space-x-4">
        <form action="" method="GET" class="flex items-center space-x-2">
          <!-- Preserve course in URL -->
          <input type="hidden" name="course" value="<?php echo htmlspecialchars($course); ?>">
          <label for="intake" class="font-semibold">Filter by Intake:</label>
          <select name="intake" id="intake" class="p-2 border rounded-md">
            <option value="All" <?php echo ($intake=='All') ? 'selected' : ''; ?>>All</option>
            <option value="January" <?php echo ($intake=='January') ? 'selected' : ''; ?>>January</option>
            <option value="May" <?php echo ($intake=='May') ? 'selected' : ''; ?>>May</option>
            <option value="December" <?php echo ($intake=='December') ? 'selected' : ''; ?>>December</option>
          </select>
          <button type="submit" class="bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700 transition">Filter</button>
        </form>
        <!-- Badge showing total students -->
        <div class="bg-green-600 text-white py-2 px-4 rounded font-bold">
          Total: <?php echo $totalStudents; ?>
        </div>
      </div>
    </section>
    
    <!-- Main Table -->
    <main class="my-6">
      <?php if ($totalStudents > 0): ?>
        <div class="overflow-x-auto">
          <table class="min-w-full bg-white border border-gray-300">
            <thead>
              <tr class="bg-blue-800 text-white">
                <th class="py-2 px-4 border">#</th>
                <th class="py-2 px-4 border">Student ID</th>
                <th class="py-2 px-4 border">Full Name</th>
                <th class="py-2 px-4 border">Email</th>
                <th class="py-2 px-4 border">Course</th>
                <th class="py-2 px-4 border">Intake</th>
                <th class="py-2 px-4 border">Admission Date</th>
              </tr>
            </thead>
            <tbody>
              <?php $i = 1; ?>
              <?php foreach ($students as $student): ?>
              <tr class="border-b hover:bg-gray-100 font-bold">
                <td class="py-2 px-4 border"><?php echo $i++; ?></td>
                <td class="py-2 px-4 border"><?php echo htmlspecialchars($student['student_id']); ?></td>
                <td class="py-2 px-4 border"><?php echo htmlspecialchars($student['full_name']); ?></td>
                <td class="py-2 px-4 border"><?php echo htmlspecialchars($student['email']); ?></td>
                <td class="py-2 px-4 border"><?php echo htmlspecialchars($student['course']); ?></td>
                <td class="py-2 px-4 border"><?php echo htmlspecialchars($student['intake']); ?></td>
                <td class="py-2 px-4 border"><?php echo htmlspecialchars($student['admission_date']); ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <p class="text-center">
          <?php 
            if($intake == 'All'){
              echo "No students enrolled for this course.";
            } else {
              echo "No students enrolled for the intake " . htmlspecialchars($intake) . ".";
            }
          ?>
        </p>
      <?php endif; ?>
    </main>
    
    <!-- Footer -->
    <footer class="bg-white shadow p-4 mt-6 text-center">
      <p class="text-gray-600">&copy; <?php echo date("Y"); ?> Mawego Technical Training College. All Rights Reserved.</p>
    </footer>
  </div>
  
  <!-- Buttons for Print and Export (Hidden in print) -->
  <?php if ($totalStudents > 0): ?>
  <div class="flex justify-center space-x-4 my-6 no-print">
      <button onclick="window.print()" class="bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700 transition">
          Print / Save as PDF
      </button>
      <button onclick="exportToWord('printArea', 'Students_<?php echo htmlspecialchars($course); ?>')" class="bg-green-600 text-white py-2 px-4 rounded hover:bg-green-700 transition">
          Export as Word
      </button>
  </div>
  <?php endif; ?>
  
  <!-- JavaScript: Export to Word Function -->
  <script>
    function exportToWord(elementId, filename = ''){
        var preHtml = "<html xmlns:o='urn:schemas-microsoft-com:office:office' " +
                      "xmlns:w='urn:schemas-microsoft-com:office:word' " +
                      "xmlns='http://www.w3.org/TR/REC-html40'><head><meta charset='utf-8'><title>Export HTML to Word Document</title></head><body>";
        var postHtml = "</body></html>";
        var html = preHtml + document.getElementById(elementId).innerHTML + postHtml;
        var blob = new Blob(['\ufeff', html], {
            type: 'application/msword'
        });
        var url = 'data:application/vnd.ms-word;charset=utf-8,' + encodeURIComponent(html);
        filename = filename ? filename+'.doc' : 'document.doc';
        var downloadLink = document.createElement("a");
        document.body.appendChild(downloadLink);
        if (navigator.msSaveOrOpenBlob) {
            navigator.msSaveOrOpenBlob(blob, filename);
        } else {
            downloadLink.href = url;
            downloadLink.download = filename;
            downloadLink.click();
        }
        document.body.removeChild(downloadLink);
    }
  </script>
</body>
</html>
