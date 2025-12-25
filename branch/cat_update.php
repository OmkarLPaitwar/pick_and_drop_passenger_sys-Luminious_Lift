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
    $cdata=mysqli_fetch_row(mysqli_query($con,"SELECT * FROM newcat WHERE cid='".$_GET['id']."'"));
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
      <div class="row">
        <div class="col-lg-3"></div>
        <div class="col-lg-6">

          <div class="card">
            <div class="card-body" style="border-right: 4px solid orange;border-radius: 10px;">
              <h5 class="card-title"><b>Category Registration</b></h5>

             <!-- Floating Labels Form -->
             <form class="row g-3 justify-content-center" method="POST" action="cat_update.php">
                <div class="col-md-12">
                  <div class="form-floating">
                    <input type="text" class="form-control" id="floatingcatname" value="<?php echo $cdata[1]?>" name="catname" placeholder="Category Name">
                    <label for="floatingcatname">Category Name</label>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-floating">
                    <input type="hidden" class="form-control" value="<?php echo $cdata[0]?>" name="catid">
                  </div>
                </div>

                <div class="col-md-6 text-center">
                  <div class="form-floating text-center">
                    <input type="submit" class="btn btn-success" id="floatingphone" name="submit" placeholder="Mobile No.">
                    <input type="reset" class="btn btn-danger" value="cancel" name="cancel">
                  </div>
                </div>

              </form><!-- End floating Labels Form -->
            </div>
          </div>

        </div>
      </div>
    </section>
    </main>
    <br>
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

<?php
if(isset($_POST["submit"])){
  $name=$_POST['catname'];
  $cid=$_POST['catid'];

  $res=mysqli_query($con,"update newcat set catname='".$name."' where cid='".$cid."'");
  if($res){
    
    echo"<script>
      alert('Category Updated');
    window.location='cat_detail.php';

    </script>";
  }
  echo"<script>
      alert('Try Again');

    window.location='cat_detail.php';
  </script>";
}
?>