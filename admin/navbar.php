<?php
// Get admin info from session
$admin_username = isset($_SESSION['admin_username']) ? $_SESSION['admin_username'] : 'Admin';
$admin_email = isset($_SESSION['admin_email']) ? $_SESSION['admin_email'] : 'admin@mawegottc.edu';

// Determine greeting based on time
$hour = date('H');
if ($hour < 12) {
    $greeting = "Good Morning";
    $greetingIcon = "fa-sun";
    $greetingColor = "text-yellow-500";
} elseif ($hour < 18) {
    $greeting = "Good Afternoon";
    $greetingIcon = "fa-cloud-sun";
    $greetingColor = "text-orange-500";
} else {
    $greeting = "Good Evening";
    $greetingIcon = "fa-moon";
    $greetingColor = "text-indigo-500";
}

// Get current page
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<nav class="bg-white shadow-md sticky top-0 z-40" style="will-change: transform;">
    <div class="max-w-7xl mx-auto px-6 py-4">
        <div class="flex items-center justify-between">
            <!-- Left Section: Back Button & Greeting -->
            <div class="flex items-center gap-4">
                <?php if ($currentPage !== 'admin_dashboard.php'): ?>
                <a href="admin_dashboard.php" class="flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition font-semibold">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
                <?php endif; ?>
                
                <div class="hidden md:flex items-center gap-2">
                    <i class="fas <?php echo $greetingIcon; ?> <?php echo $greetingColor; ?> text-xl"></i>
                    <div>
                        <p class="text-sm font-semibold text-gray-800"><?php echo $greeting; ?>, <span class="text-green-600"><?php echo htmlspecialchars($admin_username); ?></span></p>
                        <p class="text-xs text-gray-500"><?php echo htmlspecialchars($admin_email); ?></p>
                    </div>
                </div>
            </div>

            <!-- Center Section: Date & Time -->
            <div class="hidden lg:flex items-center gap-6 text-center">
                <div class="text-sm">
                    <p class="font-semibold text-gray-800" id="currentDate">Loading...</p>
                    <p class="text-xs text-gray-500">Date</p>
                </div>
                <div class="text-sm">
                    <p class="font-semibold text-gray-800" id="currentTime">Loading...</p>
                    <p class="text-xs text-gray-500">Time</p>
                </div>
                <div class="text-sm">
                    <p class="font-semibold text-gray-800">Mawego TTC</p>
                    <p class="text-xs text-gray-500">Location</p>
                </div>
            </div>

            <!-- Right Section: Admin Info & Logout -->
            <div class="flex items-center gap-4">
                <div class="hidden sm:flex items-center gap-2 text-right">
                    <div>
                        <p class="text-sm font-semibold text-gray-800"><?php echo htmlspecialchars($admin_username); ?></p>
                        <p class="text-xs text-gray-500">Administrator</p>
                    </div>
                    <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-green-600 rounded-full flex items-center justify-center text-white font-bold">
                        <?php echo strtoupper(substr($admin_username, 0, 1)); ?>
                    </div>
                </div>
                
                <a href="logout.php" class="flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition font-semibold">
                    <i class="fas fa-sign-out-alt"></i> <span class="hidden sm:inline">Logout</span>
                </a>
            </div>
        </div>

        <!-- Mobile Section: Date & Time -->
        <div class="md:hidden mt-4 grid grid-cols-3 gap-2 text-center text-xs">
            <div>
                <p class="font-semibold text-gray-800" id="mobileDate">Loading...</p>
                <p class="text-gray-500">Date</p>
            </div>
            <div>
                <p class="font-semibold text-gray-800" id="mobileTime">Loading...</p>
                <p class="text-gray-500">Time</p>
            </div>
            <div>
                <p class="font-semibold text-gray-800">Mawego TTC</p>
                <p class="text-gray-500">Location</p>
            </div>
        </div>
    </div>
</nav>

<script>
    function updateDateTime() {
        const now = new Date();
        
        // Format date
        const dateOptions = { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' };
        const dateString = now.toLocaleDateString('en-US', dateOptions);
        
        // Format time
        const timeString = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        
        // Update desktop elements
        document.getElementById('currentDate').textContent = dateString;
        document.getElementById('currentTime').textContent = timeString;
        
        // Update mobile elements
        document.getElementById('mobileDate').textContent = dateString;
        document.getElementById('mobileTime').textContent = timeString;
    }
    
    // Update immediately
    updateDateTime();
    
    // Update every second
    setInterval(updateDateTime, 1000);
</script>

<style>
    /* Prevent page flicker on navigation */
    html {
        scroll-behavior: auto;
    }
    
    body {
        background-color: #f3f4f6;
    }
    
    /* Smooth fade-in for page content */
    main {
        animation: fadeIn 0.3s ease-in;
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0.95;
        }
        to {
            opacity: 1;
        }
    }
    
    /* Optimize sidebar performance */
    aside {
        will-change: auto;
        contain: layout style paint;
    }
    
    /* Smooth link transitions */
    a {
        transition: all 0.2s ease;
    }
</style>
