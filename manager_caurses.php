<?php
include '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $instructor = $_POST['instructor'];

    $stmt = $conn->prepare("INSERT INTO courses (title, description, instructor) VALUES (?, ?, ?)");
    $stmt->execute([$title, $description, $instructor]);

    echo "Course added successfully!";
}
?>

<form method="POST">
    <input type="text" name="title" required placeholder="Course Title">
    <input type="text" name="description" required placeholder="Course Description">
    <input type="text" name="instructor" required placeholder="Instructor">
    <button type="submit">Add Course</button>
</form>
