<!DOCTYPE html>
<html lang="en">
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

    $cat=mysqli_num_rows(mysqli_query($con,"SELECT * FROM newcat WHERE BID='".$_SESSION['branch']."'"));
    $vc=mysqli_num_rows(mysqli_query($con,"SELECT * FROM new_vehicle WHERE BID='".$_SESSION['branch']."'"));
    $dri=mysqli_num_rows(mysqli_query($con,"SELECT * FROM new_driver WHERE BID='".$_SESSION['branch']."'"));
    $book=mysqli_num_rows(mysqli_query($con,"SELECT * FROM booking WHERE BID='".$_SESSION['branch']."'"));
?>
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>LuminousLift</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="../branch/assets/img/favicon.png" rel="icon">
  <link href="../branch/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="../branch/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../branch/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../branch/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="../branch/assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="../branch/assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="../branch/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="../branch/assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="../branch/assets/css/style.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: NiceAdmin
  * Updated: Jan 09 2024 with Bootstrap v5.3.2
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>
  <?php
    include('side.php');
  ?>
  
  <main id="main" class="main">

  

    <section class="section dashboard">
      <div class="row" >
        <div class="col-lg-4"></div>
        <div class="col-lg-6">

        
        <img src="assets/img/logo.jpg" class="img img-responsive" style="height: 200px;width: 200px;border-radius: 200px;">
      </div>
      </div>

      <br>

      <div class="row">


        <!-- Left side columns -->
        <div class="col-lg-12">
          <div class="row">

            <!-- Sales Card -->
            <div class="col-sm-6" >
              <div class="card info-card sales-card" style="border-top: 2px solid orange;border-radius: 10px;">

               

                <div class="card-body">
                  <h5 class="card-title">Total <span>| Category</span></h5>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-list-columns-reverse"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo $cat?></h6>

                    </div>
                  </div>
                </div>

              </div>
            </div>


            <div class="col-sm-6" >
              <div class="card info-card sales-card" style="border-top: 2px solid orange;border-radius: 10px;">

               

                <div class="card-body">
                  <h5 class="card-title">Total <span>| Vehicle</span></h5>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-car-front-fill"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo $vc?></h6>

                    </div>
                  </div>
                </div>

              </div>
            </div>

             <div class="col-sm-6" >
              <div class="card info-card sales-card" style="border-top: 2px solid orange;border-radius: 10px;">

               

                <div class="card-body">
                  <h5 class="card-title">Total <span>| Driver</span></h5>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-person-fill"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo $dri?></h6>

                    </div>
                  </div>
                </div>

              </div>
            </div>


            <div class="col-sm-6" >
              <div class="card info-card sales-card" style="border-top: 2px solid orange;border-radius: 10px;">

               

                <div class="card-body">
                  <h5 class="card-title">Total <span>| Booking</span></h5>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-menu-button-wide"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo $book?></h6>

                    </div>
                  </div>
                </div>

              </div>
            </div>           




          </div>
        </div><!-- End Left side columns -->

       

      </div>
    </section>

    <br>
    <br>
    <br>

  </main><!-- End #main -->
  <?php
    include('footer.php');
  ?>
  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="../branch/assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="../branch/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../branch/assets/vendor/chart.js/chart.umd.js"></script>
  <script src="../branch/assets/vendor/echarts/echarts.min.js"></script>
  <script src="../branch/assets/vendor/quill/quill.min.js"></script>
  <script src="../branch/assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="../branch/assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="../branch/assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="../branch/assets/js/main.js"></script>

</body>

</html>