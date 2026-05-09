<?php
require_once '../config/auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if (empty($title)) {
        $error = "Title is required";
    } else {
        $stmt = $pdo->prepare("INSERT INTO posts (user_id, title, content) VALUES (?, ?, ?)");
        if ($stmt->execute([getCurrentUserId(), $title, $content])) {
            header("Location: index.php");
            exit();
        }
        $error = "Failed to create post";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Create Post - ApexPlanet</title></head>
<body>
    <h2>Create New Post</h2>
    <?php if (isset($error)): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>
    
    <form method="POST">
        <input type="text" name="title" placeholder="Title" required><br><br>
        <textarea name="content" rows="5" cols="40" placeholder="Content"></textarea><br><br>
        <button type="submit">Create Post</button>
    </form>
    <a href="index.php">Back to Posts</a>
</body>
</html>