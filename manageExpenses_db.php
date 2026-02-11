<?php
session_start();
if(isset($_POST['submit'])) {
   include('include/conn.php');
   include('include/sweatAlert.php');
    // Retrieving form data
    $expense_Type = $_POST['expense_type'];
    $amount = $_POST['amount']; // Fix this to a unique name if it duplicates 'shift' in SQL
    $invoice = $_POST['invoice']; // This is an array of tasks
    $userId = $_SESSION['username']; // Replace with actual user ID, possibly from session data
    $dateTime = date('Y-m-d H:i:s'); // Current timestamp for `dateTime`
    $description = $_POST['description'];
    
    $uniq_no = uniqid();

    if(!empty($_FILES['file']['name'])){
             $uploadDir = 'document';
             $fileName = $_FILES['file']['name'];
             $fileTmpName = $_FILES['file']['tmp_name'];
             
             $allowedTypes = ['application/pdf', 'image/jpeg', 'image/png','image/jpg'];
             $fileType = $_FILES['file']['type'];
             if (in_array($fileType, $allowedTypes)) {
                //echo "Valid file selected.";
            } else {
                echo '<script>erroralertsorry("Cant Upload the File","notification.php","");</script>';
                die();
            }
             
             $uniqueFileName = uniqid() . '-' . basename($fileName);
             $uploadPath = $uploadDir . $uniqueFileName;
             if (move_uploaded_file($fileTmpName, $uploadPath)) {
                //echo "File uploaded successfully: $uploadPath";
            } else {
                echo '<script>erroralertsorry("Can"t Upload the File","notification.php","");</script>';
                die();
                //echo "Error: Failed to upload the file.";
            }
        }else{
        
    }
    
    
        $task = mysqli_real_escape_string($conn, $task); // Sanitize input
        $sql = "INSERT INTO `expenses`(`file`,`amount`, `expense_type`, `userId`, `dateTime`,`description`) 
                VALUES ('$uniqueFileName','$amount', '$expense_Type', '$userId', '$dateTime','$description')";
 
        if(!mysqli_query($conn, $sql)) {
            echo "<script>erroralertsorry('Sorry , Something went wrong','manageExpenses.php')</script>";
        }else{
            echo "<script>sweetalert('Expense Added Succesfully ','manageExpenses.php')</script>";
        }
   
 mysqli_close($conn);
}

if(isset($_POST['Update'])) {
    include('include/conn.php');
    include('include/sweatAlert.php');
    $id = $_POST['Update']; // Ensure this is the correct ID for the expense you want to update
    $expense_Type = $_POST['expense_type'];
    $amount = $_POST['amount']; 
    $invoice = $_POST['invoice']; // Assuming you need this for some logic
    $userId = $_SESSION['username']; // Use session variable to get user ID
    $dateTime = date('Y-m-d H:i:s'); // Current timestamp
    $description = $_POST['description'];
    // Proper SQL Update query
    
   if (!empty($_FILES['file']['name'])) {
    $uploadDir = 'document/';
    $fileName = $_FILES['file']['name'];
    $fileTmpName = $_FILES['file']['tmp_name'];

    // Allowed file types
    $allowedTypes = ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg'];
    $fileType = $_FILES['file']['type'];

    // Check file type
    if (in_array($fileType, $allowedTypes)) {
        // Generate a unique file name to prevent overwriting
        $uniqueFileName = uniqid() . '-' . basename($fileName);
        $uploadPath = $uploadDir . $uniqueFileName;

        // Move the uploaded file to the specified directory
        if (move_uploaded_file($fileTmpName, $uploadPath)) {
            // File upload success
        } else {
            echo '<script>erroralertsorry("Failed to upload the file", "notification.php", "");</script>';
            die();
        }
    } else {
        echo '<script>erroralertsorry("Invalid file type", "notification.php", "");</script>';
        die();
    }

    // Update query with file
    $query = "UPDATE expenses 
              SET expense_type='$expense_Type', amount='$amount', file='$uniqueFileName', userId='$userId', description='$description', dateTime='$dateTime' 
              WHERE id='$id'";
} else {
    // Update query without file
    $query = "UPDATE expenses 
              SET expense_type='$expense_Type', amount='$amount', userId='$userId', description='$description', dateTime='$dateTime' 
              WHERE id='$id'";
}

    
   

    $queryInsert = mysqli_query($conn, $query) or die($conn->error);
    if ($queryInsert) {
       echo "<script>sweetalert('Expense Updated Successfully', 'manageExpenses.php');</script>";
    } else {
        echo "<script>erroralertsorry('Sorry, Something went wrong', 'manageExpenses.php');</script>";
    }

    mysqli_close($conn);
}
    
session_start();
if(isset($_REQUEST['delete'])) {
   include('include/conn.php');
   include('include/sweatAlert.php');
    $delete = $_REQUEST['id'];
    $deleteQuery = mysqli_query($conn,"DELETE FROM expenses WHERE id='$delete'");
   echo "<script>sweetalert('Expense Deleted Succesfully ','manageExpenses.php')</script>";    
}
?>
