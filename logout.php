<?php
require_once '../config/database.php';

if (isset($_SESSION['user_id'])) {
    // Delete session from database
    $stmt = $pdo->prepare("DELETE FROM sessions WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
}

session_destroy();
setcookie('session_token', '', time() - 3600, '/');
header("Location: login.php");
exit();
?>