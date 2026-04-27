<?php
// =============================================
// User Dashboard - shows user's book requests
// Awais bin Abdul Khaliq | 22P-9384 | Sec A
// =============================================

require_once '../includes/auth.php';
require_once '../config/db.php';
requireUser(); // must be logged in

$pageTitle = 'Dashboard - Book Request System';
require_once '../includes/header.php';

// fetch user's book requests with book info
try {
    $stmt = $pdo->prepare("
        SELECT br.id, br.category, br.status, br.created_at, b.title as book_title 
        FROM book_requests br 
        JOIN books b ON br.book_id = b.id 
        WHERE br.user_id = ? 
        ORDER BY br.created_at DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $requests = $stmt->fetchAll();
} catch (PDOException $e) {
    $requests = [];
}

// check for any status changes - simple notification
$notifications = [];
try {
    $stmt = $pdo->prepare("
        SELECT b.title, br.status FROM book_requests br 
        JOIN books b ON br.book_id = b.id 
        WHERE br.user_id = ? AND br.status != 'pending'
        ORDER BY br.created_at DESC LIMIT 5
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $statusChanges = $stmt->fetchAll();
    foreach ($statusChanges as $sc) {
        $notifications[] = "Your request for \"" . $sc['title'] . "\" is now " . str_replace('_', ' ', $sc['status']) . ".";
    }
} catch (PDOException $e) {
    // silently fail
}
?>

<!-- navbar -->
<div class="navbar">
    <a href="dashboard.php" class="brand">📚 Book Request System</a>
    <div class="nav-links">
        <span class="user-badge"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
        <a href="request_book.php">Request Book</a>
        <a href="../logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h1 class="page-title">My Dashboard</h1>

    <!-- show notifications if any -->
    <?php foreach ($notifications as $note): ?>
        <div class="notification"><?php echo htmlspecialchars($note); ?></div>
    <?php endforeach; ?>

    <div class="card">
        <h2>My Book Requests</h2>

        <?php if (empty($requests)): ?>
            <p style="color:#999; text-align:center; padding:20px;">
                No requests yet. <a href="request_book.php">Request a book</a> to get started!
            </p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Book Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($requests as $i => $req): ?>
                        <tr>
                            <td><?php echo $i + 1; ?></td>
                            <td><?php echo htmlspecialchars($req['book_title']); ?></td>
                            <td><?php echo htmlspecialchars($req['category']); ?></td>
                            <td>
                                <?php
                                // show colored badge based on status
                                $statusClass = 'badge-pending';
                                $statusText = 'Pending';
                                if ($req['status'] === 'in_progress') {
                                    $statusClass = 'badge-progress';
                                    $statusText = 'In Progress';
                                } elseif ($req['status'] === 'completed') {
                                    $statusClass = 'badge-completed';
                                    $statusText = 'Completed';
                                }
                                ?>
                                <span class="badge <?php echo $statusClass; ?>"><?php echo $statusText; ?></span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($req['created_at'])); ?></td>
                            <td>
                                <?php if ($req['status'] === 'pending'): ?>
                                    <a href="cancel_request.php?id=<?php echo $req['id']; ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Cancel this request?');">Cancel</a>
                                <?php else: ?>
                                    <span style="color:#ccc;">—</span>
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
