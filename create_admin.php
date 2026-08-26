<?php
// Run this ONCE in your browser after importing schema.sql, e.g.
// http://localhost/hms/create_admin.php
// Then DELETE this file for security.

require_once 'config/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);

    if ($username && $password && $full_name) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, password, role, full_name, email) VALUES (?, ?, 'admin', ?, ?)");
        try {
            $stmt->execute([$username, $hash, $full_name, $email]);
            $message = "Admin account created successfully! You can now delete create_admin.php and go to login.php.";
        } catch (PDOException $e) {
            $message = "Error: " . $e->getMessage();
        }
    } else {
        $message = "Please fill in username, password, and full name.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Admin Account</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="form-box">
    <h2>Create First Admin Account</h2>
    <?php if ($message): ?><p class="msg"><?= htmlspecialchars($message) ?></p><?php endif; ?>
    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Full Name</label>
        <input type="text" name="full_name" required>

        <label>Email</label>
        <input type="email" name="email">

        <button type="submit">Create Admin</button>
    </form>
</div>
</body>
</html>
