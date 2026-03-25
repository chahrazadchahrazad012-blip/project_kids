# Fun Classes - Security Documentation

## Security Features Implemented

### 1. Authentication Security

#### Password Security
- **bcrypt Hashing**: All passwords are hashed using PHP's `password_hash()` function with bcrypt
- **Minimum Length**: 6-character minimum password requirement
- **No Plain Text Storage**: Passwords are never stored in plain text

```php
// Password hashing implementation
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Password verification
if (password_verify($password, $user['password_hash'])) {
    // Login successful
}
```

#### Session Management
- **Secure Session Configuration**: HTTP-only cookies, secure flags for HTTPS
- **Session Regeneration**: Automatic session ID regeneration every 30 minutes
- **Session Timeout**: Automatic logout after inactivity

```php
// Secure session settings
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);
ini_set('session.use_strict_mode', 1);
```

### 2. SQL Injection Prevention

#### Prepared Statements
All database queries use PDO prepared statements to prevent SQL injection:

```php
// Safe query example
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
$stmt->execute([$username, $username]);
```

#### Input Validation
- Parameter binding for all user inputs
- Type checking for numeric inputs
- Whitelist validation for enum values

### 3. Cross-Site Scripting (XSS) Prevention

#### Output Sanitization
All user-generated content is sanitized before display:

```php
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}
```

#### Content Security Policy
Recommended CSP headers for production:

```apache
Header always set Content-Security-Policy "default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data:;"
```

### 4. Cross-Site Request Forgery (CSRF) Protection

#### CSRF Tokens
All forms include CSRF tokens to prevent unauthorized requests:

```php
// Generate CSRF token
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Verify CSRF token
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
```

### 5. Role-Based Access Control

#### User Roles
- **Student**: Access to age-appropriate courses only
- **Teacher**: Can create courses and view student progress
- **Admin**: Full system access including user management

#### Access Control Functions
```php
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: dashboard.php?error=access_denied');
        exit();
    }
}
```

### 6. Input Validation

#### Server-Side Validation
- Email format validation
- Username pattern validation (alphanumeric + underscore)
- Age group validation against allowed values
- Content type validation

#### Client-Side Validation
- Real-time form validation
- Input length restrictions
- Format checking before submission

## Security Best Practices Implemented

### 1. Database Security

#### Connection Security
- PDO with prepared statements only
- Error mode set to exception handling
- Real prepared statements (no emulation)

```php
$this->conn = new PDO(
    "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
    $this->username,
    $this->password,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::MYSQL_ATTR_FOUND_ROWS => true
    ]
);
```

#### Database Schema Security
- Foreign key constraints
- Appropriate data types and lengths
- Index on sensitive fields for performance
- Separate user sessions table

### 2. File Security

#### Directory Structure
```
fun-classes/
├── config/          # Database configuration (protect with .htaccess)
├── includes/        # PHP functions (protect with .htaccess)
├── admin/          # Admin-only files (role-based access)
├── assets/         # Public CSS/JS files
└── database/       # SQL schema (protect in production)
```

#### File Protection
Recommended `.htaccess` rules:

```apache
# Protect sensitive files
<Files "*.md">
    Order allow,deny
    Deny from all
</Files>

<Files "config/*">
    Order allow,deny
    Deny from all
</Files>

<Files "includes/*">
    Order allow,deny
    Deny from all
</Files>
```

### 3. Error Handling

#### Secure Error Reporting
- Errors logged to files, not displayed to users
- Generic error messages for security-sensitive operations
- Detailed logging for debugging

```php
// Log errors securely
error_log("Database connection error: " . $e->getMessage());
return ['success' => false, 'message' => 'Login failed']; // Generic message
```

### 4. Data Privacy

#### Personal Information Protection
- Minimal data collection (username, email, age group)
- No sensitive personal information stored
- Age-appropriate content filtering

#### Data Sanitization
- All inputs sanitized before storage
- All outputs sanitized before display
- Special handling for code examples

## Security Checklist for Production

### Pre-Deployment Security

