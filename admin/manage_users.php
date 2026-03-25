<?php
/**
 * Fun Classes - Manage Users
 * Admin interface for user management
 */

require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require admin access
requireAdmin();

$user = getCurrentUser();
$allUsers = getAllUsers();
$error = '';
$success = '';

// Handle user actions (activate/deactivate, role changes)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $targetUserId = (int)($_POST['user_id'] ?? 0);
        $action = sanitizeInput($_POST['action']);
        
        $conn = getDBConnection();
        if ($conn && $targetUserId > 0) {
            try {
                switch ($action) {
                    case 'toggle_status':
                        $stmt = $conn->prepare("UPDATE users SET is_active = NOT is_active WHERE id = ?");
                        $stmt->execute([$targetUserId]);
                        $success = 'User status updated successfully.';
                        break;
                        
                    case 'change_role':
                        $newRole = sanitizeInput($_POST['new_role'] ?? '');
                        if (in_array($newRole, ['student', 'teacher', 'admin'])) {
                            $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
                            $stmt->execute([$newRole, $targetUserId]);
                            $success = 'User role updated successfully.';
                        } else {
                            $error = 'Invalid role specified.';
                        }
                        break;
                        
                    default:
                        $error = 'Invalid action specified.';
                }
                
                // Refresh user list
                $allUsers = getAllUsers();
                
            } catch (PDOException $e) {
                error_log("User management error: " . $e->getMessage());
                $error = 'Failed to update user. Please try again.';
            }
        } else {
            $error = 'Invalid user specified.';
        }
    }
}

$csrf_token = generateCSRFToken();

