<?php

$con=mysqli_connect("localhost","root","","luminouslift")or die("Database Error....!");

  $id=$_GET['id'];

   

   if(mysqli_query($con,"DELETE FROM new_driver WHERE id='".$id."'"))
    {
        echo "
        <script>
        alert('Driver Deleted Successfully');
        window.location.href='driver_details.php';
        </script>
        ";
    }
    else
    {
        echo "
        <script>
        alert('Try Again');
        window.location.href='driver_details.php';
        </script>
        ";
    }
?>