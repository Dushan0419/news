<?php
// Script to help find the correct web server directory
echo "<h1>Web Server Directory Finder</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 40px; }
    .success { color: green; font-weight: bold; }
    .error { color: red; font-weight: bold; }
    .info { color: blue; }
    pre { background: #f4f4f4; padding: 10px; border-radius: 5px; }
</style>";

echo "<h2>Current File Location</h2>";
echo "<p><strong>This file is located at:</strong></p>";
echo "<pre>" . __FILE__ . "</pre>";

echo "<h2>Web Server Information</h2>";
echo "<p><strong>Document Root:</strong> " . $_SERVER['DOCUMENT_ROOT'] . "</p>";
echo "<p><strong>Server Name:</strong> " . $_SERVER['SERVER_NAME'] . "</p>";
echo "<p><strong>Server Port:</strong> " . $_SERVER['SERVER_PORT'] . "</p>";

echo "<h2>Common Web Server Directories</h2>";
$commonPaths = [
    'C:\\xampp\\htdocs\\',
    'C:\\wamp\\www\\',
    'C:\\wamp64\\www\\',
    'C:\\laragon\\www\\',
    'C:\\MAMP\\htdocs\\',
    'C:\\Program Files\\Apache Software Foundation\\Apache2.4\\htdocs\\',
    'C:\\Program Files (x86)\\Apache Software Foundation\\Apache2.4\\htdocs\\'
];

echo "<ul>";
foreach ($commonPaths as $path) {
    if (is_dir($path)) {
        echo "<li class='success'>✅ Found: $path</li>";
    } else {
        echo "<li class='error'>❌ Not found: $path</li>";
    }
}
echo "</ul>";

echo "<h2>Instructions</h2>";
echo "<ol>";
echo "<li>Copy all your website files to one of the directories marked with ✅ above</li>";
echo "<li>Create a folder called 'news-website' in that directory</li>";
echo "<li>Put all files inside the 'news-website' folder</li>";
echo "<li>Access via: http://localhost/news-website/</li>";
echo "</ol>";

echo "<h2>Quick Test</h2>";
echo "<p>If you can see this page, your web server is working!</p>";
echo "<p>Now you need to move the files to the correct location.</p>";

echo "<h2>File Structure Check</h2>";
echo "<p>Current directory contents:</p>";
echo "<pre>";
$files = scandir('.');
foreach ($files as $file) {
    if ($file != '.' && $file != '..') {
        echo $file . "\n";
    }
}
echo "</pre>";
?>

