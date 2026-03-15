<?php
session_start();
require_once '../config/db_connect.php';

$error = '';
$success = '';

// Database se active counsellors fetch karein taake dropdown mein show kar sakein
$counsellors_query = "SELECT id, full_name FROM users WHERE role = 'counsellor' AND status = 'active'";
$counsellors_result = mysqli_query($conn, $counsellors_query);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    
    // Agar participant hai, toh uski selected counsellor ID fetch karein, warna NULL
    $preferred_counsellor_id = "NULL";
    if ($role === 'participant' && !empty($_POST['preferred_counsellor_id'])) {
        $preferred_counsellor_id = intval($_POST['preferred_counsellor_id']);
    }

    // Check karein ke email pehle se exist toh nahi karti
    $check_email = "SELECT id FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $check_email);
    
    if (mysqli_num_rows($result) > 0) {
        $error = "This email is already registered. Please login.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $status = 'active'; // Default status active hoga
        
        $query = "INSERT INTO users (full_name, email, password, role, status, preferred_counsellor_id) 
                  VALUES ('$full_name', '$email', '$hashed_password', '$role', '$status', $preferred_counsellor_id)";
        
        if (mysqli_query($conn, $query)) {
            $success = "Registration successful as " . ucfirst($role) . "! You can now login.";
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Mental Wellness System</title>
    <style>
        /* White Smokyy Theme */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f5f5f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
        .auth-container { background-color: #ffffff; padding: 40px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); width: 100%; max-width: 450px; border: 1px solid #cbd5e1; }
        h2 { color: #334155; margin-top: 0; text-align: center; margin-bottom: 25px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #475569; font-size: 14px; font-weight: 600; }
        input[type="text"], input[type="email"], input[type="password"], select { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 5px; box-sizing: border-box; font-size: 14px; font-family: inherit; }
        input:focus, select:focus { outline: none; border-color: #94a3b8; }
        .btn { width: 100%; padding: 12px; background-color: #475569; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; transition: 0.3s; margin-top: 10px; font-weight: bold; }
        .btn:hover { background-color: #334155; }
        .message { text-align: center; margin-bottom: 15px; font-size: 14px; padding: 10px; border-radius: 5px; }
        .error { background-color: #fecaca; color: #991b1b; }
        .success { background-color: #bbf7d0; color: #166534; }
        .link { display: block; text-align: center; margin-top: 20px; font-size: 14px; color: #64748b; text-decoration: none; }
        .link:hover { color: #334155; text-decoration: underline; }
        #counsellor_selection { display: none; } /* Default hidden */
    </style>
</head>
<body>

<div class="auth-container">
    <h2>Create an Account</h2>
    
    <?php if($error): ?> <div class="message error"><?php echo $error; ?></div> <?php endif; ?>
    <?php if($success): ?> <div class="message success"><?php echo $success; ?></div> <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="full_name" required placeholder="Enter your full name">
        </div>
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" required placeholder="Enter your email">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required placeholder="Create a strong password">
        </div>
        <div class="form-group">
            <label>I am registering as a:</label>
            <select name="role" id="user_role" required onchange="toggleCounsellorField()">
                <option value="" disabled selected>Select your role</option>
                <option value="participant">Participant</option>
                <option value="counsellor">Wellness Counsellor</option>
            </select>
        </div>
        
        <div class="form-group" id="counsellor_selection">
            <label>Select Preferred Counsellor</label>
            <select name="preferred_counsellor_id" id="pref_counsellor">
                <option value="" disabled selected>Choose a counsellor</option>
                <?php 
                // Database se aane wale counsellors ko dropdown mein print karna
                mysqli_data_seek($counsellors_result, 0); // Reset pointer
                while($row = mysqli_fetch_assoc($counsellors_result)): 
                ?>
                    <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['full_name']); ?></option>
                <?php endwhile; ?>
            </select>
            <small style="color: #64748b; font-size: 12px; display: block; margin-top: 5px;">Your mood check-ins will only be visible to this counsellor.</small>
        </div>

        <button type="submit" class="btn">Register Now</button>
    </form>
    <a href="login.php" class="link">Already have an account? Login here</a>
    <a href="../index.php" class="link" style="margin-top: 10px;">Back to Home</a>
</div>

<script>
    // JavaScript logic to show/hide the preferred counsellor dropdown
    function toggleCounsellorField() {
        var role = document.getElementById('user_role').value;
        var counsellorField = document.getElementById('counsellor_selection');
        var prefCounsellorSelect = document.getElementById('pref_counsellor');
        
        if (role === 'participant') {
            counsellorField.style.display = 'block';
            prefCounsellorSelect.required = true;
        } else {
            counsellorField.style.display = 'none';
            prefCounsellorSelect.required = false;
            prefCounsellorSelect.value = ""; // Reset value if switched back to counsellor
        }
    }
</script>

</body>
</html>