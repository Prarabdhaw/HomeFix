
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

// Fetch authenticated customer
$userSql = "SELECT Name, Email FROM userdata WHERE Email = ? LIMIT 1";
$userStmt = mysqli_prepare($conn, $userSql);

if (!$userStmt) {
    die("Unable to load your account. Please try again later.");
}

mysqli_stmt_bind_param($userStmt, "s", $email);
mysqli_stmt_execute($userStmt);

$userResult = mysqli_stmt_get_result($userStmt);
$user = mysqli_fetch_assoc($userResult);

mysqli_stmt_close($userStmt);

if (!$user) {
    $_SESSION = [];
    session_destroy();

    header("Location: login.php");
    exit();
}

$customerName = $user['Name'];
$customerEmail = $user['Email'];

// Fetch only this customer's bookings
$bookingSql = "SELECT BId, Name, Email, Phone, Address,
                      Service, VisitDate, VisitTime
               FROM bookings
               WHERE Email = ?
               ORDER BY BId DESC";

$bookingStmt = mysqli_prepare($conn, $bookingSql);

if (!$bookingStmt) {
    die("Unable to load your bookings. Please try again later.");
}

mysqli_stmt_bind_param($bookingStmt, "s", $customerEmail);
mysqli_stmt_execute($bookingStmt);

$bookingResult = mysqli_stmt_get_result($bookingStmt);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Bookings | HomeFix</title>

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
            <a href="viewbookings.php" class="active">My Bookings</a>
            <a href="about.php">About Us</a>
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

        <h1>My Bookings</h1>

        <p>
            View and manage your home service appointments.
        </p>

    </section>


    <!-- Bookings Section -->
    <main class="container">

        <?php if (isset($_GET['booking']) && $_GET['booking'] === 'success'): ?>

            <div class="alert alert-success">
                Your booking has been successfully submitted!
            </div>

        <?php endif; ?>


        <div style="display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap; margin-bottom:25px;">

            <div>
                <h2 style="color:#087F8C;">Your Service Appointments</h2>

                <p style="color:#718096;">
                    Manage all your existing bookings from here.
                </p>
            </div>

            <a href="booknow.php" class="btn">
                + Book New Service
            </a>

        </div>


        <?php if (mysqli_num_rows($bookingResult) > 0): ?>

            <div class="table-container">

                <table>

                    <thead>

                        <tr>
                            <th>Booking ID</th>
                            <th>Service</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Visit Date</th>
                            <th>Visit Time</th>
                            <th>Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php while ($row = mysqli_fetch_assoc($bookingResult)): ?>

                            <tr>

                                <td>
                                    #<?php echo htmlspecialchars((string)$row['BId'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>

                                <td>
                                    <strong>
                                        <?php echo htmlspecialchars($row['Service'], ENT_QUOTES, 'UTF-8'); ?>
                                    </strong>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['Phone'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['Address'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['VisitDate'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars(date('h:i A', strtotime($row['VisitTime'])), ENT_QUOTES, 'UTF-8'); ?>
                                </td>

                                <td>

                                    <a
                                        href="update.php?BId=<?php echo urlencode((string)$row['BId']); ?>"
                                        class="btn btn-secondary"
                                    >
                                        Edit
                                    </a>

                                    <a
                                        href="delete.php?BId=<?php echo urlencode((string)$row['BId']); ?>"
                                        class="btn btn-danger"
                                        onclick="return confirm('Are you sure you want to cancel this booking?');"
                                    >
                                        Cancel
                                    </a>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="empty-state">

                <h3>No Bookings Yet</h3>

                <p>
                    You haven't scheduled any home services.
                    Start by booking your first service.
                </p>

                <a href="booknow.php" class="btn">
                    Book Your First Service
                </a>

            </div>

        <?php endif; ?>

        <?php
        mysqli_stmt_close($bookingStmt);
        ?>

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
