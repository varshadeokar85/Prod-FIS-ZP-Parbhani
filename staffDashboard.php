<?php 
session_start();

include('include/conn.php');

$sql = "SELECT * FROM logins WHERE unique_id='{$_SESSION['unique_id']}' AND status!='Blocked'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
    // If logged in, you can proceed with the content
     if( $user['staff_type'] == ""  && $user['role'] == "Member") {
      echo "<script>window.location.href = 'memberDashboard.php';</script>";
         die();
    exit();
          } else if($user['staff_type'] == ""  && $user['role'] == "Admin"){
      
    echo "<script>window.location.href = 'adminDashboard.php';</script>";
         die();
          } else if($user['staff_type'] !== ""){ 
                
//      echo "<script>window.location.href = 'staffDashboard.php'</script>";
                 
        //   echo "<script>window.location.href = 'staffDashboard.php';</script>";   
          }
   include('include/sweatAlert.php');

 
          
   
//   $queryPunch = mysqli_query($conn,"SELECT unique_id,user,outtime,intime,date FROM attendance WHERE unique_id='{$_SESSION['unique_id']}'");
//   $fetchPunch = mysqli_fetch_assoc($queryPunch);

?>
<script>
    // alert("<?php // echo $user['role']; ?>");
</script>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Nanded Club</title>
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
<?php
include('include/conn.php');
include('include/sweetAlert.php');



?>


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

   
   <style>
      .list-wrapper ul li {
    font-size: .9375rem;
/*    padding: 0px;*/
    border: 1px solid #CED4DA;
    margin-bottom: 0.812rem;
    border-radius: 7px;
              list-style: none;
    align-items: center;
}
      </style>
       <!-- CSS Files -->
       <?php include('include/links.php'); ?>
     
      
        <?php include('include/conn.php'); ?>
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
        
<!--    End Header-->
<!--    End Header-->
        <div class="container">
          <div class="page-inner">
            <div
              class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4"
            >
              <div>
                <h3 class="fw-bold mb-3">Dashboard</h3>
<!--                <h6 class="op-7 mb-2">Free Bootstrap 5 Admin Dashboard</h6>-->
              </div>
<!--
              <div class="ms-md-auto py-2 py-md-0">
                <a href="#" class="btn btn-label-info btn-round me-2">Manage</a>
                <a href="#" class="btn btn-primary btn-round">Add Customer</a>
              </div>
-->
            </div>
            <div class="row row-card-no-pd">
              <div class="col-12 col-sm-6 col-md-6 col-xl-6">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex justify-content-between">
                      <div>
                        <h6><b>
											
											
												<?php 
												 $date = date('Y-m-d');
												//  echo "SELECT intime, outtime, manhours FROM attendance WHERE unique_id = '{$_SESSION['unique_id']}' AND date = '$date' ORDER BY dateTime DESC LIMIT 1;";
												    $query = mysqli_query($conn, "SELECT intime, outtime, manhours FROM attendance WHERE unique_id = '{$_SESSION['unique_id']}' AND date = '$date' ORDER BY dateTime DESC LIMIT 1;");
            $result = mysqli_fetch_assoc($query);
            $count = mysqli_num_rows($query);
											if($count > 0){
											?>
											<h6 class="card-title m-0" style="font-size: 13px;">Punch In at</h6>
											<p class="card-description" style="font-size: 10px;"><?php echo date('D') ?>, <?php echo date ('h:i:s A', strtotime($result['intime'])); ?> </p>
											<?php 
											}else{
											    ?>
											    <h6 class="card-title m-0" style="font-size: 13px;">Not Punch In Yet</h6>
											    <?php
											}
											?>
											<?php 
											if($result['outtime'] != "00:00:00" && $result['manhours'] != null){
											?>
											<h6 class="card-title m-0" style="font-size: 13px;">Punch Out at</h6>
											<p class="card-description" style="font-size: 10px;"><?php echo date('D') ?>, <?php echo date ('h:i:s A', strtotime($result['outtime'])); ?> </p>
											<?php 
											}else{
											    ?>
											    <h6 class="card-title m-0" style="font-size: 13px;">Not Punch Out Yet</h6>
											    <?php
											}
											?>
										</b></h6>
                        <!--<p class="text-muted">All Customs Value</p>-->
                      </div>
                      <h4 class="text-info fw-bold">
                          
                          <?php 
                         
                          $sql=mysqli_query($conn,"SELECT manhours,intime,  outtime FROM attendance WHERE date='$date' AND unique_id='{$_SESSION['unique_id']}' ORDER BY id DESC") or die ("quary failed 1");
            $res_c = mysqli_fetch_assoc($sql);


if($res_c['intime']==null || $res_c['manhours'] != null){
// 	punch in
?>
<Button id='pin' class="btn btn-primary btn-round " onclick="checkLocation('punch_in')">Punch In</Button>
<?php
}
elseif($res_c['manhours'] == null && $res_c['outtime'] == null) {
// 	punch out
?>
<Button id="pout" class="btn btn-primary btn-round button1" onclick="checkLocation('punch_out')">Punch Out</Button>
<?php
}
                          ?>
                        </h4>
                  <input type="hidden" id="dis" >
                          <!--<button class="btn btn-primary btn-round" type="submit">Punch In</button></h4>-->
                    </div>
                    <!--<div class="progress progress-sm">-->
                    <!--  <div-->
                    <!--    class="progress-bar bg-info w-75"-->
                    <!--    role="progressbar"-->
                    <!--    aria-valuenow="75"-->
                    <!--    aria-valuemin="0"-->
                    <!--    aria-valuemax="100"-->
                    <!--  ></div>-->
                    <!--</div>-->
                    <!--<div class="d-flex justify-content-between mt-2">-->
                    <!--  <p class="text-muted mb-0">Man Hours</p>-->
                    <!--  <p class="text-muted mb-0">75%</p>-->
                    <!--</div>-->
                  </div>
                </div>
              </div>
