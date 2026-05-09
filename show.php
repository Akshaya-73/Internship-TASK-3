<?php
require_once '../config/auth.php';
requireLogin();

 $id = $_GET['id'] ?? null;
if (!$id) { header("Location: index.php"); exit(); }

 $stmt = $pdo->prepare("SELECT posts.*, users.username FROM posts JOIN users ON posts.user_id = users.id WHERE posts.id = ?");
 $stmt->execute([$id]);
 $post = $stmt->fetch();

if (!$post) { die("Post not found"); }
?>

<!DOCTYPE html>
<html>
<head><title><?php echo htmlspecialchars($post['title']); ?></title></head>
<body>
    <h2><?php echo htmlspecialchars($post['title']); ?></h2>
    <p><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
    <small>By <?php echo htmlspecialchars($post['username']); ?> | <?php echo $post['created_at']; ?></small>
    <hr>
    <a href="index.php">Back to Posts</a>
    <?php if ($post['user_id'] == getCurrentUserId()): ?>
        | <a href="edit.php?id=<?php echo $post['id']; ?>">Edit</a>
        | <a href="delete.php?id=<?php echo $post['id']; ?>" onclick="return confirm('Delete?')">Delete</a>
    <?php endif; ?>
</body>
</html>