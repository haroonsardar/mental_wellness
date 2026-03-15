<?php
session_start();
require_once '../config/db_connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'participant') {
    header("Location: ../auth/login.php");
    exit();
}

$participant_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Get assigned counsellor ID
$query = "SELECT preferred_counsellor_id FROM users WHERE id = $participant_id";
$result = mysqli_query($conn, $query);
$user_data = mysqli_fetch_assoc($result);
$counsellor_id = $user_data['preferred_counsellor_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!$counsellor_id) {
        $error = "You do not have an assigned counsellor to receive your check-ins.";
    } else {
        $mood_status = mysqli_real_escape_string($conn, $_POST['mood_status']);
        $notes = mysqli_real_escape_string($conn, $_POST['notes']);
        
        $insert_query = "INSERT INTO mood_logs (participant_id, counsellor_id, mood_status, notes) 
                         VALUES ($participant_id, $counsellor_id, '$mood_status', '$notes')";
        
        if (mysqli_query($conn, $insert_query)) {
            $success = "Mood check-in submitted successfully to your counsellor.";
        } else {
            $error = "Failed to submit mood: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submit Mood Check-in</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f5f7; margin: 0; padding: 0; }
        .navbar { background-color: #ffffff; border-bottom: 2px solid #cbd5e1; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { text-decoration: none; color: #475569; font-weight: 600; margin-left: 20px; }
        .container { padding: 40px; display: flex; justify-content: center; }
        .form-card { background-color: #ffffff; padding: 30px; border-radius: 10px; border: 1px solid #cbd5e1; box-shadow: 0 4px 15px rgba(0,0,0,0.03); width: 100%; max-width: 500px; }
        h2 { margin-top: 0; color: #334155; text-align: center; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 8px; color: #475569; font-weight: 600; font-size: 14px; }
        select, textarea { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 5px; box-sizing: border-box; font-family: inherit; font-size: 14px; }
        select:focus, textarea:focus { outline: none; border-color: #94a3b8; }
        .btn { width: 100%; padding: 12px; background-color: #475569; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; margin-top: 10px; font-weight: bold; }
        .btn:hover { background-color: #334155; }
        .msg { padding: 10px; margin-bottom: 15px; border-radius: 5px; text-align: center; }
        .msg-success { background-color: #bbf7d0; color: #166534; }
        .msg-error { background-color: #fecaca; color: #991b1b; }
    </style>
</head>
<body>

    <div class="navbar">
        <div style="font-weight: bold; color: #334155;">Participant Panel</div>
        <div>
            <a href="dashboard.php">Back to Dashboard</a>
        </div>
    </div>

    <div class="container">
        <div class="form-card">
            <h2>Log Your Mood</h2>
            
            <?php if($success): ?> <div class="msg msg-success"><?php echo $success; ?></div> <?php endif; ?>
            <?php if($error): ?> <div class="msg msg-error"><?php echo $error; ?></div> <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>How are you feeling today?</label>
                    <select name="mood_status" required>
                        <option value="" disabled selected>Select your mood</option>
                        <option value="Happy 😊">Happy 😊</option>
                        <option value="Neutral 😐">Neutral 😐</option>
                        <option value="Stressed 😟">Stressed 😟</option>
                        <option value="Anxious 😰">Anxious 😰</option>
                        <option value="Sad 😢">Sad 😢</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Additional Notes (Private to your counsellor)</label>
                    <textarea name="notes" rows="5" placeholder="Share why you are feeling this way or any thoughts you have..."></textarea>
                </div>
                <button type="submit" class="btn">Submit Check-in</button>
            </form>
        </div>
    </div>

</body>
</html>