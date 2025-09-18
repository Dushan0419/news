<?php
// Redirect helper to access the correct URLs
echo "<h1>News Website - URL Helper</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 40px; }
    .btn { display: inline-block; padding: 10px 20px; margin: 5px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; }
    .btn:hover { background: #0056b3; }
    .info { background: #d1ecf1; padding: 15px; border-radius: 5px; margin: 20px 0; }
</style>";

echo "<div class='info'>";
echo "<h2>📁 Your files are in: " . __DIR__ . "</h2>";
echo "<p>Use these correct URLs to access your website:</p>";
echo "</div>";

echo "<h2>🔗 Quick Access Links</h2>";
echo "<a href='create_database.php' class='btn'>🗄️ Setup Database</a>";
echo "<a href='index.php' class='btn'>🏠 Homepage</a>";
echo "<a href='admin/dashboard.php' class='btn'>⚙️ Admin Panel</a>";
echo "<a href='auth/login.php' class='btn'>🔐 Login</a>";

echo "<h2>📋 Step-by-Step Instructions</h2>";
echo "<ol>";
echo "<li><strong>First:</strong> Click 'Setup Database' to create the database</li>";
echo "<li><strong>Then:</strong> Click 'Homepage' to see your website</li>";
echo "<li><strong>Admin:</strong> Click 'Admin Panel' to manage content</li>";
echo "<li><strong>Login:</strong> Use username 'admin' and password 'admin123'</li>";
echo "</ol>";

echo "<h2>🌐 Direct URLs</h2>";
echo "<p>Copy and paste these URLs in your browser:</p>";
echo "<ul>";
echo "<li><code>http://localhost/Assignment25.1/create_database.php</code></li>";
echo "<li><code>http://localhost/Assignment25.1/index.php</code></li>";
echo "<li><code>http://localhost/Assignment25.1/admin/dashboard.php</code></li>";
echo "</ul>";

echo "<h2>✅ Current Status</h2>";
echo "<p>✅ Web server is working</p>";
echo "<p>✅ PHP is working</p>";
echo "<p>✅ Files are in correct location</p>";
echo "<p>⏳ Database needs to be created</p>";
?>
