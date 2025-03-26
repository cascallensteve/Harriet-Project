<?php
session_start();

// Initialize session storage for timetable events if not exists
if (!isset($_SESSION['timetable_events'])) {
    $_SESSION['timetable_events'] = [];
}

$message = "";
$message_type = "success";

// Handle event deletion
if (isset($_GET['delete']) && isset($_SESSION['timetable_events'][$_GET['delete']])) {
    $deleted_event = $_SESSION['timetable_events'][$_GET['delete']];
    $deleted_title = $deleted_event['event_title'];
    unset($_SESSION['timetable_events'][$_GET['delete']]);
    $_SESSION['timetable_events'] = array_values($_SESSION['timetable_events']); // Re-index array
    $message = "Event '{$deleted_title}' has been deleted successfully.";
    $message_type = "success";
}

// Handle event publishing/unpublishing
if (isset($_GET['toggle_publish']) && isset($_SESSION['timetable_events'][$_GET['toggle_publish']])) {
    $event_index = $_GET['toggle_publish'];
    $current_status = isset($_SESSION['timetable_events'][$event_index]['is_published']) ? 
                      $_SESSION['timetable_events'][$event_index]['is_published'] : false;
    
    $_SESSION['timetable_events'][$event_index]['is_published'] = !$current_status;
    $status_text = $_SESSION['timetable_events'][$event_index]['is_published'] ? "published" : "unpublished";
    $message = "Event '{$_SESSION['timetable_events'][$event_index]['event_title']}' has been {$status_text}.";
    $message_type = "success";
}

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if we're editing an existing event
    if (isset($_POST['edit_event']) && isset($_POST['event_index'])) {
        $eventIndex = $_POST['event_index'];
        
        if (isset($_SESSION['timetable_events'][$eventIndex])) {
            $_SESSION['timetable_events'][$eventIndex] = [
                'event_title'       => $_POST['event_title'],
                'event_date'        => $_POST['event_date'],
                'event_time'        => $_POST['event_time'],
                'event_description' => $_POST['event_description'],
                'class_section'     => $_POST['class_section'],
                'teacher'           => $_POST['teacher'],
                'semester'          => $_POST['semester'],
                'is_published'      => isset($_SESSION['timetable_events'][$eventIndex]['is_published']) ? 
                                       $_SESSION['timetable_events'][$eventIndex]['is_published'] : false
            ];
            $message = "Event '{$_POST['event_title']}' has been updated successfully.";
            $message_type = "success";
        }
    } 
    // Adding a new event
    else if (isset($_POST['add_event'])) {
        $eventTitle       = $_POST['event_title'];
        $eventDate        = $_POST['event_date'];
        $eventTime        = $_POST['event_time'];
        $eventDescription = $_POST['event_description'];
        $classSection     = $_POST['class_section'];
        $teacher          = $_POST['teacher'];
        $semester         = $_POST['semester'];

        // Validate inputs
        if (empty($eventTitle) || empty($eventDate) || empty($eventTime)) {
            $message = "Please fill in all required fields.";
            $message_type = "error";
        } else {
            // Save the new event into the session (in a real app, store in a database)
            $newEvent = [
                'event_title'       => $eventTitle,
                'event_date'        => $eventDate,
                'event_time'        => $eventTime,
                'event_description' => $eventDescription,
                'class_section'     => $classSection,
                'teacher'           => $teacher,
                'semester'          => $semester,
                'is_published'      => false // New events are unpublished by default
            ];
            $_SESSION['timetable_events'][] = $newEvent;
            $message = "Event '{$eventTitle}' scheduled on {$eventDate} at {$eventTime} has been saved!";
            $message_type = "success";
        }
    }
}

// Get event for editing
$editEvent = null;
$editIndex = -1;
if (isset($_GET['edit']) && isset($_SESSION['timetable_events'][$_GET['edit']])) {
    $editEvent = $_SESSION['timetable_events'][$_GET['edit']];
    $editIndex = $_GET['edit'];
}

// Filter events by semester when viewing
$selectedSemester = isset($_GET['semester']) ? $_GET['semester'] : 'all';

