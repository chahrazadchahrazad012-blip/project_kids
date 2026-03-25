<?php
/**
 * Utility Functions
 * Common functions for the Fun Classes platform
 */

require_once __DIR__ . '/auth.php';

/**
 * Sanitize input to prevent XSS attacks
 * @param string $input
 * @return string Sanitized input
 */
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Generate CSRF token
 * @return string CSRF token
 */
function generateCSRFToken() {
    startSecureSession();
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 * @param string $token
 * @return bool
 */
function verifyCSRFToken($token) {
    startSecureSession();
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Get courses for specific age group
 * @param string $age_group
 * @return array List of courses
 */
function getCoursesByAgeGroup($age_group) {
    $conn = getDBConnection();
    if (!$conn) return [];
    
    try {
        $stmt = $conn->prepare("SELECT * FROM courses WHERE age_group = ? AND is_active = 1 ORDER BY title");
        $stmt->execute([$age_group]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching courses: " . $e->getMessage());
        return [];
    }
}

/**
 * Get lessons for a specific course
 * @param int $course_id
 * @return array List of lessons
 */
function getLessonsByCourse($course_id) {
    $conn = getDBConnection();
    if (!$conn) return [];
    
    try {
        $stmt = $conn->prepare("SELECT * FROM lessons WHERE course_id = ? ORDER BY lesson_order");
        $stmt->execute([$course_id]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching lessons: " . $e->getMessage());
        return [];
    }
}

/**
 * Get exercises for a specific lesson
 * @param int $lesson_id
 * @return array List of exercises
 */
function getExercisesByLesson($lesson_id) {
    $conn = getDBConnection();
    if (!$conn) return [];
    
    try {
        $stmt = $conn->prepare("SELECT * FROM exercises WHERE lesson_id = ? ORDER BY id");
        $stmt->execute([$lesson_id]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching exercises: " . $e->getMessage());
        return [];
    }
}

/**
 * Get user progress for a specific course
 * @param int $user_id
 * @param int $course_id
 * @return array Progress data
 */
function getUserProgress($user_id, $course_id) {
    $conn = getDBConnection();
    if (!$conn) return [];
    
    try {
        $stmt = $conn->prepare("SELECT * FROM user_progress WHERE user_id = ? AND course_id = ?");
        $stmt->execute([$user_id, $course_id]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching progress: " . $e->getMessage());
        return [];
    }
}

/**
 * Update user progress
 * @param int $user_id
 * @param int $course_id
 * @param int $lesson_id
 * @param int $exercise_id
 * @param string $status
 * @param int $score
 * @return bool Success status
 */
function updateProgress($user_id, $course_id, $lesson_id = null, $exercise_id = null, $status = 'in_progress', $score = 0) {
    $conn = getDBConnection();
    if (!$conn) return false;
    
    try {
        // Check if progress record exists
        $stmt = $conn->prepare("SELECT id FROM user_progress WHERE user_id = ? AND course_id = ? AND lesson_id = ? AND exercise_id = ?");
        $stmt->execute([$user_id, $course_id, $lesson_id, $exercise_id]);
        
        if ($stmt->rowCount() > 0) {
            // Update existing record
            $stmt = $conn->prepare("UPDATE user_progress SET status = ?, score = ?, updated_at = CURRENT_TIMESTAMP WHERE user_id = ? AND course_id = ? AND lesson_id = ? AND exercise_id = ?");
            $stmt->execute([$status, $score, $user_id, $course_id, $lesson_id, $exercise_id]);
        } else {
            // Insert new record
            $stmt = $conn->prepare("INSERT INTO user_progress (user_id, course_id, lesson_id, exercise_id, status, score) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $course_id, $lesson_id, $exercise_id, $status, $score]);
        }
        
        return true;
    } catch (PDOException $e) {
        error_log("Error updating progress: " . $e->getMessage());
        return false;
    }
}

/**
 * Get all users (admin function)
 * @return array List of users
 */
function getAllUsers() {
    $conn = getDBConnection();
    if (!$conn) return [];
    
    try {
        $stmt = $conn->prepare("SELECT id, username, email, role, age_group, created_at, is_active FROM users ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching users: " . $e->getMessage());
        return [];
    }
}

/**
 * Add a new course (admin/teacher function)
 * @param string $title
 * @param string $description
 * @param string $age_group
 * @param string $content_type
 * @param int $created_by
 * @return bool Success status
 */
function addCourse($title, $description, $age_group, $content_type, $created_by) {
    $conn = getDBConnection();
    if (!$conn) return false;
    
    try {
        $stmt = $conn->prepare("INSERT INTO courses (title, description, age_group, content_type, created_by) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $description, $age_group, $content_type, $created_by]);
        return true;
    } catch (PDOException $e) {
        error_log("Error adding course: " . $e->getMessage());
        return false;
    }
}

/**
 * Format date for display
 * @param string $date
 * @return string Formatted date
 */
function formatDate($date) {
    return date('M j, Y', strtotime($date));
}

/**
 * Get age-appropriate content description
 * @param string $age_group
 * @return string Description
 */
function getAgeGroupDescription($age_group) {
    switch ($age_group) {
        case '6-9':
            return 'Visual programming with colorful blocks and fun characters';
        case '10-14':
            return 'Text-based programming with guided tutorials and projects';
        case '15+':
            return 'Professional development tools and advanced concepts';
        default:
            return 'Programming education tailored to your level';
    }
}
?>