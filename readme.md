# Secure Role-Based Authentication System

A full-stack web application featuring user registration, secure login, and an administrative dashboard. This project demonstrates modern security practices and real-time user feedback.

## 🚀 Features

### 1. Security & Data Protection
* **Password Hashing:** Uses PHP `password_hash()` with the BCRYPT algorithm to ensure passwords are never stored in plain text.
* **SQL Injection Prevention:** All database queries are handled via **PDO Prepared Statements**, protecting the system from malicious input.
* **Role-Based Access Control (RBAC):** Restricts access to the `admin.php` dashboard to users with the 'admin' role only.
* **Session Management:** Secure PHP sessions track user status across pages.

### 2. User Experience (UX)
* **Real-time Validation:** Instant feedback on password strength (uppercase, special characters, length) before the form is submitted.
* **Password Visibility Toggle:** "Eye icon" functionality allows users to see their password to prevent typos.
* **Success Notifications:** A smooth, animated banner appears on the login page after a successful registration using URL parameter detection.
* **Responsive Design:** Clean, modern UI styled with CSS Flexbox that works on different screen sizes.

---

## 🛠️ Technical Stack
* **Frontend:** HTML5, CSS3, JavaScript (ES6+)
* **Backend:** PHP 8.x
* **Database:** MySQL
* **Server Environment:** XAMPP (Apache)

---

## 💻 Installation & Setup

1.  **Clone/Download:** Download this repository and place the folder into your XAMPP `htdocs` directory.
2.  **Database Setup:**
    * Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
    * Create a new database named `my_website`.
    * Click the **Import** tab.
    * Choose the `database_export.sql` file located in the project folder and click **Import**.
3.  **Configuration:**
    * Ensure your `db.php` file matches your local XAMPP credentials (default is usually `root` with no password).
4.  **Run the Project:**
    * Start Apache and MySQL in your XAMPP Control Panel.
    * Open your browser and navigate to: `http://localhost/[YOUR_FOLDER_NAME]/index.html`.

---

## 📝 Usage Notes
* **Admin Access:** To test the admin dashboard, manually change the `role` column of a registered user to `admin` in the database, or register a user and update the table via phpMyAdmin.
* **Validations:** The registration form requires a valid email format and a password containing at least one uppercase letter and one special character.