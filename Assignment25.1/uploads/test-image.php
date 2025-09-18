<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "news_website";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all posts
$sql = "SELECT featured_image, title FROM posts ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Posts Gallery</title>
<style>
body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
h1 { text-align: center; margin-bottom: 30px; }
.gallery { display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; }
.post { width: calc(33.333% - 20px); background: #fff; padding: 10px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
.post img { width: 100%; height: auto; display: block; border-radius: 8px; }
.post-title { text-align: center; margin-top: 10px; font-weight: bold; }
.placeholder { text-align: center; color: #888; font-style: italic; margin-top: 10px; }
@media(max-width: 768px) { .post { width: calc(50% - 20px); } }
@media(max-width: 480px) { .post { width: 100%; } }
</style>
</head>
<body>

<h1>Posts Gallery</h1>

<div class="gallery">
<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Clean filename
        $imageFile = $row['featured_image'] ?? '';  // NULL or empty check
        $imageFile = trim($imageFile);             // remove spaces
        $imageFile = basename($imageFile);        // remove folder prefix

        $title = htmlspecialchars($row['title']);

        echo '<div class="post">';

        // Display image if it exists
        if ($imageFile && file_exists($imageFile)) {
            echo '<img src="' . $imageFile . '" alt="' . $title . '">';
        } else {
            echo '<div class="placeholder">No image available</div>';
        }

        echo '<div class="post-title">' . $title . '</div>';
        echo '</div>';
    }
} else {
    echo "<p>No posts found!</p>";
}

$conn->close();
?>
</div>

</body>
</html>
