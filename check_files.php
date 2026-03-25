<?php
/**
 * File Structure Checker
 * Verify all files are in correct locations
 */

echo "<h1>🔍 File Structure Check</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 40px; background: #f5f5f5; }
    .success { color: green; background: #d4edda; padding: 10px; border-radius: 5px; margin: 5px 0; }
    .error { color: red; background: #f8d7da; padding: 10px; border-radius: 5px; margin: 5px 0; }
    .info { color: blue; background: #cce7ff; padding: 10px; border-radius: 5px; margin: 5px 0; }
</style>";

echo "<h2>Current Directory: " . __DIR__ . "</h2>";

// Check all required files and directories
$structure = [
    'directories' => [
        'config' => 'Configuration files',
        'includes' => 'PHP function files', 
        'admin' => 'Admin interface files',
        'assets' => 'CSS and JavaScript files',
        'assets/css' => 'Stylesheets',
        'assets/js' => 'JavaScript files',
        'database' => 'Database schema'
    ],
    'files' => [
        'config/database.php' => 'Database configuration',
        'includes/auth.php' => 'Authentication functions',
        'includes/functions.php' => 'Utility functions',
        'index.php' => 'Homepage',
        'login.php' => 'Login page',
        'register.php' => 'Registration page',
        'dashboard.php' => 'User dashboard',
        'courses.php' => 'Courses page',
        'logout.php' => 'Logout script',
        'admin/dashboard.php' => 'Admin dashboard',
        'admin/add_course.php' => 'Add course page',
        'admin/manage_users.php' => 'User management',
        'assets/css/style.css' => 'Main stylesheet',
        'assets/js/main.js' => 'Main JavaScript',
        'database/schema.sql' => 'Database schema'
    ]
];

echo "<h2>📁 Directory Check</h2>";
foreach ($structure['directories'] as $dir => $description) {
    if (is_dir($dir)) {
        echo "<div class='success'>✓ $dir/ - $description</div>";
    } else {
        echo "<div class='error'>✗ Missing: $dir/ - $description</div>";
    }
}

echo "<h2>📄 File Check</h2>";
foreach ($structure['files'] as $file => $description) {
    if (file_exists($file)) {
        $size = filesize($file);
        echo "<div class='success'>✓ $file - $description (" . number_format($size) . " bytes)</div>";
    } else {
        echo "<div class='error'>✗ Missing: $file - $description</div>";
    }
}

echo "<h2>🔧 Path Testing</h2>";

// Test include paths
echo "<h3>Testing Include Paths:</h3>";

// Test from root directory
if (file_exists('config/database.php')) {
    echo "<div class='success'>✓ config/database.php accessible from root</div>";
} else {
    echo "<div class='error'>✗ config/database.php NOT accessible from root</div>";
}

if (file_exists('includes/auth.php')) {
    echo "<div class='success'>✓ includes/auth.php accessible from root</div>";
} else {
    echo "<div class='error'>✗ includes/auth.php NOT accessible from root</div>";
}

// Test from admin directory perspective
$adminPath = __DIR__ . '/admin';
if (file_exists($adminPath . '/../config/database.php')) {
    echo "<div class='success'>✓ ../config/database.php accessible from admin/</div>";
} else {
    echo "<div class='error'>✗ ../config/database.php NOT accessible from admin/</div>";
}

if (file_exists($adminPath . '/../includes/auth.php')) {
    echo "<div class='success'>✓ ../includes/auth.php accessible from admin/</div>";
} else {
    echo "<div class='error'>✗ ../includes/auth.php NOT accessible from admin/</div>";
}

echo "<h2>🧪 Quick Include Test</h2>";

try {
    // Test including the config file
    ob_start();
    include_once 'config/database.php';
    ob_end_clean();
    echo "<div class='success'>✓ config/database.php included successfully</div>";
    
    // Test database connection
    $db = new Database();
    $conn = $db->getConnection();
    if ($conn) {
        echo "<div class='success'>✓ Database connection test successful</div>";
    } else {
        echo "<div class='error'>✗ Database connection failed</div>";
    }
    
} catch (Exception $e) {
    echo "<div class='error'>✗ Include test failed: " . $e->getMessage() . "</div>";
}

echo "<h2>📋 Summary</h2>";
echo "<div class='info'>";
echo "<p><strong>If all files show green checkmarks above, the structure is correct.</strong></p>";
echo "<p>If you see red X marks, those files are missing and need to be created.</p>";
echo "<p><strong>Next steps:</strong></p>";
echo "<ol>";
echo "<li>Fix any missing files shown above</li>";
echo "<li>Visit <a href='setup.php'>setup.php</a> to set up the database</li>";
echo "<li>Visit <a href='index.php'>index.php</a> to test the application</li>";
echo "</ol>";
echo "</div>";
?>