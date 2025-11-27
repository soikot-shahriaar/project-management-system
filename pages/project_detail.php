<?php
require_once '../includes/header.php';
require_once '../includes/project.php';
require_once '../includes/task.php';

// Require authentication
$auth->requireAuth();

$user_id = $_SESSION['user_id'];
$project_id = getGetData('id');

if (!$project_id) {
    setFlashMessage('error', 'Project not found.');
    redirect('projects.php');
}

// Get project details
$project_data = $project->getById($project_id);
if (!$project_data || $project_data['created_by'] != $user_id) {
    setFlashMessage('error', 'Project not found or access denied.');
    redirect('projects.php');
}

$page_title = $project_data['title'];

// Get project tasks
$project_tasks = $task->getAllByProject($project_id, $user_id);
$project_stats = $project->getStatistics($project_id);

// Group tasks by status
$tasks_by_status = [
    'todo' => [],
    'in_progress' => [],
    'done' => []
];

foreach ($project_tasks as $task_item) {
    $tasks_by_status[$task_item['status']][] = $task_item;
}
?>

<div class="container-fluid">
    <!-- Project Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="projects.php">Projects</a></li>
                            <li class="breadcrumb-item active"><?php echo htmlspecialchars($project_data['title']); ?></li>
                        </ol>
                    </nav>
                    <h1 class="h3 mb-2"><?php echo htmlspecialchars($project_data['title']); ?></h1>
                    <p class="text-muted mb-0"><?php echo htmlspecialchars($project_data['description'] ?: 'No description provided.'); ?></p>
                </div>
                <div class="text-end">
                    <span class="badge bg-<?php 
                        echo $project_data['status'] === 'active' ? 'success' : 
                            ($project_data['status'] === 'completed' ? 'secondary' : 
                            ($project_data['status'] === 'on_hold' ? 'warning' : 'info')); 
                    ?> fs-6 mb-2">
                        <?php echo ucfirst(str_replace('_', ' ', $project_data['status'])); ?>
                    </span>
                    <div>
                        <a href="project_edit.php?id=<?php echo $project_id; ?>" class="btn btn-outline-primary me-2">
                            <i class="bi bi-pencil me-1"></i>Edit
                        </a>
                        <a href="task_create.php?project_id=<?php echo $project_id; ?>" class="btn btn-primary">
                            <i class="bi bi-plus-square me-1"></i>Add Task
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Project Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-primary"><?php echo $project_stats['total_tasks']; ?></h3>
                    <p class="text-muted mb-0">Total Tasks</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-secondary"><?php echo $project_stats['todo_count']; ?></h3>
                    <p class="text-muted mb-0">To Do</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-warning"><?php echo $project_stats['in_progress_count']; ?></h3>
                    <p class="text-muted mb-0">In Progress</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-success"><?php echo $project_stats['done_count']; ?></h3>
                    <p class="text-muted mb-0">Completed</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Bar -->
    <?php if ($project_stats['total_tasks'] > 0): ?>
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0">Project Progress</h6>
                        <span class="text-muted"><?php echo $project_stats['completion_percentage']; ?>% Complete</span>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar" role="progressbar" 
                             style="width: <?php echo $project_stats['completion_percentage']; ?>%"
                             data-target="<?php echo $project_stats['completion_percentage']; ?>">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Project Info -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Project Information</h6>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Created by:</dt>
                        <dd class="col-sm-8"><?php echo htmlspecialchars($project_data['created_by_name']); ?></dd>
                        
                        <dt class="col-sm-4">Created on:</dt>
                        <dd class="col-sm-8"><?php echo formatDate($project_data['created_at'], 'M j, Y g:i A'); ?></dd>
                        
                        <dt class="col-sm-4">Last updated:</dt>
                        <dd class="col-sm-8"><?php echo formatDate($project_data['updated_at'], 'M j, Y g:i A'); ?></dd>
                        
                        <dt class="col-sm-4">Deadline:</dt>
                        <dd class="col-sm-8">
                            <?php if ($project_data['deadline']): ?>
                                <?php echo formatDate($project_data['deadline'], 'M j, Y'); ?>
                                <?php
                                $days_left = ceil((strtotime($project_data['deadline']) - time()) / (60 * 60 * 24));
                                if ($days_left < 0): ?>
                                    <span class="badge bg-danger ms-2">Overdue</span>
                                <?php elseif ($days_left <= 7): ?>
                                    <span class="badge bg-warning ms-2"><?php echo $days_left; ?> days left</span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="text-muted">No deadline set</span>
                            <?php endif; ?>
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="task_create.php?project_id=<?php echo $project_id; ?>" class="btn btn-primary">
                            <i class="bi bi-plus-square me-2"></i>Add New Task
                        </a>
                        <a href="project_edit.php?id=<?php echo $project_id; ?>" class="btn btn-outline-primary">
                            <i class="bi bi-pencil me-2"></i>Edit Project
                        </a>
                        <button class="btn btn-outline-secondary" onclick="window.print()">
                            <i class="bi bi-printer me-2"></i>Print Report
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kanban Board -->
    <div class="row">
        <div class="col-12">
            <h5 class="mb-3">Task Board</h5>
        </div>
        
        <div class="col-lg-4 mb-4">
            <div class="kanban-column">
                <div class="kanban-header text-secondary">
                    <i class="bi bi-circle me-2"></i>To Do (<?php echo count($tasks_by_status['todo']); ?>)
                </div>
                <div class="kanban-body" data-status="todo">
                    <?php if (empty($tasks_by_status['todo'])): ?>
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-plus-circle" style="font-size: 2rem;"></i>
                            <p class="mt-2">No tasks in this column</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($tasks_by_status['todo'] as $task_item): ?>
                        <div class="kanban-task" data-task-id="<?php echo $task_item['id']; ?>">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="mb-0">
                                    <a href="task_detail.php?id=<?php echo $task_item['id']; ?>" 
                                       class="text-decoration-none">
                                        <?php echo htmlspecialchars($task_item['title']); ?>
                                    </a>
                                </h6>
                                <span class="priority-indicator priority-<?php echo $task_item['priority']; ?>" 
                                      title="<?php echo ucfirst($task_item['priority']); ?> priority"></span>
                            </div>
                            <p class="text-muted small mb-2 text-truncate-2">
                                <?php echo htmlspecialchars($task_item['description'] ?: 'No description'); ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <?php if ($task_item['assigned_to_name']): ?>
                                        <i class="bi bi-person me-1"></i>
                                        <?php echo htmlspecialchars($task_item['assigned_to_name']); ?>
                                    <?php else: ?>
                                        <i class="bi bi-person-x me-1"></i>Unassigned
                                    <?php endif; ?>
                                </small>
                                <?php if ($task_item['due_date']): ?>
                                <small class="due-date" data-due-date="<?php echo $task_item['due_date']; ?>">
                                    <?php echo formatDate($task_item['due_date'], 'M j'); ?>
                                </small>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 mb-4">
            <div class="kanban-column">
                <div class="kanban-header text-warning">
                    <i class="bi bi-arrow-clockwise me-2"></i>In Progress (<?php echo count($tasks_by_status['in_progress']); ?>)
                </div>
                <div class="kanban-body" data-status="in_progress">
                    <?php if (empty($tasks_by_status['in_progress'])): ?>
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-arrow-clockwise" style="font-size: 2rem;"></i>
                            <p class="mt-2">No tasks in progress</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($tasks_by_status['in_progress'] as $task_item): ?>
                        <div class="kanban-task" data-task-id="<?php echo $task_item['id']; ?>">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="mb-0">
                                    <a href="task_detail.php?id=<?php echo $task_item['id']; ?>" 
                                       class="text-decoration-none">
                                        <?php echo htmlspecialchars($task_item['title']); ?>
                                    </a>
                                </h6>
                                <span class="priority-indicator priority-<?php echo $task_item['priority']; ?>" 
                                      title="<?php echo ucfirst($task_item['priority']); ?> priority"></span>
                            </div>
                            <p class="text-muted small mb-2 text-truncate-2">
                                <?php echo htmlspecialchars($task_item['description'] ?: 'No description'); ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <?php if ($task_item['assigned_to_name']): ?>
                                        <i class="bi bi-person me-1"></i>
                                        <?php echo htmlspecialchars($task_item['assigned_to_name']); ?>
                                    <?php else: ?>
                                        <i class="bi bi-person-x me-1"></i>Unassigned
                                    <?php endif; ?>
                                </small>
                                <?php if ($task_item['due_date']): ?>
                                <small class="due-date" data-due-date="<?php echo $task_item['due_date']; ?>">
                                    <?php echo formatDate($task_item['due_date'], 'M j'); ?>
                                </small>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 mb-4">
            <div class="kanban-column">
                <div class="kanban-header text-success">
                    <i class="bi bi-check-circle me-2"></i>Done (<?php echo count($tasks_by_status['done']); ?>)
                </div>
                <div class="kanban-body" data-status="done">
                    <?php if (empty($tasks_by_status['done'])): ?>
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-check-circle" style="font-size: 2rem;"></i>
                            <p class="mt-2">No completed tasks</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($tasks_by_status['done'] as $task_item): ?>
                        <div class="kanban-task" data-task-id="<?php echo $task_item['id']; ?>">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="mb-0">
                                    <a href="task_detail.php?id=<?php echo $task_item['id']; ?>" 
                                       class="text-decoration-none">
                                        <?php echo htmlspecialchars($task_item['title']); ?>
                                    </a>
                                </h6>
                                <span class="priority-indicator priority-<?php echo $task_item['priority']; ?>" 
                                      title="<?php echo ucfirst($task_item['priority']); ?> priority"></span>
                            </div>
                            <p class="text-muted small mb-2 text-truncate-2">
                                <?php echo htmlspecialchars($task_item['description'] ?: 'No description'); ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <?php if ($task_item['assigned_to_name']): ?>
                                        <i class="bi bi-person me-1"></i>
                                        <?php echo htmlspecialchars($task_item['assigned_to_name']); ?>
                                    <?php else: ?>
                                        <i class="bi bi-person-x me-1"></i>Unassigned
                                    <?php endif; ?>
                                </small>
                                <?php if ($task_item['due_date']): ?>
                                <small class="due-date" data-due-date="<?php echo $task_item['due_date']; ?>">
                                    <?php echo formatDate($task_item['due_date'], 'M j'); ?>
                                </small>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

