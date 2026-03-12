<?php
// Get unread messages count for student
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM private_messages WHERE receiver_id = ? AND is_read = 0 AND is_deleted_by_receiver = 0");
    $stmt->execute([$_SESSION['user_id']]);
    $unreadMessages = $stmt->fetch()['count'];
} catch (PDOException $e) {
    $unreadMessages = 0;
}

// Get user profile picture
try {
    $stmt = $pdo->prepare("SELECT profile_picture FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $userProfilePicture = $stmt->fetchColumn();
} catch (PDOException $e) {
    $userProfilePicture = null;
}

// Get current page for active nav highlighting
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">
            <i class="fas fa-graduation-cap me-2"></i>Student Portal
            <small class="d-block" style="font-size: 0.7rem; opacity: 0.8; font-weight: 400;">LearnConnect System</small>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($currentPage == 'dashboard.php') ? 'active' : ''; ?>" href="dashboard.php">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($currentPage == 'assignments.php') ? 'active' : ''; ?>" href="assignments.php">
                        <i class="fas fa-file-alt me-2"></i>Assignments
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($currentPage == 'results.php') ? 'active' : ''; ?>" href="results.php">
                        <i class="fas fa-chart-bar me-2"></i>Results
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($currentPage == 'fees.php') ? 'active' : ''; ?>" href="fees.php">
                        <i class="fas fa-money-bill-wave me-2"></i>School Fees
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo (in_array($currentPage, ['forum.php', 'general-forum.php'])) ? 'active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-comments me-2"></i>Chat
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item <?php echo ($currentPage == 'forum.php') ? 'active' : ''; ?>" href="forum.php">
                            <i class="fas fa-graduation-cap me-2"></i>Student Chat
                        </a></li>
                        <li><a class="dropdown-item <?php echo ($currentPage == 'general-forum.php') ? 'active' : ''; ?>" href="general-forum.php">
                            <i class="fas fa-users me-2"></i>General Chat
                        </a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($currentPage == 'messages.php') ? 'active' : ''; ?>" href="messages.php">
                        <i class="fas fa-envelope me-2"></i>Messages
                        <?php if ($unreadMessages > 0): ?>
                            <span class="badge bg-danger ms-2"><?php echo $unreadMessages; ?></span>
                        <?php endif; ?>
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav mb-2 mb-lg-0">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="navbar-profile-container me-2">
                            <?php if ($userProfilePicture && file_exists('../../uploads/profiles/' . $userProfilePicture)): ?>
                                <img src="../../uploads/profiles/<?php echo htmlspecialchars($userProfilePicture); ?>"
                                     alt="Profile" class="navbar-profile-pic">
                            <?php else: ?>
                                <div class="navbar-profile-placeholder">
                                    <?php echo strtoupper(substr($_SESSION['first_name'], 0, 1) . substr($_SESSION['last_name'], 0, 1)); ?>
                                </div>
                            <?php endif; ?>
                            <div class="online-indicator"></div>
                        </div>
                        <?php echo $_SESSION['first_name']; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2"></i>Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="../../includes/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
