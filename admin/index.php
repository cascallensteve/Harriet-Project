<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel</title>
  
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      min-height: 100vh;
    }
    
    /* Preloader Styles with improved animation */
    #preloader {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 9999;
      transition: opacity 0.8s ease;
    }
    
    #preloader.hidden {
      opacity: 0;
      pointer-events: none;
    }
    
    .spinner {
      width: 80px;
      height: 80px;
      filter: drop-shadow(0 0 8px rgba(63, 81, 181, 0.3));
      animation: pulse 2s ease-in-out infinite alternate, spin 3s linear infinite;
    }
    
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
    
    @keyframes pulse {
      0% { transform: scale(0.95) rotate(0deg); }
      100% { transform: scale(1.05) rotate(360deg); }
    }
    
    /* Card hover effects */
    .card-hover {
      transition: all 0.3s ease;
      box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    }
    
    .card-hover:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }
    
    /* Carousel enhancements */
    .carousel-container {
      border-radius: 1rem;
      overflow: hidden;
      box-shadow: 0 15px 25px rgba(0,0,0,0.1);
    }
    
    .carousel img {
      transition: all 1.2s ease;
    }
    
    /* Button styles */
    .btn-gradient {
      background: linear-gradient(135deg, #4776E6 0%, #8E54E9 100%);
      transition: all 0.3s ease;
    }
    
    .btn-gradient:hover {
      background: linear-gradient(135deg, #3461c1 0%, #7c46d4 100%);
      transform: translateY(-2px);
      box-shadow: 0 7px 14px rgba(50, 50, 93, 0.1), 0 3px 6px rgba(0, 0, 0, 0.08);
    }
    
    /* Social icons animation */
    .social-icon {
      transition: all 0.3s ease;
    }
    
    .social-icon:hover {
      transform: translateY(-3px) scale(1.1);
    }
    
    /* Page transition */
    .page-content {
      animation: fadeIn 1s ease-out;
    }
    
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>

<body class="flex flex-col items-center justify-center min-h-screen text-gray-900 py-8">
  <!-- Preloader with improved animation -->
  <div id="preloader">
    <svg class="spinner" viewBox="0 0 50 50">
      <defs>
        <linearGradient id="grad" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" style="stop-color:#4776E6; stop-opacity:1" />
          <stop offset="100%" style="stop-color:#8E54E9; stop-opacity:1" />
        </linearGradient>
      </defs>
      <circle cx="25" cy="25" r="20" fill="none" stroke="url(#grad)" stroke-width="4" stroke-linecap="round" stroke-dasharray="60, 120" />
    </svg>
  </div>
  
  <!-- Main Content Container -->
  <div class="page-content w-full max-w-4xl mx-auto px-4">
    <!-- Header with Logo -->
    <div class="flex items-center justify-center mb-8">
      <div class="bg-white p-4 rounded-full shadow-lg">
        <img src="../assets/images/mawego.jpg" alt="Admin Logo" class="h-16 w-auto">
      </div>
    </div>
    
    <!-- Main Sections Container -->
    <div class="grid md:grid-cols-5 gap-6">
      <!-- Left Sidebar - Quick Stats -->
      <div class="md:col-span-2">
        <div class="bg-white rounded-xl shadow-lg p-6 card-hover mb-6">
          <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-chart-line mr-2 text-purple-600"></i>
            System Status
          </h3>
          
          <div class="space-y-4">
            <div class="flex justify-between items-center">
              <span class="text-gray-600">Server Uptime</span>
              <div class="flex items-center">
                <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Online</span>
              </div>
            </div>
            
            <div>
              <div class="flex justify-between text-sm mb-1">
                <span>Memory Usage</span>
                <span class="font-medium">67%</span>
              </div>
              <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-blue-600 h-2 rounded-full" style="width: 67%"></div>
              </div>
            </div>
            
            <div>
              <div class="flex justify-between text-sm mb-1">
                <span>CPU Load</span>
                <span class="font-medium">42%</span>
              </div>
              <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-purple-600 h-2 rounded-full" style="width: 42%"></div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-lg p-6 card-hover">
          <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-bolt mr-2 text-yellow-500"></i>
            Quick Actions
          </h3>
          
          <div class="grid grid-cols-2 gap-3">
            <button class="p-3 bg-blue-50 rounded-lg text-blue-700 hover:bg-blue-100 transition">
              <i class="fas fa-users mb-1"></i>
              <span class="block text-xs">Users</span>
            </button>
            <button class="p-3 bg-purple-50 rounded-lg text-purple-700 hover:bg-purple-100 transition">
              <i class="fas fa-cog mb-1"></i>
              <span class="block text-xs">Settings</span>
            </button>
            <button class="p-3 bg-green-50 rounded-lg text-green-700 hover:bg-green-100 transition">
              <i class="fas fa-file mb-1"></i>
              <span class="block text-xs">Reports</span>
            </button>
            <button class="p-3 bg-yellow-50 rounded-lg text-yellow-700 hover:bg-yellow-100 transition">
              <i class="fas fa-bell mb-1"></i>
              <span class="block text-xs">Alerts</span>
            </button>
          </div>
        </div>
      </div>
      
      <!-- Main Content Area -->
      <div class="md:col-span-3 flex flex-col">
        <!-- Enhanced Carousel -->
        <div class="carousel-container relative w-full h-56 overflow-hidden mb-6">
          <div class="carousel w-full h-full relative">
            <img src="../assets/images/admin1.jpg" alt="Image 1" class="absolute w-full h-full object-cover opacity-100 transition-opacity duration-1000 transform translate-x-0">
            <img src="../assets/images/admin2.jpg" alt="Image 2" class="absolute w-full h-full object-cover opacity-0 transition-opacity duration-1000 transform translate-x-full">
            <img src="../assets/images/admin1.jpg" alt="Image 3" class="absolute w-full h-full object-cover opacity-0 transition-opacity duration-1000 transform translate-x-full">
            
            <!-- Carousel Indicators -->
            <div class="absolute bottom-4 left-0 right-0 flex justify-center space-x-2">
              <button class="w-2 h-2 rounded-full bg-white bg-opacity-70 indicator active"></button>
              <button class="w-2 h-2 rounded-full bg-white bg-opacity-40 indicator"></button>
              <button class="w-2 h-2 rounded-full bg-white bg-opacity-40 indicator"></button>
            </div>
            
            <!-- Carousel Arrows -->
            <button class="absolute left-2 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-30 rounded-full p-2 text-white hover:bg-opacity-50 transition">
              <i class="fas fa-chevron-left"></i>
            </button>
            <button class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-30 rounded-full p-2 text-white hover:bg-opacity-50 transition">
              <i class="fas fa-chevron-right"></i>
            </button>
          </div>
        </div>
        
        <!-- Admin Panel Login Card -->
        <div class="bg-white rounded-xl shadow-lg p-6 card-hover text-center">
          <div class="inline-block p-4 bg-blue-50 rounded-full mb-4">
            <i class="fas fa-user-shield text-3xl text-blue-600"></i>
          </div>
          
          <h2 class="text-2xl font-semibold mb-2 text-gray-800">Admin Panel</h2>
          <p class="mb-6 text-gray-600">Welcome to the enhanced admin dashboard. Please log in to access all system management features.</p>
          
          <a href="admin_login.php" class="btn-gradient text-white py-3 px-6 rounded-lg font-medium inline-flex items-center justify-center w-full md:w-auto">
            <i class="fas fa-sign-in-alt mr-2"></i>
            Admin Login
          </a>
          
          <div class="mt-6 pt-4 border-t border-gray-100 text-gray-500 text-sm flex justify-center items-center">
            <i class="fas fa-shield-alt mr-2"></i>
            Secure access with SSL encryption
          </div>
        </div>
      </div>
    </div>
    
    <!-- Footer Section -->
    <footer class="mt-12 py-4 text-center">
      <div class="bg-white rounded-xl shadow-md py-6 px-4">
        <div class="font-medium text-gray-700">&copy; 2025 Mawego TTC. All rights reserved.</div>
        
        <div class="flex justify-center space-x-6 mt-4">
          <a href="#" class="social-icon text-blue-600 hover:text-blue-800">
            <i class="fab fa-facebook-f text-lg"></i>
          </a>
          <a href="#" class="social-icon text-blue-400 hover:text-blue-600">
            <i class="fab fa-twitter text-lg"></i>
          </a>
          <a href="#" class="social-icon text-pink-600 hover:text-pink-800">
            <i class="fab fa-instagram text-lg"></i>
          </a>
          <a href="#" class="social-icon text-blue-700 hover:text-blue-900">
            <i class="fab fa-linkedin-in text-lg"></i>
          </a>
        </div>
      </div>
    </footer>
  </div>
  
  <!-- JavaScript -->
  <script>
    // Preloader
    window.addEventListener("load", function() {
      const preloader = document.getElementById("preloader");
      preloader.classList.add("hidden");
      setTimeout(() => {
        preloader.style.display = "none";
      }, 800);
    });
    
    // Enhanced Carousel with indicators
    document.addEventListener("DOMContentLoaded", function() {
      let index = 0;
      const images = document.querySelectorAll(".carousel img");
      const indicators = document.querySelectorAll(".indicator");
      
      function showImage(idx) {
        // Hide all images
        images.forEach((img, i) => {
          img.classList.remove("opacity-100", "translate-x-0");
          img.classList.add("opacity-0", i < idx ? "-translate-x-full" : "translate-x-full");
        });
        
        // Update indicators
        indicators.forEach((dot, i) => {
          if (i === idx) {
            dot.classList.add("bg-opacity-70");
            dot.classList.remove("bg-opacity-40");
          } else {
            dot.classList.remove("bg-opacity-70");
            dot.classList.add("bg-opacity-40");
          }
        });
        
        // Show current image
        images[idx].classList.remove("opacity-0", "translate-x-full", "-translate-x-full");
        images[idx].classList.add("opacity-100", "translate-x-0");
      }
      
      function showNextImage() {
        index = (index + 1) % images.length;
        showImage(index);
      }
      
      // Set up carousel navigation
      const prevBtn = document.querySelector(".carousel button:first-of-type");
      const nextBtn = document.querySelector(".carousel button:last-of-type");
      
      if (prevBtn) {
        prevBtn.addEventListener("click", function() {
          index = (index - 1 + images.length) % images.length;
          showImage(index);
        });
      }
      
      if (nextBtn) {
        nextBtn.addEventListener("click", function() {
          showNextImage();
        });
      }
      
      // Set up indicator clicks
      indicators.forEach((dot, i) => {
        dot.addEventListener("click", function() {
          index = i;
          showImage(index);
        });
      });
               
      // Start automatic slideshow
      setInterval(showNextImage, 5000); // 5 seconds interval
    });
  </script>
</body>
</html>