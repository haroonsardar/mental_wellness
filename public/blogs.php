<?php
session_start();
require_once '../config/db_connect.php';

// Fetch all resources (Blogs, Tips, Articles) along with the Counsellor's name
$query = "SELECT r.*, u.full_name AS counsellor_name 
          FROM resources r 
          JOIN users u ON r.counsellor_id = u.id 
          ORDER BY r.created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mental Health Blogs & Resources</title>
    <style>
        /* White Smokyy Theme */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f5f7; color: #333; margin: 0; padding: 0; }
        .navbar { background-color: #ffffff; border-bottom: 2px solid #cbd5e1; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        /* Margin-left updated to 20px to match dashboard exactly */
        .navbar a { text-decoration: none; color: #475569; font-weight: 600; margin-left: 20px; font-size: 14px; }
        .navbar a:hover { color: #1e293b; text-decoration: underline; }
        .container { padding: 40px; max-width: 1000px; margin: auto; }
        
        .blog-card { background-color: #ffffff; border-radius: 10px; border: 1px solid #cbd5e1; box-shadow: 0 4px 15px rgba(0,0,0,0.03); padding: 30px; margin-bottom: 25px; transition: 0.3s; }
        .blog-card:hover { box-shadow: 0 6px 20px rgba(0,0,0,0.06); transform: translateY(-2px); }
        .blog-title { color: #334155; margin-top: 0; margin-bottom: 10px; font-size: 24px; }
        .meta-info { font-size: 13px; color: #64748b; margin-bottom: 20px; display: flex; gap: 15px; align-items: center; }
        
        .badge { padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .badge-blog { background-color: #e0e7ff; color: #3730a3; }
        .badge-tip { background-color: #fef08a; color: #854d0e; }
        .badge-article { background-color: #dcfce3; color: #166534; }
        
        .blog-content { color: #475569; line-height: 1.7; font-size: 15px; white-space: pre-wrap; }
        
        .header-section { text-align: center; margin-bottom: 40px; }
        .header-section h1 { color: #334155; font-size: 32px; margin-bottom: 10px; }
        .header-section p { color: #64748b; font-size: 16px; }
    </style>
</head>
<body>

    <div class="navbar">
        <div style="font-size: 18px; font-weight: bold; color: #334155;">
            <?php 
            if(isset($_SESSION['full_name'])) {
                echo "Welcome, " . htmlspecialchars($_SESSION['full_name']);
            } else {
                echo "Wellness Resources";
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
        <div class="header-section">
            <h1>Mental Health Articles & Tips</h1>
            <p>Explore resources shared by our professional counsellors to support your well-being.</p>
        </div>

        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="blog-card">
                <h2 class="blog-title"><?php echo htmlspecialchars($row['title']); ?></h2>
                
                <div class="meta-info">
                    <span class="badge badge-<?php echo strtolower($row['type']); ?>"><?php echo htmlspecialchars($row['type']); ?></span>
                    <span>By <strong><?php echo htmlspecialchars($row['counsellor_name']); ?></strong></span>
                    <span>Published on: <?php echo date('d M Y', strtotime($row['created_at'])); ?></span>
                </div>

                <div class="blog-content"><?php echo htmlspecialchars($row['content']); ?></div>
            </div>
        <?php endwhile; ?>

        <?php if(mysqli_num_rows($result) == 0): ?>
            <div style="text-align: center; color: #94a3b8; padding: 40px; background: #fff; border-radius: 10px; border: 1px solid #cbd5e1;">
                No resources or blogs have been published yet. Check back later!
            </div>
        <?php endif; ?>

    </div>

</body>
</html>