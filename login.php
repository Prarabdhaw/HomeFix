
<?php
include 'dbconnect.php';

session_name("HomeFix");
session_start();

// Redirect if customer is already logged in
if (isset($_SESSION['Login']) && !empty($_SESSION['Login'])) {
    header('Location: index.php');
    exit();
}

$loginMessage = "";

// Handle login submission
if (isset($_POST['Submit'])) {

    $Email = trim($_POST['Email'] ?? '');
    $Password = $_POST['Password'] ?? '';

    // Validate input
    if (empty($Email) || empty($Password)) {
        $loginMessage = "Please enter your email and password.";
    }
    else {

        // Fetch customer information securely
        $stmt = mysqli_prepare(
            $conn,
            "SELECT Id, Name, Email, Password FROM userdata WHERE Email = ?"
        );

        mysqli_stmt_bind_param($stmt, "s", $Email);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        // Verify password securely
        if ($row && password_verify($Password, $row['Password'])) {

            // Regenerate session ID for security
            session_regenerate_id(true);

            $_SESSION['Login'] = $row['Email'];

            header('Location: index.php');
            exit();
        }
        else {
            $loginMessage = "Invalid email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - HomeFix</title>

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

        form {
            background-color: #fff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            width: 300px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background: linear-gradient(to right, #009688, #4caf50);
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-weight: bold;
        }

        input[type="submit"]:hover {
            background: linear-gradient(to right, #2c7a73ff, #228725ff);
        }

        label {
            font-weight: bold;
        }

        a {
            color: black;
            text-decoration: none;
        }

        .registration {
            text-align: center;
        }

        header {
            background: linear-gradient(to right, #009688, #4caf50);
            color: white;
            padding-bottom: 0px;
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

<h2>Login Form</h2>

<form action="" method="POST">

    <label for="email">Email:</label>

    <input
        type="email"
        name="Email"
        id="email"
        value="<?php echo htmlspecialchars($_POST['Email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
        required
    />

    <label for="password">Password:</label>

    <input
        type="password"
        name="Password"
        id="password"
        required
    />

    <input type="submit" value="Login" name="Submit">

    <br><br>

    <div class="registration">
        <label for="Registration">
            Create an account?
            <a href="registration.php">Register</a>
        </label>
    </div>

</form>

<?php
if (!empty($loginMessage)) {
    echo "<script>alert(" . json_encode($loginMessage) . ");</script>";
}
?>

</body>
</html>
