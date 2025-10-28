<?php
session_start();
require_once __DIR__ . '/../includes/db.php'; // Ensure this file returns a PDO instance in $conn

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$admin_id = isset($_SESSION['admin_id']) ? $_SESSION['admin_id'] : 1;

// Fetch admin data
$sql  = "SELECT admin_username, email, phone, address, facebook, twitter, linkedin, avatar, 
         last_login_ip, last_device, last_updated, theme_preference, font_size, 
         notification_email, notification_sms, language_preference, timezone, 
         accessibility_high_contrast, auto_logout_time
         FROM admin_details WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$admin_id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

// Set default values
$userFullName = $row['admin_username'] ?? "Laura Owens";
$userEmail    = $row['email'] ?? "laura@nicelydone.club";
$userPhone    = $row['phone'] ?? "";
$userAddress  = $row['address'] ?? "";
$facebook     = $row['facebook'] ?? "";
$twitter      = $row['twitter'] ?? "";
$linkedin     = $row['linkedin'] ?? "";
$avatarPath   = $row['avatar'] ?? "";
$lastLoginIP  = $row['last_login_ip'] ?? "Unknown";
$lastDevice   = $row['last_device'] ?? "Unknown";
$lastUpdated  = $row['last_updated'] ?? "Never";

// UI Preferences
$themePreference = $row['theme_preference'] ?? "light";
$fontSize = $row['font_size'] ?? "medium";

// Notification Settings
$notificationEmail = $row['notification_email'] ?? 1;
$notificationSMS = $row['notification_sms'] ?? 0;

// Language & Region
$languagePreference = $row['language_preference'] ?? "en";
$timezone = $row['timezone'] ?? "UTC";

// Accessibility
$highContrast = $row['accessibility_high_contrast'] ?? 0;

// Security
$autoLogoutTime = $row['auto_logout_time'] ?? 30; // minutes

// Capture User IP and Device Info
$userIP    = $_SERVER['REMOTE_ADDR'];
$userAgent = $_SERVER['HTTP_USER_AGENT'];

// Get first letter of user's name for avatar placeholder
$avatarInitials = !empty($userFullName) ? strtoupper(substr($userFullName, 0, 1)) : "U";

