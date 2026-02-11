
<?php
session_start();
if (empty($_SESSION['role'])) {
 header("location:login.php");
    exit();
} 
?>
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

<?php
date_default_timezone_set('Asia/Kolkata');
if(isset($_POST['approve'])) {
    echo "hello";
include('include/sweatAlert.php');
include('smtp/PHPMailerAutoload.php');
 $id = explode("-", $_POST['approve']);
$ids = $id[0];
$type = $id[1];

// Initialize DateTime objects
$currentDate = new DateTime(); // Current date and time
$endDate = clone $currentDate; // Clone to modify end date independently

// Modify the end date based on the type
if ($type === 'Monthly') {
    $endDate->add(new DateInterval('P1M')); // Add 1 month
} elseif ($type === 'Yearly') {
    $endDate->add(new DateInterval('P1Y')); // Add 1 year
}

// Format the dates for SQL
$currentDateFormatted = $currentDate->format('Y-m-d H:i:s');
$endDateFormatted = $endDate->format('Y-m-d H:i:s');


  
$query = mysqli_query($conn,"Update sports_pass set v_from='$currentDateFormatted' , v_to='$endDateFormatted',status='Approved' where id='$ids'") or die($conn->error);

$send = mysqli_query($conn,"select email_id,name from users where unique_id='$unique'") or die("ERROR 55");
    
$fetch = mysqli_fetch_assoc($send);
$email = $fetch['email_id'];
$name = $fetch['name'];
  

       


 if ($query) {


function smtp_mailer($email,$subject, $msg){
//echo "hello";
//
//    die();
	$mail = new PHPMailer(); 
	//$mail->SMTPDebug=3;
	$mail->IsSMTP(); 
	$mail->SMTPAuth = true; 
	$mail->SMTPSecure = 'ssl'; 
	$mail->Host = "smtp.hostinger.com";
	$mail->Port = "465"; 
	$mail->IsHTML(true);
	$mail->CharSet = 'UTF-8';
	$mail->Username = "team@settribeitsolutions.com";
	$mail->Password = 'newPassword@1';
	$mail->SetFrom("team@settribeitsolutions.com");
	$mail->Subject = $subject;
	$mail->Body =$msg;
	$mail->AddAddress($email);
    $mail->SMTPOptions=array('ssl'=>array(
		'verify_peer'=>false,
		'verify_peer_name'=>false,
		'allow_self_signed'=>false
	));
	if(!$mail->Send()){
       // echo $mail->ErrorInfo;
    }else{
    //	echo 'Sent';
    }
}
  
       $subj = "Facility Approved";
       $msg1 = "Dear ".$name.",<br><br>
       
We are excited to inform you that your Facility Bokking  has been approved By Nanded Club!
.<br><br>


We look forward to your active participation. If you have any questions or need assistance, feel free to reach out to us.<br><br>

Welcome aboard!.<br><br><br>

Best regards,<br>
mani";

       smtp_mailer($email,$subj,$msg1);
     echo '<script>sweetalert("Sport plan Request Approved Successfully", "approve_reject_sports.php");</script>';
    } else {
          echo '<script>erroralertsorry("Something went wrong!","approve_reject_sports.php"");</script>';
    }
}

      
      

if(isset($_POST['reject'])) {
include('include/sweatAlert.php');
include('smtp/PHPMailerAutoload.php');    
$id = explode("-",$_POST['reject']);
    $ids = $id[0];
$unique = $id[1];
$reason = $_POST['reason'];    
    
//echo "Update users set status='Approved' where id='$id'";

$query = mysqli_query($conn,"Update sports_pass set status='Rejected',rejection_reason='$reason' where id='$ids'") or die("ERROR 50");
    
$send = mysqli_query($conn,"select email_id,name from users where unique_id='$unique'") or die("ERROR 55");
    
$fetch = mysqli_fetch_assoc($send);
$email = $fetch['email_id'];
 $name = $fetch['name'];   

 if ($query) {
function smtp_mailer($email,$subject, $msg){
//echo "hello";
//
//    die();
	$mail = new PHPMailer(); 
	//$mail->SMTPDebug=3;
	$mail->IsSMTP(); 
	$mail->SMTPAuth = true; 
	$mail->SMTPSecure = 'ssl'; 
	$mail->Host = "smtp.hostinger.com";
	$mail->Port = "465"; 
	$mail->IsHTML(true);
	$mail->CharSet = 'UTF-8';
	$mail->Username = "team@settribeitsolutions.com";
	$mail->Password = 'newPassword@1';
	$mail->SetFrom("team@settribeitsolutions.com");
	$mail->Subject = $subject;
	$mail->Body =$msg;
	$mail->AddAddress($email);
    $mail->SMTPOptions=array('ssl'=>array(
		'verify_peer'=>false,
		'verify_peer_name'=>false,
		'allow_self_signed'=>false
	));
	if(!$mail->Send()){
       // echo $mail->ErrorInfo;
    }else{
    	//echo 'Sent';
    }
}
  
       $subj = "Facility Bokking Rejected";
       $msg1 = "Dear ".$name.",<br><br>
       
We are sorry to inform you that your Facility Bokking has been rejected by Manish Club.<br><br>

Reason for Rejection:<br>
$reason

If you have any questions or wish to reapply, please feel free to contact us.<br><br><br>


Best regards,<br>
Manish Club";

       smtp_mailer($email,$subj,$msg1);

     echo '<script>sweetalert("Sport Plan Request Rejected Successfully", "approve_reject_sports.php");</script>';
    } else {
          echo '<script>erroralertsorry("Something went wrong!","approve_reject_sports.php","");</script>';
    }
}
       
?>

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

