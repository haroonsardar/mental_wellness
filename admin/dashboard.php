<?php
session_start();
require_once '../config/db_connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$query = "SELECT p.*, u.full_name AS counsellor_name FROM programs p JOIN users u ON p.counsellor_id = u.id ORDER BY p.id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f5f7; color: #333; margin: 0; padding: 0; }
        .navbar { background-color: #ffffff; border-bottom: 2px solid #cbd5e1; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .navbar a { text-decoration: none; color: #475569; font-weight: 600; margin-left: 20px; font-size: 14px; }
        .navbar a:hover { color: #1e293b; text-decoration: underline; }
        .container { padding: 40px; max-width: 1200px; margin: auto; }
        .card { background-color: #ffffff; border-radius: 10px; border: 1px solid #cbd5e1; box-shadow: 0 4px 15px rgba(0,0,0,0.03); padding: 25px; overflow-x: auto; }
        h2 { color: #334155; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background-color: #f8fafc; color: #475569; }
        .badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .badge-approved { background-color: #bbf7d0; color: #166534; }
        .badge-pending { background-color: #fef08a; color: #854d0e; }
        .btn-action { padding: 6px 12px; border-radius: 5px; text-decoration: none; font-size: 13px; color: #fff; background-color: #475569; }
    </style>
</head>
<body>
    <div class="navbar">
        <div style="font-size: 18px; font-weight: bold; color: #334155;">Admin Panel</div>
        <div>
            <a href="dashboard.php">Programs</a>
            <a href="manage_counsellors.php">Counsellors</a>
            <a href="manage_participants.php">Participants</a>
            <a href="../auth/logout.php" style="color: #ef4444;">Logout</a>
        </div>
    </div>
    <div class="container">
        <div class="card">
            <h2>Manage Wellness Programs</h2>
            <table>
                <thead>
                    <tr><th>ID</th><th>Title</th><th>Counsellor</th><th>Date & Time</th><th>Status</th><th>Approval</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td><?php echo htmlspecialchars($row['counsellor_name']); ?></td>
                        <td><?php echo date('d M Y, h:i A', strtotime($row['session_datetime'])); ?></td>
                        <td><?php echo $row['session_status']; ?></td>
                        <td><span class="badge badge-<?php echo strtolower($row['approval_status']); ?>"><?php echo $row['approval_status']; ?></span></td>
                        <td>
                            <?php if($row['approval_status'] == 'Pending'): ?>
                                <a href="process_approval.php?id=<?php echo $row['id']; ?>&action=approve" class="btn-action">Approve</a>
                            <?php else: ?>
                                <span style="color: #94a3b8; font-size: 13px;">Action Taken</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>