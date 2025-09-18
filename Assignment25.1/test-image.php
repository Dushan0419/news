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

$sql = "SELECT featured_image FROM posts WHERE id = 1";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Featured Image</title>
<style>
    body { font-family: Arial, sans-serif; padding: 20px; }
    img { max-width: 100%; height: auto; display: block; margin-bottom: 20px; }
</style>
</head>
<body>
<h1>Featured Post Image</h1>

<?php
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $imagePath = $row['featured_image'];

    // Works whether DB has just filename or 'uploads/filename.jpg'
    echo '<img src="' . basename($imagePath) . '" alt="Featured Image">';
} else {
    echo "<p>No image found!</p>";
}

$conn->close();
?>
</body>
</html>
