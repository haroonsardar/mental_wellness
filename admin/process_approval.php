<?php
session_start();

// Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../config/db_connect.php';

// Check if ID and Action are passed in the URL
if (isset($_GET['id']) && isset($_GET['action'])) {
    $program_id = intval($_GET['id']); // Security: integer mein convert kiya SQL injection se bachne ke liye
    $action = $_GET['action'];

    // Determine the status based on action
    $new_status = ($action === 'approve') ? 'Approved' : (($action === 'disapprove') ? 'Disapproved' : 'Pending');

    if ($new_status !== 'Pending') {
        // Database update query
        $query = "UPDATE programs SET approval_status = '$new_status' WHERE id = $program_id";
        
        if (mysqli_query($conn, $query)) {
            // Success hone par wapas dashboard par bhej do
            header("Location: dashboard.php?msg=status_updated");
            exit();
        } else {
            echo "Error updating record: " . mysqli_error($conn);
        }
    }
} else {
    header("Location: dashboard.php");
    exit();
}
?>