<?php
session_start(); // Start session
include('include/conn.php'); 
include('include/sweatAlert.php');
if (isset($_POST['submit'])) {
  // Collect form data
     $full_name =mysqli_real_escape_string($conn, $_POST['full_name']);
    $mobile_no =mysqli_real_escape_string($conn, $_POST['mobile_no']);
     $facility = mysqli_real_escape_string($conn, $_POST['facility']);
    $from_date = mysqli_real_escape_string($conn, $_POST['from_date']);
    $to_date = mysqli_real_escape_string($conn, $_POST['to_date']);
    $total_days = mysqli_real_escape_string($conn, $_POST['total_days']);
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);
    $total_amount = mysqli_real_escape_string($conn, $_POST['total_amount']);
    $purpose = mysqli_real_escape_string($conn, $_POST['purpose']);
    
    $dateTime = date('Y-m-d H:i:s'); // current date and time
    
    $status = "Pending";
     $user_id = $_SESSION['unique_id'];

    // Insert data into the database
    $sql = mysqli_query($conn,"INSERT INTO `facility_booking` (`user_id`, `full_name`,`mobile_no`, `facility`, `from_date`, `to_date`,`total_days`, `amount`, `total_amount`, `purpose`, `dateTime`,`status`) 
            VALUES ('$user_id', '$full_name','$mobile_no','$facility', '$from_date','$to_date', '$to_date','$amount','$total_amount','$purpose', '$dateTime','$status')") or die($conn->error);
    if($sql){
   echo '<script>sweetalert("facility Inserted Successfully","bookFacility.php");</script>';
    } else {
          echo '<script>erroralertsorry("Something went wrong!","bookFacility.php","");</script>';
    }
}

if (isset($_POST['Update'])) {
   
 $id = $_POST['Update'];
      $full_name =mysqli_real_escape_string($conn, $_POST['full_name']);
    $mobile_no =mysqli_real_escape_string($conn, $_POST['mobile_no']);
     $facility = mysqli_real_escape_string($conn, $_POST['facility']);
    $from_date = mysqli_real_escape_string($conn, $_POST['from_date']);
    $to_date = mysqli_real_escape_string($conn, $_POST['to_date']);
    $total_days = mysqli_real_escape_string($conn, $_POST['total_days']);
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);
    $total_amount = mysqli_real_escape_string($conn, $_POST['total_amount']);
    $purpose = mysqli_real_escape_string($conn, $_POST['purpose']);
    
    $dateTime = date('Y-m-d H:i:s'); // current date and time
    
    $status = "Pending";

 
    $update = mysqli_query($conn,"UPDATE `facility_booking` SET `user_id`='$id',`full_name`='$full_name',`mobile_no`='$mobile_no',`facility`='$facility',`from_date`='$from_date',`to_date`='$to_date',`total_days`='$total_days',`amount`='$amount',`total_amount`='$total_amount',`purpose`='$purpose',`updated_date`='$dateTime' WHERE user_id='$id'") or die($conn->error);
    
   if($update){
   echo '<script>sweetalert("facility Updated Successfully","bookFacility.php");</script>';
    } else {
          echo '<script>erroralertsorry("Something went wrong!","bookFacility.php","");</script>';
    }

}

if(isset($_REQUEST['delete'])) {
    
$id = $_REQUEST['delete'];

$query = mysqli_query($conn,"delete from facility_booking where id='$id'") or die($conn->error);
 if($query){
   echo '<script>sweetalert("facility Delted Successfully","bookFacility.php");</script>';
    } else {
          echo '<script>erroralertsorry("Something went wrong!","bookFacility.php","");</script>';
    }

}



?>

