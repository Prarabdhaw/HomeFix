
<?php
include 'dbconnect.php';

session_name("HomeFix");
session_start();

// Check whether the customer is logged in
if (!isset($_SESSION['Login']) || empty($_SESSION['Login'])) {
    header('Location: registration.php');
    exit();
}

$Profile = $_SESSION['Login'];

// Fetch customer information securely
$stmt = mysqli_prepare(
    $conn,
    "SELECT Id, Name, Email FROM userdata WHERE Email = ?"
);

mysqli_stmt_bind_param($stmt, "s", $Profile);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

// If the session belongs to a nonexistent user
if (!$row) {
    session_unset();
    session_destroy();

    header('Location: registration.php');
    exit();
}

// Escape output
$customerName = htmlspecialchars($row['Name'], ENT_QUOTES, 'UTF-8');
$customerEmail = htmlspecialchars($row['Email'], ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

    <title>About Us - HomeFix</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Roboto', sans-serif;
        }

        body {
            background-color: #f5f5f5;
            color: #333;
        }

        header {
            background: linear-gradient(to right, #009688, #4caf50);
            color: white;
            padding-bottom: 20px;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 60px;
        }

        .logo {
            font-size: 1.8em;
            font-weight: bold;
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 30px;
        }

        .nav-links li a {
            color: white;
            text-decoration: none;
            font-weight: 500;
        }

        .hero {
            text-align: center;
            margin-top: 40px;
        }

        .hero h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .hero p {
            font-size: 1.2em;
            margin-bottom: 20px;
        }

        .btn {
            background-color: #ffffff;
            color: #009688;
            padding: 12px 25px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            margin-top: 10px;
        }

        footer {
            background-color: #333;
            color: #fff;
            padding: 20px 0;
            text-align: center;
        }

        .about-section {
            max-width: 900px;
            margin: 60px auto;
            background-color: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .about-section h2 {
            font-size: 2em;
            color: #009688;
            margin-bottom: 20px;
            text-align: center;
        }

        .about-section p {
            font-size: 1.1em;
            line-height: 1.7;
            margin-bottom: 20px;
            text-align: justify;
        }
    </style>
</head>

<body>

<header>
    <nav>
        <div class="logo">HomeFix</div>

        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="index.php#services">Services</a></li>
            <li><a href="viewbookings.php">Bookings</a></li>
            <li><a href="about.php">About</a></li>

            <li>
                <a href="logout.php"
                   onclick="return confirm('Are you sure you want to Logout?')">
                    Log Out
                </a>
            </li>

            <li>
                <a href="#">
                    👤 <?php echo $customerEmail; ?>
                </a>
            </li>
        </ul>
    </nav>

    <div class="hero">
        <h1>About HomeFix</h1>
        <p>Your Trusted Partner for Home Services</p>
    </div>
</header>

<section class="about-section">

    <h2>Who We Are</h2>

    <p>
        HomeFix is a modern online platform dedicated to providing fast, reliable, and affordable home services at your doorstep. Whether you need a plumber, electrician, cleaner, or appliance technician, we’ve got the best professionals just a few clicks away.
    </p>

    <p>
        Founded in 2025, HomeFix was built with a mission to simplify everyday life. We understand how frustrating it can be to find trustworthy service providers. That’s why we connect you with verified and trained experts, ensuring quality, safety, and peace of mind.
    </p>

    <p>
        Our vision is to become Nepal’s most trusted service platform, bringing transparency and ease to your home care needs. With a growing network of skilled professionals, real-time booking, and secure payments, HomeFix is changing how home services work—one booking at a time.
    </p>

</section>

<footer>
    <p>&copy; 2025 HomeFix. All rights reserved.</p>
</footer>

</body>
</html>
