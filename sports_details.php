<!DOCTYPE html>
<html lang="en">
    <?php 
    session_start();
    include('include/conn.php');
include('include/sweatAlert.php');
    if(empty($_REQUEST['user']) || !isset($_REQUEST['user'])){
        echo '<script>erroralertsorry("Invalid User or Wrong Qr code","staffDashboard.php","");</script>';
        die();
    }
    ?>
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Sports Plan</title>
    <meta
      content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
      name="viewport"
    />
    <link
      rel="icon"
      href="assets/img/kaiadmin/favicon.ico"
      type="image/x-icon"
    />

    <!-- Fonts and icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
      WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons",
          ],
          urls: ["assets/css/fonts.min.css"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>

    <!-- CSS Files -->
       <?php include('include/links.php'); ?>
    <!-- CSS Files -->
   
  </head>
  <body>
    <div class="wrapper">
      <!-- Sidebar -->
     <?php include('include/sidebar.php'); ?>
        <!-- End Sidebar -->

      <div class="main-panel">
<!--     Header-->
           <?php include('include/header.php'); ?>
          <?php include('include/conn.php'); ?>
<!--    End Header-->
        <div class="container">
      <div class="page-inner">
            <div class="page-header">
              <h3 class="fw-bold mb-3">Forms</h3>
              <ul class="breadcrumbs mb-3">
                <li class="nav-home">
                  <a href="#">
                    <i class="icon-home"></i>
                  </a>
                </li>
                <li class="separator">
                  <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                  <a href="#">sports plans</a>
                </li>
              </ul>
            </div>
            <div class="row" >
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">All sports plans</div>
                      <ul class="nav nav-pills nav-secondary" id="pills-tab" role="tablist">
										<li class="nav-item">
											<a class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true" onclick="hideGuest()">Member</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" href="#pills-profile" role="tab" aria-controls="pills-profile" aria-selected="false"  onclick="hideMember()">Guest</a>
										</li>
										
									</ul>
                  </div>
                     <?php 
                    $user = $_REQUEST['user'];
                    $queryDetail = mysqli_query($conn,"SELECT v_from,v_to,sport_id,status,sports.sport FROM sports_pass JOIN sports ON sports_pass.sport_id=sports.id WHERE user_id='$user'");
                    
                    ?>
                  <div class="card-body">
                      <div class="row tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" >
                          <?php 
                          while($fetchDetail = mysqli_fetch_assoc($queryDetail)){
                              
                                                
// Example dates from database
$s_from = $fetchDetail['v_from']; // Start date
$s_to = $fetchDetail['v_to'];   // End date

 date_default_timezone_set('Asia/Kolkata');
// Get current date
$current_date = date('Y-m-d');

// Convert dates to timestamps
$start_timestamp = strtotime($s_from);
$end_timestamp = strtotime($s_to);
$current_timestamp = strtotime($current_date);

// Calculate total duration (in seconds)
$total_duration = $end_timestamp - $start_timestamp;

// Calculate elapsed duration (in seconds)
$elapsed_duration = $current_timestamp - $start_timestamp;

// Prevent negative values if current date is before start date
if ($elapsed_duration < 0) {
    $elapsed_duration = 0;
}

// Calculate percentage of completion
if ($total_duration > 0) {
    $completion_percentage = ($elapsed_duration / $total_duration) * 100;
    $completion_percentage = min($completion_percentage, 100); // Cap at 100%
} else {
    $completion_percentage = 0;
}

// Round down to the nearest integer
$completion_percentage = floor($completion_percentage);

//echo "Completion Percentage: " . $completion_percentage . "%";
                              
                              // Convert dates to timestamps
$end_timestamp = strtotime($s_to);
$current_timestamp = strtotime($current_date);

// Calculate days left
$seconds_left = $end_timestamp - $current_timestamp;
$days_left = ceil($seconds_left / (60 * 60 * 24)); // Convert seconds to days

// Prevent negative days (if the end date has passed)
if ($days_left < 0) {
    $days_left = 0;
}

//echo "Days Left: " . $days_left . " days";
?>
                          
                            
                          <div class="col-12 col-sm-6 col-md-6 col-xl-4">
                <div class="card">
                  <div class="card-body">
                      
                    <div class="d-flex justify-content-between">
                      <div>
                        <h5><b><?php echo $fetchDetail['sport']; ?></b></h5>
                        <p class="text-muted" style="margin: 0px;">Status : <?php if($fetchDetail['status']=="Approved" && $current_timestamp <= $end_timestamp){ ?><b style="color:green" ><?php echo $fetchDetail['status']; ?></b><?php }elseif($fetchDetail['status']=="Approved" && $current_timestamp > $end_timestamp){
                            echo "<b style='color:red'>Expired</b>";
                        }else{ ?><b  style="color:red"><?php echo $fetchDetail['status']; ?></b><?php } ?></p>
                          
                          <?php 
                          if($fetchDetail['status']=="Approved"){
                              $dateF=date_create($fetchDetail['v_from']);
                              $dateT=date_create($fetchDetail['v_to']);
                            $from = date_format($dateF,"d-m-Y");
                            $to = date_format($dateT,"d-m-Y");
                              ?>
                           <p class="text-muted" style="margin: 0px;">Validity : <?php if($current_timestamp <= $end_timestamp){ ?><b style="" ><?php echo "(".$from." To ".$to.")"; ?></b><?php }else{ ?><b  style="color:red"><?php echo "(".$from." To ".$to.")"; ?></b><?php } ?></p>
                          <?php
                          }
                          ?>
<!--                          days left-->
                        <p class="text-muted">Days Left : <?php if($days_left > '08'){ ?><b style="color:green" ><?php echo $days_left . " days"; ?></b><?php }else{ ?><b  style="color:red"><?php echo $days_left . " days"; ?></b><?php } ?></p>
                      </div>
<!--                      <h3 class="text-info fw-bold"></h3>-->
                    </div>
 

                    <div class="progress progress-sm">
                        
                      <div class="progress-bar bg-info w-<?php echo $completion_percentage; ?>" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                      <p class="text-muted mb-0"></p>
                      <p class="text-muted mb-0"><?php echo $completion_percentage; ?>%</p>
                    </div>
                  </div>
                </div>
              </div>
                          <?php
                          }
                          ?>
                      
                      </div> 
                      <div  class="row tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab" id="guest_div" style="display:none">
                      <?php 
                    //   echo "SELECT v_from,v_to,sport,status,guest_fee.department,guest_fee.id FROM add_guest JOIN guest_fee ON add_guest.sport=guest_fee.id WHERE user_id='$user'";
                    $queryDetail = mysqli_query($conn,"SELECT v_from,v_to,sport,status,guest_fee.department,guest_fee.id FROM add_guest JOIN guest_fee ON add_guest.sport=guest_fee.id WHERE user_id='$user'");

                          while($fetchDetail = mysqli_fetch_assoc($queryDetail)){
                              
                                                
// Example dates from database
$s_from = $fetchDetail['v_from']; // Start date
$s_to = $fetchDetail['v_to'];   // End date

 date_default_timezone_set('Asia/Kolkata');
// Get current date
$current_date = date('Y-m-d');

// Convert dates to timestamps
$start_timestamp = strtotime($s_from);
$end_timestamp = strtotime($s_to);
$current_timestamp = strtotime($current_date);

// Calculate total duration (in seconds)
$total_duration = $end_timestamp - $start_timestamp;

// Calculate elapsed duration (in seconds)
$elapsed_duration = $current_timestamp - $start_timestamp;

// Prevent negative values if current date is before start date
if ($elapsed_duration < 0) {
    $elapsed_duration = 0;
}

// Calculate percentage of completion
if ($total_duration > 0) {
    $completion_percentage = ($elapsed_duration / $total_duration) * 100;
    $completion_percentage = min($completion_percentage, 100); // Cap at 100%
} else {
    $completion_percentage = 0;
}

// Round down to the nearest integer
$completion_percentage = floor($completion_percentage);

//echo "Completion Percentage: " . $completion_percentage . "%";
                              
                              // Convert dates to timestamps
$end_timestamp = strtotime($s_to);
$current_timestamp = strtotime($current_date);

// Calculate days left
$seconds_left = $end_timestamp - $current_timestamp;
$days_left = ceil($seconds_left / (60 * 60 * 24)); // Convert seconds to days

// Prevent negative days (if the end date has passed)
if ($days_left < 0) {
    $days_left = 0;
}

//echo "Days Left: " . $days_left . " days";
?>
                          
                            
                          <div class="col-12 col-sm-6 col-md-6 col-xl-4">
                <div class="card">
                  <div class="card-body">
                      
                    <div class="d-flex justify-content-between">
                      <div>
                        <h5><b><?php echo $fetchDetail['department']; ?></b></h5>
                        <p class="text-muted" style="margin: 0px;">Status : <?php if($fetchDetail['status']=="Approved" && $current_timestamp <= $end_timestamp){ ?><b style="color:green" ><?php echo $fetchDetail['status']; ?></b><?php }elseif($fetchDetail['status']=="Approved" && $current_timestamp > $end_timestamp){
                            echo "<b style='color:red'>Expired</b>";
                        }else{ ?><b  style="color:red"><?php echo $fetchDetail['status']; ?></b><?php } ?></p>
                          
                          <?php 
                          if($fetchDetail['status']=="Approved"){
                              $dateF=date_create($fetchDetail['v_from']);
                              $dateT=date_create($fetchDetail['v_to']);
                            $from = date_format($dateF,"d-m-Y");
                            $to = date_format($dateT,"d-m-Y");
                              ?>
                           <p class="text-muted" style="margin: 0px;">Validity : <?php if($current_timestamp <= $end_timestamp){ ?><b style="" ><?php echo "(".$from." To ".$to.")"; ?></b><?php }else{ ?><b  style="color:red"><?php echo "(".$from." To ".$to.")"; ?></b><?php } ?></p>
                          <?php
                          }
                          ?>
<!--                          days left-->
                        <p class="text-muted">Days Left : <?php if($days_left > '08'){ ?><b style="color:green" ><?php echo $days_left . " days"; ?></b><?php }else{ ?><b  style="color:red"><?php echo $days_left . " days"; ?></b><?php } ?></p>
                      </div>
<!--                      <h3 class="text-info fw-bold"></h3>-->
                    </div>
 

                    <div class="progress progress-sm">
                        
                      <div class="progress-bar bg-info w-<?php echo $completion_percentage; ?>" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                      <p class="text-muted mb-0"></p>
                      <p class="text-muted mb-0"><?php echo $completion_percentage; ?>%</p>
                    </div>
                  </div>
                </div>
              </div>
                          <?php
                          }
                          ?>
                      </div>
                  </div>
                  </div>
               </div>
            </div>
          </div>
          </div>
<!--Footer-->
          <?php include('include/footer.php'); ?>
<!--End Footer-->
      </div>

      
    </div>
     <!--   Core JS Files   -->
       <?php include('include/scripts.php'); ?>
    <!--  End Core JS Files   -->
    <script>
        function hideGuest(){
            document.getElementById("pills-profile").style.display = 'none';
              document.getElementById("pills-home").style.display = 'flex';
        }
         function hideMember(){
            document.getElementById("pills-home").style.display = 'none';
            document.getElementById("pills-profile").style.display = 'flex';
        }
        
    </script>
      <style>
      /* Width classes from w-1 to w-100 */
.w-1 { width: 1% !important; }
.w-2 { width: 2% !important; }
.w-3 { width: 3% !important; }
.w-4 { width: 4% !important; }
.w-5 { width: 5% !important; }
.w-6 { width: 6% !important; }
.w-7 { width: 7% !important; }
.w-8 { width: 8% !important; }
.w-9 { width: 9% !important; }
.w-10 { width: 10% !important; }
.w-11 { width: 11% !important; }
.w-12 { width: 12% !important; }
.w-13 { width: 13% !important; }
.w-14 { width: 14% !important; }
.w-15 { width: 15% !important; }
.w-16 { width: 16% !important; }
.w-17 { width: 17% !important; }
.w-18 { width: 18% !important; }
.w-19 { width: 19% !important; }
.w-20 { width: 20% !important; }
.w-21 { width: 21% !important; }
.w-22 { width: 22% !important; }
.w-23 { width: 23% !important; }
.w-24 { width: 24% !important; }
.w-25 { width: 25% !important; }
.w-26 { width: 26% !important; }
.w-27 { width: 27% !important; }
.w-28 { width: 28% !important; }
.w-29 { width: 29% !important; }
.w-30 { width: 30% !important; }
.w-31 { width: 31% !important; }
.w-32 { width: 32% !important; }
.w-33 { width: 33% !important; }
.w-34 { width: 34% !important; }
.w-35 { width: 35% !important; }
.w-36 { width: 36% !important; }
.w-37 { width: 37% !important; }
.w-38 { width: 38% !important; }
.w-39 { width: 39% !important; }
.w-40 { width: 40% !important; }
.w-41 { width: 41% !important; }
.w-42 { width: 42% !important; }
.w-43 { width: 43% !important; }
.w-44 { width: 44% !important; }
.w-45 { width: 45% !important; }
.w-46 { width: 46% !important; }
.w-47 { width: 47% !important; }
.w-48 { width: 48% !important; }
.w-49 { width: 49% !important; }
.w-50 { width: 50% !important; }
.w-51 { width: 51% !important; }
.w-52 { width: 52% !important; }
.w-53 { width: 53% !important; }
.w-54 { width: 54% !important; }
.w-55 { width: 55% !important; }
.w-56 { width: 56% !important; }
.w-57 { width: 57% !important; }
.w-58 { width: 58% !important; }
.w-59 { width: 59% !important; }
.w-60 { width: 60% !important; }
.w-61 { width: 61% !important; }
.w-62 { width: 62% !important; }
.w-63 { width: 63% !important; }
.w-64 { width: 64% !important; }
.w-65 { width: 65% !important; }
.w-66 { width: 66% !important; }
.w-67 { width: 67% !important; }
.w-68 { width: 68% !important; }
.w-69 { width: 69% !important; }
.w-70 { width: 70% !important; }
.w-71 { width: 71% !important; }
.w-72 { width: 72% !important; }
.w-73 { width: 73% !important; }
.w-74 { width: 74% !important; }
.w-75 { width: 75% !important; }
.w-76 { width: 76% !important; }
.w-77 { width: 77% !important; }
.w-78 { width: 78% !important; }
.w-79 { width: 79% !important; }
.w-80 { width: 80% !important; }
.w-81 { width: 81% !important; }
.w-82 { width: 82% !important; }
.w-83 { width: 83% !important; }
.w-84 { width: 84% !important; }
.w-85 { width: 85% !important; }
.w-86 { width: 86% !important; }
.w-87 { width: 87% !important; }
.w-88 { width: 88% !important; }
.w-89 { width: 89% !important; }
.w-90 { width: 90% !important; }
.w-91 { width: 91% !important; }
.w-92 { width: 92% !important; }
.w-93 { width: 93% !important; }
.w-94 { width: 94% !important; }
.w-95 { width: 95% !important; }
.w-96 { width: 96% !important; }
.w-97 { width: 97% !important; }
.w-98 { width: 98% !important; }
.w-99 { width: 99% !important; }
.w-100 { width: 100% !important; }

      </style>
    
        
  </body>
</html>
