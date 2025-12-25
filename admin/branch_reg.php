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
              <h5 class="card-title"><b>Branch Registration</b></h5>

             <!-- Floating Labels Form -->
             <form class="row g-3 justify-content-center" action="branch_reg.php" method="POST" enctype="multipart/form-data">
              

                <div class="col-md-6" style="text-align: center;color: blue; font-weight: bold;">Owner </div>
                <div class="col-md-6" style="text-align: center;color: blue; font-weight: bold;">Branch </div>


                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="text" class="form-control" id="floatingb_name" name="ownername" placeholder="owner Name">
                    <label for="floatinb_oname">Owner Name</label>
                  </div>
                </div>
                
             <div class="col-md-6">
                  <div class="form-floating">
                    <input type="text" class="form-control" id="floatingb_bname" name="branchname" placeholder="Branch Name">
                    <label for="floatinb_bname">Branch name</label>
                  </div>
                </div>
               
                <div class="col-md-6">
                  <div class="form-floating">
                    <textarea class="form-control" cols="20" row="9" id="floatingaddress" name="o_address" placeholder="Address"></textarea>
                    <label for="floatingaddress">Address</label>
                  </div>
                  
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="number" class="form-control" id="floatingmobno" name="o_mobile" placeholder="Mobile No.">
                    <label for="floatingmobno">Mobile No.</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="number" class="form-control" id="floatingmobno" name="b_mobile" placeholder="Mobile No.">
                    <label for="floatingmobno">Mobile No.</label>
                  </div>
                </div>
                
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="email" class="form-control" id="floatingEmail" name="o_email" placeholder="Email">
                    <label for="floatingEmail">Email</label>
                  </div>
                </div>
                

                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="email" class="form-control" id="floatingEmail" name="b_email" placeholder="Email">
                    <label for="floatingEmail">Email</label>
                  </div>
                </div>
                

                
                
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="date" class="form-control" id="floatingo_date" name="o_date" placeholder="Open Date">
                    <label for="floatingo_date">Open Date</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="date" class="form-control" id="floatingo_dob" name="dob" placeholder="DOB">
                    <label for="floatingo_dob">DOB</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="text" class="form-control" id="floatingo_address" name="b_address" placeholder="">
                    <label for="floatingo_address">Address</label>
                  </div>
                </div>
                <div class="col-md-12" style="text-align: center;color: blue; font-weight: bold;">Login Credintials</div>
                
                <div class="col-md-4">
                  <div class="form-floating">
                    <input type="file" class="form-control" id="floatingo_logo" name="image" >
                    <label for="floatingo_logo">Logo</label>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-floating">
                    <input type="text" class="form-control" id="loatingo_uname" name="username" placeholder="Username">
                    <label for="loatingo_uname">Username</label>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-floating">
                    <input type="text" class="form-control" id="floatingo_pname" name="password" placeholder="Password">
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

    $max_id=1;
 $max1=mysqli_query($con,"select MAX(id) from b_reg");
 $max=mysqli_fetch_row($max1);

      if($max[0])
      {
        $max=$max[0];
        $max_id=$max+1;
      }
      else 
      {
       $max_id=1;
       } 
      $file_exists=array("jpg","jpeg","png","gif","bmp","pdf");//file extenssions supported for upload 
        
        $upload_exists = end (explode('.', $_FILES["image"]["name"]));//find extension of file 
        if(($upload_exists==null )||($upload_exists==""))//file is none or of 0kb
        {
            
            echo"<script>alert('uncompatible file'); 
            </script>";
        }
        else
        {
            if((($_FILES['image']['size']<2000000) || in_array($upload_exists,$file_exists)))//file size & file extension support
            {
             $newname="$max_id"."_branch."."png";//name of file name to be saved
                echo$targetfile='upload/'.$newname;//location of folder with target file name 
                if($_FILES['image']['error']>0)//check if any error in file 
                {
                    echo"<script>alert('image 2 large  or pdf large size should b less than 2 mb');
                    </script>";
                }
                else
                {
                    //upload file to location set above
                    move_uploaded_file($_FILES['image']['tmp_name'],$targetfile);// code img code
   

    if(mysqli_query($con,"INSERT INTO b_reg VALUES('','".$ownername."','".$branchname."','".$o_address."','".$b_address."','".$o_mobile."','".$b_mobile."','".$o_email."','".$b_email."','".$o_date."','".$dob."','".$username."','".$password."','".$targetfile."')"))
    {
        echo "
        <script>
        alert('New Branch Added');
        window.location.href='branch_reg.php';
        </script>
        ";
    }
    else
    {
        echo "
        <script>
        alert('Try Again');
        window.location.href='branch_reg.php';
        </script>
        ";
    }
}
}
}
}
?>