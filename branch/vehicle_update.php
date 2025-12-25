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
    $vdata=mysqli_fetch_row(mysqli_query($con,"SELECT * FROM new_vehicle WHERE vid='".$_GET['id']."'"));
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
        <div class="col-lg-2"></div>
        <div class="col-lg-7">

          <div class="card">
            <div class="card-body" style="border-right: 4px solid orange;border-radius: 10px;">
              <h5 class="card-title"><b>Vehicle Update</b></h5>

             <!-- Floating Labels Form -->
             <form method="post" action="vehicle_update.php" class="row g-3 justify-content-center" enctype="multipart/form-data">
                <div class="col-md-12">
                  <div class="form-floating">
                    <select class="form-control" name="catname">
                      <option>Select Category</option>
                      <?php
                      $res2=mysqli_query($con,"SELECT * FROM newcat WHERE BID='".$_SESSION['branch']."'");
                          while($cat=mysqli_fetch_row($res2))
                          {

                          echo"<option value='".$cat[0]."'>$cat[1]</option>";
                        }
                        ?>
                    </select>
                    <label for="floatingcat">Category</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="text" class="form-control" id="floatingmod" value="<?php echo $vdata[2] ?>" name="modname" placeholder="Model">
                    <label for="floatingmod">Model</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="text" class="form-control" id="floatingveno" value="<?php echo $vdata[3] ?>" name="vehicleno" placeholder="Vehicle No">
                    <label for="floatingveno">Vehicle No</label>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-floating">
                    <input type="text" class="form-control" id="floatingvename" value="<?php echo $vdata[4] ?>" name="vehiclename" placeholder="Vehicle Name">
                    <label for="floatingvename">Vehicle Name</label>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-floating">
                    <input type="hidden" class="form-control" value="<?php echo $vdata[0] ?>" name="vehicleid">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="number" class="form-control" id="floatingpassno" value="<?php echo $vdata[5] ?>" name="passno" placeholder="Number of Passenger">
                    <label for="floatingpassno">Number of Passenger</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="number" class="form-control" id="floatingcat" value="<?php echo $vdata[6] ?>" name="rate" placeholder="Rate/Km">
                    <label for="floatingrpk">Rate/Km</label>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-floating">
                    <textarea class="form-control" cols="20" row="9" id="floatingfac" name="facility" placeholder="Facilities"><?php echo $vdata[7] ?></textarea>
                    <label for="floatingfac">Facilities</label>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-floating"> 
                    <input type="file" class="form-control" id="floatingimg" value="<?php echo $vdata[8] ?>" name="image" placeholder="upload image">
                    <label for="floatingimg">Upload photo</label>
                  </div>
                </div>

                <div class="col-md-6 text-center">
                  <div class="form-floating text-center">
                    <input type="submit" class="btn btn-success" id="floatingphone" name="submit" placeholder="Mobile No.">
                    <input type="reset" class="btn btn-danger" name="reset" value="cancel">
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
  $catname =  $_POST["catname"];
  $modname =  $_POST["modname"];
  $vehicleno =  $_POST["vehicleno"];
  $vehiclename =  $_POST["vehiclename"];
  $passno =  $_POST["passno"];
  $rate =  $_POST["rate"];
  $facility =  $_POST["facility"];
  $vid = $_POST['vehicleid'];

  $max_id=1;
  $max1=mysqli_query($con,"select MAX(vid) from new_vehicle");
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
              $newname="$max_id"."_vehicle."."png";//name of file name to be saved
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
    
 
     if(mysqli_query($con,'update new_vehicle set CAT_ID = "'.$catname.'", model="'.$modname.'", vehicle_no="'.$vehicleno.'", vehicle_name="'.$vehiclename.'", passenger_no="'.$passno.'", rate_per_km="'.$rate.'", facilities="'.$facility.'", photo="'.$targetfile.'", BID="'.$_SESSION['branch'].'" where vid = "'.$vid.'"'))
     {
         echo "
         <script>
         alert('Vehicle Updated');
         window.location.href='vehicle_detail.php';
         </script>
         ";
     }
     else
     {
         echo "
         <script>
         alert('Try Again');
         window.location.href='vehicle_detail.php';
         </script>
         ";
     }
 }
 }
 }
 }

//   $res=mysqli_query($con,'insert into new_vehicle values("", "'.$catname.'", "'.$modname.'", "'.$vehicleno.'", "'.$vehiclename.'", "'.$passno.'", "'.$rate.'", "'.$facility.'");');

//   if($res){
    // ?>
//     <script>
//       alert('data inserted');
//       window.location='new_vehicle.php';
//     </script>
//     <?php
//   }

//  }
?>