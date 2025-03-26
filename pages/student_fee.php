<?php 
session_start(); 
include '../includes/db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Fetch student's fee details
$query = "SELECT * FROM fees WHERE student_id = :student_id";
$stmt = $conn->prepare($query);
$stmt->bindParam(':student_id', $student_id);
$stmt->execute();
$student_fee = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch student details
$query = "SELECT * FROM students WHERE id = :student_id";
$stmt = $conn->prepare($query);
$stmt->bindParam(':student_id', $student_id);
$stmt->execute();
$student = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch school details
$query = "SELECT * FROM school_info LIMIT 1";
$stmt = $conn->prepare($query);
$stmt->execute();
$school = $stmt->fetch(PDO::FETCH_ASSOC);


$query = "SELECT * FROM semester_fees ORDER BY semester";

// Fetch semester-wise fee breakdown
$query = "SELECT * FROM semester_fees WHERE student_id = :student_id ORDER BY semester";
$stmt = $conn->prepare($query);
$stmt->bindParam(':student_id', $student_id);
$stmt->execute();
$semester_fees = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Fee Details | <?= $school['name'] ?? 'School Portal' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- Header with school info -->
    <header class="bg-blue-600 text-white p-4 shadow-md">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <?php if (isset($school['logo']) && !empty($school['logo'])) { ?>
                    <img src="<?= $school['logo'] ?>" alt="School Logo" class="h-12 w-12 rounded-full">
                <?php } else { ?>
                    <i class="fas fa-graduation-cap text-3xl"></i>
                <?php } ?>
                <div>
                    <h1 class="text-xl font-bold"><?= $school['name'] ?? 'School Portal' ?></h1>
                    <p class="text-sm opacity-80"><?= $school['motto'] ?? 'Education for Excellence' ?></p>
                </div>
            </div>
            <div class="text-sm text-right">
                <p><?= $school['address'] ?? '' ?></p>
                <p><?= $school['phone'] ?? '' ?> | <?= $school['email'] ?? '' ?></p>
            </div>
        </div>
    </header>

    <!-- Main content -->
    <main class="container mx-auto py-8 px-4">
        <div class="mb-4 flex justify-between items-center">
            <button onclick="window.history.back()" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2 px-4 rounded-lg transition-all duration-300 flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </button>
            <div class="text-sm text-gray-600">
                <p>Academic Year: <?= $student['academic_year'] ?? date('Y') ?></p>
                <p>Current Term: <?= $student['current_term'] ?? 'Term 1' ?></p>
            </div>
        </div>

        <!-- Student info card -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden transition-all duration-300 hover:shadow-xl mb-8">
            <div class="bg-blue-500 text-white p-4">
                <h2 class="text-xl font-bold">Student Information</h2>
            </div>
            <div class="p-6 flex flex-col md:flex-row gap-6">
                <div class="w-full md:w-1/4 flex justify-center">
                    <div class="h-32 w-32 rounded-full bg-gray-200 flex items-center justify-center overflow-hidden">
                        <?php if (isset($student['photo']) && !empty($student['photo'])) { ?>
                            <img src="<?= $student['photo'] ?>" alt="Student Photo" class="h-full w-full object-cover">
                        <?php } else { ?>
                            <i class="fas fa-user text-5xl text-gray-400"></i>
                        <?php } ?>
                    </div>
                </div>
                <div class="w-full md:w-3/4 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-gray-500 text-sm">Name</p>
                        <p class="font-semibold"><?= $student['name'] ?? 'Student Name' ?></p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Registration Number</p>
                        <p class="font-semibold"><?= $student['registration_number'] ?? $student_id ?></p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Class/Grade</p>
                        <p class="font-semibold"><?= $student['class'] ?? 'Not specified' ?></p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Stream</p>
                        <p class="font-semibold"><?= $student['stream'] ?? 'Not specified' ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Fee summary card -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden transition-all duration-300 hover:shadow-xl mb-8">
            <div class="bg-blue-500 text-white p-4">
                <h2 class="text-xl font-bold">Fee Summary</h2>
            </div>
            <?php if ($student_fee) { ?>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div class="bg-blue-50 p-4 rounded-lg text-center transform transition-transform duration-300 hover:scale-105">
                            <p class="text-blue-500 text-sm font-medium">Total Fees</p>
                            <p class="text-2xl font-bold">KES <?= number_format($student_fee['total_fees'], 2) ?></p>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg text-center transform transition-transform duration-300 hover:scale-105">
                            <p class="text-green-500 text-sm font-medium">Amount Paid</p>
                            <p class="text-2xl font-bold">KES <?= number_format($student_fee['amount_paid'], 2) ?></p>
                        </div>
                        <div class="<?= $student_fee['balance_due'] > 0 ? 'bg-red-50' : 'bg-green-50' ?> p-4 rounded-lg text-center transform transition-transform duration-300 hover:scale-105">
                            <p class="<?= $student_fee['balance_due'] > 0 ? 'text-red-500' : 'text-green-500' ?> text-sm font-medium">Balance Due</p>
                            <p class="text-2xl font-bold <?= $student_fee['balance_due'] > 0 ? 'text-red-600' : 'text-green-600' ?>">
                                KES <?= number_format($student_fee['balance_due'], 2) ?>
                            </p>
                        </div>
                    </div>
                    
                    <div class="mt-6">
                        <div class="flex justify-between items-center mb-2">
                            <h3 class="text-lg font-semibold">Payment Progress</h3>
                            <span class="text-sm font-medium">
                                <?= round(($student_fee['amount_paid'] / $student_fee['total_fees']) * 100) ?>% Paid
                            </span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden">
                            <div class="bg-blue-600 h-4 rounded-full transition-all duration-500" style="width: <?= ($student_fee['amount_paid'] / $student_fee['total_fees']) * 100 ?>%"></div>
                        </div>
                    </div>
                    
                    <?php if ($student_fee['balance_due'] > 0) { ?>
                        <div class="mt-6">
                            <a href="make_payment.php" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-6 rounded-lg transition-all duration-300 inline-block">
                                Make Payment
                            </a>
                        </div>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <div class="p-6">
                    <p class="text-red-500 text-center font-medium">No fee record found for this student.</p>
                </div>
            <?php } ?>
        </div>

        <!-- Semester-wise fee breakdown -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden transition-all duration-300 hover:shadow-xl">
            <div class="bg-blue-500 text-white p-4">
                <h2 class="text-xl font-bold">Semester-wise Fee Breakdown</h2>
            </div>
            <?php if ($semester_fees && count($semester_fees) > 0) { ?>
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Semester</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fee Amount</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount Paid</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Balance</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($semester_fees as $fee) { 
                                    $balance = $fee['fee_amount'] - $fee['amount_paid'];
                                    $status = $balance <= 0 ? 'Paid' : 'Pending';
                                    $statusClass = $balance <= 0 ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800';
                                    if ($balance > 0 && $fee['due_date'] < date('Y-m-d')) {
                                        $status = 'Overdue';
                                        $statusClass = 'bg-red-100 text-red-800';
                                    }
                                ?>
                                    <tr class="transition-all hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?= $fee['semester_name'] ?>
                                            <?php if (isset($fee['description'])) { ?>
                                                <p class="text-xs text-gray-500"><?= $fee['description'] ?></p>
                                            <?php } ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">KES <?= number_format($fee['fee_amount'], 2) ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap">KES <?= number_format($fee['amount_paid'], 2) ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap font-medium <?= $balance > 0 ? 'text-red-600' : 'text-green-600' ?>">
                                            KES <?= number_format($balance, 2) ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $statusClass ?>">
                                                <?= $status ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php } else { ?>
                <div class="p-6">
                    <p class="text-gray-500 text-center">No semester-wise fee breakdown available.</p>
                </div>
            <?php } ?>
        </div>

        <!-- Payment history section -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden transition-all duration-300 hover:shadow-xl mt-8">
            <div class="bg-blue-500 text-white p-4">
                <h2 class="text-xl font-bold">Recent Payment History</h2>
            </div>
            <div class="p-6">
                <?php
                // Fetch payment history
                $query = "SELECT * FROM payments WHERE student_id = :student_id ORDER BY payment_date DESC LIMIT 5";
                $stmt = $conn->prepare($query);
                $stmt->bindParam(':student_id', $student_id);
                $stmt->execute();
                $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if ($payments && count($payments) > 0) { 
                ?>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Receipt #</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Method</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($payments as $payment) { ?>
                                    <tr class="transition-all hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap font-medium"><?= $payment['receipt_number'] ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?= date('d M Y', strtotime($payment['payment_date'])) ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">KES <?= number_format($payment['amount'], 2) ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                                <?= $payment['payment_method'] ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <a href="view_receipt.php?id=<?= $payment['id'] ?>" class="text-blue-600 hover:text-blue-900 transition-colors duration-300">
                                                View Receipt
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4 text-right">
                        <a href="payment_history.php" class="text-blue-600 hover:text-blue-900 transition-colors duration-300 text-sm font-medium">
                            View Full Payment History →
                        </a>
                    </div>
                <?php } else { ?>
                    <p class="text-gray-500 text-center">No payment records found.</p>
                <?php } ?>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-6 mt-8">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0">
                    <h3 class="text-lg font-bold"><?= $school['name'] ?? 'School Portal' ?></h3>
                    <p class="text-sm text-gray-400"><?= $school['address'] ?? '' ?></p>
                </div>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
                        <i class="fab fa-facebook"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
                <div class="mt-4 md:mt-0 text-sm text-gray-400">
                    <p>© <?= date('Y') ?> All Rights Reserved</p>
                    <p>Student Portal v2.0</p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Add animation when page loads
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.card, .bg-white');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 100 * index);
            });
        });
    </script>
</body>
</html>