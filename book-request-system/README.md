# Book Request Management System

**Awais bin Abdul Khaliq | 22P-9384 | Section A**

## Setup Instructions

### Requirements
- XAMPP or WAMP (Apache + MySQL + PHP)
- Web browser

### Steps to Run

1. **Start XAMPP** – Turn on Apache and MySQL

2. **Create Database**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `book_request_system`
   - Import the `database.sql` file from this project folder

3. **Copy Project**
   - Copy the `book-request-system` folder into your XAMPP `htdocs` directory
   - Path should be: `C:\xampp\htdocs\book-request-system\`

4. **Run Setup Script**
   - Open browser and go to: `http://localhost/book-request-system/setup.php`
   - This creates the default Super Admin and Admin accounts
   - Delete `setup.php` after running it

5. **Start Using**
   - User: `http://localhost/book-request-system/user/login.php`
   - Admin: `http://localhost/book-request-system/admin/login.php`
   - Super Admin: `http://localhost/book-request-system/superadmin/login.php`

### Default Accounts (created by setup.php)

| Role | Username | Password |
|------|----------|----------|
| Super Admin | superadmin | superadmin123 |
| Admin | admin1 | admin123 |

### Features
- User registration and login with hashed passwords
- Google Books API integration for fetching books
- Book request system with status tracking
- Admin dashboard with statistics
- Super Admin panel for full management
- Rate limiting on API calls (5 per 24hrs per user)
- PDO prepared statements for security
