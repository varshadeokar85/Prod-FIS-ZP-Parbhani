<?php
session_start();
if(isset($_POST['submit'])) {
   include('include/conn.php');
   include('include/sweatAlert.php');
    // Retrieving form data
    $plan_name = $_POST['plan_name'];
    $Fees = $_POST['Fees']; 
    $GST = $_POST['GST']; 
    $total_fees = $_POST['total_fees']; 
    $validity = $_POST['validity']; 
    $userId = $_SESSION['username']; 
    $dateTime = date('Y-m-d H:i:s'); 
  


    
        $sql = "INSERT INTO `sports`( `sport`, `fees`, `GST`, `total_fees`, `validity`, `userId`, `dateTime`) 
                VALUES ('$plan_name','$Fees', '$GST', '$total_fees','$validity','$userId', '$dateTime')";
 
        if(!mysqli_query($conn, $sql)) {
            echo "<script>erroralertsorry('Sorry , Something went wrong','manageSportPlans.php')</script>";
        }else{
            echo "<script>sweetalert('Plan Added Succesfully ','manageSportPlans.php')</script>";
        }
   
 mysqli_close($conn);
}
if(isset($_POST['Update'])) {
   include('include/conn.php');
   include('include/sweatAlert.php');
    
    $id = $_POST['Update'];
// Retrieving form data
     $plan_name = $_POST['plan_name'];
    $Fees = $_POST['Fees']; 
    $GST = $_POST['GST']; 
    $total_fees = $_POST['total_fees']; 
    $validity = $_POST['validity']; 
    $userId = $_SESSION['username']; 
    
    
    
// SQL UPDATE query
$sql = "UPDATE `sports` 
        SET `sport` = '$plan_name', 
            `fees` = '$Fees', 
            `GST` = '$GST', 
            `total_fees` = '$total_fees', 
            `validity` = '$validity'
        WHERE `id` = '$id'";  // Updating the record with the specific id

// echo $sql;
if(!mysqli_query($conn, $sql)) {
    echo "<script>erroralertsorry('Sorry, something went wrong','manageSportPlans.php')</script>";
} else {
    echo "<script>sweetalert('Plan Updated Successfully','manageSportPlans.php')</script>";
}

mysqli_close($conn);

}


if(isset($_REQUEST['delete'])) {
   include('include/conn.php');
   include('include/sweatAlert.php');
    $id = $_REQUEST['id'];


// SQL UPDATE query
$sql = "DELETE FROM `sports` WHERE `id` = '$id'";  // Updating the record with the specific expense_id

if(!mysqli_query($conn, $sql)) {
    echo "<script>erroralertsorry('Sorry, something went wrong','manageSportPlans.php')</script>";
} else {
    echo "<script>sweetalert('Plan Deleted Successfully','manageSportPlans.php')</script>";
}

mysqli_close($conn);

}

?>
