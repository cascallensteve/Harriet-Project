<?php 
include 'includes/header.php';  // Correct path for header
include 'includes/db.php';  // Include the database connection file
?>

<div class="container">
    <h1>All Courses</h1>
    <div class="course-list">
        <?php
        try {
            $stmt = $conn->query("SELECT * FROM courses");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<div class='course-card'>
                        <img src='../assets/images/{$row['image']}' alt='{$row['title']}'>
                        <h3>{$row['title']}</h3>
                        <p>{$row['description']}</p>
                        <p>Instructor: {$row['instructor']}</p>
                        <a href='course-details.php?id={$row['id']}'>View Details</a>
                      </div>";
            }
        } catch (Exception $e) {
            echo "Error fetching courses: " . $e->getMessage();
        }
        ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>  <!-- Correct path for footer -->