// Handle form submission for updating profile
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $updatedName  = $_POST['full_name'] ?? $userFullName;
        $updatedEmail = $_POST['email'] ?? $userEmail;
        $updatedPhone = $_POST['phone'] ?? $userPhone;
        $updatedAddress = $_POST['address'] ?? $userAddress;
        $updatedFacebook = $_POST['facebook'] ?? $facebook;
        $updatedTwitter = $_POST['twitter'] ?? $twitter;
        $updatedLinkedIn = $_POST['linkedin'] ?? $linkedin;

        // Handle avatar upload
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $uploadDir  = "uploads/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $fileName   = time() . '_' . basename($_FILES['avatar']['name']); // Add timestamp to avoid name conflicts
            $targetPath = $uploadDir . $fileName;
            
            // Validate file type
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            $fileType = $_FILES['avatar']['type'];
            
            if (in_array($fileType, $allowedTypes) && move_uploaded_file($_FILES['avatar']['tmp_name'], $targetPath)) {
                $avatarPath = $targetPath;
            } else {
                $errorMessage = "Invalid file type. Please upload a JPEG, PNG, or GIF image.";
            }
        }

        // Update Profile Data in DB
        $updateSql = "UPDATE admins SET admin_username = ?, email = ?, phone = ?, address = ?, 
                      facebook = ?, twitter = ?, linkedin = ?, avatar = ?, 
                      last_login_ip = ?, last_device = ?, last_updated = NOW() 
                      WHERE id = ?";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->execute([
            $updatedName, $updatedEmail, $updatedPhone, $updatedAddress, 
            $updatedFacebook, $updatedTwitter, $updatedLinkedIn, $avatarPath, 
            $userIP, $userAgent, $admin_id
        ]);

        $successMessage = "Profile updated successfully!";
    }

    if (isset($_POST['change_password'])) {
        $currentPassword = $_POST['current_password'];
        $newPassword = $_POST['new_password'];
        $confirmPassword = $_POST['confirm_password'];
        
        // Verify current password
        $passwordSql = "SELECT password FROM admins WHERE id = ?";
        $passwordStmt = $conn->prepare($passwordSql);
        $passwordStmt->execute([$admin_id]);
        $storedPassword = $passwordStmt->fetchColumn();
        
        if (password_verify($currentPassword, $storedPassword)) {
            if ($newPassword === $confirmPassword) {
                // Check password strength
                if (strlen($newPassword) >= 8) {
                    $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
                    
                    // Update Password in DB
                    $updatePassSql = "UPDATE admins SET password = ? WHERE id = ?";
                    $updatePassStmt = $conn->prepare($updatePassSql);
                    $updatePassStmt->execute([$hashedPassword, $admin_id]);
                    
                    $successMessage = "Password updated successfully!";
                } else {
                    $errorMessage = "Password must be at least 8 characters long.";
                }
            } else {
                $errorMessage = "New passwords do not match.";
            }
        } else {
            $errorMessage = "Current password is incorrect.";
        }
    }
    
    // Handle UI preferences
    if (isset($_POST['update_ui_preferences'])) {
        $themePreference = $_POST['theme_preference'];
        $fontSize = $_POST['font_size'];
        
        $updateUiSql = "UPDATE admins SET theme_preference = ?, font_size = ? WHERE id = ?";
        $updateUiStmt = $conn->prepare($updateUiSql);
        $updateUiStmt->execute([$themePreference, $fontSize, $admin_id]);
        
        $successMessage = "UI preferences updated!";
    }
    
    // Handle notification settings
    if (isset($_POST['update_notifications'])) {
        $notificationEmail = isset($_POST['notification_email']) ? 1 : 0;
        $notificationSMS = isset($_POST['notification_sms']) ? 1 : 0;
        
        $updateNotifSql = "UPDATE admins SET notification_email = ?, notification_sms = ? WHERE id = ?";
        $updateNotifStmt = $conn->prepare($updateNotifSql);
        $updateNotifStmt->execute([$notificationEmail, $notificationSMS, $admin_id]);
        
        $successMessage = "Notification preferences updated!";
    }
    
    // Handle language and region settings
    if (isset($_POST['update_language_region'])) {
        $languagePreference = $_POST['language_preference'];
        $timezone = $_POST['timezone'];
        
        $updateLangSql = "UPDATE admins SET language_preference = ?, timezone = ? WHERE id = ?";
        $updateLangStmt = $conn->prepare($updateLangSql);
        $updateLangStmt->execute([$languagePreference, $timezone, $admin_id]);
        
        $successMessage = "Language and region settings updated!";
    }
    
    // Handle accessibility settings
    if (isset($_POST['update_accessibility'])) {
        $highContrast = isset($_POST['high_contrast']) ? 1 : 0;
        
        $updateAccessSql = "UPDATE admins SET accessibility_high_contrast = ? WHERE id = ?";
        $updateAccessStmt = $conn->prepare($updateAccessSql);
        $updateAccessStmt->execute([$highContrast, $admin_id]);
        
        $successMessage = "Accessibility settings updated!";
    }
    
    // Handle security settings
    if (isset($_POST['update_security'])) {
        $autoLogoutTime = $_POST['auto_logout_time'];
        
        $updateSecuritySql = "UPDATE admins SET auto_logout_time = ? WHERE id = ?";
        $updateSecurityStmt = $conn->prepare($updateSecuritySql);
        $updateSecurityStmt->execute([$autoLogoutTime, $admin_id]);
        
        $successMessage = "Security settings updated!";
    }
}

// Fetch login history
$loginHistorySql = "SELECT login_time, ip_address, device_info FROM login_history 
                    WHERE admin_id = ? ORDER BY login_time DESC LIMIT 5";
