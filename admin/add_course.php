<?php
/**
 * Fun Classes - Add Course
 * Admin interface for creating new courses
 */

require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require admin or teacher access
if (!isAdmin() && !isTeacher()) {
    header('Location: ../dashboard.php?error=access_denied');
    exit();
}

$user = getCurrentUser();
$error = '';
$success = '';

// Handle course creation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $title = sanitizeInput($_POST['title'] ?? '');
        $description = sanitizeInput($_POST['description'] ?? '');
        $age_group = sanitizeInput($_POST['age_group'] ?? '');
        $content_type = sanitizeInput($_POST['content_type'] ?? '');
        $difficulty_level = sanitizeInput($_POST['difficulty_level'] ?? 'beginner');
        
        // Validation
        if (empty($title) || empty($description) || empty($age_group) || empty($content_type)) {
            $error = 'All fields are required.';
        } else {
            $result = addCourse($title, $description, $age_group, $content_type, $user['id']);
            
            if ($result) {
                $success = 'Course created successfully! You can now add lessons to it.';
                // Clear form data
                $_POST = [];
            } else {
                $error = 'Failed to create course. Please try again.';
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
    <title>Add Course - Fun Classes Admin</title>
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
        <div class="form-container">
            <div class="card fade-in">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <h1 style="color: #667eea; margin: 0;">
                        📚 Create New Course
                    </h1>
                    <a href="dashboard.php" class="btn btn-secondary">← Back to Admin</a>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <form method="POST" action="add_course.php" novalidate>
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    
                    <div class="form-group">
                        <label for="title">Course Title *</label>
                        <input 
                            type="text" 
                            id="title" 
                            name="title" 
                            required 
                            value="<?php echo isset($_POST['title']) ? sanitizeInput($_POST['title']) : ''; ?>"
                            placeholder="e.g., Introduction to Python Programming"
                        >
                    </div>

                    <div class="form-group">
                        <label for="description">Course Description *</label>
                        <textarea 
                            id="description" 
                            name="description" 
                            required 
                            rows="4"
                            placeholder="Describe what students will learn in this course..."
                        ><?php echo isset($_POST['description']) ? sanitizeInput($_POST['description']) : ''; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="age_group">Target Age Group *</label>
                        <select id="age_group" name="age_group" required>
                            <option value="">Select age group</option>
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

                    <div class="form-group">
                        <label for="content_type">Programming Language/Technology *</label>
                        <select id="content_type" name="content_type" required>
                            <option value="">Select content type</option>
                            <option value="scratch" <?php echo (isset($_POST['content_type']) && $_POST['content_type'] === 'scratch') ? 'selected' : ''; ?>>
                                Scratch (Visual Programming)
                            </option>
                            <option value="python" <?php echo (isset($_POST['content_type']) && $_POST['content_type'] === 'python') ? 'selected' : ''; ?>>
                                Python
                            </option>
                            <option value="html" <?php echo (isset($_POST['content_type']) && $_POST['content_type'] === 'html') ? 'selected' : ''; ?>>
                                HTML
                            </option>
                            <option value="css" <?php echo (isset($_POST['content_type']) && $_POST['content_type'] === 'css') ? 'selected' : ''; ?>>
                                CSS
                            </option>
                            <option value="javascript" <?php echo (isset($_POST['content_type']) && $_POST['content_type'] === 'javascript') ? 'selected' : ''; ?>>
                                JavaScript
                            </option>
                            <option value="php" <?php echo (isset($_POST['content_type']) && $_POST['content_type'] === 'php') ? 'selected' : ''; ?>>
                                PHP
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="difficulty_level">Difficulty Level</label>
                        <select id="difficulty_level" name="difficulty_level">
                            <option value="beginner" <?php echo (isset($_POST['difficulty_level']) && $_POST['difficulty_level'] === 'beginner') ? 'selected' : ''; ?>>
                                Beginner
                            </option>
                            <option value="intermediate" <?php echo (isset($_POST['difficulty_level']) && $_POST['difficulty_level'] === 'intermediate') ? 'selected' : ''; ?>>
                                Intermediate
                            </option>
                            <option value="advanced" <?php echo (isset($_POST['difficulty_level']) && $_POST['difficulty_level'] === 'advanced') ? 'selected' : ''; ?>>
                                Advanced
                            </option>
                        </select>
                    </div>

                    <div style="margin: 2rem 0;">
                        <button type="submit" class="btn" style="width: 100%;">
                            Create Course
                        </button>
                    </div>
                </form>
            </div>

            <!-- Course Guidelines -->
            <div class="card fade-in" style="margin-top: 2rem;">
                <h3 style="color: #333; margin-bottom: 1rem;">Course Creation Guidelines</h3>
                
                <div style="margin: 1rem 0;">
                    <h4 style="color: #667eea;">📝 Content Guidelines by Age Group</h4>
                    
                    <div style="margin: 1rem 0; padding: 1rem; background: #ffecd2; border-radius: 8px;">
                        <strong>Ages 6-9:</strong> Use simple language, visual examples, and interactive elements. Focus on basic concepts like sequences, loops, and events.
                    </div>
                    
                    <div style="margin: 1rem 0; padding: 1rem; background: #a8edea; border-radius: 8px;">
                        <strong>Ages 10-14:</strong> Introduce text-based programming gradually. Include hands-on projects and real-world applications.
                    </div>
                    
                    <div style="margin: 1rem 0; padding: 1rem; background: #d299c2; border-radius: 8px;">
                        <strong>Ages 15+:</strong> Cover professional development practices, industry standards, and complex problem-solving.
                    </div>
                </div>

                <div style="margin: 1rem 0;">
                    <h4 style="color: #667eea;">✅ Best Practices</h4>
                    <ul style="margin: 0.5rem 0; padding-left: 1.5rem; color: #666;">
                        <li>Start with clear learning objectives</li>
                        <li>Break content into digestible lessons</li>
                        <li>Include practical exercises and projects</li>
                        <li>Provide immediate feedback and encouragement</li>
                        <li>Use age-appropriate examples and terminology</li>
                    </ul>
                </div>

                <div style="margin: 1rem 0;">
                    <h4 style="color: #667eea;">🎯 Next Steps</h4>
                    <p style="color: #666;">
                        After creating your course, you'll be able to add lessons, exercises, and multimedia content. 
                        Each lesson should focus on one main concept and include practice opportunities.
                    </p>
                </div>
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
        // Course creation enhancements
        document.addEventListener('DOMContentLoaded', function() {
            const ageGroupSelect = document.getElementById('age_group');
            const contentTypeSelect = document.getElementById('content_type');
            
            // Update content type options based on age group
            ageGroupSelect.addEventListener('change', function() {
                const ageGroup = this.value;
                const contentOptions = contentTypeSelect.querySelectorAll('option');
                
                // Reset all options
                contentOptions.forEach(option => {
                    option.style.display = 'block';
                });
                
                // Filter based on age group
                if (ageGroup === '6-9') {
                    contentOptions.forEach(option => {
                        if (!['', 'scratch'].includes(option.value)) {
                            option.style.display = 'none';
                        }
                    });
                    contentTypeSelect.value = 'scratch';
                } else if (ageGroup === '10-14') {
                    contentOptions.forEach(option => {
                        if (!['', 'scratch', 'python', 'html'].includes(option.value)) {
                            option.style.display = 'none';
                        }
                    });
                } else if (ageGroup === '15+') {
                    // All options available for 15+
                }
                
                // Show appropriate guidance
                showAgeGroupGuidance(ageGroup);
            });
            
            function showAgeGroupGuidance(ageGroup) {
                // Remove existing guidance
                const existingGuidance = document.querySelector('.age-guidance');
                if (existingGuidance) {
                    existingGuidance.remove();
                }
                
                const guidance = {
                    '6-9': 'Focus on visual programming with drag-and-drop blocks. Use colorful characters and simple animations.',
                    '10-14': 'Introduce text-based programming gradually. Include fun projects like games and interactive stories.',
                    '15+': 'Cover professional development practices and real-world applications. Include industry-standard tools.'
                };
                
                if (guidance[ageGroup]) {
                    const guidanceDiv = document.createElement('div');
                    guidanceDiv.className = 'age-guidance';
                    guidanceDiv.style.cssText = 'margin-top: 0.5rem; padding: 0.75rem; background: #e8f4fd; border-radius: 6px; color: #0066cc; font-size: 0.9rem;';
                    guidanceDiv.textContent = guidance[ageGroup];
                    ageGroupSelect.parentNode.appendChild(guidanceDiv);
                }
            }
        });
    </script>
</body>
</html>