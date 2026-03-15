<?php
session_start();
require_once '../config/db_connect.php';

// Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'counsellor') {
    header("Location: ../auth/login.php");
    exit();
}

// Check if ID is passed
if (isset($_GET['id'])) {
    $program_id = intval($_GET['id']);
    $counsellor_id = $_SESSION['user_id'];
    
    // Security check: Delete WHERE id=$program_id AND counsellor_id=$counsellor_id
    // Yeh ensure karega ke koi bhi user URL change kar ke doosre ka data delete na kar sakay
    $query = "DELETE FROM programs WHERE id = $program_id AND counsellor_id = $counsellor_id";
    
    mysqli_query($conn, $query);
}

// Har haal mein wapas dashboard redirect kar do
header("Location: dashboard.php");
exit();
?>