
<?php
session_name("HomeFix");
session_start();

require_once 'dbconnect.php';

// Ensure the customer is logged in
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

if (!$user) {
    $_SESSION = [];
    session_destroy();

    header("Location: login.php");
    exit();
}

$customerName = $user['Name'];
$customerEmail = $user['Email'];

$error = "";
$phone = "";
$address = "";
$service = "";
$visitDate = "";
$visitTime = "";

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Handle booking submission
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

    // Validate phone number
    elseif (!preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
        $error = "Please enter a valid phone number.";
    }

    // Validate address
    elseif (strlen($address) > 500) {
        $error = "Address must not exceed 500 characters.";
    }

    // Validate service selection
    elseif (!in_array(
        $service,
        ['Plumber', 'Electrician', 'House Cleaning', 'Appliance Servicing'],
        true
    )) {
        $error = "Please select a valid service.";
    }

    // Validate date
    else {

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
            $error = "You cannot book a service for a past date.";
        } elseif (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $visitTime)) {
            $error = "Please select a valid visit time.";
        }
    }

    // Insert booking
    if (empty($error)) {

        $insertSql = "INSERT INTO bookings
                      (Name, Email, Phone, Address, Service, VisitDate, VisitTime)
                      VALUES (?, ?, ?, ?, ?, ?, ?)";

        $insertStmt = mysqli_prepare($conn, $insertSql);

        if ($insertStmt) {

            mysqli_stmt_bind_param(
                $insertStmt,
                "sssssss",
                $customerName,
                $customerEmail,
                $phone,
                $address,
                $service,
                $visitDate,
                $visitTime
            );

            if (mysqli_stmt_execute($insertStmt)) {

                mysqli_stmt_close($insertStmt);

                // Rotate CSRF token after successful submission
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                header("Location: viewbookings.php?booking=success");
                exit();

            } else {
                $error = "Unable to complete your booking. Please try again.";
                mysqli_stmt_close($insertStmt);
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

    <title>Book a Service | HomeFix</title>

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

        <h1>Book a Service</h1>

        <p>
            Tell us what you need and schedule your home service.
        </p>

    </section>


    <!-- Booking Form -->
    <main class="form-container">

        <h2>Service Booking Form</h2>

        <p style="text-align:center; color:#718096; margin-bottom:25px;">
            Enter your details to schedule an appointment.
        </p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>


        <form method="POST" action="booknow.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>"
            >

            <!-- Customer Name -->
            <div class="form-group">

                <label for="Name">Customer Name</label>

                <input
                    type="text"
                    id="Name"
                    value="<?php echo htmlspecialchars($customerName, ENT_QUOTES, 'UTF-8'); ?>"
                    readonly
                >

            </div>


            <!-- Customer Email -->
            <div class="form-group">

                <label for="Email">Email Address</label>

                <input
                    type="email"
                    id="Email"
                    value="<?php echo htmlspecialchars($customerEmail, ENT_QUOTES, 'UTF-8'); ?>"
                    readonly
                >

            </div>


            <!-- Phone -->
            <div class="form-group">

                <label for="Phone">Phone Number</label>

                <input
                    type="tel"
                    id="Phone"
                    name="Phone"
                    placeholder="Enter your phone number"
                    value="<?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?>"
                    maxlength="20"
                    required
                >

            </div>


            <!-- Address -->
            <div class="form-group">

                <label for="Address">Service Address</label>

                <textarea
                    id="Address"
                    name="Address"
                    placeholder="Enter your complete address"
                    maxlength="500"
                    required
                ><?php echo htmlspecialchars($address, ENT_QUOTES, 'UTF-8'); ?></textarea>

            </div>


            <!-- Service -->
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


            <!-- Visit Date -->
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


            <!-- Visit Time -->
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
                Confirm Booking
            </button>

        </form>


        <div class="form-footer">
            <a href="viewbookings.php">View My Existing Bookings</a>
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
