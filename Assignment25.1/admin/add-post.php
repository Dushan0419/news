<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

// 1. Validate post ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid article.");
}
$id = (int) $_GET['id'];

// 2. Fetch article
$pdo = getConnection();
$stmt = $pdo->prepare("SELECT p.*, u.username as author_name, c.name as category_name 
                       FROM posts p
                       LEFT JOIN users u ON p.author_id = u.id
                       LEFT JOIN categories c ON p.category_id = c.id
                       WHERE p.id = :id LIMIT 1");
$stmt->execute(['id' => $id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    die("Article not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($post['title']); ?> - News Website</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="container my-5">
    <article>
        <h1 class="mb-3"><?= htmlspecialchars($post['title']); ?></h1>
        <p class="text-muted">
            By <?= htmlspecialchars($post['author_name']); ?> 
            | <?= formatDate($post['created_at']); ?> 
            | Category: <?= htmlspecialchars($post['category_name'] ?? 'Uncategorized'); ?>
        </p>
        <?php if (!empty($post['featured_image'])): ?>
            <img src="<?= htmlspecialchars($post['featured_image']); ?>" 
                 alt="<?= htmlspecialchars($post['title']); ?>" 
                 class="img-fluid rounded mb-4">
        <?php endif; ?>
        <div class="content">
            <?= nl2br(htmlspecialchars($post['content'])); ?>
        </div>
    </article>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
