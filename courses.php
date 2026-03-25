<?php
/**
 * Fun Classes - Courses Page
 * Browse and access courses by age group
 */

require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Require user to be logged in
requireLogin();

$user = getCurrentUser();
$courses = getCoursesByAgeGroup($user['age_group']);

// Handle specific course view
$selectedCourse = null;
$lessons = [];
if (isset($_GET['course']) && is_numeric($_GET['course'])) {
    $courseId = (int)$_GET['course'];
    foreach ($courses as $course) {
        if ($course['id'] == $courseId) {
            $selectedCourse = $course;
            $lessons = getLessonsByCourse($courseId);
            break;
        }
    }
}

// Handle lesson view
$selectedLesson = null;
$exercises = [];
if ($selectedCourse && isset($_GET['lesson']) && is_numeric($_GET['lesson'])) {
    $lessonId = (int)$_GET['lesson'];
    foreach ($lessons as $lesson) {
        if ($lesson['id'] == $lessonId) {
            $selectedLesson = $lesson;
            $exercises = getExercisesByLesson($lessonId);
            break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $selectedCourse ? sanitizeInput($selectedCourse['title']) : 'Courses'; ?> - Fun Classes</title>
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
        <?php if (!$selectedCourse): ?>
        <!-- Course Listing -->
        <div class="card fade-in">
            <h1 style="color: #667eea; margin-bottom: 1rem;">
                Your Courses 
                <span style="font-size: 0.7em; color: #888;">(Age <?php echo str_replace('-', ' to ', $user['age_group']); ?>)</span>
            </h1>
            <p style="color: #666; margin-bottom: 2rem;">
                <?php echo getAgeGroupDescription($user['age_group']); ?>
            </p>
        </div>

        <?php if (empty($courses)): ?>
        <div class="card fade-in">
            <div style="text-align: center; padding: 2rem;">
                <div style="font-size: 4rem; margin-bottom: 1rem;">📚</div>
                <h2>No courses available yet</h2>
                <p style="color: #666;">Courses for your age group are coming soon!</p>
                <?php if (isAdmin()): ?>
                    <a href="admin/add_course.php" class="btn" style="margin-top: 1rem;">Add Course</a>
                <?php endif; ?>
            </div>
        </div>
        <?php else: ?>
        <div class="courses-grid">
            <?php foreach ($courses as $course): ?>
            <div class="course-card <?php echo 'age-group-' . str_replace('+', 'plus', $course['age_group']); ?>">
                <div class="course-title"><?php echo sanitizeInput($course['title']); ?></div>
                <div class="course-description"><?php echo sanitizeInput($course['description']); ?></div>
                
                <div class="course-meta">
                    <span><?php echo ucfirst($course['content_type']); ?></span>
                    <span><?php echo ucfirst($course['difficulty_level']); ?></span>
                </div>
                
                <div style="margin-top: 1rem;">
                    <a href="courses.php?course=<?php echo $course['id']; ?>" class="btn">
                        Start Learning
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php elseif (!$selectedLesson): ?>
        <!-- Course Detail View -->
        <div class="card fade-in">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <div>
                    <h1 style="color: #667eea; margin-bottom: 0.5rem;">
                        <?php echo sanitizeInput($selectedCourse['title']); ?>
                    </h1>
                    <p style="color: #666;"><?php echo sanitizeInput($selectedCourse['description']); ?></p>
                </div>
                <a href="courses.php" class="btn btn-secondary">← Back to Courses</a>
            </div>
        </div>

        <?php if (empty($lessons)): ?>
        <div class="card fade-in">
            <div style="text-align: center; padding: 2rem;">
                <div style="font-size: 4rem; margin-bottom: 1rem;">📖</div>
                <h2>No lessons available yet</h2>
                <p style="color: #666;">Lessons for this course are being prepared!</p>
            </div>
        </div>
        <?php else: ?>
        <div class="card fade-in">
            <h2 style="color: #333; margin-bottom: 1.5rem;">Course Lessons</h2>
            
            <div style="display: grid; gap: 1rem;">
                <?php foreach ($lessons as $index => $lesson): ?>
                <div style="display: flex; align-items: center; padding: 1.5rem; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #667eea;">
                    <div style="background: #667eea; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; margin-right: 1rem;">
                        <?php echo $lesson['lesson_order']; ?>
                    </div>
                    <div style="flex: 1;">
                        <h3 style="margin-bottom: 0.5rem; color: #333;">
                            <?php echo sanitizeInput($lesson['title']); ?>
                        </h3>
                        <p style="color: #666; margin: 0;">
                            <?php echo substr(sanitizeInput($lesson['content']), 0, 100) . '...'; ?>
                        </p>
                    </div>
                    <a href="courses.php?course=<?php echo $selectedCourse['id']; ?>&lesson=<?php echo $lesson['id']; ?>" class="btn">
                        Start Lesson
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php else: ?>
        <!-- Lesson Detail View -->
        <div class="card fade-in">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <div>
                    <h1 style="color: #667eea; margin-bottom: 0.5rem;">
                        Lesson <?php echo $selectedLesson['lesson_order']; ?>: <?php echo sanitizeInput($selectedLesson['title']); ?>
                    </h1>
                    <p style="color: #888;">
                        <a href="courses.php?course=<?php echo $selectedCourse['id']; ?>" style="color: #667eea;">
                            <?php echo sanitizeInput($selectedCourse['title']); ?>
                        </a>
                    </p>
                </div>
                <a href="courses.php?course=<?php echo $selectedCourse['id']; ?>" class="btn btn-secondary">← Back to Course</a>
            </div>
        </div>

        <!-- Lesson Content -->
        <div class="card fade-in">
            <div style="font-size: 1.1rem; line-height: 1.8; color: #333;">
                <?php echo nl2br(sanitizeInput($selectedLesson['content'])); ?>
            </div>
        </div>

        <!-- Exercises -->
        <?php if (!empty($exercises)): ?>
        <div class="card fade-in">
            <h2 style="color: #333; margin-bottom: 1.5rem;">Practice Exercises</h2>
            
            <?php foreach ($exercises as $exercise): ?>
            <div style="margin-bottom: 2rem; padding: 1.5rem; background: #f8f9fa; border-radius: 10px;">
                <h3 style="color: #667eea; margin-bottom: 1rem;">
                    <?php echo sanitizeInput($exercise['title']); ?>
                    <span style="font-size: 0.7em; color: #888;">(<?php echo $exercise['points']; ?> points)</span>
                </h3>
                
                <p style="color: #666; margin-bottom: 1rem;">
                    <?php echo sanitizeInput($exercise['description']); ?>
                </p>
                
                <?php if ($exercise['starter_code']): ?>
                <div style="margin: 1rem 0;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Starter Code:</label>
                    <textarea 
                        class="code-editor" 
                        style="width: 100%; height: 150px; font-family: 'Courier New', monospace; background: #2d3748; color: #e2e8f0; padding: 1rem; border-radius: 6px; border: none;"
                        readonly
                    ><?php echo sanitizeInput($exercise['starter_code']); ?></textarea>
                </div>
                <?php endif; ?>
                
                <div style="margin-top: 1rem;">
                    <button 
                        class="btn complete-exercise" 
                        data-exercise-id="<?php echo $exercise['id']; ?>"
                        data-course-id="<?php echo $selectedCourse['id']; ?>"
                    >
                        Complete Exercise
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Navigation -->
        <div class="card fade-in">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <?php 
                    $prevLesson = null;
                    foreach ($lessons as $lesson) {
                        if ($lesson['lesson_order'] < $selectedLesson['lesson_order']) {
                            $prevLesson = $lesson;
                        }
                    }
                    if ($prevLesson): ?>
                        <a href="courses.php?course=<?php echo $selectedCourse['id']; ?>&lesson=<?php echo $prevLesson['id']; ?>" class="btn btn-secondary">
                            ← Previous Lesson
                        </a>
                    <?php endif; ?>
                </div>
                
                <div>
                    <?php 
                    $nextLesson = null;
                    foreach ($lessons as $lesson) {
                        if ($lesson['lesson_order'] > $selectedLesson['lesson_order']) {
                            $nextLesson = $lesson;
                            break;
                        }
                    }
                    if ($nextLesson): ?>
                        <a href="courses.php?course=<?php echo $selectedCourse['id']; ?>&lesson=<?php echo $nextLesson['id']; ?>" class="btn">
                            Next Lesson →
                        </a>
                    <?php else: ?>
                        <a href="courses.php?course=<?php echo $selectedCourse['id']; ?>" class="btn btn-success">
                            Course Complete! 🎉
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 Fun Classes. All rights reserved.</p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
    <script>
        // Course-specific functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize age-group specific features
            const ageGroup = '<?php echo $user['age_group']; ?>';
            
            if (ageGroup === '6-9') {
                // Add fun animations for kids
                document.querySelectorAll('.course-card').forEach(card => {
                    card.addEventListener('mouseenter', function() {
                        this.style.transform = 'scale(1.05) rotate(1deg)';
                    });
                    card.addEventListener('mouseleave', function() {
                        this.style.transform = 'scale(1) rotate(0deg)';
                    });
                });
            }
            
            // Exercise completion handling
            document.querySelectorAll('.complete-exercise').forEach(button => {
                button.addEventListener('click', function() {
                    const exerciseId = this.getAttribute('data-exercise-id');
                    const courseId = this.getAttribute('data-course-id');
                    
                    // Simulate exercise completion
                    this.disabled = true;
                    this.textContent = 'Completing...';
                    
                    setTimeout(() => {
                        this.textContent = 'Completed! ✓';
                        this.classList.remove('btn');
                        this.classList.add('btn-success');
                        
                        FunClasses.showNotification('Great job! Exercise completed!', 'success');
                        
                        // Update progress (in real app, this would be an AJAX call)
                        FunClasses.updateProgressBar();
                    }, 1500);
                });
            });
        });
    </script>
</body>
</html>