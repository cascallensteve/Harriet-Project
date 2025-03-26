<?php
session_start();
include '../includes/db.php';

$stmt = $conn->prepare("SELECT * FROM student_logins ORDER BY login_time DESC");
$stmt->execute();
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login Logs</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6 bg-gray-100">
    <h1 class="text-2xl font-bold mb-4">Student Login Logs</h1>
    <table class="w-full bg-white shadow-md rounded-lg">
        <thead>
            <tr class="bg-gray-200">
                <th class="px-4 py-2">Student ID</th>
                <th class="px-4 py-2">Login Time</th>
                <th class="px-4 py-2">IP Address</th>
                <th class="px-4 py-2">Device Info</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($logs as $log): ?>
                <tr class="border-t">
                    <td class="px-4 py-2"><?php echo htmlspecialchars($log['student_id']); ?></td>
                    <td class="px-4 py-2"><?php echo htmlspecialchars($log['login_time']); ?></td>
                    <td class="px-4 py-2"><?php echo htmlspecialchars($log['ip_address']); ?></td>
                    <td class="px-4 py-2"><?php echo htmlspecialchars($log['device_info']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
