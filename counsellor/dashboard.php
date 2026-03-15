<?php
session_start();
require_once '../config/db_connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'counsellor') {
    header("Location: ../auth/login.php");
    exit();
}

$counsellor_id = $_SESSION['user_id'];
$query = "SELECT * FROM programs WHERE counsellor_id = $counsellor_id ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Counsellor Dashboard</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f5f7; color: #333; margin: 0; padding: 0; }
        .navbar { background-color: #ffffff; border-bottom: 2px solid #cbd5e1; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .navbar a { text-decoration: none; color: #475569; font-weight: 600; margin-left: 20px; font-size: 14px; }
        .navbar a:hover { color: #1e293b; text-decoration: underline; }
        .container { padding: 40px; max-width: 1200px; margin: auto; }
        .card { background-color: #ffffff; border-radius: 10px; border: 1px solid #cbd5e1; box-shadow: 0 4px 15px rgba(0,0,0,0.03); padding: 25px; overflow-x: auto; }
        .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        h2 { color: #334155; margin: 0; }
        .btn-add { background-color: #475569; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 14px; }
        .btn-add:hover { background-color: #334155; }
        .btn-secondary { background-color: #64748b; margin-left: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background-color: #f8fafc; color: #475569; font-weight: 600; }
        .badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .badge-pending { background-color: #fef08a; color: #854d0e; }
        .badge-approved { background-color: #bbf7d0; color: #166534; }
        .action-link { color: #3b82f6; text-decoration: none; margin-right: 10px; font-size: 14px; }
        .action-delete { color: #ef4444; }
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
            <div class="header-flex">
                <h2>My Wellness Programs & Sessions</h2>
                <div>
                    <a href="add_program.php" class="btn-add">+ Add New Session</a>
                    <a href="add_resource.php" class="btn-add btn-secondary">+ Add Blog/Tip</a>
                </div>
            </div>
            <table>
                <thead>
                    <tr><th>Title</th><th>Date & Time</th><th>Status</th><th>Admin Approval</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td><?php echo date('d M Y, h:i A', strtotime($row['session_datetime'])); ?></td>
                        <td><?php echo $row['session_status']; ?></td>
                        <td><span class="badge badge-<?php echo strtolower($row['approval_status']); ?>"><?php echo $row['approval_status']; ?></span></td>
                        <td>
                            <a href="edit_program.php?id=<?php echo $row['id']; ?>" class="action-link">Edit</a>
                            <a href="delete_program.php?id=<?php echo $row['id']; ?>" class="action-link action-delete" onclick="return confirm('Delete?');">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>