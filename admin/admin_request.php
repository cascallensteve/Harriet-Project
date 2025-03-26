<?php
// Database Connection
$conn = new mysqli("localhost", "root", "", "elearning");

// Check Connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Count Read and Unread Messages
$unread_sql = "SELECT COUNT(*) AS unread_count FROM requests WHERE status='unread'";
$unread_result = $conn->query($unread_sql);
$unread_count = $unread_result ? $unread_result->fetch_assoc()['unread_count'] : 0;

$read_sql = "SELECT COUNT(*) AS read_count FROM requests WHERE status='read'";
$read_result = $conn->query($read_sql);
$read_count = $read_result ? $read_result->fetch_assoc()['read_count'] : 0;

// Fetch All Requests
$sql = "SELECT * FROM requests ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - University Requests</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2 class="text-center">Admin Panel - View Requests</h2>

    <!-- Display Read & Unread Counts -->
    <div class="alert alert-primary text-center">
        <strong>Unread Requests: <?php echo $unread_count; ?></strong> | 
        <strong>Read Requests: <?php echo $read_count; ?></strong>
    </div>

    <?php
    if ($result && $result->num_rows > 0) {
        echo "<table class='table table-bordered table-striped mt-4'>
                <thead class='table-dark'>
                    <tr>
                        <th>Name</th>
                        <th>Student ID</th>
                        <th>Intake</th>
                        <th>Year of Study</th>
                        <th>Semester</th>
                        <th>Email</th>
                        <th>Request Type</th>
                        <th>Department</th>
                        <th>Details</th>
                        <th>Sent Time</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>";
        while ($row = $result->fetch_assoc()) {
            $status_badge = ($row['status'] == 'unread') 
                ? "<span class='badge bg-danger'>Unread</span>" 
                : "<span class='badge bg-success'>Read</span>";

            // Format the date and time
            $sent_time = date("d M Y, h:i A", strtotime($row['created_at']));

            echo "<tr>
                    <td>{$row['name']}</td>
                    <td>{$row['student_id']}</td>
                    <td>{$row['intake']}</td>
                    <td>{$row['year_of_study']}</td>
                    <td>{$row['semester']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['request_type']}</td>
                    <td>{$row['department']}</td>
                    <td>{$row['request_details']}</td>
                    <td>$sent_time</td>
                    <td>$status_badge</td>
                    <td>
                        <form method='POST'>
                            <input type='hidden' name='request_id' value='{$row['id']}'>
                            <button type='submit' name='mark_read' class='btn btn-success btn-sm' " . 
                            ($row['status'] == 'read' ? "disabled" : "") . ">Mark as Read</button>
                        </form>
                    </td>
                  </tr>";
        }
        echo "</tbody></table>";
    } else {
        echo "<p class='text-center text-muted'>No new requests.</p>";
    }
    ?>
</div>

</body>
</html>

<?php
// Handle Mark as Read
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['mark_read'])) {
    $request_id = $_POST['request_id'];
    $update_sql = "UPDATE requests SET status='read' WHERE id='$request_id'";
    if ($conn->query($update_sql)) {
        echo "<script>location.reload();</script>"; // Refresh Page
    }
}

$conn->close();
?>
