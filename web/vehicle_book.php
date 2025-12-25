<!DOCTYPE html>
<?php
$con = mysqli_connect("localhost", "root", "", "luminouslift") or die("Database Error....!");
session_start();
if (isset ($_SESSION['user'])) {
  
} else {
  echo '
     <script>
       window.location.href="../index.php";
        </script>';
}
$vid = $_GET['id'];
?>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Luminous Lift</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="assets/img/favicon.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,600,600i,700,700i"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="assets/css/style.css" rel="stylesheet">

    <!-- =======================================================
  * Template Name: Ninestars
  * Updated: Jan 09 2024 with Bootstrap v5.3.2
  * Template URL: https://bootstrapmade.com/ninestars-free-bootstrap-3-theme-for-creative/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

    <!-- ======= Header ======= -->
    <header id="header" class="fixed-top d-flex align-items-center">
        <div class="container d-flex align-items-center justify-content-between">

            <div class="logo">
                <h1 class="text-light"><a href="index.html"><span>Luminous Lift</span></a></h1>
                <!-- Uncomment below if you prefer to use an image logo -->
                <!-- <a href="index.html"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->
            </div>

            <!-- <nav id="navbar" class="navbar">
        <ul>
          <li><a class="nav-link scrollto active" href="#hero">Home</a></li>
          <li><a class="nav-link scrollto" href="#about">About Us</a></li>
          <li><a class="nav-link scrollto" href="#services">Services</a></li>
          <li><a class="nav-link scrollto" href="#portfolio">Portfolio</a></li>
          <li><a class="nav-link scrollto" href="#team">Team</a></li>
          <li class="dropdown"><a href="#"><span>Drop Down</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a href="#">Drop Down 1</a></li>
              <li class="dropdown"><a href="#"><span>Deep Drop Down</span> <i class="bi bi-chevron-right"></i></a>
                <ul>
                  <li><a href="#">Deep Drop Down 1</a></li>
                  <li><a href="#">Deep Drop Down 2</a></li>
                  <li><a href="#">Deep Drop Down 3</a></li>
                  <li><a href="#">Deep Drop Down 4</a></li>
                  <li><a href="#">Deep Drop Down 5</a></li>
                </ul>
              </li>
              <li><a href="#">Drop Down 2</a></li>
              <li><a href="#">Drop Down 3</a></li>
              <li><a href="#">Drop Down 4</a></li>
            </ul>
          </li>
          <li><a class="nav-link scrollto" href="#contact">Contact</a></li>
          <li><a class="getstarted scrollto" href="../logout.php">Log Out</a></li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav> -->
            <!-- .navbar -->

        </div>
    </header><!-- End Header -->

    <div class="container cont mb-5">
    <div class="card" id="frmcont">
      <div class="card-body">
        <h5 class="card-title">Booking Form</h5>

        <!-- Floating Labels Form -->
        <form class="row g-3" action='vehicle_book.php' method='post'>

        <?php echo '<input type="hidden" name="vid" value="'.$vid.'">';?>

          <!-- <div class="col-md-4">
            <div class="form-floating">
              <select class="form-control" name='cat2' onchange="get_vehicle(this.value)">
                <option>Select Category</option>
            
              </select>
              <label for="floatingName">Vehicle Category</label>
            </div>
          </div>

          <div class="col-md-4">
            <div class="form-floating">
              <select class="form-control" name="vehicle" onchange="get_rate(this.value)" id="vc">
                <option>Select Vehicle</option>

              </select>
              <label for="floatingName">Booking Vehicle</label>

            </div>
          </div>

          <div class="col-md-4">
            <div class="form-floating">
              <select class="form-control" name='driver'>
                <option>Select Driver</option>
                
              </select>
              <label for="floatingName">Assign Driver</label>
            </div>
          </div> -->


          <div class="col-md-6">
            <div class="form-floating">
              <input type="text" name="name" class="form-control" id="floatingName" placeholder="Your Name">
              <label for="floatingName">Customer Name</label>
            </div>
          </div>



          <div class="col-md-6">
            <div class="form-floating">
              <input type="email" name="mail" class="form-control" id="floatingEmail" placeholder="Your Email">
              <label for="floatingEmail">Email</label>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-floating">
              <input type="number" class="form-control" name='mobile' id="floatingphone" placeholder="Mobile No.">
              <label for="floatingphone">Mobile No.</label>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-floating">
              <input type="number" class="form-control" id="floatingPassnum" placeholder="Number of Passengers"
                name="npass">
              <label for="floatingPassnum">Number of Passengers</label>
            </div>
          </div>
          <div class="col-4">
            <div class="form-floating">
              <textarea class="form-control" name='adds' placeholder="Address" id="floatingTextarea"
                style="height: 100px;"></textarea>
              <label for="floatingTextarea">Address</label>
            </div>
          </div>

          <div class="col-md-4">
            <div class="form-floating">
              <input type="date" name="bdate" class="form-control" id="floatingZipCode">
              <label for="floatingPassnum">Booking Date</label>
            </div>
          </div>



          <div class="col-md-4">
            <div class="form-floating">
              <input type="date" name="pdate" class="form-control" id="floatingdate">
              <label for="floatingdate">Pick Up Date</label>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-floating">
              <input type="time" name="ptime" class="form-control" id="floatingtime">
              <label for="floatingtime">Pick Up Time</label>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-floating">
              <input type="text" name="ppoint" class="form-control" id="floatingpickpoint"
                placeholder="Drop Down Point">
              <label for="floatingpickpoint">Pick Up Point</label>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-floating">
              <input type="date" name="ddate" class="form-control" id="floatingdroppoint" placeholder="Drop Down Point">
              <label for="floatingdroppoint">Drop Date</label>
            </div>
          </div>

          <div class="col-md-4">
            <div class="form-floating">
              <input type="text" name="dplace" class="form-control" id="floatingdroppoint"
                placeholder="Drop Down Point">
              <label for="floatingdroppoint">Drop Place</label>
            </div>
          </div>

          <!-- <div class="col-md-4">
            <div class="form-floating">
              <input type="text" readonly name="rate" class="form-control" id="rates" placeholder="Drop Down Point">
              <label for="floatingdroppoint">Rate per KM</label>
            </div>
          </div>

          <div class="col-md-4">
            <div class="form-floating">
              <input type="number" name="ndays" onkeyup="get_total()" class="form-control" id="ndays"
                placeholder="Drop Down Point">
              <label for="floatingdroppoint">No of KM</label>
            </div>
          </div>



          <div class="col-md-4">
            <div class="form-floating">
              <input type="number" readonly name="total" class="form-control" id="total" placeholder="Drop Down Point">
              <label for="floatingdroppoint">Total</label>
            </div>
          </div> -->


          <div class="text-center">
            <button type="submit" name='submit' class="btn btn-primary">Book</button>
            <button type="reset" name='reset' class="btn btn-secondary">Reset</button>
          </div>
        </form><!-- End floating Labels Form -->

      </div>
    </div>
    </div>

    <!-- ======= Footer ======= -->
    <footer id="footer">

       

        <div class="footer-top">
            <div class="container">
                <div class="row">

                    <div class="col-lg-3 col-md-6 footer-contact">
                        <h3>Lumineous_Lift</h3>
                        <p>
                             5 no chouk <br>
              Kalamb Road<br>
              Maharastra <br><br>
                            <strong>Phone:</strong> +1 5589 55488 55<br>
                            <strong>Email:</strong> Luminiouslift@gmail.com<br>
                        </p>
                    </div>

                    <div class="col-lg-3 col-md-6 footer-links">
                        <h4>Useful Links</h4>
                        <ul>
                            <li><i class="bx bx-chevron-right"></i> <a href="#">Home</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="#">About us</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="#">Services</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="#">Terms of service</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="#">Privacy policy</a></li>
                        </ul>
                    </div>

                    <div class="col-lg-3 col-md-6 footer-links">
                        <h4>Our Services</h4>
                        <ul>
                            <li><i class="bx bx-chevron-right"></i> <a href="#">pick an drop</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="#">vehicle renting</a></li>
                        </ul>
                    </div>

                    <div class="col-lg-3 col-md-6 footer-links">
                        <h4>Our Social Networks</h4>
                        <p>Follow us on our social networks to get the latest updates and announcements.</p>
                        <div class="social-links mt-3">
                            <a href="#" class="twitter"><i class="bx bxl-twitter"></i></a>
                            <a href="#" class="facebook"><i class="bx bxl-facebook"></i></a>
                            <a href="#" class="instagram"><i class="bx bxl-instagram"></i></a>
                            <a href="#" class="google-plus"><i class="bx bxl-skype"></i></a>
                            <a href="#" class="linkedin"><i class="bx bxl-linkedin"></i></a>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="container py-4">
            <div class="copyright">
                &copy; Copyright <strong><span>Lumineous_Lift</span></strong>. All Rights Reserved
            </div>
            <div class="credits">
                <!-- All the links in the footer should remain intact. -->
                <!-- You can delete the links only if you purchased the pro version. -->
                <!-- Licensing information: https://bootstrapmade.com/license/ -->
                <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/ninestars-free-bootstrap-3-theme-for-creative/ -->
                Designed by <a href="https://bootstrapmade.com/">Omkar Paitwar</a>
            </div>
        </div>
    </footer><!-- End Footer -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="assets/vendor/aos/aos.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="assets/vendor/php-email-form/validate.js"></script>

    <!-- Template Main JS File -->
    <script src="assets/js/main.js"></script>

