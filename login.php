<?php
session_name("HomeFix");
session_start();

require_once 'dbconnect.php';

// Redirect users who are already logged in
if (isset($_SESSION['Login']) && !empty($_SESSION['Login'])) {
    header("Location: index.php");
    exit();
}

$error = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['Email'] ?? '');
    $password = $_POST['Password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Please enter both your email and password.";
    } else {

        $sql = "SELECT Id, Name, Email, Password
                FROM userdata
                WHERE Email = ?
                LIMIT 1";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);
            $user = mysqli_fetch_assoc($result);

            mysqli_stmt_close($stmt);

            if ($user && password_verify($password, $user['Password'])) {

                // Generate a new session ID after authentication
                session_regenerate_id(true);

                // Store the authenticated customer's email
                $_SESSION['Login'] = $user['Email'];

                header("Location: index.php");
                exit();

            } else {
                $error = "Invalid email or password. Please try again.";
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

    <title>Login | HomeFix</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <nav class="navbar">
        <a href="login.php" class="logo">
            HOME<span>FIX</span>
        </a>

        <div class="nav-links">
            <a href="login.php" class="active">Login</a>
            <a href="registration.php">Create Account</a>
        </div>
    </nav>

    <main class="form-container">

        <h2>Welcome Back!</h2>

        <p style="text-align:center; color:#718096; margin-bottom:25px;">
            Log in to manage your home service bookings.
        </p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">

            <div class="form-group">
                <label for="Email">Email Address</label>

                <input
                    type="email"
                    id="Email"
                    name="Email"
                    placeholder="Enter your email address"
                    value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
                    required
                    autocomplete="email"
                >
            </div>

            <div class="form-group">
                <label for="Password">Password</label>

                <input
                    type="password"
                    id="Password"
                    name="Password"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password"
                >
            </div>

            <button type="submit" class="btn">
                Login to HomeFix
            </button>

        </form>

        <div class="form-footer">
            Don't have an account?
            <a href="registration.php">Create an account</a>
        </div>

    </main>

    <footer class="footer">
        <p>&copy; <?php echo date("Y"); ?> HomeFix. All rights reserved.</p>
    </footer>

</body>
</html>
