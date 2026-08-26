<?php
session_start();
require_once 'config/db.php';

// Which role is this login form for? (comes from home.php links)
$role = $_GET['role'] ?? $_POST['role'] ?? '';
if ($role !== '' && !in_array($role, ['admin', 'doctor'], true)) {
    $role = '';
}

$error = isset($_GET['error']) ? 'You are not authorized to view that page.' : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        if ($user['role'] !== $role) {
            // e.g. a doctor account trying to log in through the Admin card
            $error = "This account is not registered as a" . ($role === 'admin' ? 'n admin' : ' doctor') . ". Please use the " . ucfirst($user['role']) . " login instead.";
        } else {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];

            if ($user['role'] === 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: doctor/dashboard.php");
            }
            exit;
        }
    } else {
        $error = "Invalid username or password.";
    }
}

$roleLabel = $role === 'admin' ? 'Admin' : 'Doctor';
$roleIcon = $role === 'admin' ? '🛠️' : '🩺';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $role ? $roleLabel . ' Login' : 'Login' ?> - MediCare HMS</title>
    <link rel="stylesheet" href="./assets/css/style.css?v=20260825">
</head>
<body class="landing-page auth-page">
<header class="site-header">
    <a href="home.php" class="brand-logo"><span class="brand-mark">M</span><span>MediCore</span></a>
    <nav class="main-nav">
        <a href="home.php#home">Home</a>
        <a href="home.php#features">Features</a>
        <a href="home.php#appointment">Appointments</a>
        <a href="home.php#about">About</a>
    </nav>
    <a href="home.php" class="nav-login">Back Home</a>
</header>

<main class="auth-main">
<?php if (!$role): ?>
    <section class="portal-login-section">
        <div class="portal-login-intro">
            <span class="trust-badge"><span></span> Secure hospital portal</span>
            <h1>Choose Your <strong>Login Portal</strong></h1>
            <p>Log in to your dedicated dashboard and securely manage hospital operations.</p>
            <div class="auth-points">
                <div><span>1</span><p>Select your portal</p></div>
                <div><span>2</span><p>Enter your username and password</p></div>
                <div><span>3</span><p>Access your dashboard</p></div>
            </div>
        </div>
        <div class="portal-choice-grid">
            <div class="portal-login-card doctor-portal">
                <div class="portal-icon">✚</div>
                <h2>Doctor</h2>
                <p>View patients, appointments, and medical records.</p>
                <a href="login.php?role=doctor" class="auth-submit portal-button">Login as Doctor</a>
                <a href="register.php?role=doctor" class="portal-create">Create Doctor Account</a>
            </div>
            <div class="portal-login-card admin-portal">
                <div class="portal-icon">▣</div>
                <h2>Admin</h2>
                <p>Manage patients, doctors, medicines, billing, and reports.</p>
                <a href="login.php?role=admin" class="auth-submit portal-button">Login as Admin</a>
                <a href="create_admin.php" class="portal-create">Create First Admin</a>
            </div>
        </div>
    </section>
<?php else: ?>
    <section class="auth-layout">
        <div class="auth-intro">
            <span class="trust-badge"><span></span> Secure hospital portal</span>
            <h1>Welcome back to <strong>MediCare</strong> HMS.</h1>
            <p>Sign in to your dedicated <?= strtolower($roleLabel) ?> dashboard and continue managing hospital records securely.</p>
            <div class="auth-points">
                <div><span>1</span><p>Enter your account details</p></div>
                <div><span>2</span><p>Verify your secure login</p></div>
                <div><span>3</span><p>Access your hospital dashboard</p></div>
            </div>
        </div>
        <div class="auth-card">
            <div class="auth-card-top">
                <div class="auth-role-icon <?= $role === 'admin' ? 'admin-role' : '' ?>"><?= $role === 'admin' ? '▣' : '✚' ?></div>
                <div><span class="auth-kicker">Portal Login</span><h2><?= $roleLabel ?> Login</h2></div>
            </div>
            <p class="auth-subtitle">Log in to your dedicated <?= strtolower($roleLabel) ?> dashboard.</p>
            <?php if ($error): ?><p class="msg error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
            <form method="POST" class="auth-form">
                <input type="hidden" name="role" value="<?= htmlspecialchars($role) ?>">
                <label>Username</label>
                <input type="text" name="username" placeholder="Enter your username" required autofocus autocomplete="username">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required autocomplete="current-password">
                <button type="submit" class="auth-submit">Login as <?= $roleLabel ?></button>
            </form>
            <p class="signup-link">Don't have an account? <a href="register.php?role=<?= $role ?>">Create one</a></p>
            <a href="login.php" class="auth-back">&larr; Choose another portal</a>
        </div>
    </section>
<?php endif; ?>
</main>

<footer class="site-footer">
    <div class="footer-brand"><span class="brand-mark">M</span><strong>MediCore</strong></div>
    <p>&copy; MediCore. All rights reserved.</p>
    <div class="footer-links"><a href="#">Privacy Policy</a><a href="#">Terms of Service</a><a href="#">Support</a></div>
</footer>
</body>
</html>
