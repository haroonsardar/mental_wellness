<?php
session_start();
require_once '../config/db_connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'counsellor') {
    header("Location: ../auth/login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $counsellor_id = $_SESSION['user_id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $session_datetime = mysqli_real_escape_string($conn, $_POST['session_datetime']);
    $meet_link = mysqli_real_escape_string($conn, $_POST['meet_link']);
    $session_status = mysqli_real_escape_string($conn, $_POST['session_status']);
    
    $query = "INSERT INTO programs (counsellor_id, title, description, session_datetime, meet_link, session_status, approval_status) 
              VALUES ($counsellor_id, '$title', '$description', '$session_datetime', '$meet_link', '$session_status', 'Pending')";
    
    if (mysqli_query($conn, $query)) {
        $success = "Program added successfully! Waiting for Admin approval.";
    } else {
        $error = "Failed to add program: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Program</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f5f7; margin: 0; padding: 0; }
        .navbar { background-color: #ffffff; border-bottom: 2px solid #cbd5e1; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .navbar a { text-decoration: none; color: #475569; font-weight: 600; margin-left: 20px; font-size: 14px; }
        .navbar a:hover { color: #1e293b; text-decoration: underline; }
        .container { padding: 40px; display: flex; justify-content: center; }
        .form-card { background-color: #ffffff; padding: 30px; border-radius: 10px; border: 1px solid #cbd5e1; box-shadow: 0 4px 15px rgba(0,0,0,0.03); width: 100%; max-width: 600px; }
        h2 { margin-top: 0; color: #334155; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #475569; font-weight: 600; font-size: 14px; }
        input[type="text"], input[type="url"], input[type="datetime-local"], select, textarea { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 5px; box-sizing: border-box; font-family: inherit; }
        .btn { width: 100%; padding: 12px; background-color: #475569; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; margin-top: 10px; }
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
            <h2>Add New Wellness Session</h2>
            
            <?php if($success): ?> <div class="msg msg-success"><?php echo $success; ?></div> <?php endif; ?>
            <?php if($error): ?> <div class="msg msg-error"><?php echo $error; ?></div> <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Session Title</label>
                    <input type="text" name="title" required placeholder="e.g., Managing Stress at Work">
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="4" required placeholder="Details about the session..."></textarea>
                </div>
                <div class="form-group">
                    <label>Date & Time</label>
                    <input type="datetime-local" name="session_datetime" required>
                </div>
                <div class="form-group">
                    <label>Google Meet Link</label>
                    <input type="url" name="meet_link" required placeholder="https://meet.google.com/...">
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="session_status">
                        <option value="Active">Active</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>
                <button type="submit" class="btn">Submit for Approval</button>
            </form>
        </div>
    </div>

</body>
</html>