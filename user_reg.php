<?php
session_start();
?>
<!DOCTYPE html>
<?php
  $con=mysqli_connect('localhost', 'root', '', 'luminouslift') or die(mysqli_error($con));
?>
<html lang="en">
<head>
  <!-- Design by foolishdeveloper.com -->
    <title></title>
 
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
    <!--Stylesheet-->
    <style media="screen">
      *,
*:before,
*:after{
    padding: 0;
    margin: 0;
    box-sizing: border-box;
}
body{
    background-color: #080710;
}
.background{
    width: 430px;
    height: 520px;
    position: absolute;
    transform: translate(-50%,-50%);
    left: 50%;
    top: 50%;
}
.background .shape{
    height: 200px;
    width: 200px;
    position: absolute;
    border-radius: 50%;
}
.shape:first-child{
    background: linear-gradient(
        #1845ad,
        #23a2f6
    );
    left: -80px;
    top: -80px;
}
.shape:last-child{
    background: linear-gradient(
        to right,
        #ff512f,
        #f09819
    );
    right: -30px;
    bottom: -80px;
}
form{
    height: 880px;
    width: 600px;
    background-color: rgba(255,255,255,0.13);
    position: absolute;
    transform: translate(-50%,-50%);
    top: 50%;
    left: 50%;
    border-radius: 10px;
    backdrop-filter: blur(10px);
    border: 2px solid rgba(255,255,255,0.1);
    box-shadow: 0 0 40px rgba(8,7,16,0.6);
    padding: 50px 35px;
}
form *{
    font-family: 'Poppins',sans-serif;
    color: #ffffff;
    letter-spacing: 0.5px;
    outline: none;
    border: none;
}
form h3{
    font-size: 32px;
    font-weight: 500;
    line-height: 42px;
    text-align: center;
}

label{
    display: block;
    margin-top: 30px;
    font-size: 16px;
    font-weight: 500;
}
input{
    display: block;
    height: 50px;
    width: 100%;
    background-color: rgba(255,255,255,0.07);
    border-radius: 3px;
    padding: 0 10px;
    margin-top: 8px;
    font-size: 14px;
    font-weight: 300;
}
::placeholder{
    color: #e5e5e5;
}
button{
    margin-top: 50px;
    width: 100%;
    background-color: #ffffff;
    color: #080710;
    padding: 15px 0;
    font-size: 18px;
    font-weight: 600;
    border-radius: 5px;
    cursor: pointer;
}
.social{
  margin-top: 30px;
  display: flex;
}
.social div{
  background: red;
  width: 150px;
  border-radius: 3px;
  padding: 5px 10px 10px 5px;
  background-color: rgba(255,255,255,0.27);
  color: #eaf0fb;
  text-align: center;
}
.social div:hover{
  background-color: rgba(255,255,255,0.47);
}
.social .fb{
  margin-left: 25px;
}
.social i{
  margin-right: 4px;
}

    </style>
</head>
<body>
    <div class="background">
        <div class="shape"></div>
        <div class="shape"></div>
    </div>
    <form action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>" method="post" >
        <h3> User Registration.</h3>

        <label for="username">Full Name</label>
        <input type="text" required placeholder="full name" name="rname" class="form-control">

        <label for="username">Number</label>
        <input type="number" required placeholder="mobile no." name="rmobile" class="form-control">

        <label for="username">Email</label>
       <input type="email" required placeholder="email" name="remail" class="form-control">

        <label for="username">Username</label>
       <input type="text" placeholder="username" required name="runame" class="form-control">

        <label for="username">Password</label>
      <input type="password" placeholder="password" required name="rpass" class="form-control">

        <label for="password">Confirm Password</label>
        <input type="password" placeholder="confirm password" required name="rcpass" class="form-control">

        <button type="submit" value="Sign Up"  name="save">Log In</button>
       
    </form>
</body>
</html>

	<?php
	if (isset($_POST['save'])) {

		// $rname = mysqli_real_escape_string($con, $_POST['rname']);
		// $rmobile = mysqli_real_escape_string($con, $_POST['rmobile']);
		// $remail = mysqli_real_escape_string($con, $_POST['remail']);
		// $runame = mysqli_real_escape_string($con, $_POST['runame']);
		// $rpass = mysqli_real_escape_string($con, $_POST['rpass']);
		// $rcpass = mysqli_real_escape_string($con, $_POST['rcpass']);

		// $pass = password_hash($rpass, PASSWORD_BCRYPT);
		// $cpass = password_hash($rcpass, PASSWORD_BCRYPT);

		$rname = $_POST['rname'];
		$rmobile = $_POST['rmobile'];
		$remail = $_POST['remail'];
		$runame = $_POST['runame'];
		$rpass = $_POST['rpass'];
		$rcpass = $_POST['rcpass'];

		$pass = $rpass;
		$cpass = $rcpass;

		$emailquery = "select * from ureg where email = '" . $remail . "'";
		$query = mysqli_query($con, $emailquery);

		$emailcount = mysqli_num_rows($query);

		if ($emailcount > 0) {
			echo '<script> alert("email already exists"); </script>';
		} else {
			if ($pass === $cpass) {
				$insertquery = "insert into ureg values('', '" . $rname . "', '" . $rmobile . "', '" . $remail . "', '" . $runame . "', '" . $pass . "', '" . $cpass . "')";

				$iquery = mysqli_query($con, $insertquery);

				if ($iquery) {
					echo '<script> alert("Registration Successful"); 
					window.location.href="user_login.php";
					</script>';
				} else {
					echo '<script> alert("Registration Successful"); </script>';
				}
			} else {
				echo '<script> alert("password are not matching"); </script>';
			}
		}
	}
	?>