<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

// Require staff login
requireRole('staff');

$message = '';
$error = '';

// Handle profile update
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'update_profile') {
    if (validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $firstName = sanitizeInput($_POST['first_name']);
        $lastName = sanitizeInput($_POST['last_name']);
        $email = sanitizeInput($_POST['email']);
        $phone = sanitizeInput($_POST['phone']);
        $department = sanitizeInput($_POST['department']);
        
        try {
            // Check if email is already taken by another user
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $_SESSION['user_id']]);
            
            if ($stmt->fetch()) {
                $error = 'Email address is already taken by another user.';
            } else {
                // Update profile
                $stmt = $pdo->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ?, phone = ?, department = ? WHERE id = ?");
                if ($stmt->execute([$firstName, $lastName, $email, $phone, $department, $_SESSION['user_id']])) {
                    $_SESSION['first_name'] = $firstName;
                    $_SESSION['last_name'] = $lastName;
                    $message = 'Profile updated successfully!';
                } else {
                    $error = 'Failed to update profile.';
                }
            }
        } catch (PDOException $e) {
            error_log("Profile update error: " . $e->getMessage());
            $error = 'An error occurred while updating your profile.';
        }
    }
}

// Handle profile picture upload
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'upload_picture') {
    if (validateCSRFToken($_POST['csrf_token'] ?? '')) {
        if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../../uploads/profiles/';
            
            // Create directory if it doesn't exist
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $fileInfo = pathinfo($_FILES['profile_picture']['name']);
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
            $fileExtension = strtolower($fileInfo['extension']);
            
            if (in_array($fileExtension, $allowedTypes)) {
                if ($_FILES['profile_picture']['size'] <= 5 * 1024 * 1024) { // 5MB limit
                    $fileName = 'profile_' . $_SESSION['user_id'] . '_' . time() . '.' . $fileExtension;
                    $uploadPath = $uploadDir . $fileName;
                    
                    if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $uploadPath)) {
                        // Delete old profile picture if exists
                        $stmt = $pdo->prepare("SELECT profile_picture FROM users WHERE id = ?");
                        $stmt->execute([$_SESSION['user_id']]);
                        $oldPicture = $stmt->fetchColumn();
                        
                        if ($oldPicture && file_exists('../../uploads/profiles/' . $oldPicture)) {
                            unlink('../../uploads/profiles/' . $oldPicture);
                        }
                        
                        // Update database
                        $stmt = $pdo->prepare("UPDATE users SET profile_picture = ? WHERE id = ?");
                        if ($stmt->execute([$fileName, $_SESSION['user_id']])) {
                            $message = 'Profile picture updated successfully!';
                        } else {
                            $error = 'Failed to update profile picture in database.';
                        }
                    } else {
                        $error = 'Failed to upload file.';
                    }
                } else {
                    $error = 'File size must be less than 5MB.';
                }
            } else {
                $error = 'Only JPG, JPEG, PNG, and GIF files are allowed.';
            }
        } else {
            $error = 'Please select a valid image file.';
        }
    }
}

