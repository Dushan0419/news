<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Check if user is logged in and has editor permissions
if (!isLoggedIn() || !hasPermission('editor')) {
    redirect('../auth/login.php');
}

$pdo = getConnection();

// Handle category operations
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'add') {
        $name = sanitizeInput($_POST['name']);
        $description = sanitizeInput($_POST['description']);
        
        if (!empty($name)) {
            $slug = generateSlug($name);
            
            // Check if slug already exists
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE slug = ?");
            $stmt->execute([$slug]);
            $slugExists = $stmt->fetchColumn();
            
            if ($slugExists > 0) {
                $slug .= '-' . time();
            }
            
            $stmt = $pdo->prepare("INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)");
            if ($stmt->execute([$name, $slug, $description])) {
                setMessage('Category added successfully', 'success');
            } else {
                setMessage('Failed to add category', 'error');
            }
        } else {
            setMessage('Category name is required', 'error');
        }
    } elseif ($action == 'edit') {
        $id = (int)$_POST['id'];
        $name = sanitizeInput($_POST['name']);
        $description = sanitizeInput($_POST['description']);
        
        if (!empty($name) && $id > 0) {
            $slug = generateSlug($name);
            
            // Check if slug already exists (excluding current category)
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE slug = ? AND id != ?");
            $stmt->execute([$slug, $id]);
            $slugExists = $stmt->fetchColumn();
            
            if ($slugExists > 0) {
                $slug .= '-' . time();
            }
            
            $stmt = $pdo->prepare("UPDATE categories SET name = ?, slug = ?, description = ? WHERE id = ?");
            if ($stmt->execute([$name, $slug, $description, $id])) {
                setMessage('Category updated successfully', 'success');
            } else {
                setMessage('Failed to update category', 'error');
            }
        } else {
            setMessage('Category name is required', 'error');
        }
    }
}

// Handle category deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $categoryId = $_GET['delete'];
    
    // Check if category has posts
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE category_id = ?");
    $stmt->execute([$categoryId]);
    $postCount = $stmt->fetchColumn();
    
    if ($postCount > 0) {
        setMessage('Cannot delete category with existing posts', 'error');
    } else {
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        if ($stmt->execute([$categoryId])) {
            setMessage('Category deleted successfully', 'success');
        } else {
            setMessage('Failed to delete category', 'error');
        }
    }
    
    redirect('categories.php');
}

// Get all categories
$stmt = $pdo->query("SELECT c.*, COUNT(p.id) as post_count FROM categories c LEFT JOIN posts p ON c.id = p.category_id GROUP BY c.id ORDER BY c.name");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - Admin - News Website</title>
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
                <h1>Categories</h1>
                <button class="btn btn-primary" onclick="toggleCategoryForm()">Add New Category</button>
            </div>
            
            <!-- Add/Edit Category Form -->
            <div id="categoryForm" class="category-form" style="display: none;">
                <h3 id="formTitle">Add New Category</h3>
                <form method="POST" id="categoryFormElement">
                    <input type="hidden" name="action" value="add" id="formAction">
                    <input type="hidden" name="id" value="" id="categoryId">
                    
                    <div class="form-group">
                        <label for="name">Category Name *</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="3"></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Save Category</button>
                        <button type="button" class="btn btn-secondary" onclick="toggleCategoryForm()">Cancel</button>
                    </div>
                </form>
            </div>
            
            <!-- Categories Table -->
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Description</th>
                            <th>Posts</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($categories)): ?>
                        <tr>
                            <td colspan="6" class="text-center">No categories found</td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($categories as $category): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($category['name']); ?></strong></td>
                            <td><code><?php echo htmlspecialchars($category['slug']); ?></code></td>
                            <td><?php echo htmlspecialchars($category['description'] ?: 'No description'); ?></td>
                            <td><?php echo $category['post_count']; ?></td>
                            <td><?php echo formatDate($category['created_at']); ?></td>
                            <td>
                                <button class="btn btn-sm btn-primary" onclick="editCategory(<?php echo htmlspecialchars(json_encode($category)); ?>)">Edit</button>
                                <a href="categories.php?delete=<?php echo $category['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this category?')">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script src="../assets/js/admin.js"></script>
    <script>
        function toggleCategoryForm() {
            const form = document.getElementById('categoryForm');
            const formTitle = document.getElementById('formTitle');
            const formElement = document.getElementById('categoryFormElement');
            const formAction = document.getElementById('formAction');
            const categoryId = document.getElementById('categoryId');
            
            if (form.style.display === 'none') {
                form.style.display = 'block';
                formTitle.textContent = 'Add New Category';
                formAction.value = 'add';
                categoryId.value = '';
                formElement.reset();
            } else {
                form.style.display = 'none';
            }
        }
        
        function editCategory(category) {
            const form = document.getElementById('categoryForm');
            const formTitle = document.getElementById('formTitle');
            const formElement = document.getElementById('categoryFormElement');
            const formAction = document.getElementById('formAction');
            const categoryId = document.getElementById('categoryId');
            const nameField = document.getElementById('name');
            const descriptionField = document.getElementById('description');
            
            form.style.display = 'block';
            formTitle.textContent = 'Edit Category';
            formAction.value = 'edit';
            categoryId.value = category.id;
            nameField.value = category.name;
            descriptionField.value = category.description || '';
            
            form.scrollIntoView({ behavior: 'smooth' });
        }
    </script>
</body>
</html>

