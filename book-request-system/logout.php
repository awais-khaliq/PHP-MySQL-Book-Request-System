<?php
// =============================================
// Logout - destroys session and redirects
// Awais bin Abdul Khaliq | 22P-9384 | Sec A
// =============================================

session_start();
session_unset();
session_destroy();

// redirect to user login
header("Location: user/login.php");
exit;
?>
