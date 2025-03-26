<?php
include '../includes/db.php'; // Ensure you have a PDO connection file

// Fetch students and their emails from the database
$students_stmt = $conn->prepare("SELECT student_id, full_name, email FROM students");
$students_stmt->execute();
$students = $students_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all fee records
$fees_stmt = $conn->prepare("SELECT * FROM fees");
$fees_stmt->execute();
$fees = $fees_stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $total_fees = $_POST['total_fees'];
    $amount_paid = $_POST['amount_paid'];

    // Fetch student details
    $student_stmt = $conn->prepare("SELECT full_name, email FROM students WHERE student_id = :student_id");
    $student_stmt->bindParam(':student_id', $student_id, PDO::PARAM_INT);
    $student_stmt->execute();
    $student = $student_stmt->fetch(PDO::FETCH_ASSOC);

    if ($student) {
        $student_name = $student['name'];
        $email = $student['email'];
        $balance_due = $total_fees - $amount_paid; // Calculate balance

        // Insert into fees table
        $query = "INSERT INTO fees (student_id, full_name, email, total_fees, amount_paid, balance_due) 
                  VALUES (:student_id, :student_name, :email, :total_fees, :amount_paid, :balance_due)";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':student_id', $student_id, PDO::PARAM_INT);
        $stmt->bindParam(':student_name', $student_name, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':total_fees', $total_fees, PDO::PARAM_INT);
        $stmt->bindParam(':amount_paid', $amount_paid, PDO::PARAM_INT);
        $stmt->bindParam(':balance_due', $balance_due, PDO::PARAM_INT);
        $stmt->execute();

        // Redirect after inserting
        header("Location: fee.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Fee Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-4">
    <h3>Admin Fee Management</h3>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Student</label>
            <select class="form-control" name="student_id" required>
                <option value="">Select Student</option>
                <?php foreach ($students as $row) { ?>
                    <option value="<?= htmlspecialchars($row['student_id']) ?>">
                        <?= htmlspecialchars($row['name']) ?> - <?= htmlspecialchars($row['student_id']) ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Total Fees (KES)</label>
            <input type="number" class="form-control" name="total_fees" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Amount Paid (KES)</label>
            <input type="number" class="form-control" name="amount_paid" required>
        </div>
        <button type="submit" class="btn btn-primary">Add Fee Record</button>
    </form>

    <h3 class="mt-4">Fee Payment Details</h3>
    <table class="table table-bordered mt-3">
        <thead class="table-primary">
            <tr>
                <th>Student Name</th>
                <th>Student ID</th>
                <th>Email</th>
                <th>Total Fees (KES)</th>
                <th>Amount Paid (KES)</th>
                <th>Balance Due (KES)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($fees as $row) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['student_name']) ?></td>
                    <td><?= htmlspecialchars($row['student_id']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= number_format($row['total_fees']) ?></td>
                    <td><?= number_format($row['amount_paid']) ?></td>
                    <td><?= number_format($row['balance_due']) ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
