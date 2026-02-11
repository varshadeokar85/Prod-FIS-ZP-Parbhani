<?php 
session_start();
include('include/conn.php');
   include('include/sweatAlert.php');
date_default_timezone_set('Asia/Kolkata');
$currentDateTime = date('Y-m-d H:i:s');
if(isset($_POST['submit'])) {
    $title = $_POST['title'];
    $designation = $_POST['designation'];
    $date_time = date('Y-m-d H:i:s');
    
    
    $query  = mysqli_query($conn,"insert into suggestions(`title`,`designation`,`user_id`,`date_time`) VALUES('$title','$designation','{$_SESSION['unique_id']}','$date_time')");
    
    if($query) {
        // Alert message using JavaScript and then redirect
        echo "<script>sweetalert('Suggestion added successfully','suggestions.php')</script>";
        exit; // Ensure no further code is executed
    }else {
        // In case of error, show an error message
        echo "<script><script>erroralertsorry('Sorry , Something went wrong','suggestions.php')</script>";
        exit;
    }
}
if(isset($_REQUEST['update'])) { 
    $id = $_REQUEST['update'];
    $title = $_POST['title'];
    $designation = $_POST['designation'];

    $query  = mysqli_query($conn,"UPDATE  suggestions SET title='$title',designation='$designation' where id='$id'");
    if($query) {
        echo '<script>alert("Suggestion update successfully!"); window.location.href = "suggestions.php";</script>';
        exit; // Ensure no further code is executed
    }else {
        // In case of error, show an error message
        echo '<script>alert("Error update suggestion. Please try again later."); window.location.href = "suggestions.php";</script>';
        exit;
    }
}
if(isset($_REQUEST['delete'])) { 
    $id = $_REQUEST['id'];
    $query = mysqli_query($conn,"delete from suggestions where id='$id'");
    if($query) {
        // Alert message using JavaScript and then redirect
        echo "<script>sweetalert('Suggestion delete successfully ','suggestions.php');</script>";
        exit; // Ensure no further code is executed
    }else {
        // In case of error, show an error message
        echo '<script>alert("Error deleteing suggestion. Please try again later."); window.location.href = "suggestions.php";</script>';
        exit;
    }

}


?>