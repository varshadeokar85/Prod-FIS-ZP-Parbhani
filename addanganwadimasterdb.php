<?php
include('include/conn.php'); // Ensure this file exists and initializes $conn
include('include/sweatAlert.php');
if (isset($_POST['submit'])) {
    // Assuming $conn is your database connection resource
    $taluka = mysqli_real_escape_string($conn, $_POST['taluka']);
    $village = mysqli_real_escape_string($conn, $_POST['village']);
    $anganwadi_number = mysqli_real_escape_string($conn, $_POST['anganwadi_number']);
    $anganwadi_name = mysqli_real_escape_string($conn, $_POST['anganwadi_name']);
    $sevika_name = mysqli_real_escape_string($conn, $_POST['sevika_name']);
    $sevika_mobile_number = mysqli_real_escape_string($conn, $_POST['sevika_mobile_number']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $prefix = 'Ang_'; // Define the prefix
    $hashedMobile = hash('sha256', $prefix . $_POST['sevika_mobile_number']); // Hash the mobile number with the prefix
    $uniqueId = $prefix . substr(uniqid($hashedMobile, true), 0, 10); // Add the prefix to the unique ID
    // Insert data into the database
    $sql = "INSERT INTO anganwadi (taluka, village, anganwadi_number, anganwadi_name, sevika_name, sevika_mobile_number, status) 
            VALUES ('$taluka', '$village', '$anganwadi_number', '$anganwadi_name', '$sevika_name', '$sevika_mobile_number', '$status')";
   $queryInsert = mysqli_query($conn, $sql) or die("Something went wrong");
   if ($queryInsert) {
       echo "<script>sweetalert('अंगणवाडी यशस्वीरित्या जोडले', 'anganwadi_master.php');</script>";
   } else {
       echo "<script>erroralertsorry('काहीतरी चूक झाली', 'anganwadi_master.php');</script>";
   }
    // UPDATE Operation
    if (isset($_POST['Update'])) {
        $unique_id = $_POST['unique_id'];  // ID for Update/Delete
        $taluka = $_POST['taluka'];
        $village = $_POST['village'];
        $anganwadi_number = $_POST['anganwadi_number'];
        $anganwadi_name = $_POST['anganwadi_name'];
        $sevika_name = $_POST['sevika_name'];
        $sevika_mobile_number = $_POST['sevika_mobile_number'];
        $status = $_POST['status'];
        $sql = mysqli_query($conn, "UPDATE anganwadi_master SET taluka='$taluka', village='$village', 
        anganwadi_number='$anganwadi_number', anganwadi_name='$anganwadi_name', sevika_name='$sevika_name', 
        sevika_mobile_number='$sevika_mobile_number', status='$status' WHERE unique_id='$unique_id'");
        if ($sql) {
            echo "<script>sweetalert('अंगणवाडी यशस्वीरित्या अद्ययावत केले गेले', 'anganwadi_master.php');</script>";
        } else {
            echo "<script>erroralertsorry('काहीतरी चूक झाली', 'anganwadi_master.php');</script>";
        }
    }
    // DELETE Operation
    if (isset($_REQUEST['delete'])) {
        $unique_id = $_REQUEST['id'];
        // Delete operation on the "anganwadi_master" table
        $sql = mysqli_query($conn, "DELETE FROM anganwadi_master WHERE unique_id='$unique_id'") or 
        die("Delete error");
        if ($sql) {
            echo "<script>sweetalert('अंगणवाडी यशस्वीपणे हटवले गेले', 'anganwadi_master.php')</script>";
        } else {
            echo "<script>erroralertsorry('काहीतरी चुकले!', 'anganwadi_master.php')</script>";
        }
    }

    // Close the database connection
    mysqli_close($conn);
}
?>