<?php
/**
 * Task Management Functions
 * Project Management System
 * 
 * This file contains all task-related functions
 */

require_once '../config/database.php';

class Task {
    private $db;
    
    public function __construct() {
        global $database;
        $this->db = $database;
    }
    
    /**
     * Create a new task
     */
    public function create($title, $description, $project_id, $assigned_to, $priority, $due_date, $created_by) {
        try {
            // Validate input
            if (!$this->validateTaskData($title, $description, $project_id, $priority, $due_date)) {
                return ['success' => false, 'message' => 'Invalid task data'];
            }
            
            // Check if user owns the project
            if (!$this->userOwnsProject($project_id, $created_by)) {
                return ['success' => false, 'message' => 'Unauthorized to create task in this project'];
            }
            
            $sql = "INSERT INTO tasks (title, description, project_id, assigned_to, priority, due_date, created_by) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $this->db->execute($sql, [$title, $description, $project_id, $assigned_to, $priority, $due_date, $created_by]);
            
            $task_id = $this->db->lastInsertId();
            
            return ['success' => true, 'message' => 'Task created successfully', 'task_id' => $task_id];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to create task: ' . $e->getMessage()];
        }
    }
    
    /**
     * Get task by ID
     */
    public function getById($id) {
        try {
            $sql = "SELECT t.*, p.title as project_title,
                    CONCAT(assigned.first_name, ' ', assigned.last_name) as assigned_to_name,
                    CONCAT(creator.first_name, ' ', creator.last_name) as created_by_name
                    FROM tasks t
                    LEFT JOIN projects p ON t.project_id = p.id
                    LEFT JOIN users assigned ON t.assigned_to = assigned.id
                    LEFT JOIN users creator ON t.created_by = creator.id
                    WHERE t.id = ?";
            return $this->db->fetchOne($sql, [$id]);
        } catch (Exception $e) {
            return null;
        }
    }
    
