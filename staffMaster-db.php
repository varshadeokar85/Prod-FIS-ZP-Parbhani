
<?php
if (isset($_POST['submit'])) {
    
    // Collect form data
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $adhar_no = mysqli_real_escape_string($conn, $_POST['adhar_no']);
    $pan_no = mysqli_real_escape_string($conn, $_POST['pan_no']);
    $designation = mysqli_real_escape_string($conn, $_POST['designation']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $weekly_off = mysqli_real_escape_string($conn, $_POST['weeklyoff']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $mobile_no = mysqli_real_escape_string($conn, $_POST['mobile_no']);
    $stafftype = mysqli_real_escape_string($conn, $_POST['stafftype']);
    $dateTime = date('Y-m-d H:i:s'); // current date and time
    
    // Handle file upload for signature
    $target_dir = "uploads/"; // specify the directory for file uploads
    $target_file = $target_dir . basename($_FILES["signature"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if file is an image (optional)
    if (isset($_POST["submit"])) {
        $check = getimagesize($_FILES["signature"]["tmp_name"]);
        if ($check !== false) {
            $uploadOk = 1;
        } else {
            echo "File is not an image.";
            $uploadOk = 0;
        }
    }

    // Check if file already exists
    if (file_exists($target_file)) {
        echo "Sorry, file already exists.";
        $uploadOk = 0;
    }

    // Check file size (optional)
    if ($_FILES["signature"]["size"] > 500000) {
        echo "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    // Allow only certain file formats (optional)
    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.";
    } else {
        if (move_uploaded_file($_FILES["signature"]["tmp_name"], $target_file)) {
            $signature = $target_file; // Store file path in the database
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }

    // Insert data into the database
    $sql = "INSERT INTO staff_master 
            (name, adhar_no, pan_no, designation, username, password, weekly_off, address, mobile_no, signature, stafftype, dateTime,office_id)
            VALUES ('$name', '$adhar_no', '$pan_no', '$designation', '$username', '$password', '$weekly_off', '$address', '$mobile_no', '$signature', '$stafftype', '$dateTime','NND_57.8476702911058')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>sweetalert('Staff Added Successfully', 'staffMaster.php');</script>";
    } else {
        echo "<script>erroralertsorry('Sorry, Something went wrong', 'staffMaster.php');</script>";
    }

    mysqli_close($conn);
}

?>