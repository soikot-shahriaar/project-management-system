<?php
require_once '../includes/session.php';
require_once '../includes/auth.php';
require_once '../includes/task.php';

// Require authentication
$auth->requireAuth();

// Set JSON response header
header('Content-Type: application/json');

$user_id = $_SESSION['user_id'];
$response = ['success' => false, 'message' => 'Invalid request'];

if (isPost()) {
    $action = getPostData('action');
    
    switch ($action) {
        case 'update_status':
            $task_id = getPostData('task_id');
            $status = getPostData('status');
            
            if ($task_id && $status) {
                $result = $task->updateStatus($task_id, $status, $user_id);
                $response = $result;
            } else {
                $response['message'] = 'Missing task ID or status';
            }
            break;
            
        default:
            $response['message'] = 'Unknown action';
            break;
    }
}

echo json_encode($response);
exit;
?>

