<?php
// =============================================
// Super Admin Login
// Awais bin Abdul Khaliq | 22P-9384 | Sec A
// =============================================

require_once '../includes/auth.php';
require_once '../config/db.php';

// if already logged in as superadmin, go to dashboard
if (isSuperAdmin()) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        try {
            // check in admins table for superadmin role
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ? AND role = 'superadmin'");
            $stmt->execute([$username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_role'] = 'superadmin';
                header("Location: dashboard.php");
                exit;
            } else {
                $error = 'Invalid super admin credentials.';
            }
        } catch (PDOException $e) {
            $error = 'Something went wrong.';
        }
    }
}

$pageTitle = 'Super Admin Login';
require_once '../includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-box">
        <h2>🛡️ Super Admin Login</h2>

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
            <button type="submit" class="btn btn-primary" style="width:100%;">Login as Super Admin</button>
        </form>

        <div class="sub-link" style="margin-top:14px;">
            <a href="../user/login.php" style="color:#999; font-size:0.85em;">User Login</a> |
            <a href="../admin/login.php" style="color:#999; font-size:0.85em;">Admin Login</a>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
