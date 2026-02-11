<?php
session_start();
if(isset($_POST['submit'])) {
   include('include/conn.php');
   include('include/sweatAlert.php');
    // Retrieving form data
    $type = $_POST['type'];
    $amount = $_POST['amount']; 
    $duration = $_POST['option'];
$created_date = date('Y-m-d H:i:s'); // For the current date and time
    
        $sql = "INSERT INTO `plan_details`(`type`,`amount`,`duration`,`created_date`)
                VALUES ('$type','$amount','$duration','$created_date')";
 
        if(!mysqli_query($conn, $sql)) {
            echo "<script>erroralertsorry('Sorry , Something went wrong','managePlans.php')</script>";
        }else{
            echo "<script>sweetalert('Plans Added Succesfully ','managePlans.php')</script>";
        }
   
 mysqli_close($conn);
}
if(isset($_POST['Update'])) {
   include('include/conn.php');
   include('include/sweatAlert.php');
    
    $id = $_POST['Update'];
// Retrieving form data
    $type = $_POST['type'];
    $amount = $_POST['amount'];
    $duration = $_POST['option'];
//$created_date = date('Y-m-d H:i:s'); // For the current date and time

// SQL UPDATE query  
$sql = "UPDATE `plan_details` 
        SET `type` = '$type', 
            `amount` = '$amount',
            `duration` = '$duration'
             WHERE `id` = '$id'";  // Updating the record with the specific expense_id

if(!mysqli_query($conn, $sql)) {
    echo "<script>erroralertsorry('Sorry, something went wrong','managePlans.php')</script>";
} else {
    echo "<script>sweetalert('Membership plans Updated Successfully','managePlans.php')</script>";
}

mysqli_close($conn);

}


if(isset($_REQUEST['delete'])) {
   include('include/conn.php');
   include('include/sweatAlert.php');
    $id = $_REQUEST['id'];


// SQL UPDATE query
$sql = "DELETE FROM `plan_details` WHERE `id` = '$id'";  // Updating the record with the specific expense_id

if(!mysqli_query($conn, $sql)) {
    echo "<script>erroralertsorry('Sorry, something went wrong','managePlans.php')</script>";
} else {
    echo "<script>sweetalert('Membership plans Deleted Successfully','managePlans.php')</script>";
}

mysqli_close($conn);

}

?>
