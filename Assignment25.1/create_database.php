<?php
// Database creation script
echo "<h1>News Website - Database Setup</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 40px; }
    .success { color: green; font-weight: bold; }
    .error { color: red; font-weight: bold; }
    .info { color: blue; }
    pre { background: #f4f4f4; padding: 10px; border-radius: 5px; }
</style>";

// Database configuration (without database name for initial connection)
$host = 'localhost';
$username = 'root';
$password = ''; // Change this if you have a password
$database = 'news_website';

echo "<h2>Step 1: Testing MySQL Connection</h2>";

try {
    // Connect to MySQL without specifying database
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<span class='success'>✅ Connected to MySQL successfully</span><br>";
} catch (PDOException $e) {
    echo "<span class='error'>❌ MySQL connection failed: " . $e->getMessage() . "</span><br>";
    echo "<p>Please check your MySQL credentials and make sure MySQL is running.</p>";
    echo "<p>Common solutions:</p>";
    echo "<ul>";
    echo "<li>Make sure XAMPP/WAMP MySQL service is running</li>";
    echo "<li>Check if you have a MySQL password (update the script if needed)</li>";
    echo "<li>Verify MySQL is running on port 3306</li>";
    echo "</ul>";
    exit;
}

echo "<h2>Step 2: Creating Database</h2>";

try {
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<span class='success'>✅ Database '$database' created successfully</span><br>";
    
    // Select the database
    $pdo->exec("USE `$database`");
    echo "<span class='success'>✅ Connected to database '$database'</span><br>";
    
} catch (PDOException $e) {
    echo "<span class='error'>❌ Database creation failed: " . $e->getMessage() . "</span><br>";
    exit;
}

echo "<h2>Step 3: Creating Tables</h2>";

try {
    // Create users table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            user_level ENUM('admin', 'editor', 'author', 'subscriber') DEFAULT 'subscriber',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ");
    echo "<span class='success'>✅ Users table created</span><br>";
    
    // Create categories table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            slug VARCHAR(100) UNIQUE NOT NULL,
            description TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "<span class='success'>✅ Categories table created</span><br>";
    
    // Create posts table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS posts (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            slug VARCHAR(255) UNIQUE NOT NULL,
            content TEXT NOT NULL,
            excerpt TEXT,
            featured_image VARCHAR(255),
            category_id INT,
            author_id INT NOT NULL,
            status ENUM('draft', 'published', 'archived') DEFAULT 'draft',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
            FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
        )
    ");
    echo "<span class='success'>✅ Posts table created</span><br>";
    
    // Create comments table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS comments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            post_id INT NOT NULL,
            author_name VARCHAR(100) NOT NULL,
            author_email VARCHAR(100) NOT NULL,
            content TEXT NOT NULL,
            status ENUM('pending', 'approved', 'spam') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
        )
    ");
    echo "<span class='success'>✅ Comments table created</span><br>";
    
} catch (PDOException $e) {
    echo "<span class='error'>❌ Table creation failed: " . $e->getMessage() . "</span><br>";
    exit;
}

echo "<h2>Step 4: Inserting Default Data</h2>";

