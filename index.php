<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// If already logged in, redirect to generate.php
if (isset($_SESSION['username'])) {
    header("Location: generate.php");
    exit();
}

$error_msg = "";

if (isset($_POST['login'])) {
    include_once("login_db_connection.php");
    
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    
    $sql1 = "SELECT * FROM register WHERE user='$username'";
    $result = $conn->query($sql1);
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['pwd'])) {
            // Setup Session
            $_SESSION['username'] = $row['user'];
            $_SESSION['role'] = $row['role'];
            $conn->close();
            header("Location: generate.php");
            exit();
        } else {
            $error_msg = "Incorrect Username or Password";
        }
    } else {
        $error_msg = "Incorrect Username or Password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | TC Generation System</title>
    <link rel="stylesheet" href="css/modern.css">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2>TC Generation System</h2>
                <p>Sign in to access your administrative workspace</p>
            </div>
            
            <?php if (!empty($error_msg)): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error_msg); ?></div>
            <?php endif; ?>
            
            <form action="index.php" method="POST" class="login-form">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input name="username" id="username" type="text" placeholder="Enter Username" required autocomplete="username">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input name="password" id="password" type="password" placeholder="Enter Password" required autocomplete="current-password">
                </div>
                <button type="submit" name="login" class="btn btn-primary btn-block">Log In</button>
            </form>
        </div>
    </div>
</body>
</html>
