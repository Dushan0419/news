<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../includes/functions.php';

// Redirect if not logged in or not editor/admin
if (!isLoggedIn() || !hasPermission('editor')) {
    redirect('../../auth/login.php');
}

// Get message
$message = getMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Admin - NewsHub</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
</head>
<body>
<header class="admin-header">
    <div class="container">
        <h1>NewsHub Admin</h1>
        <nav class="admin-nav">
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="posts.php">Posts</a></li>
                <li><a href="categories.php">Categories</a></li>
                <li><a href="users.php">Users</a></li>
                <li><a href="../../auth/logout.php">Logout</a></li>
            </ul>
        </nav>
    </div>
</header>

<?php if ($message): ?>
<div class="alert alert-<?php echo $message['type']; ?> alert-dismissible">
    <?php echo $message['message']; ?>
    <button type="button" class="close" onclick="this.parentElement.style.display='none'">&times;</button>
</div>
<?php endif; ?>

<main class="admin-main container">
