
<?php
session_name("HomeFix");
session_start();

require_once 'dbconnect.php';

// Protect homepage: only logged-in customers can access it
if (!isset($_SESSION['Login']) || empty($_SESSION['Login'])) {
    header("Location: registration.php");
    exit();
}

$email = $_SESSION['Login'];

// Fetch authenticated customer details
$sql = "SELECT Id, Name, Email FROM userdata WHERE Email = ? LIMIT 1";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Unable to load your account. Please try again later.");
}

mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

// End session if customer account no longer exists
if (!$user) {
    $_SESSION = [];
    session_destroy();

    header("Location: login.php");
    exit();
}

$customerName = $user['Name'];
$customerEmail = $user['Email'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>HomeFix | Home Services Made Easy</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar">

        <a href="index.php" class="logo">
            HOME<span>FIX</span>
        </a>

        <div class="nav-links">
            <a href="index.php" class="active">Home</a>
            <a href="index.php#services">Services</a>
            <a href="viewbookings.php">My Bookings</a>
            <a href="about.php">About Us</a>
            <a href="logout.php" class="logout-link">Log Out</a>
        </div>

        <div class="nav-user">
            Welcome, <strong>
                <?php echo htmlspecialchars($customerName, ENT_QUOTES, 'UTF-8'); ?>
            </strong>
        </div>

    </nav>


    <!-- Hero Section -->
    <section class="hero">

        <div class="hero-content">

            <h1>
                Your Home Deserves the Best Care
            </h1>

            <p>
                From plumbing and electrical repairs to cleaning and
                appliance servicing, HomeFix connects you with reliable
                home services whenever you need them.
            </p>

            <a href="booknow.php" class="btn btn-secondary">
                Book a Service
            </a>

        </div>

    </section>


    <!-- Welcome Section -->
    <section class="section">

        <div class="section-title">

            <h2>
                Welcome to HomeFix
            </h2>

            <p>
                Making home maintenance simpler, easier and more convenient.
            </p>

        </div>

        <div class="card" style="text-align:center; max-width:900px; margin:0 auto;">

            <h2>
                Hello,
                <?php echo htmlspecialchars($customerName, ENT_QUOTES, 'UTF-8'); ?>!
            </h2>

            <p>
                Thank you for choosing HomeFix. Explore our services and
                schedule your next home service appointment with ease.
            </p>

            <a href="viewbookings.php" class="btn">
                View My Bookings
            </a>

        </div>

    </section>


    <!-- Services Section -->
    <section class="section" id="services">

        <div class="section-title">

            <h2>Our Services</h2>

            <p>
                Professional solutions for your everyday home maintenance needs.
            </p>

        </div>

        <div class="services-grid">

            <!-- Plumbing -->
            <div class="service-card">

                <img
                    src="https://cdn-icons-png.flaticon.com/512/2933/2933245.png"
                    alt="Plumbing service"
                >

                <h3>Plumbing</h3>

                <p>
                    Get help with leaking pipes, blocked drains,
                    water connections and other plumbing problems.
                </p>

                <a href="booknow.php" class="btn">
                    Book Now
                </a>

            </div>


            <!-- Electrical -->
            <div class="service-card">

                <img
                    src="https://cdn-icons-png.flaticon.com/512/2942/2942789.png"
                    alt="Electrical service"
                >

                <h3>Electrical</h3>

                <p>
                    Find solutions for electrical faults, wiring,
                    lighting installations and household electrical repairs.
                </p>

                <a href="booknow.php" class="btn">
                    Book Now
                </a>

            </div>


            <!-- House Cleaning -->
            <div class="service-card">

                <img
                    src="https://cdn-icons-png.flaticon.com/512/995/995016.png"
                    alt="House cleaning service"
                >

                <h3>House Cleaning</h3>

                <p>
                    Keep your home fresh and comfortable with
                    professional household cleaning services.
                </p>

                <a href="booknow.php" class="btn">
                    Book Now
                </a>

            </div>


            <!-- Appliance Servicing -->
            <div class="service-card">

                <img
                    src="https://cdn-icons-png.flaticon.com/512/3659/3659899.png"
                    alt="Appliance servicing"
                >

                <h3>Appliance Servicing</h3>

                <p>
                    Get assistance with household appliance maintenance,
                    troubleshooting and servicing.
                </p>

                <a href="booknow.php" class="btn">
                    Book Now
                </a>

            </div>

        </div>

    </section>


    <!-- Call to Action -->
    <section class="section" style="padding-top:0;">

        <div class="hero" style="min-height:280px; border-radius:12px;">

            <div class="hero-content">

                <h2 style="font-size:32px;">
                    Need Help Around Your Home?
                </h2>

                <p>
                    Schedule your service today and let HomeFix
                    make home maintenance easier.
                </p>

                <a href="booknow.php" class="btn btn-secondary">
                    Schedule a Service
                </a>

            </div>

        </div>

    </section>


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
