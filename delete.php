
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

// Check whether Booking ID is provided
if (!isset($_GET['BId']) || empty($_GET['BId'])) {
    header('Location: viewbookings.php');
    exit();
}

$BId = filter_var($_GET['BId'], FILTER_VALIDATE_INT);

// Validate Booking ID
if ($BId === false || $BId <= 0) {
    header('Location: viewbookings.php');
    exit();
}

// Cancel booking only if it belongs to the logged-in customer
$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM bookings WHERE BId = ? AND Email = ?"
);

mysqli_stmt_bind_param($stmt, "is", $BId, $Profile);

if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
    $message = "Booking cancelled successfully";
}
else {
    $message = "Booking process aborted";
}

mysqli_stmt_close($stmt);

// Redirect after displaying message
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancel Booking - HomeFix</title>
</head>

<body>

<script>
    alert(<?php echo json_encode($message); ?>);
    window.location.href = "viewbookings.php";
</script>

</body>
</html>
