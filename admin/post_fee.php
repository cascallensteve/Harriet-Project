
<?php 
session_start(); 
include '../includes/db.php';

// Fetch payment records for display
function getPaymentRecords($conn, $student_id = null) {
    $sql = "SELECT f.*, s.full_name, s.course FROM fees f
            JOIN students s ON f.student_id = s.student_id";
    
    if ($student_id) {
        $sql .= " WHERE f.student_id = :student_id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':student_id', $student_id);
    } else {
        $sql .= " ORDER BY f.payment_date DESC LIMIT 10";
        $stmt = $conn->prepare($sql);
    }
    
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = trim($_POST['student_id']);
    $total_fees = filter_var($_POST['total_fees'], FILTER_VALIDATE_FLOAT);
    $amount_paid = filter_var($_POST['amount_paid'], FILTER_VALIDATE_FLOAT);
    
    // Get current date for payment date
    $payment_date = date('Y-m-d');
    
    if (!$total_fees || !$amount_paid) {
        echo "<div class='alert alert-warning'>Invalid fee amounts entered.</div>";
        exit();
    }
    
    // Check if student exists and fetch details
    $checkStudent = $conn->prepare("SELECT * FROM students WHERE student_id = :student_id");
    $checkStudent->bindParam(':student_id', $student_id);
    $checkStudent->execute();
    
    if ($checkStudent->rowCount() > 0) {
        $student = $checkStudent->fetch(PDO::FETCH_ASSOC);
        $full_name = $student['full_name'];
        $course = $student['course'];
        $admission_date = new DateTime($student['admission_date']);
        $current_date = new DateTime();
        $school_duration = $admission_date->diff($current_date)->format('%y years, %m months');
        
        // Insert or update fee details
        $balance_due = $total_fees - $amount_paid;
        
        $query = "INSERT INTO fees (student_id, total_fees, amount_paid, balance_due, semester_intake, payment_date)
                 VALUES (:student_id, :total_fees, :amount_paid, :balance_due, :semester_intake, :payment_date)
                 ON DUPLICATE KEY UPDATE
                 total_fees = :total_fees, amount_paid = amount_paid + :amount_paid, 
                 balance_due = balance_due - :amount_paid, payment_date = :payment_date";
        
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':student_id', $student_id);
        $stmt->bindParam(':total_fees', $total_fees);
        $stmt->bindParam(':amount_paid', $amount_paid);
        $stmt->bindParam(':balance_due', $balance_due);
        $stmt->bindParam(':semester_intake', $_POST['semester_intake']);
        $stmt->bindParam(':payment_date', $payment_date);
        
        if ($stmt->execute()) {
            $_SESSION['student_id'] = $student_id;
            echo "<script>
                    alert('Fee details successfully posted!');
                    window.location.href = '../pages/student_fee.php';
                  </script>";
        } else {
            $errorInfo = $stmt->errorInfo();
            echo "<div class='alert alert-danger'>Failed to post fee details: {$errorInfo[2]}</div>";
        }
    } else {
        echo "<div class='alert alert-warning'>Student ID not found.</div>";
    }
}

// Get student payments if a specific student ID is in session
$studentPayments = [];
if (isset($_SESSION['student_id'])) {
    $studentPayments = getPaymentRecords($conn, $_SESSION['student_id']);
}

// Get recent payments for display
$recentPayments = getPaymentRecords($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Post Fee Details</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        .payment-table {
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        .payment-table th {
            background-color: #0d6efd;
            color: white;
        }
        .payment-card {
            border-left: 4px solid #198754;
        }
    </style>
</head>
<body>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-5">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h3 class="mb-0">Post Fee Details</h3>
                </div>
                <div class="card-body">
                    <form method="POST" class="p-2">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Student ID</label>
                            <input type="text" name="student_id" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Semester Intake</label>
                            <input type="text" name="semester_intake" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Total Fees (KES)</label>
                            <input type="number" name="total_fees" class="form-control" step="0.01" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Amount Paid (KES)</label>
                            <input type="number" name="amount_paid" class="form-control" step="0.01" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Payment Date</label>
                            <input type="date" name="payment_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" readonly>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100">Post Fee Details</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">Payment Records</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive payment-table">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Student ID</th>
                                    <th>Name</th>
                                    <th>Course</th>
                                    <th>Semester</th>
                                    <th>Amount Paid</th>
                                    <th>Balance</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($recentPayments)): ?>
                                <tr>
                                    <td colspan="7" class="text-center">No payment records found</td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach ($recentPayments as $payment): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($payment['student_id']); ?></td>
                                        <td><?php echo htmlspecialchars($payment['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($payment['course']); ?></td>
                                        <td><?php echo htmlspecialchars($payment['semester_intake']); ?></td>
                                        <td><?php echo number_format($payment['amount_paid'], 2); ?> KES</td>
                                        <td><?php echo number_format($payment['balance_due'], 2); ?> KES</td>
                                        <td><?php echo date('d M Y', strtotime($payment['payment_date'])); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>