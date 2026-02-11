<?php
session_start();

// Include database connection
include('include/conn.php');
include('include/sweatAlert.php'); // Assuming you have custom alert scripts

if (isset($_POST['submit'])) {
    // Retrieve form data
   
    $name = $_POST['name'];
    $adharnumber = $_POST['adhar_no'];
    $pan_no = $_POST['pan_no'];
    $staff_type = $_POST['staff_type'];
    $designation = $_POST['designation'];
    $username = $_POST['user'];
    $password = $_POST['password'];
    $weekly_off = $_POST['weekly_off'];
    $address = $_POST['address'];
    $mobile_no = $_POST['mobile_no'];

    $signature = $_POST['signature'];
$prefix = 'staff_'; // Define the prefix
$hashedMobile = hash('sha256', $prefix . $_POST['mobile_no']); // Hash the mobile number with the prefix
$uniqueId = $prefix . substr(uniqid($hashedMobile, true), 0, 10); // Add the prefix to the unique ID


    
            $photo = "";
        if($_FILES['signature']['name']!='')
        {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
    
        $blog_photos = $_FILES['signature'];
        $fileName = $blog_photos['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    
        if (in_array($fileExtension, $allowedExtensions)) {
            
        } else {
            echo '<script> alert("Invalid file type. Please select a valid file.");window.location="staffMaster.php";</script>';
            die();
        }
        
        $photo = time().addslashes($_FILES['signature']['name']);
        $photo_type = $_FILES['signature']['type'];
        $tmp = $_FILES['signature']['tmp_name'];
        move_uploaded_file($tmp,"signature/".$photo);
        }
    $userid = $_SESSION['role'];
    date_default_timezone_set("Asia/kolkata");
    $dateTime = date('Y-m-d H:i:s'); // Current timestamp

    // INSERT Operation
$check = mysqli_query($conn,"select * from staff_master where mobile_no='$mobile_no'") or die("check");
if(mysqli_num_rows($check)<= 0) {
    
        $sql = mysqli_query($conn,"INSERT INTO `staff_master`(`name`,`unique_id`, `adhar_no`, `pan_no`,`staff_type`, `designation`, `username`, `password`, `weekly_off`, `address`, `mobile_no`, `signature`, `userid`, `dateTime`,`office_id`) 
                VALUES ('$name', '$uniqueId','$adharnumber', '$pan_no','$staff_type', '$designation', '$username', '$password', '$weekly_off', '$address', '$mobile_no', '$photo', '$userid', '$dateTime','NND_57.8476702911058')");
    
    $insert = mysqli_query($conn,"INSERT INTO `logins`(`username`, `password`,`staff_type`, `role`, `unique_id`) VALUES ('$username','$password','$staff_type','$designation','$uniqueId')") or die("ERROR 55");

        if ($sql) {
            echo "<script>sweetalert('Staff Added Successfully', 'staffMaster.php')</script>";
        } else {
            echo "<script>erroralertsorry('Something Went WRONG!', 'staffMaster.php')</script>";
        }
}  else{
   echo "<script>erroralertsorry('Mobile Number Already Registered!', 'staffMaster.php')</script>";
}
}

    // UPDATE Operation
    if (isset($_POST['Update'])) {
         $id = $_POST['Update'];  // Employee ID for Update/Delete
        $name = $_POST['name'];
    $adharnumber = $_POST['adhar_no'];
    $pan_no = $_POST['pan_no'];
    $staff_type = $_POST['staff_type'];
    $designation = $_POST['designation'];
    $username = $_POST['user'];
    $password = $_POST['password'];
    $weekly_off = $_POST['weekly_off'];
    $address = $_POST['address'];
    $mobile_no = $_POST['mobile_no'];

  
$prefix = 'staff_'; // Define the prefix
$hashedMobile = hash('sha256', $prefix . $_POST['mobile_no']); // Hash the mobile number with the prefix
$uniqueId = $prefix . substr(uniqid($hashedMobile, true), 0, 10); // Add the prefix to the unique ID


      $signature = $_POST['signature'];

            $photo = "";
        if($_FILES['signature']['name']!='')
        {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
    
        $blog_photos = $_FILES['signature'];
        $fileName = $blog_photos['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    
        if (in_array($fileExtension, $allowedExtensions)) {
            
        } else {
            echo '<script> alert("Invalid file type. Please select a valid file.");window.location="staffMaster.php";</script>';
            die();
        }
        
        $photo = time().addslashes($_FILES['signature']['name']);
        $photo_type = $_FILES['signature']['type'];
        $tmp = $_FILES['signature']['tmp_name'];
        move_uploaded_file($tmp,"signature/".$photo);
        } else {
            $photo = $_POST['old_signature'];
        }
    $userid = $_SESSION['role'];
    date_default_timezone_set("Asia/kolkata");
    $dateTime = date('Y-m-d H:i:s'); // Current timestamp
        
        
        
        $sql = mysqli_query($conn,"UPDATE `staff_master` SET `name`='$name', `adhar_no`='$adharnumber', `pan_no`='$pan_no',`staff_type`='$staff_type', `designation`='$designation',  `username`='$username', `password`='$password', `weekly_off`='$weekly_off', `address`='$address', `mobile_no`='$mobile_no', `signature`='$photo', `updated_datetime`='$dateTime' WHERE `unique_id`='$id'");
        
        $update = mysqli_query($conn,"UPDATE `logins` SET `username`='$username',`password`='$password',`staff_type`='$staff_type',`role`='$designation' WHERE `unique_id`='$id'");

        if ($sql) {
            echo "<script>sweetalert('Staff Updated Successfully', 'staffMaster.php')</script>";
        } else {
            echo "<script>erroralertsorry('Something Went WRONG!', 'staffMaster.php')</script>";
        }
    }

    // DELETE Operation
    if (isset($_REQUEST['delete'])) {
        $id = $_REQUEST['id'];
        $sql = mysqli_query($conn,"DELETE FROM `staff_master` WHERE `unique_id`='$id'") or die("delete error");
         $sql = mysqli_query($conn,"DELETE FROM `logins` WHERE `unique_id`='$id'") or die("delete error");
     if ($sql) {
            echo "<script>sweetalert('Staff Deleted Successfully', 'staffMaster.php')</script>";
        } else {
            echo "<script>erroralertsorry('Something Went WRONG!', 'staffMaster.php')</script>";
        }
    }

    // Close the database connection
    mysqli_close($conn);

?>
