<?php
require_once '../includes/session.php';
require_once '../includes/auth.php';

// Logout user
$result = $auth->logout();

// Set flash message and redirect
setFlashMessage('success', 'You have been logged out successfully.');
redirect('login.php');
?>

