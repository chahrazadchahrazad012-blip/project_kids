<?php
/**
 * Fun Classes - User Login
 * Secure user authentication
 */

require_once 'includes/auth.php';
require_once 'includes/functions.php';

startSecureSession();

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$success = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $username = sanitizeInput($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if (empty($username) || empty($password)) {
            $error = 'Please enter both username and password.';
        } else {
            $result = loginUser($username, $password);
            
            if ($result['success']) {
                // Redirect to dashboard or intended page
                $redirect = $_GET['redirect'] ?? 'dashboard.php';
                header('Location: ' . $redirect);
                exit();
            } else {
                $error = $result['message'];
            }
        }
    }
}

$csrf_token = generateCSRFToken();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Fun Classes</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <nav class="container">
            <a href="index.php" class="logo">🎓 Fun Classes</a>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="register.php">Register</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <div class="form-container">
            <div class="card fade-in">
                <h1 style="text-align: center; margin-bottom: 2rem; color: #667eea;">
                    Welcome Back! 👋
                </h1>
                
                <p style="text-align: center; color: #666; margin-bottom: 2rem;">
                    Sign in to continue your programming journey
                </p>

                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>

                <?php if (isset($_GET['registered'])): ?>
                    <div class="alert alert-success">
                        Registration successful! Please login with your credentials.
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['logout'])): ?>
                    <div class="alert alert-info">
                        You have been logged out successfully.
                    </div>
                <?php endif; ?>

                <form method="POST" action="login.php<?php echo isset($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : ''; ?>" novalidate>
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    
                    <div class="form-group">
                        <label for="username">Username or Email *</label>
                        <input 
                            type="text" 
                            id="username" 
                            name="username" 
                            required 
                            value="<?php echo isset($_POST['username']) ? sanitizeInput($_POST['username']) : ''; ?>"
                            placeholder="Enter your username or email"
                            autofocus
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">Password *</label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            required 
                            placeholder="Enter your password"
                        >
                    </div>

                    <div style="margin: 2rem 0;">
                        <button type="submit" class="btn" style="width: 100%;">
                            Sign In
                        </button>
                    </div>
                </form>

                <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #e1e5e9;">
                    <p>Don't have an account? <a href="register.php" style="color: #667eea;">Register here</a></p>
                    <p style="margin-top: 1rem;"><a href="#" style="color: #888; font-size: 0.9rem;">Forgot your password?</a></p>
                </div>
            </div>

            <!-- Demo Accounts -->
            <div class="card fade-in" style="margin-top: 2rem; background: #f8f9fa;">
                <h3 style="color: #333; margin-bottom: 1rem;">Demo Accounts</h3>
                <p style="color: #666; margin-bottom: 1rem;">Try the platform with these demo accounts:</p>
                
                <div style="display: grid; gap: 1rem;">
                    <div style="padding: 1rem; background: white; border-radius: 8px; border-left: 4px solid #667eea;">
                        <strong>Admin Account</strong><br>
                        <small>Username: admin | Password: admin123</small>
                    </div>
                </div>
                
                <p style="margin-top: 1rem; font-size: 0.9rem; color: #888;">
                    <em>Note: These are demo accounts for testing purposes only.</em>
                </p>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 Fun Classes. All rights reserved.</p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
    <script>
        // Auto-fill demo account on click
        document.addEventListener('click', function(e) {
            if (e.target.closest('.demo-account')) {
                const demoAccount = e.target.closest('.demo-account');
                const username = demoAccount.getAttribute('data-username');
                const password = demoAccount.getAttribute('data-password');
                
                document.getElementById('username').value = username;
                document.getElementById('password').value = password;
                
                FunClasses.showNotification('Demo account credentials filled!', 'info');
            }
        });

        // Enhanced form validation for login
        document.querySelector('form').addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value;
            
            if (!username || !password) {
                e.preventDefault();
                FunClasses.showNotification('Please fill in all fields', 'error');
                return false;
            }
            
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.textContent = 'Signing in...';
            submitBtn.disabled = true;
        });
    </script>
</body>
</html>