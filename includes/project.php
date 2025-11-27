<?php
/**
 * Project Management Functions
 * Project Management System
 * 
 * This file contains all project-related functions
 */

require_once '../config/database.php';

class Project {
    private $db;
    
    public function __construct() {
        global $database;
        $this->db = $database;
    }
    
    /**
     * Create a new project
     */
    public function create($title, $description, $deadline, $created_by) {
        try {
            // Validate input
            if (!$this->validateProjectData($title, $description, $deadline)) {
                return ['success' => false, 'message' => 'Invalid project data'];
            }
            
            $sql = "INSERT INTO projects (title, description, deadline, created_by) VALUES (?, ?, ?, ?)";
            $this->db->execute($sql, [$title, $description, $deadline, $created_by]);
            
            $project_id = $this->db->lastInsertId();
            
            return ['success' => true, 'message' => 'Project created successfully', 'project_id' => $project_id];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to create project: ' . $e->getMessage()];
        }
    }
    
    /**
     * Get project by ID
     */
    public function getById($id) {
        try {
            $sql = "SELECT p.*, CONCAT(u.first_name, ' ', u.last_name) as created_by_name 
                    FROM projects p 
                    LEFT JOIN users u ON p.created_by = u.id 
                    WHERE p.id = ?";
            return $this->db->fetchOne($sql, [$id]);
        } catch (Exception $e) {
            return null;
        }
    }
    
