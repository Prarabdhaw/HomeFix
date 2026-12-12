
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

// Validate booking ID
$BId = filter_input(INPUT_GET, 'BId', FILTER_VALIDATE_INT);

if (!$BId || $BId <= 0) {
    header('Location: viewbookings.php');
    exit();
}

// Fetch customer information securely
$stmt = mysqli_prepare(
    $conn,
    "SELECT Id, Name, Email FROM userdata WHERE Email = ?"
);

mysqli_stmt_bind_param($stmt, "s", $Profile);
mysqli_stmt_execute($stmt);

$userResult = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($userResult);

mysqli_stmt_close($stmt);

// If the session belongs to a nonexistent user
if (!$user) {
    session_unset();
    session_destroy();

    header('Location: registration.php');
    exit();
}

// Fetch only the booking belonging to the logged-in customer
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM bookings WHERE BId = ? AND Email = ?"
);

mysqli_stmt_bind_param($stmt, "is", $BId, $Profile);
mysqli_stmt_execute($stmt);

$bookingResult = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($bookingResult);

mysqli_stmt_close($stmt);

// If booking does not exist or does not belong to this customer
if (!$row) {
    header('Location: viewbookings.php');
    exit();
}

// Handle booking update
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $Phone = trim($_POST['Phone'] ?? '');
    $Address = trim($_POST['Address'] ?? '');
    $Service = trim($_POST['Service'] ?? '');
    $VisitDate = trim($_POST['VisitDate'] ?? '');
    $VisitTime = trim($_POST['VisitTime'] ?? '');

    $allowedServices = [
        'Plumber',
        'Electrician',
        'House Cleaning',
        'Appliance Servicing'
    ];

    $errors = [];

    if (empty($Phone)) {
        $errors[] = "Phone number is required.";
    }

    if (empty($Address)) {
        $errors[] = "Address is required.";
    }

    if (!in_array($Service, $allowedServices, true)) {
        $errors[] = "Please select a valid service.";
    }

    if (empty($VisitDate)) {
        $errors[] = "Preferred date is required.";
    }

    if (empty($VisitTime)) {
        $errors[] = "Preferred time is required.";
    }

    if (empty($errors)) {

        // Update only the booking belonging to the logged-in customer
        $updateStmt = mysqli_prepare(
            $conn,
            "UPDATE bookings
             SET Phone = ?, Address = ?, Service = ?, VisitDate = ?, VisitTime = ?
             WHERE BId = ? AND Email = ?"
        );

        mysqli_stmt_bind_param(
            $updateStmt,
            "sssssis",
            $Phone,
            $Address,
            $Service,
            $VisitDate,
            $VisitTime,
            $BId,
            $Profile
        );

        if (mysqli_stmt_execute($updateStmt)) {

            mysqli_stmt_close($updateStmt);

            echo "<script>
                alert('Your booking has been updated successfully. Our team will contact you soon.');
                window.location.href = 'viewbookings.php';
            </script>";

            exit();

        } else {
            echo "<script>alert('Error! Please try again.');</script>";
        }

        mysqli_stmt_close($updateStmt);

    } else {
        $errorMessage = implode("\\n", $errors);

        echo "<script>
            alert(" . json_encode($errorMessage) . ");
        </script>";
    }

    // Preserve submitted values if validation fails
    $row['Phone'] = $Phone;
    $row['Address'] = $Address;
    $row['Service'] = $Service;
    $row['VisitDate'] = $VisitDate;
    $row['VisitTime'] = $VisitTime;
}

// Escape displayed database values
$customerEmail = htmlspecialchars($user['Email'], ENT_QUOTES, 'UTF-8');
$customerName = htmlspecialchars($user['Name'], ENT_QUOTES, 'UTF-8');
$phone = htmlspecialchars($row['Phone'], ENT_QUOTES, 'UTF-8');
$address = htmlspecialchars($row['Address'], ENT_QUOTES, 'UTF-8');
$selectedService = $row['Service'];
$visitDate = htmlspecialchars($row['VisitDate'], ENT_QUOTES, 'UTF-8');
$visitTime = htmlspecialchars($row['VisitTime'], ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Book a Service - HomeFix</title>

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
            padding-bottom: 40px;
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

        .booking-form {
            max-width: 600px;
            margin: 60px auto;
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .booking-form form {
            display: flex;
            flex-direction: column;
        }

        .booking-form label {
            font-weight: 500;
            margin-top: 15px;
            margin-bottom: 5px;
        }

        .booking-form input,
        .booking-form select {
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        .booking-form button {
            margin-top: 25px;
            padding: 12px;
            background-color: #009688;
            color: white;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .booking-form button:hover {
            background-color: #00796b;
        }

        footer {
            background-color: #333;
            color: #fff;
            padding: 20px 0;
            text-align: center;
        }

        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                gap: 20px;
                padding: 20px;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 15px;
            }

            .booking-form {
                margin: 30px 15px;
            }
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
            <li><a href="#"><?= $customerEmail ?></a></li>
        </ul>
    </nav>

    <div class="hero">
        <h1>Book a Trusted Service</h1>
        <p>Fast, Reliable, and Affordable Home Services</p>
    </div>
</header>

<section class="booking-form">

    <form action="" method="POST">

        <label for="name">Name:</label>
        <input
            type="text"
            id="name"
            name="Name"
            value="<?= $customerName ?>"
            required
            readonly
        />

        <label for="email">Email:</label>
        <input
            type="email"
            id="email"
            name="Email"
            value="<?= $customerEmail ?>"
            required
            readonly
        />

        <label for="phone">Phone:</label>
        <input
            type="text"
            id="phone"
            name="Phone"
            value="<?= $phone ?>"
            required
        />

        <label for="address">Address:</label>
        <input
            type="text"
            id="address"
            name="Address"
            value="<?= $address ?>"
            required
        />

        <label for="service">Service:</label>
        <select id="service" name="Service" required>
            <option value="">Select Service</option>

            <option value="Plumber"
                <?= $selectedService == 'Plumber' ? 'selected' : '' ?>>
                Plumber
            </option>

            <option value="Electrician"
                <?= $selectedService == 'Electrician' ? 'selected' : '' ?>>
                Electrician
            </option>

            <option value="House Cleaning"
                <?= $selectedService == 'House Cleaning' ? 'selected' : '' ?>>
                House Cleaning
            </option>

            <option value="Appliance Servicing"
                <?= $selectedService == 'Appliance Servicing' ? 'selected' : '' ?>>
                Appliance Servicing
            </option>
        </select>

        <label for="date">Preferred Date:</label>
        <input
            type="date"
            id="date"
            name="VisitDate"
            value="<?= $visitDate ?>"
            required
        />

        <label for="time">Preferred Time:</label>
        <input
            type="time"
            id="time"
            name="VisitTime"
            value="<?= $visitTime ?>"
            required
        />

        <button type="submit" name="Submit">Update Booking</button>

    </form>

</section>

<footer>
    <p>&copy; 2025 HomeFix. All rights reserved.</p>
</footer>

</body>
</html>
