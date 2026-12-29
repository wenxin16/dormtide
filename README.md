# DormTide - Hostel Maintenance Management System

## Tech Stack
- PHP 8+, MySQL (XAMPP)
- HTML, CSS, JavaScript
- VS Code

## Setup (XAMPP)
1. Copy `dormtide` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL in XAMPP Control Panel.
3. Open phpMyAdmin and import `sql/dormtide.sql`.
4. Update `config/db.php` if your MySQL credentials differ.
5. Visit `http://localhost/dormtide/`.

## Default Login
Generate real password hashes in PHP CLI:
```bash
php -r "echo password_hash('admin123', PASSWORD_DEFAULT);"