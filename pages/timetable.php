<?php
require_once '../includes/db.php';

// Initialize session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Handle form submission for creating a new timetable entry
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'create') {
        $course = $_POST['course'];
        $day = $_POST['day'];
        $time = $_POST['time'];
        $unit_code = $_POST['unit_code'];
        
        $stmt = $conn->prepare("INSERT INTO timetables (course, day, time, unit_code) VALUES (?, ?, ?, ?)");
        $stmt->execute([$course, $day, $time, $unit_code]);
        
        $_SESSION['message'] = "Timetable entry created successfully!";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } elseif ($_POST['action'] === 'delete' && isset($_POST['id'])) {
        $id = $_POST['id'];
        
        $stmt = $conn->prepare("DELETE FROM timetables WHERE id = ?");
        $stmt->execute([$id]);
        
        $_SESSION['message'] = "Timetable entry deleted successfully!";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}

// Handle download request
if (isset($_GET['download']) && $_GET['download'] === 'true') {
    // Get specific course if requested
    $courseFilter = isset($_GET['course']) ? $_GET['course'] : null;
    
    if ($courseFilter) {
        $stmt = $conn->prepare("SELECT * FROM timetables WHERE course = ? ORDER BY day, time");
        $stmt->execute([$courseFilter]);
    } else {
        $stmt = $conn->prepare("SELECT * FROM timetables ORDER BY course, day, time");
        $stmt->execute();
    }
    
    $timetables = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Set headers for CSV download
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="timetable_' . ($courseFilter ? $courseFilter . '_' : '') . date('Y-m-d') . '.csv"');
    
    // Create a file pointer connected to the output stream
    $output = fopen('php://output', 'w');
    
    // Output the column headings
    fputcsv($output, ['Course', 'Day', 'Time', 'Unit Code']);
    
    // Output each row of the data
    foreach ($timetables as $row) {
        fputcsv($output, [$row['course'], $row['day'], $row['time'], $row['unit_code']]);
    }
    
    exit();
}

// Fetch available units for the dropdown
$stmt = $conn->prepare("SELECT DISTINCT unit_code, unit_name FROM units ORDER BY unit_code");
$stmt->execute();
$units = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch available courses for the dropdown
$stmt = $conn->prepare("SELECT DISTINCT course FROM timetables ORDER BY course");
$stmt->execute();
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch timetable data, ordered by course, day, and time
$stmt = $conn->prepare("SELECT t.*, t.id as timetable_id FROM timetables t ORDER BY t.course, t.day, t.time");
$stmt->execute();
$timetables = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Group the timetable data by course
$groupedTimetables = [];
foreach ($timetables as $entry) {
    $groupedTimetables[$entry['course']][] = $entry;
}

// Days of the week for dropdown
$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

