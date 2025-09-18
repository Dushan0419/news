<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Get current page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 6;

// Get posts
$posts = getPosts($page, $limit, 'published');
$total_posts = getTotalPosts('published');
$total_pages = ceil($total_posts / $limit);

// Get categories
$categories = getCategories();

// Get recent posts for sidebar
$recent_posts = getRecentPosts(5);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>News Website - Latest News & Updates</title>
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
                        <li><a href="index.php" class="active">Home</a></li>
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
                <!-- Main Content Area -->
                <div class="main-content">
                    <!-- Featured Post -->
                    <?php if (!empty($posts)): ?>
                    <section class="featured-post">
                        <?php $featured = $posts[0]; ?>
                        <article class="post-card featured">
                            <?php if ($featured['featured_image']): ?>
                            <div class="post-image">
                                <img src="uploads/<?php echo $featured['featured_image']; ?>" alt="<?php echo htmlspecialchars($featured['title']); ?>">
                            </div>
                            <?php endif; ?>
                            
                            <div class="post-content">
                                <div class="post-meta">
                                    <span class="category"><?php echo htmlspecialchars($featured['category_name'] ?? 'Uncategorized'); ?></span>
                                    <span class="date"><?php echo formatDate($featured['created_at']); ?></span>
                                </div>
                                
                                <h2 class="post-title">
                                    <a href="post.php?slug=<?php echo $featured['slug']; ?>"><?php echo htmlspecialchars($featured['title']); ?></a>
                                </h2>
                                
                                <p class="post-excerpt"><?php echo htmlspecialchars($featured['excerpt'] ?: truncateText(strip_tags($featured['content']), 200)); ?></p>
                                
                                <div class="post-footer">
                                    <span class="author">By <?php echo htmlspecialchars($featured['author_name']); ?></span>
                                    <a href="post.php?slug=<?php echo $featured['slug']; ?>" class="read-more">Read More →</a>
                                </div>
                            </div>
                        </article>
                    </section>
                    <?php endif; ?>

                    <!-- Posts Grid -->
                    <section class="posts-grid">
                        <h2>Latest News</h2>
                        <div class="posts">
                            <?php if (empty($posts)): ?>
                            <div class="no-posts">
                                <p>No posts found. Check back later for updates!</p>
                            </div>
                            <?php else: ?>
                            <?php foreach (array_slice($posts, 1) as $post): ?>
                            <article class="post-card">
                                <?php if ($post['featured_image']): ?>
                                <div class="post-image">
                                    <img src="uploads/<?php echo $post['featured_image']; ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
                                </div>
                                <?php endif; ?>
                                
                                <div class="post-content">
                                    <div class="post-meta">
                                        <span class="category"><?php echo htmlspecialchars($post['category_name'] ?? 'Uncategorized'); ?></span>
                                        <span class="date"><?php echo formatDate($post['created_at']); ?></span>
                                    </div>
                                    
                                    <h3 class="post-title">
                                        <a href="post.php?slug=<?php echo $post['slug']; ?>"><?php echo htmlspecialchars($post['title']); ?></a>
                                    </h3>
                                    
                                    <p class="post-excerpt"><?php echo htmlspecialchars($post['excerpt'] ?: truncateText(strip_tags($post['content']), 150)); ?></p>
                                    
                                    <div class="post-footer">
                                        <span class="author">By <?php echo htmlspecialchars($post['author_name']); ?></span>
                                        <a href="post.php?slug=<?php echo $post['slug']; ?>" class="read-more">Read More →</a>
                                    </div>
                                </div>
                            </article>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </section>

                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                        <a href="index.php?page=<?php echo $page - 1; ?>" class="btn btn-secondary">← Previous</a>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="index.php?page=<?php echo $i; ?>" class="btn <?php echo $i == $page ? 'btn-primary' : 'btn-secondary'; ?>"><?php echo $i; ?></a>
                        <?php endfor; ?>
                        
                        <?php if ($page < $total_pages): ?>
                        <a href="index.php?page=<?php echo $page + 1; ?>" class="btn btn-secondary">Next →</a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Sidebar -->
                <aside class="sidebar">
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

                    <!-- Recent Posts -->
                    <div class="widget">
                        <h3>Recent Posts</h3>
                        <ul class="recent-posts">
                            <?php foreach ($recent_posts as $recent): ?>
                            <li>
                                <a href="post.php?slug=<?php echo $recent['slug']; ?>">
                                    <?php echo htmlspecialchars($recent['title']); ?>
                                </a>
                                <span class="recent-date"><?php echo formatDate($recent['created_at']); ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <!-- Newsletter Signup -->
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

    <script src="assets/js/main.js"></script>
</body>
</html>

