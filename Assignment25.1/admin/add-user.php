<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Check if user is logged in and has admin permissions
if (!isLoggedIn() || !hasPermission('admin')) {
    redirect('../auth/login.php');
}

$pdo = getConnection();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitizeInput($_POST['username']);
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $user_level = $_POST['user_level'];
    
    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'Please fill in all fields';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format';
    } elseif (!in_array($user_level, ['admin', 'editor', 'author', 'subscriber'])) {
        $error = 'Invalid user level';
    } else {
        // Check if username or email already exists
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        $exists = $stmt->fetchColumn();
        
        if ($exists > 0) {
            $error = 'Username or email already exists';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, user_level) VALUES (?, ?, ?, ?)");
            
            if ($stmt->execute([$username, $email, $hashedPassword, $user_level])) {
                setMessage('User created successfully', 'success');
                redirect('users.php');
            } else {
                $error = 'Failed to create user';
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
    <title>Add User - Admin - News Website</title>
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
                <h1>Add New User</h1>
                <a href="users.php" class="btn btn-secondary">← Back to Users</a>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" class="user-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="username">Username *</label>
                        <input type="text" id="username" name="username" required value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Password *</label>
                        <input type="password" id="password" name="password" required>
                        <small>Minimum 6 characters</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password *</label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="user_level">User Level *</label>
                    <select id="user_level" name="user_level" required>
                        <option value="">Select User Level</option>
                        <option value="subscriber" <?php echo (isset($_POST['user_level']) && $_POST['user_level'] == 'subscriber') ? 'selected' : ''; ?>>Subscriber</option>
                        <option value="author" <?php echo (isset($_POST['user_level']) && $_POST['user_level'] == 'author') ? 'selected' : ''; ?>>Author</option>
                        <option value="editor" <?php echo (isset($_POST['user_level']) && $_POST['user_level'] == 'editor') ? 'selected' : ''; ?>>Editor</option>
                        <option value="admin" <?php echo (isset($_POST['user_level']) && $_POST['user_level'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                    </select>
                    <small>
                        <strong>Subscriber:</strong> Can view content only<br>
                        <strong>Author:</strong> Can create and edit their own posts<br>
                        <strong>Editor:</strong> Can create, edit, and manage all posts<br>
                        <strong>Admin:</strong> Full access to all features
                    </small>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Create User</button>
                    <a href="users.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
    
    <script src="../assets/js/admin.js"></script>
</body>
</html>

