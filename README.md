# Book Request Management System 📚

A comprehensive PHP & MySQL web application for managing book requests, featuring three-tier role-based access control and Google Books API integration.

---

## 👤 Student Information
*   **Name:** Awais bin Abdul Khaliq
*   **Roll Number:** 22P-9384
*   **Section:** A
*   **Assignment:** Web Tech Assignment #3

---

## 🚀 Features

### 1. User Role
*   **Auth:** Secure registration and login using `password_hash()` and `password_verify()`.
*   **API Integration:** Fetch real book data from Google Books API (App Dev, Mobile Dev, AI).
*   **Requests:** Request specific books; auto-filled personal details from session.
*   **Dashboard:** Track request status (Pending, In Progress, Completed) and cancel pending requests.
*   **Rate Limiting:** API calls restricted to 5 times per user within 24 hours.

### 2. Admin Role
*   **Stats Dashboard:** Real-time overview of total users, total requests, and project progress.
*   **View Only:** Analytical view without editing permissions for data integrity.

### 3. Super Admin Role
*   **Request Management:** Full control to update status or delete any request.
*   **User Management:** View all users, reset passwords, or remove accounts.
*   **Admin Control:** Add or remove admin accounts (Super Admin is protected).

---

## 🛠️ Technology Stack
*   **Backend:** PHP (PDO with Prepared Statements)
*   **Database:** MySQL
*   **Frontend:** HTML5, CSS3 (Modern Vanilla UI)
*   **API:** Google Books API (JavaScript Fetch + FormData)

---

## ⚙️ Installation & Setup

1.  **Clone the Repository:**
    ```bash
    git clone https://github.com/awais-khaliq/PHP-MySQL-Book-Request-System.git
    ```

2.  **Database Setup:**
    *   Start Apache and MySQL in XAMPP.
    *   Go to `phpMyAdmin` and create a database: `book_request_system`.
    *   Import `book-request-system/database.sql`.

3.  **Deploy:**
    *   Move the project to your `htdocs` folder.
    *   Run `http://localhost/book-request-system/setup.php` once to create default admin accounts.

4.  **Default Credentials:**
    *   **User:** Register your own account.
    *   **Admin:** `admin1` / `admin123`
    *   **Super Admin:** `superadmin` / `superadmin123`

---

## 🔒 Security Measures
*   **Prepared Statements:** Protection against SQL Injection.
*   **Password Hashing:** Utilizing PHP's latest authentication standards.
*   **Output Sanitization:** `htmlspecialchars()` used for XSS prevention.
*   **Session Management:** Secure role-based page protection.
