<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Fetch categories for header navigation
$categories = getCategories();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - NewsHub</title>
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
                        <li><a href="about.php" class="active">About</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </nav>
                
                <div class="header-actions">
                    <form class="search-form" method="GET" action="search.php">
                        <input type="text" name="q" placeholder="Search...">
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

    <!-- Main About Page -->
    <main class="about-page">
        <!-- Hero Section -->
        <section class="hero">
            <div class="container">
                <h1>About Our News Website</h1>
                <p>Delivering timely, accurate, and engaging news from around the globe.</p>
            </div>
        </section>

        <!-- Who We Are -->
        <section class="who-we-are container">
            <h2>Who We Are</h2>
            <p>Our news website is dedicated to delivering reliable, up-to-date information. From technology and business to sports and entertainment, we cover stories that matter to our readers worldwide.</p>
        </section>

        <!-- Mission -->
        <section class="mission container">
            <h2>Our Mission</h2>
            <p>To inform, educate, and entertain our readers by providing high-quality journalism and insightful articles with a global perspective.</p>
        </section>

        <!-- Team -->
        <section class="team container">
            <h2>Meet Our Team</h2>
            <div class="team-grid">
                <div class="team-member">
                    <img src="uploads/team 01.jpg" alt="Kalana Perera">
                    <h3>Dushan De Silva</h3>
                    <p>Editor-in-Chief</p>
                </div>
                <div class="team-member">
                    <img src="uploads/dushani.jpg" alt="Nadeesha Silva">
                    <h3>Nadeesha Silva</h3>
                    <p>Senior Reporter</p>
                </div>
                <div class="team-member">
                    <img src="uploads/kamal.jpg" alt="Dushan Fernando">
                    <h3>Arun Fernando</h3>
                    <p>Content Manager</p>
                </div>
            </div>
        </section>

        <!-- Stats -->
        <section class="stats container">
            <div class="stats-grid">
                <div class="stat">
                    <h3>500+</h3>
                    <p>Articles Published</p>
                </div>
                <div class="stat">
                    <h3>10k+</h3>
                    <p>Subscribers</p>
                </div>
                <div class="stat">
                    <h3>5</h3>
                    <p>Years of Excellence</p>
                </div>
            </div>
        </section>

        <!-- Contact -->
        <section class="contact container">
            <h2>Contact Us</h2>
            <p>Questions or suggestions? Reach out at <a href="mailto:info@newswebsite.com">info@newswebsite.com</a></p>
        </section>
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
