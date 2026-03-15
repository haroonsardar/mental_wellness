<?php
$host = "localhost";
$username = "root";     // Default XAMPP username
$password = "";         // Default XAMPP password (khali hota hai)
$dbname = "mental_wellness_db"; // Database ka naam

// Connection create karna
$conn = mysqli_connect($host, $username, $password, $dbname);

// Connection check karna
if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>