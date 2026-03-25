<?php
/**
 * Fun Classes - User Registration
 * Secure user registration with validation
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

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $username = sanitizeInput($_POST['username'] ?? '');
        $email = sanitizeInput($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $age_group = sanitizeInput($_POST['age_group'] ?? '');
        
        $result = registerUser($username, $email, $password, $age_group);
        
        if ($result['success']) {
            $success = $result['message'] . ' You can now <a href="login.php">login</a>.';
        } else {
            $error = $result['message'];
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
    <title>Register - Fun Classes</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <nav class="container">
            <a href="index.php" class="logo">🎓 Fun Classes</a>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="login.php">Login</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <div class="form-container">
            <div class="card fade-in">
                <h1 style="text-align: center; margin-bottom: 2rem; color: #667eea;">
                    Join Fun Classes! 🚀
                </h1>
                
                <p style="text-align: center; color: #666; margin-bottom: 2rem;">
                    Create your account and start learning programming today
                </p>

                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <form method="POST" action="register.php" novalidate>
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    
                    <div class="form-group">
                        <label for="username">Username *</label>
                        <input 
                            type="text" 
                            id="username" 
                            name="username" 
                            required 
                            value="<?php echo isset($_POST['username']) ? sanitizeInput($_POST['username']) : ''; ?>"
                            placeholder="Choose a unique username"
                        >
                        <small style="color: #666;">3-20 characters, letters, numbers, and underscore only</small>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            required 
                            value="<?php echo isset($_POST['email']) ? sanitizeInput($_POST['email']) : ''; ?>"
                            placeholder="your.email@example.com"
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">Password *</label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            required 
                            placeholder="At least 6 characters"
                        >
                        <small style="color: #666;">Minimum 6 characters for security</small>
                    </div>

                    <div class="form-group">
                        <label for="age_group">Age Group *</label>
                        <select id="age_group" name="age_group" required>
                            <option value="">Select your age group</option>
                            <option value="6-9" <?php echo (isset($_POST['age_group']) && $_POST['age_group'] === '6-9') ? 'selected' : ''; ?>>
                                6-9 years (Visual Programming)
                            </option>
                            <option value="10-14" <?php echo (isset($_POST['age_group']) && $_POST['age_group'] === '10-14') ? 'selected' : ''; ?>>
                                10-14 years (Scratch + Python Basics)
                            </option>
                            <option value="15+" <?php echo (isset($_POST['age_group']) && $_POST['age_group'] === '15+') ? 'selected' : ''; ?>>
                                15+ years (Full Web Development)
                            </option>
                        </select>
                    </div>

                    <div style="margin: 2rem 0;">
                        <button type="submit" class="btn" style="width: 100%;">
                            Create Account
                        </button>
                    </div>
                </form>

                <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #e1e5e9;">
                    <p>Already have an account? <a href="login.php" style="color: #667eea;">Login here</a></p>
                </div>
            </div>

            <!-- Age Group Information -->
            <div class="card fade-in" style="margin-top: 2rem;">
                <h3 style="color: #333; margin-bottom: 1rem;">What You'll Learn by Age Group</h3>
                
                <div style="margin: 1rem 0; padding: 1rem; background: #ffecd2; border-radius: 8px; border-left: 4px solid #ff9a9e;">
                    <h4 style="color: #ff6b6b;">👶 Ages 6-9: Visual Programming</h4>
                    <p>Start with colorful drag-and-drop blocks, create animations, and learn basic programming logic through games.</p>
                </div>

                <div style="margin: 1rem 0; padding: 1rem; background: #a8edea; border-radius: 8px; border-left: 4px solid #4facfe;">
                    <h4 style="color: #4ecdc4;">🧒 Ages 10-14: Text Programming</h4>
                    <p>Advance to real code with Python, create more complex projects, and understand programming fundamentals.</p>
                </div>

                <div style="margin: 1rem 0; padding: 1rem; background: #d299c2; border-radius: 8px; border-left: 4px solid #667eea;">
                    <h4 style="color: #667eea;">👨‍💻 Ages 15+: Professional Development</h4>
                    <p>Master full-stack development with HTML, CSS, JavaScript, Python, and PHP for real-world applications.</p>
                </div>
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
        // Age group selection enhancement
        document.getElementById('age_group').addEventListener('change', function() {
            const ageGroup = this.value;
            const descriptions = {
                '6-9': 'Perfect for young learners! You\'ll use colorful blocks to create fun animations and games.',
                '10-14': 'Great choice! You\'ll learn real programming with Python and create awesome projects.',
                '15+': 'Excellent! You\'ll master professional web development skills used by real developers.'
            };
            
            // Remove existing description
            const existingDesc = document.querySelector('.age-description');
            if (existingDesc) {
                existingDesc.remove();
            }
            
            if (descriptions[ageGroup]) {
                const desc = document.createElement('div');
                desc.className = 'age-description';
                desc.style.cssText = 'margin-top: 0.5rem; padding: 0.75rem; background: #e8f4fd; border-radius: 6px; color: #0066cc; font-size: 0.9rem;';
                desc.textContent = descriptions[ageGroup];
                this.parentNode.appendChild(desc);
            }
        });
    </script>
</body>
</html>