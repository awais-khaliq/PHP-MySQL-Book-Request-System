<?php
// =============================================
// User Login
// Awais bin Abdul Khaliq | 22P-9384 | Sec A
// =============================================

require_once '../includes/auth.php';
require_once '../config/db.php';

// if already logged in, go to dashboard
if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

// handle login form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            // verify password using password_verify
            if ($user && password_verify($password, $user['password'])) {
                // set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                header("Location: dashboard.php");
                exit;
            } else {
                $error = 'Invalid username or password.';
            }
        } catch (PDOException $e) {
            $error = 'Something went wrong. Please try again.';
        }
    }
}

$pageTitle = 'Login - Book Request System';
require_once '../includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-box">
        <h2>📚 User Login</h2>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">Login</button>
        </form>

        <div class="sub-link">
            Don't have an account? <a href="register.php">Register here</a>
        </div>
        <div class="sub-link" style="margin-top:8px;">
            <a href="../admin/login.php" style="color:#999; font-size:0.85em;">Admin Login</a> |
            <a href="../superadmin/login.php" style="color:#999; font-size:0.85em;">Super Admin</a>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
