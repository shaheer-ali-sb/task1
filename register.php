<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect data and trim whitespace
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $role     = 'user'; // Default role for new signups

    try {
        // 1. Check if the email already exists to prevent duplicates
        $checkEmail = $conn->prepare("SELECT id FROM users WHERE email = :email");
        $checkEmail->execute([':email' => $email]);
        
        if ($checkEmail->rowCount() > 0) {
            // Email is taken: Send the user back with an alert
            echo "<script>alert('Error: This email is already registered!'); window.history.back();</script>";
            exit();
        }

        // 2. Hash the password for security
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // 3. Insert the new user into the database
        $sql = "INSERT INTO users (username, email, password, role) VALUES (:un, :em, :pw, :role)";
        $stmt = $conn->prepare($sql);

        $result = $stmt->execute([
            ':un'   => $username,
            ':em'   => $email,
            ':pw'   => $hashed_password,
            ':role' => $role
        ]);

        if ($result) {
            // 4. Redirect to login page with the SUCCESS flag in the URL
            header("Location: index.html?status=success");
            exit();
        }

    } catch(PDOException $e) {
        // Handle connection or query errors
        echo "Database Error: " . $e->getMessage();
    }
}
?>