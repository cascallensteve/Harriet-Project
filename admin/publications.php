<?php
session_start();
require_once '../includes/db.php';

// Check if user is logged in
if (!isset($_SESSION['lecturer_id      '])) {
    header("Location: admin_login.php");
    exit();
}
$lecturer_id = $_SESSION['lecturer_id'];

// Handle publication form submission
if (isset($_POST['add_publication'])) {
    $title = $_POST['title'];
    $journal = $_POST['journal'];
    $year = $_POST['year'];
    $authors = $_POST['authors'];
    $doi = $_POST['doi'] ?? '';
    $abstract = $_POST['abstract'] ?? '';
    
    try {
        $stmt = $conn->prepare("INSERT INTO publications (lecturer_id, title, journal, publication_year, authors, doi, abstract) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$lecturer_id, $title, $journal, $year, $authors, $doi, $abstract]);
        
        header("Location: publications.php?success=1");
        exit();
    } catch (PDOException $e) {
        $error_message = "Failed to add publication. Please try again.";
    }
}

// Handle publication deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $publication_id = $_GET['delete'];
    
    $stmt = $conn->prepare("DELETE FROM publications WHERE id = ? AND lecturer_id = ?");
    $stmt->execute([$publication_id, $lecturer_id]);
    
    header("Location: publications.php?deleted=1");
    exit();
}

// Fetch lecturer's publications
$stmt = $conn->prepare("SELECT * FROM publications WHERE lecturer_id = ? ORDER BY publication_year DESC");
$stmt->execute([$lecturer_id]);
$publications = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get publication stats
$total_publications = count($publications);
$publication_years = array_column($publications, 'publication_year');
$publication_count_by_year = !empty($publication_years) ? array_count_values($publication_years) : [];
$journals = array_column($publications, 'journal');
$journal_count = !empty($journals) ? array_count_values($journals) : [];
arsort($journal_count);

// Calculate citation metrics (dummy data - in real implementation you'd query for this)
$total_citations = 156;
$h_index = 7;
$i10_index = 3;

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
  <title>Publications - University Dashboard</title>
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
    .publication-card {
      transition: all 0.3s ease;
    }
    .publication-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }
    .tab-active {
      color: #4299e1;
      border-bottom: 2px solid #4299e1;
    }
  </style>