- [ ] Change all default passwords
- [ ] Update database credentials
- [ ] Enable HTTPS with valid SSL certificate
- [ ] Configure secure session settings
- [ ] Set restrictive file permissions
- [ ] Remove development files (phpinfo.php, etc.)
- [ ] Configure error logging (not display)
- [ ] Set up database backups
- [ ] Configure firewall rules
- [ ] Update all software components

### Post-Deployment Security

- [ ] Test all authentication flows
- [ ] Verify CSRF protection on forms
- [ ] Test SQL injection prevention
- [ ] Check XSS protection
- [ ] Validate file upload restrictions
- [ ] Test role-based access controls
- [ ] Monitor error logs
- [ ] Set up security monitoring
- [ ] Configure automated backups
- [ ] Document incident response procedures

## Security Configuration Examples

### 1. Apache Security Headers

```apache
# Security headers
Header always set X-Content-Type-Options nosniff
Header always set X-Frame-Options DENY
Header always set X-XSS-Protection "1; mode=block"
Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains"
Header always set Referrer-Policy "strict-origin-when-cross-origin"

# Content Security Policy
Header always set Content-Security-Policy "default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self'; connect-src 'self';"
```

### 2. PHP Security Settings

```ini
; php.ini security settings
expose_php = Off
display_errors = Off
log_errors = On
error_log = /var/log/php_errors.log
session.cookie_httponly = 1
session.cookie_secure = 1
session.use_strict_mode = 1
session.cookie_samesite = "Strict"
```

### 3. MySQL Security

```sql
-- Remove anonymous users
DELETE FROM mysql.user WHERE User='';

-- Remove remote root access
DELETE FROM mysql.user WHERE User='root' AND Host NOT IN ('localhost', '127.0.0.1', '::1');

-- Remove test database
DROP DATABASE IF EXISTS test;
DELETE FROM mysql.db WHERE Db='test' OR Db='test\\_%';

-- Reload privileges
FLUSH PRIVILEGES;
```

## Incident Response

### Security Incident Types

1. **Unauthorized Access Attempts**
   - Monitor failed login attempts
   - Implement account lockout after multiple failures
   - Log and alert on suspicious activity

2. **Data Breach**
   - Immediate password reset for affected accounts
   - Notify users of potential breach
   - Review and patch security vulnerabilities

3. **SQL Injection Attempts**
   - Monitor database logs for suspicious queries
   - Review and strengthen input validation
   - Update prepared statement usage

### Monitoring and Logging

#### Log Files to Monitor
- Web server access logs
- Web server error logs
- PHP error logs
- MySQL error logs
- Application-specific logs

#### Key Metrics to Track
- Failed login attempts per IP
- Unusual database query patterns
- File access attempts to restricted areas
- Session anomalies
- Error rate increases

## Regular Security Maintenance

### Weekly Tasks
- [ ] Review error logs
- [ ] Check for failed login attempts
- [ ] Monitor disk space and performance
- [ ] Verify backup integrity

### Monthly Tasks
- [ ] Update software components
- [ ] Review user accounts and permissions
- [ ] Audit database for suspicious activity
- [ ] Test backup and restore procedures
- [ ] Review security logs

### Quarterly Tasks
- [ ] Security penetration testing
- [ ] Code security review
- [ ] Update security documentation
- [ ] Staff security training
- [ ] Disaster recovery testing

## Security Contact Information

For security-related issues:

1. **Immediate Security Threats**
   - Disable affected accounts
   - Block suspicious IP addresses
   - Contact system administrator

2. **Vulnerability Reports**
   - Document the vulnerability
   - Assess impact and risk
   - Develop and test patches
   - Deploy fixes promptly

3. **Security Questions**
   - Review this documentation
   - Consult security best practices
   - Seek expert advice when needed

## Compliance Considerations

### Educational Data Privacy
- Comply with FERPA (Family Educational Rights and Privacy Act)
- Implement COPPA (Children's Online Privacy Protection Act) requirements
- Follow local data protection regulations

### Data Retention
- Define data retention policies
- Implement secure data deletion
- Maintain audit trails
- Regular compliance reviews

Remember: Security is an ongoing process, not a one-time setup. Regular monitoring, updates, and security reviews are essential for maintaining a secure educational platform.