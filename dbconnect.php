
<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "homefix";

// Establish database connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    error_log("HomeFix database connection failed: " . mysqli_connect_error());
    die("Unable to connect to the database. Please try again later.");
}

// Set character encoding
mysqli_set_charset($conn, "utf8mb4");

?>
