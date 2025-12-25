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

          <div class="card table table-responsive">
            <div class="card-body" >
              <h5 class="card-title"><b>Branch View</b></h5>
             

              <!-- Table with stripped rows -->
              <table class="table datatable">
                <thead>
                  <tr >
                    
                    <th style="background-color: #000066;color: #fff;" scope="col">SR No</th>
                    <th style="background-color: #000066;color: #fff;" scope="col">LOGO</th>
                    <th style="background-color: #000066;color: #fff;" scope="col">Branch Name</th>
                    <th style="background-color: #000066;color: #fff;" scope="col">Owner Name</th>
                    
                    <th style="background-color: #000066;color: #fff;text-align: center;" scope="col">More Details</th>
                    <th style="background-color: #000066;color: #fff;text-align: center;" scope="col">Update</th>
                    <th style="background-color: #000066;color: #fff;text-align: center;" scope="col">Delete</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $res=mysqli_query($con,"SELECT * FROM b_reg");
                  while($row=mysqli_fetch_row($res))
                  {

                  echo"
                  <tr>
                    <td>$row[0]</td>
                    <td>
                    <img src='".$row[13]."' style='height:100px;width:100px'>
                    </td>
                    <td>$row[2]</td>
                   
                    <td>$row[1]</td>

                    <td style='text-align:center'>

                       <a href='branch_more.php?id=".$row[0]."'> 

                        <button type='button' class='btn btn-warning'><i class=' ri-bar-chart-horizontal-fill'></i></button>
                        </a>
                    </td>

                    <td style='text-align:center'>
                    <a href='update_branch.php?id=".$row[0]."'>
                        <button type='button' class='btn btn-primary'><i class=' ri-ball-pen-line'></i></button>
                    </a>
                    </td>

                    <td style='text-align:center'>
                       <a href='delete_branch.php?id=".$row[0]."'> <button type='button' class='btn btn-danger'><i class='ri-close-fill'></i></button></a>
                    </td>
                  </tr>";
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
