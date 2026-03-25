# Fun Classes - Installation Guide

## Prerequisites

- **Web Server**: Apache or Nginx
- **PHP**: Version 7.4 or higher with PDO extension
- **MySQL**: Version 5.7 or higher
- **Browser**: Modern web browser with JavaScript enabled

## Installation Steps

### 1. Download and Extract Files

```bash
# Extract the project files to your web server directory
# For XAMPP: C:\xampp\htdocs\fun-classes\
# For WAMP: C:\wamp64\www\fun-classes\
# For Linux: /var/www/html/fun-classes/
```

### 2. Database Setup

#### Option A: Using phpMyAdmin (Recommended for beginners)

1. Open phpMyAdmin in your browser (usually `http://localhost/phpmyadmin`)
2. Click "Import" tab
3. Choose the file `database/schema.sql`
4. Click "Go" to execute the SQL

#### Option B: Using MySQL Command Line

```bash
# Login to MySQL
mysql -u root -p

# Create database and import schema
mysql -u root -p < database/schema.sql
```

### 3. Configure Database Connection

Edit `config/database.php` and update the database credentials:

```php
private $host = 'localhost';        // Your MySQL host
private $db_name = 'fun_classes';   // Database name
private $username = 'root';         // Your MySQL username
private $password = '';             // Your MySQL password
```

### 4. Set File Permissions (Linux/Mac only)

```bash
# Make sure web server can read/write files
chmod -R 755 /path/to/fun-classes/
chown -R www-data:www-data /path/to/fun-classes/
```

### 5. Test Installation

1. Open your browser and navigate to `http://localhost/fun-classes/`
2. You should see the Fun Classes homepage
3. Try logging in with the default admin account:
   - **Username**: admin
   - **Password**: admin123

## Default Accounts

The system comes with pre-configured accounts for testing:

| Username | Password | Role  | Age Group |
|----------|----------|-------|-----------|
| admin    | admin123 | Admin | 15+       |

## Security Configuration

### 1. Change Default Passwords

**IMPORTANT**: Change the default admin password immediately after installation:

1. Login as admin
2. Go to Admin Dashboard → Manage Users
3. Change the admin password

### 2. Update Database Credentials

- Use a strong password for your MySQL root user
- Consider creating a dedicated database user for the application
- Update the credentials in `config/database.php`

### 3. Enable HTTPS (Production)

For production environments, always use HTTPS:

1. Obtain an SSL certificate
2. Configure your web server for HTTPS
3. Update session settings in `includes/auth.php` if needed

## Troubleshooting

### Common Issues

#### 1. Database Connection Error

**Error**: "Database connection failed"

**Solutions**:
- Check MySQL service is running
- Verify database credentials in `config/database.php`
- Ensure the `fun_classes` database exists
- Check MySQL user permissions

#### 2. Permission Denied Errors

**Error**: File permission errors

**Solutions**:
```bash
# Linux/Mac
chmod -R 755 /path/to/fun-classes/
chown -R www-data:www-data /path/to/fun-classes/

# Windows: Run web server as administrator
```

#### 3. PHP Errors

**Error**: "Call to undefined function"

**Solutions**:
- Ensure PHP PDO extension is enabled
- Check PHP version (minimum 7.4)
- Verify `php.ini` configuration

#### 4. Session Issues

**Error**: Login not working

**Solutions**:
- Check session configuration in `php.ini`
- Ensure session directory is writable
- Clear browser cookies and cache

### Checking PHP Configuration

Create a file `phpinfo.php` in your web directory:

```php
<?php
phpinfo();
?>
```

Visit `http://localhost/fun-classes/phpinfo.php` to check:
- PHP version
- PDO extension
- Session configuration
- File upload settings

**Remember to delete this file after checking!**

## Development Environment Setup

### Using XAMPP (Windows/Mac/Linux)

