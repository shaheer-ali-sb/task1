<?php
session_start();
require_once 'db.php';

// SECURITY CHECK: Must be logged in AND must be an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    // If not admin, redirect to home page
    header("Location: index.html");
    exit();
}

// Fetch all users for the admin to see
$stmt = $conn->query("SELECT id, username, email, role FROM users");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-box { max-width: 800px; margin: 50px auto; background: white; padding: 20px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background-color: #4f46e5; color: white; }
        .role-badge { padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; background: #e2e8f0; }
    </style>
</head>
<body>
    <div class="admin-box">
        <h2>Admin Management Panel</h2>
        <p>Logged in as: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong> (Admin)</p>
        
        <table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
            </tr>
            <?php foreach($users as $user): ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo htmlspecialchars($user['username']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><span class="role-badge"><?php echo $user['role']; ?></span></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <br>
        <a href="logout.php" class="btn" style="text-decoration:none;">Logout</a>
    </div>
</body>
</html>