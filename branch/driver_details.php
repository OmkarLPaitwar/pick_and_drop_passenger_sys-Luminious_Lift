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

          <div class="card table table-responsive">
            <div class="card-body" >
              <h5 class="card-title">Branch View</h5>
             

              <!-- Table with stripped rows -->
              <table class="table datatable table-bordered">
                <thead>
                  <tr class="table-secondary">
                            <th style="background-color: #000066;color: #fff;">SR</th>
                            <th style="background-color: #000066;color: #fff;">photo</th>
                            <th style="background-color: #000066;color: #fff;">Name</th>
                            <th style="background-color: #000066;color: #fff;">Mobile.</th>
                            <th style="background-color: #000066;color: #fff;">Email</th>
                            <th style="background-color: #000066;color: #fff;">Adhar </th>
                            <th style="background-color: #000066;color: #fff;">Eeducation</th>
                            <th style="background-color: #000066;color: #fff;">Gender</th>
                            <th style="background-color: #000066;color: #fff;">Experience</th>
                            <th style="background-color: #000066;color: #fff;">DOB</th>
                            <th style="background-color: #000066;color: #fff;">Update</th>
                            <th style="background-color: #000066;color: #fff;">Delete</th>

                        </tr>
                </thead>
                <tbody>
                  <?php
                  $sr=1;
                  $res=mysqli_query($con,"SELECT * FROM new_driver WHERE BID='".$_SESSION['branch']."'");
                  while($row=mysqli_fetch_row($res))
                  {

                  echo"
                   <tr>
                    <td>$sr</td>
                    
                    <td>
                    <img src='".$row[9]."' style='height:100px;width:100px'>
                    </td>
                    <td>$row[1]</td>
                    <td>$row[2]</td>
                    <td>$row[3]</td>
                    <td>$row[4]</td>
                    <td>$row[5]</td>
                    <td>$row[6]</td>
                    <td>$row[7]</td>
                    <td>$row[8]</td>
                    
                    <td>
                    <a href='update_driver.php?updateid=".$row[0]."'> <button type='button' class='btn btn-primary'><i class='ri-ball-pen-line'></i></button></a>
                 </td>
                    <td>
                       <a href='driver_delete.php?id=".$row[0]."'> <button type='button' class='btn btn-danger'><i class='ri-close-fill'></i></button></a>
                    </td>
                  </tr>";

                  $sr++;

                
                }
               
                  ?>
                  
                </tbody>
              </table>
              <!-- End Table with stripped rows -->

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
  if(isset($_GET['deleteid'])){
    $id=$_GET['deleteid'];

    $sql="delete from new_driver where id=$id";
    $result=mysqli_query($con,$sql);

    if($result){
        // echo "Deleted successfully";
        header('location:driver_detail.php');
    }else{
        die(mysqli_error($con));

    }
}
