<?php
/**
 * Authentication Functions
 * Secure user authentication with password hashing and session management
 */

require_once __DIR__ . '/../config/database.php';

/**
 * Start secure session
 */
function startSecureSession() {
    if (session_status() === PHP_SESSION_NONE) {
        // Secure session configuration
        ini_set('session.cookie_httponly', 1);
        ini_set('session.cookie_secure', 1);
        ini_set('session.use_strict_mode', 1);
        
        session_start();
        
        // Regenerate session ID periodically for security
        if (!isset($_SESSION['created'])) {
            $_SESSION['created'] = time();
        } else if (time() - $_SESSION['created'] > 1800) { // 30 minutes
            session_regenerate_id(true);
            $_SESSION['created'] = time();
        }
    }
}

/**
 * Register a new user with secure password hashing
 * @param string $username
 * @param string $email
 * @param string $password
 * @param string $age_group
 * @return array Result with success status and message
 */
function registerUser($username, $email, $password, $age_group) {
    $conn = getDBConnection();
    if (!$conn) {
        return ['success' => false, 'message' => 'Database connection failed'];
    }
    
    try {
        // Validate input
        if (empty($username) || empty($email) || empty($password) || empty($age_group)) {
            return ['success' => false, 'message' => 'All fields are required'];
        }
        
        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email format'];
        }
        
        // Validate password strength
        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'Password must be at least 6 characters'];
        }
        
        // Check if username or email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        
        if ($stmt->rowCount() > 0) {
            return ['success' => false, 'message' => 'Username or email already exists'];
        }
        
        // Hash password securely
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert new user
        $stmt = $conn->prepare("INSERT INTO users (username, email, password_hash, age_group) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $email, $password_hash, $age_group]);
        
        return ['success' => true, 'message' => 'Registration successful'];
        
    } catch (PDOException $e) {
        error_log("Registration error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Registration failed'];
    }
}

/**
 * Authenticate user login
 * @param string $username
 * @param string $password
 * @return array Result with success status and user data
 */
function loginUser($username, $password) {
    $conn = getDBConnection();
    if (!$conn) {
        return ['success' => false, 'message' => 'Database connection failed'];
    }
    
    try {
        // Get user by username or email
        $stmt = $conn->prepare("SELECT id, username, email, password_hash, role, age_group FROM users WHERE (username = ? OR email = ?) AND is_active = 1");
        $stmt->execute([$username, $username]);
        
        if ($stmt->rowCount() === 0) {
            return ['success' => false, 'message' => 'Invalid credentials'];
        }
        
        $user = $stmt->fetch();
        
        // Verify password
        if (password_verify($password, $user['password_hash'])) {
            // Start session and store user data
            startSecureSession();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['age_group'] = $user['age_group'];
            $_SESSION['logged_in'] = true;
            
            return [
                'success' => true, 
                'message' => 'Login successful',
                'user' => $user
            ];
        } else {
            return ['success' => false, 'message' => 'Invalid credentials'];
        }
        
    } catch (PDOException $e) {
        error_log("Login error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Login failed'];
    }
}

/**
 * Check if user is logged in
 * @return bool
 */
function isLoggedIn() {
    startSecureSession();
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

/**
 * Check if user has specific role
 * @param string $required_role
 * @return bool
 */
function hasRole($required_role) {
    startSecureSession();
    return isLoggedIn() && $_SESSION['role'] === $required_role;
}

/**
 * Check if user has admin privileges
 * @return bool
 */
function isAdmin() {
    return hasRole('admin');
}

/**
 * Check if user has teacher privileges
 * @return bool
 */
function isTeacher() {
    return hasRole('teacher') || isAdmin();
}

/**
 * Logout user and destroy session
 */
function logoutUser() {
    startSecureSession();
    
    // Clear all session variables
    $_SESSION = array();
    
    // Delete session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    // Destroy session
    session_destroy();
}

/**
 * Require login - redirect to login page if not authenticated
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

/**
 * Require admin role - redirect if not admin
 */
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: dashboard.php?error=access_denied');
        exit();
    }
}

/**
 * Get current user information
 * @return array|null User data or null if not logged in
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'],
        'role' => $_SESSION['role'],
        'age_group' => $_SESSION['age_group']
    ];
}
?>