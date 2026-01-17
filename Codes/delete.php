<?php
    include 'dbconnect.php';
    $BId=$_GET['BId'];
    $sql="Delete from bookings where $BId='$BId'";
    $result=mysqli_query($conn,$sql);
    if($result){
        echo "<script>
            alert('Booking cancelled successfully')
            header('location:http://localhost/WT%20Project/viewbookings.php')
        </script>";
    }
    else{
        echo "<script>
            alert('Booking process aborted')
            header('location:http://localhost/WT%20Project/viewbookings.php')
        </script>";
    }
?>