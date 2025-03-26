<?php
include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $instructor = $_POST['instructor'];
    $duration = $_POST['duration'];
    $category = $_POST['category'];
    $image = $_POST['image'];

    $stmt = $conn->prepare("INSERT INTO courses (title, description, instructor, duration, category, image) VALUES (:title, :description, :instructor, :duration, :category, :image)");
    $stmt->execute([
        'title' => $title,
        'description' => $description,
        'instructor' => $instructor,
        'duration' => $duration,
        'category' => $category,
        'image' => $image
    ]);

    header("Location: ../courses.php");
    exit();
}
?>

<form method="POST" action="add-course.php">
    <input type="text" name="title" placeholder="Course Title" required>
    <textarea name="description" placeholder="Course Description" required></textarea>
    <input type="text" name="instructor" placeholder="Instructor" required>
    <input type="number" name="duration" placeholder="Duration (hours)" required>
    <input type="text" name="category" placeholder="Category" required>
    <input type="text" name="image" placeholder="Image URL" required>
    <button type="submit">Add Course</button>
</form>