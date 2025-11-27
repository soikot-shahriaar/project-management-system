<?php
$page_title = 'Projects';
require_once '../includes/header.php';
require_once '../includes/project.php';

// Require authentication
$auth->requireAuth();

$user_id = $_SESSION['user_id'];

// Get all projects for the user
$user_projects = $project->getAllByUser($user_id);

// Handle search
$search_query = getGetData('search');
if ($search_query) {
    $user_projects = $project->search($user_id, $search_query);
}
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">My Projects</h1>
                    <p class="text-muted">Manage and track your projects</p>
                </div>
                <a href="project_create.php" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>New Project
                </a>
            </div>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="row mb-4">
        <div class="col-md-6">
            <form method="GET" class="d-flex">
                <input type="text" class="form-control me-2" name="search" 
                       placeholder="Search projects..." 
                       value="<?php echo htmlspecialchars($search_query); ?>">
                <button type="submit" class="btn btn-outline-primary">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
        <div class="col-md-6 text-md-end">
            <div class="btn-group" role="group">
                <input type="radio" class="btn-check" name="status_filter" id="all" autocomplete="off" checked>
                <label class="btn btn-outline-primary" for="all">All</label>
                
                <input type="radio" class="btn-check" name="status_filter" id="active" autocomplete="off">
                <label class="btn btn-outline-primary" for="active">Active</label>
                
                <input type="radio" class="btn-check" name="status_filter" id="completed" autocomplete="off">
                <label class="btn btn-outline-primary" for="completed">Completed</label>
            </div>
        </div>
    </div>

    <!-- Projects Grid -->
    <?php if (empty($user_projects)): ?>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-folder-x text-muted" style="font-size: 4rem;"></i>
                        <h4 class="mt-3">No Projects Found</h4>
                        <p class="text-muted">
                            <?php if ($search_query): ?>
                                No projects match your search criteria.
                                <a href="projects.php" class="text-decoration-none">View all projects</a>
                            <?php else: ?>
                                You haven't created any projects yet. Start by creating your first project!
                            <?php endif; ?>
                        </p>
                        <?php if (!$search_query): ?>
                        <a href="project_create.php" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i>Create Your First Project
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($user_projects as $proj): ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card project-card h-100" data-project-id="<?php echo $proj['id']; ?>">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span class="project-status <?php echo $proj['status']; ?>">
                            <?php echo ucfirst(str_replace('_', ' ', $proj['status'])); ?>
                        </span>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                    type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-three-dots"></i>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="project_detail.php?id=<?php echo $proj['id']; ?>">
                                    <i class="bi bi-eye me-2"></i>View Details
                                </a></li>
                                <li><a class="dropdown-item" href="project_edit.php?id=<?php echo $proj['id']; ?>">
                                    <i class="bi bi-pencil me-2"></i>Edit
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger btn-delete" 
                                       href="project_delete.php?id=<?php echo $proj['id']; ?>">
                                    <i class="bi bi-trash me-2"></i>Delete
                                </a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">
                            <a href="project_detail.php?id=<?php echo $proj['id']; ?>" 
                               class="text-decoration-none">
                                <?php echo htmlspecialchars($proj['title']); ?>
                            </a>
                        </h5>
                        <p class="card-text text-muted text-truncate-3">
                            <?php echo htmlspecialchars($proj['description'] ?: 'No description provided.'); ?>
                        </p>
                        
                        <!-- Project Stats -->
                        <div class="row text-center mb-3">
                            <div class="col-4">
                                <small class="text-muted">Total</small>
                                <div class="fw-bold"><?php echo $proj['total_tasks']; ?></div>
                            </div>
                            <div class="col-4">
                                <small class="text-muted">In Progress</small>
                                <div class="fw-bold text-warning"><?php echo $proj['in_progress_tasks']; ?></div>
                            </div>
                            <div class="col-4">
                                <small class="text-muted">Done</small>
                                <div class="fw-bold text-success"><?php echo $proj['completed_tasks']; ?></div>
                            </div>
                        </div>
                        
                        <!-- Progress Bar -->
                        <?php if ($proj['total_tasks'] > 0): ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <small class="text-muted">Progress</small>
                                <small class="text-muted">
                                    <?php echo round(($proj['completed_tasks'] / $proj['total_tasks']) * 100); ?>%
                                </small>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" 
                                     style="width: <?php echo round(($proj['completed_tasks'] / $proj['total_tasks']) * 100); ?>%"
                                     data-target="<?php echo round(($proj['completed_tasks'] / $proj['total_tasks']) * 100); ?>">
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer bg-transparent">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="bi bi-calendar me-1"></i>
                                <?php if ($proj['deadline']): ?>
                                    Due <?php echo formatDate($proj['deadline'], 'M j, Y'); ?>
                                <?php else: ?>
                                    No deadline
                                <?php endif; ?>
                            </small>
                            <small class="text-muted">
                                Created <?php echo formatDate($proj['created_at'], 'M j'); ?>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
// Filter projects by status
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('input[name="status_filter"]');
    const projectCards = document.querySelectorAll('.project-card');
    
    filterButtons.forEach(button => {
        button.addEventListener('change', function() {
            const filter = this.id;
            
            projectCards.forEach(card => {
                const statusElement = card.querySelector('.project-status');
                const status = statusElement.textContent.toLowerCase().replace(' ', '_');
                
                if (filter === 'all' || status === filter) {
                    card.closest('.col-lg-4').style.display = 'block';
                } else {
                    card.closest('.col-lg-4').style.display = 'none';
                }
            });
        });
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>

