<?php
$page_title = 'My Tasks';
require_once '../includes/header.php';
require_once '../includes/task.php';
require_once '../includes/project.php';

// Require authentication
$auth->requireAuth();

$user_id = $_SESSION['user_id'];

// Get filter parameters
$status_filter = getGetData('status', '');
$priority_filter = getGetData('priority', '');
$project_filter = getGetData('project', '');
$search_query = getGetData('search', '');

// Get user's projects for filter dropdown
$user_projects = $project->getAllByUser($user_id);

// Get tasks based on filters
$user_tasks = $task->getAllByUser($user_id);

// Apply filters
if ($status_filter) {
    $user_tasks = array_filter($user_tasks, function($task) use ($status_filter) {
        return $task['status'] === $status_filter;
    });
}

if ($priority_filter) {
    $user_tasks = array_filter($user_tasks, function($task) use ($priority_filter) {
        return $task['priority'] === $priority_filter;
    });
}

if ($project_filter) {
    $user_tasks = array_filter($user_tasks, function($task) use ($project_filter) {
        return $task['project_id'] == $project_filter;
    });
}

if ($search_query) {
    $user_tasks = array_filter($user_tasks, function($task) use ($search_query) {
        return stripos($task['title'], $search_query) !== false || 
               stripos($task['description'], $search_query) !== false;
    });
}

// Get task statistics
$task_stats = $task->getUserStatistics($user_id);
$overdue_tasks = $task->getOverdueTasks($user_id);
$upcoming_tasks = $task->getUpcomingTasks($user_id, 7);
?>