try {
    // Insert default admin user
    $adminExists = $pdo->query("SELECT COUNT(*) FROM users WHERE user_level = 'admin'")->fetchColumn();
    if ($adminExists == 0) {
        $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $pdo->exec("
            INSERT INTO users (username, email, password, user_level) 
            VALUES ('admin', 'admin@news.com', '$hashedPassword', 'admin')
        ");
        echo "<span class='success'>✅ Default admin user created</span><br>";
    } else {
        echo "<span class='success'>✅ Admin user already exists</span><br>";
    }
    
    // Insert default categories
    $categories = ['Technology', 'Business', 'Sports', 'Health', 'Entertainment'];
    foreach ($categories as $category) {
        $slug = strtolower(str_replace(' ', '-', $category));
        $pdo->exec("
            INSERT IGNORE INTO categories (name, slug, description) 
            VALUES ('$category', '$slug', 'Latest news about $category')
        ");
    }
    echo "<span class='success'>✅ Default categories created</span><br>";
    
    // Create sample posts
    $samplePosts = [
        [
            'title' => 'Welcome to NewsHub - Your Complete News Website',
            'content' => 'Welcome to NewsHub! This is a complete news website built with PHP and MySQL. You can create, edit, and manage posts through the admin panel. The website features user authentication, content management, and a responsive design that works on all devices.

Key Features:
- Admin dashboard with statistics
- Post management with featured images
- User management with different permission levels
- Category organization
- Comment moderation system
- Search functionality
- Responsive design

To get started, login to the admin panel using the default credentials and start creating your content!',
            'excerpt' => 'Welcome to your new news website! This complete CMS includes admin features, user management, and responsive design.',
            'category_id' => 1,
            'status' => 'published'
        ],
        [
            'title' => 'Getting Started with Your News Website',
            'content' => 'Here\'s how to get started with your new news website:

1. **Admin Panel Access**: Login with admin credentials to access the dashboard
2. **Create Posts**: Add new articles with titles, content, and featured images
3. **Manage Categories**: Organize your content with different categories
4. **User Management**: Add new users with different permission levels
5. **Comment Moderation**: Approve or moderate user comments
6. **Customize Design**: Modify the CSS files to match your brand

The admin panel provides a complete content management system where you can control every aspect of your website. You can create drafts, schedule posts, and manage your content efficiently.',
            'excerpt' => 'Learn how to use your new website effectively with this comprehensive guide.',
            'category_id' => 2,
            'status' => 'published'
        ],
        [
            'title' => 'Technology Trends in 2024',
            'content' => 'The technology landscape continues to evolve rapidly in 2024. Here are some key trends to watch:

**Artificial Intelligence**: AI continues to transform industries with more sophisticated applications in healthcare, finance, and education.

**Cloud Computing**: Organizations are increasingly moving to cloud-based solutions for better scalability and cost efficiency.

**Cybersecurity**: With the rise in cyber threats, cybersecurity has become a top priority for businesses of all sizes.

**Internet of Things (IoT)**: Connected devices are becoming more prevalent, creating new opportunities and challenges.

**Sustainable Technology**: Green tech solutions are gaining momentum as companies focus on environmental responsibility.

These trends are shaping the future of technology and will continue to influence how we work and live.',
            'excerpt' => 'Explore the latest technology trends that are shaping 2024 and beyond.',
            'category_id' => 1,
            'status' => 'published'
        ]
    ];
    
    foreach ($samplePosts as $post) {
        $slug = strtolower(preg_replace('/[^a-z0-9]+/', '-', $post['title']));
        $slug = trim($slug, '-');
        
        // Check if slug already exists
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE slug = ?");
        $stmt->execute([$slug]);
        $slugExists = $stmt->fetchColumn();
        
        if ($slugExists > 0) {
            $slug .= '-' . time();
        }
        
        $stmt = $pdo->prepare("
            INSERT INTO posts (title, slug, content, excerpt, category_id, author_id, status) 
            VALUES (?, ?, ?, ?, ?, 1, ?)
        ");
        $stmt->execute([$post['title'], $slug, $post['content'], $post['excerpt'], $post['category_id'], $post['status']]);
    }
    echo "<span class='success'>✅ Sample posts created</span><br>";
    
} catch (PDOException $e) {
    echo "<span class='error'>❌ Data insertion failed: " . $e->getMessage() . "</span><br>";
    exit;
}

echo "<h2>Step 5: Final Verification</h2>";

try {
    // Check table counts
    $tables = ['users', 'categories', 'posts', 'comments'];
    foreach ($tables as $table) {
        $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
        $count = $stmt->fetchColumn();
        echo "<span class='info'>📊 $table: $count records</span><br>";
    }
    
    echo "<span class='success'>✅ Database setup completed successfully!</span><br>";
    
} catch (PDOException $e) {
    echo "<span class='error'>❌ Verification failed: " . $e->getMessage() . "</span><br>";
}

echo "<h2>🎉 Setup Complete!</h2>";
echo "<p>Your database has been created and populated with sample data.</p>";
echo "<p><strong>Next steps:</strong></p>";
echo "<ol>";
echo "<li>Make sure your <code>config/database.php</code> has the correct credentials</li>";
echo "<li>Visit <a href='index.php'>Homepage</a> to see your website</li>";
echo "<li>Login to <a href='admin/dashboard.php'>Admin Panel</a> to manage content</li>";
echo "</ol>";

echo "<p><strong>Default Admin Login:</strong></p>";
echo "<ul>";
echo "<li>Username: <code>admin</code></li>";
echo "<li>Password: <code>admin123</code></li>";
echo "</ul>";

echo "<p><strong>⚠️ Important:</strong> Please change the default password after first login!</p>";

echo "<hr>";
echo "<p><em>Database setup completed at: " . date('Y-m-d H:i:s') . "</em></p>";
?>

