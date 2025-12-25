<!DOCTYPE html>
<html>
<?php
$con = mysqli_connect("localhost", "root", "", "luminouslift") or die("Database Error....!");
?>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <title>Branch Login</title>
  <link rel="stylesheet" href="./bootstrap-5.3.2-dist/css/bootstrap.css">
  <link rel="stylesheet" href="./css/admin_login.css">
</head>
<body>
  <div class="container cont">
    <form action="branch_login.php" method="post" class="row p-4 text-center justify-content-center">

      <div class="row justify-content-center">
        <div class="col-12 mb-5 fleg">
          <legend>Branch Login</legend>
        </div>
      </div>
      
      <div class="row justify-content-center text-center">
        <div class="col-8">
          <div class="mb-4">
            <label for="u-name" class="mb-1"><i class="fa-solid fa-user" style="color: #74C0FC;"></i></label>
            <input type="text" class="form-control uname" id="u-name" name="username" required placeholder="Username">
          </div>
        </div>
      </div>
      
      <div class="row justify-content-center text-center">
        <div class="col-8">
          <div class=" mb-5">
            <label for="u-pass" class="mb-1"><i class="fa-solid fa-lock" style="color: #74C0FC;"></i></label>
            <input type="password" id="u-pass" name="password" required class="form-control upass" placeholder="Password">
          </div>
        </div>
      </div>

      <div class="row mb-3 justify-content-center text-center">
        <div class="col-5">
        <button type="submit" name="save" class="btn li-btn btn-outline-warning"> Log in</button>
        </div>
      </div>
    </form>
  </div>
</body>
</html>
<?php
if(isset($_POST['save']))
{
    
    $uname=$_POST['username'];
    $pass=$_POST['password'];
    
    $res=mysqli_query($con,"SELECT * FROM b_reg WHERE username='".$uname."' && password='".$pass."'");
    $row=mysqli_fetch_row($res);

   

   if($num=mysqli_num_rows($res)>0)
     {
     session_start();
     $_SESSION['branch']=$row[0];

    echo'
    <script>
        window.location.href="branch/index.php";
    </script>
    ';
    }
   
   
    
    else
    {
        echo'
    <script>
    alert("Wrong Username & Password ");
   window.location.href="branch_login.php";
    </script>
    ';
    }
}
?>