<?php

$conn = mysqli_connect(
    "sql212.infinityfree.com",
    "if0_43680922",
    "MpmIHlFkxxO",
    "if0_43680922_XXX"
);

if (!$conn) {
    die("Database connection failed.");
}

mysqli_set_charset($conn, "utf8mb4");

?>