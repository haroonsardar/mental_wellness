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

// Fetch Counsellor's Approved & Active Programs
$programs_query = "SELECT id, title, session_datetime FROM programs 
                   WHERE counsellor_id = '$counsellor_id' AND approval_status = 'Approved' AND session_status = 'Active'";
$programs_result = mysqli_query($conn, $programs_query);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!$counsellor_id) {
        $error = "You don't have an assigned counsellor to book a session with.";
    } else {
        $request_type = $_POST['request_type'];
        
        if ($request_type == 'existing') {
            $program_id = intval($_POST['program_id']);
            // Get datetime of the selected program
            $p_query = "SELECT session_datetime FROM programs WHERE id = $program_id";
            $p_res = mysqli_query($conn, $p_query);
            $p_data = mysqli_fetch_assoc($p_res);
            $requested_datetime = $p_data['session_datetime'];
            
            $insert_query = "INSERT INTO session_bookings (participant_id, counsellor_id, program_id, requested_datetime, status) 
                             VALUES ($participant_id, $counsellor_id, $program_id, '$requested_datetime', 'Pending')";
        } else {
            $requested_datetime = mysqli_real_escape_string($conn, $_POST['custom_datetime']);
            $insert_query = "INSERT INTO session_bookings (participant_id, counsellor_id, program_id, requested_datetime, status) 
                             VALUES ($participant_id, $counsellor_id, NULL, '$requested_datetime', 'Pending')";
        }
        
        if (mysqli_query($conn, $insert_query)) {
            $success = "Session request sent to your counsellor! You will be notified once approved.";
        } else {
            $error = "Failed to send request: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book a Session</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f5f7; margin: 0; padding: 0; }
        .navbar { background-color: #ffffff; border-bottom: 2px solid #cbd5e1; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { text-decoration: none; color: #475569; font-weight: 600; margin-left: 20px; }
        .container { padding: 40px; display: flex; justify-content: center; }
        .form-card { background-color: #ffffff; padding: 30px; border-radius: 10px; border: 1px solid #cbd5e1; box-shadow: 0 4px 15px rgba(0,0,0,0.03); width: 100%; max-width: 550px; }
        h2 { margin-top: 0; color: #334155; text-align: center; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 8px; color: #475569; font-weight: 600; font-size: 14px; }
        select, input[type="datetime-local"] { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 5px; box-sizing: border-box; font-family: inherit; }
        .btn { width: 100%; padding: 12px; background-color: #475569; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; margin-top: 10px; font-weight: bold; }
        .btn:hover { background-color: #334155; }
        .msg { padding: 10px; margin-bottom: 15px; border-radius: 5px; text-align: center; }
        .msg-success { background-color: #bbf7d0; color: #166534; }
        .msg-error { background-color: #fecaca; color: #991b1b; }
        .radio-group { display: flex; gap: 20px; margin-bottom: 20px; }
    </style>
    <script>
        function toggleRequestType() {
            var type = document.querySelector('input[name="request_type"]:checked').value;
            if (type === 'existing') {
                document.getElementById('existing_program_div').style.display = 'block';
                document.getElementById('custom_time_div').style.display = 'none';
                document.getElementById('program_select').required = true;
                document.getElementById('custom_dt').required = false;
            } else {
                document.getElementById('existing_program_div').style.display = 'none';
                document.getElementById('custom_time_div').style.display = 'block';
                document.getElementById('program_select').required = false;
                document.getElementById('custom_dt').required = true;
            }
        }
    </script>
</head>
<body onload="toggleRequestType()">

    <div class="navbar">
        <div style="font-weight: bold; color: #334155;">Participant Panel</div>
        <div>
            <a href="dashboard.php">Back to Dashboard</a>
        </div>
    </div>

    <div class="container">
        <div class="form-card">
            <h2>Request Counselling Session</h2>
            
            <?php if($success): ?> <div class="msg msg-success"><?php echo $success; ?></div> <?php endif; ?>
            <?php if($error): ?> <div class="msg msg-error"><?php echo $error; ?></div> <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group radio-group">
                    <label><input type="radio" name="request_type" value="existing" checked onchange="toggleRequestType()"> Join Scheduled Session</label>
                    <label><input type="radio" name="request_type" value="custom" onchange="toggleRequestType()"> Request Custom Time</label>
                </div>

                <div class="form-group" id="existing_program_div">
                    <label>Select Available Program</label>
                    <select name="program_id" id="program_select">
                        <option value="" disabled selected>Choose a session...</option>
                        <?php if($programs_result && mysqli_num_rows($programs_result) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($programs_result)): ?>
                                <option value="<?php echo $row['id']; ?>">
                                    <?php echo htmlspecialchars($row['title']) . " - " . date('d M, h:i A', strtotime($row['session_datetime'])); ?>
                                </option>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <option value="" disabled>No active programs available.</option>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="form-group" id="custom_time_div" style="display:none;">
                    <label>Preferred Date & Time</label>
                    <input type="datetime-local" name="custom_datetime" id="custom_dt">
                </div>

                <button type="submit" class="btn">Send Request</button>
            </form>
        </div>
    </div>

</body>
</html>