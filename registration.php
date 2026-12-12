
<?php
session_name("HomeFix");
session_start();

require_once 'dbconnect.php';

// Redirect already logged-in users
if (isset($_SESSION['Login']) && !empty($_SESSION['Login'])) {
    header("Location: index.php");
    exit();
}

$name = "";
$email = "";
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['Name'] ?? '');
    $email = trim($_POST['Email'] ?? '');
    $password = $_POST['Password'] ?? '';
    $confirmPassword = $_POST['ConfirmPassword'] ?? '';

    // Validate name
    if (empty($name)) {
        $error = "Please enter your full name.";
    }

    // Validate email format
    elseif (!preg_match('/^[A-Za-z]+\.[0-9]{2}@gmail\.com$/', $email)) {
        $error = "Please enter a valid email (example: john.25@gmail.com).";
    }

    // Validate password length and complexity
    elseif (
        strlen($password) < 6 ||
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[0-9]/', $password)
    ) {
        $error = "Password must contain at least 6 characters, including an uppercase letter, lowercase letter, and number.";
    }

    // Confirm password
    elseif ($password !== $confirmPassword) {
        $error = "Passwords do not match.";
    }

    else {

        // Check whether email already exists
        $checkSql = "SELECT Id FROM userdata WHERE Email = ? LIMIT 1";
        $checkStmt = mysqli_prepare($conn, $checkSql);

        if ($checkStmt) {

            mysqli_stmt_bind_param($checkStmt, "s", $email);
            mysqli_stmt_execute($checkStmt);

            $checkResult = mysqli_stmt_get_result($checkStmt);
            $existingUser = mysqli_fetch_assoc($checkResult);

            mysqli_stmt_close($checkStmt);

            if ($existingUser) {

                $error = "An account with this email already exists.";

            } else {

                // Securely hash the password
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                // Insert new customer
                $insertSql = "INSERT INTO userdata (Name, Email, Password)
                              VALUES (?, ?, ?)";

                $insertStmt = mysqli_prepare($conn, $insertSql);

                if ($insertStmt) {

                    mysqli_stmt_bind_param(
                        $insertStmt,
                        "sss",
                        $name,
                        $email,
                        $hashedPassword
                    );

                    if (mysqli_stmt_execute($insertStmt)) {

                        mysqli_stmt_close($insertStmt);

                        header("Location: login.php?registered=1");
                        exit();

                    } else {
                        $error = "Registration failed. Please try again.";
                        mysqli_stmt_close($insertStmt);
                    }

                } else {
                    $error = "Something went wrong. Please try again later.";
                }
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

    <title>Create Account | HomeFix</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <nav class="navbar">

        <a href="registration.php" class="logo">
            HOME<span>FIX</span>
        </a>

        <div class="nav-links">
            <a href="login.php">Login</a>
            <a href="registration.php" class="active">Create Account</a>
        </div>

    </nav>

    <main class="form-container">

        <h2>Create Your Account</h2>

        <p style="text-align:center; color:#718096; margin-bottom:25px;">
            Join HomeFix and book reliable home services.
        </p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="registration.php">

            <div class="form-group">
                <label for="Name">Full Name</label>

                <input
                    type="text"
                    id="Name"
                    name="Name"
                    placeholder="Enter your full name"
                    value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>"
                    maxlength="100"
                    required
                    autocomplete="name"
                >
            </div>

            <div class="form-group">
                <label for="Email">Email Address</label>

                <input
                    type="email"
                    id="Email"
                    name="Email"
                    placeholder="example: john.25@gmail.com"
                    value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
                    required
                    autocomplete="email"
                >

                <small style="color:#718096;">
                    Format: firstname.25@gmail.com
                </small>
            </div>

            <div class="form-group">
                <label for="Password">Password</label>

                <input
                    type="password"
                    id="Password"
                    name="Password"
                    placeholder="Create a password"
                    required
                    autocomplete="new-password"
                >

                <small style="color:#718096;">
                    Minimum 6 characters, with uppercase, lowercase and a number.
                </small>
            </div>

            <div class="form-group">
                <label for="ConfirmPassword">Confirm Password</label>

                <input
                    type="password"
                    id="ConfirmPassword"
                    name="ConfirmPassword"
                    placeholder="Re-enter your password"
                    required
                    autocomplete="new-password"
                >
            </div>

            <button type="submit" class="btn">
                Create Account
            </button>

        </form>

        <div class="form-footer">
            Already have an account?
            <a href="login.php">Login here</a>
        </div>

    </main>

    <footer class="footer">
        <p>&copy; <?php echo date("Y"); ?> HomeFix. All rights reserved.</p>
    </footer>

</body>
</html>
