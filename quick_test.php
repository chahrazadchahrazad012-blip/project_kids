<?php
/**
 * Quick Test - Check if the application works
 */

echo "<h1>🚀 Quick Application Test</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 40px; background: #f5f5f5; }
    .success { color: green; background: #d4edda; padding: 10px; border-radius: 5px; margin: 5px 0; }
    .error { color: red; background: #f8d7da; padding: 10px; border-radius: 5px; margin: 5px 0; }
    .info { color: blue; background: #cce7ff; padding: 10px; border-radius: 5px; margin: 5px 0; }
    .btn { background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 5px; }
</style>";

echo "<h2>Testing Application Components...</h2>";

// Test 1: Include config file
try {
    require_once 'config/database.php';
    echo "<div class='success'>✓ Database config loaded successfully</div>";
    
    // Test database connection
    $db = new Database();
    $conn = $db->getConnection();
    if ($conn) {
        echo "<div class='success'>✓ Database connection successful</div>";
        
        // Check if database exists
        try {
            $stmt = $conn->query("SELECT COUNT(*) FROM users");
            $count = $stmt->fetchColumn();
            echo "<div class='success'>✓ Database tables accessible - Found $count users</div>";
        } catch (Exception $e) {
            echo "<div class='error'>✗ Database tables not found - Need to run setup</div>";
            echo "<div class='info'>Click 'Setup Database' below to create tables</div>";
        }
    } else {
        echo "<div class='error'>✗ Database connection failed</div>";
    }
} catch (Exception $e) {
    echo "<div class='error'>✗ Config error: " . $e->getMessage() . "</div>";
}

// Test 2: Include auth functions
try {
    require_once 'includes/auth.php';
    echo "<div class='success'>✓ Authentication functions loaded</div>";
} catch (Exception $e) {
    echo "<div class='error'>✗ Auth functions error: " . $e->getMessage() . "</div>";
}

// Test 3: Include utility functions  
try {
    require_once 'includes/functions.php';
    echo "<div class='success'>✓ Utility functions loaded</div>";
} catch (Exception $e) {
    echo "<div class='error'>✗ Utility functions error: " . $e->getMessage() . "</div>";
}

// Database setup form
if (isset($_POST['setup_db'])) {
    try {
        $conn = new PDO("mysql:host=localhost", "root", "");
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $sql = file_get_contents('database/schema.sql');
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        
        foreach ($statements as $statement) {
            if (!empty($statement)) {
                $conn->exec($statement);
            }
        }
        
        echo "<div class='success'>✓ Database setup completed successfully!</div>";
        echo "<div class='info'>Default admin account: username=admin, password=admin123</div>";
        
    } catch (Exception $e) {
        echo "<div class='error'>✗ Database setup failed: " . $e->getMessage() . "</div>";
    }
}

echo "<h2>🎯 Quick Actions</h2>";

if (!isset($_POST['setup_db'])) {
    echo "<form method='POST'>";
    echo "<button type='submit' name='setup_db' class='btn'>Setup Database</button>";
    echo "</form>";
}

echo "<a href='index.php' class='btn'>🏠 Go to Homepage</a>";
echo "<a href='login.php' class='btn'>🔐 Login Page</a>";
echo "<a href='register.php' class='btn'>📝 Register</a>";
echo "<a href='setup.php' class='btn'>⚙️ Full Setup</a>";

echo "<h2>📋 Application Status</h2>";
echo "<div class='info'>";
echo "<p><strong>If you see green checkmarks above, the application is working!</strong></p>";
echo "<p><strong>Default Login:</strong> admin / admin123</p>";
echo "<p><strong>Next:</strong> Visit the homepage and start using Fun Classes!</p>";
echo "</div>";
?>