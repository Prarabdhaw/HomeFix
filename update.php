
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

// Validate booking ID
$bookingId = filter_input(INPUT_GET, 'BId', FILTER_VALIDATE_INT);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $bookingId = filter_input(INPUT_POST, 'BId', FILTER_VALIDATE_INT);
}

if (!$bookingId || $bookingId <= 0) {
    header("Location: viewbookings.php");
    exit();
}

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = "";

// Fetch booking belonging to authenticated customer
$bookingSql = "SELECT BId, Phone, Address, Service, VisitDate, VisitTime
               FROM bookings
               WHERE BId = ? AND Email = ?
               LIMIT 1";

$bookingStmt = mysqli_prepare($conn, $bookingSql);

if (!$bookingStmt) {
    die("Unable to load booking details. Please try again later.");
}

mysqli_stmt_bind_param($bookingStmt, "is", $bookingId, $customerEmail);
mysqli_stmt_execute($bookingStmt);

$bookingResult = mysqli_stmt_get_result($bookingStmt);
$booking = mysqli_fetch_assoc($bookingResult);

mysqli_stmt_close($bookingStmt);

// Reject missing or unauthorized bookings
if (!$booking) {
    header("Location: viewbookings.php?error=notfound");
    exit();
}

// Populate form with existing booking values
$phone = $booking['Phone'];
$address = $booking['Address'];
$service = $booking['Service'];
$visitDate = $booking['VisitDate'];
$visitTime = substr($booking['VisitTime'], 0, 5);

// Handle update submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $phone = trim($_POST['Phone'] ?? '');
    $address = trim($_POST['Address'] ?? '');
    $service = trim($_POST['Service'] ?? '');
    $visitDate = trim($_POST['VisitDate'] ?? '');
    $visitTime = trim($_POST['VisitTime'] ?? '');

    $submittedToken = $_POST['csrf_token'] ?? '';

    // Verify CSRF token
    if (
        !is_string($submittedToken) ||
        !hash_equals($_SESSION['csrf_token'], $submittedToken)
    ) {
        $error = "Invalid form submission. Please refresh the page and try again.";
    }

    // Validate required fields
    elseif (
        empty($phone) ||
        empty($address) ||
        empty($service) ||
        empty($visitDate) ||
        empty($visitTime)
    ) {
        $error = "Please complete all the booking fields.";
    }

    // Validate phone
    elseif (!preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
        $error = "Please enter a valid phone number.";
    }

    // Validate address
    elseif (strlen($address) > 500) {
        $error = "Address must not exceed 500 characters.";
    }

    // Validate service
    elseif (!in_array(
        $service,
        ['Plumber', 'Electrician', 'House Cleaning', 'Appliance Servicing'],
        true
    )) {
        $error = "Please select a valid service.";
    }

    else {

        // Validate date
        $dateObject = DateTime::createFromFormat('!Y-m-d', $visitDate);
        $dateErrors = DateTime::getLastErrors();

        $validDate = $dateObject &&
            $dateObject->format('Y-m-d') === $visitDate &&
            ($dateErrors === false ||
                ($dateErrors['warning_count'] === 0 &&
                 $dateErrors['error_count'] === 0));

        if (!$validDate) {
            $error = "Please select a valid visit date.";
        } elseif ($visitDate < date('Y-m-d')) {
            $error = "You cannot select a past visit date.";
        } elseif (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $visitTime)) {
            $error = "Please select a valid visit time.";
        }
    }

    // Update booking
    if (empty($error)) {

        $updateSql = "UPDATE bookings
                      SET Phone = ?,
                          Address = ?,
                          Service = ?,
                          VisitDate = ?,
                          VisitTime = ?
                      WHERE BId = ? AND Email = ?";

        $updateStmt = mysqli_prepare($conn, $updateSql);

        if ($updateStmt) {

            mysqli_stmt_bind_param(
                $updateStmt,
                "sssssis",
                $phone,
                $address,
                $service,
                $visitDate,
                $visitTime,
                $bookingId,
                $customerEmail
            );

            if (mysqli_stmt_execute($updateStmt)) {

                mysqli_stmt_close($updateStmt);

                // Rotate CSRF token after successful update
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                header("Location: viewbookings.php?updated=success");
                exit();

            } else {
                $error = "Unable to update your booking. Please try again.";
                mysqli_stmt_close($updateStmt);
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

    <title>Edit Booking | HomeFix</title>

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

        <h1>Edit Your Booking</h1>

        <p>
            Update the details of your scheduled home service.
        </p>

    </section>


    <!-- Update Form -->
    <main class="form-container">

        <h2>Update Booking #<?php echo htmlspecialchars((string)$bookingId, ENT_QUOTES, 'UTF-8'); ?></h2>

        <p style="text-align:center; color:#718096; margin-bottom:25px;">
            Make changes to your service appointment.
        </p>

        <?php if (!empty($error)): ?>

            <div class="alert alert-error">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>

        <?php endif; ?>


        <form method="POST" action="update.php">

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


            <div class="form-group">

                <label for="Phone">Phone Number</label>

                <input
                    type="tel"
                    id="Phone"
                    name="Phone"
                    value="<?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?>"
                    maxlength="20"
                    required
                >

            </div>


            <div class="form-group">

                <label for="Address">Service Address</label>

                <textarea
                    id="Address"
                    name="Address"
                    maxlength="500"
                    required
                ><?php echo htmlspecialchars($address, ENT_QUOTES, 'UTF-8'); ?></textarea>

            </div>


            <div class="form-group">

                <label for="Service">Select Service</label>

                <select id="Service" name="Service" required>

                    <option value="">-- Choose a Service --</option>

                    <option value="Plumber"
                        <?php echo $service === 'Plumber' ? 'selected' : ''; ?>>
                        Plumbing
                    </option>

                    <option value="Electrician"
                        <?php echo $service === 'Electrician' ? 'selected' : ''; ?>>
                        Electrical
                    </option>

                    <option value="House Cleaning"
                        <?php echo $service === 'House Cleaning' ? 'selected' : ''; ?>>
                        House Cleaning
                    </option>

                    <option value="Appliance Servicing"
                        <?php echo $service === 'Appliance Servicing' ? 'selected' : ''; ?>>
                        Appliance Servicing
                    </option>

                </select>

            </div>


            <div class="form-group">

                <label for="VisitDate">Preferred Visit Date</label>

                <input
                    type="date"
                    id="VisitDate"
                    name="VisitDate"
                    min="<?php echo date('Y-m-d'); ?>"
                    value="<?php echo htmlspecialchars($visitDate, ENT_QUOTES, 'UTF-8'); ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label for="VisitTime">Preferred Visit Time</label>

                <input
                    type="time"
                    id="VisitTime"
                    name="VisitTime"
                    value="<?php echo htmlspecialchars($visitTime, ENT_QUOTES, 'UTF-8'); ?>"
                    required
                >

            </div>


            <button type="submit" class="btn">
                Save Changes
            </button>

        </form>


        <div class="form-footer">
            <a href="viewbookings.php">Back to My Bookings</a>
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
