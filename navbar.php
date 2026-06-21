<?php
// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);
$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : 'user';
$username = isset($_SESSION['username']) ? $_SESSION['username'] : '';

// Helper function to render active class
function is_active($page, $current) {
    return ($page === $current) ? 'active' : '';
}
?>
<header class="app-header">
    <div class="header-container">
        <div class="app-logo">
            <span class="logo-text">TC System</span>
            <span class="role-badge <?php echo $user_role === 'admin' ? 'badge-admin' : 'badge-user'; ?>">
                <?php echo htmlspecialchars(ucfirst($user_role)); ?>
            </span>
        </div>
        
        <nav class="app-navbar">
            <ul class="nav-links">
                <?php if ($user_role === 'admin'): ?>
                    <li class="<?php echo is_active('generate.php', $current_page); ?>"><a href="generate.php">Home</a></li>
                    <li class="<?php echo is_active('import.php', $current_page); ?>"><a href="import.php">Import Excel</a></li>
                    <li class="<?php echo is_active('data_entry.php', $current_page); ?>"><a href="data_entry.php">Data Entry</a></li>
                    <li class="<?php echo is_active('edit.php', $current_page); ?>"><a href="edit.php">Edit Data</a></li>
                    <li class="<?php echo is_active('discontinue.php', $current_page); ?>"><a href="discontinue.php">Discontinue Info</a></li>
                    <li class="<?php echo is_active('settings.php', $current_page); ?>"><a href="settings.php">Settings</a></li>
                    <li class="<?php echo is_active('users.php', $current_page); ?>"><a href="users.php">Users</a></li>
                <?php else: ?>
                    <li class="<?php echo is_active('generate.php', $current_page); ?>"><a href="generate.php">Home</a></li>
                <?php endif; ?>
            </ul>
        </nav>
        
        <div class="user-profile">
            <span class="username-display">Hi, <?php echo htmlspecialchars($username); ?></span>
            <a href="logout.php" class="btn btn-outline btn-sm logout-btn">Logout</a>
        </div>
    </div>
</header>
