<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database connection
require_once __DIR__ . '/../config/database.php'; // Adjust path if needed

// ========================
// Utility functions
// ========================

// Sanitize input data
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Generate URL slug from title
function generateSlug($title) {
    $slug = strtolower($title);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');
    return $slug;
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Check user permission level
function hasPermission($requiredLevel) {
    if (!isLoggedIn()) return false;

    $levels = ['subscriber' => 1, 'author' => 2, 'editor' => 3, 'admin' => 4];
    
    // Fix undefined array key warning
    $userLevel = (isset($_SESSION['user_level']) && $_SESSION['user_level'] != '') ? $_SESSION['user_level'] : 'subscriber';

    return $levels[$userLevel] >= $levels[$requiredLevel];
}

// Redirect function
function redirect($url) {
    header("Location: $url");
    exit();
}

// Display success/error messages
function setMessage($message, $type = 'success') {
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
}

function getMessage() {
    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message'];
        $type = $_SESSION['message_type'] ?? 'success';
        unset($_SESSION['message'], $_SESSION['message_type']);
        return ['message' => $message, 'type' => $type];
    }
    return null;
}

// Format date
function formatDate($date) {
    return date('F j, Y', strtotime($date));
}

// Truncate text
function truncateText($text, $length = 150) {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}

// Upload file
function uploadFile($file, $uploadDir = 'uploads/') {
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $maxSize = 5 * 1024 * 1024; // 5MB

    if (!in_array($file['type'], $allowedTypes)) {
        return ['success' => false, 'message' => 'Invalid file type'];
    }

    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'File too large'];
    }

    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '.' . $extension;
    $filepath = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'filename' => $filename, 'filepath' => $filepath];
    }

    return ['success' => false, 'message' => 'Upload failed'];
}

// ========================
// Database-related functions
// ========================

// Get user by ID
function getUserById($id) {
    $pdo = getConnection();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get all categories
function getCategories() {
    $pdo = getConnection();
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get category by ID
function getCategoryById($id) {
    $pdo = getConnection();
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get posts with pagination
function getPosts($page = 1, $limit = 10, $status = 'published') {
    $pdo = getConnection();
    $offset = ($page - 1) * $limit;

    $sql = "SELECT p.*, u.username as author_name, c.name as category_name 
            FROM posts p 
            LEFT JOIN users u ON p.author_id = u.id 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.status = ? 
            ORDER BY p.created_at DESC 
            LIMIT $limit OFFSET $offset";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$status]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get post by ID
function getPostById($id) {
    $pdo = getConnection();
    $stmt = $pdo->prepare("
        SELECT p.*, u.username as author_name, c.name as category_name 
        FROM posts p 
        LEFT JOIN users u ON p.author_id = u.id 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.id = ?
    ");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get post by slug
function getPostBySlug($slug) {
    $pdo = getConnection();
    $stmt = $pdo->prepare("
        SELECT p.*, u.username as author_name, c.name as category_name 
        FROM posts p 
        LEFT JOIN users u ON p.author_id = u.id 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.slug = ? AND p.status = 'published'
    ");
    $stmt->execute([$slug]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get total posts count
function getTotalPosts($status = 'published') {
    $pdo = getConnection();
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE status = ?");
    $stmt->execute([$status]);
    return $stmt->fetchColumn();
}

// Get recent posts
function getRecentPosts($limit = 5) {
    $pdo = getConnection();
    $stmt = $pdo->prepare("
        SELECT p.*, u.username as author_name, c.name as category_name 
        FROM posts p 
        LEFT JOIN users u ON p.author_id = u.id 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.status = 'published' 
        ORDER BY p.created_at DESC 
        LIMIT $limit
    ");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get posts by category
function getPostsByCategory($categoryId, $limit = 10) {
    $pdo = getConnection();
    $stmt = $pdo->prepare("
        SELECT p.*, u.username as author_name, c.name as category_name 
        FROM posts p 
        LEFT JOIN users u ON p.author_id = u.id 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.category_id = ? AND p.status = 'published' 
        ORDER BY p.created_at DESC 
        LIMIT $limit
    ");
    $stmt->execute([$categoryId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Search posts
function searchPosts($query, $limit = 10) {
    $pdo = getConnection();
    $searchTerm = "%$query%";
    $stmt = $pdo->prepare("
        SELECT p.*, u.username as author_name, c.name as category_name 
        FROM posts p 
        LEFT JOIN users u ON p.author_id = u.id 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.status = 'published' 
        AND (p.title LIKE ? OR p.content LIKE ? OR p.excerpt LIKE ?) 
        ORDER BY p.created_at DESC 
        LIMIT $limit
    ");
    $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
