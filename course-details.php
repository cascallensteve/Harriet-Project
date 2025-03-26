<?php
include 'includes/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM courses WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $course = $stmt->fetch(PDO::FETCH_ASSOC);
} else {
    header("Location: courses.php");
    exit();
}
?>

<?php include 'includes/header.php'; ?>

<div class="container">
    <h1><?php echo $course['title']; ?></h1>
    <img src="assets/images/<?php echo $course['image']; ?>" alt="<?php echo $course['title']; ?>">
    <p><?php echo $course['description']; ?></p>
    <p>Instructor: <?php echo $course['instructor']; ?></p>
    <p>Duration: <?php echo $course['duration']; ?> hours</p>
    <p>Rating: <?php echo $course['rating']; ?>/5</p>
</div>

<?php include 'includes/footer.php'; ?>