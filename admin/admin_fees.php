<?php
session_start();
require_once '../includes/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$success_message = '';
$error_message = '';
$edit_fee = null;

// Check if we're editing a fee
if (isset($_GET['edit_id'])) {
    $edit_id = intval($_GET['edit_id']);
    $edit_stmt = $conn->prepare("SELECT * FROM student_fees WHERE id = ?");
    $edit_stmt->execute([$edit_id]);
    $edit_fee = $edit_stmt->fetch(PDO::FETCH_ASSOC);
}

// Handle Add/Update Fee
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action == 'add_fee' || $action == 'edit_fee') {
        $student_id = trim($_POST['student_id']);
        $total_fees = floatval($_POST['total_fees']);
        $amount_paid = floatval($_POST['amount_paid']);
        $fee_type = trim($_POST['fee_type']);
        $payment_status = $_POST['payment_status'];
        $due_date = $_POST['due_date'];

        try {
            if ($action == 'edit_fee') {
                // Edit existing record
                $fee_id = intval($_POST['fee_id']);
                $balance_due = $total_fees - $amount_paid;
                
                $update_stmt = $conn->prepare("
                    UPDATE student_fees 
                    SET total_fees = ?, amount_paid = ?, balance_due = ?, payment_status = ?, due_date = ?, updated_at = NOW()
                    WHERE id = ?
                ");
                $update_stmt->execute([$total_fees, $amount_paid, $balance_due, $payment_status, $due_date, $fee_id]);
                $success_message = "Fee record updated successfully!";
                $edit_fee = null; // Clear edit mode
            } else {
                // Add new record
                // Check if student exists
                $check_stmt = $conn->prepare("SELECT full_name, email FROM students WHERE student_id = ?");
                $check_stmt->execute([$student_id]);
                $student = $check_stmt->fetch(PDO::FETCH_ASSOC);

                if (!$student) {
                    $error_message = "Student ID not found!";
                } else {
                    $balance_due = $total_fees - $amount_paid;
                    
                    // Check if fee record already exists for this student
                    $check_existing = $conn->prepare("SELECT id FROM student_fees WHERE student_id = ? AND fee_type = ?");
                    $check_existing->execute([$student_id, $fee_type]);
                    
                    if ($check_existing->rowCount() > 0) {
                        // Update existing record
                        $update_stmt = $conn->prepare("
                            UPDATE student_fees 
                            SET total_fees = ?, amount_paid = ?, balance_due = ?, payment_status = ?, due_date = ?, updated_at = NOW()
                            WHERE student_id = ? AND fee_type = ?
                        ");
                        $update_stmt->execute([$total_fees, $amount_paid, $balance_due, $payment_status, $due_date, $student_id, $fee_type]);
                        $success_message = "Fee record updated successfully!";
                    } else {
                        // Insert new record
                        $insert_stmt = $conn->prepare("
                            INSERT INTO student_fees (student_id, student_name, email, total_fees, amount_paid, balance_due, fee_type, payment_status, due_date, created_at)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
                        ");
                        $insert_stmt->execute([$student_id, $student['full_name'], $student['email'], $total_fees, $amount_paid, $balance_due, $fee_type, $payment_status, $due_date]);
                        $success_message = "Fee record added successfully!";
                    }
                }
            }
        } catch (Exception $e) {
            $error_message = "Error: " . $e->getMessage();
        }
    }
    
    // Handle Delete Fee
    elseif ($action == 'delete_fee') {
        $fee_id = intval($_POST['fee_id']);
        try {
            $delete_stmt = $conn->prepare("DELETE FROM student_fees WHERE id = ?");
            $delete_stmt->execute([$fee_id]);
            $success_message = "Fee record deleted successfully!";
        } catch (Exception $e) {
            $error_message = "Error deleting record: " . $e->getMessage();
        }
    }
}

// Fetch all fee records
$fees_stmt = $conn->prepare("
    SELECT * FROM student_fees 
    ORDER BY created_at DESC
");
$fees_stmt->execute();
$fees = $fees_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all students for dropdown
$students_stmt = $conn->prepare("SELECT student_id, full_name FROM students ORDER BY full_name");
$students_stmt->execute();
$students = $students_stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate statistics
$total_fees_sum = 0;
$total_paid_sum = 0;
$total_balance_sum = 0;

foreach ($fees as $fee) {
    $total_fees_sum += $fee['total_fees'];
    $total_paid_sum += $fee['amount_paid'];
    $total_balance_sum += $fee['balance_due'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fee Management - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .stat-card {
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .table-row-hover:hover {
            background-color: #f0f9ff;
        }
    </style>
</head>
<body class="bg-gray-50">
    <?php include 'navbar.php'; ?>
    
    <div class="flex min-h-screen">
        <?php include 'admin-sidebar.php'; ?>
        
        <main class="flex-1 p-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-gray-800 mb-2">
                    <i class="fas fa-money-bill-wave text-green-600 mr-3"></i>Fee Management
                </h1>
                <p class="text-gray-600">Manage student fees and payment records</p>
            </div>

            <!-- Success/Error Messages -->
            <?php if (!empty($success_message)): ?>
                <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 fade-in">
                    <i class="fas fa-check-circle mr-2"></i><?= htmlspecialchars($success_message) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($error_message)): ?>
                <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 fade-in">
                    <i class="fas fa-exclamation-circle mr-2"></i><?= htmlspecialchars($error_message) ?>
                </div>
            <?php endif; ?>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="stat-card bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-semibold">Total Students</p>
                            <p class="text-3xl font-bold text-blue-600"><?= count($fees) ?></p>
                        </div>
                        <i class="fas fa-users text-blue-500 text-4xl opacity-20"></i>
                    </div>
                </div>

                <div class="stat-card bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-semibold">Total Fees</p>
                            <p class="text-3xl font-bold text-green-600">KES <?= number_format($total_fees_sum, 2) ?></p>
                        </div>
                        <i class="fas fa-file-invoice-dollar text-green-500 text-4xl opacity-20"></i>
                    </div>
                </div>

                <div class="stat-card bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-semibold">Total Paid</p>
                            <p class="text-3xl font-bold text-purple-600">KES <?= number_format($total_paid_sum, 2) ?></p>
                        </div>
                        <i class="fas fa-check-circle text-purple-500 text-4xl opacity-20"></i>
                    </div>
                </div>

                <div class="stat-card bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-semibold">Total Balance</p>
                            <p class="text-3xl font-bold text-red-600">KES <?= number_format($total_balance_sum, 2) ?></p>
                        </div>
                        <i class="fas fa-exclamation-triangle text-red-500 text-4xl opacity-20"></i>
                    </div>
                </div>
            </div>

            <!-- Add/Edit Fee Form -->
            <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">
                        <i class="fas <?= $edit_fee ? 'fa-edit' : 'fa-plus-circle' ?> text-green-600 mr-2"></i><?= $edit_fee ? 'Edit Student Fee' : 'Add New Student Fee' ?>
                    </h2>
                    <?php if ($edit_fee): ?>
                        <a href="admin_fees.php" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded transition">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                    <?php endif; ?>
                </div>

                <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <input type="hidden" name="action" value="<?= $edit_fee ? 'edit_fee' : 'add_fee' ?>">
                    <?php if ($edit_fee): ?>
                        <input type="hidden" name="fee_id" value="<?= $edit_fee['id'] ?>">
                    <?php endif; ?>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-id-card mr-2 text-blue-500"></i>Student ID
                        </label>
                        <select name="student_id" required <?= $edit_fee ? 'disabled' : '' ?> class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-green-500 transition">
                            <option value="">-- Select Student --</option>
                            <?php foreach ($students as $student): ?>
                                <option value="<?= htmlspecialchars($student['student_id']) ?>" <?= $edit_fee && $edit_fee['student_id'] == $student['student_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($student['full_name']) ?> (<?= htmlspecialchars($student['student_id']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-tag mr-2 text-blue-500"></i>Fee Type
                        </label>
                        <select name="fee_type" required <?= $edit_fee ? 'disabled' : '' ?> class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-green-500 transition">
                            <option value="">-- Select Fee Type --</option>
                            <option value="Tuition" <?= $edit_fee && $edit_fee['fee_type'] == 'Tuition' ? 'selected' : '' ?>>Tuition</option>
                            <option value="Registration" <?= $edit_fee && $edit_fee['fee_type'] == 'Registration' ? 'selected' : '' ?>>Registration</option>
                            <option value="Library" <?= $edit_fee && $edit_fee['fee_type'] == 'Library' ? 'selected' : '' ?>>Library</option>
                            <option value="Laboratory" <?= $edit_fee && $edit_fee['fee_type'] == 'Laboratory' ? 'selected' : '' ?>>Laboratory</option>
                            <option value="Accommodation" <?= $edit_fee && $edit_fee['fee_type'] == 'Accommodation' ? 'selected' : '' ?>>Accommodation</option>
                            <option value="Other" <?= $edit_fee && $edit_fee['fee_type'] == 'Other' ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-money-bill mr-2 text-green-500"></i>Total Fees (KES)
                        </label>
                        <input type="number" name="total_fees" step="0.01" min="0" required placeholder="Enter total fees" value="<?= $edit_fee ? $edit_fee['total_fees'] : '' ?>" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-green-500 transition">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-check-circle mr-2 text-purple-500"></i>Amount Paid (KES)
                        </label>
                        <input type="number" name="amount_paid" step="0.01" min="0" required placeholder="Enter amount paid" value="<?= $edit_fee ? $edit_fee['amount_paid'] : '' ?>" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-green-500 transition">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-calendar mr-2 text-orange-500"></i>Due Date
                        </label>
                        <input type="date" name="due_date" required value="<?= $edit_fee ? $edit_fee['due_date'] : '' ?>" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-green-500 transition">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-info-circle mr-2 text-blue-500"></i>Payment Status
                        </label>
                        <select name="payment_status" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-green-500 transition">
                            <option value="Pending" <?= $edit_fee && $edit_fee['payment_status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="Partial" <?= $edit_fee && $edit_fee['payment_status'] == 'Partial' ? 'selected' : '' ?>>Partial</option>
                            <option value="Paid" <?= $edit_fee && $edit_fee['payment_status'] == 'Paid' ? 'selected' : '' ?>>Paid</option>
                            <option value="Overdue" <?= $edit_fee && $edit_fee['payment_status'] == 'Overdue' ? 'selected' : '' ?>>Overdue</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <button type="submit" class="w-full bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-bold py-3 px-6 rounded-lg transition transform hover:scale-105 shadow-lg">
                            <i class="fas fa-save mr-2"></i><?= $edit_fee ? 'Update Fee Record' : 'Save Fee Record' ?>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Fee Records Table -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="p-6 bg-gradient-to-r from-green-600 to-green-700">
                    <h2 class="text-2xl font-bold text-white">
                        <i class="fas fa-list mr-2"></i>Fee Records
                    </h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-100 border-b-2 border-gray-300">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Student Name</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Student ID</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Fee Type</th>
                                <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700">Total Fees</th>
                                <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700">Amount Paid</th>
                                <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700">Balance</th>
                                <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Status</th>
                                <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Due Date</th>
                                <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($fees) > 0): ?>
                                <?php foreach ($fees as $fee): ?>
                                    <tr class="table-row-hover border-b border-gray-200">
                                        <td class="px-6 py-4 text-sm text-gray-800"><?= htmlspecialchars($fee['student_name']) ?></td>
                                        <td class="px-6 py-4 text-sm text-gray-800 font-semibold"><?= htmlspecialchars($fee['student_id']) ?></td>
                                        <td class="px-6 py-4 text-sm">
                                            <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">
                                                <?= htmlspecialchars($fee['fee_type']) ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-right text-gray-800">KES <?= number_format($fee['total_fees'], 2) ?></td>
                                        <td class="px-6 py-4 text-sm text-right text-green-600 font-semibold">KES <?= number_format($fee['amount_paid'], 2) ?></td>
                                        <td class="px-6 py-4 text-sm text-right text-red-600 font-semibold">KES <?= number_format($fee['balance_due'], 2) ?></td>
                                        <td class="px-6 py-4 text-center">
                                            <?php
                                            $status_class = '';
                                            $status_icon = '';
                                            switch ($fee['payment_status']) {
                                                case 'Paid':
                                                    $status_class = 'bg-green-100 text-green-800';
                                                    $status_icon = 'fa-check-circle';
                                                    break;
                                                case 'Partial':
                                                    $status_class = 'bg-yellow-100 text-yellow-800';
                                                    $status_icon = 'fa-hourglass-half';
                                                    break;
                                                case 'Pending':
                                                    $status_class = 'bg-blue-100 text-blue-800';
                                                    $status_icon = 'fa-clock';
                                                    break;
                                                case 'Overdue':
                                                    $status_class = 'bg-red-100 text-red-800';
                                                    $status_icon = 'fa-exclamation-circle';
                                                    break;
                                            }
                                            ?>
                                            <span class="px-3 py-1 <?= $status_class ?> rounded-full text-xs font-semibold">
                                                <i class="fas <?= $status_icon ?> mr-1"></i><?= htmlspecialchars($fee['payment_status']) ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-center text-gray-800">
                                            <?= date('M d, Y', strtotime($fee['due_date'])) ?>
                                        </td>
                                        <td class="px-6 py-4 text-center space-x-3 flex justify-center">
                                            <a href="admin_fees.php?edit_id=<?= $fee['id'] ?>" class="text-blue-600 hover:text-blue-800 transition font-semibold" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this record?');">
                                                <input type="hidden" name="action" value="delete_fee">
                                                <input type="hidden" name="fee_id" value="<?= $fee['id'] ?>">
                                                <button type="submit" class="text-red-600 hover:text-red-800 transition font-semibold" title="Delete">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="px-6 py-8 text-center text-gray-500">
                                        <i class="fas fa-inbox text-4xl mb-4 opacity-50"></i>
                                        <p>No fee records found. Add one to get started!</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>
