<?php
  include 'dbconnect.php';
  session_name("HomeFix");
  session_start();
  $Profile=$_SESSION['Login'];
  if($Profile==true){

  }
  else{
    header('Location:http://localhost/WT%20Project/registration.php');
  }
  $sql="Select * from userdata where email='$Profile'";
  $result=mysqli_query($conn,$sql);
  $row=mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
      width:100%
    }
    
    header {
      background: linear-gradient(to right, #009688, #4caf50);
      color: white;
      padding-bottom: 20px;
      width:100%;
      max-width:100vw;
      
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
    table{
        width: 50% ;
        overflow-x: hidden;  
        text-align: center;
        border-collapse:collapse;
        color:white;
        margin: 0 auto;
    }
    img{
        height: 100px;
        width: 100px;
    }
    th{
        background:#4caf50;
    }
    td{
      color:black;
    }
    a{
        color:white;
        text-decoration:none;
    }
    button{
        background-color:green;
        border-radius:100px;
        padding:10px;
    }
    footer {
      background-color: #333;
      color: #fff;
      padding: 20px 0;
      text-align: center;
      position: fixed;
      bottom: 0;
      width: 100%;

    }
    table th, td{
        padding:10px;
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
      <h1>Your Bookings</h1>
      <p>Track Your Booking</p>
    </div>
  </header>
  <br><br>
    <table border="1">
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
        <?php
            $userEmail=$_SESSION['Login'];

            $sql="Select * from bookings where Email=?";
           
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $userEmail);
            $stmt->execute();
            $result = $stmt->get_result();
            $num=mysqli_num_rows($result);
            if($num>0){
              while($row=mysqli_fetch_assoc($result)){
                ?>
                <tr>
                  <td><?php echo $row['Name']?></td>
                  <td><?php echo $row['Email']?></td>
                  <td><?php echo $row['Phone']?></td>
                  <td><?php echo $row['Address']?></td>
                  <td><?php echo $row['Service']?></td>
                  <td><?php echo $row['VisitDate']?></td>
                  <td><?php echo $row['VisitTime']?></td>
                  <td>
                    <button><a href="delete.php?BId=<?php echo $row['BId'];?>">Cancel</a></button><br><br>
                    <button><a href="update.php?BId=<?php echo $row['BId'];?>">Edit</a></button><br><br>

                  </td>
                </tr>
              <?php
              }
            }
            ?>
    </table>
    <footer>
    <p>&copy; 2025 HomeFix. All rights reserved.</p>
    </footer>
</body>
</html>