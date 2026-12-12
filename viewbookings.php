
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

// Fetch bookings belonging only to the logged-in customer
$stmt = mysqli_prepare(
    $conn,
    "SELECT BId, Name, Email, Phone, Address, Service, VisitDate, VisitTime
     FROM bookings
     WHERE Email = ?
     ORDER BY BId DESC"
);

mysqli_stmt_bind_param($stmt, "s", $Profile);
mysqli_stmt_execute($stmt);

$bookingResult = mysqli_stmt_get_result($stmt);

// Escape customer email for display
$customerEmail = htmlspecialchars($user['Email'], ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - HomeFix</title>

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
        width: 100%;
    }

    header {
        background: linear-gradient(to right, #009688, #4caf50);
        color: white;
        padding-bottom: 20px;
        width: 100%;
        max-width: 100vw;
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

    .table-container {
        width: 95%;
        margin: 30px auto 100px;
        overflow-x: auto;
    }

    table {
        width: 100%;
        min-width: 900px;
        text-align: center;
        border-collapse: collapse;
        color: white;
        background: white;
    }

    th {
        background: #4caf50;
        color: white;
    }

    td {
        color: black;
        background: white;
    }

    table th,
    table td {
        padding: 12px 10px;
        border: 1px solid #ddd;
    }

    .action-button {
        display: inline-block;
        background-color: #009688;
        border-radius: 100px;
        padding: 8px 16px;
        margin: 4px;
        border: none;
        cursor: pointer;
    }

    .action-button a {
        color: white;
        text-decoration: none;
    }

    .action-button:hover {
        background-color: #00796b;
    }

    .empty-message {
        text-align: center;
        padding: 25px;
        color: #555;
        background: white;
    }

    footer {
        background-color: #333;
        color: #fff;
        padding: 20px 0;
        text-align: center;
        width: 100%;
        margin-top: 30px;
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

        .hero h1 {
            font-size: 2em;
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

            <li><a href="#">👤<?= $customerEmail ?></a></li>
        </ul>
    </nav>

    <div class="hero">
        <h1>Your Bookings</h1>
        <p>Track Your Booking</p>
    </div>
</header>

<div class="table-container">

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Service</th>
                <th>Preferred Date</th>
                <th>Preferred Time</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <?php if (mysqli_num_rows($bookingResult) > 0): ?>

                <?php while ($booking = mysqli_fetch_assoc($bookingResult)): ?>

                    <tr>
                        <td>
                            <?= htmlspecialchars($booking['Name'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($booking['Email'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($booking['Phone'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($booking['Address'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($booking['Service'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($booking['VisitDate'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($booking['VisitTime'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <button class="action-button">
                                <a href="delete.php?BId=<?= (int)$booking['BId'] ?>"
                                   onclick="return confirm('Are you sure you want to cancel this booking?')">
                                    Cancel
                                </a>
                            </button>

                            <br>

                            <button class="action-button">
                                <a href="update.php?BId=<?= (int)$booking['BId'] ?>">
                                    Edit
                                </a>
                            </button>
                        </td>
                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="8" class="empty-message">
                        You have not made any bookings yet.
                    </td>
                </tr>

            <?php endif; ?>
        </tbody>
    </table>

</div>

<footer>
    <p>&copy; 2025 HomeFix. All rights reserved.</p>
</footer>

<?php
mysqli_stmt_close($stmt);
?>

</body>
</html>
