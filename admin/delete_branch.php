<?php

$con=mysqli_connect("localhost","root","","luminouslift")or die("Database Error....!");

  $id=$_GET['id'];

   

   if(mysqli_query($con,"DELETE FROM b_reg WHERE id='".$id."'"))
    {
        echo "
        <script>
        alert('Branch Deleted Successfully');
        window.location.href='branch_det.php';
        </script>
        ";
    }
    else
    {
        echo "
        <script>
        alert('Try Again');
        window.location.href='branch_det.php';
        </script>
        ";
    }
?>