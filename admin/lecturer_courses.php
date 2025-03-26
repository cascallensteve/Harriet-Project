<?php
session_start();

// Database Configuration
$servername = "localhost";
$username = "root";
$password = "";
$database = "elearning";

$conn = new mysqli($servername, $username, $password, $database);

// Check database connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Success/Error Messages
$message = '';
$message_type = '';

// Add Course Logic
if (isset($_POST['add_course'])) {
    // Input validation
    $unit_code = isset($_POST['unit_code']) ? mysqli_real_escape_string($conn, $_POST['unit_code']) : '';
    $unit_name = isset($_POST['unit_name']) ? mysqli_real_escape_string($conn, $_POST['unit_name']) : '';
    $semester = isset($_POST['semester']) ? mysqli_real_escape_string($conn, $_POST['semester']) : '';
    
    if (!empty($unit_code) && !empty($unit_name) && !empty($semester)) {
        $sql = "INSERT INTO on_offer_units (unit_code, unit_name, semester, is_published)
                VALUES ('$unit_code', '$unit_name', '$semester', 1)";
        
        if ($conn->query($sql) === TRUE) {
            $message = "Course added successfully!";
            $message_type = "success";
        } else {
            $message = "Error: " . $conn->error;
            $message_type = "error";
        }
    } else {
        $message = "Error: All fields are required!";
        $message_type = "error";
    }
}

// Edit Course Logic
if (isset($_POST['edit_course'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $unit_code = mysqli_real_escape_string($conn, $_POST['unit_code']);
    $unit_name = mysqli_real_escape_string($conn, $_POST['unit_name']);
    $semester = mysqli_real_escape_string($conn, $_POST['semester']);
    $is_published = isset($_POST['is_published']) ? 1 : 0;
    
    if (!empty($unit_code) && !empty($unit_name) && !empty($semester)) {
        $sql = "UPDATE on_offer_units SET 
                unit_code = '$unit_code', 
                unit_name = '$unit_name', 
                semester = '$semester',
                is_published = $is_published
                WHERE id = $id";
        
        if ($conn->query($sql) === TRUE) {
            $message = "Course updated successfully!";
            $message_type = "success";
        } else {
            $message = "Error updating course: " . $conn->error;
            $message_type = "error";
        }
    } else {
        $message = "Error: All fields are required!";
        $message_type = "error";
    }
}

// Delete Course Logic
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    
    $sql = "DELETE FROM on_offer_units WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        $message = "Course deleted successfully!";
        $message_type = "success";
    } else {
        $message = "Error deleting course: " . $conn->error;
        $message_type = "error";
    }
}

// Toggle Published Status
if (isset($_GET['toggle_publish'])) {
    $id = mysqli_real_escape_string($conn, $_GET['toggle_publish']);
    $current = mysqli_real_escape_string($conn, $_GET['current']);
    $new_status = $current == 1 ? 0 : 1;
    
    $sql = "UPDATE on_offer_units SET is_published = $new_status WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        $message = "Publication status updated successfully!";
        $message_type = "success";
    } else {
        $message = "Error updating status: " . $conn->error;
        $message_type = "error";
    }
}

// Get Course for Editing
$edit_id = isset($_GET['edit']) ? $_GET['edit'] : null;
$edit_data = null;
if ($edit_id) {
    $sql = "SELECT * FROM on_offer_units WHERE id = $edit_id";
    $edit_result = $conn->query($sql);
    if ($edit_result->num_rows > 0) {
        $edit_data = $edit_result->fetch_assoc();
    }
}

// Display Courses Logic with pagination
$courses_per_page = 10;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $courses_per_page;

// Search functionality
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$search_condition = '';
if (!empty($search)) {
    $search_condition = " WHERE unit_code LIKE '%$search%' OR unit_name LIKE '%$search%' OR semester LIKE '%$search%'";
}

// Count total courses for pagination
$count_sql = "SELECT COUNT(*) as total FROM on_offer_units" . $search_condition;
$count_result = $conn->query($count_sql);
$count_row = $count_result->fetch_assoc();
$total_courses = $count_row['total'];
$total_pages = ceil($total_courses / $courses_per_page);

