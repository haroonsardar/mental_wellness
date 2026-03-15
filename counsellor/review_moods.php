<?php
session_start();
require_once '../config/db_connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'counsellor') {
    header("Location: ../auth/login.php");
    exit();
}

$counsellor_id = $_SESSION['user_id'];
$query = "SELECT m.*, u.full_name AS participant_name FROM mood_logs m JOIN users u ON m.participant_id = u.id WHERE m.counsellor_id = $counsellor_id ORDER BY m.created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Review Moods</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f5f7; color: #333; margin: 0; padding: 0; }
        .navbar { background-color: #ffffff; border-bottom: 2px solid #cbd5e1; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .navbar a { text-decoration: none; color: #475569; font-weight: 600; margin-left: 20px; font-size: 14px; }
        .navbar a:hover { color: #1e293b; text-decoration: underline; }
        .container { padding: 40px; max-width: 1200px; margin: auto; }
        .card { background-color: #ffffff; border-radius: 10px; border: 1px solid #cbd5e1; padding: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 15px; border-bottom: 1px solid #e2e8f0; }
        .mood-badge { padding: 5px 10px; border-radius: 20px; font-size: 13px; font-weight: bold; background-color: #f1f5f9; border: 1px solid #cbd5e1; }
    </style>
</head>
<body>
    <div class="navbar">
        <div style="font-size: 18px; font-weight: bold; color: #334155;">Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></div>
        <div>
            <a href="dashboard.php">My Programs</a>
            <a href="session_requests.php">Session Requests</a>
            <a href="review_moods.php">Review Moods</a>
            <a href="../public/blogs.php">View Blogs</a>
            <a href="../auth/logout.php" style="color: #ef4444;">Logout</a>
        </div>
    </div>
    <div class="container">
        <div class="card">
            <h2>Participant Mood Logs</h2>
            <table>
                <thead><tr><th>Name</th><th>Date</th><th>Mood</th></tr></thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['participant_name']); ?></td>
                        <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                        <td><span class="mood-badge"><?php echo htmlspecialchars($row['mood_status']); ?></span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>