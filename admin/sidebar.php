<?php
// Ensure the admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<aside class="w-64 bg-white h-screen p-5">
    <h2 class="text-2xl font-bold text-blue-600">Mawego TTC College</h2>
    <nav class="mt-5">
        <ul>
            <li class="p-3 mt-2 hover:bg-gray-200 rounded-lg cursor-pointer">
                <a href="dashboard.php">Dashboard</a>
            </li>
            <li class="p-3 mt-2 hover:bg-gray-200 rounded-lg cursor-pointer">
                <a href="admins.php">Manage Admins</a>
            </li>
            <li class="p-3 mt-2 hover:bg-gray-200 rounded-lg cursor-pointer">
                <a href="students.php">Students</a>
            </li>
            <li class="p-3 mt-2 hover:bg-gray-200 rounded-lg cursor-pointer">
                <a href="assignment.php">Assignments</a>
            </li>
            <li class="p-3 mt-2 hover:bg-gray-200 rounded-lg cursor-pointer">
                <a href="exam.php">Exam</a>
            </li>
            <li class="p-3 mt-2 hover:bg-gray-200 rounded-lg cursor-pointer">
                <a href="timetable.php">Timetable</a>
            </li>
            <li class="p-3 mt-2 hover:bg-gray-200 rounded-lg cursor-pointer">
                <a href="reports.php">Reports</a>
            </li>
            <li class="p-3 mt-2 hover:bg-gray-200 rounded-lg cursor-pointer">
                <a href="settings.php">Settings</a>
            </li>
            <li class="p-3 mt-2 bg-red-600 text-white rounded-lg cursor-pointer">
                <a href="logout.php">Logout</a>
            </li>
        </ul>
    </nav>
</aside>