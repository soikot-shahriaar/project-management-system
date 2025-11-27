<?php
$page_title = 'Edit Project';
require_once '../includes/header.php';

// Require authentication
$auth->requireAuth();

// Get project ID from URL
$project_id = getGetData('id', 0);
?>

<div class="container-fluid">
    <!-- Page Header -->
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">Edit Project</h1>
                    <p class="text-muted">Modify project details and settings</p>
                </div>
                <div>
                    <a href="projects.php" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left me-2"></i>Back to Projects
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
                        <i class="bi bi-pencil-square text-primary" style="font-size: 4rem;"></i>
                    </div>
                    <h2 class="text-primary mb-3">Project Editing is Under Construction</h2>
                    <p class="text-muted mb-4">
                        We're developing a comprehensive project editing interface that will allow you to 
                        modify project details, update deadlines, and manage team assignments.
                    </p>
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="card-title">Coming Soon Features:</h5>
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Project title and description editing</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Deadline modification</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Status updates</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Team member management</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Project settings and preferences</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="projects.php" class="btn btn-primary me-2">
                            <i class="bi bi-folder me-2"></i>View All Projects
                        </a>
                        <a href="project_detail.php?id=<?php echo $project_id; ?>" class="btn btn-outline-primary">
                            <i class="bi bi-eye me-2"></i>View Project Details
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?> 