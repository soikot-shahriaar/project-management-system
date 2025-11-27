<?php
$page_title = 'Create Task';
require_once '../includes/header.php';
require_once '../includes/task.php';
require_once '../includes/project.php';

// Require authentication
$auth->requireAuth();

$user_id = $_SESSION['user_id'];
$project_id = getGetData('project_id');
$error_message = '';

// Get user's projects for dropdown
$user_projects = $project->getAllByUser($user_id);

// Get all users for assignment
$all_users = $task->getAllUsers();

if (isPost()) {
    $title = getPostData('title');
    $description = getPostData('description');
    $selected_project_id = getPostData('project_id');
    $assigned_to = getPostData('assigned_to') ?: null;
    $priority = getPostData('priority');
    $due_date = getPostData('due_date') ?: null;
    
    if (!$title || !$selected_project_id) {
        $error_message = 'Task title and project are required.';
    } else {
        $result = $task->create($title, $description, $selected_project_id, $assigned_to, $priority, $due_date, $user_id);
        
        if ($result['success']) {
            setFlashMessage('success', 'Task created successfully!');
            redirect('project_detail.php?id=' . $selected_project_id);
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
                        <i class="bi bi-plus-square me-2"></i>Create New Task
                    </h4>
                </div>
                <div class="card-body">
                    <?php if ($error_message): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <?php echo htmlspecialchars($error_message); ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (empty($user_projects)): ?>
                    <div class="alert alert-warning" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        You need to create a project first before adding tasks.
                        <a href="project_create.php" class="alert-link">Create a project</a>
                    </div>
                    <?php else: ?>
                    
                    <form method="POST" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="project_id" class="form-label">Project *</label>
                            <select class="form-select" id="project_id" name="project_id" required>
                                <option value="">Select a project</option>
                                <?php foreach ($user_projects as $proj): ?>
                                <option value="<?php echo $proj['id']; ?>" 
                                        <?php echo ($project_id == $proj['id'] || getPostData('project_id') == $proj['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($proj['title']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">
                                Please select a project for this task.
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="title" class="form-label">Task Title *</label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   value="<?php echo htmlspecialchars(getPostData('title')); ?>" 
                                   maxlength="200" required>
                            <div class="invalid-feedback">
                                Please provide a task title.
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" 
                                      rows="4" maxlength="1000"><?php echo htmlspecialchars(getPostData('description')); ?></textarea>
                            <div class="form-text">
                                Provide detailed information about what needs to be done.
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="assigned_to" class="form-label">Assign To</label>
                                <select class="form-select" id="assigned_to" name="assigned_to">
                                    <option value="">Unassigned</option>
                                    <?php foreach ($all_users as $user): ?>
                                    <option value="<?php echo $user['id']; ?>" 
                                            <?php echo (getPostData('assigned_to') == $user['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($user['full_name'] . ' (' . $user['username'] . ')'); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="priority" class="form-label">Priority</label>
                                <select class="form-select" id="priority" name="priority" required>
                                    <option value="low" <?php echo (getPostData('priority') == 'low') ? 'selected' : ''; ?>>
                                        Low Priority
                                    </option>
                                    <option value="medium" <?php echo (getPostData('priority') == 'medium' || !getPostData('priority')) ? 'selected' : ''; ?>>
                                        Medium Priority
                                    </option>
                                    <option value="high" <?php echo (getPostData('priority') == 'high') ? 'selected' : ''; ?>>
                                        High Priority
                                    </option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="due_date" class="form-label">Due Date</label>
                            <input type="date" class="form-control" id="due_date" name="due_date" 
                                   value="<?php echo htmlspecialchars(getPostData('due_date')); ?>"
                                   min="<?php echo date('Y-m-d'); ?>">
                            <div class="form-text">
                                Optional: Set a due date for this task.
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="<?php echo $project_id ? 'project_detail.php?id=' . $project_id : 'dashboard.php'; ?>" 
                               class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i>Create Task
                            </button>
                        </div>
                    </form>
                    
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

