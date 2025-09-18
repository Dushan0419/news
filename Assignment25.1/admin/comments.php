<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Check if user is logged in and has editor permissions
if (!isLoggedIn() || !hasPermission('editor')) {
    redirect('../auth/login.php');
}

$pdo = getConnection();

// Handle comment status changes
if (isset($_GET['approve']) && is_numeric($_GET['approve'])) {
    $commentId = $_GET['approve'];
    $stmt = $pdo->prepare("UPDATE comments SET status = 'approved' WHERE id = ?");
    if ($stmt->execute([$commentId])) {
        setMessage('Comment approved successfully', 'success');
    } else {
        setMessage('Failed to approve comment', 'error');
    }
    redirect('comments.php');
}

if (isset($_GET['spam']) && is_numeric($_GET['spam'])) {
    $commentId = $_GET['spam'];
    $stmt = $pdo->prepare("UPDATE comments SET status = 'spam' WHERE id = ?");
    if ($stmt->execute([$commentId])) {
        setMessage('Comment marked as spam', 'success');
    } else {
        setMessage('Failed to mark comment as spam', 'error');
    }
    redirect('comments.php');
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $commentId = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM comments WHERE id = ?");
    if ($stmt->execute([$commentId])) {
        setMessage('Comment deleted successfully', 'success');
    } else {
        setMessage('Failed to delete comment', 'error');
    }
    redirect('comments.php');
}

// Get filter
$filter = $_GET['filter'] ?? 'all';

// Build query based on filter
$whereClause = '';
$params = [];

switch ($filter) {
    case 'pending':
        $whereClause = "WHERE c.status = 'pending'";
        break;
    case 'approved':
        $whereClause = "WHERE c.status = 'approved'";
        break;
    case 'spam':
        $whereClause = "WHERE c.status = 'spam'";
        break;
    default:
        $whereClause = '';
}

// Get current page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

// Get comments with pagination
$sql = "SELECT c.*, p.title as post_title, p.slug as post_slug 
        FROM comments c 
        LEFT JOIN posts p ON c.post_id = p.id 
        $whereClause 
        ORDER BY c.created_at DESC 
        LIMIT $limit OFFSET $offset";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get total comments for pagination
$countSql = "SELECT COUNT(*) FROM comments c $whereClause";
$stmt = $pdo->prepare($countSql);
$stmt->execute($params);
$total_comments = $stmt->fetchColumn();
$total_pages = ceil($total_comments / $limit);

// Get comment statistics
$stats = [];
$stmt = $pdo->query("SELECT COUNT(*) FROM comments WHERE status = 'pending'");
$stats['pending'] = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM comments WHERE status = 'approved'");
$stats['approved'] = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM comments WHERE status = 'spam'");
$stats['spam'] = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM comments");
$stats['total'] = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comments - Admin - News Website</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <div class="sidebar">
            <?php include 'includes/sidebar.php'; ?>
        </div>
        
        <div class="main-content">
            <div class="page-header">
                <h1>Comments</h1>
                <div class="comment-filters">
                    <a href="comments.php?filter=all" class="btn <?php echo $filter == 'all' ? 'btn-primary' : 'btn-secondary'; ?>">All (<?php echo $stats['total']; ?>)</a>
                    <a href="comments.php?filter=pending" class="btn <?php echo $filter == 'pending' ? 'btn-primary' : 'btn-secondary'; ?>">Pending (<?php echo $stats['pending']; ?>)</a>
                    <a href="comments.php?filter=approved" class="btn <?php echo $filter == 'approved' ? 'btn-primary' : 'btn-secondary'; ?>">Approved (<?php echo $stats['approved']; ?>)</a>
                    <a href="comments.php?filter=spam" class="btn <?php echo $filter == 'spam' ? 'btn-primary' : 'btn-secondary'; ?>">Spam (<?php echo $stats['spam']; ?>)</a>
                </div>
            </div>
            
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Comment</th>
                            <th>Author</th>
                            <th>Post</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($comments)): ?>
                        <tr>
                            <td colspan="6" class="text-center">No comments found</td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($comments as $comment): ?>
                        <tr>
                            <td>
                                <div class="comment-preview">
                                    <?php echo nl2br(htmlspecialchars(truncateText($comment['content'], 100))); ?>
                                </div>
                            </td>
                            <td>
                                <div class="comment-author">
                                    <strong><?php echo htmlspecialchars($comment['author_name']); ?></strong>
                                    <br><small><?php echo htmlspecialchars($comment['author_email']); ?></small>
                                </div>
                            </td>
                            <td>
                                <?php if ($comment['post_title']): ?>
                                <a href="../post.php?slug=<?php echo $comment['post_slug']; ?>" target="_blank">
                                    <?php echo htmlspecialchars(truncateText($comment['post_title'], 30)); ?>
                                </a>
                                <?php else: ?>
                                <em>Post deleted</em>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="status status-<?php echo $comment['status']; ?>">
                                    <?php echo ucfirst($comment['status']); ?>
                                </span>
                            </td>
                            <td><?php echo formatDate($comment['created_at']); ?></td>
                            <td>
                                <div class="comment-actions">
                                    <?php if ($comment['status'] == 'pending'): ?>
                                    <a href="comments.php?approve=<?php echo $comment['id']; ?>" class="btn btn-sm btn-success">Approve</a>
                                    <?php endif; ?>
                                    
                                    <?php if ($comment['status'] != 'spam'): ?>
                                    <a href="comments.php?spam=<?php echo $comment['id']; ?>" class="btn btn-sm btn-warning">Spam</a>
                                    <?php endif; ?>
                                    
                                    <a href="comments.php?delete=<?php echo $comment['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this comment?')">Delete</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                <a href="comments.php?page=<?php echo $page - 1; ?>&filter=<?php echo $filter; ?>" class="btn btn-secondary">Previous</a>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="comments.php?page=<?php echo $i; ?>&filter=<?php echo $filter; ?>" class="btn <?php echo $i == $page ? 'btn-primary' : 'btn-secondary'; ?>"><?php echo $i; ?></a>
                <?php endfor; ?>
                
                <?php if ($page < $total_pages): ?>
                <a href="comments.php?page=<?php echo $page + 1; ?>&filter=<?php echo $filter; ?>" class="btn btn-secondary">Next</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="../assets/js/admin.js"></script>
</body>
</html>

