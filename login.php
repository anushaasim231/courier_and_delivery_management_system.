<?php
require_once 'config/database.php';

$error = '';
$success = '';

if (isset($_GET['logout']) && $_GET['logout'] == '1') {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}

if (isset($_GET['registered']) && $_GET['registered'] == '1') {
    $success = "Registration successful! Please login with your new account.";
}

if (isset($_SESSION['user_id'], $_SESSION['role'])) {
    switch ($_SESSION['role']) {
        case 'admin':
            header("Location: admin/dashboard.php");
            break;
        case 'staff':
            header("Location: staff/dashboard.php");
            break;
        case 'customer':
            header("Location: customer/dashboard.php");
            break;
        default:
            header("Location: logout.php");
    }
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    
    $sql = "SELECT * FROM Users WHERE username = '$username'";
    $result = mysqli_query($conn, $sql);
    
    if ($result && mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        $isValid = password_verify($password, $user['password']);

        if (!$isValid && $password === $user['password']) {
            $isValid = true;
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            @mysqli_query($conn, "UPDATE Users SET password = '" . mysqli_real_escape_string($conn, $newHash) . "' WHERE idUsers = {$user['idUsers']}");
        }

        if ($isValid) {
            $_SESSION['user_id'] = $user['idUsers'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            switch ($user['role']) {
                case 'admin':
                    header("Location: admin/dashboard.php");
                    break;
                case 'staff':
                    header("Location: staff/dashboard.php");
                    break;
                case 'customer':
                    header("Location: customer/dashboard.php");
                    break;
                default:
                    header("Location: logout.php");
            }
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "User not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FastTrack Courier</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="login-box">
            <h2>FastTrack Courier</h2>
            <p style="text-align: center; margin-bottom: 1rem;">
                <a href="index.php" style="color: #667eea; text-decoration: none;">&larr; Back to Homepage</a>
            </p>
            <h3>Login</h3>
            <?php if ($success): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST" autocomplete="off">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Enter your username" required autofocus>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn btn-primary">Login to Dashboard</button>
            </form>
            <p class="text-center">
                Don't have an account? <a href="register.php">Create Account</a>
            </p>
        </div>
    </div>
</body>
</html>