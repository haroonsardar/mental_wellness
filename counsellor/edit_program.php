<?php
session_start();
require_once '../config/db_connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'counsellor') {
    header("Location: ../auth/login.php");
    exit();
}

$counsellor_id = $_SESSION['user_id'];
$program_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$query = "SELECT * FROM programs WHERE id = $program_id AND counsellor_id = $counsellor_id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header("Location: dashboard.php");
    exit();
}
$program = mysqli_fetch_assoc($result);
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $session_datetime = mysqli_real_escape_string($conn, $_POST['session_datetime']);
    $meet_link = mysqli_real_escape_string($conn, $_POST['meet_link']);
    $session_status = mysqli_real_escape_string($conn, $_POST['session_status']);
    
    $update_query = "UPDATE programs SET 
                     title = '$title', 
                     description = '$description', 
                     session_datetime = '$session_datetime', 
                     meet_link = '$meet_link', 
                     session_status = '$session_status',
                     approval_status = 'Pending' 
                     WHERE id = $program_id AND counsellor_id = $counsellor_id";
    
    if (mysqli_query($conn, $update_query)) {
        $success = "Program updated successfully! Sent for Admin re-approval.";
        $program['title'] = $title; $program['description'] = $description; 
        $program['session_datetime'] = $session_datetime; $program['meet_link'] = $meet_link; $program['session_status'] = $session_status;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Program</title>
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
            <h2>Edit Session Details</h2>
            <?php if($success): ?> <div class="msg msg-success"><?php echo $success; ?></div> <?php endif; ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Session Title</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($program['title']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="4" required><?php echo htmlspecialchars($program['description']); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Date & Time</label>
                    <input type="datetime-local" name="session_datetime" value="<?php echo date('Y-m-d\TH:i', strtotime($program['session_datetime'])); ?>" required>
                </div>
                <div class="form-group">
                    <label>Google Meet Link</label>
                    <input type="url" name="meet_link" value="<?php echo htmlspecialchars($program['meet_link']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="session_status">
                        <option value="Active" <?php if($program['session_status'] == 'Active') echo 'selected'; ?>>Active</option>
                        <option value="Completed" <?php if($program['session_status'] == 'Completed') echo 'selected'; ?>>Completed</option>
                    </select>
                </div>
                <button type="submit" class="btn">Save Changes</button>
            </form>
        </div>
    </div>
</body>
</html>