    /**
     * Get all projects for a user
     */
    public function getAllByUser($user_id) {
        try {
            $sql = "SELECT p.*, CONCAT(u.first_name, ' ', u.last_name) as created_by_name,
                    COUNT(t.id) as total_tasks,
                    SUM(CASE WHEN t.status = 'todo' THEN 1 ELSE 0 END) as todo_tasks,
                    SUM(CASE WHEN t.status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_tasks,
                    SUM(CASE WHEN t.status = 'done' THEN 1 ELSE 0 END) as completed_tasks
                    FROM projects p 
                    LEFT JOIN users u ON p.created_by = u.id 
                    LEFT JOIN tasks t ON p.id = t.project_id
                    WHERE p.created_by = ?
                    GROUP BY p.id
                    ORDER BY p.created_at DESC";
            return $this->db->fetchAll($sql, [$user_id]);
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Get all projects (for admin or overview)
     */
    public function getAll() {
        try {
            $sql = "SELECT p.*, CONCAT(u.first_name, ' ', u.last_name) as created_by_name,
                    COUNT(t.id) as total_tasks,
                    SUM(CASE WHEN t.status = 'todo' THEN 1 ELSE 0 END) as todo_tasks,
                    SUM(CASE WHEN t.status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_tasks,
                    SUM(CASE WHEN t.status = 'done' THEN 1 ELSE 0 END) as completed_tasks
                    FROM projects p 
                    LEFT JOIN users u ON p.created_by = u.id 
                    LEFT JOIN tasks t ON p.id = t.project_id
                    GROUP BY p.id
                    ORDER BY p.created_at DESC";
            return $this->db->fetchAll($sql);
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Update project
     */
    public function update($id, $title, $description, $deadline, $status, $user_id) {
        try {
            // Check if user owns the project
            if (!$this->userOwnsProject($id, $user_id)) {
                return ['success' => false, 'message' => 'Unauthorized to update this project'];
            }
            
            // Validate input
            if (!$this->validateProjectData($title, $description, $deadline)) {
                return ['success' => false, 'message' => 'Invalid project data'];
            }
            
            if (!in_array($status, ['planning', 'active', 'completed', 'on_hold'])) {
                return ['success' => false, 'message' => 'Invalid project status'];
            }
            
            $sql = "UPDATE projects SET title = ?, description = ?, deadline = ?, status = ? WHERE id = ?";
            $this->db->execute($sql, [$title, $description, $deadline, $status, $id]);
            
            return ['success' => true, 'message' => 'Project updated successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to update project: ' . $e->getMessage()];
        }
    }
    
    /**
     * Delete project
     */
    public function delete($id, $user_id) {
        try {
            // Check if user owns the project
            if (!$this->userOwnsProject($id, $user_id)) {
                return ['success' => false, 'message' => 'Unauthorized to delete this project'];
            }
            
            // Delete project (tasks will be deleted automatically due to foreign key constraint)
            $sql = "DELETE FROM projects WHERE id = ?";
            $this->db->execute($sql, [$id]);
            
            return ['success' => true, 'message' => 'Project deleted successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to delete project: ' . $e->getMessage()];
        }
    }
    
    /**
     * Get project statistics
     */
    public function getStatistics($id) {
        try {
            $sql = "SELECT 
                    COUNT(*) as total_tasks,
                    SUM(CASE WHEN status = 'todo' THEN 1 ELSE 0 END) as todo_count,
                    SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_count,
                    SUM(CASE WHEN status = 'done' THEN 1 ELSE 0 END) as done_count,
                    ROUND((SUM(CASE WHEN status = 'done' THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2) as completion_percentage
                    FROM tasks 
                    WHERE project_id = ?";
            $stats = $this->db->fetchOne($sql, [$id]);
            
            // Handle division by zero
            if ($stats['total_tasks'] == 0) {
                $stats['completion_percentage'] = 0;
            }
            
            return $stats;
        } catch (Exception $e) {
            return [
                'total_tasks' => 0,
                'todo_count' => 0,
                'in_progress_count' => 0,
                'done_count' => 0,
                'completion_percentage' => 0
            ];
        }
    }
    
    /**
     * Get projects with upcoming deadlines
     */
    public function getUpcomingDeadlines($user_id, $days = 7) {
        try {
            $sql = "SELECT p.*, CONCAT(u.first_name, ' ', u.last_name) as created_by_name,
                    DATEDIFF(p.deadline, CURDATE()) as days_remaining
                    FROM projects p 
                    LEFT JOIN users u ON p.created_by = u.id 
                    WHERE p.created_by = ? 
                    AND p.deadline IS NOT NULL 
                    AND p.deadline >= CURDATE() 
                    AND p.deadline <= DATE_ADD(CURDATE(), INTERVAL ? DAY)
                    AND p.status != 'completed'
                    ORDER BY p.deadline ASC";
            return $this->db->fetchAll($sql, [$user_id, $days]);
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Search projects
     */
    public function search($user_id, $query) {
        try {
            $search_term = "%$query%";
            $sql = "SELECT p.*, CONCAT(u.first_name, ' ', u.last_name) as created_by_name
                    FROM projects p 
                    LEFT JOIN users u ON p.created_by = u.id 
                    WHERE p.created_by = ? 
                    AND (p.title LIKE ? OR p.description LIKE ?)
                    ORDER BY p.created_at DESC";
            return $this->db->fetchAll($sql, [$user_id, $search_term, $search_term]);
        } catch (Exception $e) {
            return [];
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
     * Validate project data
     */
    private function validateProjectData($title, $description, $deadline) {
        // Title validation
        if (strlen(trim($title)) < 1 || strlen($title) > 200) {
            return false;
        }
        
        // Description validation (optional)
        if (strlen($description) > 1000) {
            return false;
        }
        
        // Deadline validation (optional)
        if ($deadline && !strtotime($deadline)) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Get project team members (users assigned to tasks in this project)
     */
    public function getTeamMembers($project_id) {
        try {
            $sql = "SELECT DISTINCT u.id, u.username, CONCAT(u.first_name, ' ', u.last_name) as full_name,
                    COUNT(t.id) as assigned_tasks
                    FROM users u
                    INNER JOIN tasks t ON u.id = t.assigned_to
                    WHERE t.project_id = ?
                    GROUP BY u.id, u.username, u.first_name, u.last_name
                    ORDER BY u.first_name, u.last_name";
            return $this->db->fetchAll($sql, [$project_id]);
        } catch (Exception $e) {
            return [];
        }
    }
}

// Global project instance
$project = new Project();
?>