<!--
              <div class="col-12 col-sm-6 col-md-6 col-xl-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex justify-content-between">
                      <div>
                        <h6><b>Total Revenue</b></h6>
                        <p class="text-muted">All Customs Value</p>
                      </div>
                      <h4 class="text-success fw-bold">$120</h4>
                    </div>
                    <div class="progress progress-sm">
                      <div
                        class="progress-bar bg-success w-25"
                        role="progressbar"
                        aria-valuenow="25"
                        aria-valuemin="0"
                        aria-valuemax="100"
                      ></div>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                      <p class="text-muted mb-0">Change</p>
                      <p class="text-muted mb-0">25%</p>
                    </div>
                  </div>
                </div>
              </div>
-->
              <div class="col-12 col-sm-6 col-md-6 col-xl-6"> 
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex justify-content-between">
                      <div>
                        <h6><b>Shift Time</b></h6>
                          <?php
                           $today = date('Y-m-d');
                          $queryShift = mysqli_query($conn,"SELECT shift,date FROM shift_allocation WHERE date='$today' AND  employee='{$_SESSION['unique_id']}'");
                          $fetchShift = mysqli_fetch_assoc($queryShift);
                          $date=date_create($fetchShift['date']);
                        $dateF = date_format($date,"d-m-Y");
                          ?>
                        <p class="text-muted"><?php echo "<b  style='color :green !important;text-decoration: underline;'>".$fetchShift['shift']."</b> (".$dateF.")"; ?></p>
                      </div>
                      <h4 class="text-danger fw-bold"></h4>
                    </div>
                    
                  </div>
                </div>
              </div>
              
            </div>
              
            <div class="row">
                       <div class="col-md-5 grid-margin stretch-card">
							<div class="card">
								<div class="card-body">
									<h4 class="card-title heading text-center">To Do List</h4>
									<hr>
									<div class="list-wrapper pt-2">
										<ul class="d-flex flex-column-reverse todo-list todo-list-custom" id="todoList_a" style="padding : 0px">
<!--										li itmes-->
											
										</ul>
									</div>
<!--
									<div class="add-items d-flex mb-0 mt-2">
										<input type="text" class="form-control todo-list-input" placeholder="Add new task" id="task_names" required>
										<button onclick="add_task();" type="submit" class="add btn btn-icon text-primary todo-list-add-btn bg-transparent" fdprocessedid="xsoscm"><i class="icon-circle-plus"></i></button>
									</div>
-->
								</div>
							</div>	
						</div>
       
              <div class="col-md-7 row row-card-no-pd mt--2">
                  <div class="">
        <h3 style="text-align:center">Latest News</h3>
        <?php
                $newse_query = mysqli_query($conn, "SELECT * FROM `news_update` WHERE `unique_id` = '{$_SESSION['unique_id']}'");



// Query to fetch news within the date range
$newse_query = "SELECT * FROM `news_update` WHERE NOW() BETWEEN `start_date` AND `end_date` ORDER BY `start_date` DESC";
$result = mysqli_query($conn, $newse_query);

// Check if any rows were returned
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {?>
             <div class="col-12 col-sm-12 col-md-12 col-xl-12">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex justify-content-between">
                      <div>
                        <h5><b><?php echo $row['title'] ?></b></h5>
                        <p class="text-muted"><?php echo $row['description'] ?></p>
                      </div>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-2">
                      <p class="text-muted mb-0"><?php echo $row['end_date'] ?></p>
                    </div>
                  </div>
                </div>
              </div>
        
                                                
 <?php      
    }
} else {
    // No news found
    echo "<p>No news available at the moment.</p>";
}
?>

  
        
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
            function checkLocation(btn) {
      var Dis = Dialog.fetchLocation();
      document.getElementById("dis").value = Dis;
      var Distance = Math.round(Dis);
      var time = new Date().toLocaleTimeString();

      <?php $usname = $_SESSION['username']; ?>

      if (Distance <= 250 && Distance >= 0) {
        window.location = 'capture.php';
      } else {
        var coord = Dialog.getCurrentLocation();
        var [lat, long] = coord.split("-");
        var km = Math.round(Distance / 100) / 10;

        var message = `Device's current location is away from the office\nUsername - <?php echo $usname ?>,\n Device is ${Distance > 999 ? km + " KM" : Distance + " Meters"} away from office.\nTime - ${time}\nLatitude - ${lat} Longitude - ${long}`;
        erroralertsorry(message, "#");
      }
    }
    
    </script>
    <script>
       function fetch_task(){
//            alert("okokk");
//       alert()
        $.ajax({  
             type:"POST",  
             url:"to_do_list_db.php",  
             data:"fetch=fetch",  
             success: function(data){  
             document.getElementById("todoList_a").innerHTML=data; 
       }  
     });  
        }
        fetch_task();
          
           function change_task(id){
        if(id==""){
                Toast.fire({
                    icon: 'error',
                    text: 'Try by re-login'
                });
        }else{
        $.ajax({  
             type:"POST",  
             url:"to_do_list_db.php",  
             data:"change=&task_id="+id,  
             success: function(data){  
                        
       }  
     });  
        }
    }
      </script>
    
   </body>
</html>
