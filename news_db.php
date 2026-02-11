<?php
session_start();
if (isset($_POST['submit'])) {
    include('include/conn.php');
    include('include/sweatAlert.php');  // Fixed the typo here
    
    // Sanitize inputs to prevent SQL Injection
    $start_date = mysqli_real_escape_string($conn, $_POST['start_date']);
    $end_date = mysqli_real_escape_string($conn, $_POST['end_date']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    date_default_timezone_set('Asia/Kolkata'); // Set timezone to IST
    $created_date = date('Y-m-d H:i:s');
    
    $query = mysqli_query($conn, "INSERT INTO `news_update`(`start_date`, `end_date`, `title`, `description`, `created_date`) 
     VALUES ('$start_date','$end_date','$title','$description','$created_date')")  or die("Error in insert query");
    
    if ($query) {
        echo "<script>sweetalert('News Inserted Successfully', 'news_update.php');</script>";
    } else {
        echo '<script>erroralertsorry("Something went wrong!", "news_update.php", "");</script>';
    }
   // header("Location: news_update.php");  // Redirect after updating
    exit;
}

if (isset($_POST['update'])) {
    include('include/conn.php');
    include('include/sweatAlert.php');  // Fixed the typo here

    // Sanitize inputs to prevent SQL Injection
    $id = mysqli_real_escape_string($conn, $_POST['update']);
    $start_date = mysqli_real_escape_string($conn, $_POST['start_date']);
    $end_date = mysqli_real_escape_string($conn, $_POST['end_date']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    date_default_timezone_set('Asia/Kolkata');
    $created_date = date('Y-m-d H:i:s');  // Corrected the date format

    $query = mysqli_query($conn, "UPDATE `news_update` 
    SET `start_date`='$start_date', `end_date`='$end_date', `title`='$title', `description`='$description', `updated_date`='$created_date' WHERE id='$id'")  or die("Error in update query");
    if ($query) {
        echo "<script>sweetalert('News Updated Successfully', 'news_update.php');</script>";
    } else {
        echo '<script>erroralertsorry("Something went wrong!", "news_update.php", "");</script>';
    }
    // header("Location: news_update.php");  // Redirect after updating
    exit;
}
if (isset($_REQUEST['delete'])) {
    include('include/conn.php'); 
    include('include/sweatAlert.php');  // Fixed the typo here

    $id = mysqli_real_escape_string($conn, $_REQUEST['delete']);  // Sanitize the ID

    $query = mysqli_query($conn, "DELETE FROM news_update WHERE id='$id'") 
              or die("Error in delete query");
    
    if ($query) {
        echo "<script>sweetalert('News deleted successfully', 'news_update.php');</script>";
    } else {
        echo '<script>erroralertsorry("Something went wrong!", "news_update.php", "");</script>';
    }
   // header("Location: news_update.php");
    exit;
}
?>