<?php
$page_title = 'Edit Task';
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
                    <h1 class="h3 mb-0">Edit Task</h1>
                    <p class="text-muted">Modify task details and settings</p>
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
                        <i class="bi bi-pencil text-primary" style="font-size: 4rem;"></i>
                    </div>
                    <h2 class="text-primary mb-3">Task Editing is Under Construction</h2>
                    <p class="text-muted mb-4">
                        We're developing a comprehensive task editing interface that will allow you to 
                        modify task details, update assignments, and change priorities and deadlines.
                    </p>
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="card-title">Coming Soon Features:</h5>
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Task title and description editing</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Priority and status updates</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Due date modification</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Assignment changes</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Task dependencies</li>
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