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
  <script type="text/javascript">
    function get_status(val,bid)
    {
      window.location.href='cng_status.php?bid='+bid+'&sts='+val;
    }
  </script>
</head>
<body>
    <?php
      include("side.php");
    ?>
    <main class="container-fluid" id="">
    

     <section class="section">
      <div class="row">

        <div class="col-lg-12">

          <div class="card table table-responsive">
            <div class="card-body" >
              <h5 class="card-title">Pick View</h5>
              <!-- Table with stripped rows -->
              <table class="table datatable table-striped table-bordered table-hover">
                <thead>
                  <tr class="table-secondary">
                            <th style="background-color: #000066;color: #fff;">Sr</th>
                            <th style="background-color: #000066;color: #fff;">Pick Date</th>
                            <th style="background-color: #000066;color: #fff;">Customer</th>
                            <th style="background-color: #000066;color: #fff;">Mobile</th>
                            <th style="background-color: #000066;color: #fff;">Address</th>
                            <th style="background-color: #000066;color: #fff;">Pick From.</th>
                            <th style="background-color: #000066;color: #fff;">Pick Time.</th>
                            <th style="background-color: #000066;color: #fff;">Drop</th>
                            <th style="background-color: #000066;color: #fff;">No Of km</th>

                            <th style="background-color: #000066;color: #fff;">Charge</th>
                            <th style="background-color: #ff66a3;color: #000;font-weight: bold;text-align: center;">Extra Charge</th>
                            <th style="background-color: #8cd98c;color: #000;font-weight: bold;text-align: center;">Total</th>

                            <th style="background-color: #ffbb99;color: #000;font-weight: bold;text-align: center;">Status</th>
                        </tr>
                </thead>
                <tbody>
                  
                  <?php
                  $sr=1;
                  $res=mysqli_query($con,"SELECT * FROM booking WHERE driver='".$_SESSION['driver']."' && status!='Drop' ");
                  while($row=mysqli_fetch_row($res))
                  {
                  echo"<tr>
                   
                    <td>$sr</td>
                    <td>$row[10]</td>
                    <td>$row[4]</td>
                    <td>$row[6]</td>
                    <td>$row[8]</td>
                    <td>$row[12]</td>
                    <td>$row[11]</td>
                    <td>$row[14]</td>
                    <td>$row[15]</td>
                    <td>$row[17]</td>";

                    $gt=$row[17]+$row[19];

                    if($row[19]==0)
                    {
                      echo"<td style='background-color:#ff66a3;font-weight: bold;text-align:center'>
                       <a href='add_charge.php?id=".$row[0]."'> <i class='bx bxs-arrow-from-left' style='font-weight:bold;font-size:24px;color:#fff'></i></button></a>

                    </td>";
                    }
                    else
                    {
                      echo"<td style='background-color:#ff66a3;font-weight: bold;text-align:center;color:blue'>
                        $row[19]&#8377<br>
                        <b style='color:black'>$row[20]</b>

                    </td>";
                    }

                    

                     echo"<td style='background-color:#8cd98c;font-weight: bold;text-align:center'>
                       <b style='font-weight:bold;font-size:24px;color:#fff'></b>$gt</button>

                    </td>";


                    echo"<td style='background-color:#ffbb99'>
                      <select onchange='get_status(this.value,$row[0])'>
                        <option>Change Status</option>
                        <option>Pick</option>
                        <option>Drop</option>
                      </select>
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
