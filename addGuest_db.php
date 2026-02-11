<?php
session_start(); // Corrected session_start syntax
include('include/conn.php'); // Ensure this file exists and initializes $conn
include('include/sweatAlert.php');
if (isset($_POST['insert'])) {
    if (!$conn) {
        die('Database connection failed: ' . mysqli_connect_error());
    }
    // Ensure user is logged in
    if (!isset($_SESSION['unique_id'])) {
        echo "<script>
            Swal.fire('Error', 'User is not logged in.', 'error');
        </script>";
        exit();
    }
   echo $user_id = $_SESSION['unique_id'];
    // Collect and validate form data
    $duration = mysqli_real_escape_string($conn, $_POST['duration']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $plan_for = isset($_POST['plan_for']) && !empty($_POST['plan_for']) 
        ? mysqli_real_escape_string($conn, $_POST['plan_for']) 
        : 'One Person';
    $status = "Pending";// Set a default status value
    $reason = "reason";
    $dateTime = date('Y-m-d H:i:s');

    // Validate sports and fees
    if (isset($_POST['sport']) && isset($_POST['sport_fees'])) {
       echo $sports = $_POST['sport'];
        $sport_fees = $_POST['sport_fees'];

        if (count($sports) === count($sport_fees)) {
            foreach ($sports as $index => $sport) {
                echo $sport_safe = mysqli_real_escape_string($conn, $sport);
                $fee_safe = mysqli_real_escape_string($conn, $sport_fees[$index]);

                // Insert data for each sport and fee pair
                 $sql = "INSERT INTO add_guest (user_id, duration, full_name, planFor, sport, sport_fees, dateTime, status,reason)
                        VALUES ('$user_id', '$duration', '$full_name', '$plan_for', '$sport_safe', '$fee_safe', '$dateTime', '$status','$reason')";

                if (!mysqli_query($conn, $sql)) {
header('Location: addGuest.php');
        exit();
                }else{
                    echo '<script>sweetalert("Guest Request Added Successfully","addGuest.php");</script>';

                }
            }

            // Success message
            header('Location: addGuest.php');
        exit();
        } else {
            echo "<script>
                Swal.fire('Error', 'Mismatch in sports and fees count.', 'error');
            </script>";
        }
    } else {
        echo "<script>
            Swal.fire('Error', 'Please provide at least one sport and fee.', 'error');
        </script>";
    }

    // Close database connection
    mysqli_close($conn);
}


?>
<?php 
if (isset($_POST['update'])) {
    $id = isset($_POST['id']) ? mysqli_real_escape_string($conn, $_POST['id']) : null;

    // Validate database connection
    if (!$conn) {
        die('Database connection failed: ' . mysqli_connect_error());
    }
    // Validate ID
    //if (empty($id)) {
      //  echo "<script>
        //    Swal.fire('Error', 'Invalid request: Missing ID', 'error');
        //</script>";
        //exit();
    //}
    // Collect form data safely
    $duration = mysqli_real_escape_string($conn, $_POST['duration']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $plan_for = isset($_POST['plan_for']) && !empty($_POST['plan_for']) 
        ? mysqli_real_escape_string($conn, $_POST['plan_for']) 
        : 'One Person';
    $status = "Pending";
    $reason = "reason";
    $dateTime = date('Y-m-d H:i:s');

    // Update the basic details
    $sql = "UPDATE add_guest 
            SET 
                duration = '$duration', 
                full_name = '$full_name', 
                planFor = '$plan_for', 
                dateTime = '$dateTime', 
                status = '$status',
                reason = '$reason'
            WHERE id = '$id'";

    if (!mysqli_query($conn, $sql)) {
        echo "<script>
            Swal.fire('Error', 'Failed to update basic data: " . mysqli_error($conn) . "', 'error');
        </script>";
        exit();
    }

    // Handle sports and fees
//     if (isset($_POST['sport']) && isset($_POST['sport_fees'])) {
//         $sports = $_POST['sport'];
//         $sport_fees = $_POST['sport_fees'];

//         if (count($sports) === count($sport_fees)) {
//             // Remove old sports entries for this ID
//             $deleteSql = "DELETE FROM add_guest_sports WHERE guest_id = '$id'";
//             mysqli_query($conn, $deleteSql);

//             // Insert updated sports
//             foreach ($sports as $index => $sport) {
//                 $sport_safe = mysqli_real_escape_string($conn, $sport);
//                 $fee_safe = mysqli_real_escape_string($conn, $sport_fees[$index]);

//                 $insertSql = "INSERT INTO add_guest_sports (guest_id, sport, sport_fees) 
//                               VALUES ('$id', '$sport_safe', '$fee_safe')";

//                 if (!mysqli_query($conn, $insertSql)) {
// header('Location: addGuest.php');
//         exit();
//                 }
//             }
//         } else {
//            header('Location: addGuest.php');
//         exit();
//         }
//     }

    // Success message
    
header('Location: addGuest.php');
        exit();

    // Close the database connection
    mysqli_close($conn);
}

?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['delete'])) {
    if (isset($_GET['id'])) {
        $id = $_GET['id'];

        // Prepare and execute the delete query
        $query = "DELETE FROM `add_guest` WHERE `id` = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $id);

        if ($stmt->execute()) {
            echo "Record with ID {$id} has been successfully deleted.<br>";
        } else {
            echo "Failed to delete record with ID {$id}: " . $stmt->error . "<br>";
        }

        // Redirect to avoid issues
        header('Location: addGuest.php'); // Change to your desired page
        exit();
    } else {
        echo "Invalid ID provided for deletion.";
    }
}


?>

<?php
// Include database connection



?>

