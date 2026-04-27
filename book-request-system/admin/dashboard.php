<?php
// =============================================
// Admin Dashboard - Stats only (no edit/delete)
// Awais bin Abdul Khaliq | 22P-9384 | Sec A
// =============================================

require_once '../includes/auth.php';
require_once '../config/db.php';
requireAdmin();

$pageTitle = 'Admin Dashboard';
require_once '../includes/header.php';

// fetch stats using count queries
try {
    // total unique users who made requests
    $stmt = $pdo->query("SELECT COUNT(DISTINCT user_id) as cnt FROM book_requests");
    $totalUsers = $stmt->fetch()['cnt'];

    // total book requests
    $stmt = $pdo->query("SELECT COUNT(*) as cnt FROM book_requests");
    $totalRequests = $stmt->fetch()['cnt'];

    // in progress requests
    $stmt = $pdo->query("SELECT COUNT(*) as cnt FROM book_requests WHERE status = 'in_progress'");
    $inProgress = $stmt->fetch()['cnt'];

    // completed requests
    $stmt = $pdo->query("SELECT COUNT(*) as cnt FROM book_requests WHERE status = 'completed'");
    $completed = $stmt->fetch()['cnt'];
} catch (PDOException $e) {
    $totalUsers = $totalRequests = $inProgress = $completed = 0;
}
?>

<!-- navbar -->
<div class="navbar">
    <a href="dashboard.php" class="brand">🔒 Admin Panel</a>
    <div class="nav-links">
        <span class="user-badge"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
        <a href="../logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h1 class="page-title">Dashboard Overview</h1>

    <!-- stats cards grid -->
    <div class="stats-grid">
        <div class="stat-card blue">
            <div class="stat-number"><?php echo $totalUsers; ?></div>
            <div class="stat-label">Total Unique Users</div>
        </div>
        <div class="stat-card green">
            <div class="stat-number"><?php echo $totalRequests; ?></div>
            <div class="stat-label">Total Book Requests</div>
        </div>
        <div class="stat-card orange">
            <div class="stat-number"><?php echo $inProgress; ?></div>
            <div class="stat-label">In Progress</div>
        </div>
        <div class="stat-card purple">
            <div class="stat-number"><?php echo $completed; ?></div>
            <div class="stat-label">Completed</div>
        </div>
    </div>

    <div class="card mt-20">
        <p style="color:#888; text-align:center;">Admin can only view statistics. Contact Super Admin for any changes.</p>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
