<?php
// =============================================
// Super Admin Dashboard - overview + quick links
// Awais bin Abdul Khaliq | 22P-9384 | Sec A
// =============================================

require_once '../includes/auth.php';
require_once '../config/db.php';
requireSuperAdmin();

$pageTitle = 'Super Admin Dashboard';
require_once '../includes/header.php';

// get some stats
try {
    $stmt = $pdo->query("SELECT COUNT(*) as cnt FROM users");
    $totalUsers = $stmt->fetch()['cnt'];

    $stmt = $pdo->query("SELECT COUNT(*) as cnt FROM book_requests");
    $totalRequests = $stmt->fetch()['cnt'];

    $stmt = $pdo->query("SELECT COUNT(*) as cnt FROM admins WHERE role = 'admin'");
    $totalAdmins = $stmt->fetch()['cnt'];

    $stmt = $pdo->query("SELECT COUNT(*) as cnt FROM book_requests WHERE status = 'pending'");
    $pending = $stmt->fetch()['cnt'];
} catch (PDOException $e) {
    $totalUsers = $totalRequests = $totalAdmins = $pending = 0;
}
?>

<!-- navbar -->
<div class="navbar">
    <a href="dashboard.php" class="brand">🛡️ Super Admin</a>
    <div class="nav-links">
        <span class="user-badge"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
        <a href="manage_requests.php">Requests</a>
        <a href="manage_users.php">Users</a>
        <a href="manage_admins.php">Admins</a>
        <a href="../logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h1 class="page-title">Super Admin Dashboard</h1>

    <!-- stats overview -->
    <div class="stats-grid">
        <div class="stat-card blue">
            <div class="stat-number"><?php echo $totalUsers; ?></div>
            <div class="stat-label">Registered Users</div>
        </div>
        <div class="stat-card green">
            <div class="stat-number"><?php echo $totalRequests; ?></div>
            <div class="stat-label">Total Requests</div>
        </div>
        <div class="stat-card orange">
            <div class="stat-number"><?php echo $pending; ?></div>
            <div class="stat-label">Pending Requests</div>
        </div>
        <div class="stat-card purple">
            <div class="stat-number"><?php echo $totalAdmins; ?></div>
            <div class="stat-label">Admins</div>
        </div>
    </div>

    <!-- quick links -->
    <div class="card mt-20">
        <h2>Quick Actions</h2>
        <div style="display:flex; gap:12px; flex-wrap:wrap; margin-top:10px;">
            <a href="manage_requests.php" class="btn btn-primary">Manage Requests</a>
            <a href="manage_users.php" class="btn btn-success">Manage Users</a>
            <a href="manage_admins.php" class="btn btn-warning">Manage Admins</a>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
