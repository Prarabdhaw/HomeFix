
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

    <title>HomeFix - Online Service Booking</title>

    <link rel="stylesheet" href="index.css" />
</head>

<body>

<header>
    <nav>
        <div class="logo">HomeFix</div>

        <ul class="nav-links">
            <li></li>
            <li><a href="index.php">Home</a></li>
            <li><a href="#services">Services</a></li>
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

        <h1>Welcome, <?php echo $customerName; ?>!</h1>

        <br>

        <h1>Book Trusted Services at Your Doorstep</h1>

        <p>Fast, Reliable, and Affordable Home Services</p>

        <a href="booknow.php" class="btn">Book Now</a>

    </div>
</header>


<section class="services" id="services">

    <h2>Our Services</h2>

    <div class="service-cards">

        <div class="card">
            <img src="https://img.icons8.com/color/96/plumber.png"
                 alt="Plumber">

            <h3>Plumber</h3>

            <p>Expert plumbing services for leaks, repairs, and installations.</p>
        </div>


        <div class="card">
            <img src="https://img.icons8.com/?size=100&id=a89qqDGbpS4H&format=png&color=000000"
                 alt="Electrician">

            <h3>Electrician</h3>

            <p>Professional electrical repairs, fittings, and wiring support.</p>
        </div>


        <div class="card">
            <img src="https://img.icons8.com/color/96/broom.png"
                 alt="House Cleaning">

            <h3>House Cleaning</h3>

            <p>Deep cleaning services to keep your home sparkling clean.</p>
        </div>


        <div class="card">
            <img src="https://img.icons8.com/color/96/appliances.png"
                 alt="Appliance Servicing">

            <h3>Appliance Servicing</h3>

            <p>Servicing and repairs for your household appliances.</p>
        </div>

    </div>

</section>


<footer>
    <p>&copy; 2025 HomeFix. All rights reserved.</p>
</footer>

</body>
</html>
