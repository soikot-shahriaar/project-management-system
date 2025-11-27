<?php
$page_title = 'Dashboard';
require_once '../includes/header.php';
require_once '../includes/project.php';
require_once '../includes/task.php';

// Require authentication
$auth->requireAuth();

$user_id = $_SESSION['user_id'];

// Get dashboard data
$user_projects = $project->getAllByUser($user_id);
$user_tasks = $task->getAllByUser($user_id);
$task_stats = $task->getUserStatistics($user_id);
$upcoming_tasks = $task->getUpcomingTasks($user_id, 7);
$overdue_tasks = $task->getOverdueTasks($user_id);
$upcoming_projects = $project->getUpcomingDeadlines($user_id, 7);

// Calculate project statistics
$total_projects = count($user_projects);
$active_projects = count(array_filter($user_projects, function($p) { return $p['status'] === 'active'; }));
$completed_projects = count(array_filter($user_projects, function($p) { return $p['status'] === 'completed'; }));
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">Dashboard</h1>
                    <p class="text-muted">Welcome back, <?php echo htmlspecialchars($current_user['first_name']); ?>!</p>
                </div>
                <div>
                    <a href="project_create.php" class="btn btn-primary me-2">
                        <i class="bi bi-plus-circle me-1"></i>New Project
                    </a>
                    <a href="task_create.php" class="btn btn-outline-primary">
                        <i class="bi bi-plus-square me-1"></i>New Task
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row dashboard-stats mb-4">
        <div class="col-md-3 mb-3">
            <div class="card text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Total Projects</h6>
                            <h2 class="display-6 mb-0"><?php echo $total_projects; ?></h2>
                        </div>
                        <i class="bi bi-folder stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Active Projects</h6>
                            <h2 class="display-6 mb-0"><?php echo $active_projects; ?></h2>
                        </div>
                        <i class="bi bi-play-circle stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>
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
                            <h6 class="card-title mb-0">Completed Tasks</h6>
                            <h2 class="display-6 mb-0"><?php echo $task_stats['done_count']; ?></h2>
                        </div>
                        <i class="bi bi-check-circle stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Projects -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-folder me-2"></i>Recent Projects
                    </h5>
                    <a href="projects.php" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php if (empty($user_projects)): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-folder-x text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-2">No projects yet. Create your first project!</p>
                            <a href="project_create.php" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-1"></i>Create Project
                            </a>
                        </div>
                    <?php else: ?>
                        <?php foreach (array_slice($user_projects, 0, 5) as $proj): ?>
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <h6 class="mb-1">
                                    <a href="project_detail.php?id=<?php echo $proj['id']; ?>" 
                                       class="text-decoration-none">
                                        <?php echo htmlspecialchars($proj['title']); ?>
                                    </a>
                                </h6>
                                <small class="text-muted">
                                    <?php echo $proj['total_tasks']; ?> tasks • 
                                    <?php if ($proj['deadline']): ?>
                                        Due <?php echo formatDate($proj['deadline'], 'M j, Y'); ?>
                                    <?php else: ?>
                                        No deadline
                                    <?php endif; ?>
                                </small>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-<?php 
                                    echo $proj['status'] === 'active' ? 'success' : 
                                        ($proj['status'] === 'completed' ? 'secondary' : 
                                        ($proj['status'] === 'on_hold' ? 'warning' : 'info')); 
                                ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $proj['status'])); ?>
                                </span>
                                <?php if ($proj['total_tasks'] > 0): ?>
                                <div class="progress mt-1" style="height: 4px; width: 80px;">
                                    <div class="progress-bar" role="progressbar" 
                                         style="width: <?php echo round(($proj['completed_tasks'] / $proj['total_tasks']) * 100); ?>%">
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Task Overview -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-list-task me-2"></i>Task Overview
                    </h5>
                    <a href="tasks.php" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php if ($task_stats['total_tasks'] == 0): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-list-task text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-2">No tasks assigned to you yet.</p>
                        </div>
                    <?php else: ?>
                        <div class="row text-center">
                            <div class="col-4">
                                <div class="border-end">
                                    <h4 class="text-secondary"><?php echo $task_stats['todo_count']; ?></h4>
                                    <small class="text-muted">To Do</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="border-end">
                                    <h4 class="text-warning"><?php echo $task_stats['in_progress_count']; ?></h4>
                                    <small class="text-muted">In Progress</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <h4 class="text-success"><?php echo $task_stats['done_count']; ?></h4>
                                <small class="text-muted">Done</small>
                            </div>
                        </div>
                        
                        <?php if ($task_stats['overdue_count'] > 0): ?>
                        <div class="alert alert-warning mt-3 mb-0">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            You have <strong><?php echo $task_stats['overdue_count']; ?></strong> overdue task(s).
                            <a href="tasks.php?filter=overdue" class="alert-link">View them</a>
                        </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Upcoming Tasks -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-clock me-2"></i>Upcoming Tasks (Next 7 Days)
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (empty($upcoming_tasks)): ?>
                        <div class="text-center py-3">
                            <i class="bi bi-calendar-check text-muted" style="font-size: 2rem;"></i>
                            <p class="text-muted mt-2 mb-0">No upcoming tasks in the next 7 days.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($upcoming_tasks as $task_item): ?>
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <h6 class="mb-1">
                                    <a href="task_detail.php?id=<?php echo $task_item['id']; ?>" 
                                       class="text-decoration-none">
                                        <?php echo htmlspecialchars($task_item['title']); ?>
                                    </a>
                                </h6>
                                <small class="text-muted">
                                    <?php echo htmlspecialchars($task_item['project_title']); ?>
                                </small>
                            </div>
                            <div class="text-end">
                                <small class="text-<?php echo $task_item['days_remaining'] <= 1 ? 'danger' : 'warning'; ?>">
                                    <?php 
                                    if ($task_item['days_remaining'] == 0) {
                                        echo 'Due today';
                                    } elseif ($task_item['days_remaining'] == 1) {
                                        echo 'Due tomorrow';
                                    } else {
                                        echo 'Due in ' . $task_item['days_remaining'] . ' days';
                                    }
                                    ?>
                                </small>
                                <br>
                                <span class="badge bg-<?php 
                                    echo $task_item['priority'] === 'high' ? 'danger' : 
                                        ($task_item['priority'] === 'medium' ? 'warning' : 'success'); 
                                ?>">
                                    <?php echo ucfirst($task_item['priority']); ?>
                                </span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Project Deadlines -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-calendar-event me-2"></i>Upcoming Project Deadlines
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (empty($upcoming_projects)): ?>
                        <div class="text-center py-3">
                            <i class="bi bi-calendar-x text-muted" style="font-size: 2rem;"></i>
                            <p class="text-muted mt-2 mb-0">No upcoming project deadlines.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($upcoming_projects as $proj): ?>
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <h6 class="mb-1">
                                    <a href="project_detail.php?id=<?php echo $proj['id']; ?>" 
                                       class="text-decoration-none">
                                        <?php echo htmlspecialchars($proj['title']); ?>
                                    </a>
                                </h6>
                                <small class="text-muted">
                                    <?php echo formatDate($proj['deadline'], 'M j, Y'); ?>
                                </small>
                            </div>
                            <div class="text-end">
                                <small class="text-<?php echo $proj['days_remaining'] <= 1 ? 'danger' : 'warning'; ?>">
                                    <?php 
                                    if ($proj['days_remaining'] == 0) {
                                        echo 'Due today';
                                    } elseif ($proj['days_remaining'] == 1) {
                                        echo 'Due tomorrow';
                                    } else {
                                        echo $proj['days_remaining'] . ' days left';
                                    }
                                    ?>
                                </small>
                                <br>
                                <span class="badge bg-<?php 
                                    echo $proj['status'] === 'active' ? 'success' : 
                                        ($proj['status'] === 'completed' ? 'secondary' : 
                                        ($proj['status'] === 'on_hold' ? 'warning' : 'info')); 
                                ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $proj['status'])); ?>
                                </span>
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

