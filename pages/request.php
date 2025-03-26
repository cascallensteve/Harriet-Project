<?php
$conn = new mysqli("localhost", "root", "", "elearning");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$showPopup = false;
$userName = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = isset($_POST["name"]) ? $_POST["name"] : "";
    $student_id = isset($_POST["student_id"]) ? $_POST["student_id"] : "";
    $intake = isset($_POST["intake"]) ? $_POST["intake"] : "";
    $year_of_study = isset($_POST["year_of_study"]) ? $_POST["year_of_study"] : "";
    $semester = isset($_POST["semester"]) ? $_POST["semester"] : "";
    $email = isset($_POST["email"]) ? $_POST["email"] : "";
    $request_type = isset($_POST["request_type"]) ? $_POST["request_type"] : "";
    $department = isset($_POST["department"]) ? $_POST["department"] : "";
    $request_details = isset($_POST["request_details"]) ? $_POST["request_details"] : "";

    $stmt = $conn->prepare("INSERT INTO requests (name, student_id, intake, year_of_study, semester, email, request_type, department, request_details) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssss", $name, $student_id, $intake, $year_of_study, $semester, $email, $request_type, $department, $request_details);

    if ($stmt->execute()) {
        $showPopup = true;
        $userName = htmlspecialchars($name);
    }
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Request Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2 class="text-center mb-4">University Request Form</h2>
    <form method="POST" action="" class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Full Name:</label>
            <input type="text" class="form-control" name="name" placeholder="Enter your full name" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Student ID:</label>
            <input type="text" class="form-control" name="student_id" placeholder="Enter your Student ID" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Intake:</label>
            <input type="text" class="form-control" name="intake" placeholder="e.g. September 2024" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Year of Study:</label>
            <select class="form-select" name="year_of_study" required>
                <option value="" disabled selected>Select Year</option>
                <option value="1st Year">1st Year</option>
                <option value="2nd Year">2nd Year</option>
                <option value="3rd Year">3rd Year</option>
                <option value="4th Year">4th Year</option>
                <option value="5th Year">5th Year</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Semester:</label>
            <select class="form-select" name="semester" required>
                <option value="" disabled selected>Select Semester</option>
                <option value="Semester 1">Semester 1</option>
                <option value="Semester 2">Semester 2</option>
                <option value="Semester 3">Semester 3</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Email Address:</label>
            <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Request Type:</label>
            <select class="form-select" name="request_type" required>
                <option value="" disabled selected>Select Request Type</option>
                <option value="Academic">Academic</option>
                <option value="Finance">Finance</option>
                <option value="Accommodation">Accommodation</option>
                <option value="IT Support">IT Support</option>
                <option value="Library">Library</option>
                <option value="Sports">Sports</option>
                <option value="Health Services">Health Services</option>
                <option value="Administration">Administration</option>
                <option value="Examinations">Examinations</option>
                <option value="Student Affairs">Student Affairs</option>
                <option value="Other">Other</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Department:</label>
            <input type="text" class="form-control" name="department" placeholder="Enter Department" required>
        </div>
        <div class="col-12">
            <label class="form-label">Request Details:</label>
            <textarea class="form-control" name="request_details" rows="4" placeholder="Describe your request" required></textarea>
        </div>
        <div class="col-12 text-center">
            <button type="submit" class="btn btn-primary">Submit Request</button>
        </div>
    </form>
</div>

<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Success</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <h4>Thank you, <span id="userName"></span>!</h4>
                <p>We will get back to you soon.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    <?php if ($showPopup): ?>
        document.addEventListener("DOMContentLoaded", function() {
            document.getElementById("userName").textContent = "<?php echo $userName; ?>";
            var successModal = new bootstrap.Modal(document.getElementById("successModal"));
            successModal.show();
        });
    <?php endif; ?>
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
