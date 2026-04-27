<?php
// =============================================
// Cancel a pending book request
// Awais bin Abdul Khaliq | 22P-9384 | Sec A
// =============================================

require_once '../includes/auth.php';
require_once '../config/db.php';
requireUser();

$requestId = intval($_GET['id'] ?? 0);

if ($requestId > 0) {
    try {
        // only cancel if it belongs to this user AND status is pending
        $stmt = $pdo->prepare("DELETE FROM book_requests WHERE id = ? AND user_id = ? AND status = 'pending'");
        $stmt->execute([$requestId, $_SESSION['user_id']]);
    } catch (PDOException $e) {
        // silently fail
    }
}

// go back to dashboard
header("Location: dashboard.php");
exit;
?>
