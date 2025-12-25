<!DOCTYPE html>
<?php
error_reporting(0);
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
  $bdata=mysqli_fetch_row(mysqli_query($con,"SELECT * FROM booking WHERE id='".$_SESSION['branch']."'"));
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
    

     <section class="section profile">
      <div class="row">
       

        <?php
          $res=mysqli_query($con,"SELECT * FROM booking WHERE BID='".$_SESSION['branch']."'");
          while($row=mysqli_fetch_row($res))
          {

            $catn=mysqli_fetch_row(mysqli_query($con,"SELECT * FROM newcat WHERE cid='".$row[1]."'"));

            $vname=mysqli_fetch_row(mysqli_query($con,"SELECT * FROM new_vehicle WHERE vid='".$row[2]."'"));

            $dri=mysqli_fetch_row(mysqli_query($con,"SELECT * FROM new_driver WHERE id='".$row[3]."'"));

            $tt=$row[17]+$row[19];

        echo'<div class="col-xl-12">
          <div class="card">
            <div class="card-body pt-3">
              <!-- Bordered Tabs -->
             
              <div class="tab-content pt-2">

                <div class="tab-pane fade show active profile-overview" id="profile-overview">

                  <h5 class="card-title">Booking Details</h5>

                  <div class="row">
                    <div class="col-lg-4 col-md-4 label "><b style="color:#000"tyle="color:#000">Customer Name</b></div>
                    <div class="col-lg-8 col-md-8"><b style="color:blue">'.$row[4].'</b></div>
                  </div>
                  <hr>
                 

                  <div class="row">
                    <div class="col-lg-2 col-md-2 label"><b style="color:#000">Category</b></div>
                    <div class="col-lg-2 col-md-2">'.$catn[1].'</div>

                    <div class="col-lg-2 col-md-2 label"><b style="color:#000">Vehicle</b></div>
                    <div class="col-lg-2 col-md-2">'.$vname[4].'</div>
                 
                    <div class="col-lg-2 col-md-2 label"><b style="color:#000">Driver</b></div>
                    <div class="col-lg-2 col-md-2">'.$dri[1].'</div>
                  
                    
                  </div>
                  <hr>


                  <div class="row">
                    <div class="col-lg-2 col-md-2 label"><b style="color:#000">Email</b></div>
                    <div class="col-lg-2 col-md-2">'.$row[5].'</div>

                    <div class="col-lg-2 col-md-2 label"><b style="color:#000">Mobile</b></div>
                    <div class="col-lg-2 col-md-2">'.$row[6].'</div>
                 
                    <div class="col-lg-2 col-md-2 label"><b style="color:#000">No.of passneger</b></div>
                    <div class="col-lg-2 col-md-2">'.$row[7].'</div>
                    
                  </div>

                  <hr>


                  <div class="row">
                  <div class="col-lg-2 col-md-2 label"><b style="color:#000">Address</b></div>
                    <div class="col-lg-2 col-md-2">'.$row[8].'</div>
                  
                    <div class="col-lg-2 col-md-2 label"><b style="color:#000">Booking date</b></div>
                    <div class="col-lg-2 col-md-2">'.$row[9].'</div>
                  

                    
                    <div class="col-lg-2 col-md-2 label"><b style="color:#000">Pick date</b></div>
                    <div class="col-lg-2 col-md-2">'.$row[10].'</div>
                 
                   
                  </div>
                  <hr>

                  <div class="row">
                   <div class="col-lg-2 col-md-2 label"><b style="color:#000">Pick time</b></div>
                    <div class="col-lg-2 col-md-2">'.$row[11].'</div>

                    <div class="col-lg-2 col-md-2 label"><b style="color:#000">Pick point</b></div>
                    <div class="col-lg-2 col-md-2">'.$row[12].'</div>
                 
                    <div class="col-lg-2 col-md-2 label"><b style="color:#000">Drop Date</b></div>
                    <div class="col-lg-2 col-md-2">'.$row[13].'</div>
                  
                   
                  </div>

                  <hr>


                  <div class="row">
                    <div class="col-lg-2 col-md-2 label"><b style="color:#000">Rate</b></div>
                    <div class="col-lg-2 col-md-2">'.$row[16].'</div>
                 
                    <div class="col-lg-2 col-md-2 label"><b style="color:#000">Total</b></div>
                    <div class="col-lg-2 col-md-2">'.$row[17].'</div>

                     <div class="col-lg-2 col-md-2 label"><b style="color:#000">Drop Place</b></div>
                    <div class="col-lg-2 col-md-2">'.$row[14].'</div>
                  
                    
                  </div>
                  <hr>


                  
                  <div class="row">
                  <div class="col-lg-2 col-md-2 label"><b style="color:#000">NO of days</b></div>
                    <div class="col-lg-2 col-md-2">'.$row[15].'</div>

                    <div class="col-lg-2 col-md-2 label"><b style="color:#000">Extra charge</b></div>
                    <div class="col-lg-2 col-md-2">'.$row[19].'</div>
                 
                    <div class="col-lg-2 col-md-4 label"><b style="color:#000">Grand total</b></div>
                    <div class="col-lg-2 col-md-8">'.$tt.'</div>
                  </div>
                  <hr>
                  
                  <div class="row">
                  <div class="col-lg-2 col-md-2 label"><b style="color:#000">Status</b></div>
                    <div class="col-lg-2 col-md-2">'.$row[18].'</div>
                    </div>

                  <hr>

                  <div class="row">
                    <div class="col-lg-4 "></div>

                    <div class="col-lg-2 ">
                      <a href="booking_update.php?updateid='.$row[0].'"> <button type="button" class="btn btn-primary"><i class="ri-ball-pen-line"></i></button></a>

                    </div>
                    <div class="col-lg-2">
                       <a href="driver_delete.php?id="'.$row[0].'"> <button type="button" class="btn btn-danger"><i class="ri-close-fill"></i></button></a>

                    </div>
                  </div>

                </div>

                

               

              </div><!-- End Bordered Tabs -->

            </div>
          </div>
        </div>';
        }
        ?>


      </div>
    </section>
    </main>
    <br>
    <br>
    <br>
    <br>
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
