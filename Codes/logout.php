<?php
session_name("HomeFix");
session_start();
session_destroy();
header('Location:http://localhost/WT%20Project/login.php');
?>