<div class="container-fluid">
    <!-- Page Header -->
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">My Tasks</h1>
                    <p class="text-muted">Manage and track your assigned tasks</p>
                </div>
                <div>
                    <a href="task_create.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Create New Task
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Task Statistics -->
    <div class="row dashboard-stats mb-4">
        <div class="col-md-3 mb-3">
            <div class="card text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Total Tasks</h6>
                            <h2 class="display-6 mb-0"><?php echo $task_stats['total_tasks']; ?></h2>
                        </div>
                        <i class="bi bi-check-square stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">In Progress</h6>
                            <h2 class="display-6 mb-0"><?php echo $task_stats['in_progress_count']; ?></h2>
                        </div>
                        <i class="bi bi-clock stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Completed</h6>
                            <h2 class="display-6 mb-0"><?php echo $task_stats['done_count']; ?></h2>
                        </div>
                        <i class="bi bi-check-circle stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Overdue</h6>
                            <h2 class="display-6 mb-0"><?php echo count($overdue_tasks); ?></h2>
                        </div>
                        <i class="bi bi-exclamation-triangle stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label for="search" class="form-label">Search Tasks</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="<?php echo htmlspecialchars($search_query); ?>" 
                                   placeholder="Search by title or description">
                        </div>
                        <div class="col-md-2">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">All Status</option>
                                <option value="todo" <?php echo $status_filter === 'todo' ? 'selected' : ''; ?>>To Do</option>
                                <option value="in_progress" <?php echo $status_filter === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                                <option value="done" <?php echo $status_filter === 'done' ? 'selected' : ''; ?>>Done</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="priority" class="form-label">Priority</label>
                            <select class="form-select" id="priority" name="priority">
                                <option value="">All Priorities</option>
                                <option value="high" <?php echo $priority_filter === 'high' ? 'selected' : ''; ?>>High</option>
                                <option value="medium" <?php echo $priority_filter === 'medium' ? 'selected' : ''; ?>>Medium</option>
                                <option value="low" <?php echo $priority_filter === 'low' ? 'selected' : ''; ?>>Low</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="project" class="form-label">Project</label>
                            <select class="form-select" id="project" name="project">
                                <option value="">All Projects</option>
                                <?php foreach ($user_projects as $proj): ?>
                                <option value="<?php echo $proj['id']; ?>" <?php echo $project_filter == $proj['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($proj['title']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <div class="d-flex gap-2 w-100">
                                <button type="submit" class="btn btn-primary flex-fill">
                                    <i class="bi bi-search me-1"></i>Filter
                                </button>
                                <a href="tasks.php" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-clockwise"></i>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Tasks List -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Tasks (<?php echo count($user_tasks); ?>)</h5>
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="viewMode('list')">
                            <i class="bi bi-list"></i>
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="viewMode('kanban')">
                            <i class="bi bi-kanban"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($user_tasks)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-check-square text-muted" style="font-size: 3rem;"></i>
                        <h5 class="mt-3 text-muted">No tasks found</h5>
                        <p class="text-muted">Create your first task or adjust your filters</p>
                        <a href="task_create.php" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i>Create Task
                        </a>
                    </div>
                    <?php else: ?>
                    
                    <!-- List View -->
                    <div id="list-view">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Task</th>
                                        <th>Project</th>
                                        <th>Status</th>
                                        <th>Priority</th>
                                        <th>Due Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($user_tasks as $task): ?>
                                    <tr class="task-item priority-<?php echo $task['priority']; ?>">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="priority-indicator priority-<?php echo $task['priority']; ?>"></span>
                                                <div>
                                                    <h6 class="mb-0"><?php echo htmlspecialchars($task['title']); ?></h6>
                                                    <small class="text-muted"><?php echo htmlspecialchars(substr($task['description'], 0, 100)); ?><?php echo strlen($task['description']) > 100 ? '...' : ''; ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark"><?php echo htmlspecialchars($task['project_title']); ?></span>
                                        </td>
                                        <td>
                                            <span class="task-status <?php echo $task['status']; ?>">
                                                <?php echo ucfirst(str_replace('_', ' ', $task['status'])); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?php echo $task['priority'] === 'high' ? 'danger' : ($task['priority'] === 'medium' ? 'warning' : 'success'); ?>">
                                                <?php echo ucfirst($task['priority']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($task['due_date']): ?>
                                                <?php 
                                                $due_date = new DateTime($task['due_date']);
                                                $today = new DateTime();
                                                $diff = $today->diff($due_date);
                                                $is_overdue = $due_date < $today && $task['status'] !== 'done';
                                                ?>
                                                <span class="due-date <?php echo $is_overdue ? 'due-overdue' : ($diff->days <= 1 ? 'due-today' : 'due-upcoming'); ?>">
                                                    <?php echo $due_date->format('M j, Y'); ?>
                                                    <?php if ($is_overdue): ?>
                                                        <i class="bi bi-exclamation-triangle ms-1"></i>
                                                    <?php endif; ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">No due date</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="project_detail.php?id=<?php echo $task['project_id']; ?>" 
                                                   class="btn btn-outline-primary" title="View Project">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <button type="button" class="btn btn-outline-success" 
                                                        onclick="updateTaskStatus(<?php echo $task['id']; ?>, 'done')" 
                                                        title="Mark as Done">
                                                    <i class="bi bi-check"></i>
                                                </button>
                                                <button type="button" class="btn btn-outline-warning" 
                                                        onclick="updateTaskStatus(<?php echo $task['id']; ?>, 'in_progress')" 
                                                        title="Mark as In Progress">
                                                    <i class="bi bi-clock"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Kanban View (Hidden by default) -->
                    <div id="kanban-view" style="display: none;">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="kanban-column">
                                    <div class="kanban-header">
                                        <h6 class="mb-0">To Do</h6>
                                        <span class="badge bg-secondary"><?php echo count(array_filter($user_tasks, function($t) { return $t['status'] === 'todo'; })); ?></span>
                                    </div>
                                    <div class="kanban-body">
                                        <?php foreach (array_filter($user_tasks, function($t) { return $t['status'] === 'todo'; }) as $task): ?>
                                        <div class="kanban-task" onclick="viewTask(<?php echo $task['id']; ?>)">
                                            <h6 class="mb-2"><?php echo htmlspecialchars($task['title']); ?></h6>
                                            <p class="text-muted small mb-2"><?php echo htmlspecialchars(substr($task['description'], 0, 80)); ?>...</p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="badge bg-<?php echo $task['priority'] === 'high' ? 'danger' : ($task['priority'] === 'medium' ? 'warning' : 'success'); ?>">
                                                    <?php echo ucfirst($task['priority']); ?>
                                                </span>
                                                <small class="text-muted"><?php echo htmlspecialchars($task['project_title']); ?></small>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="kanban-column">
                                    <div class="kanban-header">
                                        <h6 class="mb-0">In Progress</h6>
                                        <span class="badge bg-warning"><?php echo count(array_filter($user_tasks, function($t) { return $t['status'] === 'in_progress'; })); ?></span>
                                    </div>
                                    <div class="kanban-body">
                                        <?php foreach (array_filter($user_tasks, function($t) { return $t['status'] === 'in_progress'; }) as $task): ?>
                                        <div class="kanban-task" onclick="viewTask(<?php echo $task['id']; ?>)">
                                            <h6 class="mb-2"><?php echo htmlspecialchars($task['title']); ?></h6>
                                            <p class="text-muted small mb-2"><?php echo htmlspecialchars(substr($task['description'], 0, 80)); ?>...</p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="badge bg-<?php echo $task['priority'] === 'high' ? 'danger' : ($task['priority'] === 'medium' ? 'warning' : 'success'); ?>">
                                                    <?php echo ucfirst($task['priority']); ?>
                                                </span>
                                                <small class="text-muted"><?php echo htmlspecialchars($task['project_title']); ?></small>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="kanban-column">
                                    <div class="kanban-header">
                                        <h6 class="mb-0">Done</h6>
                                        <span class="badge bg-success"><?php echo count(array_filter($user_tasks, function($t) { return $t['status'] === 'done'; })); ?></span>
                                    </div>
                                    <div class="kanban-body">
                                        <?php foreach (array_filter($user_tasks, function($t) { return $t['status'] === 'done'; }) as $task): ?>
                                        <div class="kanban-task" onclick="viewTask(<?php echo $task['id']; ?>)">
                                            <h6 class="mb-2"><?php echo htmlspecialchars($task['title']); ?></h6>
                                            <p class="text-muted small mb-2"><?php echo htmlspecialchars(substr($task['description'], 0, 80)); ?>...</p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="badge bg-<?php echo $task['priority'] === 'high' ? 'danger' : ($task['priority'] === 'medium' ? 'warning' : 'success'); ?>">
                                                    <?php echo ucfirst($task['priority']); ?>
                                                </span>
                                                <small class="text-muted"><?php echo htmlspecialchars($task['project_title']); ?></small>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function viewMode(mode) {
    if (mode === 'list') {
        document.getElementById('list-view').style.display = 'block';
        document.getElementById('kanban-view').style.display = 'none';
    } else {
        document.getElementById('list-view').style.display = 'none';
        document.getElementById('kanban-view').style.display = 'block';
    }
}

function updateTaskStatus(taskId, status) {
    if (confirm('Are you sure you want to update this task status?')) {
        fetch('task_actions.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=update_status&task_id=' + taskId + '&status=' + status
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while updating the task.');
        });
    }
}

function viewTask(taskId) {
    // You can implement a modal or redirect to task detail page
    alert('Task detail view would open here for task ID: ' + taskId);
}
</script>

<?php require_once '../includes/footer.php'; ?> 