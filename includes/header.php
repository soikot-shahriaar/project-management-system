<?php
require_once '../includes/session.php';
require_once '../includes/auth.php';

// Get current user if logged in
$current_user = null;
if ($auth->isLoggedIn()) {
    $current_user = $auth->getCurrentUser();
}

// Get flash message
$flash_message = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Project Management System</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="../assets/css/style.css" rel="stylesheet">
    
    <!-- Additional head content -->
    <?php if (isset($additional_head)) echo $additional_head; ?>
</head>
<body>
    <!-- Modern Navigation -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand logo-container" href="<?php echo $current_user ? 'dashboard.php' : 'login.php'; ?>">
                <div class="logo-icon">
                    <i class="bi bi-kanban-fill"></i>
                </div>
                <span class="logo-text fw-bold">ProjectManager</span>
            </a>
            
            <?php if ($current_user): ?>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" 
                           href="dashboard.php">
                            <i class="bi bi-house-door me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'projects.php' ? 'active' : ''; ?>" 
                           href="projects.php">
                            <i class="bi bi-folder me-2"></i>Projects
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'tasks.php' ? 'active' : ''; ?>" 
                           href="tasks.php">
                            <i class="bi bi-check-square me-2"></i>My Tasks
                        </a>
                    </li>
                </ul>
                
                <!-- User Menu -->
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" 
                           role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-2" 
                                     style="width: 32px; height: 32px;">
                                    <span class="text-white fw-bold">
                                        <?php echo strtoupper(substr($current_user['first_name'], 0, 1)); ?>
                                    </span>
                                </div>
                                <span class="d-none d-md-inline">
                                    <?php echo htmlspecialchars($current_user['first_name'] . ' ' . $current_user['last_name']); ?>
                                </span>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg" style="min-width: 200px;">
                            <li>
                                <div class="dropdown-header">
                                    <div class="fw-bold"><?php echo htmlspecialchars($current_user['first_name'] . ' ' . $current_user['last_name']); ?></div>
                                    <small class="text-muted"><?php echo htmlspecialchars($current_user['email']); ?></small>
                                </div>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center" href="profile.php">
                                    <i class="bi bi-person me-3"></i>Profile Settings
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center" href="logout.php">
                                    <i class="bi bi-box-arrow-right me-3"></i>Sign Out
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Enhanced Flash Messages -->
    <?php if ($flash_message): ?>
    <div class="container-fluid mt-3">
        <div class="alert alert-<?php echo $flash_message['type'] == 'error' ? 'danger' : $flash_message['type']; ?> alert-dismissible fade show shadow-sm" 
             role="alert" style="border-radius: var(--border-radius-lg);">
            <div class="d-flex align-items-center">
                <i class="bi bi-<?php echo $flash_message['type'] == 'success' ? 'check-circle' : ($flash_message['type'] == 'error' ? 'exclamation-triangle' : 'info-circle'); ?> me-2"></i>
                <span><?php echo htmlspecialchars($flash_message['message']); ?></span>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
    <?php endif; ?>

    <!-- Main Content -->
    <main class="container-fluid py-4">

