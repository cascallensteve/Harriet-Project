<?php 
include 'includes/header.php'; 
include '/includes/db.php';  
?>

<div class="container">
    <h1>Welcome to Mawego TTC E-Learning Platform</h1>
    <p>Enhance your skills with our interactive e-learning courses.</p>

    <div class="course-list">
        <?php
        try {
            $stmt = $conn->query("SELECT * FROM courses LIMIT 3");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<div class='course-card'>
                        <img src='assets/images/{$row['image']}' alt='{$row['title']}'>
                        <h3>{$row['title']}</h3>
                        <p>{$row['description']}</p>
                        <p>Instructor: {$row['instructor']}</p>
                        <a href='pages/course-details.php?id={$row['id']}'>View Details</a>
                      </div>";
            }
        } catch (Exception $e) {
            echo "Error fetching courses: " . $e->getMessage();
        }
        ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
