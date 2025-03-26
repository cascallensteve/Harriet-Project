<?php
session_start();
require '../includes/db.php'; // Ensure your PDO connection is set up here


// --- Handle deletion ---
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $unit_id = $_GET['id'];
    $delete_query = "DELETE FROM on_offer_units WHERE unit_id = ?";
    $stmt = $conn->prepare($delete_query);
    if ($stmt->execute([$unit_id])) {
        $success = "Unit deleted successfully!";
    } else {
        $error = "Error deleting unit.";
    }
}

// --- Handle editing (if edit form is submitted) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_unit'])) {
    $unit_id = $_POST['unit_id'];
    $unit_code = trim($_POST['unit_code']);
    $unit_name = trim($_POST['unit_name']);
    $lecturer_name = trim($_POST['lecturer_name']);
    $semester = trim($_POST['semester']);
    $is_published = isset($_POST['is_published']) ? 1 : 0;

    if (empty($unit_code) || empty($unit_name) || empty($lecturer_name) || empty($semester)) {
        $error = "All fields are required for editing.";
    } else {
        $update_query = "UPDATE on_offer_units SET unit_code = ?, unit_name = ?, lecturer_name = ?, semester = ?, is_published = ? WHERE unit_id = ?";
        $stmt = $conn->prepare($update_query);
        if ($stmt->execute([$unit_code, $unit_name, $lecturer_name, $semester, $is_published, $unit_id])) {
            $success = "Unit updated successfully!";
        } else {
            $error = "Error updating unit.";
        }
    }
}

// --- Handle adding a new unit ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['edit_unit'])) {
    $unit_code     = trim($_POST['unit_code']);
    $unit_name     = trim($_POST['unit_name']);
    $lecturer_name = trim($_POST['lecturer_name']);
    $semester      = trim($_POST['semester']);
    $is_published  = isset($_POST['is_published']) ? 1 : 0;

    if (empty($unit_code) || empty($unit_name) || empty($lecturer_name) || empty($semester)) {
        $error = "All fields are required.";
    } else {
        // Check for duplicate unit_code
        $checkQuery = "SELECT COUNT(*) AS count FROM on_offer_units WHERE unit_code = ?";
        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->execute([$unit_code]);
        $exists = $checkStmt->fetch(PDO::FETCH_ASSOC);
        if ($exists['count'] > 0) {
            $error = "Unit code already exists. Please use a unique code.";
        } else {
            $sql = "INSERT INTO on_offer_units (unit_code, unit_name, lecturer_name, semester, is_published) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            if ($stmt->execute([$unit_code, $unit_name, $lecturer_name, $semester, $is_published])) {
                $success = "Unit added successfully!";
            } else {
                $error = "Error adding unit.";
            }
        }
    }
}

// --- Fetch the list of units ---
$query = "SELECT unit_id, unit_code, unit_name, lecturer_name, semester, is_published FROM on_offer_units ORDER BY unit_id DESC";
$stmt = $conn->query($query);
$units = $stmt->fetchAll(PDO::FETCH_ASSOC);

// --- Check if we are editing a unit (via GET parameter) ---
$edit_unit = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $unit_id = $_GET['id'];
    $edit_query = "SELECT unit_id, unit_code, unit_name, lecturer_name, semester, is_published FROM on_offer_units WHERE unit_id = ?";
    $stmt = $conn->prepare($edit_query);
    $stmt->execute([$unit_id]);
    $edit_unit = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Manage Units</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    // Confirmation modal for deletion
    function confirmDelete(unitId) {
        if (confirm("Are you sure you want to delete this unit?")) {
            window.location.href = `?action=delete&id=${unitId}`;
        }
    }
  </script>
