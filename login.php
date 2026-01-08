<?php
require_once 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    try {
        // 1. Fetch user data including the 'role' column
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // 2. Verify password
        if ($user && password_verify($password, $user['password'])) {
            
            // 3. Store user data in the Session "ID Card"
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role']; // IMPORTANT: This stores the role

            // 4. Redirect based on role
            if ($user['role'] === 'admin') {
                header("Location: admin.php");
            } else {
                // Regular users go to a different page (or index with a message)
                echo "<script>alert('Welcome User! You do not have Admin access.'); window.location.href='index.html';</script>";
            }
            exit();

        } else {
            echo "<script>alert('Invalid email or password'); window.location.href='index.html';</script>";
        }

    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>