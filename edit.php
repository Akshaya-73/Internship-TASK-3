<?php
require_once '../config/auth.php';
requireLogin();

 $id = $_GET['id'] ?? null;
if (!$id) { header("Location: index.php"); exit(); }

 $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ? AND user_id = ?");
 $stmt->execute([$id, getCurrentUserId()]);
 $post = $stmt->fetch();

if (!$post) { die("Post not found or unauthorized"); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if (empty($title)) {
        $error = "Title is required";
    } else {
        $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ? AND user_id = ?");
        if ($stmt->execute([$title, $content, $id, getCurrentUserId()])) {
            header("Location: index.php");
            exit();
        }
        $error = "Failed to update post";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Edit Post - ApexPlanet</title></head>
<body>
    <h2>Edit Post</h2>
    <?php if (isset($error)): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>
    
    <form method="POST">
        <input type="text" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required><br><br>
        <textarea name="content" rows="5" cols="40"><?php echo htmlspecialchars($post['content']); ?></textarea><br><br>
        <button type="submit">Update Post</button>
    </form>
    <a href="index.php">Back to Posts</a>
</body>
</html>