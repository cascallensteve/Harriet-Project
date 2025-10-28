<?php
session_start();
require_once '../includes/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    exit('Unauthorized');
}

if (!isset($_GET['id'])) {
    exit('Request ID not provided');
}

$request_id = $_GET['id'];

$query = "SELECT * FROM requests WHERE request_id = ?";
$stmt = $conn->prepare($query);
$stmt->execute([$request_id]);
$request = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$request) {
    exit('Request not found');
}
?>

<form method="POST" action="admin_requests.php" class="space-y-6">
    <input type="hidden" name="request_id" value="<?php echo $request['request_id']; ?>">

    <!-- Student Information -->
    <div>
        <h4 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-user-circle mr-2 text-blue-600"></i> Student Information
        </h4>
        <div class="grid grid-cols-2 gap-4 bg-gray-50 p-4 rounded-lg">
            <div>
                <p class="text-xs text-gray-600 font-semibold">Full Name</p>
                <p class="text-sm font-semibold text-gray-800"><?php echo htmlspecialchars($request['full_name']); ?></p>
            </div>
            <div>
                <p class="text-xs text-gray-600 font-semibold">Student ID</p>
                <p class="text-sm font-semibold text-gray-800"><?php echo htmlspecialchars($request['student_id']); ?></p>
            </div>
            <div>
                <p class="text-xs text-gray-600 font-semibold">Email</p>
                <p class="text-sm font-semibold text-gray-800"><?php echo htmlspecialchars($request['email']); ?></p>
            </div>
            <div>
                <p class="text-xs text-gray-600 font-semibold">Intake</p>
                <p class="text-sm font-semibold text-gray-800"><?php echo htmlspecialchars($request['intake']); ?></p>
            </div>
            <div>
                <p class="text-xs text-gray-600 font-semibold">Course</p>
                <p class="text-sm font-semibold text-gray-800"><?php echo htmlspecialchars($request['course']); ?></p>
            </div>
        </div>
    </div>

    <!-- Request Information -->
    <div>
        <h4 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-clipboard-list mr-2 text-blue-600"></i> Request Information
        </h4>
        <div class="grid grid-cols-2 gap-4 bg-gray-50 p-4 rounded-lg">
            <div>
                <p class="text-xs text-gray-600 font-semibold">Request Type</p>
                <p class="text-sm font-semibold text-gray-800"><?php echo htmlspecialchars($request['request_type']); ?></p>
            </div>
            <div>
                <p class="text-xs text-gray-600 font-semibold">Department</p>
                <p class="text-sm font-semibold text-gray-800"><?php echo htmlspecialchars($request['department']); ?></p>
            </div>
            <div class="col-span-2">
                <p class="text-xs text-gray-600 font-semibold">Request Details</p>
                <p class="text-sm text-gray-800 mt-1 bg-white p-3 rounded border border-gray-300">
                    <?php echo nl2br(htmlspecialchars($request['request_details'])); ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Status Update -->
    <div>
        <h4 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-tasks mr-2 text-green-600"></i> Update Status
        </h4>
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                    <option value="Pending" <?php echo $request['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="In Progress" <?php echo $request['status'] === 'In Progress' ? 'selected' : ''; ?>>In Progress</option>
                    <option value="Resolved" <?php echo $request['status'] === 'Resolved' ? 'selected' : ''; ?>>Resolved</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Admin Notes</label>
                <textarea name="admin_notes" rows="4" placeholder="Add your notes here..." 
                          class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 resize-none">
<?php echo htmlspecialchars($request['admin_notes'] ?? ''); ?></textarea>
            </div>

            <?php if ($request['admin_notes']): ?>
                <div class="bg-blue-50 border-l-4 border-blue-600 p-4 rounded">
                    <p class="text-xs text-gray-600 font-semibold mb-1">Previous Notes</p>
                    <p class="text-sm text-gray-800"><?php echo nl2br(htmlspecialchars($request['admin_notes'])); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Timestamps -->
    <div class="bg-gray-50 p-4 rounded-lg">
        <div class="grid grid-cols-2 gap-4 text-xs">
            <div>
                <p class="text-gray-600 font-semibold">Created</p>
                <p class="text-gray-800"><?php echo date('M d, Y H:i', strtotime($request['created_at'])); ?></p>
            </div>
            <div>
                <p class="text-gray-600 font-semibold">Last Updated</p>
                <p class="text-gray-800"><?php echo date('M d, Y H:i', strtotime($request['updated_at'])); ?></p>
            </div>
        </div>
    </div>

    <!-- Submit Button -->
    <button type="submit" name="update_status" class="w-full bg-gradient-to-r from-green-600 to-green-500 text-white font-bold py-3 px-6 rounded-lg hover:from-green-700 hover:to-green-600 transition">
        <i class="fas fa-save mr-2"></i> Update Request
    </button>
</form>
