<?php
// =============================================
// Manage Requests - update status / delete
// Awais bin Abdul Khaliq | 22P-9384 | Sec A
// =============================================

require_once '../includes/auth.php';
require_once '../config/db.php';
requireSuperAdmin();

$success = '';
$error = '';

// handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $reqId = intval($_POST['request_id'] ?? 0);

    if ($action === 'update_status' && $reqId > 0) {
        $newStatus = $_POST['new_status'] ?? '';
        $allowed = ['pending', 'in_progress', 'completed'];

        if (in_array($newStatus, $allowed)) {
            try {
                $stmt = $pdo->prepare("UPDATE book_requests SET status = ? WHERE id = ?");
                $stmt->execute([$newStatus, $reqId]);
                $success = 'Status updated successfully.';
            } catch (PDOException $e) {
                $error = 'Could not update status.';
            }
        }
    }

    if ($action === 'delete' && $reqId > 0) {
        try {
            $stmt = $pdo->prepare("DELETE FROM book_requests WHERE id = ?");
            $stmt->execute([$reqId]);
            $success = 'Request deleted.';
        } catch (PDOException $e) {
            $error = 'Could not delete request.';
        }
    }
}

// fetch all requests with user and book info
try {
    $stmt = $pdo->query("
        SELECT br.id, br.category, br.status, br.created_at, 
               b.title as book_title, u.username 
        FROM book_requests br 
        JOIN books b ON br.book_id = b.id 
        JOIN users u ON br.user_id = u.id 
        ORDER BY br.created_at DESC
    ");
    $requests = $stmt->fetchAll();
} catch (PDOException $e) {
    $requests = [];
}

$pageTitle = 'Manage Requests';
require_once '../includes/header.php';
?>

<!-- navbar -->
<div class="navbar">
    <a href="dashboard.php" class="brand">🛡️ Super Admin</a>
    <div class="nav-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_requests.php" style="color:#fff;">Requests</a>
        <a href="manage_users.php">Users</a>
        <a href="manage_admins.php">Admins</a>
        <a href="../logout.php">Logout</a>
    </div>
</div>

<div class="container-wide">
    <h1 class="page-title">Manage Book Requests</h1>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="card">
        <?php if (empty($requests)): ?>
            <p style="color:#999; text-align:center; padding:20px;">No requests found.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Book</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($requests as $i => $req): ?>
                        <tr>
                            <td><?php echo $i + 1; ?></td>
                            <td><?php echo htmlspecialchars($req['username']); ?></td>
                            <td><?php echo htmlspecialchars($req['book_title']); ?></td>
                            <td><?php echo htmlspecialchars($req['category']); ?></td>
                            <td>
                                <!-- status update form -->
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="request_id" value="<?php echo $req['id']; ?>">
                                    <select name="new_status" onchange="this.form.submit()" style="padding:4px 8px; border-radius:4px; border:1px solid #ddd; font-size:0.85em;">
                                        <option value="pending" <?php echo $req['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="in_progress" <?php echo $req['status'] === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                                        <option value="completed" <?php echo $req['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                    </select>
                                </form>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($req['created_at'])); ?></td>
                            <td>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this request?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="request_id" value="<?php echo $req['id']; ?>">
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
