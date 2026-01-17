<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f2f2f2;
         margin: 0;
        padding: 0;
        display: flex; 
        flex-direction: column;
        align-items: center;
    }

    h1 {
        margin-top: 40px;
        color: #333;
    }

    .container {
        background-color: #fff;
        padding: 25px;
        margin-top: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        width: 320px;
        
    }
    

    label {
        display: block;
        margin-top: 10px;
        color: #333;
        font-weight: bold;
    }

    input[type="text"],
    input[type="password"] {
        width: 100%;
        padding: 8px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 5px;
        box-sizing: border-box;
    }

    input[type="submit"] {
        width: 100%;
        margin-top: 15px;
        padding: 10px;
        background:linear-gradient(to right, #009688, #4caf50);
        border: none;
        color: white;
        font-weight: bold;
        border-radius: 5px;
        cursor: pointer;
    }

    input[type="submit"]:hover {
        background: linear-gradient(to right, #2c7a73ff, #228725ff);
    }
    a{
        color:black;
        text-decoration:none;
    }
    .login{
        text-align:center;
    }
    header {
        background: linear-gradient(to right, #009688, #4caf50);
        color: white;
        padding-bottom: 0px;
        width: 100%;
        text-align:center;
    }

    nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 20px;
        width: 100%;
        box-sizing: border-box;
    }
    .hero {
        text-align: center;
        margin-top: 40px;
    }

    .hero h1 {
        font-size: 2.5em;
        margin-bottom: 10px;
        color:white;
    }
    .hero p {
        font-size: 1.2em;
        margin-bottom: 20px;
    }

    .logo {
        font-size: 1.8em;
        font-weight: bold;
    }
</style>
</head>
<body>
<?php
    $Name = $Email = $Password = $Cpassword = "";
    $NameErr = $EmailErr = $PhoneErr = $PasswordErr = $CpasswordErr = "";
    $successMsg = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $flag = true;

    // Username validation: starts with digit, dot, 3 capital letters, and @
    $Name = trim($_POST['Name']);
    if (empty($Name)) {
        $NameErr = "Name can't be empty";
        $flag = false;
    }

    // Email validation: format like abc.12@gmail.com
    $Email = trim($_POST['Email']);
    if (empty($Email)) {
        $EmailErr = "Email can't be empty";
        $flag = false;
    } elseif (!preg_match('/^[A-Za-z]+\.[0-9]{2}@gmail\.com$/', $Email)) {
        $EmailErr = "Email must be in format name.12@gmail.com";
        $flag = false;
    }
    else {
    // Check if email already exists in the database
    include 'dbconnect.php'; // include only once at the top if already present
    $checkEmail = "SELECT * FROM userdata WHERE Email = '$Email'";
    $result = mysqli_query($conn, $checkEmail);
    if (mysqli_num_rows($result) > 0) {
        $EmailErr = "Email already exists";
        $flag = false;
    }
}

    // Password validation: at least 6 characters, include one digit, one uppercase and one lowercase letter
    $Password = $_POST['Password'];
    if (empty($Password)) {
        $PasswordErr = "Password can't be empty";
        $flag = false;
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{6,}$/', $Password)) {
        $PasswordErr = "Password must be 6+ chars with upper, lower, digit";
        $flag = false;
    }

    // Confirm Password validation
    $Cpassword = $_POST['Cpassword'];
    if (empty($Cpassword)) {
        $CpasswordErr = "Confirm Password can't be empty";
        $flag = false;
    } elseif ($Cpassword !== $Password) {
        $CpasswordErr = "Passwords do not match";
        $flag = false;
    }

    if ($flag) {
        $Pass=md5($Password);
        $sql="Insert into userdata(Name, Email,Password) VALUES('$Name','$Email','$Pass')";
        $result=mysqli_query($conn,$sql);
        if($result){
            echo "<script>alert('Submitted Successfully!');</script>";
        }
        } else {
            echo "<script>alert('Error saving to database.');</script>";
        }
    }

?>
    <header>
    <nav>
      <div class="logo">HomeFix</div>
    </nav>
    <div class="hero">
      <h1>Book a Trusted Service</h1>
      <p>Fast, Reliable, and Affordable Home Services</p>
      
    </div>
  </header>
    <h2>Registration Form</h2>
    <form action="" method="POST">
        <div class="container">
        <label for="Name">Name:</label>
        <input type="text" name="Name" value="<?= htmlspecialchars($Name) ?>"><br>
        <p><?= $NameErr ?></p>
        <label for="Name">Email:</label>
        <input type="text" name="Email" value="<?= htmlspecialchars($Email) ?>"><br>
        <p><?= $EmailErr ?></p>
        <label for="Name" >Password:</label>
        <input type="password" name="Password" value="<?= htmlspecialchars($Password) ?>"><br>
        <p><?= $PasswordErr ?></p>
        <label for="Name">Confirm Password:</label>
        <input type="password" name="Cpassword" value="<?= htmlspecialchars($Cpassword) ?>"><br>
        <p><?= $CpasswordErr ?></p>
        <input type="submit" name="Submit" value="Signup">
        <div class="login">
        <label for="Login">Alredy an user? <a href="login.php">Login</a></label>
        </div>
        
    </div>
    </form>



</body>
</html>