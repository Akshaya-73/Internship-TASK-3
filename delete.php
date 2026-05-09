<?php
require_once '../config/auth.php';
requireLogin();

 $id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, getCurrentUserId()]);
}

header("Location: index.php");
exit();
?>