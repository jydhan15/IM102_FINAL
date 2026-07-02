<?php
// Load auth functions kung wala pa
if (!function_exists('isLoggedIn')) {
    require_once 'auth.php';
}
?>
<!-- Navigation bar, gamit sa tanan pages -->
<nav class="navbar">
    <div class="nav-left">
        <span class="store-logo">🏪 Nena's</span>
        <a href="index.php">Home</a>
        <a href="report.php">Reports</a>
        <?php if (isAdmin()) { ?>
            <a href="add.php">+ Add Item</a>
            <a href="users.php"> Users</a>
        <?php } ?>
    </div>
    <div class="nav-right">
        <span class="user-info">
            <?php echo htmlspecialchars(getUsername()); ?>
            <span class="role-badge role-<?php echo strtolower($_SESSION['role']); ?>">
    <?php echo htmlspecialchars($_SESSION['role']); ?>
</span>
        </span>
        <a href="logout.php">Logout</a>
    </div>
</nav>