.<?php
$con=mysqli_connect("localhost","root","","luminouslift")or die("Database Error....!");

$cats= $_POST['cid'];

$c1=mysqli_query($con,"SELECT * FROM new_vehicle WHERE CAT_ID='".$cats."'");
echo "<option >Select Vehicle</option>";

while($c=mysqli_fetch_row($c1))
{
echo "<option value='".$c[0]."'>$c[4]</option>";

}
?>.                                                                                                