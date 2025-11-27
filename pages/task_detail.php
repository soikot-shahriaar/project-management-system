<?php
$page_title = 'Task Details';
require_once '../includes/header.php';

// Require authentication
$auth->requireAuth();

// Get task ID from URL
$task_id = getGetData('id', 0);
?>

<div class="container-fluid">
    <!-- Page Header -->
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">Task Details</h1>
                    <p class="text-muted">View and manage task information</p>
                </div>
                <div>
                    <a href="tasks.php" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left me-2"></i>Back to Tasks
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
                        <i class="bi bi-card-text text-primary" style="font-size: 4rem;"></i>
                    </div>
                    <h2 class="text-primary mb-3">Task Details View is Under Construction</h2>
                    <p class="text-muted mb-4">
                        We're building a comprehensive task detail interface that will provide detailed 
                        information about tasks, including descriptions, comments, and activity history.
                    </p>
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="card-title">Coming Soon Features:</h5>
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Detailed task information</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Task comments and discussions</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Activity timeline</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>File attachments</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Task progress tracking</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="tasks.php" class="btn btn-primary me-2">
                            <i class="bi bi-check-square me-2"></i>View All Tasks
                        </a>
                        <a href="task_create.php" class="btn btn-outline-primary">
                            <i class="bi bi-plus-circle me-2"></i>Create New Task
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?> 