</head>
<body class="bg-gray-100 text-gray-900">
  <div class="container mx-auto p-4">
    <h1 class="text-3xl font-bold mb-4">Manage Units On Offer</h1>
    
    <!-- Display messages -->
    <?php if(isset($error)): ?>
      <div class="bg-red-200 text-red-800 p-2 rounded mb-4">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>
    <?php if(isset($success)): ?>
      <div class="bg-green-200 text-green-800 p-2 rounded mb-4">
        <?= htmlspecialchars($success) ?>
      </div>
    <?php endif; ?>
    
    <!-- Download / Print options -->
    <div class="mb-4">
      <button onclick="window.print()" class="bg-blue-500 text-white px-3 py-1 rounded mr-2">Print as PDF</button>
      <a href="download_units.php?format=word" class="bg-blue-500 text-white px-3 py-1 rounded">Download as Word</a>
    </div>
    
    <!-- Form to add or edit a unit -->
    <?php if ($edit_unit): ?>
      <h2 class="text-2xl font-semibold mb-2">Edit Unit</h2>
      <form method="POST" class="mb-6">
        <input type="hidden" name="unit_id" value="<?= htmlspecialchars($edit_unit['unit_id']) ?>">
        <div class="mb-2">
          <label class="block mb-1" for="unit_code">Unit Code:</label>
          <input type="text" name="unit_code" id="unit_code" value="<?= htmlspecialchars($edit_unit['unit_code']) ?>" class="border p-2 w-full" required>
        </div>
        <div class="mb-2">
          <label class="block mb-1" for="unit_name">Unit Name:</label>
          <input type="text" name="unit_name" id="unit_name" value="<?= htmlspecialchars($edit_unit['unit_name']) ?>" class="border p-2 w-full" required>
        </div>
        <div class="mb-2">
          <label class="block mb-1" for="lecturer_name">Lecturer Name:</label>
          <input type="text" name="lecturer_name" id="lecturer_name" value="<?= htmlspecialchars($edit_unit['lecturer_name']) ?>" class="border p-2 w-full" required>
        </div>
        <div class="mb-2">
          <label class="block mb-1" for="semester">Semester:</label>
          <input type="text" name="semester" id="semester" value="<?= htmlspecialchars($edit_unit['semester']) ?>" class="border p-2 w-full" required>
        </div>
        <div class="mb-2">
          <label class="block mb-1" for="is_published">Publish to E-Learning Portal:</label>
          <input type="checkbox" name="is_published" id="is_published" value="1" <?= $edit_unit['is_published'] ? 'checked' : '' ?>>
        </div>
        <button type="submit" name="edit_unit" class="bg-blue-700 text-white px-4 py-2 rounded">Update Unit</button>
      </form>
    <?php else: ?>
      <h2 class="text-2xl font-semibold mb-2">Add New Unit</h2>
      <form method="POST" class="mb-6">
        <div class="mb-2">
          <label class="block mb-1" for="unit_code">Unit Code:</label>
          <input type="text" name="unit_code" id="unit_code" class="border p-2 w-full" required>
        </div>
        <div class="mb-2">
          <label class="block mb-1" for="unit_name">Unit Name:</label>
          <input type="text" name="unit_name" id="unit_name" class="border p-2 w-full" required>
        </div>
        <div class="mb-2">
          <label class="block mb-1" for="lecturer_name">Lecturer Name:</label>
          <input type="text" name="lecturer_name" id="lecturer_name" class="border p-2 w-full" required>
        </div>
        <div class="mb-2">
          <label class="block mb-1" for="semester">Semester:</label>
          <input type="text" name="semester" id="semester" class="border p-2 w-full" required>
        </div>
        <div class="mb-2">
          <label class="block mb-1" for="is_published">Publish to E-Learning Portal:</label>
          <input type="checkbox" name="is_published" id="is_published" value="1">
        </div>
        <button type="submit" class="bg-blue-700 text-white px-4 py-2 rounded">Add Unit</button>
      </form>
    <?php endif; ?>

    <!-- Display the units on offer -->
    <h2 class="text-2xl font-semibold mb-2">Units on Offer</h2>
    <?php if (count($units) > 0): ?>
      <table class="min-w-full bg-white mt-4 border-collapse border border-gray-200">
        <thead>
          <tr>
            <th class="py-2 px-4 border">ID</th>
            <th class="py-2 px-4 border">Unit Code</th>
            <th class="py-2 px-4 border">Unit Name</th>
            <th class="py-2 px-4 border">Lecturer</th>
            <th class="py-2 px-4 border">Semester</th>
            <th class="py-2 px-4 border">Published</th>
            <th class="py-2 px-4 border">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($units as $unit): ?>
            <tr>
              <td class="py-2 px-4 border"><?= htmlspecialchars($unit['unit_id']) ?></td>
              <td class="py-2 px-4 border"><?= htmlspecialchars($unit['unit_code']) ?></td>
              <td class="py-2 px-4 border"><?= htmlspecialchars($unit['unit_name']) ?></td>
              <td class="py-2 px-4 border"><?= htmlspecialchars($unit['lecturer_name']) ?></td>
              <td class="py-2 px-4 border"><?= htmlspecialchars($unit['semester']) ?></td>
              <td class="py-2 px-4 border"><?= $unit['is_published'] ? 'Yes' : 'No' ?></td>
              <td class="py-2 px-4 border">
                <a href="?action=edit&id=<?= htmlspecialchars($unit['unit_id']) ?>" class="text-blue-600 hover:underline">Edit</a>
                |
                <a href="#" onclick="confirmDelete(<?= htmlspecialchars($unit['unit_id']) ?>)" class="text-red-600 hover:underline">Delete</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p>No units on offer yet.</p>
    <?php endif; ?>
  </div>

  <h2 class="text-2xl font-semibold mb-2 mt-6">Published Units</h2>
<?php
$published_query = "SELECT unit_id, unit_code, unit_name, lecturer_name, semester FROM on_offer_units WHERE is_published = 1 ORDER BY unit_id DESC";
$stmt = $conn->query($published_query);
$published_units = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php if (count($published_units) > 0): ?>
  <table class="min-w-full bg-white border border-gray-200 shadow-md rounded-lg overflow-hidden">
    <thead>
      <tr class="bg-gray-100 border-b">
        <th class="py-2 px-4 text-left">Unit Code</th>
        <th class="py-2 px-4 text-left">Unit Name</th>
        <th class="py-2 px-4 text-left">Lecturer</th>
        <th class="py-2 px-4 text-left">Semester</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($published_units as $unit): ?>
        <tr class="border-b">
          <td class="py-2 px-4"><?= htmlspecialchars($unit['unit_code']) ?></td>
          <td class="py-2 px-4"><?= htmlspecialchars($unit['unit_name']) ?></td>
          <td class="py-2 px-4"><?= htmlspecialchars($unit['lecturer_name']) ?></td>
          <td class="py-2 px-4"><?= htmlspecialchars($unit['semester']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php else: ?>
  <p class="text-gray-600">No units have been published yet.</p>
<?php endif; ?>

</body>
</html>