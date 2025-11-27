<?php
$page_title = 'Profile';
require_once '../includes/header.php';

// Require authentication
$auth->requireAuth();
?>

<div class="container-fluid">
    <!-- Page Header -->
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">User Profile</h1>
                    <p class="text-muted">Manage your account settings and preferences</p>
                </div>
                <div>
                    <a href="dashboard.php" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Under Construction Content -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <i class="bi bi-tools text-primary" style="font-size: 4rem;"></i>
                    </div>
                    <h2 class="text-primary mb-3">This Page is Under Construction</h2>
                    <p class="text-muted mb-4">
                        We're working hard to bring you a comprehensive user profile management system. 
                        This feature will include account settings, password changes, and profile customization.
                    </p>
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="card-title">Coming Soon Features:</h5>
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Profile information editing</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Password change functionality</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Account preferences</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Notification settings</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Profile picture upload</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="dashboard.php" class="btn btn-primary me-2">
                            <i class="bi bi-house me-2"></i>Go to Dashboard
                        </a>
                        <a href="projects.php" class="btn btn-outline-primary">
                            <i class="bi bi-folder me-2"></i>View Projects
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?> 