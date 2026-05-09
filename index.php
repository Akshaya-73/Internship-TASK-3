<?php
require_once '../config/auth.php';
requireLogin();

 $success = '';
 $errors = [];

// Fetch current user data
 $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
 $stmt->execute([getCurrentUserId()]);
 $user = $stmt->fetch();

// Update profile
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $full_name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }

    // Check email uniqueness
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $stmt->execute([$email, getCurrentUserId()]);
    if ($stmt->fetch()) $errors[] = "Email already in use";

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE users SET full_name = ?, phone = ?, address = ?, email = ? WHERE id = ?");
        if ($stmt->execute([$full_name, $phone, $address, $email, getCurrentUserId()])) {
            $success = "Profile updated successfully!";
            // Refresh user data
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([getCurrentUserId()]);
            $user = $stmt->fetch();
        }
    }
}

// Change password
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!password_verify($current_password, $user['password'])) {
        $errors[] = "Current password is incorrect";
    } elseif (strlen($new_password) < 6) {
        $errors[] = "New password must be at least 6 characters";
    } elseif ($new_password !== $confirm_password) {
        $errors[] = "New passwords do not match";
    } else {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        if ($stmt->execute([$hashed, getCurrentUserId()])) {
            $success = "Password changed successfully!";
        }
    }
}

// Profile picture upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_pic'])) {
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['profile_pic']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $errors[] = "Only JPG, JPEG, PNG, GIF files allowed";
        } elseif ($_FILES['profile_pic']['size'] > 2 * 1024 * 1024) {
            $errors[] = "File size must be under 2MB";
        } else {
            $new_filename = 'user_' . getCurrentUserId() . '_' . time() . '.' . $ext;
            $upload_dir = '../uploads/';
            
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            
            if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $upload_dir . $new_filename)) {
                $stmt = $pdo->prepare("UPDATE users SET profile_pic = ? WHERE id = ?");
                $stmt->execute([$new_filename, getCurrentUserId()]);
                $success = "Profile picture updated!";
                $user['profile_pic'] = $new_filename;
            } else {
                $errors[] = "Failed to upload image";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>My Profile - ApexPlanet</title></head>
<body>
    <h2>My Profile</h2>
    <a href="../posts/index.php">Back to Posts</a> | 
    <a href="../auth/logout.php">Logout</a>
    <hr>

    <?php foreach ($errors as $error): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endforeach; ?>
    <?php if ($success): ?>
        <p style="color:green;"><?php echo $success; ?></p>
    <?php endif; ?>

    <!-- Profile Picture -->
    <div>
        <img src="../uploads/<?php echo htmlspecialchars($user['profile_pic']); ?>" 
             width="100" height="100" style="border-radius:50%;" 
             onerror="this.src='../uploads/default.png'">
        <form method="POST" enctype="multipart/form-data">
            <input type="file" name="profile_pic" accept="image/*">
            <button type="submit" name="upload_pic">Upload Photo</button>
        </form>
    </div>

    <!-- Edit Profile -->
    <h3>Edit Profile</h3>
    <form method="POST">
        <label>Username:</label> <?php echo htmlspecialchars($user['username']); ?><br><br>
        <label>Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required><br><br>
        <label>Full Name:</label>
        <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>"><br><br>
        <label>Phone:</label>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"><br><br>
        <label>Address:</label>
        <textarea name="address" rows="3"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea><br><br>
        <button type="submit" name="update_profile">Update Profile</button>
    </form>

    <!-- Change Password -->
    <h3>Change Password</h3>
    <form method="POST">
        <input type="password" name="current_password" placeholder="Current Password" required><br><br>
        <input type="password" name="new_password" placeholder="New Password" required><br><br>
        <input type="password" name="confirm_password" placeholder="Confirm New Password" required><br><br>
        <button type="submit" name="change_password">Change Password</button>
    </form>
</body>
</html>