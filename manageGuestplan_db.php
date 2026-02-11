<?php
session_start();
if(isset($_POST['submit'])) {
   include('include/conn.php');
   include('include/sweatAlert.php');
   date_default_timezone_set("Asia/Kolkata");
    // Retrieving form data
    $sport_plan = $_POST['sport_plan'];
    $fee_oneday = $_POST['fee_oneday']; 
    $fee_onemonth = $_POST['fee_onemonth']; 
    $date_time = date('Y-m-d H:i:s'); 
  


    
        $sql = "INSERT INTO `guest_plans`( `sport_plan`, `fee_oneday`, `fee_onemonth`,`date_time`) 
                VALUES ('$sport_plan','$fee_oneday', '$fee_onemonth','$date_time')";
 
        if(!mysqli_query($conn, $sql)) {
            echo "<script>erroralertsorry('Sorry , Something went wrong','manageGuestplan.php')</script>";
        }else{
            echo "<script>sweetalert('Plan Added Succesfully ','manageGuestplan.php')</script>";
        }
   
 mysqli_close($conn);
}
if(isset($_POST['Update'])) {
   include('include/conn.php');
   include('include/sweatAlert.php');
    
    $id = $_POST['Update'];
// Retrieving form data
     $sport_plan = $_POST['sport_plan'];
    $fee_oneday = $_POST['fee_oneday']; 
    $fee_onemonth = $_POST['fee_onemonth']; 
    
    
    
// SQL UPDATE query
$sql = "UPDATE `guest_plans` 
        SET `sport_plan` = '$sport_plan', 
            `fee_oneday` = '$fee_oneday', 
            `fee_onemonth` = '$fee_onemonth'

        WHERE `id` = '$id'";  // Updating the record with the specific id

// echo $sql;
if(!mysqli_query($conn, $sql)) {
    echo "<script>erroralertsorry('Sorry, something went wrong','manageGuestplan.php')</script>";
} else {
    echo "<script>sweetalert('Plan Updated Successfully','manageGuestplan.php')</script>";
}

mysqli_close($conn);

}


if(isset($_REQUEST['delete'])) {
   include('include/conn.php');
   include('include/sweatAlert.php');
    $id = $_REQUEST['id'];


// SQL UPDATE query
$sql = "DELETE FROM `guest_plans` WHERE `id` = '$id'";  // Updating the record with the specific expense_id

if(!mysqli_query($conn, $sql)) {
    echo "<script>erroralertsorry('Sorry, something went wrong','manageGuestplan.php')</script>";
} else {
    echo "<script>sweetalert('Plan Deleted Successfully','manageGuestplan.php')</script>";
}

mysqli_close($conn);

}

?>
