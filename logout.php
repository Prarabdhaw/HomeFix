
<?php
include 'dbconnect.php';

session_name("HomeFix");
session_start();

// Clear all session variables
session_unset();

// Destroy the current session
session_destroy();

// Redirect to login page
header('Location: login.php');
exit();
?>
