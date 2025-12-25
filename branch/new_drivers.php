<!DOCTYPE html>
<?php
$con=mysqli_connect("localhost","root","","luminouslift")or die("Database Error....!");
session_start();
    if(isset($_SESSION['branch']))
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
    <br>
    <br>
    <br>
    <br>
    <main class="main" id="main">
    <section class="section">
      <div class="row" style="margin-top: -60px;">
        <div class="col-lg-2"></div>
        <div class="col-lg-8">

          <div class="card">
            <div class="card-body" style="border-right: 4px solid orange;border-radius: 10px;">
              <h5 class="card-title"><b>Driver Registration</b></h5>

             <!-- Floating Labels Form -->
             <form method="post" action="new_drivers.php" class="row g-3 justify-content-center" enctype="multipart/form-data">
                <div class="col-md-12">
                  <div class="form-floating">
                    <input type="text" class="form-control" id="floatingdname" name="dname" placeholder="Driver Name">
                    <label for="floatingdname">Driver Name</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="number" class="form-control" id="floatingnum" name="num" placeholder="number">
                    <label for="floatingnum">Number</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="email" class="form-control" id="floatingemail" name="email" placeholder="Email">
                    <label for="floatingemail">Email</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="number" class="form-control" id="floatingadharno" name="anum" placeholder="Adhar Number">
                    <label for="floatingadharno">Adhar Number</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="text" class="form-control" id="floatingEdu" name="edu" placeholder="Education">
                    <label for="floatingEdu">Education</label>
                  </div>
                </div>
               
                <div class="col-md-6">
                  <div class="form-floating">
                    <select class="form-control" name="gen">
                      <option selected>Male</option>
                      <option>Female</option>
                    </select>
                    <label for="floatingEdu">Gender</label>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="text" class="form-control" id="floatingex" name="exp" placeholder="Experience">
                    <label for="floatingex">Experience</label>
                  </div>
                </div>

                 <div class="col-md-6">
                  <div class="form-floating">
                    <input type="text" class="form-control" id="floatingex" name="uname" placeholder="Experience">
                    <label for="floatingex">Username</label>
                  </div>
                </div>

                 <div class="col-md-6">
                  <div class="form-floating">
                    <input type="text" class="form-control" id="floatingex" name="pass" placeholder="Experience">
                    <label for="floatingex">Password</label>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="date" class="form-control" id="floatindob" name="dob" placeholder="Date of Birth">
                    <label for="floatingdob">Date of Birth</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="file" class="form-control" id="floatingimg" name="image" placeholder="upload photo">
                    <label for="floatingimg">Upload photo</label>
                  </div>
                </div>

                <div class="col-md-6 text-center">
                  <div class="form-floating text-center">
                    <input type="submit" class="btn btn-success" name="submit" id="floatingsub">
                    <input type="button" class="btn btn-danger" value="cancel">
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
 if(isset($_POST["submit"])){
  $dname =  $_POST["dname"];
  $num =  $_POST["num"];
  $email =  $_POST["email"];
  $anum =  $_POST["anum"];
  $edu =  $_POST["edu"];
  $gen =  $_POST["gen"];
  $exp =  $_POST["exp"];
  $dob =  $_POST["dob"];
  $uname =  $_POST["uname"];
  $pass =  $_POST["pass"];

  

  $max_id=1;
  $max1=mysqli_query($con,"select MAX(id) from new_driver");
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
              $newname="$max_id"."_driver."."png";//name of file name to be saved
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
    
 
     if(mysqli_query($con,'INSERT INTO new_driver VALUES("", "'.$dname.'", "'.$num.'", "'.$email.'", "'.$anum.'", "'.$edu.'", "'.$gen.'", "'.$exp.'", "'.$dob.'","'.$targetfile.'","'.$_SESSION['branch'].'","'.$uname.'","'.$pass.'")'))
     {
         echo "
         <script>
         alert('New Driver Added');
         window.location.href='new_drivers.php';
         </script>
         ";
     }
     else
     {
         echo "
         <script>
         alert('Try Again');
         window.location.href='new_drivers.php';
         </script>
         ";
     }
 }
 }
 }
 }


  // $res=mysqli_query($con,'insert into new_driver values("", "'.$dname.'", "'.$num.'", "'.$email.'", "'.$anum.'", "'.$edu.'", "'.$gen.'", "'.$exp.'", "'.$dob.'");');


 ?>