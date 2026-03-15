<?php
session_start();
require_once '../config/db_connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'counsellor') {
    header("Location: ../auth/login.php");
    exit();
}

$counsellor_id = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    
    $query = "INSERT INTO resources (counsellor_id, title, content, type) 
              VALUES ($counsellor_id, '$title', '$content', '$type')";
    
    if (mysqli_query($conn, $query)) {
        $success = "Resource ($type) added successfully!";
    } else {
        $error = "Failed to add resource: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Wellness Resource</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f5f7; margin: 0; padding: 0; }
        .navbar { background-color: #ffffff; border-bottom: 2px solid #cbd5e1; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .navbar a { text-decoration: none; color: #475569; font-weight: 600; margin-left: 20px; font-size: 14px; }
        .navbar a:hover { color: #1e293b; text-decoration: underline; }
        .container { padding: 40px; display: flex; justify-content: center; }
        .form-card { background-color: #ffffff; padding: 30px; border-radius: 10px; border: 1px solid #cbd5e1; box-shadow: 0 4px 15px rgba(0,0,0,0.03); width: 100%; max-width: 700px; }
        h2 { margin-top: 0; color: #334155; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #475569; font-weight: 600; font-size: 14px; }
        input[type="text"], select, textarea { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 5px; box-sizing: border-box; font-family: inherit; }
        .btn { width: 100%; padding: 12px; background-color: #475569; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; margin-top: 10px; font-weight: bold;}
        .btn:hover { background-color: #334155; }
        .msg { padding: 10px; margin-bottom: 15px; border-radius: 5px; text-align: center; }
        .msg-success { background-color: #bbf7d0; color: #166534; }
        .msg-error { background-color: #fecaca; color: #991b1b; }
    </style>
</head>
<body>

    <div class="navbar">
        <div style="font-size: 18px; font-weight: bold; color: #334155;">
            Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>
        </div>
        <div>
            <a href="dashboard.php">My Programs</a>
            <a href="session_requests.php">Session Requests</a>
            <a href="review_moods.php">Review Moods</a>
            <a href="../public/blogs.php" target="_blank">View Blogs</a>
            <a href="../auth/logout.php" style="color: #ef4444;">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="form-card">
            <h2>Create New Resource (Blog/Tip)</h2>
            
            <?php if($success): ?> <div class="msg msg-success"><?php echo $success; ?></div> <?php endif; ?>
            <?php if($error): ?> <div class="msg msg-error"><?php echo $error; ?></div> <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Resource Title</label>
                    <input type="text" name="title" required placeholder="e.g., 5 Ways to Manage Anxiety">
                </div>
                <div class="form-group">
                    <label>Resource Type</label>
                    <select name="type" required>
                        <option value="Blog">Blog Post</option>
                        <option value="Article">Article</option>
                        <option value="Tip">Quick Tip</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Content</label>
                    <textarea name="content" rows="8" required placeholder="Write your content here..."></textarea>
                </div>
                <button type="submit" class="btn">Publish Resource</button>
            </form>
        </div>
    </div>

</body>
</html>