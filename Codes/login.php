<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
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
    form {
        background-color: #fff;
        padding: 30px 40px;
        border-radius: 10px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        width: 300px;
    }

    input[type="email"],
    input[type="password"] {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        margin-bottom: 20px;
        border: 1px solid #ccc;
        border-radius: 5px;
        box-sizing: border-box;
    }

    input[type="submit"] {
        background:linear-gradient(to right, #009688, #4caf50);
        color: white;
        padding: 10px 15px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        width: 100%;
        font-weight: bold;
    }

    input[type="submit"]:hover {
        background: linear-gradient(to right, #2c7a73ff, #228725ff) ;
    }

    label {
        font-weight: bold;
    }
    a{
        color:black;
        text-decoration:none;
    }
    .registration{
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
    <header>
    <nav>
      <div class="logo">HomeFix</div>
    </nav>
    <div class="hero">
      <h1>Book a Trusted Service</h1>
      <p>Fast, Reliable, and Affordable Home Services</p>
    </div>
  </header>
    <h2>Login Form</h2>
    <form action="" method="POST">
        Email: 
        <input type="email" name="Email" id=""><br>
        Password:
        <input type="password" name="Password" id=""><br><br>
        <input type="submit" value="Login" name = "Submit"><br><br>
        <div class="registration">
            <label for="Registration">Create an account? <a href="registration.php">Register</a></label>
        </div>
    </form>

    <?php

    include 'dbconnect.php';
    session_name("HomeFix");
    session_start();
        if(isset($_POST['Submit'])){
            $Email = $_POST['Email'];
            $Password = md5($_POST['Password']);

            $sql = "SELECT * FROM userdata WHERE Email = '$Email' and Password = '$Password' ";

            $result = mysqli_query($conn, $sql);
            $num = mysqli_num_rows($result);

            if($num > 0){
                echo "<script>
                alert('Login success')
                </script>";

                $_SESSION['Login'] = $Email;
                header("Location:http://localhost/WT%20Project/index.php ");

            }
            else{

                echo "<script>
                alert('Login failed')</script>";

            }
        }

    ?>
</body>
</html>
