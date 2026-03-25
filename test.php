<?php
/**
 * Fun Classes - Test Script
 * Quick test to verify all components are working
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🧪 Fun Classes - System Test</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 40px; background: #f5f5f5; }
    .success { color: green; background: #d4edda; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .error { color: red; background: #f8d7da; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .info { color: blue; background: #cce7ff; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .test { background: white; padding: 20px; margin: 20px 0; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
</style>";

// Test 1: Include files
echo "<div class='test'>";
echo "<h2>Test 1: Include Files</h2>";

try {
    require_once 'config/database.php';
    echo "<div class='success'>✓ Database config loaded</div>";
} catch (Exception $e) {
    echo "<div class='error'>✗ Database config failed: " . $e->getMessage() . "</div>";
}

try {
    require_once 'includes/auth.php';
    echo "<div class='success'>✓ Auth functions loaded</div>";
} catch (Exception $e) {
    echo "<div class='error'>✗ Auth functions failed: " . $e->getMessage() . "</div>";
}

try {
    require_once 'includes/functions.php';
    echo "<div class='success'>✓ Utility functions loaded</div>";
} catch (Exception $e) {
    echo "<div class='error'>✗ Utility functions failed: " . $e->getMessage() . "</div>";
}
echo "</div>";

// Test 2: Database Connection
echo "<div class='test'>";
echo "<h2>Test 2: Database Connection</h2>";

try {
    $conn = getDBConnection();
    if ($conn) {
        echo "<div class='success'>✓ Database connection successful</div>";
        
        // Test query
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM users");
        $stmt->execute();
        $result = $stmt->fetch();
        echo "<div class='success'>✓ Database query successful - Found {$result['count']} users</div>";
        
    } else {
        echo "<div class='error'>✗ Database connection failed</div>";
    }
} catch (Exception $e) {
    echo "<div class='error'>✗ Database test failed: " . $e->getMessage() . "</div>";
}
echo "</div>";

// Test 3: Authentication Functions
echo "<div class='test'>";
echo "<h2>Test 3: Authentication Functions</h2>";

try {
    // Test session start
    startSecureSession();
    echo "<div class='success'>✓ Session started successfully</div>";
    
    // Test CSRF token generation
    $token = generateCSRFToken();
    if ($token) {
        echo "<div class='success'>✓ CSRF token generated: " . substr($token, 0, 10) . "...</div>";
    }
    
    // Test input sanitization
    $testInput = "<script>alert('test')</script>";
    $sanitized = sanitizeInput($testInput);
    if ($sanitized !== $testInput) {
        echo "<div class='success'>✓ Input sanitization working</div>";
    }
    
} catch (Exception $e) {
    echo "<div class='error'>✗ Authentication test failed: " . $e->getMessage() . "</div>";
}
echo "</div>";

// Test 4: Course Functions
echo "<div class='test'>";
echo "<h2>Test 4: Course Functions</h2>";

try {
    $courses = getCoursesByAgeGroup('6-9');
    echo "<div class='success'>✓ Course retrieval working - Found " . count($courses) . " courses for age 6-9</div>";
    
    if (!empty($courses)) {
        $course = $courses[0];
        echo "<div class='info'>Sample course: " . htmlspecialchars($course['title']) . "</div>";
    }
    
} catch (Exception $e) {
    echo "<div class='error'>✗ Course functions test failed: " . $e->getMessage() . "</div>";
}
echo "</div>";

// Test 5: File Structure
echo "<div class='test'>";
echo "<h2>Test 5: File Structure</h2>";

$criticalFiles = [
    'index.php' => 'Homepage',
    'login.php' => 'Login page',
    'register.php' => 'Registration page',
    'dashboard.php' => 'User dashboard',
    'courses.php' => 'Courses page',
    'admin/dashboard.php' => 'Admin dashboard',
    'assets/css/style.css' => 'Stylesheet',
    'assets/js/main.js' => 'JavaScript'
];

foreach ($criticalFiles as $file => $description) {
    if (file_exists($file)) {
        echo "<div class='success'>✓ $description ($file)</div>";
    } else {
        echo "<div class='error'>✗ Missing: $description ($file)</div>";
    }
}
echo "</div>";

// Test 6: Security Features
echo "<div class='test'>";
echo "<h2>Test 6: Security Features</h2>";

// Test password hashing
$testPassword = 'testpassword123';
$hash = password_hash($testPassword, PASSWORD_DEFAULT);
if (password_verify($testPassword, $hash)) {
    echo "<div class='success'>✓ Password hashing and verification working</div>";
} else {
    echo "<div class='error'>✗ Password hashing failed</div>";
}

// Test SQL injection prevention (prepared statements)
try {
    $conn = getDBConnection();
    if ($conn) {
        $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
        $stmt->execute(['test']);
        echo "<div class='success'>✓ Prepared statements working (SQL injection protection)</div>";
    }
} catch (Exception $e) {
    echo "<div class='error'>✗ Prepared statement test failed: " . $e->getMessage() . "</div>";
}
echo "</div>";

// Summary
echo "<div class='test'>";
echo "<h2>🎯 Test Summary</h2>";
echo "<div class='info'>";
echo "<p><strong>If all tests pass, your Fun Classes installation is ready!</strong></p>";
echo "<p>Next steps:</p>";
echo "<ol>";
echo "<li><a href='index.php'>Visit the homepage</a></li>";
echo "<li><a href='login.php'>Try logging in</a> (admin/admin123)</li>";
echo "<li><a href='register.php'>Test user registration</a></li>";
echo "<li>Delete setup.php and test.php for security</li>";
echo "</ol>";
echo "</div>";
echo "</div>";
?>

<script>
// Auto-refresh every 30 seconds for development
setTimeout(function() {
    location.reload();
}, 30000);
</script>