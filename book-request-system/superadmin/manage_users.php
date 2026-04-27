<?php
// =============================================
// Manage Users - view, reset password, delete
// Awais bin Abdul Khaliq | 22P-9384 | Sec A
// =============================================

require_once '../includes/auth.php';
require_once '../config/db.php';
requireSuperAdmin();

$success = '';
$error = '';

// handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $userId = intval($_POST['user_id'] ?? 0);

    if ($action === 'reset_password' && $userId > 0) {
        // generate a new random password and hash it
        $newPass = 'reset' . rand(1000, 9999);
        $hashed = password_hash($newPass, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashed, $userId]);
            $success = "Password reset! New password: " . $newPass;
        } catch (PDOException $e) {
            $error = 'Could not reset password.';
        }
    }

    if ($action === 'delete' && $userId > 0) {
        try {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $success = 'User deleted successfully.';
        } catch (PDOException $e) {
            $error = 'Could not delete user.';
        }
    }
}

// fetch all users
try {
    $stmt = $pdo->query("SELECT id, username, email, created_at FROM users ORDER BY created_at DESC");
    $users = $stmt->fetchAll();
} catch (PDOException $e) {
    $users = [];
}

$pageTitle = 'Manage Users';
require_once '../includes/header.php';
?>

<!-- navbar -->
<div class="navbar">
    <a href="dashboard.php" class="brand">🛡️ Super Admin</a>
    <div class="nav-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_requests.php">Requests</a>
        <a href="manage_users.php" style="color:#fff;">Users</a>
        <a href="manage_admins.php">Admins</a>
        <a href="../logout.php">Logout</a>
    </div>
</div>

<div class="container-wide">
    <h1 class="page-title">Manage Users</h1>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="card">
        <?php if (empty($users)): ?>
            <p style="color:#999; text-align:center; padding:20px;">No users registered yet.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $i => $user): ?>
                        <tr>
                            <td><?php echo $i + 1; ?></td>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                <!-- reset password -->
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Reset password for this user?');">
                                    <input type="hidden" name="action" value="reset_password">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <button type="submit" class="btn btn-warning btn-sm">Reset Pass</button>
                                </form>

                                <!-- delete user -->
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this user? This will also remove their requests.');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
