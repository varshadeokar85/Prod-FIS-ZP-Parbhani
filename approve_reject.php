
<?php
session_start();
if (empty($_SESSION['role'])) {
// header("location:login.php");
//    exit();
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

if(isset($_POST['approve'])) {
    
include('include/sweatAlert.php');
include('smtp/PHPMailerAutoload.php');
$id = $_POST['approve'];
$password = rand(100000, 999999);
    
    $queryData = mysqli_query($conn,"SELECT membership_type FROM users WHERE id='$id' ");
    $fetchData = mysqli_fetch_assoc($queryData);
    
    $queryDur = mysqli_query($conn,"SELECT duration FROM plan_details WHERE id='{$fetchData['membership_type']}'");
    $fetchDur = mysqli_fetch_assoc($queryDur);
    
    $currentDate = new DateTime(); // Current date and time
    $endDate = clone $currentDate; // Clone to modify end date independently

    // Modify the end date based on the type
if ($fetchDur['duration'] == 'Annual' || $fetchDur['duration'] == 'Government') {
    $currentDate = new DateTime(); // Current date and time
    $endDate = clone $currentDate; // Clone to modify end date independently
    $endDate->add(new DateInterval('P1Y')); // Add 1 year
    // Format the dates for SQL
$currentDateFormatted = $currentDate->format('Y-m-d H:i:s');
$endDateFormatted = $endDate->format('Y-m-d H:i:s');
}



    

$query = mysqli_query($conn,"Update users set status='Approved' , password='$password',duration='{$fetchDur['duration']}',v_from='$currentDateFormatted',v_to='$endDateFormatted' where id='$id'") or die($conn->error); 

$send = mysqli_query($conn,"select email_id,name,mobile_no,password,role,unique_id from users where id='$id'") or die("ERROR 55");
    
$fetch = mysqli_fetch_assoc($send);
$email = $fetch['email_id'];
$name = $fetch['name'];
$mobile_no = $fetch['mobile_no'];
$password = $fetch['password'];    
$unique_id = $fetch['unique_id'];  
$role = $fetch['role']; 
    
$insert = mysqli_query($conn,"INSERT INTO `logins`(`username`, `password`, `role`, `unique_id`,`duration`,`v_from`,`v_to`) VALUES ('$mobile_no','$password','$role','$unique_id','{$fetchDur['duration']}','$currentDateFormatted','$endDateFormatted')") or die("ERROR 55");    

       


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
        echo $mail->ErrorInfo;
    }else{
    	echo 'Sent';
    }
} 
  
       $subj = "Membership Registration Approved";
       $msg1 = "Dear ".$name.",<br><br>
       
We are excited to inform you that your membership registration has been approved in Nanded Club!
.<br><br>

Here are your login credentials:<br><br>

 Username: $mobile_no<br>
 Password: $password<br><br>


We look forward to your active participation. If you have any questions or need assistance, feel free to reach out to us.<br><br>

Welcome aboard!.<br><br><br>

Best regards,<br>
Nanded";

       smtp_mailer($email,$subj,$msg1);
     echo '<script>sweetalert("Registration Approved Successfully","approve_reject.php");</script>';
    } else {
          echo '<script>erroralertsorry("Something went wrong!","approve_reject.php","");</script>';
    }
}

      
      

if(isset($_POST['reject'])) {
include('include/sweatAlert.php');
include('smtp/PHPMailerAutoload.php');    
$id = $_POST['reject'];
$reason = $_POST['reason'];    
//echo "Update users set status='Approved' where id='$id'";


$query = mysqli_query($conn,"Update users set status='Rejected',rejection_reason='$reason' where id='$id'") or die("ERROR 50");
    
$send = mysqli_query($conn,"select email_id from users where id='$id'") or die("ERROR 55");
    
$fetch = mysqli_fetch_assoc($send);
$email = $fetch['email_id'];
    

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
        echo $mail->ErrorInfo;
    }else{
    	echo 'Sent';
    }
}
  
       $subj = "Membership Registration Rejected";
       $msg1 = "Dear ".$name.",<br><br>
       
We are sorry to inform you that your membership registration has been rejected by Nanded Club.<br><br>

Reason for Rejection:<br>
$reason

If you have any questions or wish to reapply, please feel free to contact us.<br><br><br>


Best regards,<br>
Nanded Club";

       smtp_mailer($email,$subj,$msg1);

     echo '<script>sweetalert("Registration Rejected Successfully","approve_reject.php");</script>';
    } else {
          echo '<script>erroralertsorry("Something went wrong!","approve_reject.php","");</script>';
    }
}

      
if(isset($_POST['block'])) {
include('include/sweatAlert.php');
include('smtp/PHPMailerAutoload.php');    
$id = $_POST['block'];
$reason = $_POST['block_reason'];    
//echo "Update users set status='Approved' where id='$id'";


$query = mysqli_query($conn,"Update users set status='Blocked',rejection_reason='$reason' where id='$id'") or die("ERROR 50");
;    
    
$send = mysqli_query($conn,"select email_id,unique_id from users where id='$id'") or die("ERROR 55");
    
$fetch = mysqli_fetch_assoc($send);
$email = $fetch['email_id'];
$unique_id = $fetch['unique_id'];    
$update = mysqli_query($conn,"Update logins set status='Blocked' where unique_id='$unique_id'") or die("ERROR 50");   
    
    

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
        echo $mail->ErrorInfo;
    }else{
    	echo 'Sent';
    }
}
  
       $subj = "Your Membership Account Has Been Blocked";
       $msg1 = "Dear ".$name.",<br><br>
       
We are sorry to inform you that your membership Account has been Blocked by Nanded Club.<br><br>

