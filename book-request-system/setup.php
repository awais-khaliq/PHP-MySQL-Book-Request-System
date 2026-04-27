<?php
// =============================================
// Setup Script - Creates default admin accounts
// Run this ONCE after importing database.sql
// Awais bin Abdul Khaliq | 22P-9384 | Sec A
// =============================================

require_once 'config/db.php';

// create super admin account
$superPass = password_hash('superadmin123', PASSWORD_DEFAULT);
$adminPass = password_hash('admin123', PASSWORD_DEFAULT);

try {
    // check if superadmin already exists
    $check = $pdo->prepare("SELECT id FROM admins WHERE username = ?");
    $check->execute(['superadmin']);
    
    if ($check->rowCount() == 0) {
        $stmt = $pdo->prepare("INSERT INTO admins (username, password, role) VALUES (?, ?, 'superadmin')");
        $stmt->execute(['superadmin', $superPass]);
        echo "Super Admin created! (username: superadmin, password: superadmin123)<br>";
    } else {
        echo "Super Admin already exists.<br>";
    }

    // check if admin1 already exists
    $check = $pdo->prepare("SELECT id FROM admins WHERE username = ?");
    $check->execute(['admin1']);
    
    if ($check->rowCount() == 0) {
        $stmt = $pdo->prepare("INSERT INTO admins (username, password, role) VALUES (?, ?, 'admin')");
        $stmt->execute(['admin1', $adminPass]);
        echo "Admin created! (username: admin1, password: admin123)<br>";
    } else {
        echo "Admin already exists.<br>";
    }

    echo "<br>Setup complete! You can now delete this file.";
    echo "<br><br><a href='user/login.php'>Go to User Login</a>";
    echo " | <a href='admin/login.php'>Go to Admin Login</a>";
    echo " | <a href='superadmin/login.php'>Go to Super Admin Login</a>";

} catch (PDOException $e) {
    echo "Error: Could not create accounts. Make sure you imported database.sql first.";
}
?>
