<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$admin_name = $_SESSION['admin_username'];
$admin_picture = isset($_SESSION['admin_picture']) ? $_SESSION['admin_picture'] : "../assets/profile_default.png"; 

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_assignment'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $due_date = $_POST['due_date'];

    $stmt = $conn->prepare("INSERT INTO assignments (title, description, due_date) VALUES (?, ?, ?)");
    if ($stmt->execute([$title, $description, $due_date])) {
        $success = "Assignment posted successfully!";
    } else {
        $error = "Failed to post assignment.";
    }
}

$students = $conn->query("SELECT * FROM students ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$assignments = $conn->query("SELECT * FROM assignments ORDER BY due_date ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">

    <div class="container mx-auto p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-blue-900">Admin Dashboard</h1>
            <div class="flex items-center">
                <img src="<?php echo $admin_picture; ?>" alt="Profile Picture" class="w-10 h-10 rounded-full mr-3">
                <div>
                    <span class="text-lg font-semibold">Welcome, <?php echo $admin_name; ?>!</span>
                </div>
            </div>
        </div>
        <nav class="bg-blue-800 text-white p-4 rounded-md shadow-md text-center">
            <a href="admin_dashboard.php" class="px-4 py-2 hover:bg-blue-700 rounded-md">Dashboard</a>
            <a href="manage_students.php" class="px-4 py-2 hover:bg-blue-700 rounded-md">Manage Students</a>
            <a href="admin_profile.php" class="px-4 py-2 hover:bg-blue-700 rounded-md">View Profile</a>
            <a href="logout.php" class="px-4 py-2 bg-red-600 hover:bg-red-500 rounded-md">Logout</a>
        </nav>

        <div class="bg-white shadow-md rounded-lg p-6 my-6">
            <h2 class="text-2xl font-semibold mb-4">Post Assignment</h2>
            <?php if ($error) echo "<p class='text-red-600'>$error</p>"; ?>
            <?php if ($success) echo "<p class='text-green-600'>$success</p>"; ?>
            <form action="" method="POST" class="space-y-4">
                <input type="text" name="title" placeholder="Assignment Title" required class="w-full p-2 border rounded-md">
                <textarea name="description" placeholder="Assignment Description" required class="w-full p-2 border rounded-md"></textarea>
                <input type="date" name="due_date" required class="w-full p-2 border rounded-md">
                <button type="submit" name="add_assignment" class="w-full bg-blue-700 text-white py-2 rounded-md hover:bg-blue-600">Post Assignment</button>
            </form>
        </div>
    </div>
</body>
</html>
