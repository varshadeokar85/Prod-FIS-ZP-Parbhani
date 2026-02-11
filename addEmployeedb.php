
    <?php
    include('include/conn.php'); // Ensure this file exists and initializes $conn
    include('include/sweatAlert.php');
    if (isset($_POST['submit'])) {
        
     // Assuming $conn is your database connection resource
$name = mysqli_real_escape_string($conn, $_POST['name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$mobile_no = mysqli_real_escape_string($conn, $_POST['mobile_no']);
$taluka = mysqli_real_escape_string($conn, $_POST['taluka']);
$department = mysqli_real_escape_string($conn, $_POST['department']);
$offices = mysqli_real_escape_string($conn, $_POST['offices']);
$designation = mysqli_real_escape_string($conn, $_POST['designation']);
$address = mysqli_real_escape_string($conn, $_POST['address']);
$username = mysqli_real_escape_string($conn, $_POST['user']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

$prefix = 'Emp_'; // Define the prefix
$hashedMobile = hash('sha256', $prefix . $_POST['mobile_no']); // Hash the mobile number with the prefix
$uniqueId = $prefix . substr(uniqid($hashedMobile, true), 0, 10); // Add the prefix to the unique ID

        

        // Insert data into the database
        $sql = "INSERT INTO users
                (full_name, email, mobile, taluka, department, office, designation, address, username, password,unique_id)
                VALUES ('$name', '$email', '$mobile_no', '$taluka', '$department', '$offices', '$designation', '$address','$username', '$password','$uniqueId')";
        $queryInsert = mysqli_query($conn, $sql)or die("Something went Wrong");
        if ($queryInsert) {
            echo "<script>sweetalert('कर्मचारी यशस्वीरित्या जोडले', 'addEmployee.php');</script>";
        } else {
            echo "<script>erroralertsorry('काहीतरी चूक झाली', 'addEmployee.php');</script>";
        }

        mysqli_close($conn);
    }

        // UPDATE Operation
        if (isset($_POST['Update'])) {
            $unique_id = $_POST['Update'];  // Employee ID for Update/Delete
           $name = $_POST['name'];
       $email = $_POST['email'];
       $mobile_no = $_POST['mobile_no'];
       $taluka = $_POST['taluka'];
       $department = $_POST['department'];
       $offices = $_POST['offices'];
       $designation = $_POST['designation'];
       $address = $_POST['address'];
       $username = $_POST['user'];
       $password = $_POST['password'];
   
   
   
        // echo "UPDATE `users` SET `name`='$name', `email`='$email', `mobile_no`='$mobile_no',`department`='$department', `offices`='$offices', `designation`='$designation', `address`='$address', `username`='$username', `password`='$password',  WHERE `unique_id`='$unique_id'";
           
           $sql = mysqli_query($conn,"UPDATE `users` SET `full_name`='$name', `email`='$email', `taluka`='$taluka', `mobile`='$mobile_no',`department`='$department', `office`='$offices', `designation`='$designation', `address`='$address', `username`='$username', `password`='$password'  WHERE `unique_id`='$unique_id'");
           
        //    $update = mysqli_query($conn,"UPDATE `logins` SET `username`='$username',`password`='$password', `role`='$designation' WHERE `unique_id`='$unique_id'");
   
           if ($sql) {
               echo "<script>sweetalert('कर्मचारी यशस्वीपणे अद्ययावत केले गेले', 'addEmployee.php')</script>";
           } else {
               echo "<script>erroralertsorry('काहीतरी चुकले', 'addEmployee.php')</script>";
           }
       }
   
       // DELETE Operation
       if (isset($_REQUEST['delete'])) {
           $unique_id = $_REQUEST['id'];
           $sql = mysqli_query($conn,"DELETE FROM `users` WHERE `unique_id`='$unique_id'") or die("delete error");
        if ($sql) {
               echo "<script>sweetalert('कर्मचारी यशस्वीपणे हटवले गेले', 'addEmployee.php')</script>";
           } else {
               echo "<script>erroralertsorry('काहीतरी चुकले!', 'addEmployee.php')</script>";
           }
       }

    ?>