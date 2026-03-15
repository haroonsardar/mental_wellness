<?php
session_start();
require_once '../config/db_connect.php';

// Base Query
$query = "SELECT p.*, c.full_name AS counsellor_name 
          FROM programs p 
          JOIN users c ON p.counsellor_id = c.id 
          WHERE p.approval_status = 'Approved' AND p.session_status = 'Active'";

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $query .= " AND (p.title LIKE '%$search%' OR p.description LIKE '%$search%')";
}

if (isset($_GET['date']) && !empty($_GET['date'])) {
    $date = mysqli_real_escape_string($conn, $_GET['date']);
    $query .= " AND DATE(p.session_datetime) = '$date'";
}

$query .= " ORDER BY p.session_datetime ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Public Resources & Programs</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f5f7; color: #333; margin: 0; padding: 0; }
        .navbar { background-color: #ffffff; border-bottom: 2px solid #cbd5e1; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        /* Margin-left updated to 20px */
        .navbar a { text-decoration: none; color: #475569; font-weight: 600; margin-left: 20px; font-size: 14px; }
        .navbar a:hover { color: #1e293b; text-decoration: underline; }
        .container { padding: 40px; max-width: 1200px; margin: auto; }
        .search-bar { background-color: #ffffff; padding: 20px; border-radius: 10px; border: 1px solid #cbd5e1; display: flex; gap: 15px; margin-bottom: 30px; }
        .search-bar input[type="text"], .search-bar input[type="date"] { padding: 10px; border: 1px solid #cbd5e1; border-radius: 5px; flex: 1; font-family: inherit; }
        .btn-search { padding: 10px 20px; background-color: #475569; color: white; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; }
        .btn-search:hover { background-color: #334155; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
        .program-card { background-color: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
        .program-card h3 { color: #334155; margin-top: 0; margin-bottom: 10px; font-size: 18px; }
        .program-card p { color: #64748b; font-size: 14px; margin-bottom: 10px; line-height: 1.5; }
        .meta-info { font-size: 13px; font-weight: bold; color: #475569; margin-bottom: 5px; }
        .share-btn { display: inline-block; margin-top: 15px; font-size: 13px; color: #3b82f6; text-decoration: none; border: 1px solid #3b82f6; padding: 5px 10px; border-radius: 4px; }
        .share-btn:hover { background-color: #eff6ff; }
    </style>
</head>
<body>

    <div class="navbar">
        <div style="font-size: 18px; font-weight: bold; color: #334155;">
            <?php 
            if(isset($_SESSION['full_name'])) {
                echo "Welcome, " . htmlspecialchars($_SESSION['full_name']);
            } else {
                echo "Wellness Public Directory";
            }
            ?>
        </div>
        <div>
            <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'counsellor'): ?>
                <a href="../counsellor/dashboard.php">My Programs</a>
                <a href="../counsellor/session_requests.php">Session Requests</a>
                <a href="../counsellor/review_moods.php">Review Moods</a>
                <a href="blogs.php">View Blogs</a>
                <a href="../auth/logout.php" style="color: #ef4444;">Logout</a>

            <?php elseif(isset($_SESSION['role']) && $_SESSION['role'] == 'participant'): ?>
                <a href="../participant/dashboard.php">Dashboard</a>
                <a href="../participant/submit_mood.php">Submit Mood</a>
                <a href="../participant/book_session.php">Book Session</a>
                <a href="programs.php">View Programs</a>
                <a href="blogs.php">View Blogs</a>
                <a href="../auth/logout.php" style="color: #ef4444;">Logout</a>

            <?php elseif(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                <a href="../admin/dashboard.php">Programs</a>
                <a href="../admin/manage_counsellors.php">Counsellors</a>
                <a href="../admin/manage_participants.php">Participants</a>
                <a href="../auth/logout.php" style="color: #ef4444;">Logout</a>

            <?php else: ?>
                <a href="programs.php">View Programs</a>
                <a href="blogs.php">View Blogs</a>
                <a href="../index.php">Home</a>
                <a href="../auth/login.php">Login</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="container">
        <form class="search-bar" method="GET" action="">
            <input type="text" name="search" placeholder="Search by topic, keyword, or title..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            <input type="date" name="date" value="<?php echo isset($_GET['date']) ? htmlspecialchars($_GET['date']) : ''; ?>">
            <button type="submit" class="btn-search">Search Programs</button>
            <a href="programs.php" style="padding: 10px 20px; text-decoration: none; background: #e2e8f0; color: #334155; border-radius: 5px; font-weight: bold;">Reset</a>
        </form>

        <div class="grid">
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="program-card">
                <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                <div class="meta-info">Counsellor: <?php echo htmlspecialchars($row['counsellor_name']); ?></div>
                <div class="meta-info">Date: <?php echo date('d M Y, h:i A', strtotime($row['session_datetime'])); ?></div>
                <p><?php echo htmlspecialchars(substr($row['description'], 0, 100)) . '...'; ?></p>
                <a href="mailto:?subject=Check out this wellness session&body=Session: <?php echo urlencode($row['title']); ?>. Join the platform to participate!" class="share-btn">Email Share</a>
            </div>
            <?php endwhile; ?>
            
            <?php if(mysqli_num_rows($result) == 0): ?>
                <div style="grid-column: 1 / -1; text-align: center; color: #94a3b8; padding: 40px;">No programs found matching your criteria.</div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>