// Get current user data
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
} catch (PDOException $e) {
    error_log("Profile fetch error: " . $e->getMessage());
    $user = null;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | LearnConnect Portal</title>

    <?php include '../../includes/portal_styles.php'; ?>

    <!-- Page-specific styles -->
    <style>
        .profile-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .profile-card {
            background: white;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .profile-header {
            background: var(--staff-gradient);
            color: white;
            padding: 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .profile-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.05)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
            pointer-events: none;
        }

        .profile-picture-container {
            position: relative;
            display: inline-block;
            margin-bottom: 4rem;
        }

        .profile-picture {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            border: 6px solid rgba(255, 255, 255, 0.3);
            object-fit: cover;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 5rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .profile-picture:hover {
            transform: scale(1.05);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2);
            border-color: rgba(255, 255, 255, 0.5);
        }

        .upload-overlay {
            position: absolute;
            bottom: 10px;
            right: 10px;
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.9), rgba(99, 102, 241, 0.9));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 1;
            transition: var(--transition);
            cursor: pointer;
            z-index: 10;
            border: 3px solid white;
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);
        }

        .upload-overlay:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 16px rgba(139, 92, 246, 0.5);
        }

        .upload-overlay i {
            color: white;
            font-size: 1.2rem;
        }

        .profile-content {
            padding: 2rem;
        }

        .form-control {
            border-radius: 15px;
            border: 2px solid #e9ecef;
            padding: 0.75rem 1rem;
            transition: var(--transition);
        }

        .form-control:focus {
            border-color: #ff9a9e;
            box-shadow: 0 0 0 0.2rem rgba(255, 154, 158, 0.25);
        }

        .btn-gradient-staff {
            background: var(--primary-gradient);
            border: none;
            border-radius: 15px;
            padding: 0.75rem 2rem;
            color: white;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-gradient-staff:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 154, 158, 0.4);
            color: white;
        }

        .alert {
            border-radius: 15px;
            border: none;
        }

        .info-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border: 1px solid #dee2e6;
        }

        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .info-item:last-child {
            margin-bottom: 0;
        }

        .info-icon {
            width: 40px;
            height: 40px;
            background: var(--staff-gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            margin-right: 1rem;
            box-shadow: 0 2px 8px rgba(139, 92, 246, 0.3);
        }

        .staff-badge {
            background: rgba(255, 255, 255, 0.2);
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-size: 0.9rem;
            margin-top: 0.5rem;
            display: inline-block;
        }

        /* Enhanced text visibility */
        .info-item strong {
            color: #2d3748;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .info-item .profile-text {
            color: #4a5568;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .profile-content h4 {
            color: #2d3748;
            font-weight: 700;
        }

        /* Upload caption styling - positioned near upload button */
        .upload-caption {
            position: absolute;
            bottom: -50px;
            right: 0;
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.9), rgba(99, 102, 241, 0.9));
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 15px;
            font-size: 0.75rem;
            white-space: nowrap;
            opacity: 1;
            transition: all 0.3s ease;
            pointer-events: none;
            font-weight: 500;
            box-shadow: 0 2px 8px rgba(139, 92, 246, 0.3);
            animation: subtle-pulse 2s ease-in-out infinite;
        }

        .upload-overlay:hover + .upload-caption {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.4);
            animation: none;
        }

        @keyframes subtle-pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.8; }
        }

        /* Notification animations */
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }

        /* Profile completion indicator */
        .profile-completion {
            background: linear-gradient(135deg, #f3e5f5 0%, #e1bee7 100%);
            border-radius: 15px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            border: 1px solid #ce93d8;
        }

        .completion-bar {
            background: #e0e0e0;
            border-radius: 10px;
            height: 8px;
            overflow: hidden;
            margin-top: 0.5rem;
        }

        .completion-progress {
            background: var(--staff-gradient);
            height: 100%;
            border-radius: 10px;
            transition: width 0.3s ease;
        }

        /* Enhanced modal styling */
        .modal-content {
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            background: var(--staff-gradient);
            color: white;
            border-radius: 20px 20px 0 0;
            border-bottom: none;
        }

        .btn-close {
            filter: invert(1);
        }

        /* Full view modal styling */
        .profile-fullview-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
        }

        .profile-fullview-content {
            position: relative;
            max-width: 90vw;
            max-height: 90vh;
            animation: zoomIn 0.3s ease-out;
        }

        .profile-fullview-image {
            max-width: 100%;
            max-height: 90vh;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        }

        .profile-fullview-placeholder {
            width: 400px;
            height: 400px;
            border-radius: 20px;
            background: var(--staff-gradient);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8rem;
            font-weight: 600;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        }

        .profile-fullview-close {
            position: absolute;
            top: -50px;
            right: -50px;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            font-size: 2rem;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .profile-fullview-close:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.1);
        }

        @keyframes zoomIn {
            from {
                opacity: 0;
                transform: scale(0.5);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Click hint */
        .click-hint {
            position: absolute;
            bottom: -50px;
            left: 0;
            background: rgba(255, 255, 255, 0.9);
            color: #333;
            padding: 0.4rem 0.8rem;
            border-radius: 15px;
            font-size: 0.75rem;
            opacity: 1;
            transition: all 0.3s ease;
            pointer-events: none;
            font-weight: 500;
            animation: subtle-pulse 2s ease-in-out infinite;
        }

        .profile-picture:hover + .upload-overlay + .upload-caption + .click-hint {
            transform: translateY(-2px);
            animation: none;
        }
    </style>
</head>
<body data-bs-spy="scroll" data-bs-target="#navbarNav">
    <?php include '../../includes/staff_navbar.php'; ?>

    <!-- Header -->
    <div class="dashboard-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8" data-aos="fade-right">
                    <h1 class="dashboard-title">My Profile</h1>
                    <p class="dashboard-subtitle">Manage your account information</p>
                </div>
                <div class="col-md-4 text-md-end" data-aos="fade-left">
                    <div class="text-white">
                        <i class="fas fa-user me-2"></i>Staff Profile
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <?php if ($message): ?>
                    <div class="alert alert-success" data-aos="fade-down">
                        <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger" data-aos="fade-down">
                <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <!-- Profile Header -->
        <div class="profile-card" data-aos="fade-up">
            <div class="profile-header">
                <div class="profile-picture-container">
                    <?php if ($user['profile_picture']): ?>
                        <img src="../../uploads/profiles/<?php echo htmlspecialchars($user['profile_picture']); ?>"
                             alt="Profile Picture" class="profile-picture" onclick="openFullView(this.src)">
                    <?php else: ?>
                        <div class="profile-picture" onclick="openFullView('placeholder')">
                            <?php echo strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1)); ?>
                        </div>
                    <?php endif; ?>

                    <div class="upload-overlay" onclick="document.getElementById('profilePictureInput').click()">
                        <i class="fas fa-camera"></i>
                    </div>

                    <div class="upload-caption">
                        <i class="fas fa-camera me-1"></i>Click to upload photo
                    </div>

                    <div class="click-hint">
                        <i class="fas fa-expand me-1"></i>Click to view full size
                    </div>
                </div>
                
                <h2 class="mb-1">Dr. <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h2>
                <div class="staff-badge">
                    <i class="fas fa-chalkboard-teacher me-2"></i>Faculty Member
                    <?php if ($user['staff_id']): ?>
                        • ID: <?php echo htmlspecialchars($user['staff_id']); ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Profile Information -->
        <div class="profile-card" data-aos="fade-up" data-aos-delay="100">
            <div class="profile-content">
                <h4 class="mb-4"><i class="fas fa-info-circle me-2"></i>Profile Information</h4>

                <!-- Profile Completion -->
                <div class="profile-completion">
                    <div class="d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-chart-line me-2"></i><strong>Profile Completion</strong></span>
                        <span id="completion-percentage" class="text-primary fw-bold">0%</span>
                    </div>
                    <div class="completion-bar">
                        <div class="completion-progress" id="completion-bar" style="width: 0%"></div>
                    </div>
                    <small class="text-muted mt-1 d-block">Complete your profile to enhance your experience</small>
                </div>
                
                <div class="info-card">
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <strong>Email Address</strong><br>
                            <span class="profile-text"><?php echo htmlspecialchars($user['email']); ?></span>
                        </div>
                    </div>

                    <?php if ($user['phone']): ?>
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <strong>Phone Number</strong><br>
                            <span class="profile-text"><?php echo htmlspecialchars($user['phone']); ?></span>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if ($user['department']): ?>
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <div>
                            <strong>Department</strong><br>
                            <span class="profile-text"><?php echo htmlspecialchars($user['department']); ?></span>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-id-badge"></i>
                        </div>
                        <div>
                            <strong>Staff ID</strong><br>
                            <span class="profile-text"><?php echo htmlspecialchars($user['staff_id'] ?? 'Not assigned'); ?></span>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-calendar"></i>
                        </div>
                        <div>
                            <strong>Member Since</strong><br>
                            <span class="profile-text"><?php echo date('F j, Y', strtotime($user['created_at'])); ?></span>
                        </div>
                    </div>
                </div>
                
                <button class="btn btn-gradient-staff" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                    <i class="fas fa-edit me-2"></i>Edit Profile
                </button>
            </div>
        </div>
    </div>

    <!-- Hidden file input for profile picture -->
    <form method="POST" enctype="multipart/form-data" style="display: none;">
        <input type="hidden" name="action" value="upload_picture">
        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        <input type="file" id="profilePictureInput" name="profile_picture" accept="image/*" onchange="this.form.submit()">
    </form>

    <!-- Edit Profile Modal -->
    <div class="modal fade" id="editProfileModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="update_profile">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="first_name" class="form-label">First Name *</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" 
                                       value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label">Last Name *</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" 
                                       value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                   value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="department" class="form-label">Department</label>
                            <input type="text" class="form-control" id="department" name="department" 
                                   value="<?php echo htmlspecialchars($user['department'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-gradient-staff">
                            <i class="fas fa-save me-2"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Full View Modal -->
    <div class="profile-fullview-modal" id="profileFullViewModal" onclick="closeFullView()">
        <div class="profile-fullview-content" onclick="event.stopPropagation()">
            <button class="profile-fullview-close" onclick="closeFullView()">
                <i class="fas fa-times"></i>
            </button>
            <div id="fullViewContent"></div>
        </div>
    </div>

    <!-- Full View Modal -->
    <div class="profile-fullview-modal" id="profileFullViewModal" onclick="closeFullView()">
        <div class="profile-fullview-content" onclick="event.stopPropagation()">
            <button class="profile-fullview-close" onclick="closeFullView()">
                <i class="fas fa-times"></i>
            </button>
            <div id="fullViewContent"></div>
        </div>
    </div>

    <?php include '../../includes/portal_scripts.php'; ?>

    <script>
        // Profile picture upload notification
        document.getElementById('profilePictureInput').addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const file = this.files[0];

                // Validate file type
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                if (!allowedTypes.includes(file.type)) {
                    showNotification('Please select a valid image file (JPG, PNG, or GIF)', 'danger');
                    return;
                }

                // Validate file size (5MB)
                if (file.size > 5 * 1024 * 1024) {
                    showNotification('File size must be less than 5MB', 'danger');
                    return;
                }

                // Show loading notification
                showNotification('<i class="fas fa-spinner fa-spin me-2"></i>Uploading profile picture...', 'info');

                // Submit the form
                this.form.submit();
            }
        });

        // Notification function
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `alert alert-${type} position-fixed`;
            notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px; animation: slideInRight 0.3s ease;';
            notification.innerHTML = message;
            document.body.appendChild(notification);

            // Auto remove after 5 seconds
            setTimeout(() => {
                notification.style.animation = 'slideOutRight 0.3s ease';
                setTimeout(() => notification.remove(), 300);
            }, 5000);
        }

        // Check for upload success message
        document.addEventListener('DOMContentLoaded', function() {
            const successAlert = document.querySelector('.alert-success');
            if (successAlert && successAlert.textContent.includes('Profile picture updated')) {
                showNotification('<i class="fas fa-check-circle me-2"></i>Profile picture updated! Your new photo will reflect across the system.', 'success');
            }

            // Calculate profile completion
            calculateProfileCompletion();
        });

        // Profile completion calculator
        function calculateProfileCompletion() {
            const fields = [
                '<?php echo !empty($user["profile_picture"]) ? "1" : "0"; ?>',
                '<?php echo !empty($user["first_name"]) ? "1" : "0"; ?>',
                '<?php echo !empty($user["last_name"]) ? "1" : "0"; ?>',
                '<?php echo !empty($user["email"]) ? "1" : "0"; ?>',
                '<?php echo !empty($user["phone"]) ? "1" : "0"; ?>',
                '<?php echo !empty($user["department"]) ? "1" : "0"; ?>'
            ];

            const completed = fields.filter(field => field === "1").length;
            const percentage = Math.round((completed / fields.length) * 100);

            const progressBar = document.getElementById('completion-bar');
            const percentageText = document.getElementById('completion-percentage');

            if (progressBar && percentageText) {
                progressBar.style.width = percentage + '%';
                percentageText.textContent = percentage + '%';

                // Change color based on completion
                if (percentage >= 80) {
                    progressBar.style.background = 'linear-gradient(135deg, #10B981, #059669)';
                } else if (percentage >= 50) {
                    progressBar.style.background = 'linear-gradient(135deg, #F59E0B, #D97706)';
                } else {
                    progressBar.style.background = 'linear-gradient(135deg, #EF4444, #DC2626)';
                }
            }
        }

        // Add smooth animations to profile cards
        document.addEventListener('DOMContentLoaded', function() {
            const profileCards = document.querySelectorAll('.profile-card');
            profileCards.forEach((card, index) => {
                card.style.animationDelay = (index * 0.1) + 's';
                card.classList.add('animate__animated', 'animate__fadeInUp');
            });

            // Add hover effects to info items
            const infoItems = document.querySelectorAll('.info-item');
            infoItems.forEach(item => {
                item.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateX(5px)';
                    this.style.transition = 'all 0.3s ease';
                });

                item.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateX(0)';
                });
            });
        });

        // Full view modal functions
        function openFullView(imageSrc) {
            const modal = document.getElementById('profileFullViewModal');
            const content = document.getElementById('fullViewContent');

            if (imageSrc === 'placeholder') {
                // Show placeholder in full view
                content.innerHTML = `
                    <div class="profile-fullview-placeholder">
                        <?php echo strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1)); ?>
                    </div>
                `;
            } else {
                // Show actual image in full view
                content.innerHTML = `
                    <img src="${imageSrc}" alt="Profile Picture" class="profile-fullview-image">
                `;
            }

            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';

            // Add escape key listener
            document.addEventListener('keydown', handleEscapeKey);
        }

        function closeFullView() {
            const modal = document.getElementById('profileFullViewModal');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';

            // Remove escape key listener
            document.removeEventListener('keydown', handleEscapeKey);
        }

        function handleEscapeKey(event) {
            if (event.key === 'Escape') {
                closeFullView();
            }
        }

        // Add click outside to close
        document.getElementById('profileFullViewModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeFullView();
            }
        });
    </script>
</body>
</html>
