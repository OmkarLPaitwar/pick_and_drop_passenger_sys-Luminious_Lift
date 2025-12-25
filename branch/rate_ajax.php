<?php
$con=mysqli_connect("localhost","root","","luminouslift")or die("Database Error....!");

$vc= $_POST['vid'];

$c1=mysqli_query($con,"SELECT * FROM new_vehicle WHERE vid='".$vc."'");
$vrate=mysqli_fetch_row($c1);
echo $vrate[6];
?>                                                                                               