// Pagination
$usersPerPage = 20;
$totalUsers = count($allUsers);
$totalPages = ceil($totalUsers / $usersPerPage);
$currentPage = max(1, min($totalPages, (int)($_GET['page'] ?? 1)));
$offset = ($currentPage - 1) * $usersPerPage;
$paginatedUsers = array_slice($allUsers, $offset, $usersPerPage);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Fun Classes Admin</title>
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
        <div class="card fade-in">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h1 style="color: #667eea; margin: 0;">
                    👥 Manage Users
                </h1>
                <a href="dashboard.php" class="btn btn-secondary">← Back to Admin</a>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <!-- User Statistics -->
            <div class="dashboard-grid" style="margin-bottom: 2rem;">
                <div class="stat-card">
                    <span class="stat-number"><?php echo $totalUsers; ?></span>
                    <div class="stat-label">Total Users</div>
                </div>
                
                <div class="stat-card">
                    <span class="stat-number">
                        <?php echo count(array_filter($allUsers, function($u) { return $u['is_active']; })); ?>
                    </span>
                    <div class="stat-label">Active Users</div>
                </div>
                
                <div class="stat-card">
                    <span class="stat-number">
                        <?php echo count(array_filter($allUsers, function($u) { return $u['role'] === 'admin'; })); ?>
                    </span>
                    <div class="stat-label">Administrators</div>
                </div>
                
                <div class="stat-card">
                    <span class="stat-number">
                        <?php echo count(array_filter($allUsers, function($u) { return $u['role'] === 'teacher'; })); ?>
                    </span>
                    <div class="stat-label">Teachers</div>
                </div>
            </div>
        </div>

        <!-- User List -->
        <div class="card fade-in">
            <h2 style="color: #333; margin-bottom: 1.5rem;">
                All Users 
                <span style="font-size: 0.7em; color: #888;">(Page <?php echo $currentPage; ?> of <?php echo $totalPages; ?>)</span>
            </h2>
            
            <?php if (empty($allUsers)): ?>
                <div style="text-align: center; padding: 2rem;">
                    <div style="font-size: 4rem; margin-bottom: 1rem;">👥</div>
                    <h3>No users found</h3>
                    <p style="color: #666;">Users will appear here as they register</p>
                </div>
            <?php else: ?>
                <div class="table-container" style="overflow-x: auto;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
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
                            <?php foreach ($paginatedUsers as $userRow): ?>
                            <tr>
                                <td><?php echo $userRow['id']; ?></td>
                                <td>
                                    <strong><?php echo sanitizeInput($userRow['username']); ?></strong>
                                    <?php if ($userRow['id'] == $user['id']): ?>
                                        <span style="color: #667eea; font-size: 0.8rem;">(You)</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo sanitizeInput($userRow['email']); ?></td>
                                <td>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Change user role?');">
                                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                        <input type="hidden" name="action" value="change_role">
                                        <input type="hidden" name="user_id" value="<?php echo $userRow['id']; ?>">
                                        <select name="new_role" onchange="this.form.submit()" 
                                                <?php echo $userRow['id'] == $user['id'] ? 'disabled' : ''; ?>
                                                style="padding: 0.25rem; border-radius: 4px; border: 1px solid #ddd;">
                                            <option value="student" <?php echo $userRow['role'] === 'student' ? 'selected' : ''; ?>>Student</option>
                                            <option value="teacher" <?php echo $userRow['role'] === 'teacher' ? 'selected' : ''; ?>>Teacher</option>
                                            <option value="admin" <?php echo $userRow['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                        </select>
                                    </form>
                                </td>
                                <td>
                                    <span style="padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem; 
                                        background: <?php 
                                            echo $userRow['age_group'] === '6-9' ? '#ffecd2' : 
                                                ($userRow['age_group'] === '10-14' ? '#a8edea' : '#d299c2'); 
                                        ?>;">
                                        <?php echo $userRow['age_group']; ?>
                                    </span>
                                </td>
                                <td><?php echo formatDate($userRow['created_at']); ?></td>
                                <td>
                                    <span style="color: <?php echo $userRow['is_active'] ? '#27ae60' : '#e74c3c'; ?>;">
                                        <?php echo $userRow['is_active'] ? '✓ Active' : '✗ Inactive'; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($userRow['id'] != $user['id']): ?>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Toggle user status?');">
                                            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                            <input type="hidden" name="action" value="toggle_status">
                                            <input type="hidden" name="user_id" value="<?php echo $userRow['id']; ?>">
                                            <button type="submit" class="btn" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                                                <?php echo $userRow['is_active'] ? 'Deactivate' : 'Activate'; ?>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span style="color: #888; font-size: 0.8rem;">Current User</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                <div style="display: flex; justify-content: center; align-items: center; margin-top: 2rem; gap: 1rem;">
                    <?php if ($currentPage > 1): ?>
                        <a href="?page=<?php echo $currentPage - 1; ?>" class="btn btn-secondary">← Previous</a>
                    <?php endif; ?>
                    
                    <span style="color: #666;">
                        Page <?php echo $currentPage; ?> of <?php echo $totalPages; ?>
                    </span>
                    
                    <?php if ($currentPage < $totalPages): ?>
                        <a href="?page=<?php echo $currentPage + 1; ?>" class="btn btn-secondary">Next →</a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <!-- User Management Tips -->
        <div class="card fade-in">
            <h3 style="color: #333; margin-bottom: 1rem;">User Management Tips</h3>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                <div style="padding: 1rem; background: #f8f9fa; border-radius: 8px; border-left: 4px solid #667eea;">
                    <h4 style="color: #667eea; margin-bottom: 0.5rem;">👑 Admin Role</h4>
                    <p style="font-size: 0.9rem; color: #666; margin: 0;">
                        Full access to all platform features including user management and course creation.
                    </p>
                </div>
                
                <div style="padding: 1rem; background: #f8f9fa; border-radius: 8px; border-left: 4px solid #4ecdc4;">
                    <h4 style="color: #4ecdc4; margin-bottom: 0.5rem;">👨‍🏫 Teacher Role</h4>
                    <p style="font-size: 0.9rem; color: #666; margin: 0;">
                        Can create and manage courses, view student progress, but cannot manage users.
                    </p>
                </div>
                
                <div style="padding: 1rem; background: #f8f9fa; border-radius: 8px; border-left: 4px solid #95a5a6;">
                    <h4 style="color: #95a5a6; margin-bottom: 0.5rem;">🎓 Student Role</h4>
                    <p style="font-size: 0.9rem; color: #666; margin: 0;">
                        Can access courses appropriate for their age group and track their own progress.
                    </p>
                </div>
            </div>
            
            <div style="margin-top: 1.5rem; padding: 1rem; background: #fff3cd; border-radius: 8px; border-left: 4px solid #ffc107;">
                <h4 style="color: #856404; margin-bottom: 0.5rem;">⚠️ Important Notes</h4>
                <ul style="margin: 0; padding-left: 1.5rem; color: #856404; font-size: 0.9rem;">
                    <li>You cannot modify your own account status or role</li>
                    <li>Deactivated users cannot log in but their data is preserved</li>
                    <li>Role changes take effect immediately</li>
                    <li>Always confirm changes before applying them</li>
                </ul>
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
        // User management enhancements
        document.addEventListener('DOMContentLoaded', function() {
            // Add confirmation dialogs for critical actions
            document.querySelectorAll('form').forEach(form => {
                const action = form.querySelector('input[name="action"]');
                if (action && action.value === 'toggle_status') {
                    form.addEventListener('submit', function(e) {
                        const userId = this.querySelector('input[name="user_id"]').value;
                        const button = this.querySelector('button');
                        const action = button.textContent.trim();
                        
                        if (!confirm(`Are you sure you want to ${action.toLowerCase()} this user?`)) {
                            e.preventDefault();
                        }
                    });
                }
            });
            
            // Highlight current user row
            const currentUserId = <?php echo $user['id']; ?>;
            document.querySelectorAll('tr').forEach(row => {
                const userIdCell = row.querySelector('td:first-child');
                if (userIdCell && parseInt(userIdCell.textContent) === currentUserId) {
                    row.style.backgroundColor = '#f0f8ff';
                    row.style.border = '1px solid #667eea';
                }
            });
        });
    </script>
</body>
</html>