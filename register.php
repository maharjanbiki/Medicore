<?php
session_start();
require_once 'config/db.php';

$role = $_GET['role'] ?? $_POST['role'] ?? '';
if (!in_array($role, ['admin', 'doctor'], true)) {
    header("Location: home.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $email = trim($_POST['email']);
    $specialization = trim($_POST['specialization'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if (!$full_name || !$username || !$password) {
        $error = "Full name, username, and password are required.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check username isn't taken
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = "That username is already taken.";
        } else {
            try {
                $pdo->beginTransaction();
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (username, password, role, full_name, email) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$username, $hash, $role, $full_name, $email]);
                $user_id = $pdo->lastInsertId();

                if ($role === 'doctor') {
                    $stmt = $pdo->prepare("INSERT INTO doctors (user_id, specialization, phone) VALUES (?, ?, ?)");
                    $stmt->execute([$user_id, $specialization, $phone]);
                }

                $pdo->commit();

                // Log the new user straight in
                $_SESSION['user_id'] = $user_id;
                $_SESSION['role'] = $role;
                $_SESSION['full_name'] = $full_name;

                header("Location: " . ($role === 'admin' ? 'admin/dashboard.php' : 'doctor/dashboard.php'));
                exit;
            } catch (PDOException $e) {
                $pdo->rollBack();
                $error = "Something went wrong creating the account. Please try again.";
            }
        }
    }
}

$roleLabel = $role === 'admin' ? 'Admin' : 'Doctor';
$roleIcon = $role === 'admin' ? '🛠️' : '🩺';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create <?= $roleLabel ?> Account - HMS</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="form-box">
    <p><a href="login.php?role=<?= $role ?>" class="back-link">&larr; Back to login</a></p>
    <h2><?= $roleIcon ?> Create <?= $roleLabel ?> Account</h2>
    <?php if ($error): ?><p class="msg error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="POST">
        <input type="hidden" name="role" value="<?= htmlspecialchars($role) ?>">

        <label>Full Name</label>
        <input type="text" name="full_name" value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" required autofocus>

        <label>Username</label>
        <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

        <?php if ($role === 'doctor'): ?>
        <label>Specialization</label>
        <input type="text" name="specialization" placeholder="e.g. Cardiology" value="<?= htmlspecialchars($_POST['specialization'] ?? '') ?>">

        <label>Phone</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
        <?php endif; ?>

        <label>Password</label>
        <input type="password" name="password" required minlength="6">

        <label>Confirm Password</label>
        <input type="password" name="confirm_password" required minlength="6">

        <button type="submit">Create Account &amp; Log In</button>
    </form>
</div>
</body>
</html>
