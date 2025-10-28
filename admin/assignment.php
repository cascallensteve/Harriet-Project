<?php
session_start();
// Include the database connection
include '../includes/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Download as Word Document functionality
if (isset($_GET['download'])) {
    $id = $_GET['download'];
    $sql = "SELECT * FROM assignments WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    $assignment = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($assignment) {
        header("Content-type: application/msword");
        header("Content-Disposition: attachment;Filename=assignment_$id.doc");
        echo "<html><body>";
        echo "<h1>" . htmlspecialchars($assignment['title']) . "</h1>";
        echo "<p>" . htmlspecialchars($assignment['description']) . "</p>";
        echo "<p><strong>Due Date:</strong> " . htmlspecialchars($assignment['due_date']) . "</p>";
        echo "<p><strong>Status:</strong> " . htmlspecialchars($assignment['status']) . "</p>";
        echo "</body></html>";
        exit;
    }
}

// Fetch units for dropdown selection
try {
    $courses = $conn->query("SELECT unit_id as id, unit_name as course_name FROM on_offer_units ORDER BY unit_name ASC")->fetchAll(PDO::FETCH_ASSOC);
    
    // If no units found, try fetching from the units table
    if (empty($courses)) {
        $courses = $conn->query("SELECT unit_id as id, unit_name as course_name FROM units ORDER BY unit_name ASC")->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (Exception $e) {
    $courses = [];
    $error_message = "Error fetching units: " . $e->getMessage();
}

// Handle file upload and assignment creation
if (isset($_POST['add_assignment'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $due_date = $_POST['due_date'];
    $course_id = $_POST['course_id'];
    $assignment_id = uniqid('ASS_');
    
    // Insert the assignment
    try {
        // Get the next available ID
        $result = $conn->query("SELECT MAX(id) as max_id FROM assignments");
        $row = $result->fetch(PDO::FETCH_ASSOC);
        $next_id = ($row['max_id'] ?? 0) + 1;
        
        $stmt = $conn->prepare("INSERT INTO assignments (id, title, description, due_date, course_id, assignment_id) 
                               VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$next_id, $title, $description, $due_date, $course_id, $assignment_id]);
        $success_message = "Assignment has been created successfully.";
    } catch (Exception $e) {
        $error_message = "Error creating assignment: " . $e->getMessage();
    }
}

// Handle editing an assignment
if (isset($_POST['edit_assignment'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $due_date = $_POST['due_date'];
    $course_id = $_POST['course_id'];
    
    try {
        // Update without changing file
        $stmt = $conn->prepare("UPDATE assignments SET title = ?, description = ?, due_date = ?, course_id = ? WHERE id = ?");
        $stmt->execute([$title, $description, $due_date, $course_id, $id]);
        $success_message = "Assignment has been updated successfully.";
    } catch (Exception $e) {
        $error_message = "Error updating assignment: " . $e->getMessage();
    }
}

// Handle deleting an assignment
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    try {
        // Delete the assignment record
        $stmt = $conn->prepare("DELETE FROM assignments WHERE id = ?");
        $stmt->execute([$id]);
        $success_message = "Assignment has been deleted successfully.";
    } catch (Exception $e) {
        $error_message = "Error deleting assignment: " . $e->getMessage();
    }
}

// Fetch all assignments (ordered by due date)
$sql = "SELECT a.*, u.unit_name as course_name FROM assignments a
        LEFT JOIN on_offer_units u ON a.course_id = u.unit_id
        ORDER BY a.due_date ASC";
$result = $conn->query($sql);

// If no results, try with units table as fallback
if ($result->rowCount() == 0) {
    $sql = "SELECT a.*, u.unit_name as course_name FROM assignments a
            LEFT JOIN units u ON a.course_id = u.unit_id
            ORDER BY a.due_date ASC";
    $result = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Learning Platform - Assignments</title>
    
    <!-- Include Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Include TinyMCE from CDN -->
    <script src="https://cdn.tiny.cloud/1/9a8dvkm1enl5tk9p5kk3jz6o98hcpbpo3foji214r8aslmlb/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        // Initialize TinyMCE
        tinymce.init({
            selector: '#description',
            height: 300,
            menubar: false,
            plugins: 'lists link code',
            toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignright | bullist numlist | link | code'
        });
        
        // Function to load assignment details for editing
        function loadAssignment(id, title, description, due_date, course_id) {
            document.getElementById('assignment_id').value = id;
            document.getElementById('title').value = title;
            tinymce.get('description').setContent(description);
            document.getElementById('due_date').value = due_date;
            document.getElementById('course_id').value = course_id;
            document.getElementById('form_title').innerText = 'Edit Assignment';
            document.getElementById('add_btn').style.display = 'none';
            document.getElementById('update_btn').style.display = 'inline-block';
            document.getElementById('cancel_btn').style.display = 'inline-block';
            
            // Scroll to the form
            document.getElementById('assignment_form').scrollIntoView({ behavior: 'smooth' });
        }
        
        // Function to reset the form
        function resetForm() {
            document.getElementById('assignment_form').reset();
            document.getElementById('assignment_id').value = '';
            tinymce.get('description').setContent('');
            document.getElementById('form_title').innerText = 'Create New Assignment';
            document.getElementById('add_btn').style.display = 'inline-block';
            document.getElementById('update_btn').style.display = 'none';
            document.getElementById('cancel_btn').style.display = 'none';
        }
    </script>
</head>
<body class="bg-gray-100">
    <?php include 'navbar.php'; ?>
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <?php include 'admin-sidebar.php'; ?>
        
        <!-- Main Content -->
        <main class="flex-1">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-center text-blue-700 mb-8">Assignment Management</h1>
        
        <!-- Notifications -->
        <?php if (isset($success_message)): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4" role="alert">
                <?php echo $success_message; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error_message)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>
        
        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-white p-4 rounded-lg shadow-md">
                <p class="text-gray-500 text-sm">Total Assignments</p>
                <p class="text-3xl font-bold text-blue-600">
                    <?php echo $conn->query("SELECT COUNT(*) FROM assignments")->fetchColumn(); ?>
                </p>
            </div>
            
            <div class="bg-white p-4 rounded-lg shadow-md">
                <p class="text-gray-500 text-sm">Upcoming Due Dates</p>
                <p class="text-3xl font-bold text-blue-600">
                    <?php echo $conn->query("SELECT COUNT(*) FROM assignments WHERE due_date >= CURDATE()")->fetchColumn(); ?>
                </p>
            </div>
            
            <div class="bg-white p-4 rounded-lg shadow-md">
                <p class="text-gray-500 text-sm">Past Due Dates</p>
                <p class="text-3xl font-bold text-blue-600">
                    <?php echo $conn->query("SELECT COUNT(*) FROM assignments WHERE due_date < CURDATE()")->fetchColumn(); ?>
                </p>
            </div>
            
            <div class="bg-white p-4 rounded-lg shadow-md">
                <p class="text-gray-500 text-sm">Courses with Assignments</p>
                <p class="text-3xl font-bold text-blue-600">
                    <?php echo $conn->query("SELECT COUNT(DISTINCT course_id) FROM assignments")->fetchColumn(); ?>
                </p>
            </div>
        </div>
        
        <!-- Assignment Form -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <form id="assignment_form" method="POST" enctype="multipart/form-data">
                <h2 id="form_title" class="text-xl font-semibold mb-6 text-blue-700">Create New Assignment</h2>
                
                <input type="hidden" name="id" id="assignment_id">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="mb-4">
                        <label for="title" class="block text-gray-700 font-medium mb-2">Assignment Title</label>
                        <input type="text" name="title" id="title" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    
                    <div class="mb-4">
                        <label for="due_date" class="block text-gray-700 font-medium mb-2">Due Date</label>
                        <input type="date" name="due_date" id="due_date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    
                    <div class="mb-4 md:col-span-2">
                        <label for="description" class="block text-gray-700 font-medium mb-2">Assignment Description</label>
                        <textarea name="description" id="description" class="w-full"></textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label for="course_id" class="block text-gray-700 font-medium mb-2">Select Unit</label>
                        <select name="course_id" id="course_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            <option value="">-- Select Unit --</option>
                            <?php foreach ($courses as $course): ?>
                                <option value="<?php echo $course['id']; ?>"><?php echo htmlspecialchars($course['course_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="md:col-span-2 flex space-x-2 mt-4">
                        <button type="submit" name="add_assignment" id="add_btn" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">Create Assignment</button>
                        <button type="submit" name="edit_assignment" id="update_btn" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500" style="display: none;">Update Assignment</button>
                        <button type="button" id="cancel_btn" class="bg-gray-300 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500" style="display: none;" onclick="resetForm()">Cancel</button>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Assignments Table -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold mb-6 text-blue-700">All Assignments</h2>
            
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Due Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if ($result->rowCount() > 0): ?>
                            <?php while ($row = $result->fetch(PDO::FETCH_ASSOC)): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        <?php echo htmlspecialchars($row['title']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo htmlspecialchars($row['course_name']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php 
                                            echo date('M d, Y', strtotime($row['due_date']));
                                            if (strtotime($row['due_date']) < strtotime('today')) {
                                                echo ' <span class="bg-red-100 text-red-800 text-xs font-semibold px-2 py-1 rounded">Past due</span>';
                                            }
                                        ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <a href="#" class="text-blue-600 hover:text-blue-900" onclick="loadAssignment(
                                                '<?php echo $row['id']; ?>', 
                                                '<?php echo addslashes(htmlspecialchars($row['title'])); ?>', 
                                                '<?php echo addslashes(htmlspecialchars($row['description'])); ?>', 
                                                '<?php echo $row['due_date']; ?>', 
                                                '<?php echo $row['course_id']; ?>'
                                            )">Edit</a>
                                            
                                            <a href="?delete=<?php echo $row['id']; ?>" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure you want to delete this assignment?');">Delete</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">No assignments found. Create your first assignment above.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
        </main>
    </div>
</body>
</html>
<?php include '../includes/footer.php'; ?>