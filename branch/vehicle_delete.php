<?php

$con=mysqli_connect("localhost","root","","luminouslift")or die("Database Error....!");

  $id=$_GET['id'];

   

   if(mysqli_query($con,"DELETE FROM new_vehicle WHERE vid='".$id."'"))
    {
        echo "
        <script>
        alert('Vehicle Deleted Successfully');
        window.location.href='vehicle_detail.php';
        </script>
        ";
    }
    else
    {
        echo "
        <script>
        alert('Try Again');
        window.location.href='vehicle_detail.php';
        </script>
        ";
    }
?>