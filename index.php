<?php
session_start();

// Agar koi login hai toh uske dashboard par redirect kar dein
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') { header("Location: admin/dashboard.php"); exit(); }
    elseif ($_SESSION['role'] == 'counsellor') { header("Location: counsellor/dashboard.php"); exit(); }
    elseif ($_SESSION['role'] == 'participant') { header("Location: participant/dashboard.php"); exit(); }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mental Wellness - Professional Support</title>
    <style>
        /* White Smoky Premium Theme */
        body { margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8fafc; color: #334155; }
        
        /* Navbar Styling */
        .navbar { background-color: #ffffff; border-bottom: 2px solid #cbd5e1; padding: 15px 50px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .navbar .logo { font-size: 20px; font-weight: bold; color: #1e293b; text-decoration: none; }
        .navbar-links a { text-decoration: none; color: #475569; font-weight: 600; margin-left: 25px; font-size: 14px; transition: 0.3s; }
        .navbar-links a:hover { color: #1e293b; }
        .btn-login-nav { background-color: #475569; color: white !important; padding: 8px 18px; border-radius: 5px; }

        /* Hero Section */
        .hero { padding: 100px 50px; text-align: center; background: linear-gradient(180deg, #ffffff 0%, #f1f5f9 100%); }
        .hero h1 { font-size: 42px; color: #1e293b; margin-bottom: 20px; letter-spacing: -1px; }
        .hero p { font-size: 18px; color: #64748b; max-width: 700px; margin: 0 auto 40px; line-height: 1.6; }
        
        .main-btn-group { display: flex; justify-content: center; gap: 20px; }
        .btn { text-decoration: none; padding: 15px 35px; border-radius: 8px; font-size: 16px; font-weight: 600; transition: 0.4s; }
        .btn-primary { background-color: #475569; color: white; border: 1px solid #475569; }
        .btn-primary:hover { background-color: #1e293b; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .btn-outline { background-color: transparent; color: #475569; border: 2px solid #475569; }
        .btn-outline:hover { background-color: #f1f5f9; }

        /* Features Section */
        .features { padding: 80px 50px; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; max-width: 1200px; margin: auto; }
        .feature-card { background: white; padding: 30px; border-radius: 12px; border: 1px solid #e2e8f0; text-align: center; transition: 0.3s; }
        .feature-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .feature-card h3 { color: #334155; margin-bottom: 15px; }
        .feature-card p { color: #64748b; font-size: 14px; line-height: 1.5; }

        .footer { padding: 40px; text-align: center; color: #94a3b8; font-size: 14px; border-top: 1px solid #e2e8f0; margin-top: 50px; }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="logo">MentalWellness</a>
        <div class="navbar-links">
            <a href="public/programs.php">View Programs</a>
            <a href="public/blogs.php">View Blogs</a>
            <a href="auth/register.php">Create Account</a>
            <a href="auth/login.php" class="btn-login-nav">Login</a>
        </div>
    </nav>

    <header class="hero">
        <h1>Your Mental Health Matters</h1>
        <p>A safe space for workplaces and institutions to manage wellness, track moods, and connect with professional support—all in one place.</p>
        <div class="main-btn-group">
            <a href="auth/register.php" class="btn btn-primary">Join the Program</a>
            <a href="public/programs.php" class="btn btn-outline">Explore as Visitor</a>
        </div>
    </header>

    <section class="features">
        <div class="feature-card">
            <h3>Mood Tracking</h3>
            <p>Participants can securely share their daily moods with assigned counsellors for proactive care.</p>
        </div>
        <div class="feature-card">
            <h3>Expert Sessions</h3>
            <p>Schedule virtual consultations via Google Meet with certified wellness professionals.</p>
        </div>
        <div class="feature-card">
            <h3>Wellness Blogs</h3>
            <p>Access a library of mental health resources and tips curated by our expert team.</p>
        </div>
        <div class="feature-card">
            <h3>Privacy First</h3>
            <p>Data security and user privacy are our top priorities for a supportive environment.</p>
        </div>
    </section>

    <footer class="footer">
        &copy; <?php echo date("Y"); ?> Mental Wellness Program Management System. All rights reserved.
    </footer>

</body>
</html>