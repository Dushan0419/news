<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$query = isset($_GET['q']) ? trim($_GET['q']) : '';
$results = [];
$total_results = 0;

if (!empty($query)) {
    $results = searchPosts($query, 20);
    $total_results = count($results);
}

// Get categories for navigation
$categories = getCategories();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results<?php echo !empty($query) ? ' for "' . htmlspecialchars($query) . '"' : ''; ?> - News Website</title>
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
                        <input type="text" name="q" placeholder="Search..." value="<?php echo htmlspecialchars($query); ?>">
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
                <!-- Main Content Area -->
                <div class="main-content">
                    <div class="search-results">
                        <h1>Search Results</h1>
                        
                        <?php if (empty($query)): ?>
                        <p>Please enter a search term.</p>
                        <?php elseif ($total_results == 0): ?>
                        <p>No results found for "<?php echo htmlspecialchars($query); ?>". Try different keywords.</p>
                        <?php else: ?>
                        <p>Found <?php echo $total_results; ?> result<?php echo $total_results != 1 ? 's' : ''; ?> for "<?php echo htmlspecialchars($query); ?>"</p>
                        
                        <div class="search-results-list">
                            <?php foreach ($results as $post): ?>
                            <article class="search-result-item">
                                <h3 class="result-title">
                                    <a href="post.php?slug=<?php echo $post['slug']; ?>"><?php echo htmlspecialchars($post['title']); ?></a>
                                </h3>
                                
                                <div class="result-meta">
                                    <span class="category"><?php echo htmlspecialchars($post['category_name'] ?? 'Uncategorized'); ?></span>
                                    <span class="date"><?php echo formatDate($post['created_at']); ?></span>
                                    <span class="author">By <?php echo htmlspecialchars($post['author_name']); ?></span>
                                </div>
                                
                                <p class="result-excerpt">
                                    <?php echo htmlspecialchars($post['excerpt'] ?: truncateText(strip_tags($post['content']), 200)); ?>
                                </p>
                                
                                <a href="post.php?slug=<?php echo $post['slug']; ?>" class="read-more">Read More →</a>
                            </article>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Sidebar -->
                <aside class="sidebar">
                    <!-- Search Widget -->
                    <div class="widget">
                        <h3>Search</h3>
                        <form class="search-widget-form" method="GET" action="search.php">
                            <input type="text" name="q" placeholder="Search posts..." value="<?php echo htmlspecialchars($query); ?>">
                            <button type="submit" class="btn btn-primary">Search</button>
                        </form>
                    </div>

                    <!-- Categories -->
                    <div class="widget">
                        <h3>Categories</h3>
                        <ul class="category-list">
                            <?php foreach ($categories as $category): ?>
                            <li>
                                <a href="category.php?id=<?php echo $category['id']; ?>">
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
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
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> NewsHub. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>

