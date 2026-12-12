
<?php
include 'dbconnect.php';

session_name("HomeFix");
session_start();

// If the customer is already logged in, redirect to the homepage
if (isset($_SESSION['Login']) && !empty($_SESSION['Login'])) {
    header('Location: index.php');
    exit();
}

$Name = $Email = "";
$Password = $Cpassword = "";

$NameErr = $EmailErr = $PasswordErr = $CpasswordErr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $flag = true;

    // Name validation
    $Name = trim($_POST['Name'] ?? '');

    if (empty($Name)) {
        $NameErr = "Name can't be empty";
        $flag = false;
    }

    // Email validation
    $Email = trim($_POST['Email'] ?? '');

    if (empty($Email)) {
        $EmailErr = "Email can't be empty";
        $flag = false;
    } elseif (!preg_match('/^[A-Za-z]+\.[0-9]{2}@gmail\.com$/', $Email)) {
        $EmailErr = "Email must be in format name.12@gmail.com";
        $flag = false;
    } else {

        // Check whether email already exists
        $checkStmt = mysqli_prepare(
            $conn,
            "SELECT Email FROM userdata WHERE Email = ?"
        );

        mysqli_stmt_bind_param($checkStmt, "s", $Email);
        mysqli_stmt_execute($checkStmt);

        $checkResult = mysqli_stmt_get_result($checkStmt);

        if (mysqli_num_rows($checkResult) > 0) {
            $EmailErr = "Email already exists";
            $flag = false;
        }

        mysqli_stmt_close($checkStmt);
    }

    // Password validation
    $Password = $_POST['Password'] ?? '';

    if (empty($Password)) {
        $PasswordErr = "Password can't be empty";
        $flag = false;
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{6,}$/', $Password)) {
        $PasswordErr = "Password must be 6+ chars with upper, lower, digit";
        $flag = false;
    }

    // Confirm password validation
    $Cpassword = $_POST['Cpassword'] ?? '';

    if (empty($Cpassword)) {
        $CpasswordErr = "Confirm Password can't be empty";
        $flag = false;
    } elseif ($Cpassword !== $Password) {
        $CpasswordErr = "Passwords do not match";
        $flag = false;
    }

    // Register customer if all validations pass
    if ($flag) {

        // Hash password securely
        $hashedPassword = password_hash($Password, PASSWORD_DEFAULT);

        $insertStmt = mysqli_prepare(
            $conn,
            "INSERT INTO userdata (Name, Email, Password) VALUES (?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $insertStmt,
            "sss",
            $Name,
            $Email,
            $hashedPassword
        );

        if (mysqli_stmt_execute($insertStmt)) {

            echo "<script>
                alert('Registration successful! Please login.');
                window.location.href = 'login.php';
            </script>";

            mysqli_stmt_close($insertStmt);
            exit();

        } else {
            echo "<script>alert('Error saving to database. Please try again.');</script>";
        }

        mysqli_stmt_close($insertStmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>

    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f2f2f2;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    h1 {
        margin-top: 40px;
        color: #333;
    }

    .container {
        background-color: #fff;
        padding: 25px;
        margin-top: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        width: 320px;
    }

    label {
        display: block;
        margin-top: 10px;
        color: #333;
        font-weight: bold;
    }

    input[type="text"],
    input[type="password"] {
        width: 100%;
        padding: 8px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 5px;
        box-sizing: border-box;
    }

    input[type="submit"] {
        width: 100%;
        margin-top: 15px;
        padding: 10px;
        background: linear-gradient(to right, #009688, #4caf50);
        border: none;
        color: white;
        font-weight: bold;
        border-radius: 5px;
        cursor: pointer;
    }

    input[type="submit"]:hover {
        background: linear-gradient(to right, #2c7a73ff, #228725ff);
    }

    a {
        color: black;
        text-decoration: none;
    }

    .login {
        text-align: center;
    }

    header {
        background: linear-gradient(to right, #009688, #4caf50);
        color: white;
        padding-bottom: 0;
        width: 100%;
        text-align: center;
    }

    nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 20px;
        width: 100%;
        box-sizing: border-box;
    }

    .hero {
        text-align: center;
        margin-top: 40px;
    }

    .hero h1 {
        font-size: 2.5em;
        margin-bottom: 10px;
        color: white;
    }

    .hero p {
        font-size: 1.2em;
        margin-bottom: 20px;
    }

    .logo {
        font-size: 1.8em;
        font-weight: bold;
    }

    .error {
        color: red;
        font-size: 13px;
        margin: 5px 0;
    }
    </style>
</head>

<body>

<header>
    <nav>
        <div class="logo">HomeFix</div>
    </nav>

    <div class="hero">
        <h1>Book a Trusted Service</h1>
        <p>Fast, Reliable, and Affordable Home Services</p>
    </div>
</header>

<h2>Registration Form</h2>

<form action="" method="POST">
    <div class="container">

        <label for="Name">Name:</label>
        <input
            type="text"
            id="Name"
            name="Name"
            value="<?= htmlspecialchars($Name, ENT_QUOTES, 'UTF-8') ?>"
            required
        >
        <p class="error"><?= htmlspecialchars($NameErr, ENT_QUOTES, 'UTF-8') ?></p>

        <label for="Email">Email:</label>
        <input
            type="text"
            id="Email"
            name="Email"
            value="<?= htmlspecialchars($Email, ENT_QUOTES, 'UTF-8') ?>"
            required
        >
        <p class="error"><?= htmlspecialchars($EmailErr, ENT_QUOTES, 'UTF-8') ?></p>

        <label for="Password">Password:</label>
        <input
            type="password"
            id="Password"
            name="Password"
            required
        >
        <p class="error"><?= htmlspecialchars($PasswordErr, ENT_QUOTES, 'UTF-8') ?></p>

        <label for="Cpassword">Confirm Password:</label>
        <input
            type="password"
            id="Cpassword"
            name="Cpassword"
            required
        >
        <p class="error"><?= htmlspecialchars($CpasswordErr, ENT_QUOTES, 'UTF-8') ?></p>

        <input type="submit" name="Submit" value="Signup">

        <div class="login">
            <label>
                Already a user? <a href="login.php">Login</a>
            </label>
        </div>

    </div>
</form>

</body>
</html>
