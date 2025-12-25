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
    

    <section class="section profile">
      <div class="row">
       

        <?php
          $res=mysqli_query($con,"SELECT * FROM b_reg WHERE id='".$_GET['id']."'");
          while($row=mysqli_fetch_row($res))
          {

            


        echo'<div class="col-xl-8">
          <div class="card">
            <div class="card-body pt-3">
              <!-- Bordered Tabs -->
             
              <div class="tab-content pt-2">

                <div class="tab-pane fade show active profile-overview" id="profile-overview">

                  <h5 class="card-title">Booking Details</h5>

                  <div class="row">
                    <div class="col-lg-4 col-md-4 label "><b style="color:#000; color:#000;">Owner Name</b></div>
                    <div class="col-lg-8 col-md-8"><b style="color:blue">'.$row[1].'</b></div>
                  </div>
                  <hr>

                   <div class="row">
                    <div class="col-lg-4 col-md-4 label "><b style="color:#000; color:#000;">Branch Name</b></div>
                    <div class="col-lg-8 col-md-8"><b style="color:blue">'.$row[2].'</b></div>
                  </div>

                  <hr>
                   <div class="row">
                    <div class="col-lg-4 col-md-4 label "><b style="color:#000; color:#000;">Owner Address</b></div>
                    <div class="col-lg-8 col-md-8"><b style="color:blue">'.$row[3].'</b></div>
                  </div>
                  <hr>
                
                   <div class="row">
                    <div class="col-lg-4 col-md-4 label "><b style="color:#000; color:#000;">Branch Address</b></div>
                    <div class="col-lg-8 col-md-8"><b style="color:blue">'.$row[4].'</b></div>
                  </div>
                  <hr>
                   <div class="row">
                    <div class="col-lg-4 col-md-4 label "><b style="color:#000; color:#000;">Owner Mobile </b></div>
                    <div class="col-lg-8 col-md-8"><b style="color:blue">'.$row[5].'</b></div>
                  </div>
                  <hr>
               
                
                   <div class="row">
                    <div class="col-lg-4 col-md-4 label "><b style="color:#000; color:#000;">Branch Mobile </b></div>
                    <div class="col-lg-8 col-md-8"><b style="color:blue">'.$row[6].'</b></div>
                  </div>
                  <hr>
                   <div class="row">
                    <div class="col-lg-4 col-md-4 label "><b style="color:#000; color:#000;">Owner email </b></div>
                    <div class="col-lg-8 col-md-8"><b style="color:blue">'.$row[7].'</b></div>
                  </div>
                  <hr>
                   <div class="row">
                    <div class="col-lg-4 col-md-4 label "><b style="color:#000; color:#000;">Branch Email</b></div>
                    <div class="col-lg-8 col-md-8"><b style="color:blue">'.$row[8].'</b></div>
                  </div>
                  <hr>
                   <div class="row">
                    <div class="col-lg-4 col-md-4 label "><b style="color:#000; color:#000;">Opening Date</b></div>
                    <div class="col-lg-8 col-md-8"><b style="color:blue">'.$row[9].'</b></div>
                  </div>
                  <hr>
                   <div class="row">
                    <div class="col-lg-4 col-md-4 label "><b style="color:#000; color:#000;">Owner Date Of Birth</b></div>
                    <div class="col-lg-8 col-md-8"><b style="color:blue">'.$row[10].'</b></div>
                  </div>
                  <hr>
                   <div class="row">
                    <div class="col-lg-4 col-md-4 label "><b style="color:#000; color:#000;">Username</b></div>
                    <div class="col-lg-8 col-md-8"><b style="color:blue">'.$row[11].'</b></div>
                  </div>
                  <hr>
                   <div class="row">
                    <div class="col-lg-4 col-md-4 label "><b style="color:#000; color:#000;">Password</b></div>
                    <div class="col-lg-8 col-md-8"><b style="color:blue">'.$row[12].'</b></div>
                  </div>
                  <hr>
      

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
