<?php
session_start();
require_once '../config/db_connect.php';

// Security Check: Sirf Participant access kar sakta hai
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'participant') {
    header("Location: ../auth/login.php");
    exit();
}

$participant_id = $_SESSION['user_id'];

// Participant ki details aur uske preferred counsellor ka naam fetch karna
$query = "SELECT u.preferred_counsellor_id, c.full_name AS counsellor_name 
          FROM users u 
          LEFT JOIN users c ON u.preferred_counsellor_id = c.id 
          WHERE u.id = $participant_id";
$result = mysqli_query($conn, $query);
$user_data = mysqli_fetch_assoc($result);
$counsellor_name = $user_data['counsellor_name'] ? $user_data['counsellor_name'] : "Not Assigned";

// Recent Mood Logs fetch karna
$mood_query = "SELECT * FROM mood_logs WHERE participant_id = $participant_id ORDER BY created_at DESC LIMIT 5";
$mood_result = mysqli_query($conn, $mood_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Participant Dashboard</title>
    <style>
        /* White Smokyy Theme */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f5f7; color: #333; margin: 0; padding: 0; }
        .navbar { background-color: #ffffff; border-bottom: 2px solid #cbd5e1; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .navbar a { text-decoration: none; color: #475569; font-weight: 600; margin-left: 20px; }
        .navbar a:hover { color: #1e293b; }
        .container { padding: 40px; max-width: 1200px; margin: auto; }
        .info-card { background-color: #e2e8f0; padding: 20px; border-radius: 8px; margin-bottom: 25px; border-left: 5px solid #475569; color: #334155; font-weight: bold; }
        .card { background-color: #ffffff; border-radius: 10px; border: 1px solid #cbd5e1; box-shadow: 0 4px 15px rgba(0,0,0,0.03); padding: 25px; overflow-x: auto; }
        .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        h2 { color: #334155; margin: 0; }
        .btn-add { background-color: #475569; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .btn-add:hover { background-color: #334155; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background-color: #f8fafc; color: #475569; font-weight: 600; }
        .mood-badge { padding: 5px 10px; border-radius: 20px; font-size: 13px; font-weight: bold; background-color: #f1f5f9; border: 1px solid #cbd5e1; }
    </style>
</head>
<body>

    <div class="navbar">
        <div style="font-size: 18px; font-weight: bold; color: #334155;">
            Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>
        </div>
        <div>
            <a href="dashboard.php">Dashboard</a>
            <a href="submit_mood.php">Submit Mood</a>
            <a href="book_session.php" style="color: #94a3b8;">Book Session</a>
            <a href="../auth/logout.php" style="color: #ef4444;">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="info-card">
            Your Assigned Counsellor: <?php echo htmlspecialchars($counsellor_name); ?>
        </div>

        <div class="card">
            <div class="header-flex">
                <h2>My Recent Mood Check-ins</h2>
                <a href="submit_mood.php" class="btn-add">+ Log Mood</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Mood Status</th>
                        <th>Notes / Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($mood_result)): ?>
                    <tr>
                        <td><?php echo date('d M Y, h:i A', strtotime($row['created_at'])); ?></td>
                        <td><span class="mood-badge"><?php echo htmlspecialchars($row['mood_status']); ?></span></td>
                        <td><?php echo htmlspecialchars($row['notes']); ?></td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if(mysqli_num_rows($mood_result) == 0): ?>
                    <tr>
                        <td colspan="3" style="text-align: center; color: #94a3b8; padding: 20px;">No mood check-ins logged yet.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>