
<?php
session_name("HomeFix");
session_start();

require_once 'dbconnect.php';

// Protect the page
if (!isset($_SESSION['Login']) || empty($_SESSION['Login'])) {
    header("Location: registration.php");
    exit();
}

$email = $_SESSION['Login'];

// Fetch authenticated customer details
$sql = "SELECT Name, Email FROM userdata WHERE Email = ? LIMIT 1";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Unable to load your account. Please try again later.");
}

mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

// Check whether the account still exists
if (!$user) {
    $_SESSION = [];
    session_destroy();

    header("Location: login.php");
    exit();
}

$customerName = $user['Name'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us | HomeFix</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar">

        <a href="index.php" class="logo">
            HOME<span>FIX</span>
        </a>

        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="index.php#services">Services</a>
            <a href="viewbookings.php">My Bookings</a>
            <a href="about.php" class="active">About Us</a>
            <a href="logout.php" class="logout-link">Log Out</a>
        </div>

        <div class="nav-user">
            Welcome,
            <strong>
                <?php echo htmlspecialchars($customerName, ENT_QUOTES, 'UTF-8'); ?>
            </strong>
        </div>

    </nav>


    <!-- Page Header -->
    <section class="page-header">

        <h1>About HomeFix</h1>

        <p>
            Making home maintenance simple, reliable and convenient.
        </p>

    </section>


    <!-- About Content -->
    <main class="container">

        <div class="about-content">

            <div class="card">

                <h2>Who We Are</h2>

                <p>
                    HomeFix is a home service booking platform designed
                    to make everyday household maintenance easier and
                    more convenient.
                </p>

                <p>
                    We understand that managing home repairs and
                    maintenance can be time-consuming. HomeFix provides
                    a convenient platform where customers can explore
                    different home services and schedule appointments
                    according to their needs.
                </p>

            </div>


            <div class="card">

                <h2>Our Mission</h2>

                <p>
                    Our mission is to simplify the process of finding
                    and booking home services by providing customers
                    with an accessible and user-friendly platform.
                </p>

                <p>
                    We aim to make household maintenance more organized
                    and convenient through a simple online booking
                    experience.
                </p>

            </div>


            <div class="card">

                <h2>What We Offer</h2>

                <p>
                    HomeFix provides access to the following home
                    service categories:
                </p>

                <ul style="padding-left:25px; color:#718096; line-height:2;">

                    <li>Plumbing services</li>

                    <li>Electrical repair and maintenance</li>

                    <li>House cleaning services</li>

                    <li>Household appliance servicing</li>

                </ul>

            </div>


            <div class="card">

                <h2>Why Choose HomeFix?</h2>

                <p>
                    <strong>Simple Booking:</strong>
                    Schedule home services through an easy-to-use platform.
                </p>

                <p>
                    <strong>Convenience:</strong>
                    Explore available service categories in one place.
                </p>

                <p>
                    <strong>Booking Management:</strong>
                    View, update and cancel your existing bookings.
                </p>

                <p>
                    <strong>Customer Focus:</strong>
                    We aim to provide a straightforward and convenient
                    booking experience.
                </p>

            </div>


            <!-- Call to Action -->
            <div class="card" style="text-align:center;">

                <h2>Experience HomeFix</h2>

                <p>
                    Ready to take care of your home?
                    Explore our services and schedule your next appointment.
                </p>

                <a href="booknow.php" class="btn">
                    Book a Service
                </a>

            </div>

        </div>

    </main>


    <!-- Footer -->
    <footer class="footer">

        <p>
            &copy; <?php echo date("Y"); ?> HomeFix.
            All rights reserved.
        </p>

        <p style="margin-top:8px;">
            Making home services simple and convenient.
        </p>

    </footer>

</body>
</html>
