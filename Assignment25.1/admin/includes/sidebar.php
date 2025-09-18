<nav class="sidebar-nav">
    <ul>
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                <span class="nav-icon">📊</span>
                Dashboard
            </a>
        </li>
        
        <li class="nav-item">
            <a href="posts.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'posts.php' ? 'active' : ''; ?>">
                <span class="nav-icon">📝</span>
                Posts
            </a>
        </li>
        
        <li class="nav-item">
            <a href="add-post.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'add-post.php' ? 'active' : ''; ?>">
                <span class="nav-icon">➕</span>
                Add Post
            </a>
        </li>
        
        <li class="nav-item">
            <a href="categories.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active' : ''; ?>">
                <span class="nav-icon">📂</span>
                Categories
            </a>
        </li>
        
        <?php if (hasPermission('admin')): ?>
        <li class="nav-item">
            <a href="users.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
                <span class="nav-icon">👥</span>
                Users
            </a>
        </li>
        
        <li class="nav-item">
            <a href="add-user.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'add-user.php' ? 'active' : ''; ?>">
                <span class="nav-icon">👤</span>
                Add User
            </a>
        </li>
        <?php endif; ?>
        
        <li class="nav-item">
            <a href="comments.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'comments.php' ? 'active' : ''; ?>">
                <span class="nav-icon">💬</span>
                Comments
            </a>
        </li>
        
        <li class="nav-item">
            <a href="settings.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>">
                <span class="nav-icon">⚙️</span>
                Settings
            </a>
        </li>
        
        <li class="nav-item">
            <a href="../index.php" class="nav-link" target="_blank">
                <span class="nav-icon">🌐</span>
                View Site
            </a>
        </li>
        
        <li class="nav-item">
            <a href="../auth/logout.php" class="nav-link logout">
                <span class="nav-icon">🚪</span>
                Logout
            </a>
        </li>
    </ul>
</nav>

