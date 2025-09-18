<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !hasPermission('editor')) {
    redirect('../auth/login.php');
}

$pdo = getConnection();
$id = $_GET['id'] ?? null;

if (!$id) redirect("posts.php");

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) redirect("posts.php");

// Fetch categories
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $slug = strtolower(str_replace(' ', '-', $title));
    $content = $_POST['content'];
    $excerpt = $_POST['excerpt'];
    $status = $_POST['status'];
    $category_id = $_POST['category_id'];
    $image = $post['featured_image'];

    // Upload new image
    if (!empty($_FILES['featured_image']['name'])) {
        $image = time() . "_" . basename($_FILES['featured_image']['name']);
        move_uploaded_file($_FILES['featured_image']['tmp_name'], "../uploads/" . $image);
    }

    $stmt = $pdo->prepare("UPDATE posts SET title=?, slug=?, content=?, excerpt=?, featured_image=?, category_id=?, status=?, updated_at=NOW() WHERE id=?");
    $stmt->execute([$title, $slug, $content, $excerpt, $image, $category_id, $status, $id]);

    setMessage("Post updated successfully", "success");
    redirect("posts.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Post - Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<?php include 'includes/header.php'; ?>
<div class="admin-container">
    <div class="sidebar"><?php include 'includes/sidebar.php'; ?></div>
    <div class="main-content">
        <h1>Edit Post</h1>
        <form method="post" enctype="multipart/form-data">
            <label>Title</label>
            <input type="text" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required>
            
            <label>Excerpt</label>
            <textarea name="excerpt"><?php echo htmlspecialchars($post['excerpt']); ?></textarea>
            
            <label>Content</label>
            <textarea name="content" rows="6"><?php echo htmlspecialchars($post['content']); ?></textarea>
            
            <label>Category</label>
            <select name="category_id">
                <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat['id']; ?>" <?php if ($post['category_id'] == $cat['id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($cat['name']); ?>
                </option>
                <?php endforeach; ?>
            </select>
            
            <label>Status</label>
            <select name="status">
                <option value="draft" <?php if ($post['status'] === 'draft') echo 'selected'; ?>>Draft</option>
                <option value="published" <?php if ($post['status'] === 'published') echo 'selected'; ?>>Published</option>
            </select>
            
            <label>Featured Image</label>
            <input type="file" name="featured_image">
            <?php if ($post['featured_image']): ?>
                <p>Current: <img src="../uploads/<?php echo $post['featured_image']; ?>" width="120"></p>
            <?php endif; ?>
            
            <button type="submit" class="btn btn-primary">Update Post</button>
        </form>
    </div>
</div>
</body>
</html>
