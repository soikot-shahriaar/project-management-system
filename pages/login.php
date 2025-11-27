<?php
$page_title = 'Login';
require_once '../includes/session.php';
require_once '../includes/auth.php';

// Redirect if already logged in
if ($auth->isLoggedIn()) {
    redirect('dashboard.php');
}

$error_message = '';

if (isPost()) {
    $username = getPostData('username');
    $password = getPostData('password');
    
    if ($username && $password) {
        $result = $auth->login($username, $password);
        
        if ($result['success']) {
            setFlashMessage('success', 'Welcome back!');
            redirect('dashboard.php');
        } else {
            $error_message = $result['message'];
        }
    } else {
        $error_message = 'Please enter both username and password.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Project Management System</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="auth-container">
        <!-- Background Pattern -->
        <div class="position-absolute w-100 h-100 auth-background-pattern"></div>
        
        <div class="auth-card fade-in-up">
            <div class="auth-header">
                <div class="text-center mb-4">
                    <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="bi bi-kanban-fill text-white" style="font-size: 2.5rem;"></i>
                    </div>
                    <h2 class="fw-bold">Welcome Back</h2>
                    <p class="text-muted mb-0">Sign in to your account to continue</p>
                </div>
            </div>
            
            <div class="auth-body">
                <?php if ($error_message): ?>
                <div class="alert alert-danger d-flex align-items-center" role="alert" style="border-radius: var(--border-radius-lg);">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <span><?php echo htmlspecialchars($error_message); ?></span>
                </div>
                <?php endif; ?>
                
                <form method="POST" class="needs-validation" novalidate>
                    <div class="mb-4">
                        <label for="username" class="form-label fw-semibold">
                            <i class="bi bi-person me-2"></i>Username or Email
                        </label>
                        <input type="text" class="form-control form-control-lg" id="username" name="username" 
                               value="<?php echo htmlspecialchars(getPostData('username')); ?>" 
                               placeholder="Enter your username or email"
                               required>
                        <div class="invalid-feedback">
                            Please enter your username or email.
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">
                            <i class="bi bi-lock me-2"></i>Password
                        </label>
                        <div class="position-relative">
                            <input type="password" class="form-control form-control-lg" id="password" name="password" 
                                   placeholder="Enter your password" required>
                            <button type="button" class="btn btn-link position-absolute end-0 top-50 translate-middle-y pe-3" 
                                    onclick="togglePassword()" style="z-index: 10;">
                                <i class="bi bi-eye" id="passwordToggle"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback">
                            Please enter your password.
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember">
                                Remember me
                            </label>
                        </div>
                        <a href="#" class="text-decoration-none text-primary fw-semibold">Forgot password?</a>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg w-100 mb-4">
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Sign In
                    </button>
                </form>
                
                <div class="text-center">
                    <p class="mb-0 text-muted">
                        Don't have an account? 
                        <a href="register.php" class="text-decoration-none fw-semibold">Sign up here</a>
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Floating Elements -->
        <div class="position-absolute top-0 start-0 w-100 h-100 auth-floating-elements">
            <div class="auth-floating-circle auth-floating-1"></div>
            <div class="auth-floating-circle auth-floating-2"></div>
            <div class="auth-floating-circle auth-floating-3"></div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Form validation
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                var forms = document.getElementsByClassName('needs-validation');
                var validation = Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();
        
        // Password toggle
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const passwordToggle = document.getElementById('passwordToggle');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordToggle.classList.remove('bi-eye');
                passwordToggle.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                passwordToggle.classList.remove('bi-eye-slash');
                passwordToggle.classList.add('bi-eye');
            }
        }
        
        // Add focus effects
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('.form-control');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('focused');
                });
                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove('focused');
                });
            });
        });
    </script>
</body>
</html>

