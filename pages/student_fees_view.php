<?php 
session_start(); 
include '../includes/db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Fetch student details
$query = "SELECT * FROM students WHERE student_id = ?";
$stmt = $conn->prepare($query);
$stmt->execute([$student_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch all fee records for this student from the new student_fees table
$query = "SELECT * FROM student_fees WHERE student_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
$stmt->execute([$student_id]);
$student_fees = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate totals
$total_fees_amount = 0;
$total_paid_amount = 0;
$total_balance = 0;

foreach ($student_fees as $fee) {
    $total_fees_amount += $fee['total_fees'];
    $total_paid_amount += $fee['amount_paid'];
    $total_balance += $fee['balance_due'];
}

// Fetch payment history
$query = "SELECT * FROM fee_payments WHERE student_id = ? ORDER BY payment_date DESC LIMIT 10";
$stmt = $conn->prepare($query);
$stmt->execute([$student_id]);
$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Fees | Mawego TTC Student Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
        }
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
        .status-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 600;
        }
        .status-paid {
            background-color: #dcfce7;
            color: #166534;
        }
        .status-partial {
            background-color: #fef3c7;
            color: #92400e;
        }
        .status-pending {
            background-color: #dbeafe;
            color: #1e40af;
        }
        .status-overdue {
            background-color: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-slate-100">
    <!-- Navigation -->
    <nav class="bg-gradient-to-r from-blue-600 to-blue-800 text-white shadow-lg">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <i class="fas fa-graduation-cap text-2xl"></i>
                <h1 class="text-2xl font-bold">Mawego TTC</h1>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-sm">Welcome, <?= htmlspecialchars($student['full_name'] ?? 'Student') ?></span>
                <a href="students_dashboard.php" class="hover:bg-blue-700 px-4 py-2 rounded transition">
                    <i class="fas fa-home mr-2"></i>Dashboard
                </a>
                <a href="logout.php" class="hover:bg-red-600 px-4 py-2 rounded transition">
                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8 fade-in">
            <h2 class="text-4xl font-bold text-gray-800 mb-2">
                <i class="fas fa-money-bill-wave text-blue-600 mr-3"></i>My Fee Records
            </h2>
            <p class="text-gray-600">View and manage your fee payments</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="stat-card bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Total Fees</p>
                        <p class="text-3xl font-bold text-blue-600">KES <?= number_format($total_fees_amount, 2) ?></p>
                    </div>
                    <i class="fas fa-file-invoice-dollar text-blue-500 text-4xl opacity-20"></i>
                </div>
            </div>

            <div class="stat-card bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Amount Paid</p>
                        <p class="text-3xl font-bold text-green-600">KES <?= number_format($total_paid_amount, 2) ?></p>
                    </div>
                    <i class="fas fa-check-circle text-green-500 text-4xl opacity-20"></i>
                </div>
            </div>

            <div class="stat-card bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Balance Due</p>
                        <p class="text-3xl font-bold text-red-600">KES <?= number_format($total_balance, 2) ?></p>
                    </div>
                    <i class="fas fa-exclamation-triangle text-red-500 text-4xl opacity-20"></i>
                </div>
            </div>

            <div class="stat-card bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Fee Records</p>
                        <p class="text-3xl font-bold text-purple-600"><?= count($student_fees) ?></p>
                    </div>
                    <i class="fas fa-list text-purple-500 text-4xl opacity-20"></i>
                </div>
            </div>
        </div>

        <!-- Fee Records Table -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden fade-in">
            <div class="p-6 bg-gradient-to-r from-blue-600 to-blue-700">
                <h3 class="text-2xl font-bold text-white">
                    <i class="fas fa-list mr-2"></i>Fee Breakdown
                </h3>
            </div>

            <?php if (count($student_fees) > 0): ?>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-100 border-b-2 border-gray-300">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Fee Type</th>
                                <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700">Total Fees</th>
                                <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700">Amount Paid</th>
                                <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700">Balance</th>
                                <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Status</th>
                                <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Due Date</th>
                                <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Progress</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($student_fees as $fee): ?>
                                <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 text-sm font-semibold text-gray-800">
                                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">
                                            <?= htmlspecialchars($fee['fee_type']) ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-right text-gray-800">
                                        KES <?= number_format($fee['total_fees'], 2) ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-right text-green-600 font-semibold">
                                        KES <?= number_format($fee['amount_paid'], 2) ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-right text-red-600 font-semibold">
                                        KES <?= number_format($fee['balance_due'], 2) ?>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <?php
                                        $status_class = '';
                                        $status_icon = '';
                                        switch ($fee['payment_status']) {
                                            case 'Paid':
                                                $status_class = 'status-paid';
                                                $status_icon = 'fa-check-circle';
                                                break;
                                            case 'Partial':
                                                $status_class = 'status-partial';
                                                $status_icon = 'fa-hourglass-half';
                                                break;
                                            case 'Pending':
                                                $status_class = 'status-pending';
                                                $status_icon = 'fa-clock';
                                                break;
                                            case 'Overdue':
                                                $status_class = 'status-overdue';
                                                $status_icon = 'fa-exclamation-circle';
                                                break;
                                        }
                                        ?>
                                        <span class="status-badge <?= $status_class ?>">
                                            <i class="fas <?= $status_icon ?> mr-1"></i><?= htmlspecialchars($fee['payment_status']) ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center text-sm text-gray-800">
                                        <?= date('M d, Y', strtotime($fee['due_date'])) ?>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="w-full bg-gray-200 rounded-full h-2 overflow-hidden">
                                            <div class="bg-blue-600 h-2 rounded-full transition-all" style="width: <?= ($fee['amount_paid'] / $fee['total_fees']) * 100 ?>%"></div>
                                        </div>
                                        <span class="text-xs text-gray-600 mt-1">
                                            <?= round(($fee['amount_paid'] / $fee['total_fees']) * 100) ?>%
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="p-8 text-center">
                    <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500 text-lg">No fee records found. Contact the admin if you believe this is an error.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Payment History -->
        <?php if (count($payments) > 0): ?>
            <div class="bg-white rounded-lg shadow-lg overflow-hidden mt-8 fade-in">
                <div class="p-6 bg-gradient-to-r from-green-600 to-green-700">
                    <h3 class="text-2xl font-bold text-white">
                        <i class="fas fa-history mr-2"></i>Payment History
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-100 border-b-2 border-gray-300">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Payment Date</th>
                                <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700">Amount</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Method</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Transaction ID</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Receipt #</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($payments as $payment): ?>
                                <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 text-sm text-gray-800">
                                        <?= date('M d, Y', strtotime($payment['payment_date'])) ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-right font-semibold text-green-600">
                                        KES <?= number_format($payment['payment_amount'], 2) ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <span class="px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-xs font-semibold">
                                            <?= htmlspecialchars($payment['payment_method'] ?? 'N/A') ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-800">
                                        <?= htmlspecialchars($payment['transaction_id'] ?? '-') ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-800">
                                        <?= htmlspecialchars($payment['receipt_number'] ?? '-') ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- Info Box -->
        <div class="mt-8 p-6 bg-blue-50 border-l-4 border-blue-500 rounded-lg fade-in">
            <h4 class="text-lg font-semibold text-blue-900 mb-2">
                <i class="fas fa-info-circle mr-2"></i>Important Information
            </h4>
            <ul class="text-blue-800 space-y-2 text-sm">
                <li>✓ Keep track of your payment due dates to avoid penalties</li>
                <li>✓ All payments should be made before the due date</li>
                <li>✓ Contact the admin office if you have any questions about your fees</li>
                <li>✓ Payment receipts are available upon request</li>
            </ul>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-6 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; 2025 Mawego TTC. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>
