<!DOCTYPE html>
<?php
$con=mysqli_connect("localhost","root","","luminouslift")or die("Database Error....!");
session_start();
    if(isset($_SESSION['admin']))
    {

    }
    else
    {
        echo '
     <script>
       window.location.href="../index.php";
        </script>
        ';
    }
  $bdata=mysqli_fetch_row(mysqli_query($con,"SELECT * FROM b_reg WHERE id='".$_GET['id']."'"));

?>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>LuminousLift</title>
  <meta content="" name="description">
  <meta content="" name="keywords">


  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php
      include("side.php");
    ?>
    <main class="main" id="main">
    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body" style="border-right: 4px solid orange;border-radius: 10px;">
              <h5 class="card-title"><b>Branch Update</b></h5>

             <!-- Floating Labels Form -->
             <form class="row g-3 justify-content-center" action="update_branch.php" method="POST" enctype="multipart/form-data">
              

                <div class="col-md-6" style="text-align: center;color: blue; font-weight: bold;">Owner </div>
                <div class="col-md-6" style="text-align: center;color: blue; font-weight: bold;">Branch </div>


                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="text" value="<?php echo $bdata[1]?>" class="form-control" id="floatingb_name" name="ownername" placeholder="owner Name">

                    <input type="hidden" value="<?php echo $bdata[0]?>" class="form-control" id="floatingb_name" name="id" placeholder="owner Name">

                    <label for="floatinb_oname">Owner Name</label>
                  </div>
                </div>
                
             <div class="col-md-6">
                  <div class="form-floating">
                    <input type="text" value="<?php echo $bdata[2]?>" class="form-control" id="floatingb_bname" name="branchname" placeholder="Branch Name">
                    <label for="floatinb_bname">Branch name</label>
                  </div>
                </div>
               
                <div class="col-md-6">
                  <div class="form-floating">
                    <textarea class="form-control" cols="20" row="9" id="floatingaddress" name="o_address" placeholder="Address"><?php echo $bdata[3]?></textarea>
                    <label for="floatingaddress">Address</label>
                  </div>
                  
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="number" value="<?php echo $bdata[6]?>" class="form-control" id="floatingmobno" name="o_mobile" placeholder="Mobile No.">
                    <label for="floatingmobno">Mobile No.</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="number" value="<?php echo $bdata[5]?>" class="form-control" id="floatingmobno" name="b_mobile" placeholder="Mobile No.">
                    <label for="floatingmobno">Mobile No.</label>
                  </div>
                </div>
                
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="email" value="<?php echo $bdata[7]?>" class="form-control" id="floatingEmail" name="o_email" placeholder="Email">
                    <label for="floatingEmail">Email</label>
                  </div>
                </div>
                

                <div class="col-md-6">
                  <div class="form-floating">
                    <input value="<?php echo $bdata[8]?>" type="email" class="form-control" id="floatingEmail" name="b_email" placeholder="Email">
                    <label for="floatingEmail">Email</label>
                  </div>
                </div>
                

                
                
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="date" class="form-control" value="<?php echo $bdata[9]?>" id="floatingo_date" name="o_date" placeholder="Open Date">
                    <label for="floatingo_date">Open Date</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="date" value="<?php echo $bdata[10]?>" class="form-control" id="floatingo_dob" name="dob" placeholder="DOB">
                    <label for="floatingo_dob">DOB</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <textarea class="form-control" cols="20" row="9" id="floatingaddress" name="b_address" placeholder="Address"><?php echo $bdata[4]?></textarea>
                    <label for="floatingo_address">Address</label>
                  </div>
                </div>
                <div class="col-md-12" style="text-align: center;color: blue; font-weight: bold;">Login Credintials</div>
                
                
                <div class="col-md-4">
                  <div class="form-floating">
                    <input value="<?php echo $bdata[11]?>" type="text" class="form-control" id="loatingo_uname" name="username" placeholder="Username">
                    <label for="loatingo_uname">Username</label>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-floating">
                    <input type="text" value="<?php echo $bdata[12]?>" class="form-control" id="floatingo_pname" name="password" placeholder="Password">
                    <label for="floatingo_pname">Password</label>
                  </div>
                </div>

                

                <div class="col-md-6 text-center">
                  <div class="form-floating text-center">
                    <input type="submit" class="btn btn-success" value="save" name="submit" >
                    <input type="button" class="btn btn-danger" value="cancel" name="cancel">
                  </div>
                </div>

              </form><!-- End floating Labels Form -->


            </div>
          </div>

        </div>

      
      </div>
    </section>
    </main>
    <?php
    include("footer.php");
    ?>
    <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/chart.js/chart.umd.js"></script>
  <script src="assets/vendor/echarts/echarts.min.js"></script>
  <script src="assets/vendor/quill/quill.min.js"></script>
  <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>
</body>
</html>
<?php
if(isset($_POST['submit']))
{
    $ownername=$_POST['ownername'];
    $branchname=$_POST['branchname'];
    $o_address=$_POST['o_address'];
    $b_address=$_POST['b_address'];
    $o_mobile=$_POST['o_mobile'];
    $b_mobile=$_POST['b_mobile'];
    $o_email=$_POST['o_email'];
    $b_email=$_POST['b_email'];
    $o_date=$_POST['o_date'];
    $dob=$_POST['dob'];
    $username=$_POST['username'];
    $password=$_POST['password'];
    $id=$_POST['id'];



    if(mysqli_query($con,"UPDATE b_reg SET ownername='".$ownername."',branchname='".$branchname."',o_address='".$o_address."',b_address='".$b_address."',o_mobile='".$o_mobile."',b_mobile='".$b_mobile."',o_email='".$o_email."',b_email='".$b_email."',o_date='".$o_date."',dob='".$dob."',username='".$username."',password='".$password."' WHERE id='".$id."' "))
    {
        echo "
        <script>
        alert('Branch Updated');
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
}

?>