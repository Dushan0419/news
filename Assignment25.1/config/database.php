<?php
// Database configuration
$config = [
    'host' => 'localhost',
    'dbname' => 'news_website',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4'
];

// Create database connection
function getConnection() {
    global $config;
    try {
        $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";
        $pdo = new PDO($dsn, $config['username'], $config['password']);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch(PDOException $e) {
        if ($e->getCode() == 1049) {
            die("
            <div style='font-family: Arial, sans-serif; margin: 40px; padding: 20px; border: 2px solid #dc3545; border-radius: 8px; background: #f8d7da;'>
                <h2 style='color: #721c24;'>Database Not Found</h2>
                <p style='color: #721c24;'><strong>Error:</strong> Database '{$config['dbname']}' does not exist.</p>
                <p style='color: #721c24;'><strong>Solution:</strong> Please run the database setup script first.</p>
                <ol style='color: #721c24;'>
                    <li>Go to: <a href='create_database.php' style='color: #007bff;'>create_database.php</a></li>
                    <li>This will create the database and all necessary tables</li>
                    <li>Then return to this page</li>
                </ol>
                <p style='color: #721c24;'><strong>Alternative:</strong> Create the database manually in phpMyAdmin and name it '{$config['dbname']}'</p>
            </div>
            ");
        } else {
            die("
            <div style='font-family: Arial, sans-serif; margin: 40px; padding: 20px; border: 2px solid #dc3545; border-radius: 8px; background: #f8d7da;'>
                <h2 style='color: #721c24;'>Database Connection Failed</h2>
                <p style='color: #721c24;'><strong>Error:</strong> " . $e->getMessage() . "</p>
                <p style='color: #721c24;'>Please check your database configuration in config/database.php</p>
            </div>
            ");
        }
    }
}

// Initialize database tables
function initDatabase() {
    $pdo = getConnection();
    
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
    
    // Insert default admin user
    $adminExists = $pdo->query("SELECT COUNT(*) FROM users WHERE user_level = 'admin'")->fetchColumn();
    if ($adminExists == 0) {
        $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $pdo->exec("
            INSERT INTO users (username, email, password, user_level) 
            VALUES ('admin', 'admin@news.com', '$hashedPassword', 'admin')
        ");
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
}

// Initialize database on first run
initDatabase();
?>
