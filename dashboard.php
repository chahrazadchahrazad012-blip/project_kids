<?php
/**
 * Fun Classes - User Dashboard
 * Personalized learning dashboard
 */

require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Require user to be logged in
requireLogin();

$user = getCurrentUser();
$courses = getCoursesByAgeGroup($user['age_group']);
$userProgress = [];

// Get progress for each course
foreach ($courses as $course) {
    $progress = getUserProgress($user['id'], $course['id']);
    $userProgress[$course['id']] = $progress;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Fun Classes</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body data-age-group="<?php echo $user['age_group']; ?>">
    <header>
        <nav class="container">
            <a href="index.php" class="logo">🎓 Fun Classes</a>
            <ul class="nav-links">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="courses.php">Courses</a></li>
                <?php if (isAdmin()): ?>
                    <li><a href="admin/dashboard.php">Admin</a></li>
                <?php endif; ?>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <!-- Welcome Section -->
        <div class="card fade-in">
            <h1 style="color: #667eea; margin-bottom: 1rem;">
                Welcome back, <?php echo sanitizeInput($user['username']); ?>! 
                <?php 
                $greetings = ['👋', '🎉', '🚀', '⭐', '🎯'];
                echo $greetings[array_rand($greetings)];
                ?>
            </h1>
            <p style="color: #666; font-size: 1.1rem;">
                Ready to continue your programming journey? 
                <?php echo getAgeGroupDescription($user['age_group']); ?>
            </p>
        </div>

        <!-- Quick Stats -->
        <div class="dashboard-grid">
            <div class="stat-card">
                <span class="stat-number"><?php echo count($courses); ?></span>
                <div class="stat-label">Available Courses</div>
            </div>
            
            <div class="stat-card">
                <span class="stat-number">
                    <?php 
                    $completedCourses = 0;
                    foreach ($userProgress as $courseProgress) {
                        if (!empty($courseProgress)) {
                            $completedExercises = array_filter($courseProgress, function($p) {
                                return $p['status'] === 'completed';
                            });
                            if (count($completedExercises) > 0) {
                                $completedCourses++;
                            }
                        }
                    }
                    echo $completedCourses;
                    ?>
                </span>
                <div class="stat-label">Courses Started</div>
            </div>
            
            <div class="stat-card">
                <span class="stat-number">
                    <?php 
                    $totalScore = 0;
                    foreach ($userProgress as $courseProgress) {
                        foreach ($courseProgress as $progress) {
                            $totalScore += $progress['score'];
                        }
                    }
                    echo $totalScore;
                    ?>
                </span>
                <div class="stat-label">Total Points</div>
            </div>
            
            <div class="stat-card">
                <span class="stat-number"><?php echo ucfirst(str_replace('-', ' to ', $user['age_group'])); ?></span>
                <div class="stat-label">Age Group</div>
            </div>
        </div>

        <!-- Recent Activity / Continue Learning -->
        <?php if (!empty($courses)): ?>
        <div class="card fade-in">
            <h2 style="color: #333; margin-bottom: 1.5rem;">Continue Learning</h2>
            
            <div class="courses-grid">
                <?php foreach (array_slice($courses, 0, 3) as $course): ?>
                <div class="course-card <?php echo 'age-group-' . str_replace('+', 'plus', $course['age_group']); ?>">
                    <div class="course-title"><?php echo sanitizeInput($course['title']); ?></div>
                    <div class="course-description"><?php echo sanitizeInput($course['description']); ?></div>
                    
                    <?php 
                    $courseProgressData = $userProgress[$course['id']] ?? [];
                    $totalExercises = 10; // Simplified - in real app, count actual exercises
                    $completedExercises = count(array_filter($courseProgressData, function($p) {
                        return $p['status'] === 'completed';
                    }));
                    $progressPercent = $totalExercises > 0 ? ($completedExercises / $totalExercises) * 100 : 0;
                    ?>
                    
                    <div class="progress-bar">
                        <div class="progress-fill" data-progress="<?php echo $progressPercent; ?>" style="width: <?php echo $progressPercent; ?>%;"></div>
                    </div>
                    
                    <div class="course-meta">
                        <span><?php echo $completedExercises; ?>/<?php echo $totalExercises; ?> exercises</span>
                        <span><?php echo ucfirst($course['content_type']); ?></span>
                    </div>
                    
                    <div style="margin-top: 1rem;">
                        <a href="courses.php?course=<?php echo $course['id']; ?>" class="btn">
                            <?php echo $progressPercent > 0 ? 'Continue' : 'Start Course'; ?>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div style="text-align: center; margin-top: 2rem;">
                <a href="courses.php" class="btn btn-secondary">View All Courses</a>
            </div>
        </div>
        <?php endif; ?>

        <!-- Age-Specific Features -->
        <?php if ($user['age_group'] === '6-9'): ?>
        <div class="card fade-in age-group-6-9">
            <h2 style="color: #ff6b6b;">🎨 Creative Corner</h2>
            <p>Check out these fun activities perfect for young programmers:</p>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin: 1rem 0;">
                <div style="padding: 1rem; background: white; border-radius: 8px; text-align: center;">
                    <div style="font-size: 2rem;">🎮</div>
                    <h4>Make a Game</h4>
                    <p style="font-size: 0.9rem;">Create your first interactive game</p>
                </div>
                <div style="padding: 1rem; background: white; border-radius: 8px; text-align: center;">
                    <div style="font-size: 2rem;">📚</div>
                    <h4>Tell a Story</h4>
                    <p style="font-size: 0.9rem;">Animate characters and create stories</p>
                </div>
                <div style="padding: 1rem; background: white; border-radius: 8px; text-align: center;">
                    <div style="font-size: 2rem;">🎵</div>
                    <h4>Make Music</h4>
                    <p style="font-size: 0.9rem;">Program sounds and melodies</p>
                </div>
            </div>
        </div>
        <?php elseif ($user['age_group'] === '10-14'): ?>
        <div class="card fade-in age-group-10-14">
            <h2 style="color: #4ecdc4;">🔧 Project Ideas</h2>
            <p>Ready for some coding challenges? Try these projects:</p>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin: 1rem 0;">
                <div style="padding: 1rem; background: white; border-radius: 8px; text-align: center;">
                    <div style="font-size: 2rem;">🤖</div>
                    <h4>Chatbot</h4>
                    <p style="font-size: 0.9rem;">Build a simple AI assistant</p>
                </div>
                <div style="padding: 1rem; background: white; border-radius: 8px; text-align: center;">
                    <div style="font-size: 2rem;">📊</div>
                    <h4>Data Analyzer</h4>
                    <p style="font-size: 0.9rem;">Analyze and visualize data</p>
                </div>
                <div style="padding: 1rem; background: white; border-radius: 8px; text-align: center;">
                    <div style="font-size: 2rem;">🌐</div>
                    <h4>Web App</h4>
                    <p style="font-size: 0.9rem;">Create your first web application</p>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="card fade-in age-group-15-plus">
            <h2 style="color: #667eea;">💼 Professional Skills</h2>
            <p>Master industry-standard tools and practices:</p>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin: 1rem 0;">
                <div style="padding: 1rem; background: white; border-radius: 8px; text-align: center;">
                    <div style="font-size: 2rem;">🗄️</div>
                    <h4>Database Design</h4>
                    <p style="font-size: 0.9rem;">Learn SQL and database management</p>
                </div>
                <div style="padding: 1rem; background: white; border-radius: 8px; text-align: center;">
                    <div style="font-size: 2rem;">🔐</div>
                    <h4>Security</h4>
                    <p style="font-size: 0.9rem;">Implement secure coding practices</p>
                </div>
                <div style="padding: 1rem; background: white; border-radius: 8px; text-align: center;">
                    <div style="font-size: 2rem;">☁️</div>
                    <h4>Cloud Deploy</h4>
                    <p style="font-size: 0.9rem;">Deploy applications to the cloud</p>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Quick Actions -->
        <div class="card fade-in">
            <h2 style="color: #333; margin-bottom: 1.5rem;">Quick Actions</h2>
            <div style="display: flex; flex-wrap: wrap; gap: 1rem;">
                <a href="courses.php" class="btn">Browse Courses</a>
                <a href="#" class="btn btn-secondary">View Progress</a>
                <a href="#" class="btn btn-success">Practice Exercises</a>
                <?php if (isTeacher()): ?>
                    <a href="admin/add_course.php" class="btn btn-danger">Create Course</a>
                <?php endif; ?>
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
        // Dashboard-specific functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Animate progress bars
            const progressBars = document.querySelectorAll('.progress-fill');
            progressBars.forEach(bar => {
                const progress = bar.getAttribute('data-progress');
                bar.style.width = '0%';
                setTimeout(() => {
                    bar.style.width = progress + '%';
                }, 500);
            });
            
            // Add motivational messages based on progress
            const totalPoints = <?php echo $totalScore; ?>;
            if (totalPoints > 100) {
                FunClasses.showNotification('🎉 Great job! You\'ve earned ' + totalPoints + ' points!', 'success');
            } else if (totalPoints > 0) {
                FunClasses.showNotification('Keep going! You\'re making great progress!', 'info');
            }
        });
    </script>
</body>
</html>