</head>
<body class="bg-gray-100">
  <div class="flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-white h-screen p-5 fixed">
      <h2 class="text-2xl font-bold text-blue-600">University Dashboard</h2>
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
          <li class="p-3 mt-2 bg-blue-100 rounded-lg cursor-pointer">
            <a href="publications.php">
              <i class="fas fa-file-alt mr-2 text-blue-600"></i> Publications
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
    <main class="flex-1 ml-64 p-6">
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Publications</h1>
        <button id="addPublicationBtn" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg flex items-center">
          <i class="fas fa-plus mr-2"></i> Add Publication
        </button>
      </div>
      
      <?php if (isset($_GET['success'])): ?>
      <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
        <p>Publication successfully added!</p>
      </div>
      <?php endif; ?>
      
      <?php if (isset($_GET['deleted'])): ?>
      <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 mb-6" role="alert">
        <p>Publication successfully deleted.</p>
      </div>
      <?php endif; ?>
      
      <?php if (isset($error_message)): ?>
      <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
        <p><?php echo $error_message; ?></p>
      </div>
      <?php endif; ?>
      
      <!-- Publication Stats -->
      <div class="grid grid-cols-4 gap-6 mb-6">
        <!-- Total Publications -->
        <div class="bg-white p-5 rounded-lg shadow-md hover:shadow-lg transform transition duration-300">
          <h3 class="text-sm font-semibold uppercase text-gray-500">Total Publications</h3>
          <p class="text-3xl font-bold"><?php echo $total_publications; ?></p>
          <p class="text-xs text-gray-500 mt-2">Lifetime publications</p>
        </div>
        
        <!-- Citations -->
        <div class="bg-white p-5 rounded-lg shadow-md transform transition duration-300 ease-in-out hover:scale-105 hover:bg-blue-50 hover:shadow-xl">
          <h3 class="text-gray-500">Citations</h3>
          <p class="text-2xl font-bold text-blue-500"><?php echo $total_citations; ?></p>
          <p class="text-xs text-gray-500 mt-2">Total citation count</p>
        </div>
        
        <!-- h-index -->
        <div class="bg-white p-5 rounded-lg shadow-md transform transition duration-300 ease-in-out hover:scale-105 hover:bg-blue-50 hover:shadow-xl">
          <h3 class="text-gray-500">h-index</h3>
          <p class="text-2xl font-bold"><?php echo $h_index; ?></p>
          <p class="text-xs text-gray-500 mt-2">Impact factor</p>
        </div>
        
        <!-- i10-index -->
        <div class="bg-white p-5 rounded-lg shadow-md transform transition duration-300 ease-in-out hover:scale-105 hover:bg-blue-50 hover:shadow-xl">
          <h3 class="text-gray-500">i10-index</h3>
          <p class="text-2xl font-bold"><?php echo $i10_index; ?></p>
          <p class="text-xs text-gray-500 mt-2">Papers with 10+ citations</p>
        </div>
      </div>
      
      <!-- Charts Section -->
      <div class="grid grid-cols-2 gap-6 mb-6">
        <!-- Publications by Year -->
        <div class="bg-white p-5 rounded-lg shadow-md">
          <h3 class="text-gray-500 mb-3">Publications by Year</h3>
          <canvas id="publicationYearChart" height="250"></canvas>
        </div>
        
        <!-- Top Journals -->
        <div class="bg-white p-5 rounded-lg shadow-md">
          <h3 class="text-gray-500 mb-3">Top Publication Venues</h3>
          <canvas id="journalsChart" height="250"></canvas>
        </div>
      </div>
      
      <!-- Publications List -->
      <div class="bg-white p-5 rounded-lg shadow-md mb-6">
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-lg font-semibold">Publication List</h3>
          <div class="flex space-x-4">
            <button class="tab-active px-3 py-2">All Publications</button>
            <button class="px-3 py-2 text-gray-500 hover:text-blue-500">Journal Articles</button>
            <button class="px-3 py-2 text-gray-500 hover:text-blue-500">Conference Papers</button>
          </div>
        </div>
        
        <?php if (empty($publications)): ?>
        <div class="text-center py-10">
          <i class="fas fa-book text-gray-300 text-5xl mb-3"></i>
          <p class="text-gray-500">No publications found. Add your first publication using the button above.</p>
        </div>
        <?php else: ?>
        <div class="space-y-4">
          <?php foreach ($publications as $pub): ?>
          <div class="publication-card bg-gray-50 p-4 rounded-lg border border-gray-200">
            <div class="flex justify-between">
              <h4 class="font-bold text-lg"><?php echo htmlspecialchars($pub['title']); ?></h4>
              <div class="flex space-x-2">
                <a href="edit_publication.php?id=<?php echo $pub['id']; ?>" class="text-blue-500 hover:text-blue-700">
                  <i class="fas fa-edit"></i>
                </a>
                <a href="publications.php?delete=<?php echo $pub['id']; ?>" 
                   class="text-red-500 hover:text-red-700"
                   onclick="return confirm('Are you sure you want to delete this publication?')">
                  <i class="fas fa-trash-alt"></i>
                </a>
              </div>
            </div>
            <p class="text-gray-600 mt-1"><?php echo htmlspecialchars($pub['authors']); ?></p>
            <p class="text-gray-500 mt-1">
              <span class="font-semibold"><?php echo htmlspecialchars($pub['journal']); ?></span>, 
              <?php echo htmlspecialchars($pub['publication_year']); ?>
            </p>
            <?php if (!empty($pub['doi'])): ?>
            <p class="text-sm text-blue-600 mt-2">
              <a href="https://doi.org/<?php echo htmlspecialchars($pub['doi']); ?>" target="_blank" class="hover:underline">
                DOI: <?php echo htmlspecialchars($pub['doi']); ?>
              </a>
            </p>
            <?php endif; ?>
            <?php if (!empty($pub['abstract'])): ?>
            <div class="mt-3">
              <button class="text-sm text-blue-500 hover:text-blue-700 abstract-toggle" data-target="abstract-<?php echo $pub['id']; ?>">
                Show Abstract <i class="fas fa-chevron-down ml-1"></i>
              </button>
              <div id="abstract-<?php echo $pub['id']; ?>" class="hidden mt-2 text-sm text-gray-600 bg-white p-3 rounded border border-gray-200">
                <?php echo nl2br(htmlspecialchars($pub['abstract'])); ?>
              </div>
            </div>
            <?php endif; ?>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
    </main>
  </div>
  
  <!-- Add Publication Modal -->
  <div id="publicationModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-2xl max-h-screen overflow-y-auto">
      <div class="flex justify-between items-center mb-4">
        <h3 class="text-xl font-bold">Add New Publication</h3>
        <button id="closeModal" class="text-gray-500 hover:text-gray-700">
          <i class="fas fa-times"></i>
        </button>
      </div>
      
      <form action="publications.php" method="POST">
        <div class="mb-4">
          <label for="title" class="block text-gray-700 font-medium mb-2">Publication Title *</label>
          <input type="text" id="title" name="title" required 
                 class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        
        <div class="grid grid-cols-2 gap-4 mb-4">
          <div>
            <label for="journal" class="block text-gray-700 font-medium mb-2">Journal/Conference *</label>
            <input type="text" id="journal" name="journal" required 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>
          
          <div>
            <label for="year" class="block text-gray-700 font-medium mb-2">Publication Year *</label>
            <input type="number" id="year" name="year" required min="1900" max="<?php echo date('Y'); ?>" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>
        </div>
        
        <div class="mb-4">
          <label for="authors" class="block text-gray-700 font-medium mb-2">Authors *</label>
          <input type="text" id="authors" name="authors" required 
                 placeholder="e.g., Smith, J., Jones, A., et al." 
                 class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        
        <div class="mb-4">
          <label for="doi" class="block text-gray-700 font-medium mb-2">DOI (optional)</label>
          <input type="text" id="doi" name="doi" 
                 placeholder="e.g., 10.1000/xyz123" 
                 class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        
        <div class="mb-4">
          <label for="abstract" class="block text-gray-700 font-medium mb-2">Abstract (optional)</label>
          <textarea id="abstract" name="abstract" rows="5" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
        </div>
        
        <div class="flex justify-end space-x-3">
          <button type="button" id="cancelBtn" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
            Cancel
          </button>
          <button type="submit" name="add_publication" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
            Save Publication
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Footer -->
  <footer class="bg-blue-900 text-white text-center py-4 mt-10 ml-64">
    <p>&copy; <?php echo date("Y"); ?> University. All Rights Reserved.</p>
    <div class="flex justify-center space-x-4 mt-2">
      <a href="#" class="hover:text-gray-300">Facebook</a>
      <a href="#" class="hover:text-gray-300">Twitter</a>
      <a href="#" class="hover:text-gray-300">Instagram</a>
    </div>
  </footer>

  <!-- JavaScript Section -->
  <script>
    // Modal functionality
    const modal = document.getElementById('publicationModal');
    const addBtn = document.getElementById('addPublicationBtn');
    const closeBtn = document.getElementById('closeModal');
    const cancelBtn = document.getElementById('cancelBtn');
    
    addBtn.addEventListener('click', function() {
      modal.classList.remove('hidden');
    });
    
    closeBtn.addEventListener('click', function() {
      modal.classList.add('hidden');
    });
    
    cancelBtn.addEventListener('click', function() {
      modal.classList.add('hidden');
    });
    
    // Close modal when clicking outside
    window.addEventListener('click', function(event) {
      if (event.target === modal) {
        modal.classList.add('hidden');
      }
    });
    
    // Abstract toggles
    document.querySelectorAll('.abstract-toggle').forEach(button => {
      button.addEventListener('click', function() {
        const targetId = this.getAttribute('data-target');
        const abstractDiv = document.getElementById(targetId);
        
        if (abstractDiv.classList.contains('hidden')) {
          abstractDiv.classList.remove('hidden');
          this.innerHTML = 'Hide Abstract <i class="fas fa-chevron-up ml-1"></i>';
        } else {
          abstractDiv.classList.add('hidden');
          this.innerHTML = 'Show Abstract <i class="fas fa-chevron-down ml-1"></i>';
        }
      });
    });
    
    // Publications by Year Chart
    const yearLabels = <?php echo json_encode(array_keys($publication_count_by_year)); ?>;
    const yearData = <?php echo json_encode(array_values($publication_count_by_year)); ?>;
    
    const yearCtx = document.getElementById('publicationYearChart').getContext('2d');
    new Chart(yearCtx, {
      type: 'bar',
      data: {
        labels: yearLabels,
        datasets: [{
          label: 'Number of Publications',
          data: yearData,
          backgroundColor: 'rgba(66, 153, 225, 0.7)',
          borderColor: 'rgb(66, 153, 225)',
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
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
    
    // Top Journals Chart
    const journalLabels = <?php 
      $top_journals = !empty($journal_count) ? array_slice($journal_count, 0, 5, true) : [];
      echo json_encode(array_keys($top_journals)); 
    ?>;
    const journalData = <?php echo json_encode(array_values($top_journals)); ?>;
    
    const journalCtx = document.getElementById('journalsChart').getContext('2d');
    new Chart(journalCtx, {
      type: 'doughnut',
      data: {
        labels: journalLabels,
        datasets: [{
          data: journalData,
          backgroundColor: [
            'rgba(66, 153, 225, 0.7)',
            'rgba(72, 187, 120, 0.7)',
            'rgba(237, 137, 54, 0.7)',
            'rgba(113, 128, 150, 0.7)', 
            'rgba(159, 122, 234, 0.7)'
          ],
          borderColor: [
            'rgb(66, 153, 225)',
            'rgb(72, 187, 120)',
            'rgb(237, 137, 54)',
            'rgb(113, 128, 150)',
            'rgb(159, 122, 234)'
          ],
          borderWidth: 1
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