</body>

</html>

<style>
    .myimg {
        height: 300px;
        width: 500px;
    }
    .cont {
        margin-top: 150px;
        
    }
    body{
        background: #ddd;
    }
    form, .card-body{
        background: #eee;
    }
    #frmcont{
      border-right: 4px solid orange;
    }
</style>

<?php
if (isset ($_POST["submit"])) {

    $vdata = mysqli_query($con, 'select * from new_vehicle where vid = "'.$_POST['vid'].'"');
                    while ($rec = mysqli_fetch_assoc($vdata)) {

  $cat2 = $rec['CAT_ID'];
  $vehicle = $rec['vid'];}
  $driver = null;
  $name = $_POST['name'];
  $mail = $_POST['mail'];
  $mobile = $_POST['mobile'];
  $npass = $_POST['npass'];
  $adds = $_POST['adds'];
  $bdate = $_POST['bdate'];
  $pdate = $_POST['pdate'];
  $ppoint = $_POST['ppoint'];
  $ptime = $_POST['ptime'];
  $ddate = $_POST['ddate'];
  $dplace = $_POST['dplace'];
  $ndays = $_POST['ndays'];
  $rate = null;
  $total = null;


  if (mysqli_query($con, 'insert into booking values("","' . $cat2 . '","' . $vehicle . '","' . $driver . '","' . $name . '","' . $mail . '", "' . $mobile . '", "' . $npass . '", "' . $adds . '", "' . $bdate . '", "' . $pdate . '", "' . $ptime . '",  "' . $ppoint . '", "' . $ddate . '", "' . $dplace . '", "' . $ndays . '", "' . $rate . '", "' . $total . '","ok","","","' . $rec['BID'] . '")')) {
    echo "
      <script>  
      alert('Booking Successfull');
      window.location.href='book_charge.php';
      </script>
      ";
  } else {
    echo "
      <script>
      alert('Book Again');
    //   window.location.href='vehicle_book.php';
      </script>
      ";
  }
}
?>