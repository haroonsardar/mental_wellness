<?php
session_start();
require_once '../config/db_connect.php';

// Agar pehle se login hai toh role ke hisaab se dashboard bhej do
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') { header("Location: ../admin/dashboard.php"); }
    elseif ($_SESSION['role'] == 'counsellor') { header("Location: ../counsellor/dashboard.php"); }
    elseif ($_SESSION['role'] == 'participant') { header("Location: ../participant/dashboard.php"); }
    exit();
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = trim($_POST['password']);

    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        if (password_verify($password, $user['password'])) {
            
            if ($user['status'] == 'inactive') {
                $error = "Your account has been deactivated. Please contact support.";
            } else {
                // Set Session Variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['full_name'] = $user['full_name'];

                // 3-Way Role-based redirection
                if ($user['role'] == 'admin') {
                    header("Location: ../admin/dashboard.php");
                } elseif ($user['role'] == 'counsellor') {
                    header("Location: ../counsellor/dashboard.php");
                } elseif ($user['role'] == 'participant') {
                    header("Location: ../participant/dashboard.php");
                }
                exit();
            }
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "Email not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Mental Wellness System</title>
    <style>
        /* White Smokyy Theme */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f5f5f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .auth-container { background-color: #ffffff; padding: 40px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); width: 100%; max-width: 400px; border: 1px solid #cbd5e1; }
        h2 { color: #334155; margin-top: 0; text-align: center; margin-bottom: 25px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #475569; font-size: 14px; font-weight: 600; }
        input[type="email"], input[type="password"] { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 5px; box-sizing: border-box; font-size: 14px; }
        input:focus { outline: none; border-color: #94a3b8; }
        .btn { width: 100%; padding: 12px; background-color: #475569; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; transition: 0.3s; margin-top: 10px; font-weight: bold; }
        .btn:hover { background-color: #334155; }
        .message { text-align: center; margin-bottom: 15px; font-size: 14px; color: #dc2626; padding: 10px; background-color: #fecaca; border-radius: 5px; }
        .link { display: block; text-align: center; margin-top: 20px; font-size: 14px; color: #64748b; text-decoration: none; }
        .link:hover { color: #334155; text-decoration: underline; }
    </style>
</head>
<body>

<div class="auth-container">
    <h2>System Login</h2>
    <?php if($error): ?> <div class="message"><?php echo $error; ?></div> <?php endif; ?>
    <form method="POST" action="">
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" required placeholder="Enter your email">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required placeholder="Enter your password">
        </div>
        <button type="submit" class="btn">Login</button>
    </form>
    <a href="register.php" class="link">Don't have an account? Register here</a>
    <a href="../index.php" class="link" style="margin-top: 10px;">Back to Home</a>
</div>

</body>
</html>