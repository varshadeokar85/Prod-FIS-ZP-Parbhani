<?php 
include('include/conn.php');
include('include/sweatAlert.php');

if(isset($_POST['submit'])) {
$name =  $_POST['name'];
$type = "Member";
$email_id = $_POST['email_id'];
$address = $_POST['address'];
$mobile_no = $_POST['mobile_no'];
$membership_type = $_POST['membership_type'];

$prefix = 'user_'; // Define the prefix
$hashedMobile = hash('sha256', $prefix . $_POST['mobile_no']); // Hash the mobile number with the prefix
$uniqueId = $prefix . substr(uniqid($hashedMobile, true), 0, 10); // Concatenate the prefix with the unique ID



$amount = $_POST['amount'];
$dob = $_POST['dob'];
$status = "Pending";
$date_time = date('Y-m-d H:i:S');
date_default_timezone_set('Asia/Kolkata'); // Set the timezone to Asia/Kolkata
    
$check = mysqli_query($conn,"select * from users where mobile_no='$mobile_no'") or die("check");
    $countMo = mysqli_num_rows($check);
if($countMo<= 0) {

$query = mysqli_query($conn,"INSERT INTO `users`( `name`, `email_id`, `address`, `unique_id`, `mobile_no`, `membership_type`, `amount`, `dob`,`role`, `status`,  `created_datetime`) VALUES ('$name','$email_id','$address','$uniqueId','$mobile_no','$membership_type','$amount','$dob','$type','$status','$date_time')") or die($conn->error);
  if($query){
echo "<script>sweetalert('Registered successfully','registration1.php','We will send you email when your registration gets approved')</script>";
      
  } else {
       echo "<script>erroralertsorry('Sorry , Something went wrong','registration1.php')</script>";

}  
} else {
    echo "<script>erroralertsorry('Sorry, Mobile Number Already Registered!','registration1.php')</script>";


}
    
    
}



?>