$loginHistoryStmt = $conn->prepare($loginHistorySql);
$loginHistoryStmt->execute([$admin_id]);
$loginHistory = $loginHistoryStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="<?php echo $languagePreference; ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Settings</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <style>
    /* Font Size Adjustments */
    .font-size-small { font-size: 0.875rem; }
    .font-size-medium { font-size: 1rem; }
    .font-size-large { font-size: 1.125rem; }
    
    /* High Contrast Mode */
    .high-contrast {
      background-color: #000 !important;
      color: #fff !important;
    }
    .high-contrast input, .high-contrast select {
      background-color: #333 !important;
      color: #fff !important;
      border: 1px solid #fff !important;
    }
    .high-contrast button {
      background-color: #fff !important;
      color: #000 !important;
    }
    
    /* Theme Adjustments */
    .theme-dark {
      background-color: #1a202c;
      color: #e2e8f0;
    }
    .theme-dark .bg-white {
      background-color: #2d3748;
      color: #e2e8f0;
    }
    .theme-dark input, .theme-dark select {
      background-color: #4a5568;
      color: #e2e8f0;
      border-color: #718096;
    }
    
    /* Password Strength Meter */
    .password-strength-meter {
      height: 10px;
      width: 100%;
      background-color: #e2e8f0;
      border-radius: 5px;
      margin-top: 5px;
    }
    .strength-weak { width: 33%; background-color: #f56565; }
    .strength-medium { width: 66%; background-color: #ecc94b; }
    .strength-strong { width: 100%; background-color: #48bb78; }
    
    /* Tabs */
    .tab-active {
      border-bottom: 2px solid #4299e1;
      color: #4299e1;
    }
  </style>
</head>
<body class="bg-gray-100 <?php echo $themePreference === 'dark' ? 'theme-dark' : ''; ?> <?php echo $highContrast ? 'high-contrast' : ''; ?> font-size-<?php echo $fontSize; ?>">

  <div class="flex min-h-screen">
    <main class="flex-1 p-6 overflow-y-auto">
      <div class="max-w-4xl mx-auto">

        <h2 class="text-2xl font-bold mb-2">Settings</h2>
        <p class="text-gray-600 mb-6">Manage your profile and preferences.</p>
        
        <?php if (isset($successMessage)): ?>
          <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <?php echo $successMessage; ?>
          </div>
        <?php endif; ?>
        
        <?php if (isset($errorMessage)): ?>
          <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?php echo $errorMessage; ?>
          </div>
        <?php endif; ?>
        
        <!-- Tabs -->
        <div class="flex border-b mb-6">
          <button class="tab-btn px-4 py-2 tab-active" data-tab="profile">Profile</button>
          <button class="tab-btn px-4 py-2" data-tab="security">Security</button>
          <button class="tab-btn px-4 py-2" data-tab="appearance">Appearance</button>
          <button class="tab-btn px-4 py-2" data-tab="notifications">Notifications</button>
          <button class="tab-btn px-4 py-2" data-tab="language">Language & Region</button>
          <button class="tab-btn px-4 py-2" data-tab="accessibility">Accessibility</button>
        </div>
        
        <!-- Profile Section -->
        <div id="profile-tab" class="tab-content">
          <div class="bg-white rounded shadow p-6 mb-6">
            <h3 class="text-lg font-bold mb-4">Profile Information</h3>
            <form action="settings.php" method="post" enctype="multipart/form-data" class="space-y-4">
              <div class="mb-4">
                <label class="block font-medium text-gray-700">Full Name</label>
                <input type="text" name="full_name" value="<?php echo htmlspecialchars($userFullName); ?>" class="block w-full p-2 border rounded">
              </div>
              
              <div class="mb-4">
                <label class="block font-medium text-gray-700">Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($userEmail); ?>" class="block w-full p-2 border rounded">
              </div>
              
              <div class="mb-4">
                <label class="block font-medium text-gray-700">Phone Number</label>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($userPhone); ?>" class="block w-full p-2 border rounded">
              </div>
              
              <div class="mb-4">
                <label class="block font-medium text-gray-700">Address</label>
                <input type="text" name="address" value="<?php echo htmlspecialchars($userAddress); ?>" class="block w-full p-2 border rounded">
              </div>
              
              <div class="mb-4">
                <label class="block font-medium text-gray-700">Avatar</label>
                <div id="avatarPreview" class="mb-2">
                  <?php if (!empty($avatarPath)): ?>
                    <img src="<?php echo htmlspecialchars($avatarPath); ?>" 
                         alt="User Avatar" 
                         class="w-24 h-24 rounded-full object-cover border">
                  <?php else: ?>
                    <div class="w-24 h-24 bg-gray-200 rounded-full flex items-center justify-center text-2xl text-gray-600">
                      <?php echo $avatarInitials; ?>
                    </div>
                  <?php endif; ?>
                </div>
                <input type="file" id="avatarInput" name="avatar" class="block w-full p-2 border rounded">
                <p class="text-sm text-gray-500 mt-1">Accepted formats: JPEG, PNG, GIF. Max size: 2MB.</p>
              </div>
              
              <button type="submit" name="update_profile" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save Profile</button>
            </form>
          </div>
          
          <!-- Social Media Links -->
          <div class="bg-white rounded shadow p-6 mb-6">
            <h3 class="text-lg font-bold mb-4">Social Media</h3>
            <form action="settings.php" method="post" class="space-y-4">
              <div class="mb-4">
                <label class="block font-medium text-gray-700">Facebook</label>
                <input type="text" name="facebook" value="<?php echo htmlspecialchars($facebook); ?>" class="block w-full p-2 border rounded">
              </div>
              
              <div class="mb-4">
                <label class="block font-medium text-gray-700">Twitter</label>
                <input type="text" name="twitter" value="<?php echo htmlspecialchars($twitter); ?>" class="block w-full p-2 border rounded">
              </div>
              
              <div class="mb-4">
                <label class="block font-medium text-gray-700">LinkedIn</label>
                <input type="text" name="linkedin" value="<?php echo htmlspecialchars($linkedin); ?>" class="block w-full p-2 border rounded">
              </div>
              
              <button type="submit" name="update_profile" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save Social Links</button>
            </form>
          </div>
        </div>
        
        <!-- Security Settings -->
        <div id="security-tab" class="tab-content hidden">
          <div class="bg-white rounded shadow p-6 mb-6">
            <h3 class="text-lg font-bold mb-4">Password Management</h3>
            <form action="settings.php" method="post" class="space-y-4">
              <div class="mb-4">
                <label class="block font-medium text-gray-700">Current Password</label>
                <input type="password" name="current_password" class="block w-full p-2 border rounded">
              </div>
              
              <div class="mb-4">
                <label class="block font-medium text-gray-700">New Password</label>
                <input type="password" name="new_password" id="new_password" class="block w-full p-2 border rounded">
                <div class="password-strength-meter mt-2">
                  <div id="password-strength" class=""></div>
                </div>
                <p id="password-strength-text" class="text-sm text-gray-500"></p>
              </div>
              
              <div class="mb-4">
                <label class="block font-medium text-gray-700">Confirm New Password</label>
                <input type="password" name="confirm_password" class="block w-full p-2 border rounded">
              </div>
              
              <button type="submit" name="change_password" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Change Password</button>
            </form>
          </div>
          
          <div class="bg-white rounded shadow p-6 mb-6">
            <h3 class="text-lg font-bold mb-4">Security Settings</h3>
            <form action="settings.php" method="post" class="space-y-4">
              <div class="mb-4">
                <label class="block font-medium text-gray-700">Auto-Logout After Inactivity</label>
                <select name="auto_logout_time" class="block w-full p-2 border rounded">
                  <option value="15" <?php echo $autoLogoutTime == 15 ? 'selected' : ''; ?>>15 minutes</option>
                  <option value="30" <?php echo $autoLogoutTime == 30 ? 'selected' : ''; ?>>30 minutes</option>
                  <option value="60" <?php echo $autoLogoutTime == 60 ? 'selected' : ''; ?>>1 hour</option>
                  <option value="120" <?php echo $autoLogoutTime == 120 ? 'selected' : ''; ?>>2 hours</option>
                </select>
              </div>
              
              <div class="mb-4">
                <label class="block font-medium text-gray-700">Two-Factor Authentication</label>
                <div class="flex items-center">
                  <input type="checkbox" name="enable_2fa" class="mr-2">
                  <span>Enable 2FA (Coming Soon)</span>
                </div>
              </div>
              
              <button type="submit" name="update_security" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save Security Settings</button>
            </form>
          </div>
          
          <!-- Login History -->
          <div class="bg-white rounded shadow p-6">
            <h3 class="text-lg font-bold mb-4">Login History</h3>
            <p class="mb-2">Last Login IP: <?php echo $lastLoginIP; ?></p>
            <p class="mb-2">Device: <?php echo $lastDevice; ?></p>
            <p class="mb-4">Last Profile Update: <?php echo $lastUpdated; ?></p>
            
            <h4 class="font-bold mb-2">Recent Logins</h4>
            <table class="w-full border-collapse">
              <thead>
                <tr>
                  <th class="border p-2 text-left">Date/Time</th>
                  <th class="border p-2 text-left">IP Address</th>
                  <th class="border p-2 text-left">Device</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($loginHistory)): ?>
                  <?php foreach ($loginHistory as $login): ?>
                    <tr>
                      <td class="border p-2"><?php echo $login['login_time']; ?></td>
                      <td class="border p-2"><?php echo $login['ip_address']; ?></td>
                      <td class="border p-2"><?php echo $login['device_info']; ?></td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="3" class="border p-2 text-center">No login history available</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
        
        <!-- Appearance Settings -->
        <div id="appearance-tab" class="tab-content hidden">
          <div class="bg-white rounded shadow p-6 mb-6">
            <h3 class="text-lg font-bold mb-4">Theme & Display</h3>
            <form action="settings.php" method="post" class="space-y-4">
              <div class="mb-4">
                <label class="block font-medium text-gray-700">Theme</label>
                <div class="flex space-x-4 mt-2">
                  <div class="theme-option cursor-pointer">
                    <input type="radio" id="theme-light" name="theme_preference" value="light" <?php echo $themePreference === 'light' ? 'checked' : ''; ?> class="hidden">
                    <label for="theme-light" class="flex flex-col items-center">
                      <div class="w-16 h-16 bg-white border rounded-md shadow-sm"></div>
                      <span class="mt-1">Light</span>
                    </label>
                  </div>
                  
                  <div class="theme-option cursor-pointer">
                    <input type="radio" id="theme-dark" name="theme_preference" value="dark" <?php echo $themePreference === 'dark' ? 'checked' : ''; ?> class="hidden">
                    <label for="theme-dark" class="flex flex-col items-center">
                      <div class="w-16 h-16 bg-gray-800 border rounded-md shadow-sm"></div>
                      <span class="mt-1">Dark</span>
                    </label>
                  </div>
                </div>
              </div>
              
              <div class="mb-4">
                <label class="block font-medium text-gray-700">Font Size</label>
                <select name="font_size" class="block w-full p-2 border rounded">
                  <option value="small" <?php echo $fontSize === 'small' ? 'selected' : ''; ?>>Small</option>
                  <option value="medium" <?php echo $fontSize === 'medium' ? 'selected' : ''; ?>>Medium</option>
                  <option value="large" <?php echo $fontSize === 'large' ? 'selected' : ''; ?>>Large</option>
                </select>
              </div>
              
              <button type="submit" name="update_ui_preferences" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save Appearance Settings</button>
            </form>
          </div>
        </div>
        
        <!-- Notification Settings -->
        <div id="notifications-tab" class="tab-content hidden">
          <div class="bg-white rounded shadow p-6 mb-6">
            <h3 class="text-lg font-bold mb-4">Notification Preferences</h3>
            <form action="settings.php" method="post" class="space-y-4">
              <div class="mb-4">
                <label class="flex items-center">
                  <input type="checkbox" name="notification_email" <?php echo $notificationEmail ? 'checked' : ''; ?> class="mr-2">
                  <span>Email Notifications</span>
                </label>
              </div>
              
              <div class="mb-4">
                <label class="flex items-center">
                  <input type="checkbox" name="notification_sms" <?php echo $notificationSMS ? 'checked' : ''; ?> class="mr-2">
                  <span>SMS Notifications</span>
                </label>
              </div>
              
              <button type="submit" name="update_notifications" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save Notification Settings</button>
            </form>
          </div>
        </div>
        
        <!-- Language & Region Settings -->
        <div id="language-tab" class="tab-content hidden">
          <div class="bg-white rounded shadow p-6 mb-6">
            <h3 class="text-lg font-bold mb-4">Language & Region</h3>
            <form action="settings.php" method="post" class="space-y-4">
              <div class="mb-4">
                <label class="block font-medium text-gray-700">Language</label>
                <select name="language_preference" class="block w-full p-2 border rounded">
                  <option value="en" <?php echo $languagePreference === 'en' ? 'selected' : ''; ?>>English</option>
                  <option value="es" <?php echo $languagePreference === 'es' ? 'selected' : ''; ?>>Español</option>
                  <option value="fr" <?php echo $languagePreference === 'fr' ? 'selected' : ''; ?>>Français</option>
                  <option value="de" <?php echo $languagePreference === 'de' ? 'selected' : ''; ?>>Deutsch</option>
                </select>
              </div>
              
              <div class="mb-4">
                <label class="block font-medium text-gray-700">Timezone</label>
                <select name="timezone" class="block w-full p-2 border rounded">
                  <option value="UTC" <?php echo $timezone === 'UTC' ? 'selected' : ''; ?>>UTC</option>
                  <option value="America/New_York" <?php echo $timezone === 'America/New_York' ? 'selected' : ''; ?>>Eastern Time (US & Canada)</option>
                  <option value="America/Chicago" <?php echo $timezone === 'America/Chicago' ? 'selected' : ''; ?>>Central Time (US & Canada)</option>
                  <option value="America/Denver" <?php echo $timezone === 'America/Denver' ? 'selected' : ''; ?>>Mountain Time (US & Canada)</option>
                  <option value="America/Los_Angeles" <?php echo $timezone === 'America/Los_Angeles' ? 'selected' : ''; ?>>Pacific Time (US & Canada)</option>
                  <option value="Europe/London" <?php echo $timezone === 'Europe/London' ? 'selected' : ''; ?>>London</option>
                  <option value="Europe/Paris" <?php echo $timezone === 'Europe/Paris' ? 'selected' : ''; ?>>Paris</option>
                  <option value="Asia/Tokyo" <?php echo $timezone === 'Asia/Tokyo' ? 'selected' : ''; ?>>Tokyo</option>
                </select>
              </div>
              
              <button type="submit" name="update_language_region" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save Language & Region</button>
            </form>
          </div>
        </div>
        
        <!-- Accessibility Settings -->
        <div id="accessibility-tab" class="tab-content hidden">
          <div class="bg-white rounded shadow p-6 mb-6">
            <h3 class="text-lg font-bold mb-4">Accessibility</h3>
            <form action="settings.php" method="post" class="space-y-4">
              <div class="mb-4">
                <label class="flex items-center">
                  <input type="checkbox" name="high_contrast" <?php echo $highContrast ? 'checked' : ''; ?> class="mr-2">
                  <span>High Contrast Mode</span>
                </label>
              </div>
              
              <button type="submit" name="update_accessibility" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save Accessibility Settings</button>
            </form>
          </div>
        </div>
      </div>
    </main>
  </div>
  
  <script>
    // Tab Navigation
    document.querySelectorAll('.tab-btn').forEach(button => {
      button.addEventListener('click', () => {
        // Hide all// Tab Navigation
  document.querySelectorAll('.tab-btn').forEach(button => {
    button.addEventListener('click', () => {
      // Hide all tab content
      document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
      });
      
      // Remove active class from all tabs
      document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('tab-active');
      });
      
      // Show selected tab content
      const tabName = button.getAttribute('data-tab');
      document.getElementById(tabName + '-tab').classList.remove('hidden');
      
      // Add active class to selected tab
      button.classList.add('tab-active');
    });
  });
  
  // Avatar Preview
  document.getElementById('avatarInput').addEventListener('change', function(event) {
    const file = event.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(e) {
        // Update the preview area with the newly selected image
        document.getElementById('avatarPreview').innerHTML = 
          '<img src="' + e.target.result + '" alt="User Avatar" class="w-24 h-24 rounded-full object-cover border">';
      };
      reader.readAsDataURL(file);
    }
  });
  
  // Password Strength Meter
  document.getElementById('new_password').addEventListener('input', function() {
    const password = this.value;
    const strength = calculatePasswordStrength(password);
    const strengthDiv = document.getElementById('password-strength');
    const strengthText = document.getElementById('password-strength-text');
    
    // Remove previous classes
    strengthDiv.className = '';
    
    // Add appropriate class based on strength
    if (password.length === 0) {
      strengthDiv.classList.add('');
      strengthText.textContent = '';
    } else if (strength < 40) {
      strengthDiv.classList.add('strength-weak');
      strengthText.textContent = 'Weak: Use a longer password with mixed characters';
      strengthText.className = 'text-sm text-red-500';
    } else if (strength < 70) {
      strengthDiv.classList.add('strength-medium');
      strengthText.textContent = 'Medium: Add numbers and special characters';
      strengthText.className = 'text-sm text-yellow-500';
    } else {
      strengthDiv.classList.add('strength-strong');
      strengthText.textContent = 'Strong: Good job!';
      strengthText.className = 'text-sm text-green-500';
    }
  });
  
  function calculatePasswordStrength(password) {
    let strength = 0;
    
    // Length contribution
    if (password.length >= 8) strength += 25;
    if (password.length >= 12) strength += 15;
    
    // Character variety contribution
    if (/[a-z]/.test(password)) strength += 10;
    if (/[A-Z]/.test(password)) strength += 10;
    if (/[0-9]/.test(password)) strength += 10;
    if (/[^a-zA-Z0-9]/.test(password)) strength += 10;
    
    // Complexity contribution
    if (/[a-z]/.test(password) && /[A-Z]/.test(password) && /[0-9]/.test(password)) strength += 10;
    if (/[^a-zA-Z0-9]/.test(password) && /[a-zA-Z]/.test(password)) strength += 10;
    
    return strength;
  }
  
  // Theme Preview
  const themeOptions = document.querySelectorAll('.theme-option input');
  themeOptions.forEach(option => {
    option.addEventListener('change', function() {
      const body = document.body;
      body.classList.remove('theme-light', 'theme-dark');
      
      if (this.value === 'dark') {
        body.classList.add('theme-dark');
      }
    });
  });
  
  // Auto-logout timer
  let inactivityTimer;
  const autoLogoutTime = <?php echo $autoLogoutTime ?? 30; ?> * 60 * 1000; // Convert minutes to milliseconds
  
  function resetInactivityTimer() {
    clearTimeout(inactivityTimer);
    inactivityTimer = setTimeout(logout, autoLogoutTime);
  }
  
  function logout() {
    // Redirect to logout page
    window.location.href = 'logout.php';
  }
  
  // Reset timer on user activity
  ['click', 'mousemove', 'keypress', 'scroll', 'touchstart'].forEach(event => {
    document.addEventListener(event, resetInactivityTimer);
  });
  
  // Start the timer
  resetInactivityTimer();

  </script>
    </main>
  </div>
