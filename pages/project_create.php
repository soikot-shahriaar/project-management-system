<?php
$page_title = 'Create Project';
require_once '../includes/header.php';
require_once '../includes/project.php';

// Require authentication
$auth->requireAuth();

$user_id = $_SESSION['user_id'];
$error_message = '';
$success_message = '';

if (isPost()) {
    $title = getPostData('title');
    $description = getPostData('description');
    $deadline = getPostData('deadline');
    
    if (!$title) {
        $error_message = 'Project title is required.';
    } else {
        $result = $project->create($title, $description, $deadline, $user_id);
        
        if ($result['success']) {
            setFlashMessage('success', 'Project created successfully!');
            redirect('project_detail.php?id=' . $result['project_id']);
        } else {
            $error_message = $result['message'];
        }
    }
}
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="bi bi-plus-circle me-2"></i>Create New Project
                    </h4>
                </div>
                <div class="card-body">
                    <?php if ($error_message): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <?php echo htmlspecialchars($error_message); ?>
                    </div>
                    <?php endif; ?>
                    
                    <form method="POST" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="title" class="form-label">Project Title *</label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   value="<?php echo htmlspecialchars(getPostData('title')); ?>" 
                                   maxlength="200" required>
                            <div class="invalid-feedback">
                                Please provide a project title.
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" 
                                      rows="4" maxlength="1000"><?php echo htmlspecialchars(getPostData('description')); ?></textarea>
                            <div class="form-text">
                                Provide a detailed description of your project goals and objectives.
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="deadline" class="form-label">Deadline</label>
                            <input type="date" class="form-control" id="deadline" name="deadline" 
                                   value="<?php echo htmlspecialchars(getPostData('deadline')); ?>"
                                   min="<?php echo date('Y-m-d'); ?>">
                            <div class="form-text">
                                Optional: Set a deadline for this project.
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="projects.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i>Create Project
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

