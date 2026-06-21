<?php
include_once("session.php");
require_admin();
include_once("db_connection.php"); // Database details

$success_msg = "";
$error_msg = "";

// Handle user deletion
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    
    // Fetch user to check username
    $user_check_sql = "SELECT user FROM register WHERE id = $delete_id";
    $user_check_res = $conn->query($user_check_sql);
    
    if ($user_check_res && $user_check_res->num_rows > 0) {
        $u_row = $user_check_res->fetch_assoc();
        
        // Prevent deleting current user
        if ($u_row['user'] === $_SESSION['username']) {
            $error_msg = "You cannot delete your own logged-in user account.";
        } else {
            $delete_sql = "DELETE FROM register WHERE id = $delete_id";
            if ($conn->query($delete_sql) === TRUE) {
                $success_msg = "User account '" . htmlspecialchars($u_row['user']) . "' deleted successfully.";
            } else {
                $error_msg = "Error deleting user: " . $conn->error;
            }
        }
    }
}

// Handle user creation
if (isset($_POST['create'])) {
    $new_user = trim($conn->real_escape_string($_POST['new_username']));
    $new_pass = $_POST['new_password'];
    $new_role = $_POST['new_role'];
    
    if (empty($new_user) || empty($new_pass)) {
        $error_msg = "Both Username and Password fields are required.";
    } else {
        // Check if username already exists
        $dup_check = "SELECT id FROM register WHERE user = '$new_user'";
        $dup_res = $conn->query($dup_check);
        
        if ($dup_res && $dup_res->num_rows > 0) {
            $error_msg = "Username '" . htmlspecialchars($new_user) . "' is already in use.";
        } else {
            // Hash password securely
            $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);
            $insert_sql = "INSERT INTO register (user, pwd, role) VALUES ('$new_user', '$hashed_pass', '$new_role')";
            
            if ($conn->query($insert_sql) === TRUE) {
                $success_msg = "User account '" . htmlspecialchars($new_user) . "' created successfully.";
            } else {
                $error_msg = "Error creating user: " . $conn->error;
            }
        }
    }
}

// Fetch all registered users
$users_sql = "SELECT id, user, role FROM register ORDER BY role ASC, user ASC";
$users_res = $conn->query($users_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=device-width, initial-scale=1.0">
    <title>User Management | TC Generation System</title>
    <link rel="stylesheet" href="css/modern.css">
</head>
<body>

<?php include_once("navbar.php"); ?>

<main class="container-modern">
    <div class="page-header">
        <h1 class="page-title">User Accounts</h1>
        <p class="page-subtitle">Create and manage accounts and access control privileges</p>
    </div>

    <?php if (!empty($success_msg)): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success_msg); ?></div>
    <?php endif; ?>
    <?php if (!empty($error_msg)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error_msg); ?></div>
    <?php endif; ?>

    <div class="grid-2-1">
        <!-- Users List -->
        <div class="card-modern">
            <h3 class="card-title">Existing System Users</h3>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>System Role</th>
                            <th style="text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($users_res && $users_res->num_rows > 0): ?>
                            <?php while($row = $users_res->fetch_assoc()): ?>
                                <tr>
                                    <td style="font-weight: 500;">
                                        <?php echo htmlspecialchars($row['user']); ?>
                                        <?php if ($row['user'] === $_SESSION['username']): ?>
                                            <span style="font-size: 0.75rem; color: var(--primary); font-weight: normal; margin-left: 4px;">(you)</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="role-badge <?php echo $row['role'] === 'admin' ? 'badge-admin' : 'badge-user'; ?>">
                                            <?php echo htmlspecialchars($row['role']); ?>
                                        </span>
                                    </td>
                                    <td style="text-align: center;">
                                        <?php if ($row['user'] !== $_SESSION['username']): ?>
                                            <a href="users.php?delete=<?php echo $row['id']; ?>" 
                                               class="btn btn-outline btn-sm logout-btn" 
                                               onclick="return confirm('Are you sure you want to delete user \'<?php echo htmlspecialchars($row['user']); ?>\'?');">
                                                Delete
                                            </a>
                                        <?php else: ?>
                                            <span style="font-size: 0.8rem; color: var(--text-muted);">Active Session</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" style="text-align: center; color: var(--text-muted);">No users found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add User Card -->
        <div class="card-modern">
            <h3 class="card-title">Create User Account</h3>
            <form action="users.php" method="POST">
                <div class="form-group">
                    <label for="new_username">Username</label>
                    <input type="text" name="new_username" id="new_username" placeholder="e.g. staff_member" required autocomplete="username">
                </div>

                <div class="form-group">
                    <label for="new_password">Password</label>
                    <input type="password" name="new_password" id="new_password" placeholder="Enter secure password" required autocomplete="new-password">
                </div>

                <div class="form-group">
                    <label for="new_role">System Privilege Role</label>
                    <select name="new_role" id="new_role" required>
                        <option value="user">User (TC Generation Only)</option>
                        <option value="admin">Administrator (Full Access)</option>
                    </select>
                </div>

                <button type="submit" name="create" class="btn btn-primary btn-block" style="margin-top: 12px;">Create Account</button>
            </form>
        </div>
    </div>
</main>

<script>
// Clear parameters from address bar to prevent deletion loops on page refreshes
if (window.history.replaceState) {
    var cleanUrl = window.location.protocol + "//" + window.location.host + window.location.pathname;
    window.history.replaceState({path: cleanUrl}, '', cleanUrl);
}
</script>
</body>
</html>
