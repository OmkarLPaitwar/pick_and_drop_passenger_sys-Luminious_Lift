<?php
$con=mysqli_connect("localhost","root","","luminouslift")or die("Database Error....!");


  $book_id=$_GET['bid'];
  $sts=$_GET['sts'];


  $res=mysqli_query($con,"UPDATE booking SET status='".$sts."' WHERE id='".$book_id."' ");
  if($res){
    
    echo"<script>
      alert('Record Updated');
    window.location='index.php';

    </script>";
  }
  echo"<script>
      alert('Try Again');

    window.location='index.php';
  </script>";

?>