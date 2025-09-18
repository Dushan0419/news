<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Check slug
if (!isset($_GET['slug'])) {
    die("Post not found.");
}

$slug = $_GET['slug'];
$pdo = getConnection();

// Fetch the post
$stmt = $pdo->prepare("
    SELECT p.*, c.name AS category_name, u.username AS author_name 
    FROM posts p 
    LEFT JOIN categories c ON p.category_id = c.id 
    LEFT JOIN users u ON p.author_id = u.id 
    WHERE p.slug = :slug
");
$stmt->execute(['slug' => $slug]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    die("Post not found.");
}

// Fetch categories for header/sidebar
$categories = getCategories();

// Fetch recent posts for sidebar
$recent_posts = getRecentPosts(5);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['title']); ?> - NewsHub</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <h1><a href="index.php">NewsHub</a></h1>
                </div>
                
                <nav class="main-nav">
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <?php foreach ($categories as $category): ?>
                        <li><a href="category.php?id=<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></a></li>
                        <?php endforeach; ?>
                        <li><a href="about.php">About</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </nav>
                
                <div class="header-actions">
                    <form class="search-form" method="GET" action="search.php">
                        <input type="text" name="q" placeholder="Search..." value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
                        <button type="submit">🔍</button>
                    </form>
                    
                    <div class="user-menu">
                        <?php if (isLoggedIn()): ?>
                            <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                            <?php if (hasPermission('editor')): ?>
                                <a href="admin/dashboard.php" class="btn btn-sm btn-primary">Admin</a>
                            <?php endif; ?>
                            <a href="auth/logout.php" class="btn btn-sm btn-secondary">Logout</a>
                        <?php else: ?>
                            <a href="auth/login.php" class="btn btn-sm btn-primary">Login</a>
                            <a href="auth/register.php" class="btn btn-sm btn-secondary">Register</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main">
        <div class="container">
            <div class="content-grid">
                <!-- Main Post -->
                <div class="main-content single-post">
                    <div class="post-header">
                        <div class="post-meta">
                            <span class="category"><?php echo htmlspecialchars($post['category_name'] ?? 'Uncategorized'); ?></span>
                            <span class="date"><?php echo formatDate($post['created_at']); ?></span>
                        </div>
                        <h1 class="post-title"><?php echo htmlspecialchars($post['title']); ?></h1>
                    </div>

                    <?php if (!empty($post['featured_image']) && file_exists('uploads/' . $post['featured_image'])): ?>
                    <div class="post-image">
                        <img src="uploads/<?php echo htmlspecialchars($post['featured_image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
                    </div>
                    <?php endif; ?>

                    <div class="post-content">
                        <?php echo $post['content']; ?>
                    </div>
                </div>

                <!-- Sidebar -->
                <aside class="sidebar">
                    <!-- Categories -->
                    <div class="widget">
                        <h3>Categories</h3>
                        <ul class="category-list">
                            <?php foreach ($categories as $category): ?>
                            <li>
                                <a href="category.php?id=<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <!-- Recent Posts -->
                    <div class="widget">
                        <h3>Recent Posts</h3>
                        <ul class="recent-posts">
                            <?php foreach ($recent_posts as $recent): ?>
                            <li>
                                <a href="post.php?slug=<?php echo $recent['slug']; ?>"><?php echo htmlspecialchars($recent['title']); ?></a>
                                <span class="recent-date"><?php echo formatDate($recent['created_at']); ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <!-- Newsletter -->
                    <div class="widget newsletter">
                        <h3>Newsletter</h3>
                        <p>Subscribe to get the latest news delivered to your inbox.</p>
                        <form class="newsletter-form">
                            <input type="email" placeholder="Your email address" required>
                            <button type="submit" class="btn btn-primary">Subscribe</button>
                        </form>
                    </div>
                </aside>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>NewsHub</h3>
                    <p>Your trusted source for the latest news and updates from around the world.</p>
                </div>
                
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about.php">About</a></li>
                        <li><a href="contact.php">Contact</a></li>
                        <li><a href="privacy.php">Privacy Policy</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Categories</h4>
                    <ul>
                        <?php foreach (array_slice($categories, 0, 5) as $category): ?>
                        <li><a href="category.php?id=<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Connect</h4>
                    <div class="social-links">
                        <a href="#" class="social-link">Facebook</a>
                        <a href="#" class="social-link">Twitter</a>
                        <a href="#" class="social-link">LinkedIn</a>
                        <a href="#" class="social-link">Instagram</a>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> NewsHub. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
