<?php
// Main entry point - redirect to appropriate page
require_once 'includes/session.php';
require_once 'includes/auth.php';

// Check if user is logged in
if ($auth->isLoggedIn()) {
    // Redirect to dashboard
    redirect('pages/dashboard.php');
} else {
    // Redirect to login
    redirect('pages/login.php');
}
exit;
?>