// Time slots for dropdown
$timeSlots = [
    '08:00 - 09:00', '09:00 - 10:00', '10:00 - 11:00', '11:00 - 12:00',
    '12:00 - 13:00', '13:00 - 14:00', '14:00 - 15:00', '15:00 - 16:00',
    '16:00 - 17:00'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Timetable Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gray-100 p-6">
    <!-- Header -->
    <header class="bg-white shadow p-4 mb-6">
        <h1 class="text-3xl font-bold text-center">Course Timetable Manager</h1>
    </header>
    
    <!-- Notification Message -->
    <?php if (isset($_SESSION['message'])): ?>
        <div id="notification" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline"><?php echo $_SESSION['message']; ?></span>
            <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                <svg onclick="document.getElementById('notification').style.display='none'" class="fill-current h-6 w-6 text-green-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                    <title>Close</title>
                    <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
                </svg>
            </span>
        </div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <!-- Main Content -->
    <section class="container mx-auto">
        <!-- Create New Timetable Entry Form -->
        <div class="bg-white shadow p-6 mb-6 rounded">
            <h2 class="text-xl font-bold mb-4">Create New Timetable Entry</h2>
            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                <input type="hidden" name="action" value="create">
                
                <div>
                    <label for="course" class="block text-sm font-medium text-gray-700">Course</label>
                    <select name="course" id="course" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Course</option>
                        <?php foreach ($courses as $courseOption): ?>
                            <option value="<?php echo htmlspecialchars($courseOption['course']); ?>"><?php echo htmlspecialchars($courseOption['course']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div>
                    <label for="day" class="block text-sm font-medium text-gray-700">Day</label>
                    <select name="day" id="day" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Day</option>
                        <?php foreach ($days as $day): ?>
                            <option value="<?php echo $day; ?>"><?php echo $day; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div>
                    <label for="time" class="block text-sm font-medium text-gray-700">Time</label>
                    <select name="time" id="time" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Time</option>
                        <?php foreach ($timeSlots as $timeSlot): ?>
                            <option value="<?php echo $timeSlot; ?>"><?php echo $timeSlot; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div>
                    <label for="unit_code" class="block text-sm font-medium text-gray-700">Unit</label>
                    <select name="unit_code" id="unit_code" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Unit</option>
                        <?php foreach ($units as $unit): ?>
                            <option value="<?php echo htmlspecialchars($unit['unit_code']); ?>">
                                <?php echo htmlspecialchars($unit['unit_code'] . ' - ' . $unit['unit_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Create Entry
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Download Options -->
        <div class="bg-white shadow p-6 mb-6 rounded">
            <h2 class="text-xl font-bold mb-4">Download Timetable</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <a href="<?php echo $_SERVER['PHP_SELF']; ?>?download=true" class="block w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-center focus:outline-none focus:shadow-outline">
                        <i class="fas fa-download mr-2"></i> Download All Timetables
                    </a>
                </div>
                <div>
                    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get" class="flex">
                        <input type="hidden" name="download" value="true">
                        <select name="course" required class="flex-grow px-3 py-2 border border-gray-300 rounded-l-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select Course</option>
                            <?php foreach ($courses as $courseOption): ?>
                                <option value="<?php echo htmlspecialchars($courseOption['course']); ?>"><?php echo htmlspecialchars($courseOption['course']); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-r-md focus:outline-none focus:shadow-outline">
                            <i class="fas fa-download mr-2"></i> Download
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Display Timetables -->
        <div class="bg-white shadow p-6 rounded">
            <h2 class="text-xl font-bold mb-4">Current Timetables</h2>
            
            <?php if (count($groupedTimetables) > 0): ?>
                <?php foreach($groupedTimetables as $course => $entries): ?>
                    <div class="mb-8">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold"><?php echo htmlspecialchars($course); ?></h3>
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?download=true&course=<?php echo urlencode($course); ?>" class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-download mr-1"></i> Download
                            </a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white border border-gray-300">
                                <thead>
                                    <tr class="bg-blue-800 text-white">
                                        <th class="py-2 px-4 border">Day</th>
                                        <th class="py-2 px-4 border">Time</th>
                                        <th class="py-2 px-4 border">Unit Code</th>
                                        <th class="py-2 px-4 border">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($entries as $entry): ?>
                                        <tr class="border-b hover:bg-gray-100">
                                            <td class="py-2 px-4 border"><?php echo htmlspecialchars($entry['day']); ?></td>
                                            <td class="py-2 px-4 border"><?php echo htmlspecialchars($entry['time']); ?></td>
                                            <td class="py-2 px-4 border"><?php echo htmlspecialchars($entry['unit_code']); ?></td>
                                            <td class="py-2 px-4 border">
                                                <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" onsubmit="return confirm('Are you sure you want to delete this entry?');" class="inline">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $entry['timetable_id']; ?>">
                                                    <button type="submit" class="text-red-600 hover:text-red-800">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center">No timetable entries available. Create your first entry above.</p>
            <?php endif; ?>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="bg-white shadow p-4 mt-6 text-center">
        <p class="text-gray-600">&copy; <?php echo date("Y"); ?> Mawego Technical Training College. All Rights Reserved.</p>
    </footer>

    <script>
        // Auto-hide notification after 5 seconds
        setTimeout(function() {
            const notification = document.getElementById('notification');
            if (notification) {
                notification.style.display = 'none';
            }
        }, 5000);
    </script>
</body>     
</html>