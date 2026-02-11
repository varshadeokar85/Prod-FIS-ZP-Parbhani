<?php 
session_start();

include('include/conn.php'); 
include('include/sweatAlert.php');
$_SESSION['unique_id'];
?>
<?php
$tourId = mysqli_real_escape_string($conn, $_POST['TourEntry']);

if (isset($_POST['submit'])) {
    $tourId = $_POST['tourId'];
    $TransportationCost = $_POST['TransportationCost'];
    $AccommodationCost = $_POST['AccommodationCost'];
    $OtherExpenses = $_POST['OtherExpenses'];
    $TotalExpense = $_POST['TotalExpense'];
    $status = "Pending";
    $EmployeeID = $_SESSION['unique_id'];


    // Initialize an array to store filenames
    $allReceipts = [];

    // Check if files were uploaded
    if (!empty($_FILES["receipts"]["name"][0])) {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
        $fileNames = $_FILES['receipts']['name'];
        $fileTmpNames = $_FILES['receipts']['tmp_name'];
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
    $allReceiptsStr = implode(', ', $allReceipts);
    
    // Get the current date and time
    $date_time = date("Y-m-d H:i:s");

    // Assuming EmployeeID is stored in session

    // Insert data into the database
     $sql = "INSERT INTO `reimbursement` 
            (`tourId`, `EmployeeID`, `TotalExpense`, `TransportationCost`, `AccommodationCost`, `OtherExpenses`, `receipts`,  `status`,`date_time`) 
            VALUES 
            ('$tourId', '$EmployeeID', '$TotalExpense', '$TransportationCost', '$AccommodationCost', '$OtherExpenses', '$allReceiptsStr','$status', '$date_time')";

    $queryInsert = mysqli_query($conn, $sql);
    if ($queryInsert) {
        echo "<script>sweetalert('भरपाई जोडली गेली','ReimbursementForm.php?tourId=$tourId')</script>"; 
    } else {
        echo "<script>erroralertsorry('काहीतरी चुकले','ReimbursementForm.php?tourId=$tourId')</script>";
    }

    // Close the connection
    mysqli_close($conn);
}

if (isset($_POST['Update'])) {
    include('include/conn.php'); 
include('include/sweatAlert.php');
    $id = $_POST['Update'];
    $tourId = $_POST['tourId'];
    $TransportationCost = $_POST['TransportationCost'];
    $AccommodationCost = $_POST['AccommodationCost'];
    $OtherExpenses = $_POST['OtherExpenses'];
    $TotalExpense = $_POST['TotalExpense'];
    $old_files = $_POST['old_files'];
    $allReceipts = []; // Initialize the receipts array
    $errors = []; // Initialize the errors array
    
    // Check if files were uploaded
   if (!empty($_FILES["receipts"]["name"][0])) {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
        $fileNames = $_FILES['receipts']['name'];
        $fileTmpNames = $_FILES['receipts']['tmp_name'];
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
    $date_time = date("Y-m-d H:i:s");

    // Assuming EmployeeID is stored in the session
    $EmployeeID = $_SESSION['EmployeeID'];  // Make sure this is set correctly

  
    // Update query
   $updateQuery = "
        UPDATE reimbursement 
        SET 
            TransportationCost = '$TransportationCost', 
            AccommodationCost = '$AccommodationCost', 
            OtherExpenses = '$OtherExpenses', 
            TotalExpense = '$TotalExpense', 
            Receipts = '$allReceiptsStr',
            tourId = '$tourId'
        WHERE id = '$id'
    ";
$queryInsert = mysqli_query($conn, $updateQuery) or die($conn->error);
    // Execute the query
    if ($queryInsert) {
        echo "<script>sweetalert('डेटा अपडेट केला गेला आहे. ','ReimbursementForm.php?tourId=$tourId')</script>";   
        
    } else {
        "<script>erroralertsorry('काहीतरी चुकले','ReimbursementForm.php?tourId=$tourId')</script>";
//        echo "<script>alert('Failed to update data: " . mysqli_error($conn) . "');</script>";
    }

    mysqli_close($conn);
}

session_start();
if(isset($_REQUEST['delete'])) {
   include('include/conn.php');
   include('include/sweatAlert.php');
    $delete = $_REQUEST['id'];
    $deleteQuery = mysqli_query($conn,"DELETE FROM reimbursement WHERE id='$delete'");
   echo "<script>sweetalert('डेटा काढून टाकला गेला  ','ReimbursementForm.php')</script>";  
//    echo"<script>erroralertsorry('Sorry , Something went wrong','ReimbursementForm.php')</script>";
// 
}
 mysqli_close($conn);
?>

