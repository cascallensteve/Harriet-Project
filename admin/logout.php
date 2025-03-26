<?php
session_start();

// Check if the user is logged in
if (isset($_SESSION['admin_id'])) {
    $admin_name = $_SESSION['admin_username'];
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Logout</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <style>
            /* Custom animations */
            @keyframes fadeIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }

            @keyframes slideUp {
                from { transform: translate(-50%, -40%); }
                to { transform: translate(-50%, -50%); }
            }

            @keyframes gradientShift {
                0% { background-position: 0% 50%; }
                50% { background-position: 100% 50%; }
                100% { background-position: 0% 50%; }
            }

            .gradient-text {
                background: linear-gradient(45deg, #4F46E5, #EC4899, #F59E0B);
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
                background-size: 300% 300%;
                animation: gradientShift 6s ease infinite;
            }

            .modal {
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                background: linear-gradient(145deg, #ffffff, #f8fafc);
                padding: 2rem;
                border-radius: 1rem;
                box-shadow: 0 10px 30px rgba(0,0,0,0.15);
                z-index: 1000;
                text-align: center;
                animation: slideUp 0.5s cubic-bezier(0.4, 0, 0.2, 1), fadeIn 0.3s ease;
            }

            .overlay {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0,0,0,0.5);
                z-index: 999;
                animation: fadeIn 0.3s ease;
            }

            .button-animate {
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                background-size: 200% auto;
                position: relative;
                overflow: hidden;
            }

            .button-animate:hover {
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            }

            .yes-btn {
                background: linear-gradient(45deg, #4F46E5, #6366F1);
                color: white;
            }

            .no-btn {
                background: linear-gradient(45deg, #64748B, #94A3B8);
                color: white;
            }

            .progress-bar {
                width: 100%;
                height: 4px;
                background: #e2e8f0;
                border-radius: 2px;
                margin-top: 1.5rem;
                overflow: hidden;
            }

            .progress-fill {
                width: 0%;
                height: 100%;
                background: linear-gradient(90deg, #4F46E5, #6366F1);
                transition: width 2s linear;
            }

            .spinner {
                width: 40px;
                height: 40px;
                border: 4px solid #f3f3f3;
                border-top: 4px solid #4F46E5;
                border-radius: 50%;
                animation: spin 1s linear infinite;
                margin: 1rem auto;
            }

            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
        </style>
    </head>
    <body class="bg-gradient-to-br from-gray-100 to-gray-200">
        <!-- Confirmation Modal -->
        <div class="overlay" id="overlay"></div>
        <div class="modal" id="confirmationModal">
            <h2 class="text-2xl font-bold mb-6 gradient-text">Logout Confirmation</h2>
            <p class="text-gray-600 mb-6">Are you sure you want to log out?</p>
            <div class="flex justify-center gap-4">
                <button onclick="handleLogout(true)" class="button-animate yes-btn px-6 py-3 rounded-lg font-medium">
                    Yes, Logout
                </button>
                <button onclick="handleLogout(false)" class="button-animate no-btn px-6 py-3 rounded-lg font-medium">
                    Cancel
                </button>
            </div>
        </div>

        <!-- Thank You Modal (hidden by default) -->
        <div class="modal hidden" id="thankYouModal">
            <h2 class="text-2xl font-bold mb-4 gradient-text">See You Soon!</h2>
            <p class="text-gray-600 mb-6">Thanks for your time, <?php echo $admin_name; ?>! 😊</p>
            <div class="spinner"></div>
            <p class="text-gray-500 text-sm mt-4">Redirecting to homepage...</p>
            <div class="progress-bar">
                <div class="progress-fill"></div>
            </div>
        </div>

        <script>
            // Handle logout choice
            function handleLogout(confirmed) {
                const confirmationModal = document.getElementById('confirmationModal');
                const thankYouModal = document.getElementById('thankYouModal');
                const overlay = document.getElementById('overlay');
                const progressFill = document.querySelector('.progress-fill');

                if (confirmed) {
                    // Show thank you modal and redirect
                    confirmationModal.classList.add('hidden');
                    thankYouModal.classList.remove('hidden');
                    progressFill.style.width = '100%';
                    
                    setTimeout(() => {
                        window.location.href = 'index.php';
                    }, 2000);

                    // Destroy session
                    fetch('destroy_session.php');
                } else {
                    // Animate modal exit
                    confirmationModal.style.animation = 'fadeOut 0.3s ease';
                    setTimeout(() => {
                        window.history.back();
                    }, 300);
                }
            }
        </script>
    </body>
    </html>
    <?php
} else {
    header("Location: admin_login.php");
    exit();
}
?>