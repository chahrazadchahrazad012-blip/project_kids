# Fun Classes - Educational Web Platform

A secure educational platform for teaching programming by age group.

## Project Structure
```
fun-classes/
├── config/
│   └── database.php
├── includes/
│   ├── auth.php
│   └── functions.php
├── admin/
│   ├── dashboard.php
│   ├── add_course.php
│   └── manage_users.php
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── main.js
├── database/
│   └── schema.sql
├── index.php
├── login.php
├── register.php
├── logout.php
├── dashboard.php
└── courses.php
```

## Features
- Secure authentication with password hashing
- Role-based access control (student, teacher, admin)
- SQL injection protection with prepared statements
- Progress tracking
- Admin dashboard for course management
- Age-appropriate content delivery

## Age Groups
- **6-9 years**: Scratch-like visual programming
- **10-14 years**: Advanced Scratch + Python basics
- **15+ years**: Full web development stack

## Security Features
- bcrypt password hashing
- Prepared SQL statements
- Session management
- Input validation and sanitization
- CSRF protection