1. Download and install XAMPP
2. Start Apache and MySQL services
3. Extract Fun Classes to `htdocs/fun-classes/`
4. Access via `http://localhost/fun-classes/`

### Using WAMP (Windows)

1. Download and install WAMP
2. Start all services
3. Extract Fun Classes to `www/fun-classes/`
4. Access via `http://localhost/fun-classes/`

### Using MAMP (Mac)

1. Download and install MAMP
2. Start servers
3. Extract Fun Classes to `htdocs/fun-classes/`
4. Access via `http://localhost:8888/fun-classes/`

## Production Deployment

### 1. Web Server Configuration

#### Apache (.htaccess)

Create `.htaccess` in the root directory:

```apache
# Security headers
Header always set X-Content-Type-Options nosniff
Header always set X-Frame-Options DENY
Header always set X-XSS-Protection "1; mode=block"

# Hide sensitive files
<Files "*.md">
    Order allow,deny
    Deny from all
</Files>

<Files "config/*">
    Order allow,deny
    Deny from all
</Files>

# Enable compression
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/plain
    AddOutputFilterByType DEFLATE text/html
    AddOutputFilterByType DEFLATE text/xml
    AddOutputFilterByType DEFLATE text/css
    AddOutputFilterByType DEFLATE application/xml
    AddOutputFilterByType DEFLATE application/xhtml+xml
    AddOutputFilterByType DEFLATE application/rss+xml
    AddOutputFilterByType DEFLATE application/javascript
    AddOutputFilterByType DEFLATE application/x-javascript
</IfModule>
```

#### Nginx

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/html/fun-classes;
    index index.php;

    # Security headers
    add_header X-Content-Type-Options nosniff;
    add_header X-Frame-Options DENY;
    add_header X-XSS-Protection "1; mode=block";

    # PHP handling
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }

    # Hide sensitive files
    location ~ /\.(ht|git) {
        deny all;
    }
    
    location ~ \.(md|txt)$ {
        deny all;
    }
}
```

### 2. Database Security

```sql
-- Create dedicated database user
CREATE USER 'funclasses_user'@'localhost' IDENTIFIED BY 'strong_password_here';
GRANT SELECT, INSERT, UPDATE, DELETE ON fun_classes.* TO 'funclasses_user'@'localhost';
FLUSH PRIVILEGES;
```

### 3. File Security

```bash
# Set restrictive permissions
find /var/www/html/fun-classes -type f -exec chmod 644 {} \;
find /var/www/html/fun-classes -type d -exec chmod 755 {} \;

# Protect sensitive directories
chmod 700 /var/www/html/fun-classes/config/
chmod 700 /var/www/html/fun-classes/includes/
```

## Backup and Maintenance

### Database Backup

```bash
# Create backup
mysqldump -u root -p fun_classes > backup_$(date +%Y%m%d).sql

# Restore backup
mysql -u root -p fun_classes < backup_20241201.sql
```

### File Backup

```bash
# Create complete backup
tar -czf fun_classes_backup_$(date +%Y%m%d).tar.gz /var/www/html/fun-classes/
```

### Regular Maintenance

1. **Update passwords regularly**
2. **Monitor error logs**
3. **Keep PHP and MySQL updated**
4. **Review user accounts monthly**
5. **Backup database weekly**

## Support

If you encounter issues:

1. Check the troubleshooting section above
2. Review PHP error logs
3. Verify database connectivity
4. Ensure all file permissions are correct
5. Test with a fresh browser session

For additional help, check:
- PHP documentation: https://www.php.net/docs.php
- MySQL documentation: https://dev.mysql.com/doc/
- Web server documentation (Apache/Nginx)

## Next Steps

After successful installation:

1. **Change default passwords**
2. **Create teacher accounts**
3. **Add courses for each age group**
4. **Test user registration**
5. **Configure backup procedures**
6. **Set up monitoring (production)**

Your Fun Classes platform is now ready to use! 🎉