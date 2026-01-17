<?php
    include 'dbconnect.php';
    $BId=$_GET['BId'];
    session_name("HomeFix");
    session_start();

    $Profile = $_SESSION['Login'];
    if($Profile==true){

    }
    else{
        header('Location:http://localhost/WT%20Project/registration.php');
    }
    $sql = "SELECT * FROM bookings where email='$Profile' ";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($result);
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

    .btn {
      background-color: #ffffff;
      color: #009688;
      padding: 12px 25px;
      border-radius: 25px;
      text-decoration: none;
      font-weight: bold;
      display: inline-block;
      margin-top: 10px;
    }

    footer {
      background-color: #333;
      color: #fff;
      padding: 20px 0;
      text-align: center;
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
        <li><a href="logout.php" onclick="return confirm('Are you sure you want to Logout?')">Log Out</a></li>
        <li><a href="#">👤<?php echo $row['Email'];?></a></li>  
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
      <input type="text" id="name" name="Name" value="<?php echo $row['Name']; ?>"  required readonly />

      <label for="email">Email:</label>
      <input type="email" id="email" name="Email" value="<?php echo $row['Email']; ?>" required readonly/>

      <label for="phone">Phone:</label>
      <input type="text" id="phone" name="Phone" value="<?php echo $row['Phone']; ?>" required />

      <label for="address">Address:</label>
      <input type="text" id="address" name="Address" value="<?php echo $row['Address']; ?>" required />

      <label for="service">Service:</label>
      <select id="service" name="Service"  required>
        <option value="">Select Service</option>
        <option value="Plumber" <?php if($row['Service']=='Plumber') echo 'selected';?>>Plumber</option>
        <option value="Electrician" <?php if($row['Service']=='Electrician') echo 'selected';?>>Electrician</option>
        <option value="House Cleaning" <?php if($row['Service']=='House Cleaning') echo 'selected';?>>House Cleaning</option>
        <option value="Appliance Servicing" <?php if($row['Service']=='Appliance Servicing') echo 'selected';?>>Appliance Servicing</option>
      </select>

      <label for="date">Preferred Date:</label>
      <input type="date" id="date" name="VisitDate" value="<?php echo $row['VisitDate']; ?>" required />

      <label for="time">Preferred Time:</label>
      <input type="time" id="time" name="VisitTime" value="<?php echo $row['VisitTime']; ?>" required />

      <button type="submit" name="Submit">Submit Booking</button>
    </form>
  </section>

  <footer>
    <p>&copy; 2025 HomeFix. All rights reserved.</p>
  </footer>
    <?php
      if(isset($_POST['Submit'])){
        $Name=$_POST['Name'];
        $Email=$_POST['Email'];
        $Phone=$_POST['Phone'];
        $Address=$_POST['Address'];
        $Service=$_POST['Service'];
        $VisitDate=$_POST['VisitDate'];
        $VisitTime=$_POST['VisitTime'];

        $sql="UPDATE bookings set Name='$Name',Email='$Email',Phone='$Phone',Address='$Address',Service='$Service',VisitDate='$VisitDate',VisitTime='$VisitTime' where BId='$BId'";

        $result=mysqli_query($conn,$sql);
        
        if($result){
          echo "<script>alert('Your request has been submitted.Our team will contact you soon.')</script>";
        }
        else{
          echo "<script>alert('Error! Try Again.')</script>";
        }
      }
    ?>
</body>
</html>
