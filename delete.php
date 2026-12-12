
<?php
session_name("HomeFix");
session_start();

require_once 'dbconnect.php';

// Ensure customer is logged in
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

$error = "";

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Validate booking ID
$bookingId = filter_input(INPUT_GET, 'BId', FILTER_VALIDATE_INT);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $bookingId = filter_input(INPUT_POST, 'BId', FILTER_VALIDATE_INT);
}

if (!$bookingId || $bookingId <= 0) {
    header("Location: viewbookings.php");
    exit();
}

// Check booking ownership
$checkSql = "SELECT BId, Service, VisitDate
             FROM bookings
             WHERE BId = ? AND Email = ?
             LIMIT 1";

$checkStmt = mysqli_prepare($conn, $checkSql);

if (!$checkStmt) {
    die("Unable to verify booking details. Please try again later.");
}

mysqli_stmt_bind_param($checkStmt, "is", $bookingId, $customerEmail);
mysqli_stmt_execute($checkStmt);

$checkResult = mysqli_stmt_get_result($checkStmt);
$booking = mysqli_fetch_assoc($checkResult);

mysqli_stmt_close($checkStmt);

// Prevent access to another customer's booking
if (!$booking) {
    header("Location: viewbookings.php?error=notfound");
    exit();
}

// Handle cancellation
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $submittedToken = $_POST['csrf_token'] ?? '';

    // Verify CSRF token
    if (
        !is_string($submittedToken) ||
        !hash_equals($_SESSION['csrf_token'], $submittedToken)
    ) {
        $error = "Invalid form submission. Please try again.";
    } else {

        // Delete only the authenticated customer's booking
        $deleteSql = "DELETE FROM bookings
                      WHERE BId = ? AND Email = ?";

        $deleteStmt = mysqli_prepare($conn, $deleteSql);

        if ($deleteStmt) {

            mysqli_stmt_bind_param(
                $deleteStmt,
                "is",
                $bookingId,
                $customerEmail
            );

            if (mysqli_stmt_execute($deleteStmt)) {

                $deletedRows = mysqli_stmt_affected_rows($deleteStmt);

                mysqli_stmt_close($deleteStmt);

                if ($deletedRows === 1) {

                    // Rotate CSRF token
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                    header("Location: viewbookings.php?deleted=success");
                    exit();

                } else {
                    $error = "The booking could not be cancelled.";
                }

            } else {
                $error = "Unable to cancel your booking. Please try again.";
                mysqli_stmt_close($deleteStmt);
            }

        } else {
            $error = "Something went wrong. Please try again later.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cancel Booking | HomeFix</title>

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

        <h1>Cancel Booking</h1>

        <p>
            Review your booking before confirming cancellation.
        </p>

    </section>


    <!-- Cancellation Confirmation -->
    <main class="form-container">

        <h2>Are You Sure?</h2>

        <?php if (!empty($error)): ?>

            <div class="alert alert-error">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>

        <?php endif; ?>

        <div class="card">

            <h3>Booking Details</h3>

            <p>
                <strong>Booking ID:</strong>
                #<?php echo htmlspecialchars((string)$booking['BId'], ENT_QUOTES, 'UTF-8'); ?>
            </p>

            <p>
                <strong>Service:</strong>
                <?php echo htmlspecialchars($booking['Service'], ENT_QUOTES, 'UTF-8'); ?>
            </p>

            <p>
                <strong>Visit Date:</strong>
                <?php echo htmlspecialchars($booking['VisitDate'], ENT_QUOTES, 'UTF-8'); ?>
            </p>

        </div>

        <div class="alert alert-error">
            Warning: Cancelling this booking will permanently remove it
            from your booking history.
        </div>

        <form method="POST" action="delete.php">

            <input
                type="hidden"
                name="BId"
                value="<?php echo htmlspecialchars((string)$bookingId, ENT_QUOTES, 'UTF-8'); ?>"
            >

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>"
            >

            <button type="submit" class="btn btn-danger"
                onclick="return confirm('Are you absolutely sure you want to cancel this booking?');">
                Confirm Cancellation
            </button>

        </form>

        <div class="form-footer">
            <a href="viewbookings.php">Keep My Booking</a>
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