Reason for Account Blocking:<br>

$reason<br><br>

If you have any questions , please feel free to contact us.<br><br><br>


Best regards,<br>
Nanded Club";

       smtp_mailer($email,$subj,$msg1);

     echo '<script>sweetalert("Account Blocked Successfully","approve_reject.php");</script>';
    } else {
          echo '<script>erroralertsorry("Something went wrong!","approve_reject.php","");</script>';
    }
}      

if(isset($_POST['unblock'])) {
include('include/sweatAlert.php');
include('smtp/PHPMailerAutoload.php');    
$id = $_POST['unblock'];
  
//echo "Update users set status='Approved' where id='$id'";


$query = mysqli_query($conn,"Update users set status='unblock' where id='$id'") or die("ERROR 50");
;    
    
$send = mysqli_query($conn,"select email_id,unique_id from users where id='$id'") or die("ERROR 55");
    
$fetch = mysqli_fetch_assoc($send);
$email = $fetch['email_id'];
$unique_id = $fetch['unique_id'];    
$update = mysqli_query($conn,"Update logins set status='' where unique_id='$unique_id'") or die("ERROR 50");   
    
    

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
        echo $mail->ErrorInfo;
    }else{
    	echo 'Sent';
    }
}
  
      $subj = "Your Membership Account Has Been Unblocked";
$msg1 = "Dear ".$name.",<br><br>
    
We are happy to inform you that your membership account has been successfully unblocked by Nanded Club.<br><br>

You can now access your account using your login credentials<br>

<br><br>

If you have any questions, please feel free to contact us.<br><br><br>

Best regards,<br>
Nanded Club";


       smtp_mailer($email,$subj,$msg1); 

     echo '<script>sweetalert("Account Unblocked Successfully","approve_reject.php");</script>';
    } else {
          echo '<script>erroralertsorry("Something went wrong!","approve_reject.php","");</script>';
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

<style></style>
 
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
              <h3 class="fw-bold mb-3"></h3>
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
                  <a href="#">Approve/Reject Registrations</a>
                </li>
              </ul>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <h4 class="card-title">Approve/Reject Registration requests</h4>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table
                        id="basic-datatables"
                        class="display table table-striped table-hover"
                      >
                        <thead>
                          <tr>
                             <th>Sr.no</th>
                            <th>Name</th>
<!--                            <th>Email</th>-->
                            <th>Mobile No</th>
                            <th>Membership Type</th>
                            <th>Amount</th>
                            <th>Status</th>
                              <th>Action</th>
                          </tr>
                        </thead>
<!--
                        <tfoot>
                          <tr>
                            <th>Sr.no</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile No</th>
                            <th>Membership Type</th>
                            <th>Amount</th>
                            <th>Status</th>
                              <th>Action</th>
                          </tr>
                        </tfoot>
-->
                        <tbody>
                         
                      <?php 
                  $i =1;
              $query = mysqli_query($conn,"select * from users  WHERE role='Member'") or die($conn->error);
               while($res = mysqli_fetch_assoc($query)) {
                   $queryMem = mysqli_query($conn,"SELECT type FROM plan_details WHERE id='{$res['membership_type']}'");
                   $fetchMem = mysqli_fetch_assoc($queryMem);
                         ?>
 <tr>
                <td class="text-center"><?php echo $i++; ?></td>
                  <td class="text-start"><?php echo $res['name'] ?></td>
<!--                  <td><?php echo $res['email_id'] ?></td>-->
                  <td class="text-end"><?php echo $res['mobile_no'] ?></td>
                   <td class="text-start"><?php echo $fetchMem['type'] ?></td>
                    <td class="text-end"><?php echo $res['amount'] ?></td>
                      <td class="text-start"><?php echo $res['status'] ?></td>

<td>
    <form action="approve_reject.php" method="post">
        <div class="d-inline-flex">
            <?php if ($res['status'] == "Approved") { ?>
                <button class="btn btn-primary blocktBtn" value="<?php echo $res['id']; ?>" title="Block" data-bs-toggle="modal" data-bs-target="#blockModal<?php echo $res['id']; ?>" type="button">
                    <i class="fas fa-ban"></i>
                </button>
            <?php } else if ($res['status'] == "Rejected") { ?>
                <button class="btn btn-success mx-2" type="submit" name="approve" title="Approve" value="<?php echo $res['id']; ?>">
                    <i class="fas fa-check"></i>
                </button>
            <?php } else if ($res['status'] == "Blocked") { ?>
                <button class="btn btn-secondary mx-2" type="submit" name="unblock" title="Unblock" value="<?php echo $res['id']; ?>">
                    <i class="fas fa-unlock"></i>
                </button>
            <?php } else if ($res['status'] == "unblock") { ?>
            
                <button class="btn btn-primary blocktBtn" value="<?php echo $res['id']; ?>" title="Block" data-bs-toggle="modal" data-bs-target="#blockModal<?php echo $res['id']; ?>" type="button">
                    <i class="fas fa-ban"></i>
                </button> 
            
            <?php } else { ?>
                <button class="btn btn-success mx-2" type="submit" name="approve" title="Approve" value="<?php echo $res['id']; ?>">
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
      <form method="POST" action="approve_reject.php">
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
          <button type="submit" class="btn btn-danger" name="reject" value="<?php echo $res['id']; ?>">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>
                            
                            
                           <!-- Dynamic Block Modals -->
<div class="modal fade" id="blockModal<?php echo $res['id']; ?>" tabindex="-1" aria-labelledby="blockModalLabel<?php echo $res['id']; ?>" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="approve_reject.php">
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

