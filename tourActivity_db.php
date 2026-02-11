<?php
session_start();
include('include/conn.php');
include('include/sweatAlert.php'); // Assuming you have custom alert scripts
 $description = mysqli_real_escape_string($conn, $_POST['description']);
    $tourId = $_POST['tourId'];
// Fetching session data
$EmplId = $_SESSION['unique_id'];
// Check if the form is submitted
    if (isset($_POST['submit'])) {
    include('include/conn.php');
    
    // Fetch form data
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $tourId = $_POST['tourId'];
    $uploadedFiles = []; // Array to store file paths
    $target_dir = "uploads/"; // Directory for uploads

     
        // Initialize an array to store filenames
    $allReceipts = [];

    // Check if files were uploaded
    if (!empty($_FILES["fileUpload"]["name"][0])) {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
        $fileNames = $_FILES['fileUpload']['name'];
        $fileTmpNames = $_FILES['fileUpload']['tmp_name'];
        $errors = [];
        
        foreach ($fileNames as $key => $fileName) {
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            // Validate file extension
            if (!in_array($fileExtension, $allowedExtensions)) {
                $errors[] = "File '$fileName' is not a valid format. Allowed formats: JPG, JPEG, PNG, PDF.";
                continue;
            }

            // Generate a unique file name
            $uniqueFileName = addslashes(date('Y-m-d') . uniqid() . '.' . $fileExtension);
            $folder = "document/" . $uniqueFileName;

            // Move the uploaded file
            if (move_uploaded_file($fileTmpNames[$key], $folder)) {
                $allReceipts[] = $uniqueFileName; // Add file name to the array
            } else {
                $errors[] = "Failed to upload file '$fileName'.";
            }
        }

        // If there are errors, display them
        if (!empty($errors)) {
            foreach ($errors as $error) {
                echo "<script>alert('$error');</script>";
            }
        }
    }

    // Convert the array to a comma-separated string
    $filesJson = implode(', ', $allReceipts);
    
    // Insert into the database
    $sql = "INSERT INTO `tourActivity` (`tourId`, `description`, `file`, `dateTime`) 
            VALUES ('$tourId', '$description', '$filesJson', NOW())";

    if (mysqli_query($conn, $sql)) {
                echo "<script>sweetalert('टूर एंट्री यशस्वीरित्या जोडली गेली', 'tourDetailMster.php?tourId=$tourId')</script>";
        

    } else {
        echo "Error: " . mysqli_error($conn);
                echo "<script>erroralertsorry('काहीतरी चूक झाली!', 'tourDetailMster.php?tourId=$tourId')</script>";

    }

    mysqli_close($conn);
}

?>


<?php
if (isset($_POST['Update'])) {
    $id=$_POST['Update'];
// Check if the file is an image
   // Check if files were uploaded
   if (!empty($_FILES["fileUpload"]["name"][0])) {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
        $fileNames = $_FILES['fileUpload']['name'];
        $fileTmpNames = $_FILES['fileUpload']['tmp_name'];
        $errors = [];
        
        foreach ($fileNames as $key => $fileName) {
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            // Validate file extension
            if (!in_array($fileExtension, $allowedExtensions)) {
                $errors[] = "File '$fileName' is not a valid format. Allowed formats: JPG, JPEG, PNG, PDF.";
                continue;
            }

            // Generate a unique file name
            $uniqueFileName = addslashes(date('Y-m-d') . uniqid() . '.' . $fileExtension);
            $folder = "document/" . $uniqueFileName;

            // Move the uploaded file
            if (move_uploaded_file($fileTmpNames[$key], $folder)) {
                $allReceipts[] = $uniqueFileName; // Add file name to the array
            } else {
                $errors[] = "Failed to upload file '$fileName'.";
            }
        }

        // If there are errors, display them
        if (!empty($errors)) {
            foreach ($errors as $error) {
                echo "<script>alert('$error');</script>";
            }
        }
    }
 
    // Convert the array of file names to a comma-separated string
    $allReceiptsStr = implode(', ', $allReceipts);
    
   // Ensure $allReceiptsStr is a string and $old_files is an array
$allReceiptsStr = is_string($allReceiptsStr) ? $allReceiptsStr : '';
$old_files = isset($_POST['old_files']) ? $_POST['old_files'] : []; // Old files from the form

// Ensure $old_files is an array
$old_files = is_array($old_files) ? $old_files : [];

// Convert $allReceiptsStr to an array if not empty
$allReceiptsArray = $allReceiptsStr !== '' ? explode(', ', $allReceiptsStr) : [];

// Merge the two arrays
$mergedArray = array_merge($allReceiptsArray, $old_files);

// Remove any empty values (optional, in case there are accidental empty strings)
$mergedArray = array_filter($mergedArray, function($item) {
    return trim($item) !== '';
});

// Convert the merged array back to a string if not empty
$allReceiptsStr = !empty($mergedArray) ? implode(', ', $mergedArray) : '';

//    print_r($allReceiptsStr);
//echo "Merged Result: " . $allReceiptsStr;
    // Get the current date and time

    // Assuming EmployeeID is stored in the session
    $sql = $sql = "UPDATE `tourActivity`
            SET 
                `description` = '$description',
                `file` = '$allReceiptsStr',
                `dateTime` = NOW() 
            WHERE `id` = '$id'";;

    if (mysqli_query($conn, $sql)) {
        echo "<script>sweetalert('टूरची नोंद यशस्वीरित्या अपडेट केली', 'tourDetailMster.php?tourId=$tourId');</script>";
    } else {
        echo "<script>erroralertsorry('माफ करा, काहीतरी चूक झाली.',, 'tourDetailMster.php?tourId=$tourId'); </script>";
    }
    // Close the connection
}



if (isset($_REQUEST['delete']) && $_REQUEST['delete'] == 'true' && isset($_REQUEST['id'])) {
    $id = $_REQUEST['id'];
    echo $sql = mysqli_query($conn, "DELETE FROM `tourActivity` WHERE `id`='$id'");

    if ($sql) {
        echo "<script>sweetalert('टूरची नोंद यशस्वीरित्या हटवली', 'tourActivity.php')</script>";
    } else {
        echo "<script>erroralertsorry('काहीतरी चूक झाली!', 'tourActivity.php')</script>";
    }
}
    mysqli_close($conn);

?>
