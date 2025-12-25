<!DOCTYPE html>
<?php
error_reporting(0);
$con=mysqli_connect("localhost","root","","luminouslift")or die("Database Error....!");
session_start();
    if(isset($_SESSION['driver']))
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
  $bdata=mysqli_fetch_row(mysqli_query($con,"SELECT * FROM b_reg WHERE id='".$_SESSION['branch']."'"));
?>
<html lang="en">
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
</head>
<body>
    <?php
      include("side.php");
    ?>
    <main class="container-fluid" id="">
    
      <br>
      
      <br>
      <br>
      <br>
      <br>
      <br>
      <br>
      <br>
      <br>
     <section class="section">
        <form action="add_charge.php" method="POST">

      <div class="row">
          <div class="col-lg-4">
          </div>
          <div class="col-lg-4" style="text-align: center;font-weight: bold;">
            <label>Enter Extra Amount</label>
          </div>
      </div>
      <br>
      <div class="row">
          <div class="col-lg-4"></div>
          <div class="col-lg-4">
            <input name="amt" type="number" style="background-color: #adadeb;" class="form-control">

            <input name="id" value="<?php echo $_GET['id']?>" type="hidden" style="background-color: #adadeb;" class="form-control">

          </div>
      </div>
      <br>
      <div class="row">
          <div class="col-lg-4"></div>
          <div class="col-lg-4">
            <textarea name="reason" rows="4" placeholder="Why pay extra charge?" style="background-color: #b3b3cc;" class="form-control"></textarea>
          </div>
      </div>

      <br>

      <div class="row">
          <div class="col-lg-4"></div>
          <div class="col-lg-4" style="text-align: center;">
            <button class="btn btn-success" type="submit" name="save">Save</button>
          </div>
      </div>
      
      </form>

    </section>


    </main>
    <?php
    // include("footer.php");
    ?>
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
<?php
if(isset($_POST["save"])){

  $amt=$_POST['amt'];
  $reason=$_POST['reason'];
  $reason=$_POST['reason'];
  $id=$_POST['id'];

  $res=mysqli_query($con,"UPDATE booking SET extra_charge='".$amt."',reason='".$reason."' WHERE id='".$id."' ");
  if($res){
    
    echo"<script>
      alert('Extra Charges Added');
    window.location='index.php';

    </script>";
  }
  echo"<script>
      alert('Try Again');

    window.location='index.php';
  </script>";
}
?>