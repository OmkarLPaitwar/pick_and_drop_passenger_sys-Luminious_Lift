<?php
  $bdata=mysqli_fetch_row(mysqli_query($con,"SELECT * FROM b_reg WHERE id='".$_SESSION['branch']."'"));

?>
<header id="header" class="header fixed-top d-flex align-items-center" style="background-color:#ddd">

  <div class="d-flex align-items-center justify-content-between">
    <a href="index.php" class="logo d-flex align-items-center">
      <img src="assets/img/logo.jpg" alt="">
      <span class="d-none d-lg-block">LuminousLift</span>
    </a>
    <i class="bi bi-list toggle-sidebar-btn"></i>
  </div><!-- End vehicleo -->

 
  <nav class="header-nav ms-auto">
    <ul class="d-flex align-items-center">

    
      <li class="nav-item dropdown pe-3">

        <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
          <img  style="height: 100px;width: 60px;"src="../admin/<?php echo $bdata[13]?>" alt="Profile" class="rounded-circle">
          <span class="d-none d-md-block dropdown-toggle ps-2"><?php echo $bdata[1]?></span>
        </a><!-- End Profile Iamge Icon -->

        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
          <li class="dropdown-header">
            <h6><a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
          <img src="../admin/<?php echo $bdata[13]?>" alt="Profile" style="height: 100px;width: 100px;" class="rounded-circle">
          <span class="d-none d-md-block  ps-2"><h6><?php echo $bdata[1]?></h6></span>
        </a></h6>
            <span>Pick and Drop Services</span>
          </li>
          <li>
            <hr class="dropdown-divider">
          </li>

          <li>
            <a class="dropdown-item d-flex align-items-center" href="../logout.php">
              <i class="bi bi-box-arrow-right"></i>
              <span>Sign Out</span>
            </a>
          </li>

        </ul><!-- End Profile Dropdown Items -->
      </li><!-- End Profile Nav -->

    </ul>
  </nav><!-- End Icons Navigation -->

</header>

<aside id="sidebar" class="sidebar">

  <ul class="sidebar-nav" id="sidebar-nav">

    <li class="nav-item">
      <a class="nav-link " href="index.php">
        <!-- <i class="bi bi-grid"></i> -->
        <span>Home</span>
      </a>
    </li><!-- End Dashboard Nav -->

    <li class="nav-item">
      <a class="nav-link collapsed" data-bs-target="#components-nav2" data-bs-toggle="collapse" href="#">
      <i class="bi bi-list-columns-reverse"></i><span>Category</span><i class="bi bi-chevron-down ms-auto"></i>
      </a>
      <ul id="components-nav2" class="nav-content collapse " data-bs-parent="#sidebar-nav">
        <li>
          <a href="new_cat.php">
          <i class="bi bi-list" style="font-size: 16px;"></i><span>New Category</span>
          </a>
        </li>
        <li>
          <a href="cat_detail.php">
          <i class="bi bi-view-list" style="font-size: 16px;"></i><span>Category Details</span>
          </a>
        </li>

      </ul>
    </li><!-- End Components Nav -->

    <li class="nav-item">
      <a class="nav-link collapsed" data-bs-target="#components-nav3" data-bs-toggle="collapse" href="#">
        <i class="bi bi-car-front-fill"></i><span>Vehicle </span><i class="bi bi-chevron-down ms-auto"></i>
      </a>
      <ul id="components-nav3" class="nav-content collapse " data-bs-parent="#sidebar-nav">
        <li>
          <a href="new_vehicle.php">
          <i class="bi bi-car-front-fill" style="font-size: 16px;"></i><span>New Vehicle </span>
          </a>
        </li>
        <li>
          <a href="vehicle_detail.php">
          <i class="bi bi-car-front-fill" style="font-size: 16px;"></i><span>Vehicle Details</span>
          </a>
        </ul>
      </li>



        <li class="nav-item">
          <a class="nav-link collapsed" data-bs-target="#components-nav4" data-bs-toggle="collapse" href="#">
            <i class="bi bi-person-fill"></i><span>Driver </span><i class="bi bi-chevron-down ms-auto"></i>
          </a>
          <ul id="components-nav4" class="nav-content collapse" data-bs-parent="#sidebar-nav">
            <li>
              <a href="new_drivers.php">
                <i class="bi bi-person-add" style="font-size: 16px;"></i><span>New Drivers</span>
              </a>
            </li>
            <li>
              <a href="driver_details.php">
                <i class="bi bi-person-lines-fill" style="font-size: 16px;"></i><span>Driver Details</span>
              </a>
            </li>
            
          </ul>
        </li><!-- End Components Nav -->

        <li class="nav-item">
          <a class="nav-link collapsed" data-bs-target="#components-nav5" data-bs-toggle="collapse" href="#">
            <i class="bi bi-menu-button-wide"></i><span>Booking</span><i class="bi bi-chevron-down ms-auto"></i>
          </a>
            <ul id="components-nav5" class="nav-content collapse " data-bs-parent="#sidebar-nav">
              <li>
                <a href="new_booking.php">
                <i class="bi bi-journal-plus" style="font-size: 16px;"></i><span>New Booking</span>
                </a>
              </li>
            <li>
              <a href="view_booking.php">
              <i class="bi bi-journal-text" style="font-size: 16px;"></i><span>Booking Detail</span>
              </a>
            </ul>
          </li>

</aside>