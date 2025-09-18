<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Check if user is logged in and has admin permissions
if (!isLoggedIn() || !hasPermission('admin')) {
    redirect('../auth/login.php');
}

$pdo = getConnection();

// Get user ID
$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$user_id) {
    redirect('users.php');
}

// Get user data
$user = getUserById($user_id);

if (!$user) {
    redirect('users.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitizeInput($_POST['username']);
    $email = sanitizeInput($_POST['email']);
    $user_level = $_POST['user_level'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($username) || empty($email)) {
        $error = 'Username and email are required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format';
    } elseif (!in_array($user_level, ['admin', 'editor', 'author', 'subscriber'])) {
        $error = 'Invalid user level';
    } else {
        // Check if username or email already exists (excluding current user)
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE (username = ? OR email = ?) AND id != ?");
        $stmt->execute([$username, $email, $user_id]);
        $exists = $stmt->fetchColumn();
        
        if ($exists > 0) {
            $error = 'Username or email already exists';
        } else {
            // Update user
            if (!empty($password)) {
                // Password is being changed
                if ($password !== $confirm_password) {
                    $error = 'Passwords do not match';
                } elseif (strlen($password) < 6) {
                    $error = 'Password must be at least 6 characters long';
                } else {
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, password = ?, user_level = ? WHERE id = ?");
                    $stmt->execute([$username, $email, $hashedPassword, $user_level, $user_id]);
                }
            } else {
                // No password change
                $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, user_level = ? WHERE id = ?");
                $stmt->execute([$username, $email, $user_level, $user_id]);
            }
            
            if (empty($error)) {
                if ($stmt->rowCount() > 0) {
                    setMessage('User updated successfully', 'success');
                    redirect('users.php');
                } else {
                    $error = 'No changes made';
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Admin - News Website</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <div class="sidebar">
            <?php include 'includes/sidebar.php'; ?>
        </div>
        
        <div class="main-content">
            <div class="page-header">
                <h1>Edit User</h1>
                <a href="users.php" class="btn btn-secondary">← Back to Users</a>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" class="user-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="username">Username *</label>
                        <input type="text" id="username" name="username" required value="<?php echo htmlspecialchars($user['username']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($user['email']); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="user_level">User Level *</label>
                    <select id="user_level" name="user_level" required>
                        <option value="subscriber" <?php echo ($user['user_level'] == 'subscriber') ? 'selected' : ''; ?>>Subscriber</option>
                        <option value="author" <?php echo ($user['user_level'] == 'author') ? 'selected' : ''; ?>>Author</option>
                        <option value="editor" <?php echo ($user['user_level'] == 'editor') ? 'selected' : ''; ?>>Editor</option>
                        <option value="admin" <?php echo ($user['user_level'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                    </select>
                    <small>
                        <strong>Subscriber:</strong> Can view content only<br>
                        <strong>Author:</strong> Can create and edit their own posts<br>
                        <strong>Editor:</strong> Can create, edit, and manage all posts<br>
                        <strong>Admin:</strong> Full access to all features
                    </small>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="password">New Password</label>
                        <input type="password" id="password" name="password">
                        <small>Leave blank to keep current password</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirm New Password</label>
                        <input type="password" id="confirm_password" name="confirm_password">
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update User</button>
                    <a href="users.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
    
    <script src="../assets/js/admin.js"></script>
</body>
</html>

