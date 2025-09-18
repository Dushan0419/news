<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitizeInput($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = 'Please fill in all fields';
    } else {
        $pdo = getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_level'] = $user['user_level'];
            $_SESSION['email'] = $user['email'];

            switch ($user['user_level']) {
                case 'admin':
                    redirect('../admin/dashboard.php');
                    break;
                case 'editor':
                    redirect('../admin/dashboard.php'); // Or editor.php
                    break;
                default:
                    redirect('../index.php');
            }
        } else {
            $error = 'Invalid username or password';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - News Website</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
/* Reset & Base */
* {margin:0;padding:0;box-sizing:border-box;font-family:'Roboto',sans-serif;}
body {background: linear-gradient(135deg, #1e3c72, #2a5298); color:#333; min-height:100vh; display:flex; justify-content:center; align-items:center;}

/* Container */
.login-container {background:#fff; padding:40px 30px; border-radius:12px; box-shadow:0 10px 25px rgba(0,0,0,0.2); width:100%; max-width:420px;}

/* Form Heading */
.login-form h2 {text-align:center; color:#1e3c72; margin-bottom:25px; font-weight:700;}

/* Input Group */
.form-group {margin-bottom:20px;}
.form-group label {display:block; margin-bottom:6px; font-weight:500;}
.form-group input {width:100%; padding:12px 15px; border:1px solid #ccc; border-radius:8px; font-size:16px; transition:0.3s;}
.form-group input:focus {border-color:#1e3c72; outline:none;}

/* Button */
.btn {width:100%; padding:12px; background:#1e3c72; color:#fff; border:none; border-radius:8px; font-size:16px; font-weight:500; cursor:pointer; transition:0.3s;}
.btn:hover {background:#16345f;}

/* Links */
.login-links {text-align:center; margin-top:15px; font-size:14px;}
.login-links a {color:#1e3c72; text-decoration:none; margin:0 8px; transition:0.3s;}
.login-links a:hover {text-decoration:underline;}

/* Error Message */
.alert-error {background:#ffe6e6; color:#b00020; padding:10px 15px; border-radius:8px; margin-bottom:15px; text-align:center;}
</style>
</head>
<body>
<div class="login-container">
    <div class="login-form">
        <h2>Login to Your Account</h2>

        <?php if ($error): ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="username">Username or Email</label>
                <input type="text" id="username" name="username" required value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn">Login</button>
        </form>

        <p class="login-links">
            <a href="../index.php">← Back to Home</a> | 
            <a href="register.php">Register</a>
        </p>
    </div>
</div>
</body>
</html>