// Get courses with pagination and search
$sql = "SELECT * FROM on_offer_units" . $search_condition . 
       " ORDER BY id DESC LIMIT $offset, $courses_per_page";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lecturer Courses Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            margin: 0;
            padding: 0;
            color: #333;
        }
        
        .container {
            max-width: 1000px;
            margin: 30px auto;
            background-color: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eaeaea;
        }
        
        h1 {
            color: #2c3e50;
            margin: 0;
            font-weight: 600;
        }
        
        h2 {
            color: #3498db;
            margin-top: 30px;
            font-weight: 500;
        }
        
        .form-container {
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 6px;
            margin-bottom: 30px;
            border: 1px solid #e9ecef;
        }
        
        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -10px;
        }
        
        .form-group {
            flex: 1 0 200px;
            margin: 0 10px 15px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #2c3e50;
        }
        
        input[type="text"], select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            transition: border-color 0.2s;
            box-sizing: border-box;
        }
        
        input[type="text"]:focus, select:focus {
            border-color: #3498db;
            outline: none;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }
        
        .checkbox-group {
            margin-top: 18px;
        }
        
        button {
            padding: 12px 20px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: background-color 0.2s;
        }
        
        button:hover {
            background-color: #2980b9;
        }
        
        .btn-danger {
            background-color: #e74c3c;
        }
        
        .btn-danger:hover {
            background-color: #c0392b;
        }
        
        .btn-success {
            background-color: #2ecc71;
        }
        
        .btn-success:hover {
            background-color: #27ae60;
        }
        
        .btn-warning {
            background-color: #f39c12;
        }
        
        .btn-warning:hover {
            background-color: #d35400;
        }
        
        .btn-sm {
            padding: 6px 10px;
            font-size: 12px;
        }
        
        .message {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 4px;
            text-align: center;
        }
        
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 2px 3px rgba(0, 0, 0, 0.05);
        }
        
        th, td {
            border: 1px solid #e9ecef;
            padding: 12px;
            text-align: left;
        }
        
        th {
            background-color: #3498db;
            color: white;
            font-weight: 500;
        }
        
        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        tbody tr:hover {
            background-color: #edf2f7;
        }
        
        .actions {
            display: flex;
            gap: 5px;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 30px;
            gap: 5px;
        }
        
        .pagination a, .pagination span {
            display: inline-block;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-decoration: none;
            color: #3498db;
        }
        
        .pagination a:hover {
            background-color: #f5f7fa;
        }
        
        .pagination .active {
            background-color: #3498db;
            color: white;
            border-color: #3498db;
        }
        
        .search-bar {
            display: flex;
            margin-bottom: 20px;
        }
        
        .search-bar input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px 0 0 4px;
        }
        
        .search-bar button {
            border-radius: 0 4px 4px 0;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .published {
            background-color: #d4edda;
            color: #155724;
        }
        
        .unpublished {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .confirm-dialog {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .dialog-content {
            background-color: white;
            padding: 25px;
            border-radius: 8px;
            max-width: 400px;
            text-align: center;
        }
        
        .dialog-actions {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 10px;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 15px;
                margin: 15px;
            }
            
            .form-group {
                flex: 1 0 100%;
            }
            
            th, td {
                padding: 8px;
            }
            
            .actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-graduation-cap"></i> Lecturer Courses Management</h1>
        </div>
        
        <?php if (!empty($message)): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <div class="form-container">
            <h2><?php echo $edit_data ? 'Edit Course' : 'Add New Course'; ?></h2>
            
            <form method="POST" action="">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
                <?php endif; ?>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="unit_code">Unit Code:</label>
                        <input type="text" id="unit_code" name="unit_code" required 
                               value="<?php echo $edit_data ? htmlspecialchars($edit_data['unit_code']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="unit_name">Unit Name:</label>
                        <input type="text" id="unit_name" name="unit_name" required
                               value="<?php echo $edit_data ? htmlspecialchars($edit_data['unit_name']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="semester">Semester:</label>
                        <input type="text" id="semester" name="semester" required
                               value="<?php echo $edit_data ? htmlspecialchars($edit_data['semester']) : ''; ?>">
                    </div>
                    
                    <?php if ($edit_data): ?>
                    <div class="form-group checkbox-group">
                        <label>
                            <input type="checkbox" name="is_published" <?php echo $edit_data['is_published'] ? 'checked' : ''; ?>>
                            Published
                        </label>
                    </div>
                    <?php endif; ?>
                </div>
                
                <button type="submit" name="<?php echo $edit_data ? 'edit_course' : 'add_course'; ?>">
                    <?php echo $edit_data ? '<i class="fas fa-save"></i> Update Course' : '<i class="fas fa-plus"></i> Add Course'; ?>
                </button>
                
                <?php if ($edit_data): ?>
                    <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" style="margin-left: 10px; display: inline-block;">
                        <button type="button" class="btn-warning">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                    </a>
                <?php endif; ?>
            </form>
        </div>
        
        <h2><i class="fas fa-list"></i> Available Courses</h2>
        
        <form method="GET" action="">
            <div class="search-bar">
                <input type="text" name="search" placeholder="Search by unit code, name or semester..." 
                       value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit">
                    <i class="fas fa-search"></i> Search
                </button>
            </div>
        </form>
        
        <table>
            <thead>
                <tr>
                    <th>Unit Code</th>
                    <th>Unit Name</th>
                    <th>Semester</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['unit_code']); ?></td>
                        <td><?php echo htmlspecialchars($row['unit_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['semester']); ?></td>
                        <td>
                            <span class="status-badge <?php echo $row['is_published'] ? 'published' : 'unpublished'; ?>">
                                <?php echo $row['is_published'] ? 'Published' : 'Unpublished'; ?>
                            </span>
                        </td>
                        <td class="actions">
                            <a href="?edit=<?php echo $row['id']; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo isset($_GET['page']) ? '&page=' . $_GET['page'] : ''; ?>">
                                <button type="button" class="btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                            </a>
                            
                            <a href="?toggle_publish=<?php echo $row['id']; ?>&current=<?php echo $row['is_published']; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo isset($_GET['page']) ? '&page=' . $_GET['page'] : ''; ?>">
                                <button type="button" class="btn-sm <?php echo $row['is_published'] ? 'btn-warning' : 'btn-success'; ?>">
                                    <?php if ($row['is_published']): ?>
                                        <i class="fas fa-eye-slash"></i> Unpublish
                                    <?php else: ?>
                                        <i class="fas fa-eye"></i> Publish
                                    <?php endif; ?>
                                </button>
                            </a>
                            
                            <button type="button" class="btn-sm btn-danger" onclick="confirmDelete(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['unit_code']); ?>')">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">No courses available.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        
        <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=1<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                    <i class="fas fa-angle-double-left"></i>
                </a>
                <a href="?page=<?php echo $page - 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                    <i class="fas fa-angle-left"></i>
                </a>
            <?php endif; ?>
            
            <?php
            $start_page = max(1, $page - 2);
            $end_page = min($total_pages, $page + 2);
            
            for ($i = $start_page; $i <= $end_page; $i++): ?>
                <?php if ($i == $page): ?>
                    <span class="active"><?php echo $i; ?></span>
                <?php else: ?>
                    <a href="?page=<?php echo $i; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endif; ?>
            <?php endfor; ?>
            
            <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page + 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                    <i class="fas fa-angle-right"></i>
                </a>
                <a href="?page=<?php echo $total_pages; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                    <i class="fas fa-angle-double-right"></i>
                </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Delete Confirmation Dialog -->
    <div id="confirmDialog" class="confirm-dialog">
        <div class="dialog-content">
            <h3><i class="fas fa-exclamation-triangle" style="color: #e74c3c;"></i> Confirm Deletion</h3>
            <p>Are you sure you want to delete <strong id="deleteItemName"></strong>?</p>
            <p>This action cannot be undone.</p>
            <div class="dialog-actions">
                <button id="cancelDelete" class="btn-warning">Cancel</button>
                <a id="confirmDeleteLink" href="#">
                    <button class="btn-danger">Delete</button>
                </a>
            </div>
        </div>
    </div>
    
    <script>
        function confirmDelete(id, name) {
            const dialog = document.getElementById('confirmDialog');
            const nameElement = document.getElementById('deleteItemName');
            const confirmLink = document.getElementById('confirmDeleteLink');
            const cancelButton = document.getElementById('cancelDelete');
            
            nameElement.textContent = name;
            
            // Add current page and search params if they exist
            let deleteUrl = '?delete=' + id;
            <?php if (isset($_GET['page'])): ?>
                deleteUrl += '&page=<?php echo $_GET['page']; ?>';
            <?php endif; ?>
            <?php if (!empty($search)): ?>
                deleteUrl += '&search=<?php echo urlencode($search); ?>';
            <?php endif; ?>
            
            confirmLink.href = deleteUrl;
            dialog.style.display = 'flex';
            
            cancelButton.onclick = function() {
                dialog.style.display = 'none';
            };
        }
    </script>
</body>
</html>

<?php $conn->close(); ?>