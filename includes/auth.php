<?php
/**
 * Authentication Functions
 * Project Management System
 * 
 * This file contains all authentication-related functions
 */

require_once __DIR__ . '/../config/database.php';

class Auth {
    private $db;
    
    public function __construct() {
        global $database;
        $this->db = $database;
    }
    
    /**
     * Register a new user
     */
    public function register($username, $email, $password, $first_name, $last_name) {
        try {
            // Check if username or email already exists
            if ($this->userExists($username, $email)) {
                return ['success' => false, 'message' => 'Username or email already exists'];
            }
            
            // Validate input
            $validation = $this->validateRegistrationData($username, $email, $password, $first_name, $last_name);
            if (!$validation['valid']) {
                return ['success' => false, 'message' => $validation['message']];
            }
            
            // Hash password
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert user
            $sql = "INSERT INTO users (username, email, password_hash, first_name, last_name) VALUES (?, ?, ?, ?, ?)";
            $this->db->execute($sql, [$username, $email, $password_hash, $first_name, $last_name]);
            
            return ['success' => true, 'message' => 'User registered successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()];
        }
    }
    
    /**
     * Login user
     */
    public function login($username, $password) {
        try {
            // Get user by username or email
            $sql = "SELECT * FROM users WHERE (username = ? OR email = ?) AND is_active = 1";
            $user = $this->db->fetchOne($sql, [$username, $username]);
            
            if (!$user) {
                return ['success' => false, 'message' => 'Invalid credentials'];
            }
            
            // Verify password
            if (!password_verify($password, $user['password_hash'])) {
                return ['success' => false, 'message' => 'Invalid credentials'];
            }
            
            // Start session and store user data
            $this->startSession($user);
            
            return ['success' => true, 'message' => 'Login successful', 'user' => $user];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Login failed: ' . $e->getMessage()];
        }
    }
    
    /**
     * Logout user
     */
    public function logout() {
        session_start();
        session_unset();
        session_destroy();
        return ['success' => true, 'message' => 'Logged out successfully'];
    }
    
    /**
     * Check if user is logged in
     */
    public function isLoggedIn() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['user_id']) && isset($_SESSION['username']);
    }
    
    /**
     * Get current user data
     */
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        $sql = "SELECT id, username, email, first_name, last_name, created_at FROM users WHERE id = ? AND is_active = 1";
        return $this->db->fetchOne($sql, [$_SESSION['user_id']]);
    }
    
    /**
     * Require authentication (redirect if not logged in)
     */
    public function requireAuth($redirect_url = '../pages/login.php') {
        if (!$this->isLoggedIn()) {
            // Remove port 8080 if present in URL
            $redirect_url = str_replace(':8080', '', $redirect_url);
            header("Location: $redirect_url");
            exit();
        }
    }
    
    /**
     * Check if user exists
     */
    private function userExists($username, $email) {
        $sql = "SELECT COUNT(*) as count FROM users WHERE username = ? OR email = ?";
        $result = $this->db->fetchOne($sql, [$username, $email]);
        return $result['count'] > 0;
    }
    
    /**
     * Validate registration data
     */
    private function validateRegistrationData($username, $email, $password, $first_name, $last_name) {
        // Username validation
        if (strlen($username) < 3 || strlen($username) > 50) {
            return ['valid' => false, 'message' => 'Username must be between 3 and 50 characters'];
        }
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
            return ['valid' => false, 'message' => 'Username can only contain letters, numbers, and underscores'];
        }
        
        // Email validation
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['valid' => false, 'message' => 'Please enter a valid email address'];
        }
        
        // Password validation
        if (strlen($password) < 6) {
            return ['valid' => false, 'message' => 'Password must be at least 6 characters long'];
        }
        
        // Name validation
        if (strlen($first_name) < 1 || strlen($last_name) < 1) {
            return ['valid' => false, 'message' => 'First name and last name are required'];
        }
        if (strlen($first_name) > 50 || strlen($last_name) > 50) {
            return ['valid' => false, 'message' => 'Names must be 50 characters or less'];
        }
        
        return ['valid' => true, 'message' => ''];
    }
    
    /**
     * Start user session
     */
    private function startSession($user) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['first_name'] = $user['first_name'];
        $_SESSION['last_name'] = $user['last_name'];
        $_SESSION['login_time'] = time();
    }
    
    /**
     * Update user profile
     */
    public function updateProfile($user_id, $email, $first_name, $last_name) {
        try {
            // Check if email is already taken by another user
            $sql = "SELECT COUNT(*) as count FROM users WHERE email = ? AND id != ?";
            $result = $this->db->fetchOne($sql, [$email, $user_id]);
            
            if ($result['count'] > 0) {
                return ['success' => false, 'message' => 'Email already exists'];
            }
            
            // Validate input
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || 
                strlen($first_name) < 1 || strlen($last_name) < 1 ||
                strlen($first_name) > 50 || strlen($last_name) > 50) {
                return ['success' => false, 'message' => 'Invalid input data'];
            }
            
            // Update user
            $sql = "UPDATE users SET email = ?, first_name = ?, last_name = ? WHERE id = ?";
            $this->db->execute($sql, [$email, $first_name, $last_name, $user_id]);
            
            // Update session data
            $_SESSION['email'] = $email;
            $_SESSION['first_name'] = $first_name;
            $_SESSION['last_name'] = $last_name;
            
            return ['success' => true, 'message' => 'Profile updated successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Update failed: ' . $e->getMessage()];
        }
    }
    
    /**
     * Change password
     */
    public function changePassword($user_id, $current_password, $new_password) {
        try {
            // Get current user
            $sql = "SELECT password_hash FROM users WHERE id = ?";
            $user = $this->db->fetchOne($sql, [$user_id]);
            
            if (!$user) {
                return ['success' => false, 'message' => 'User not found'];
            }
            
            // Verify current password
            if (!password_verify($current_password, $user['password_hash'])) {
                return ['success' => false, 'message' => 'Current password is incorrect'];
            }
            
            // Validate new password
            if (strlen($new_password) < 6) {
                return ['success' => false, 'message' => 'New password must be at least 6 characters'];
            }
            
            // Hash new password
            $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
            
            // Update password
            $sql = "UPDATE users SET password_hash = ? WHERE id = ?";
            $this->db->execute($sql, [$new_password_hash, $user_id]);
            
            return ['success' => true, 'message' => 'Password changed successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Password change failed: ' . $e->getMessage()];
        }
    }
}

// Global auth instance
$auth = new Auth();
?>

