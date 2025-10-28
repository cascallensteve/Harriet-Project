<?php
session_start();
require '../includes/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$error = '';
$success = '';

// Handle deletion
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $unit_id = $_GET['id'];
    $delete_query = "DELETE FROM on_offer_units WHERE unit_id = ?";
    $stmt = $conn->prepare($delete_query);
    if ($stmt->execute([$unit_id])) {
        $success = "Unit deleted successfully!";
    } else {
        $error = "Error deleting unit.";
    }
}

// Handle adding a new unit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['edit_unit'])) {
    $unit_code     = trim($_POST['unit_code']);
    $unit_name     = trim($_POST['unit_name']);
    $lecturer_name = trim($_POST['lecturer_name']);
    $semester      = trim($_POST['semester']);
    $is_published  = isset($_POST['is_published']) ? 1 : 0;

    if (empty($unit_code) || empty($unit_name) || empty($lecturer_name) || empty($semester)) {
        $error = "All fields are required.";
    } else {
        $checkQuery = "SELECT COUNT(*) AS count FROM on_offer_units WHERE unit_code = ?";
        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->execute([$unit_code]);
        $exists = $checkStmt->fetch(PDO::FETCH_ASSOC);
        if ($exists['count'] > 0) {
            $error = "Unit code already exists. Please use a unique code.";
        } else {
            $sql = "INSERT INTO on_offer_units (unit_code, unit_name, lecturer_name, semester, is_published) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            if ($stmt->execute([$unit_code, $unit_name, $lecturer_name, $semester, $is_published])) {
                $success = "Unit added successfully!";
            } else {
                $error = "Error adding unit.";
            }
        }
    }
}

// Fetch all units
$query = "SELECT unit_id, unit_code, unit_name, lecturer_name, semester, is_published FROM on_offer_units ORDER BY unit_id DESC";
$stmt = $conn->query($query);
$units = $stmt->fetchAll(PDO::FETCH_ASSOC);
$totalUnits = count($units);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Units - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .modal-hidden { display: none; }
        .modal-visible { display: flex; }
    </style>
</head>
<body class="bg-gray-50">

<?php include 'navbar.php'; ?>

<div class="flex min-h-screen">
    <!-- Sidebar -->
    <?php include 'admin-sidebar.php'; ?>

    <!-- Main Content -->
    <main class="flex-1">
    <!-- Header -->
    <div class="bg-gradient-to-r from-green-600 to-green-700 text-white p-6">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-3xl font-bold">Manage Units</h1>
            <p class="text-green-100 mt-1">Add, edit, and manage course units</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto p-6">
        <!-- Analytics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Total Units</p>
                        <p class="text-3xl font-bold text-green-600 mt-2"><?php echo $totalUnits; ?></p>
                    </div>
                    <i class="fas fa-book text-4xl text-green-200"></i>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Published Units</p>
                        <p class="text-3xl font-bold text-blue-600 mt-2"><?php echo count(array_filter($units, fn($u) => $u['is_published'])); ?></p>
                    </div>
                    <i class="fas fa-check-circle text-4xl text-blue-200"></i>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Draft Units</p>
                        <p class="text-3xl font-bold text-purple-600 mt-2"><?php echo count(array_filter($units, fn($u) => !$u['is_published'])); ?></p>
                    </div>
                    <i class="fas fa-file-alt text-4xl text-purple-200"></i>
                </div>
            </div>
        </div>

        <!-- Messages -->
        <?php if (!empty($error)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 flex items-center gap-2">
                <i class="fas fa-exclamation-circle"></i><?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 flex items-center gap-2">
                <i class="fas fa-check-circle"></i><?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <!-- Add Unit Button -->
        <div class="mb-8">
            <button onclick="openModal()" class="bg-gradient-to-r from-green-600 to-green-700 text-white px-6 py-3 rounded-lg font-semibold hover:shadow-lg transition flex items-center gap-2">
                <i class="fas fa-plus"></i> Add New Unit
            </button>
        </div>

        <!-- Units Table -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-2xl font-bold text-gray-800">All Units</h2>
                <p class="text-gray-600 text-sm mt-1">Total: <?php echo $totalUnits; ?> units</p>
            </div>

            <?php if ($totalUnits > 0): ?>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Unit Code</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Unit Name</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Lecturer</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Semester</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Status</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($units as $unit): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900"><?php echo htmlspecialchars($unit['unit_code']); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-900"><?php echo htmlspecialchars($unit['unit_name']); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-600"><?php echo htmlspecialchars($unit['lecturer_name']); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-600"><?php echo htmlspecialchars($unit['semester']); ?></td>
                            <td class="px-6 py-4 text-sm">
                                <?php if ($unit['is_published']): ?>
                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold">Published</span>
                                <?php else: ?>
                                    <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-semibold">Draft</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <button onclick="deleteUnit(<?php echo $unit['unit_id']; ?>)" class="text-red-600 hover:text-red-900 font-semibold flex items-center gap-1">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="p-6 text-center">
                <i class="fas fa-inbox text-4xl text-gray-300 mb-3"></i>
                <p class="text-gray-500 text-lg">No units added yet. Click "Add New Unit" to get started.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Add Unit Modal -->
<div id="addUnitModal" class="modal-hidden fixed inset-0 bg-black bg-opacity-50 z-50 items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full max-h-96 overflow-y-auto">
        <div class="sticky top-0 bg-gradient-to-r from-green-600 to-green-700 text-white p-6 flex items-center justify-between">
            <h3 class="text-xl font-bold">Add New Unit</h3>
            <button onclick="closeModal()" class="text-white hover:text-gray-200 text-2xl">&times;</button>
        </div>

        <div class="p-6">
            <form method="POST" action="" class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Unit Code</label>
                    <input type="text" name="unit_code" placeholder="e.g., CS101" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Unit Name</label>
                    <input type="text" name="unit_name" placeholder="e.g., Introduction to Programming" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Lecturer Name</label>
                    <input type="text" name="lecturer_name" placeholder="e.g., Dr. John Smith" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Semester</label>
                    <select name="semester" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
                        <option value="">Select Semester</option>
                        <option value="Semester 1">Semester 1</option>
                        <option value="Semester 2">Semester 2</option>
                        <option value="Semester 3">Semester 3</option>
                        <option value="Semester 4">Semester 4</option>
                        <option value="Semester 5">Semester 5</option>
                        <option value="Semester 6">Semester 6</option>
                    </select>
                </div>

                <div class="flex items-center gap-3">
                    <input type="checkbox" id="is_published" name="is_published" value="1" class="w-4 h-4 text-green-600">
                    <label for="is_published" class="text-sm font-medium text-gray-700">Publish to E-Learning Portal</label>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-green-600 to-green-700 text-white py-2 rounded-lg font-semibold hover:shadow-lg transition mt-6">
                    <i class="fas fa-plus mr-2"></i>Add Unit
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function openModal() {
        document.getElementById('addUnitModal').classList.remove('modal-hidden');
        document.getElementById('addUnitModal').classList.add('modal-visible');
    }

    function closeModal() {
        document.getElementById('addUnitModal').classList.add('modal-hidden');
        document.getElementById('addUnitModal').classList.remove('modal-visible');
    }

    function deleteUnit(unitId) {
        if (confirm("Are you sure you want to delete this unit?")) {
            window.location.href = `?action=delete&id=${unitId}`;
        }
    }

    // Close modal when clicking outside
    document.getElementById('addUnitModal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });
</script>
    </main>
</div>

</body>
</html>
