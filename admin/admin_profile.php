<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];
$admin_name = $_SESSION['admin_username'];
$admin_picture = isset($_SESSION['admin_picture']) ? $_SESSION['admin_picture'] : "../assets/profile_default.png"; 
$admin_ip = $_SERVER['REMOTE_ADDR']; 
$user_agent = $_SERVER['HTTP_USER_AGENT']; 

// Fetch admin details from the database
$stmt = $conn->prepare("SELECT email, phone FROM admins WHERE id = ?");
$stmt->execute([$admin_id]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);
$admin_email = $admin['email'];
$admin_phone = $admin['phone'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">

    <?php include 'navbar.php'; ?>
    
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <?php include 'admin-sidebar.php'; ?>
        
        <!-- Main Content -->
        <main class="flex-1">
    <div class="container mx-auto p-6">
        <h1 class="text-3xl font-bold text-blue-900 text-center">Admin Profile</h1>
        <div class="bg-white shadow-md rounded-lg p-6 mt-6 text-center">
            <img src="<?php echo $admin_picture; ?>" alt="Profile Picture" class="w-24 h-24 rounded-full mx-auto">
            <h2 class="text-2xl font-semibold mt-4"> <?php echo $admin_name; ?> </h2>
            <p class="text-gray-700 mt-2">Email: <?php echo $admin_email; ?></p>
            <p class="text-gray-700">Phone: <?php echo $admin_phone; ?></p>
            <p class="text-gray-700">IP Address: <?php echo $admin_ip; ?></p>
            <p class="text-gray-700">Device: <?php echo $user_agent; ?></p>
            <div class="mt-4">
                <a href="admin_dashboard.php" class="px-4 py-2 bg-blue-700 text-white rounded-md hover:bg-blue-600">Back to Dashboard</a>
                <a href="logout.php" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-500">Logout</a>
            </div>
        </div>
    </div>
        </main>
    </div>

</body>
</html>
