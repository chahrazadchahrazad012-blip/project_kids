<?php
/**
 * Fun Classes - Admin Dashboard
 * Administrative interface for managing the platform
 */

require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require admin access
requireAdmin();

$user = getCurrentUser();
$allUsers = getAllUsers();
$allCourses = [];

// Get all courses
$conn = getDBConnection();
if ($conn) {
    try {
        $stmt = $conn->prepare("SELECT c.*, u.username as creator_name FROM courses c LEFT JOIN users u ON c.created_by = u.id ORDER BY c.created_at DESC");
        $stmt->execute();
        $allCourses = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching courses: " . $e->getMessage());
    }
}

// Get statistics
$totalUsers = count($allUsers);
$totalCourses = count($allCourses);
$activeUsers = count(array_filter($allUsers, function($u) { return $u['is_active']; }));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Fun Classes</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <nav class="container">
            <a href="../index.php" class="logo">🎓 Fun Classes</a>
            <ul class="nav-links">
                <li><a href="../dashboard.php">Dashboard</a></li>
                <li><a href="../courses.php">Courses</a></li>
                <li><a href="dashboard.php">Admin</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <!-- Admin Header -->
        <div class="card fade-in">
            <h1 style="color: #667eea; margin-bottom: 1rem;">
                🛠️ Admin Dashboard
            </h1>
            <p style="color: #666;">
                Manage users, courses, and platform settings
            </p>
        </div>

        <!-- Statistics -->
        <div class="dashboard-grid">
            <div class="stat-card">
                <span class="stat-number"><?php echo $totalUsers; ?></span>
                <div class="stat-label">Total Users</div>
            </div>
            
            <div class="stat-card">
                <span class="stat-number"><?php echo $activeUsers; ?></span>
                <div class="stat-label">Active Users</div>
            </div>
            
            <div class="stat-card">
                <span class="stat-number"><?php echo $totalCourses; ?></span>
                <div class="stat-label">Total Courses</div>
            </div>
            
            <div class="stat-card">
                <span class="stat-number">
                    <?php 
                    $ageGroups = array_count_values(array_column($allUsers, 'age_group'));
                    echo count($ageGroups);
                    ?>
                </span>
                <div class="stat-label">Age Groups</div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card fade-in">
            <h2 style="color: #333; margin-bottom: 1.5rem;">Quick Actions</h2>
            <div style="display: flex; flex-wrap: wrap; gap: 1rem;">
                <a href="add_course.php" class="btn">➕ Add Course</a>
                <a href="manage_users.php" class="btn btn-secondary">👥 Manage Users</a>
                <a href="#" class="btn btn-success">📊 View Reports</a>
                <a href="#" class="btn btn-danger">⚙️ Settings</a>
            </div>
        </div>

        <!-- Recent Users -->
        <div class="card fade-in">
            <h2 style="color: #333; margin-bottom: 1.5rem;">Recent Users</h2>
            
            <?php if (empty($allUsers)): ?>
                <p style="color: #666; text-align: center; padding: 2rem;">No users registered yet.</p>
            <?php else: ?>
                <div class="table-container" style="overflow-x: auto;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Age Group</th>
                                <th>Registered</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($allUsers, 0, 10) as $userRow): ?>
                            <tr>
                                <td><?php echo sanitizeInput($userRow['username']); ?></td>
                                <td><?php echo sanitizeInput($userRow['email']); ?></td>
                                <td>
                                    <span style="padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem; 
                                        background: <?php echo $userRow['role'] === 'admin' ? '#ff6b6b' : ($userRow['role'] === 'teacher' ? '#4ecdc4' : '#95a5a6'); ?>; 
                                        color: white;">
                                        <?php echo ucfirst($userRow['role']); ?>
                                    </span>
                                </td>
                                <td><?php echo $userRow['age_group']; ?></td>
                                <td><?php echo formatDate($userRow['created_at']); ?></td>
                                <td>
                                    <span style="color: <?php echo $userRow['is_active'] ? '#27ae60' : '#e74c3c'; ?>;">
                                        <?php echo $userRow['is_active'] ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="manage_users.php?user=<?php echo $userRow['id']; ?>" style="color: #667eea; text-decoration: none;">Edit</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div style="text-align: center; margin-top: 1rem;">
                    <a href="manage_users.php" class="btn btn-secondary">View All Users</a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Course Management -->
        <div class="card fade-in">
            <h2 style="color: #333; margin-bottom: 1.5rem;">Course Management</h2>
            
            <?php if (empty($allCourses)): ?>
                <div style="text-align: center; padding: 2rem;">
                    <div style="font-size: 4rem; margin-bottom: 1rem;">📚</div>
                    <h3>No courses created yet</h3>
                    <p style="color: #666; margin-bottom: 2rem;">Start by creating your first course</p>
                    <a href="add_course.php" class="btn">Create First Course</a>
                </div>
            <?php else: ?>
                <div class="courses-grid">
                    <?php foreach (array_slice($allCourses, 0, 6) as $course): ?>
                    <div class="course-card <?php echo 'age-group-' . str_replace('+', 'plus', $course['age_group']); ?>">
                        <div class="course-title"><?php echo sanitizeInput($course['title']); ?></div>
                        <div class="course-description"><?php echo sanitizeInput($course['description']); ?></div>
                        
                        <div class="course-meta">
                            <span><?php echo ucfirst($course['content_type']); ?></span>
                            <span>Age <?php echo $course['age_group']; ?></span>
                        </div>
                        
                        <div style="margin-top: 1rem; font-size: 0.9rem; color: #666;">
                            Created by: <?php echo sanitizeInput($course['creator_name'] ?? 'Unknown'); ?>
                        </div>
                        
                        <div style="margin-top: 1rem; display: flex; gap: 0.5rem;">
                            <a href="../courses.php?course=<?php echo $course['id']; ?>" class="btn" style="flex: 1; font-size: 0.9rem;">View</a>
                            <a href="#" class="btn btn-secondary" style="flex: 1; font-size: 0.9rem;">Edit</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div style="text-align: center; margin-top: 2rem;">
                    <a href="add_course.php" class="btn">Add New Course</a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Age Group Distribution -->
        <div class="card fade-in">
            <h2 style="color: #333; margin-bottom: 1.5rem;">User Distribution by Age Group</h2>
            
            <?php 
            $ageGroupCounts = array_count_values(array_column($allUsers, 'age_group'));
            $ageGroupLabels = ['6-9' => 'Ages 6-9', '10-14' => 'Ages 10-14', '15+' => 'Ages 15+'];
            ?>
            
            <div class="dashboard-grid">
                <?php foreach ($ageGroupLabels as $group => $label): ?>
                <div class="stat-card age-group-<?php echo str_replace('+', 'plus', $group); ?>">
                    <span class="stat-number"><?php echo $ageGroupCounts[$group] ?? 0; ?></span>
                    <div class="stat-label"><?php echo $label; ?></div>
                    <div style="margin-top: 0.5rem; font-size: 0.9rem; color: #666;">
                        <?php 
                        $percentage = $totalUsers > 0 ? round((($ageGroupCounts[$group] ?? 0) / $totalUsers) * 100) : 0;
                        echo $percentage . '% of users';
                        ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 Fun Classes. All rights reserved.</p>
        </div>
    </footer>

    <script src="../assets/js/main.js"></script>
    <script>
        // Admin dashboard specific functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Add confirmation for destructive actions
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('btn-danger') && e.target.textContent.includes('Delete')) {
                    if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                        e.preventDefault();
                    }
                }
            });
            
            // Auto-refresh statistics every 30 seconds
            setInterval(function() {
                // In a real application, you would fetch updated statistics via AJAX
                console.log('Statistics would be refreshed here');
            }, 30000);
        });
    </script>
</body>
</html>