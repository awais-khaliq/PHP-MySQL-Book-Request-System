<?php
// =============================================
// Manage Admins - add, delete (not superadmin)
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

    // add new admin
    if ($action === 'add_admin') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            $error = 'Username and password are required.';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters.';
        } else {
            try {
                // check if username taken
                $stmt = $pdo->prepare("SELECT id FROM admins WHERE username = ?");
                $stmt->execute([$username]);
                if ($stmt->rowCount() > 0) {
                    $error = 'Admin username already exists.';
                } else {
                    $hashed = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("INSERT INTO admins (username, password, role) VALUES (?, ?, 'admin')");
                    $stmt->execute([$username, $hashed]);
                    $success = 'Admin "' . $username . '" added successfully.';
                }
            } catch (PDOException $e) {
                $error = 'Could not add admin.';
            }
        }
    }

    // delete admin (cant delete superadmin)
    if ($action === 'delete') {
        $adminId = intval($_POST['admin_id'] ?? 0);
        if ($adminId > 0) {
            try {
                // make sure we're not deleting a superadmin
                $stmt = $pdo->prepare("SELECT role FROM admins WHERE id = ?");
                $stmt->execute([$adminId]);
                $target = $stmt->fetch();

                if ($target && $target['role'] === 'superadmin') {
                    $error = 'Cannot delete Super Admin account.';
                } else {
                    $stmt = $pdo->prepare("DELETE FROM admins WHERE id = ? AND role = 'admin'");
                    $stmt->execute([$adminId]);
                    $success = 'Admin deleted.';
                }
            } catch (PDOException $e) {
                $error = 'Could not delete admin.';
            }
        }
    }
}

// fetch all admins
try {
    $stmt = $pdo->query("SELECT id, username, role, created_at FROM admins ORDER BY role DESC, created_at ASC");
    $admins = $stmt->fetchAll();
} catch (PDOException $e) {
    $admins = [];
}

$pageTitle = 'Manage Admins';
require_once '../includes/header.php';
?>

<!-- navbar -->
<div class="navbar">
    <a href="dashboard.php" class="brand">🛡️ Super Admin</a>
    <div class="nav-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_requests.php">Requests</a>
        <a href="manage_users.php">Users</a>
        <a href="manage_admins.php" style="color:#fff;">Admins</a>
        <a href="../logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h1 class="page-title">Manage Admins</h1>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <!-- add new admin form -->
    <div class="card">
        <h2>Add New Admin</h2>
        <form method="POST" action="">
            <input type="hidden" name="action" value="add_admin">
            <div style="display:flex; gap:12px; flex-wrap:wrap; align-items:end;">
                <div class="form-group" style="flex:1; min-width:150px;">
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>
                <div class="form-group" style="flex:1; min-width:150px;">
                    <label>Password</label>
                    <input type="password" name="password" required minlength="6">
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-success">Add Admin</button>
                </div>
            </div>
        </form>
    </div>

    <!-- admins list -->
    <div class="card">
        <h2>All Admins</h2>
        <?php if (empty($admins)): ?>
            <p style="color:#999; text-align:center;">No admins found.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($admins as $i => $admin): ?>
                        <tr>
                            <td><?php echo $i + 1; ?></td>
                            <td><?php echo htmlspecialchars($admin['username']); ?></td>
                            <td>
                                <span class="badge <?php echo $admin['role'] === 'superadmin' ? 'badge-completed' : 'badge-progress'; ?>">
                                    <?php echo htmlspecialchars($admin['role']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($admin['created_at'])); ?></td>
                            <td>
                                <?php if ($admin['role'] !== 'superadmin'): ?>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this admin?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="admin_id" value="<?php echo $admin['id']; ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                <?php else: ?>
                                    <span style="color:#27ae60; font-size:0.85em;">Protected</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
