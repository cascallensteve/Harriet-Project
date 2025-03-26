<?php
require '../includes/db.php'; 
session_start();

$student_id = $_SESSION['student_id'];

$sql = "SELECT u.unit_name, u.unit_code FROM student_units su
        JOIN units u ON su.unit_code = u.unit_code
        WHERE su.student_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h3>Registered Units</h3>
<ul>
    <?php while ($row = $result->fetch_assoc()): ?>
        <li><?= $row['unit_name'] ?> (<?= $row['unit_code'] ?>)</li>
    <?php endwhile; ?>
</ul>
