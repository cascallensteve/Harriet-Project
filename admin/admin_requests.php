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

// Handle status update
if (isset($_POST['update_status'])) {
    $request_id = $_POST['request_id'];
    $status = $_POST['status'];
    $admin_notes = trim($_POST['admin_notes']);

    $update_query = "UPDATE requests SET status = ?, admin_notes = ?, updated_at = NOW() WHERE request_id = ?";
    $stmt = $conn->prepare($update_query);
    
    if ($stmt->execute([$status, $admin_notes, $request_id])) {
        $message = "Request status updated successfully!";
        $message_type = "success";
    } else {
        $message = "Error updating request.";
        $message_type = "error";
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $request_id = $_GET['delete'];
    $delete_query = "DELETE FROM requests WHERE request_id = ?";
    $stmt = $conn->prepare($delete_query);
    
    if ($stmt->execute([$request_id])) {
        $message = "Request deleted successfully!";
        $message_type = "success";
    } else {
        $message = "Error deleting request.";
        $message_type = "error";
    }
}

// Fetch all requests with filters
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';
$filter_type = isset($_GET['type']) ? $_GET['type'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$query = "SELECT * FROM requests WHERE 1=1";
$params = [];

if (!empty($filter_status)) {
    $query .= " AND status = ?";
    $params[] = $filter_status;
}

if (!empty($filter_type)) {
    $query .= " AND request_type = ?";
    $params[] = $filter_type;
}

if (!empty($search)) {
    $query .= " AND (full_name LIKE ? OR student_id LIKE ? OR email LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

$query .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($query);
$stmt->execute($params);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get unique request types for filter
$types_query = "SELECT DISTINCT request_type FROM requests ORDER BY request_type";
$types_stmt = $conn->query($types_query);
$request_types = $types_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Requests Management - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100">
    <?php include 'navbar.php'; ?>
    
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <?php include 'admin-sidebar.php'; ?>
        
        <!-- Main Content -->
        <main class="flex-1 p-6">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg p-6 mb-6 shadow-lg">
                <h1 class="text-3xl font-bold flex items-center">
                    <i class="fas fa-envelope-open-text mr-3"></i> Student Requests Management
                </h1>
                <p class="text-blue-100 mt-2">View and manage all student requests</p>
            </div>

            <!-- Message Alert -->
            <?php if (!empty($message)): ?>
                <div class="mb-6 p-4 rounded-lg <?php echo $message_type === 'success' ? 'bg-green-100 text-green-700 border border-green-400' : 'bg-red-100 text-red-700 border border-red-400'; ?>">
                    <i class="fas <?php echo $message_type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?> mr-2"></i>
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-blue-600">
                    <p class="text-gray-600 text-sm font-semibold">Total Requests</p>
                    <p class="text-3xl font-bold text-blue-600 mt-2"><?php echo count($requests); ?></p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-yellow-600">
                    <p class="text-gray-600 text-sm font-semibold">Pending</p>
                    <p class="text-3xl font-bold text-yellow-600 mt-2">
                        <?php echo count(array_filter($requests, fn($r) => $r['status'] === 'Pending')); ?>
                    </p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-green-600">
                    <p class="text-gray-600 text-sm font-semibold">Resolved</p>
                    <p class="text-3xl font-bold text-green-600 mt-2">
                        <?php echo count(array_filter($requests, fn($r) => $r['status'] === 'Resolved')); ?>
                    </p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-purple-600">
                    <p class="text-gray-600 text-sm font-semibold">In Progress</p>
                    <p class="text-3xl font-bold text-purple-600 mt-2">
                        <?php echo count(array_filter($requests, fn($r) => $r['status'] === 'In Progress')); ?>
                    </p>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <form method="GET" action="" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Search -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Search</label>
                        <input type="text" name="search" placeholder="Name, ID, or Email" value="<?php echo htmlspecialchars($search); ?>"
                               class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Status Filter -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                        <select name="status" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">All Statuses</option>
                            <option value="Pending" <?php echo $filter_status === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="In Progress" <?php echo $filter_status === 'In Progress' ? 'selected' : ''; ?>>In Progress</option>
                            <option value="Resolved" <?php echo $filter_status === 'Resolved' ? 'selected' : ''; ?>>Resolved</option>
                        </select>
                    </div>

                    <!-- Request Type Filter -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Request Type</label>
                        <select name="type" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">All Types</option>
                            <?php foreach ($request_types as $type): ?>
                                <option value="<?php echo htmlspecialchars($type['request_type']); ?>" 
                                    <?php echo $filter_type === $type['request_type'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($type['request_type']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Filter Button -->
                    <div class="flex items-end gap-2">
                        <button type="submit" class="flex-1 bg-blue-600 text-white font-semibold py-2 px-4 rounded-lg hover:bg-blue-700 transition">
                            <i class="fas fa-filter mr-2"></i> Filter
                        </button>
                        <a href="admin_requests.php" class="bg-gray-400 text-white font-semibold py-2 px-4 rounded-lg hover:bg-gray-500 transition">
                            <i class="fas fa-redo mr-2"></i> Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Requests Table -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gradient-to-r from-blue-600 to-blue-700 text-white">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold">ID</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold">Student</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold">Email</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold">Request Type</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold">Status</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold">Date</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php if (empty($requests)): ?>
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                        <i class="fas fa-inbox text-4xl mb-3 block"></i>
                                        No requests found
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($requests as $request): ?>
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 text-sm font-semibold text-gray-800">#<?php echo $request['request_id']; ?></td>
                                        <td class="px-6 py-4 text-sm">
                                            <div class="font-semibold text-gray-800"><?php echo htmlspecialchars($request['full_name']); ?></div>
                                            <div class="text-xs text-gray-500"><?php echo htmlspecialchars($request['student_id']); ?></div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-700"><?php echo htmlspecialchars($request['email']); ?></td>
                                        <td class="px-6 py-4 text-sm">
                                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-semibold">
                                                <?php echo htmlspecialchars($request['request_type']); ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm">
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                                <?php 
                                                    if ($request['status'] === 'Pending') echo 'bg-yellow-100 text-yellow-800';
                                                    elseif ($request['status'] === 'In Progress') echo 'bg-purple-100 text-purple-800';
                                                    elseif ($request['status'] === 'Resolved') echo 'bg-green-100 text-green-800';
                                                ?>">
                                                <?php echo htmlspecialchars($request['status']); ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            <?php echo date('M d, Y', strtotime($request['created_at'])); ?>
                                        </td>
                                        <td class="px-6 py-4 text-sm">
                                            <button onclick="openModal(<?php echo $request['request_id']; ?>)" 
                                                    class="text-blue-600 hover:text-blue-800 font-semibold mr-3">
                                                <i class="fas fa-eye mr-1"></i> View
                                            </button>
                                            <a href="?delete=<?php echo $request['request_id']; ?>" 
                                               class="text-red-600 hover:text-red-800 font-semibold"
                                               onclick="return confirm('Are you sure you want to delete this request?');">
                                                <i class="fas fa-trash mr-1"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal for Request Details -->
    <div id="requestModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-2xl max-w-2xl w-full max-h-96 overflow-y-auto">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white p-6 flex items-center justify-between sticky top-0">
                <h3 class="text-2xl font-bold">Request Details</h3>
                <button onclick="closeModal()" class="text-white hover:text-gray-200 text-2xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div id="modalContent" class="p-6">
                <!-- Content will be loaded here -->
            </div>

            <div class="bg-gray-100 px-6 py-4 flex gap-3 sticky bottom-0">
                <button onclick="closeModal()" class="flex-1 bg-gray-400 text-white font-semibold py-2 px-4 rounded-lg hover:bg-gray-500 transition">
                    Close
                </button>
            </div>
        </div>
    </div>

    <script>
        function openModal(requestId) {
            fetch('get_request_details.php?id=' + requestId)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalContent').innerHTML = html;
                    document.getElementById('requestModal').classList.remove('hidden');
                });
        }

        function closeModal() {
            document.getElementById('requestModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('requestModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
</body>
</html>
