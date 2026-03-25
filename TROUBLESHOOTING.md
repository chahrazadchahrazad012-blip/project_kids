# Fun Classes - Troubleshooting Guide

## Common XAMPP Issues and Solutions

### 1. Apache Won't Start (Port 80 Conflict)

**Problem:** Apache shows "Port 80 in use by another service"

**Solutions:**
```bash
# Option A: Change Apache port
1. In XAMPP Control Panel, click "Config" next to Apache
2. Select "httpd.conf"
3. Find "Listen 80" and change to "Listen 8080"
4. Find "ServerName localhost:80" and change to "ServerName localhost:8080"
5. Save and restart Apache
6. Access via: http://localhost:8080/projet_kiro/

# Option B: Stop conflicting service
1. Open Command Prompt as Administrator
2. Run: net stop http
3. Or stop IIS if installed: iisreset /stop
4. Restart Apache in XAMPP
```

### 2. MySQL Won't Start (Port 3306 Conflict)

**Problem:** MySQL shows "Port 3306 in use"

**Solutions:**
```bash
# Check what's using port 3306
netstat -ano | findstr :3306

# Stop conflicting MySQL service
net stop mysql
# or
net stop mysql80

# Then start MySQL in XAMPP
```

### 3. Database Connection Errors

**Problem:** "Database connection failed"

**Check:**
- MySQL service is running in XAMPP
- Database credentials in `config/database.php`:
  ```php
  private $host = 'localhost';
  private $db_name = 'fun_classes';
  private $username = 'root';
  private $password = '';  // Usually empty for XAMPP
  ```

### 4. Permission Errors

**Problem:** "Permission denied" or file access errors

**Solutions:**
```bash
# Run XAMPP as Administrator
Right-click XAMPP Control Panel → "Run as administrator"

# Or move project to a different location
Move from C:\xampp\htdocs\ to D:\xampp\htdocs\
```

### 5. PHP Errors

**Problem:** "Call to undefined function" or PHP errors

**Check:**
- PHP version: Should be 7.4+
- Required extensions in XAMPP Control Panel → Apache → Config → PHP (php.ini):
  ```ini
  extension=pdo_mysql
  extension=mysqli
  extension=openssl
  ```

### 6. Page Not Found (404)

**Problem:** "Not Found" when accessing pages

**Solutions:**
```bash
# Check correct URL format:
✓ http://localhost/projet_kiro/index.php
✗ http://localhost/index.php

# Verify Apache DocumentRoot in httpd.conf:
DocumentRoot "C:/xampp/htdocs"

# Check file permissions and case sensitivity
```

### 7. Session Issues

**Problem:** Login not working or session errors

**Solutions:**
```bash
# Check session directory permissions
# In php.ini, verify:
session.save_path = "C:\xampp\tmp"

# Create tmp directory if missing:
mkdir C:\xampp\tmp
```

### 8. CSS/JS Not Loading

**Problem:** Page loads but no styling or JavaScript

**Check:**
- File paths in HTML:
  ```html
  ✓ <link rel="stylesheet" href="assets/css/style.css">
  ✗ <link rel="stylesheet" href="/assets/css/style.css">
  ```
- Apache is serving static files
- Browser cache (Ctrl+F5 to refresh)

## Quick Diagnostic Commands

### Check XAMPP Status
```bash
# Check if Apache is running
tasklist | findstr httpd

# Check if MySQL is running  
tasklist | findstr mysqld

# Check port usage
netstat -ano | findstr :80
netstat -ano | findstr :3306
```

### Test Database Connection
```bash
# From command line
mysql -u root -p -h localhost

# Test PHP connection
php -r "try { new PDO('mysql:host=localhost', 'root', ''); echo 'OK'; } catch(Exception $e) { echo $e->getMessage(); }"
```

## Step-by-Step Recovery

### If Everything Fails:

1. **Stop all services:**
   ```bash
   net stop apache2.4
   net stop mysql
   ```

2. **Kill processes:**
   ```bash
   taskkill /f /im httpd.exe
   taskkill /f /im mysqld.exe
   ```

3. **Restart XAMPP as Administrator:**
   - Right-click XAMPP Control Panel
   - "Run as administrator"
   - Start Apache and MySQL

4. **Reset database:**
   - Go to phpMyAdmin
   - Drop database `fun_classes`
   - Re-import `database/schema.sql`

5. **Clear browser cache:**
   - Press Ctrl+Shift+Delete
   - Clear all cached data

## Alternative Solutions

### Using Different Ports
If port conflicts persist:

1. **Apache on port 8080:**
   - Edit `httpd.conf`: `Listen 8080`
   - Access via: `http://localhost:8080/projet_kiro/`

2. **MySQL on port 3307:**
   - Edit `my.ini`: `port=3307`
   - Update `config/database.php`: `$host = 'localhost:3307'`

### Using Different Web Server
If XAMPP doesn't work:

1. **WAMP Server:**
   - Download from wampserver.com
   - Install and use similar setup

2. **MAMP (for Mac users):**
   - Download from mamp.info
   - Similar configuration

3. **Built-in PHP Server (Development only):**
   ```bash
   cd C:\xampp\htdocs\projet_kiro
   php -S localhost:8000
   # Access via: http://localhost:8000
   ```

## Getting Help

### Log Files to Check:
- `C:\xampp\apache\logs\error.log`
- `C:\xampp\mysql\data\mysql_error.log`
- `C:\xampp\php\logs\php_error_log`

### Useful Commands:
```bash
# Check PHP configuration
php -m  # List loaded modules
php -v  # Check PHP version
php -i  # Full PHP info

# Check MySQL
mysql --version
mysql -u root -p -e "SHOW DATABASES;"
```

### Online Resources:
- XAMPP Documentation: https://www.apachefriends.org/docs/
- PHP Manual: https://www.php.net/manual/
- MySQL Documentation: https://dev.mysql.com/doc/

## Contact Support

If you're still having issues:

1. **Check the error logs** (locations above)
2. **Note the exact error message**
3. **Document what you were trying to do**
4. **Include your system information:**
   - Windows version
   - XAMPP version
   - PHP version
   - Any other software that might conflict

Remember: Most XAMPP issues are related to port conflicts or permissions. Running as Administrator solves 90% of problems!