// Get unique semesters for the filter dropdown
$semesters = [];
foreach ($_SESSION['timetable_events'] as $event) {
    if (isset($event['semester']) && !in_array($event['semester'], $semesters)) {
        $semesters[] = $event['semester'];
    }
}
sort($semesters);

// Bulk publish/unpublish
if (isset($_POST['bulk_action']) && isset($_POST['selected_events'])) {
    $selectedEvents = $_POST['selected_events'];
    $action = $_POST['bulk_action'];
    
    $count = 0;
    foreach ($selectedEvents as $index) {
        if (isset($_SESSION['timetable_events'][$index])) {
            if ($action === 'publish') {
                $_SESSION['timetable_events'][$index]['is_published'] = true;
                $count++;
            } elseif ($action === 'unpublish') {
                $_SESSION['timetable_events'][$index]['is_published'] = false;
                $count++;
            } elseif ($action === 'delete') {
                unset($_SESSION['timetable_events'][$index]);
                $count++;
            }
        }
    }
    
    if ($action === 'delete') {
        $_SESSION['timetable_events'] = array_values($_SESSION['timetable_events']); // Re-index array
        $message = "{$count} events have been deleted successfully.";
    } else {
        $message = "{$count} events have been " . ($action === 'publish' ? 'published' : 'unpublished') . ".";
    }
    $message_type = "success";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>School Timetable Administration</title>
  <!-- Tailwind CSS via CDN -->
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    @media print {
      .no-print {
        display: none;
      }
      .print-only {
        display: block;
      }
    }
    .print-only {
      display: none;
    }
  </style>
  <script>
    // Function to trigger browser print functionality
    function printTimetable() {
      window.print();
    }

    // Function to toggle select all checkboxes
    function toggleSelectAll(source) {
      const checkboxes = document.getElementsByName('selected_events[]');
      for (let i = 0; i < checkboxes.length; i++) {
        checkboxes[i].checked = source.checked;
      }
    }

    // Function to show delete confirmation
    function confirmDelete(index, title) {
      if (confirm(`Are you sure you want to delete the event "${title}"?`)) {
        window.location.href = `?delete=${index}`;
      }
    }

    // Function to show bulk action confirmation
    function confirmBulkAction() {
      const action = document.getElementById('bulk_action').value;
      if (action === '') {
        alert('Please select an action');
        return false;
      }
      
      const checkboxes = document.getElementsByName('selected_events[]');
      let selected = 0;
      for (let i = 0; i < checkboxes.length; i++) {
        if (checkboxes[i].checked) {
          selected++;
        }
      }
      
      if (selected === 0) {
        alert('Please select at least one event');
        return false;
      }
      
      if (action === 'delete') {
        return confirm(`Are you sure you want to delete ${selected} selected events?`);
      }
      
      return true;
    }
  </script>
</head>
<body class="bg-gray-100 p-6">
  <div class="max-w-6xl mx-auto bg-white shadow-md rounded p-6">
    <h1 class="text-3xl font-bold mb-6 text-center text-blue-800">School Timetable Administration</h1>
    
    <!-- Display message -->
    <?php if (!empty($message)): ?>
      <div class="<?php echo $message_type === 'error' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'; ?> p-3 rounded mb-6">
        <?php echo $message; ?>
      </div>
    <?php endif; ?>

    <!-- Tabs for navigation -->
    <div class="border-b border-gray-200 mb-6 no-print">
      <ul class="flex flex-wrap -mb-px">
        <li class="mr-2">
          <a href="#" class="inline-block p-4 border-b-2 border-blue-600 rounded-t-lg text-blue-600 font-semibold" 
             onclick="document.getElementById('eventForm').style.display='block'; document.getElementById('eventView').style.display='none'; return false;">
            <i class="fas fa-calendar-plus mr-2"></i>Manage Events
          </a>
        </li>
        <li class="mr-2">
          <a href="#" class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:text-blue-600 hover:border-blue-600" 
             onclick="document.getElementById('eventForm').style.display='none'; document.getElementById('eventView').style.display='block'; return false;">
            <i class="fas fa-eye mr-2"></i>View Timetable
          </a>
        </li>
      </ul>
    </div>

    <!-- Print-only header -->
    <div class="print-only mb-8 text-center">
      <h2 class="text-2xl font-bold">School Timetable</h2>
      <?php if ($selectedSemester !== 'all'): ?>
        <p class="text-lg">Semester: <?php echo htmlspecialchars($selectedSemester); ?></p>
      <?php endif; ?>
      <p>Generated on: <?php echo date('F j, Y'); ?></p>
    </div>
    
    <!-- Form section -->
    <div id="eventForm" class="no-print">
      <!-- Form to add/edit a timetable event -->
      <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="mb-8 bg-gray-50 p-4 rounded shadow">
        <h2 class="text-xl font-semibold mb-4"><?php echo $editEvent ? 'Edit Event' : 'Add New Event'; ?></h2>
        
        <?php if ($editEvent): ?>
          <input type="hidden" name="event_index" value="<?php echo $editIndex; ?>">
        <?php endif; ?>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="block text-gray-700 mb-1">Event Title: <span class="text-red-500">*</span></label>
            <input type="text" name="event_title" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500" 
                  placeholder="e.g. Math Exam" value="<?php echo $editEvent ? htmlspecialchars($editEvent['event_title']) : ''; ?>">
          </div>
          <div>
            <label class="block text-gray-700 mb-1">Class/Section: <span class="text-red-500">*</span></label>
            <input type="text" name="class_section" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500" 
                  placeholder="e.g. 10-A" value="<?php echo $editEvent ? htmlspecialchars($editEvent['class_section']) : ''; ?>">
          </div>
          <div>
            <label class="block text-gray-700 mb-1">Teacher: <span class="text-red-500">*</span></label>
            <input type="text" name="teacher" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500" 
                  placeholder="e.g. Mr. Smith" value="<?php echo $editEvent ? htmlspecialchars($editEvent['teacher']) : ''; ?>">
          </div>
          <div>
            <label class="block text-gray-700 mb-1">Date: <span class="text-red-500">*</span></label>
            <input type="date" name="event_date" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500" 
                  value="<?php echo $editEvent ? htmlspecialchars($editEvent['event_date']) : ''; ?>">
          </div>
          <div>
            <label class="block text-gray-700 mb-1">Time: <span class="text-red-500">*</span></label>
            <input type="time" name="event_time" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500" 
                  value="<?php echo $editEvent ? htmlspecialchars($editEvent['event_time']) : ''; ?>">
          </div>
          <div>
            <label class="block text-gray-700 mb-1">Semester: <span class="text-red-500">*</span></label>
            <input type="text" name="semester" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500" 
                  placeholder="e.g. Fall 2025" value="<?php echo $editEvent ? htmlspecialchars($editEvent['semester']) : ''; ?>">
          </div>
          <div class="md:col-span-3">
            <label class="block text-gray-700 mb-1">Description:</label>
            <textarea name="event_description" rows="3" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500" 
                     placeholder="Enter event details..."><?php echo $editEvent ? htmlspecialchars($editEvent['event_description']) : ''; ?></textarea>
          </div>
        </div>
        <div class="flex flex-wrap justify-between items-center mt-4">
          <?php if ($editEvent): ?>
            <button type="submit" name="edit_event" class="bg-yellow-500 text-white px-6 py-2 rounded hover:bg-yellow-600 transition flex items-center">
              <i class="fas fa-save mr-2"></i> Update Event
            </button>
            <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600 transition ml-2">
              Cancel
            </a>
          <?php else: ?>
            <button type="submit" name="add_event" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 transition flex items-center">
              <i class="fas fa-plus mr-2"></i> Save Event
            </button>
          <?php endif; ?>
        </div>
      </form>

      <hr class="mb-6">

      <!-- Bulk Actions Form -->
      <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" onsubmit="return confirmBulkAction()">
        <div class="flex flex-wrap items-center justify-between mb-4">
          <h2 class="text-2xl font-semibold">Manage Timetable Events</h2>
          
          <div class="flex flex-wrap items-center space-x-2 mt-2 md:mt-0">
            <!-- Semester filter -->
            <select name="semester_filter" onchange="window.location='?semester='+this.value" class="border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
              <option value="all" <?php echo $selectedSemester === 'all' ? 'selected' : ''; ?>>All Semesters</option>
              <?php foreach ($semesters as $sem): ?>
                <option value="<?php echo htmlspecialchars($sem); ?>" <?php echo $selectedSemester === $sem ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($sem); ?>
                </option>
              <?php endforeach; ?>
            </select>
            
            <!-- Bulk actions -->
            <select id="bulk_action" name="bulk_action" class="border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
              <option value="">Bulk Actions</option>
              <option value="publish">Publish Selected</option>
              <option value="unpublish">Unpublish Selected</option>
              <option value="delete">Delete Selected</option>
            </select>
            
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
              Apply
            </button>
          </div>
        </div>
        
        <div class="overflow-x-auto rounded shadow">
          <table class="w-full border-collapse bg-white">
            <thead>
              <tr class="bg-gray-200">
                <th class="border px-4 py-2 w-10">
                  <input type="checkbox" onclick="toggleSelectAll(this)">
                </th>
                <th class="border px-4 py-2">Date</th>
                <th class="border px-4 py-2">Time</th>
                <th class="border px-4 py-2">Event</th>
                <th class="border px-4 py-2">Class/Section</th>
                <th class="border px-4 py-2">Teacher</th>
                <th class="border px-4 py-2">Semester</th>
                <th class="border px-4 py-2">Status</th>
                <th class="border px-4 py-2">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              $hasEvents = false;
              if(!empty($_SESSION['timetable_events'])): 
                foreach($_SESSION['timetable_events'] as $index => $event): 
                  // Filter by semester if selected
                  if ($selectedSemester !== 'all' && (!isset($event['semester']) || $event['semester'] !== $selectedSemester)) {
                    continue;
                  }
                  $hasEvents = true;
              ?>
                <tr class="hover:bg-gray-50">
                  <td class="border px-4 py-2 text-center">
                    <input type="checkbox" name="selected_events[]" value="<?php echo $index; ?>">
                  </td>
                  <td class="border px-4 py-2"><?php echo htmlspecialchars($event['event_date']); ?></td>
                  <td class="border px-4 py-2"><?php echo htmlspecialchars($event['event_time']); ?></td>
                  <td class="border px-4 py-2 font-medium"><?php echo htmlspecialchars($event['event_title']); ?></td>
                  <td class="border px-4 py-2"><?php echo htmlspecialchars($event['class_section']); ?></td>
                  <td class="border px-4 py-2"><?php echo htmlspecialchars($event['teacher']); ?></td>
                  <td class="border px-4 py-2"><?php echo isset($event['semester']) ? htmlspecialchars($event['semester']) : 'Not specified'; ?></td>
                  <td class="border px-4 py-2">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold 
                          <?php echo isset($event['is_published']) && $event['is_published'] ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'; ?>">
                      <?php echo isset($event['is_published']) && $event['is_published'] ? 'Published' : 'Draft'; ?>
                    </span>
                  </td>
                  <td class="border px-4 py-2">
                    <div class="flex space-x-1">
                      <a href="?edit=<?php echo $index; ?>" class="text-blue-500 hover:text-blue-700" title="Edit">
                        <i class="fas fa-edit"></i>
                      </a>
                      <a href="javascript:void(0)" onclick="confirmDelete(<?php echo $index; ?>, '<?php echo htmlspecialchars($event['event_title']); ?>')" 
                         class="text-red-500 hover:text-red-700" title="Delete">
                        <i class="fas fa-trash"></i>
                      </a>
                      <a href="?toggle_publish=<?php echo $index; ?>" class="<?php echo isset($event['is_published']) && $event['is_published'] ? 'text-yellow-500 hover:text-yellow-700' : 'text-green-500 hover:text-green-700'; ?>" 
                         title="<?php echo isset($event['is_published']) && $event['is_published'] ? 'Unpublish' : 'Publish'; ?>">
                        <i class="fas <?php echo isset($event['is_published']) && $event['is_published'] ? 'fa-eye-slash' : 'fa-eye'; ?>"></i>
                      </a>
                    </div>
                  </td>
                </tr>
              <?php 
                endforeach; 
              endif;
              if (!$hasEvents):
              ?>
                <tr>
                  <td colspan="9" class="border px-4 py-6 text-center text-gray-500">
                    <?php echo $selectedSemester !== 'all' ? 'No events scheduled for this semester.' : 'No events scheduled.'; ?>
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </form>
    </div>
    
    <!-- View timetable section -->
    <div id="eventView" class="hidden">
      <div class="flex flex-wrap justify-between items-center mb-4 no-print">
        <h2 class="text-2xl font-semibold">Published Timetable</h2>
        
        <div class="flex space-x-2 mt-2 md:mt-0">
          <!-- Semester filter for public view -->
          <select onchange="window.location='?semester='+this.value+'&view=true'" class="border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="all" <?php echo $selectedSemester === 'all' ? 'selected' : ''; ?>>All Semesters</option>
            <?php foreach ($semesters as $sem): ?>
              <option value="<?php echo htmlspecialchars($sem); ?>" <?php echo $selectedSemester === $sem ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($sem); ?>
              </option>
            <?php endforeach; ?>
          </select>
          
          <button type="button" onclick="printTimetable()" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition flex items-center">
            <i class="fas fa-print mr-2"></i> Print
          </button>
          <a href="#" class="bg-purple-500 text-white px-4 py-2 rounded hover:bg-purple-600 transition flex items-center">
            <i class="fas fa-file-pdf mr-2"></i> Export PDF
          </a>
        </div>
      </div>
      
      <div class="overflow-x-auto rounded shadow">
        <table class="w-full border-collapse bg-white">
          <thead>
            <tr class="bg-gray-200">
              <th class="border px-4 py-2">Date</th>
              <th class="border px-4 py-2">Time</th>
              <th class="border px-4 py-2">Event</th>
              <th class="border px-4 py-2">Class/Section</th>
              <th class="border px-4 py-2">Teacher</th>
              <th class="border px-4 py-2">Semester</th>
              <th class="border px-4 py-2 no-print">Description</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            $hasPublishedEvents = false;
            if(!empty($_SESSION['timetable_events'])): 
              // Sort events by date
              usort($_SESSION['timetable_events'], function($a, $b) {
                return strtotime($a['event_date']) - strtotime($b['event_date']);
              });
              
              foreach($_SESSION['timetable_events'] as $event): 
                // Show only published events
                if (!isset($event['is_published']) || !$event['is_published']) {
                  continue;
                }
                
                // Filter by semester if selected
                if ($selectedSemester !== 'all' && (!isset($event['semester']) || $event['semester'] !== $selectedSemester)) {
                  continue;
                }
                
                $hasPublishedEvents = true;
            ?>
              <tr class="hover:bg-gray-50">
                <td class="border px-4 py-2"><?php echo date('M j, Y', strtotime($event['event_date'])); ?></td>
                <td class="border px-4 py-2"><?php echo date('g:i A', strtotime($event['event_time'])); ?></td>
                <td class="border px-4 py-2 font-medium"><?php echo htmlspecialchars($event['event_title']); ?></td>
                <td class="border px-4 py-2"><?php echo htmlspecialchars($event['class_section']); ?></td>
                <td class="border px-4 py-2"><?php echo htmlspecialchars($event['teacher']); ?></td>
                <td class="border px-4 py-2"><?php echo isset($event['semester']) ? htmlspecialchars($event['semester']) : 'Not specified'; ?></td>
                <td class="border px-4 py-2 no-print"><?php echo htmlspecialchars($event['event_description']); ?></td>
              </tr>
            <?php 
              endforeach; 
            endif;
            if (!$hasPublishedEvents):
            ?>
              <tr>
                <td colspan="7" class="border px-4 py-6 text-center text-gray-500">
                  <?php echo $selectedSemester !== 'all' ? 'No published events for this semester.' : 'No published events.'; ?>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
    
    <!-- Admin actions footer -->
    <div class="mt-8 pt-4 border-t border-gray-200 text-center text-gray-600 text-sm no-print">
      <p>School Timetable Administration System © <?php echo date('Y'); ?></p>
    </div>
  </div>
  
  <script>
    // Set the default view based on URL parameter
    document.addEventListener('DOMContentLoaded', function() {
      <?php if (isset($_GET['view']) && $_GET['view'] === 'true'): ?>
        document.getElementById('eventForm').style.display = 'none';
        document.getElementById('eventView').style.display = 'block';
      <?php endif; ?>
    });
  </script>
</body>
</html>