<style>
 table {
    table-layout: auto; /* Allows automatic column width adjustment */
    width: 100%; /* Ensures table spans the container width */
  }
  table th, table td {
    white-space: nowrap; /* Prevents text from wrapping */
    overflow: hidden; /* Hides overflow text */
   
  }
  td {
    max-width: 250px; /* Adjust as needed for specific columns */
  }
      </style>
 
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
        <div class="container">
         <div class="page-inner">
            <div class="page-header">
           <ul class="breadcrumbs" style="margin-left :0px;padding-left :8px">
                <li class="nav-home">
                  <a href="adminDashboard.php">
                    <i class="icon-home"></i>
                  </a>
                </li>
              
                <li class="separator">
                  <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                  <a href="#">Approve/Reject Sport Plans</a>
                </li>
              </ul>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <h4 class="card-title">Approve/Reject Sport Plans</h4>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                  <table id="basic-datatables" class="display table table-striped table-hover">
  <thead>
    <tr>
         <th>Sr.no</th>
      <th>Name</th>
      <th>Sports Name</th>
      <th>Amount</th>
      <th>Validity</th>
      <th>Status</th>
<!--      <th>Payement Status</th>-->
   
      <th>Action</th>
    </tr>
  </thead>
<!--
  <tfoot>
    <tr>
      <th>Sr.no</th>
      <th>Name</th>
      <th>Sports Name</th>
      <th>Amount</th>
      <th>Validity</th>
      <th>Status</th>
      <th>Payement Status</th>
   
      <th>Action</th>
    </tr>
  </tfoot>
-->
  <tbody>
    <?php 
    $i = 1;
    $query = mysqli_query($conn, "SELECT sports_pass.id ,sports.total_fees,sports.sport,sports.validity,sports_pass.status,sports_pass.payment_status,sports_pass.user_id FROM sports_pass join sports on sports_pass.sport_id=sports.id") or die($conn->error);
    while ($res = mysqli_fetch_assoc($query)) {
    ?>
    <tr>
      <td class="text-center"><?php echo $i++; ?></td>
      <td class="text-start" style="width: 150px;"><?php  
        $fetch_name = mysqli_query($conn, "SELECT name FROM users where unique_id='{$res['user_id']}'") or die($conn->error);
   $row = mysqli_fetch_assoc($fetch_name); 
          echo $row['name'];
          ?></td>
      <td class="text-start" style="white-space: normal;"><?php echo $res['sport']; ?></td>
      <td class="text-end"><?php echo $res['total_fees']; ?></td>
     
      <td class="text-start"><?php echo $res['validity'] ?></td>
      <td class="text-start"><?php echo $res['status'] ?></td>
<!--      <td><?php echo $res['payment_status']; ?></td>-->
      
<td class="text-start">
    <form action="approve_reject_sports.php" method="post">
        <div class="d-inline-flex">
            <?php if ($res['status'] == "Approved") { ?>
                <button class="btn btn-danger rejectBtn" value="<?php echo $res['id']; ?>" title="Reject" data-bs-toggle="modal" data-bs-target="#rejectModal<?php echo $res['id']; ?>" type="button">
                    <i class="fas fa-times"></i>
                </button>
            <?php } else if ($res['status'] == "Rejected") { ?>
              <button class="btn btn-success mx-2" type="submit" name="approve" title="Approve" value="<?php echo $res['id']."-".$res['user_id']; ?>">
                    <i class="fas fa-check"></i>
                </button>
            <?php } else { ?>
                <button class="btn btn-success mx-2" type="submit" name="approve" title="Approve" value="<?php echo $res['id']."-".$res['validity']; ?>">
                    <i class="fas fa-check"></i>
                </button>
                <button class="btn btn-danger rejectBtn" value="<?php echo $res['id']; ?>" title="Reject" data-bs-toggle="modal" data-bs-target="#rejectModal<?php echo $res['id']; ?>" type="button">
                    <i class="fas fa-times"></i>
                </button>
            <?php } ?>
        </div>
    </form>
</td>

                       </tr>
                            
                            <!-- Dynamic Modals -->
<div class="modal fade" id="rejectModal<?php echo $res['id']; ?>" tabindex="-1" aria-labelledby="rejectModalLabel<?php echo $res['id']; ?>" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="approve_reject_sports.php">
        <div class="modal-header">
          <h5 class="modal-title" id="rejectModalLabel<?php echo $res['id']; ?>">Reason for Rejection</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="reject_id" value="<?php echo $res['id']; ?>">
          <div class="mb-3">
            <label for="reason<?php echo $res['id']; ?>" class="form-label">Reason</label>
            <textarea class="form-control" id="reason<?php echo $res['id']; ?>" name="reason" rows="3" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-danger" name="reject" value="<?php echo $res['id']."-".$res['user_id']; ?>">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>
                            
                            
                           <!-- Dynamic Block Modals -->
<div class="modal fade" id="blockModal<?php echo $res['id']; ?>" tabindex="-1" aria-labelledby="blockModalLabel<?php echo $res['id']; ?>" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="approve_reject_facility.php">
        <div class="modal-header">
          <h5 class="modal-title" id="rejectModalLabel<?php echo $res['id']; ?>">Reason for Block</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="reject_id" value="<?php echo $res['id']; ?>">
          <div class="mb-3">
            <label for="reason<?php echo $res['id']; ?>" class="form-label">Reason</label>
            <textarea class="form-control" id="reason<?php echo $res['id']; ?>" name="block_reason" rows="3" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-danger" name="block" value="<?php echo $res['id']; ?>">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>                            

                <?php } ?>
                     
                        </tbody>
                      </table>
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

    <script>
      $(document).ready(function () {
        $("#basic-datatables").DataTable({});

    

    
      });
    </script>
  </body>
</html>

