<?php
// Simple test file to verify web server is working
echo "<h1>News Website - Connection Test</h1>";
echo "<p>✅ PHP is working!</p>";
echo "<p>✅ Web server is working!</p>";
echo "<p>Current time: " . date('Y-m-d H:i:s') . "</p>";
echo "<p>PHP Version: " . phpversion() . "</p>";

// Test if we can access the config file
if (file_exists('config/database.php')) {
    echo "<p>✅ Database config file found</p>";
} else {
    echo "<p>❌ Database config file not found</p>";
}

// Test if we can access the main index file
if (file_exists('index.php')) {
    echo "<p>✅ Main index file found</p>";
} else {
    echo "<p>❌ Main index file not found</p>";
}

echo "<hr>";
echo "<h2>Next Steps:</h2>";
echo "<ol>";
echo "<li>If you see this page, your web server is working</li>";
echo "<li>Make sure all files are in the correct directory</li>";
echo "<li>Try accessing: <a href='create_database.php'>create_database.php</a></li>";
echo "<li>Then try: <a href='index.php'>index.php</a></li>";
echo "</ol>";

echo "<h2>Directory Contents:</h2>";
echo "<pre>";
$files = scandir('.');
foreach ($files as $file) {
    if ($file != '.' && $file != '..') {
        echo $file . "\n";
    }
}
echo "</pre>";
?>

