<?php
/**
 * Fun Classes - Setup Script
 * This script helps you set up the database and test the installation
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🎓 Fun Classes - Setup Script</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 40px; background: #f5f5f5; }
    .success { color: green; background: #d4edda; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .error { color: red; background: #f8d7da; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .info { color: blue; background: #cce7ff; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .step { background: white; padding: 20px; margin: 20px 0; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
</style>";

// Step 1: Check PHP version and extensions
echo "<div class='step'>";
echo "<h2>Step 1: PHP Environment Check</h2>";

$phpVersion = phpversion();
echo "<p><strong>PHP Version:</strong> $phpVersion</p>";

if (version_compare($phpVersion, '7.4.0', '>=')) {
    echo "<div class='success'>✓ PHP version is compatible ($phpVersion)</div>";
} else {
    echo "<div class='error'>✗ PHP version too old. Requires 7.4+</div>";
}

// Check PDO extension
if (extension_loaded('pdo') && extension_loaded('pdo_mysql')) {
    echo "<div class='success'>✓ PDO and PDO MySQL extensions are available</div>";
} else {
    echo "<div class='error'>✗ PDO or PDO MySQL extension is missing</div>";
}

// Check session support
if (function_exists('session_start')) {
    echo "<div class='success'>✓ Session support is available</div>";
} else {
    echo "<div class='error'>✗ Session support is missing</div>";
}
echo "</div>";

// Step 2: Database Connection Test
echo "<div class='step'>";
echo "<h2>Step 2: Database Connection Test</h2>";

try {
    $host = 'localhost';
    $username = 'root';
    $password = '';
    
    // Test basic MySQL connection
    $conn = new PDO("mysql:host=$host", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<div class='success'>✓ MySQL connection successful</div>";
    
    // Check if database exists
    $stmt = $conn->query("SHOW DATABASES LIKE 'fun_classes'");
    if ($stmt->rowCount() > 0) {
        echo "<div class='success'>✓ Database 'fun_classes' already exists</div>";
        
        // Test connection to the specific database
        $dbConn = new PDO("mysql:host=$host;dbname=fun_classes", $username, $password);
        $dbConn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Check if tables exist
        $stmt = $dbConn->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        if (count($tables) > 0) {
            echo "<div class='success'>✓ Database tables found: " . implode(', ', $tables) . "</div>";
        } else {
            echo "<div class='error'>✗ Database exists but no tables found. Need to import schema.</div>";
        }
    } else {
        echo "<div class='error'>✗ Database 'fun_classes' does not exist. Need to create it.</div>";
    }
    
} catch (PDOException $e) {
    echo "<div class='error'>✗ Database connection failed: " . $e->getMessage() . "</div>";
    echo "<div class='info'>Make sure XAMPP MySQL service is running!</div>";
}
echo "</div>";

// Step 3: File Permissions Check
echo "<div class='step'>";
echo "<h2>Step 3: File Structure Check</h2>";

$requiredDirs = ['config', 'includes', 'admin', 'assets', 'database'];
$requiredFiles = ['index.php', 'login.php', 'register.php', 'dashboard.php', 'courses.php'];

foreach ($requiredDirs as $dir) {
    if (is_dir($dir)) {
        echo "<div class='success'>✓ Directory '$dir' exists</div>";
    } else {
        echo "<div class='error'>✗ Directory '$dir' missing</div>";
    }
}

foreach ($requiredFiles as $file) {
    if (file_exists($file)) {
        echo "<div class='success'>✓ File '$file' exists</div>";
    } else {
        echo "<div class='error'>✗ File '$file' missing</div>";
    }
}
echo "</div>";

// Step 4: Quick Database Setup
echo "<div class='step'>";
echo "<h2>Step 4: Quick Database Setup</h2>";

if (isset($_POST['setup_database'])) {
    try {
        $conn = new PDO("mysql:host=$host", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Read and execute SQL file
        $sqlFile = 'database/schema.sql';
        if (file_exists($sqlFile)) {
            $sql = file_get_contents($sqlFile);
            
            // Split SQL into individual statements
            $statements = array_filter(array_map('trim', explode(';', $sql)));
            
            foreach ($statements as $statement) {
                if (!empty($statement)) {
                    $conn->exec($statement);
                }
            }
            
            echo "<div class='success'>✓ Database and tables created successfully!</div>";
            echo "<div class='info'>Default admin account created: username=admin, password=admin123</div>";
        } else {
            echo "<div class='error'>✗ SQL schema file not found at: $sqlFile</div>";
        }
        
    } catch (PDOException $e) {
        echo "<div class='error'>✗ Database setup failed: " . $e->getMessage() . "</div>";
    }
}

echo "<form method='POST'>";
echo "<button type='submit' name='setup_database' style='background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;'>Setup Database Now</button>";
echo "</form>";
echo "</div>";

// Step 5: Next Steps
echo "<div class='step'>";
echo "<h2>Step 5: Next Steps</h2>";
echo "<div class='info'>";
echo "<p><strong>After database setup is complete:</strong></p>";
echo "<ol>";
echo "<li>Delete this setup.php file for security</li>";
echo "<li>Visit <a href='index.php' target='_blank'>index.php</a> to see the homepage</li>";
echo "<li>Try logging in with: username=<strong>admin</strong>, password=<strong>admin123</strong></li>";
echo "<li>Create new courses and manage users from the admin dashboard</li>";
echo "</ol>";
echo "</div>";
echo "</div>";

// Step 6: Useful Links
echo "<div class='step'>";
echo "<h2>Step 6: Quick Links</h2>";
echo "<p><a href='index.php' target='_blank' style='color: #007bff;'>🏠 Homepage</a></p>";
echo "<p><a href='login.php' target='_blank' style='color: #007bff;'>🔐 Login Page</a></p>";
echo "<p><a href='register.php' target='_blank' style='color: #007bff;'>📝 Registration Page</a></p>";
echo "<p><a href='http://localhost/phpmyadmin' target='_blank' style='color: #007bff;'>🗄️ phpMyAdmin</a></p>";
echo "</div>";

echo "<div class='step'>";
echo "<h2>Troubleshooting</h2>";
echo "<div class='info'>";
echo "<p><strong>If you encounter issues:</strong></p>";
echo "<ul>";
echo "<li>Make sure XAMPP Apache and MySQL services are running</li>";
echo "<li>Check that no other services are using port 80 or 3306</li>";
echo "<li>Verify the database credentials in config/database.php</li>";
echo "<li>Check PHP error logs in XAMPP control panel</li>";
echo "</ul>";
echo "</div>";
echo "</div>";
?>