    /**
     * Get all tasks for a project
     */
    public function getAllByProject($project_id, $user_id) {
        try {
            // Check if user owns the project
            if (!$this->userOwnsProject($project_id, $user_id)) {
                return [];
            }
            
            $sql = "SELECT t.*, p.title as project_title,
                    CONCAT(assigned.first_name, ' ', assigned.last_name) as assigned_to_name,
                    CONCAT(creator.first_name, ' ', creator.last_name) as created_by_name
                    FROM tasks t
                    LEFT JOIN projects p ON t.project_id = p.id
                    LEFT JOIN users assigned ON t.assigned_to = assigned.id
                    LEFT JOIN users creator ON t.created_by = creator.id
                    WHERE t.project_id = ?
                    ORDER BY 
                        CASE t.status 
                            WHEN 'todo' THEN 1 
                            WHEN 'in_progress' THEN 2 
                            WHEN 'done' THEN 3 
                        END,
                        CASE t.priority 
                            WHEN 'high' THEN 1 
                            WHEN 'medium' THEN 2 
                            WHEN 'low' THEN 3 
                        END,
                        t.due_date ASC";
            return $this->db->fetchAll($sql, [$project_id]);
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Get tasks assigned to a user
     */
    public function getAllByUser($user_id) {
        try {
            $sql = "SELECT t.*, p.title as project_title,
                    CONCAT(assigned.first_name, ' ', assigned.last_name) as assigned_to_name,
                    CONCAT(creator.first_name, ' ', creator.last_name) as created_by_name
                    FROM tasks t
                    LEFT JOIN projects p ON t.project_id = p.id
                    LEFT JOIN users assigned ON t.assigned_to = assigned.id
                    LEFT JOIN users creator ON t.created_by = creator.id
                    WHERE t.assigned_to = ?
                    ORDER BY 
                        CASE t.status 
                            WHEN 'todo' THEN 1 
                            WHEN 'in_progress' THEN 2 
                            WHEN 'done' THEN 3 
                        END,
                        CASE t.priority 
                            WHEN 'high' THEN 1 
                            WHEN 'medium' THEN 2 
                            WHEN 'low' THEN 3 
                        END,
                        t.due_date ASC";
            return $this->db->fetchAll($sql, [$user_id]);
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Update task
     */
    public function update($id, $title, $description, $assigned_to, $status, $priority, $due_date, $user_id) {
        try {
            // Get task to check permissions
            $task = $this->getById($id);
            if (!$task) {
                return ['success' => false, 'message' => 'Task not found'];
            }
            
            // Check if user owns the project or is assigned to the task
            if (!$this->userOwnsProject($task['project_id'], $user_id) && $task['assigned_to'] != $user_id) {
                return ['success' => false, 'message' => 'Unauthorized to update this task'];
            }
            
            // Validate input
            if (!$this->validateTaskData($title, $description, $task['project_id'], $priority, $due_date)) {
                return ['success' => false, 'message' => 'Invalid task data'];
            }
            
            if (!in_array($status, ['todo', 'in_progress', 'done'])) {
                return ['success' => false, 'message' => 'Invalid task status'];
            }
            
            $sql = "UPDATE tasks SET title = ?, description = ?, assigned_to = ?, status = ?, priority = ?, due_date = ? 
                    WHERE id = ?";
            $this->db->execute($sql, [$title, $description, $assigned_to, $status, $priority, $due_date, $id]);
            
            return ['success' => true, 'message' => 'Task updated successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to update task: ' . $e->getMessage()];
        }
    }
    
    /**
     * Update task status only
     */
    public function updateStatus($id, $status, $user_id) {
        try {
            // Get task to check permissions
            $task = $this->getById($id);
            if (!$task) {
                return ['success' => false, 'message' => 'Task not found'];
            }
            
            // Check if user owns the project or is assigned to the task
            if (!$this->userOwnsProject($task['project_id'], $user_id) && $task['assigned_to'] != $user_id) {
                return ['success' => false, 'message' => 'Unauthorized to update this task'];
            }
            
            if (!in_array($status, ['todo', 'in_progress', 'done'])) {
                return ['success' => false, 'message' => 'Invalid task status'];
            }
            
            $sql = "UPDATE tasks SET status = ? WHERE id = ?";
            $this->db->execute($sql, [$status, $id]);
            
            return ['success' => true, 'message' => 'Task status updated successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to update task status: ' . $e->getMessage()];
        }
    }
    
    /**
     * Delete task
     */
    public function delete($id, $user_id) {
        try {
            // Get task to check permissions
            $task = $this->getById($id);
            if (!$task) {
                return ['success' => false, 'message' => 'Task not found'];
            }
            
            // Check if user owns the project
            if (!$this->userOwnsProject($task['project_id'], $user_id)) {
                return ['success' => false, 'message' => 'Unauthorized to delete this task'];
            }
            
            $sql = "DELETE FROM tasks WHERE id = ?";
            $this->db->execute($sql, [$id]);
            
            return ['success' => true, 'message' => 'Task deleted successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to delete task: ' . $e->getMessage()];
        }
    }
    
    /**
     * Get tasks with upcoming due dates
     */
    public function getUpcomingTasks($user_id, $days = 7) {
        try {
            $sql = "SELECT t.*, p.title as project_title,
                    CONCAT(assigned.first_name, ' ', assigned.last_name) as assigned_to_name,
                    DATEDIFF(t.due_date, CURDATE()) as days_remaining
                    FROM tasks t
                    LEFT JOIN projects p ON t.project_id = p.id
                    LEFT JOIN users assigned ON t.assigned_to = assigned.id
                    WHERE t.assigned_to = ? 
                    AND t.due_date IS NOT NULL 
                    AND t.due_date >= CURDATE() 
                    AND t.due_date <= DATE_ADD(CURDATE(), INTERVAL ? DAY)
                    AND t.status != 'done'
                    ORDER BY t.due_date ASC";
            return $this->db->fetchAll($sql, [$user_id, $days]);
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Get overdue tasks
     */
    public function getOverdueTasks($user_id) {
        try {
            $sql = "SELECT t.*, p.title as project_title,
                    CONCAT(assigned.first_name, ' ', assigned.last_name) as assigned_to_name,
                    DATEDIFF(CURDATE(), t.due_date) as days_overdue
                    FROM tasks t
                    LEFT JOIN projects p ON t.project_id = p.id
                    LEFT JOIN users assigned ON t.assigned_to = assigned.id
                    WHERE t.assigned_to = ? 
                    AND t.due_date IS NOT NULL 
                    AND t.due_date < CURDATE()
                    AND t.status != 'done'
                    ORDER BY t.due_date ASC";
            return $this->db->fetchAll($sql, [$user_id]);
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Search tasks
     */
    public function search($user_id, $query, $project_id = null) {
        try {
            $search_term = "%$query%";
            $params = [$user_id, $search_term, $search_term];
            
            $sql = "SELECT t.*, p.title as project_title,
                    CONCAT(assigned.first_name, ' ', assigned.last_name) as assigned_to_name,
                    CONCAT(creator.first_name, ' ', creator.last_name) as created_by_name
                    FROM tasks t
                    LEFT JOIN projects p ON t.project_id = p.id
                    LEFT JOIN users assigned ON t.assigned_to = assigned.id
                    LEFT JOIN users creator ON t.created_by = creator.id
                    WHERE (t.assigned_to = ? OR p.created_by = ?)
                    AND (t.title LIKE ? OR t.description LIKE ?)";
            
            if ($project_id) {
                $sql .= " AND t.project_id = ?";
                $params[] = $project_id;
            }
            
            $sql .= " ORDER BY t.created_at DESC";
            
            return $this->db->fetchAll($sql, $params);
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Get task statistics for a user
     */
    public function getUserStatistics($user_id) {
        try {
            $sql = "SELECT 
                    COUNT(*) as total_tasks,
                    SUM(CASE WHEN status = 'todo' THEN 1 ELSE 0 END) as todo_count,
                    SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_count,
                    SUM(CASE WHEN status = 'done' THEN 1 ELSE 0 END) as done_count,
                    SUM(CASE WHEN due_date < CURDATE() AND status != 'done' THEN 1 ELSE 0 END) as overdue_count
                    FROM tasks 
                    WHERE assigned_to = ?";
            return $this->db->fetchOne($sql, [$user_id]);
        } catch (Exception $e) {
            return [
                'total_tasks' => 0,
                'todo_count' => 0,
                'in_progress_count' => 0,
                'done_count' => 0,
                'overdue_count' => 0
            ];
        }
    }
    
    /**
     * Check if user owns project
     */
    private function userOwnsProject($project_id, $user_id) {
        $sql = "SELECT COUNT(*) as count FROM projects WHERE id = ? AND created_by = ?";
        $result = $this->db->fetchOne($sql, [$project_id, $user_id]);
        return $result['count'] > 0;
    }
    
    /**
     * Validate task data
     */
    private function validateTaskData($title, $description, $project_id, $priority, $due_date) {
        // Title validation
        if (strlen(trim($title)) < 1 || strlen($title) > 200) {
            return false;
        }
        
        // Description validation (optional)
        if (strlen($description) > 1000) {
            return false;
        }
        
        // Project ID validation
        if (!is_numeric($project_id) || $project_id <= 0) {
            return false;
        }
        
        // Priority validation
        if (!in_array($priority, ['low', 'medium', 'high'])) {
            return false;
        }
        
        // Due date validation (optional)
        if ($due_date && !strtotime($due_date)) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Get all users for assignment dropdown
     */
    public function getAllUsers() {
        try {
            $sql = "SELECT id, username, CONCAT(first_name, ' ', last_name) as full_name 
                    FROM users 
                    WHERE is_active = 1 
                    ORDER BY first_name, last_name";
            return $this->db->fetchAll($sql);
        } catch (Exception $e) {
            return [];
        }
    }
}

// Global task instance
$task = new Task();
?>

