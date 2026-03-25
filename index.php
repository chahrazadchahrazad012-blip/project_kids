<?php
/**
 * Fun Classes - Home Page
 * Welcome page for the educational platform
 */

require_once 'includes/auth.php';
require_once 'includes/functions.php';

startSecureSession();
$user = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fun Classes - Learn Programming by Age</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <nav class="container">
            <a href="index.php" class="logo">🎓 Fun Classes</a>
            <ul class="nav-links">
                <?php if ($user): ?>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="courses.php">Courses</a></li>
                    <?php if (isAdmin()): ?>
                        <li><a href="admin/dashboard.php">Admin</a></li>
                    <?php endif; ?>
                    <li><a href="logout.php">Logout (<?php echo sanitizeInput($user['username']); ?>)</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main class="container">
        <div class="card fade-in" style="text-align: center; margin: 3rem 0;">
            <h1 style="font-size: 3rem; margin-bottom: 1rem; color: #667eea;">
                Welcome to Fun Classes! 🚀
            </h1>
            <p style="font-size: 1.2rem; color: #666; margin-bottom: 2rem;">
                Learn programming in a fun, interactive way tailored to your age group
            </p>
            
            <?php if (!$user): ?>
                <div style="margin: 2rem 0;">
                    <a href="register.php" class="btn" style="margin: 0 1rem;">Get Started</a>
                    <a href="login.php" class="btn btn-secondary" style="margin: 0 1rem;">Login</a>
                </div>
            <?php else: ?>
                <div style="margin: 2rem 0;">
                    <a href="dashboard.php" class="btn" style="margin: 0 1rem;">Go to Dashboard</a>
                    <a href="courses.php" class="btn btn-secondary" style="margin: 0 1rem;">Browse Courses</a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Age Groups Section -->
        <div class="courses-grid">
            <div class="card age-group-6-9">
                <h2 style="color: #ff6b6b; margin-bottom: 1rem;">👶 Ages 6-9</h2>
                <h3>Visual Programming</h3>
                <p><?php echo getAgeGroupDescription('6-9'); ?></p>
                <ul style="margin: 1rem 0; padding-left: 1.5rem;">
                    <li>Drag-and-drop programming blocks</li>
                    <li>Colorful characters and animations</li>
                    <li>Simple logic and problem-solving</li>
                    <li>Fun games and interactive stories</li>
                </ul>
                <?php if ($user && $user['age_group'] === '6-9'): ?>
                    <a href="courses.php" class="btn">Start Learning</a>
                <?php endif; ?>
            </div>

            <div class="card age-group-10-14">
                <h2 style="color: #4ecdc4; margin-bottom: 1rem;">🧒 Ages 10-14</h2>
                <h3>Text-Based Programming</h3>
                <p><?php echo getAgeGroupDescription('10-14'); ?></p>
                <ul style="margin: 1rem 0; padding-left: 1.5rem;">
                    <li>Advanced Scratch programming</li>
                    <li>Introduction to Python</li>
                    <li>Basic algorithms and data structures</li>
                    <li>Simple web development</li>
                </ul>
                <?php if ($user && $user['age_group'] === '10-14'): ?>
                    <a href="courses.php" class="btn">Start Learning</a>
                <?php endif; ?>
            </div>

            <div class="card age-group-15-plus">
                <h2 style="color: #667eea; margin-bottom: 1rem;">👨‍💻 Ages 15+</h2>
                <h3>Professional Development</h3>
                <p><?php echo getAgeGroupDescription('15+'); ?></p>
                <ul style="margin: 1rem 0; padding-left: 1.5rem;">
                    <li>Full-stack web development</li>
                    <li>Advanced Python programming</li>
                    <li>Database design and management</li>
                    <li>Real-world project development</li>
                </ul>
                <?php if ($user && $user['age_group'] === '15+'): ?>
                    <a href="courses.php" class="btn">Start Learning</a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Features Section -->
        <div class="card fade-in" style="margin: 3rem 0;">
            <h2 style="text-align: center; margin-bottom: 2rem; color: #333;">Why Choose Fun Classes?</h2>
            <div class="dashboard-grid">
                <div class="stat-card">
                    <span class="stat-number">🎯</span>
                    <div class="stat-label">Age-Appropriate Content</div>
                    <p style="margin-top: 1rem; color: #666;">
                        Carefully designed curriculum that matches cognitive development stages
                    </p>
                </div>
                
                <div class="stat-card">
                    <span class="stat-number">🏆</span>
                    <div class="stat-label">Progress Tracking</div>
                    <p style="margin-top: 1rem; color: #666;">
                        Monitor your learning journey with detailed progress reports
                    </p>
                </div>
                
                <div class="stat-card">
                    <span class="stat-number">🔒</span>
                    <div class="stat-label">Safe & Secure</div>
                    <p style="margin-top: 1rem; color: #666;">
                        Enterprise-grade security to protect student data and privacy
                    </p>
                </div>
                
                <div class="stat-card">
                    <span class="stat-number">👨‍🏫</span>
                    <div class="stat-label">Expert Teachers</div>
                    <p style="margin-top: 1rem; color: #666;">
                        Learn from experienced educators and industry professionals
                    </p>
                </div>
            </div>
        </div>

        <?php if (!$user): ?>
        <!-- Call to Action -->
        <div class="card fade-in" style="text-align: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <h2 style="margin-bottom: 1rem;">Ready to Start Your Programming Journey?</h2>
            <p style="margin-bottom: 2rem; opacity: 0.9;">
                Join thousands of students already learning with Fun Classes
            </p>
            <a href="register.php" class="btn" style="background: white; color: #667eea;">
                Create Free Account
            </a>
        </div>
        <?php endif; ?>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 Fun Classes. All rights reserved. | 
               <a href="#" style="color: #667eea;">Privacy Policy</a> | 
               <a href="#" style="color: #667eea;">Terms of Service</a>
            </p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
    <?php if ($user): ?>
    <script>
        document.body.setAttribute('data-age-group', '<?php echo $user['age_group']; ?>');
    </script>
    <?php endif; ?>
</body>
</html>