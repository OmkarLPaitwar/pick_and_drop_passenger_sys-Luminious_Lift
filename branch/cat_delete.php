<?php

$con=mysqli_connect("localhost","root","","luminouslift")or die("Database Error....!");

  $id=$_GET['id'];

   

   if(mysqli_query($con,"DELETE FROM newcat WHERE cid='".$id."'"))
    {
        echo "
        <script>
        alert('Category Deleted Successfully');
        window.location.href='cat_detail.php';
        </script>
        ";
    }
    else
    {
        echo "
        <script>
        alert('Try Again');
        window.location.href='cat_detail.php';
        </script>
        ";
    }
?>