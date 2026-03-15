<?php
// Session start karo
session_start();

// Sari session variables ko free kar do
session_unset();

// Session destroy kar do
session_destroy();

// Wapas main index page ya login page par redirect kar do
header("Location: ../index.php");
exit();
?>