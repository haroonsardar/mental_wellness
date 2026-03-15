<?php
session_start();
require_once '../config/db_connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

if (isset($_GET['toggle_id']) && isset($_GET['current_status'])) {
    $id = intval($_GET['toggle_id']);
    $new_status = ($_GET['current_status'] == 'active') ? 'inactive' : 'active';
    mysqli_query($conn, "UPDATE users SET status = '$new_status' WHERE id = $id AND role = 'participant'");
    header("Location: manage_participants.php");
    exit();
}

$query = "SELECT u.*, c.full_name AS counsellor_name FROM users u LEFT JOIN users c ON u.preferred_counsellor_id = c.id WHERE u.role = 'participant' ORDER BY u.id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Participants</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f5f7; color: #333; margin: 0; padding: 0; }
        .navbar { background-color: #ffffff; border-bottom: 2px solid #cbd5e1; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .navbar a { text-decoration: none; color: #475569; font-weight: 600; margin-left: 20px; font-size: 14px; }
        .navbar a:hover { color: #1e293b; text-decoration: underline; }
        .container { padding: 40px; max-width: 1200px; margin: auto; }
        .card { background-color: #ffffff; border-radius: 10px; border: 1px solid #cbd5e1; padding: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background-color: #f8fafc; color: #475569; }
        .status-active { color: #166534; font-weight: bold; }
        .status-inactive { color: #991b1b; font-weight: bold; }
        .btn-status { padding: 6px 12px; border-radius: 5px; text-decoration: none; font-size: 13px; border: 1px solid #cbd5e1; color: #475569; background-color: #f8fafc; }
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
            <h2>Manage Participants</h2>
            <table>
                <thead>
                    <tr><th>ID</th><th>Full Name</th><th>Email</th><th>Counsellor</th><th>Status</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo $row['counsellor_name'] ? htmlspecialchars($row['counsellor_name']) : 'None'; ?></td>
                        <td class="status-<?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></td>
                        <td>
                            <a href="manage_participants.php?toggle_id=<?php echo $row['id']; ?>&current_status=<?php echo $row['status']; ?>" class="btn-status">
                                Make <?php echo ($row['status'] == 'active') ? 'Inactive' : 'Active'; ?>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>