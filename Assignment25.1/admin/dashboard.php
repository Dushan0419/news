<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Only admin can view dashboard
if (!isLoggedIn() || $_SESSION['user_level'] !== 'admin') {
    redirect('../auth/login.php');
}

$pdo = getConnection();

// Dashboard statistics
$stats = [];

// Total posts
$stats['total_posts'] = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();

// Published posts
$stats['published_posts'] = $pdo->query("SELECT COUNT(*) FROM posts WHERE status='published'")->fetchColumn();

// Draft posts
$stats['draft_posts'] = $pdo->query("SELECT COUNT(*) FROM posts WHERE status='draft'")->fetchColumn();

// Total users
$stats['total_users'] = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

// Total categories
$stats['total_categories'] = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();

// Recent posts
$recent_posts = getPosts(1, 5, 'published');

// Recent users
$recent_users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - News Website</title>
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
            <div class="dashboard-header">
                <h1>Dashboard</h1>
                <p>Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
            </div>
            
            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card"><div class="stat-icon">📝</div><div class="stat-content"><h3><?php echo $stats['total_posts']; ?></h3><p>Total Posts</p></div></div>
                <div class="stat-card"><div class="stat-icon">✅</div><div class="stat-content"><h3><?php echo $stats['published_posts']; ?></h3><p>Published</p></div></div>
                <div class="stat-card"><div class="stat-icon">📄</div><div class="stat-content"><h3><?php echo $stats['draft_posts']; ?></h3><p>Drafts</p></div></div>
                <div class="stat-card"><div class="stat-icon">👥</div><div class="stat-content"><h3><?php echo $stats['total_users']; ?></h3><p>Users</p></div></div>
                <div class="stat-card"><div class="stat-icon">📂</div><div class="stat-content"><h3><?php echo $stats['total_categories']; ?></h3><p>Categories</p></div></div>
            </div>
            
            <!-- Recent Posts and Users -->
            <div class="dashboard-content">
                <div class="dashboard-section">
                    <h2>Recent Posts</h2>
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr><th>Title</th><th>Author</th><th>Category</th><th>Status</th><th>Date</th><th>Actions</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_posts as $post): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($post['title']); ?></td>
                                    <td><?php echo htmlspecialchars($post['author_name']); ?></td>
                                    <td><?php echo htmlspecialchars($post['category_name'] ?? 'Uncategorized'); ?></td>
                                    <td><span class="status status-<?php echo $post['status']; ?>"><?php echo ucfirst($post['status']); ?></span></td>
                                    <td><?php echo formatDate($post['created_at']); ?></td>
                                    <td>
                                        <a href="edit-post.php?id=<?php echo $post['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                        <a href="delete-post.php?id=<?php echo $post['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="dashboard-section">
                    <h2>Recent Users</h2>
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr><th>Username</th><th>Email</th><th>Level</th><th>Joined</th><th>Actions</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_users as $user): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><span class="user-level level-<?php echo $user['user_level']; ?>"><?php echo ucfirst($user['user_level']); ?></span></td>
                                    <td><?php echo formatDate($user['created_at']); ?></td>
                                    <td>
                                        <a href="edit-user.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                        <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                        <a href="delete-user.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
