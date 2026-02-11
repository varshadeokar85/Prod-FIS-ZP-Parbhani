<?php
include('include/conn.php'); // Ensure this file exists and initializes $conn
include('include/sweatAlert.php');
if (isset($_POST['submit'])) {
    // Assuming $conn is your database connection resource
    $taluka = mysqli_real_escape_string($conn, $_POST['taluka']);
    $udise_code = mysqli_real_escape_string($conn, $_POST['udise_code']);
    $school_name = mysqli_real_escape_string($conn, $_POST['school_name']);
    $hos_name = mysqli_real_escape_string($conn, $_POST['hos_name']);
    $hos_mobile_number = mysqli_real_escape_string($conn, $_POST['hos_mobile_number']);
    $schoolType = mysqli_real_escape_string($conn, $_POST['schoolType']);

    $prefix = 'Sch_'; // Define the prefix
    $hashedMobile = hash('sha256', $prefix . $hos_mobile_number); // Hash the mobile number with the prefix
    $uniqueId = $prefix . substr(uniqid($hashedMobile, true), 0, 10); // Add the prefix to the unique ID
    // Insert data into the database
    $sql = "INSERT INTO schools (taluka, udise_code, school_name, hos_name, hos_mobile_number, schoolType) 
            VALUES ('$taluka', '$udise_code', '$school_name', '$hos_name', '$hos_mobile_number', '$schoolType')";
    $queryInsert = mysqli_query($conn, $sql) or die("MySQL Error: " . mysqli_error($conn));
    if ($queryInsert) {
        echo "<script>sweetalert('कर्मचारी यशस्वीरित्या जोडले', 'school_master.php');</script>";
    } else {
        echo "<script>erroralertsorry('काहीतरी चूक झाली', 'school_master.php');</script>";
    }
}
    // UPDATE Operation
    if (isset($_POST['Update'])) {
        $unique_id = $_POST['id'];  // ID for Update/Delete
        $taluka = $_POST['taluka'];
        $udise_code = $_POST['udise_code'];
        $school_name = $_POST['school_name'];
        $hos_name = $_POST['hos_name'];
        $hos_mobile_number = $_POST['hos_mobile_number'];
        $schoolType = $_POST['schoolType'];
     
        $sql = mysqli_query($conn, "UPDATE `schools` SET `taluka`='$taluka', `village`='$village', `udise_code`='$udise_code',
         `school_name`='$school_name', `hos_name`='$hos_name', `hos_mobile_number`='$hos_mobile_number', `schoolType`=`$schoolType`
         WHERE `id`='$unique_id'");
        if ($sql) {
            echo "<script>sweetalert('कर्मचारी यशस्वीरित्या अद्ययावत केले गेले', 'school_master.php');</script>";
        } else {
            echo "<script>erroralertsorry('काहीतरी चूक झाली', 'school_master.php');</script>";
        }
    }


    // DELETE Operation
    if (isset($_GET['delete'])) {
        $unique_id = $_GET['delete'];
        $sql = mysqli_query($conn, "DELETE FROM `schools` WHERE `id`='$unique_id'") or die("delete error");
        if ($sql) {
            echo "<script>sweetalert('कर्मचारी यशस्वीपणे हटवले गेले', 'school_master.php')</script>";
        } else {
            echo "<script>erroralertsorry('काहीतरी चुकले!', 'school_master.php')</script>";
        }
    }
    mysqli_close($conn); 
?>
