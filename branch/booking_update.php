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
    $aa=mysqli_fetch_row(mysqli_query($con,"SELECT * FROM booking WHERE id='".$_GET['updateid']."'"));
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


  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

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
  <script type="text/javascript">
    function get_vehicle(cid)
    {
       $.ajax(
                {
                  type:"POST",
                  url:"vc_ajax.php",
                  data:{cid: cid},
                  success:function(data)
                  {
                    // document.getElementById('Fees').value=data;
                     $("#vc").html(data);

                  }
                });
    }
    function get_rate(vid)
    {
      $.ajax(
                {
                  type:"POST",
                  url:"rate_ajax.php",
                  data:{vid: vid},
                  success:function(data)
                  {
                    // alert(data);
                    document.getElementById('rates').value=data;
                     // $("#rates").html(data);

                  }
                });
    }

    function get_total()
    {
     var rates=document.getElementById('rates').value;
     var ndays=document.getElementById('ndays').value;
     var t=rates*ndays;
     var total=document.getElementById('total').value=t;
     
     // alert(total);

    }
  </script>
  <style>
    #frmcont{
      border-right: 4px solid orange;
    }
  </style>
</head>
<body>
    <?php
      include("side.php");
    ?>
    <main class="main" id="main">
    <div class="card" id="frmcont">
            <div class="card-body">
              <h5 class="card-title">Booking Update</h5>

              <!-- Floating Labels Form -->
              <form class="row g-3" action='booking_update.php?updateid=<?php echo $aa[0]?>' method='POST'>

                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="text" name="name" value="<?php echo $aa[4] ?>" class="form-control" id="floatingName" placeholder="Your Name">

                    <input type="hidden" name="id" value="<?php echo $aa[0] ?>" class="form-control" id="floatingName" placeholder="Your Name">

                    <label for="floatingName">Customer Name</label>
                  </div>
                </div>


                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="email" name="mail" value="<?php echo $aa[5] ?>" class="form-control" id="floatingEmail" placeholder="Your Email">
                    <label for="floatingEmail">Email</label>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-floating">
                    <input type="number" class="form-control" value="<?php echo $aa[6] ?>" name='mobile' id="floatingphone" placeholder="Mobile No.">
                    <label for="floatingphone">Mobile No.</label>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-floating">
                    <input type="number" value="<?php echo $aa[7] ?>" class="form-control" id="floatingPassnum" placeholder="Number of Passengers" name="npass">
                    <label for="floatingPassnum">Number of Passengers</label>
                  </div>
                </div>
                <div class="col-4">
                  <div class="form-floating">
                    <textarea class="form-control" name='adds' placeholder="Address" id="floatingTextarea" style="height: 100px;"><?php echo $aa[8] ?> </textarea>
                    <label for="floatingTextarea">Address</label>
                  </div>
                </div>
                
                <div class="col-md-4">
                  <div class="form-floating">
                    <input type="date" name="bdate" class="form-control" value="<?php echo $aa[9] ?>" id="floatingZipCode" >
                    <label for="floatingPassnum">Booking Date</label>
                  </div>
                </div>
                
                <div class="col-md-4">
                  <div class="form-floating">
                    <input type="date" value="<?php echo $aa[10] ?>" name="pdate" class="form-control" id="floatingdate">
                    <label for="floatingdate">Pick Up Date</label>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-floating">
                    <input type="time" name="ptime" value="<?php echo $aa[11] ?>" class="form-control" id="floatingtime">
                    <label for="floatingtime">Pick Up Time</label>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-floating">
                    <input type="text" name="ppoint" value="<?php echo $aa[12] ?>" class="form-control" id="floatingpickpoint" placeholder="Drop Down Point">
                    <label for="floatingpickpoint">Pick Up Point</label>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-floating">
                    <input type="date" name="ddate" value="<?php echo $aa[13] ?>" class="form-control" id="floatingdroppoint" placeholder="Drop Down Point">
                    <label for="floatingdroppoint">Drop Date</label>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-floating">
                    <input type="text" name="dplace" value="<?php echo $aa[14] ?>" class="form-control" id="floatingdroppoint" placeholder="Drop Down Point">
                    <label for="floatingdroppoint">Drop Place</label>
                  </div>
                </div>

                 <div class="col-md-4">
                  <div class="form-floating">
                    <input type="text" readonly name="rate" value="<?php echo $aa[15] ?>" class="form-control" id="rates" placeholder="Drop Down Point">
                    <label for="floatingdroppoint">Rate per KM</label>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-floating">
                    <input type="number" value="<?php echo $aa[16] ?>" name="ndays" onkeyup="get_total()" class="form-control" id="ndays" placeholder="Drop Down Point">
                    <label for="floatingdroppoint">No of KM</label>
                  </div>
                </div>

                 

                <div class="col-md-4">
                  <div class="form-floating">
                    <input type="number" value="<?php echo $aa[17] ?>" readonly name="total" class="form-control" id="total" placeholder="Drop Down Point">
                    <label for="floatingdroppoint">Total</label>
                  </div>
                </div>


                <div class="text-center">
                  <button type="submit" name='submit' class="btn btn-primary">Submit</button>
                  <button type="reset" name='reset' class="btn btn-secondary">Reset</button>
                </div>
              </form><!-- End floating Labels Form -->

            </div>
          </div>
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
  if(isset($_POST["submit"]))
  {

    $id = $_POST['id'];
   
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
    $rate = $_POST['rate'];
    $total = $_POST['total'];


     if(mysqli_query($con,'UPDATE booking SET name="'.$name.'",mail="'.$mail.'",mobile="'.$mobile.'",npass="'.$npass.'",adds="'.$adds.'",bdate="'.$bdate.'",pdate="'.$pdate.'",ptime="'.$ptime.'",ppoint="'.$ppoint.'",ddate="'.$ddate.'",dplace="'.$dplace.'",ndays="'.$ndays.'",rate="'.$rate.'",total="'.$total.'" WHERE id='.$id.' '))
{ 
      echo "
      <script>  
      alert('Record Updated');
      window.location.href='view_booking.php';
      </script>
      ";
  }
  else
  {
      echo "
      <script>
      alert('Book Again');
      window.location.href='view_booking.php';
      </script>
      ";
  }
  }
?>